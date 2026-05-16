<?php
ob_start();
include 'header.php';
include 'partials/_categories_nav.php';

$currentUserId = getUserId($user);
$cartItems     = $Cart->getData($currentUserId, 'cart');
$cartCount     = count($cartItems);

// If cart empty, redirect
if ($cartCount < 1) {
    header('Location: cart.php');
    exit;
}

// Pre-fill if user is logged in
$prefill = ['first_name' => '', 'last_name' => '', 'email' => '', 'mobile' => '', 'address' => '', 'city' => '', 'state' => '', 'pincode' => ''];
if (isLoggedIn()) {
    foreach ($user->getUserData($_SESSION['login']) as $u) {
        $prefill['first_name'] = $u['first_name'];
        $prefill['last_name']  = $u['last_name'];
        $prefill['email']      = $u['email'];
        $prefill['mobile']     = $u['mobile'];
        // address field if it exists
        if (!empty($u['address'])) $prefill['address'] = $u['address'];
    }
}

// Calculate totals
$subTotal = 0;
foreach ($cartItems as $item) {
    $subTotal += $item['product_price'];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proceed_to_pay'])) {
    $fname   = trim(htmlspecialchars($_POST['fname']));
    $lname   = trim(htmlspecialchars($_POST['lname']));
    $email   = trim(htmlspecialchars($_POST['email']));
    $mobile  = trim(htmlspecialchars($_POST['mobile']));
    $address = trim(htmlspecialchars($_POST['address']));
    $city    = trim(htmlspecialchars($_POST['city']));
    $state   = trim(htmlspecialchars($_POST['state']));
    $pincode = trim(htmlspecialchars($_POST['pincode']));

    if (empty($fname) || empty($lname) || empty($email) || empty($mobile) || empty($address) || empty($city) || empty($state) || empty($pincode)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
        $error = 'Please enter a valid 10-digit mobile number.';
    } else {
        // Store order details in session and proceed to Cashfree payment
        $_SESSION['order_customer'] = [
            'name'    => $fname . ' ' . $lname,
            'email'   => $email,
            'mobile'  => $mobile,
            'address' => $address . ', ' . $city . ', ' . $state . ' - ' . $pincode,
        ];
        $_SESSION['order_amount']   = $subTotal;
        $_SESSION['order_id']       = uniqid(time());

        // Forward to request.php (Cashfree gateway)
        header('Location: request.php');
        exit;
    }
}
?>

