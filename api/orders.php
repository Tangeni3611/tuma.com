<?php
header('Content-Type: application/json');
require_once '../includes/db.php';
require_once '../includes/auth.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            handleGetOrders();
            break;
        case 'POST':
            handlePostOrder();
            break;
        case 'PUT':
            Auth::requireAdmin();
            handlePutOrder();
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

function handleGetOrders() {
    $admin = Auth::getCurrentAdmin();
    $status = $_GET['status'] ?? null;
    $page = intval($_GET['page'] ?? 1);
    $limit = intval($_GET['limit'] ?? 20);
    $offset = ($page - 1) * $limit;
    
    $sql = "SELECT o.*, 
                   COUNT(oi.id) as item_count,
                   GROUP_CONCAT(oi.product_name) as product_names
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id";
    $params = [];
    
    $where = [];
    if ($status && $status !== 'all') {
        $where[] = "o.order_status = ?";
        $params[] = $status;
    }
    
    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }
    
    $sql .= " GROUP BY o.id ORDER BY o.created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $orders_raw = fetchAll($sql, $params);
    
    if (empty($orders_raw)) {
        echo json_encode(['orders' => [], 'pagination' => ['page' => 1, 'limit' => $limit, 'total' => 0, 'pages' => 0]]);
        return;
    }

    $order_ids = array_map(fn($o) => $o['id'], $orders_raw);
    $placeholders = implode(',', array_fill(0, count($order_ids), '?'));

    // Fetch all items for the retrieved orders in one query
    $itemsSql = "SELECT oi.*, p.image 
                 FROM order_items oi 
                 LEFT JOIN products p ON oi.product_id = p.id 
                 WHERE oi.order_id IN ($placeholders)";
    $all_items = fetchAll($itemsSql, $order_ids);

    // Fetch all status histories in one query
    $historySql = "SELECT * FROM order_status_history 
                   WHERE order_id IN ($placeholders) ORDER BY order_id, created_at DESC";
    $all_history = fetchAll($historySql, $order_ids);

    // Group items and history by order_id
    $items_by_order = [];
    foreach ($all_items as $item) {
        $items_by_order[$item['order_id']][] = $item;
    }
    $history_by_order = [];
    foreach ($all_history as $history) {
        $history_by_order[$history['order_id']][] = $history;
    }

    // Combine data
    $orders = [];
    foreach ($orders_raw as $order) {
        $order['items'] = $items_by_order[$order['id']] ?? [];
        $order['status_history'] = $history_by_order[$order['id']] ?? [];
        $orders[] = $order;
    }
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM orders o";
    $countParams = [];
    
    if (!empty($where)) {
        $countSql .= " WHERE " . implode(' AND ', $where);
        $countParams = $params;
        array_pop($countParams); // Remove limit
        array_pop($countParams); // Remove offset
    }
    
    $totalResult = fetchOne($countSql, $countParams);
    $total = $totalResult['total'];
    
    echo json_encode([
        'orders' => $orders,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => ceil($total / $limit)
        ]
    ]);
}

function handlePostOrder() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['customer_name', 'customer_email', 'customer_phone', 'customer_address', 
                 'customer_city', 'items', 'payment_method'];
    foreach ($required as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Missing required field: $field"]);
            return;
        }
    }
    
    // Calculate totals
    $subtotal = 0;
    foreach ($input['items'] as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    $tax_rate = 0.15; // 15% VAT
    $tax_amount = $subtotal * $tax_rate;
    $delivery_fee = floatval($input['delivery_fee'] ?? 15.00);
    $total_amount = $subtotal + $tax_amount + $delivery_fee;
    
    // Generate order number
    $order_number = 'TUMA-' . date('Ymd') . '-' . strtoupper(uniqid());
    
    // Start transaction
    $db = getDB();
    $db->beginTransaction();
    
    try {
        // Create order
        $orderData = [
            'order_number' => $order_number,
            'user_id' => $input['user_id'] ?? null,
            'customer_name' => $input['customer_name'],
            'customer_email' => $input['customer_email'],
            'customer_phone' => $input['customer_phone'],
            'customer_address' => $input['customer_address'],
            'customer_city' => $input['customer_city'],
            'delivery_instructions' => $input['delivery_instructions'] ?? '',
            'preferred_delivery_time' => $input['preferred_delivery_time'] ?? 'asap',
            'delivery_option' => $input['delivery_option'] ?? 'standard',
            'delivery_fee' => $delivery_fee,
            'subtotal' => $subtotal,
            'tax_amount' => $tax_amount,
            'total_amount' => $total_amount,
            'payment_method' => $input['payment_method'],
            'payment_status' => $input['payment_method'] === 'card' ? 'paid' : 'pending',
            'order_status' => 'pending'
        ];
        
        $order_id = insert('orders', $orderData);
        
        // Create order items
        foreach ($input['items'] as $item) {
            $itemData = [
                'order_id' => $order_id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'product_price' => $item['price'],
                'quantity' => $item['quantity'],
                'total_price' => $item['price'] * $item['quantity']
            ];
            insert('order_items', $itemData);
            
            // Update product stock
            $updateStockSql = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?";
            executeQuery($updateStockSql, [$item['quantity'], $item['id']]);
        }
        
        // Create initial status history
        $historyData = [
            'order_id' => $order_id,
            'status' => 'pending',
            'notes' => 'Order created',
            'created_by' => 'system'
        ];
        insert('order_status_history', $historyData);
        
        $db->commit();
        
        echo json_encode([
            'success' => true,
            'order_id' => $order_id,
            'order_number' => $order_number,
            'message' => 'Order created successfully'
        ]);
        
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
}

function handlePutOrder() {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Order ID required']);
        return;
    }
    
    $db = getDB();
    $db->beginTransaction();
    
    try {
        if (isset($input['order_status'])) {
            // Update order status
            update('orders', ['order_status' => $input['order_status']], 'id = ?', [$id]);
            
            // Add to status history
            $admin = Auth::getCurrentAdmin();
            $historyData = [
                'order_id' => $id,
                'status' => $input['order_status'],
                'notes' => $input['notes'] ?? 'Status updated by admin',
                'created_by' => $admin['username'] ?? 'admin'
            ];
            insert('order_status_history', $historyData);
        }
        
        if (isset($input['payment_status'])) {
            update('orders', ['payment_status' => $input['payment_status']], 'id = ?', [$id]);
        }
        
        $db->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Order updated successfully'
        ]);
        
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
}
?>