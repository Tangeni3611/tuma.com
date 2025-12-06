<?php
include 'config.php';
session_start();

/* -----------------------------
   🛒 GUEST FUNCTIONS
----------------------------- */
function load_homepage() {
    echo "<h1>Welcome to TUMA Grocery Marketplace</h1>";
}

function browse_stores_by_location($zip_code) {
    global $conn;
    $sql = "SELECT * FROM stores WHERE zip_code = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $zip_code);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result;
}

function view_store_products($store_id) {
    global $conn;
    $sql = "SELECT * FROM products WHERE store_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $store_id);
    $stmt->execute();
    return $stmt->get_result();
}

function view_item_details($product_id) {
    global $conn;
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function add_item_to_guest_cart($item_id, $quantity) {
    if (!isset($_SESSION['guest_cart'])) {
        $_SESSION['guest_cart'] = [];
    }
    $_SESSION['guest_cart'][$item_id] = $quantity;
}

function proceed_to_checkout_as_guest() {
    if (empty($_SESSION['guest_cart'])) {
        echo "<script>alert('Your cart is empty!');</script>";
        return;
    }
    echo "<h3>Proceeding to checkout as guest...</h3>";
}

/* -----------------------------
   👤 USER REGISTRATION
----------------------------- */
function show_signup_form() {
    include 'signup.php';
}

function validate_email_format($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function check_email_availability($email) {
    global $conn;
    $sql = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    return $stmt->num_rows === 0;
}

function create_user_account($email, $password, $profile_data) {
    global $conn;
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, 'user')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $profile_data['fullname'], $email, $hashed);
    return $stmt->execute();
}

function send_email_verification($user_id) {
    // In production, you'd send a real email with token link
    echo "<p>Verification email sent for User ID: $user_id</p>";
}

function verify_email_token($token) {
    global $conn;
    // placeholder logic — implement your token table if needed
    echo "Email verified successfully!";
}

function complete_user_profile($user_id, $address, $preferences) {
    global $conn;
    $sql = "UPDATE users SET address=?, preferences=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $address, $preferences, $user_id);
    return $stmt->execute();
}

/* -----------------------------
   🔐 USER AUTHENTICATION
----------------------------- */
function show_login_form() {
    include 'login.php';
}

function authenticate_user($email, $password) {
    global $conn;
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            handle_login_success($user);
            return true;
        } else {
            handle_login_failure();
        }
    } else {
        handle_login_failure();
    }
    return false;
}

function handle_login_success($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit;
}

function handle_login_failure() {
    echo "<script>alert('Invalid email or password.');</script>";
}

function reset_password_request($email) {
    echo "Password reset link sent to: $email";
}

function validate_password_reset_token($token) {
    // For future token verification logic
    return true;
}

function update_password($user_id, $new_password) {
    global $conn;
    $hash = password_hash($new_password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $hash, $user_id);
    return $stmt->execute();
}

function logout_user($session_id) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