<!-- Order Form Main -->
<main class="w-full mt-14 sm:mt-0 bg-gray-100 min-h-screen py-4">
<div class="w-full sm:w-10/12 m-auto flex flex-col sm:flex-row gap-4 px-2 sm:px-0">

    <!-- Left: Address Form -->
    <div class="flex-1">

        <!-- Delivery Address Card -->
        <div class="bg-white shadow rounded-sm">
            <div class="px-6 py-4 border-b flex items-center gap-3">
                <span class="w-6 h-6 rounded-full bg-primary-blue text-white text-xs flex items-center justify-center font-bold">1</span>
                <h2 class="font-medium text-primary-blue uppercase text-sm">Delivery Address</h2>
            </div>

            <?php if (!empty($error)): ?>
            <div class="mx-6 mt-4 p-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>

            <form method="POST" class="p-6 flex flex-col gap-4">

                <!-- Name Row -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1 flex flex-col gap-1">
                        <label class="text-xs text-gray-500 font-medium uppercase">First Name *</label>
                        <input type="text" name="fname" required
                            value="<?php echo htmlspecialchars($_POST['fname'] ?? $prefill['first_name']); ?>"
                            class="border border-gray-300 rounded-sm px-3 py-2 text-sm outline-none focus:border-primary-blue w-full"
                            placeholder="First Name">
                    </div>
                    <div class="flex-1 flex flex-col gap-1">
                        <label class="text-xs text-gray-500 font-medium uppercase">Last Name *</label>
                        <input type="text" name="lname" required
                            value="<?php echo htmlspecialchars($_POST['lname'] ?? $prefill['last_name']); ?>"
                            class="border border-gray-300 rounded-sm px-3 py-2 text-sm outline-none focus:border-primary-blue w-full"
                            placeholder="Last Name">
                    </div>
                </div>

                <!-- Contact Row -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1 flex flex-col gap-1">
                        <label class="text-xs text-gray-500 font-medium uppercase">Mobile Number * <span class="text-gray-400 font-normal normal-case">(10 digits)</span></label>
                        <input type="tel" name="mobile" required maxlength="10" pattern="[0-9]{10}"
                            value="<?php echo htmlspecialchars($_POST['mobile'] ?? $prefill['mobile']); ?>"
                            class="border border-gray-300 rounded-sm px-3 py-2 text-sm outline-none focus:border-primary-blue w-full"
                            placeholder="10-digit mobile number">
                    </div>
                    <div class="flex-1 flex flex-col gap-1">
                        <label class="text-xs text-gray-500 font-medium uppercase">Email Address *</label>
                        <input type="email" name="email" required
                            value="<?php echo htmlspecialchars($_POST['email'] ?? $prefill['email']); ?>"
                            class="border border-gray-300 rounded-sm px-3 py-2 text-sm outline-none focus:border-primary-blue w-full"
                            placeholder="email@example.com">
                    </div>
                </div>

                <!-- Address -->
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium uppercase">Address (House No, Building, Street, Area) *</label>
                    <textarea name="address" required rows="2"
                        class="border border-gray-300 rounded-sm px-3 py-2 text-sm outline-none focus:border-primary-blue w-full resize-none"
                        placeholder="House No, Building, Street, Area"><?php echo htmlspecialchars($_POST['address'] ?? $prefill['address']); ?></textarea>
                </div>

                <!-- City / State / Pincode -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1 flex flex-col gap-1">
                        <label class="text-xs text-gray-500 font-medium uppercase">City / District / Town *</label>
                        <input type="text" name="city" required
                            value="<?php echo htmlspecialchars($_POST['city'] ?? $prefill['city'] ?? ''); ?>"
                            class="border border-gray-300 rounded-sm px-3 py-2 text-sm outline-none focus:border-primary-blue w-full"
                            placeholder="City">
                    </div>
                    <div class="flex-1 flex flex-col gap-1">
                        <label class="text-xs text-gray-500 font-medium uppercase">State *</label>
                        <select name="state" required
                            class="border border-gray-300 rounded-sm px-3 py-2 text-sm outline-none focus:border-primary-blue w-full bg-white">
                            <option value="">-- Select State --</option>
                            <?php
                            $states = ['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Delhi','Goa','Gujarat','Haryana','Himachal Pradesh','Jammu & Kashmir','Jharkhand','Karnataka','Kerala','Ladakh','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Puducherry','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal'];
                            $selState = $_POST['state'] ?? $prefill['state'] ?? '';
                            foreach ($states as $s) {
                                $sel = ($selState == $s) ? 'selected' : '';
                                echo "<option value=\"$s\" $sel>$s</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="w-full sm:w-1/4 flex flex-col gap-1">
                        <label class="text-xs text-gray-500 font-medium uppercase">Pincode *</label>
                        <input type="text" name="pincode" required maxlength="6" pattern="[0-9]{6}"
                            value="<?php echo htmlspecialchars($_POST['pincode'] ?? $prefill['pincode'] ?? ''); ?>"
                            class="border border-gray-300 rounded-sm px-3 py-2 text-sm outline-none focus:border-primary-blue w-full"
                            placeholder="6-digit pincode">
                    </div>
                </div>

                <!-- Address Type (visual only) -->
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium uppercase">Address Type</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="radio" name="address_type" value="home" checked class="accent-primary-blue"> Home
                        </label>
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="radio" name="address_type" value="work" class="accent-primary-blue"> Work
                        </label>
                    </div>
                </div>

                <button type="submit" name="proceed_to_pay"
                    class="mt-2 w-full sm:w-auto px-12 py-3 bg-primary-orange text-white font-medium rounded-sm shadow hover:opacity-90 transition-opacity">
                    SAVE AND DELIVER HERE
                </button>

            </form>
        </div>
        <!-- /Delivery Address Card -->

        <!-- Order Summary Step (visual indicator) -->
        <div class="bg-white shadow rounded-sm mt-3 px-6 py-4 flex items-center gap-3 opacity-60">
            <span class="w-6 h-6 rounded-full bg-gray-400 text-white text-xs flex items-center justify-center font-bold">2</span>
            <h2 class="font-medium text-gray-500 uppercase text-sm">Order Summary</h2>
        </div>

        <!-- Payment Step (visual indicator) -->
        <div class="bg-white shadow rounded-sm mt-3 px-6 py-4 flex items-center gap-3 opacity-60">
            <span class="w-6 h-6 rounded-full bg-gray-400 text-white text-xs flex items-center justify-center font-bold">3</span>
            <h2 class="font-medium text-gray-500 uppercase text-sm">Payment</h2>
        </div>

    </div>
    <!-- /Left -->

    <!-- Right: Order Summary Sidebar -->
    <div class="w-full sm:w-80 flex flex-col gap-3">

        <!-- Price Details -->
        <div class="bg-white shadow rounded-sm">
            <h2 class="px-6 py-3 border-b font-medium text-gray-500 text-sm">PRICE DETAILS</h2>
            <div class="flex flex-col gap-3 p-6 text-sm">
                <?php
                $grandMRP      = 0;
                $grandDiscount = 0;
                foreach ($cartItems as $item) {
                    $grandMRP      += $item['product_cutted_price'];
                    $grandDiscount += ($item['product_cutted_price'] - $item['product_price']);
                }
                ?>
                <p class="flex justify-between">
                    Price (<?php echo $cartCount; ?> item<?php echo $cartCount != 1 ? 's' : ''; ?>)
                    <span>₹<?php echo number_format($grandMRP); ?></span>
                </p>
                <p class="flex justify-between">
                    Discount <span class="text-primary-green">- ₹<?php echo number_format($grandDiscount); ?></span>
                </p>
                <p class="flex justify-between">
                    Delivery Charges <span class="text-primary-green">FREE</span>
                </p>
                <div class="border border-dashed my-1"></div>
                <p class="flex justify-between font-medium text-base">
                    Total Amount <span>₹<?php echo number_format($subTotal); ?></span>
                </p>
                <div class="border border-dashed my-1"></div>
                <p class="text-primary-green font-medium">You will save ₹<?php echo number_format($grandDiscount); ?> on this order</p>
            </div>
        </div>

        <!-- Cart Items Preview -->
        <div class="bg-white shadow rounded-sm">
            <h2 class="px-6 py-3 border-b font-medium text-gray-500 text-sm">YOUR ITEMS</h2>
            <?php foreach ($cartItems as $item): ?>
            <div class="flex items-center gap-3 px-4 py-3 border-b last:border-0">
                <div class="w-12 h-12 flex-shrink-0">
                    <img class="w-full h-full object-contain"
                        src="assets/images/products/<?php echo htmlspecialchars($item['product_img']); ?>.png"
                        alt="<?php echo htmlspecialchars($item['product_img_alt']); ?>">
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs truncate"><?php echo htmlspecialchars(substr($item['product_title'], 0, 40)) . (strlen($item['product_title']) > 40 ? '...' : ''); ?></p>
                    <p class="text-sm font-medium mt-0.5">₹<?php echo number_format($item['product_price']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Security Note -->
        <div class="flex items-center gap-2 text-xs text-gray-500 px-2">
            <span class="material-icons text-primary-green text-base">lock</span>
            Safe and Secure Payments. Easy returns. 100% Authentic products.
        </div>

    </div>
    <!-- /Right -->

</div>
</main>

<?php
include 'partials/_footer.php';
?>
