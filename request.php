<?php
ob_start();
include 'header.php';
include 'partials/_categories_nav.php';

// Must come from order_form.php via session
if (!isset($_SESSION['order_id']) || !isset($_SESSION['order_customer'])) {
    header('Location: cart.php');
    exit;
}

$mode = "TEST"; // Change to PROD for production

$appId       = "99870e60ec9c2094406c9a59b07899"; // Your Cashfree App ID
$secretKey   = ""; // Enter your Cashfree secret key here

$orderId       = $_SESSION['order_id'];
$orderAmount   = $_SESSION['order_amount'];
$customerName  = $_SESSION['order_customer']['name'];
$customerEmail = $_SESSION['order_customer']['email'];
$customerPhone = $_SESSION['order_customer']['mobile'];
$orderCurrency = "INR";
$orderNote     = "Order from Flipkart Clone";
$returnUrl     = $URL . "/checkout.php";
$notifyUrl     = "";

$postData = [
    "appId"         => $appId,
    "orderId"       => $orderId,
    "orderAmount"   => $orderAmount,
    "orderCurrency" => $orderCurrency,
    "orderNote"     => $orderNote,
    "customerName"  => $customerName,
    "customerPhone" => $customerPhone,
    "customerEmail" => $customerEmail,
    "returnUrl"     => $returnUrl,
    "notifyUrl"     => $notifyUrl,
];

ksort($postData);
$signatureData = "";
foreach ($postData as $key => $value) {
    $signatureData .= $key . $value;
}
$signature = base64_encode(hash_hmac('sha256', $signatureData, $secretKey, true));

$url = ($mode === "PROD")
    ? "https://www.cashfree.com/checkout/post/submit"
    : "https://test.cashfree.com/billpay/checkout/post/submit";
?>

<form action="<?php echo $url; ?>" id="payForm" name="frm1" method="post">
    <p style="text-align:center;margin-top:60px;">Please wait, redirecting to payment gateway...</p>
    <input type="hidden" name="signature"      value="<?php echo $signature; ?>"/>
    <input type="hidden" name="orderNote"      value="<?php echo htmlspecialchars($orderNote); ?>"/>
    <input type="hidden" name="orderCurrency"  value="<?php echo $orderCurrency; ?>"/>
    <input type="hidden" name="customerName"   value="<?php echo htmlspecialchars($customerName); ?>"/>
    <input type="hidden" name="customerEmail"  value="<?php echo htmlspecialchars($customerEmail); ?>"/>
    <input type="hidden" name="customerPhone"  value="<?php echo htmlspecialchars($customerPhone); ?>"/>
    <input type="hidden" name="orderAmount"    value="<?php echo $orderAmount; ?>"/>
    <input type="hidden" name="notifyUrl"      value="<?php echo $notifyUrl; ?>"/>
    <input type="hidden" name="returnUrl"      value="<?php echo $returnUrl; ?>"/>
    <input type="hidden" name="appId"          value="<?php echo $appId; ?>"/>
    <input type="hidden" name="orderId"        value="<?php echo $orderId; ?>"/>
</form>

<script>
$(document).ready(function () {
    $('#payForm').submit();
});
</script>

<?php include 'partials/_footer.php'; ?>
