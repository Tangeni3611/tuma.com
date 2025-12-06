<?php
function getCategoryIcon($slug) {
    $icons = [
        'bakery' => 'bread-slice',
        'breakfast-cereals' => 'bowl-rice',
        'beverages' => 'wine-bottle',
        'snacks' => 'cookie',
        'personal-care' => 'soap',
        'condiments' => 'wine-bottle-alt',
        'meat' => 'drumstick-bite',
        'produce' => 'apple-alt',
        'dairy' => 'egg',
        'household' => 'home',
        'alcohol' => 'glass-cheers'
    ];
    
    return $icons[$slug] ?? 'shopping-basket';
}

function formatPrice($price) {
    return 'NAD ' . number_format($price, 2);
}

function getSetting($key) {
    static $settings = null;
    
    if ($settings === null) {
        $db = getDB();
        $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
        $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    
    return $settings[$key] ?? null;
}
?>