<?php
require('database/DBController.php');
require('database/Product.php');
require('database/User.php');
require('database/Cart.php');

$db = new DBController();

$product = new Product($db);
$Cart = new Cart($db);

$product_array = $product->getData();
$top_selection_array = $product->getData('top_selection');

$user = new User($db);

// ─── Guest Session ──────────────────────────────────────────────────
// If no logged-in user, use/create a guest session id stored in $_SESSION['guest_id']
// Cart operations use a negative user_id slot via the guests table (or we store guest_id in session).
// We keep a simple numeric guest_id in session; the cart table accepts any integer user_id.

function getGuestId() {
    if (!isset($_SESSION['guest_id'])) {
        // Use a large random number so it won't clash with real user ids
        $_SESSION['guest_id'] = mt_rand(900000, 999999);
    }
    return $_SESSION['guest_id'];
}

function isLoggedIn() {
    return isset($_SESSION['login']) && !empty($_SESSION['login']);
}

// Returns numeric user id for cart operations (works for both logged-in and guests)
function getUserId($user) {
    if (isLoggedIn()) {
        $userEmail = $_SESSION['login'];
        foreach ($user->getUserData($userEmail) as $userIds) {
            return $userIds['id'];
        }
    }
    return getGuestId();
}

function isMale($user) {
    if (!isLoggedIn()) return true;
    foreach ($user->getUserData($_SESSION['login']) as $users) {
        return ($users['gender'] == "male");
    }
}

function calcDiscount($product_price, $cutted_price) {
    $discount = (($cutted_price - $product_price) / $cutted_price) * 100;
    echo intval($discount);
}

function highlightSplit($str) {
    return explode(",", $str);
}

function placeOrders($Cart, $user) {
    $userId = getUserId($user);
    $product_ids = $Cart->getCartIds($Cart->getData($userId, 'cart'));
    $Cart->placeOrder($userId, $product_ids);
}
?>
