<?php
require_once 'config.php';

echo "<h2>Tuma Inc - Google Sheets Connection Test</h2>";

try {
    // Test connection and read data
    $users = $sheetsDB->getData('Users');
    echo "<p>✅ Connected to Google Sheets successfully!</p>";
    echo "<p>Found " . count($users) . " users in database</p>";
    
    // Display users
    if (!empty($users)) {
        echo "<h3>Users:</h3>";
        foreach ($users as $user) {
            echo "<p>{$user['first_name']} {$user['last_name']} ({$user['email']})</p>";
        }
    }
    
    // Test products
    $products = $sheetsDB->getData('Products');
    echo "<p>Found " . count($products) . " products in database</p>";
    
    // Display products
    if (!empty($products)) {
        echo "<h3>Products:</h3>";
        foreach ($products as $product) {
            echo "<p><strong>{$product['name']}</strong> - " . format_price($product['price']) . " (Stock: {$product['stock_quantity']})</p>";
        }
    }
    
    // Test inserting new data
    $testUser = [
        'email' => 'test_' . time() . '@example.com',
        'first_name' => 'Test',
        'last_name' => 'User', 
        'password_hash' => hash_password('test123'),
        'is_admin' => 'FALSE',
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    if ($sheetsDB->insertData('Users', $testUser)) {
        echo "<p>✅ Successfully wrote new user to Google Sheets!</p>";
    }
    
    echo "<p><strong>Default Login Credentials:</strong></p>";
    echo "<p>Admin: admin@tuma-inc.com / password: <code>password</code></p>";
    echo "<p>Customer: customer@example.com / password: <code>password</code></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<h3>Troubleshooting Steps:</h3>";
    echo "<ol>
        <li>Check if Google Sheet is shared with: tuma-inc@appspot.gserviceaccount.com</li>
        <li>Verify the sheet tabs are named exactly: Users, Products, Cart, Orders, Order_Items</li>
        <li>Check if credentials.json file exists in project root</li>
        <li>Verify Composer dependencies are installed</li>
    </ol>";
}
?>