<?php
ob_start();
include 'header.php';
include 'partials/_categories_nav.php';

error_reporting(0);

$secretkey    = ""; // Enter your Cashfree secret key
$txStatus     = $_POST["txStatus"]    ?? '';
$orderId      = $_POST["orderId"]     ?? '';
$orderAmount  = $_POST["orderAmount"] ?? '';
$referenceId  = $_POST["referenceId"] ?? '';
$paymentMode  = $_POST["paymentMode"] ?? '';
$txMsg        = $_POST["txMsg"]       ?? '';
$txTime       = $_POST["txTime"]      ?? '';
$signature    = $_POST["signature"]   ?? '';

$data              = $orderId . $orderAmount . $referenceId . $txStatus . $paymentMode . $txMsg . $txTime;
$hash_hmac         = hash_hmac('sha256', $data, $secretkey, true);
$computedSignature = base64_encode($hash_hmac);

// For dev/testing: if secretkey is empty, skip signature check
$sigValid = (empty($secretkey)) ? true : ($signature == $computedSignature);

if ($sigValid && $txStatus == "SUCCESS") {
    // Place the order
    placeOrders($Cart, $user);
    // Clear order session
    unset($_SESSION['order_id'], $_SESSION['order_customer'], $_SESSION['order_amount']);
?>

<!-- Success -->
<main class="w-full mt-14 sm:mt-4">
<div class="flex flex-col items-center justify-center sm:w-4/6 m-auto mb-7 bg-white shadow rounded p-6 pb-12">
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-4 mt-6">
        <span class="material-icons text-green-500 text-5xl">check_circle</span>
    </div>
    <h1 class="text-2xl font-semibold text-gray-800">Order Placed Successfully!</h1>
    <p class="mt-3 text-gray-500 text-center">Thank you for your order. Your items will be delivered soon.</p>
    <div class="mt-6 flex gap-4">
        <a href="orders.php" class="px-8 py-2.5 bg-primary-blue text-white rounded-sm font-medium hover:opacity-90">View Orders</a>
        <a href="index.php" class="px-8 py-2.5 border border-primary-blue text-primary-blue rounded-sm font-medium hover:bg-gray-50">Continue Shopping</a>
    </div>
</div>
</main>

<?php
} else {
    // Transaction failed or no POST data — redirect to cart after 3 sec
    header('refresh:3; url=cart.php');
?>

<main class="w-full mt-14 sm:mt-0">
<div class="flex flex-col items-center justify-center sm:w-4/6 sm:mt-4 m-auto mb-7 bg-white shadow rounded p-6 pb-12">
    <img draggable="false" class="w-1/2 h-60 object-contain" src="assets/images/transaction-error.gif" alt="Transaction Error">
    <h1 class="text-2xl font-semibold">
        <?php echo !empty($txStatus) ? 'Transaction ' . htmlspecialchars($txStatus) : 'Payment Incomplete'; ?>
    </h1>
    <p class="mt-4 text-lg text-gray-800">Redirecting to cart in <span id="timer">3</span> sec</p>
</div>
</main>

<script>
var t = 3;
var interval = setInterval(function() {
    t--;
    document.getElementById('timer').textContent = t;
    if (t <= 0) clearInterval(interval);
}, 1000);
</script>

<?php } ?>

<?php include 'partials/_footer.php'; ?>
