<?php

$currentUserId = getUserId($user);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (isset($_POST['remove_from_cart'])) {
        $Cart->deleteCartItem($currentUserId, intval($_POST['product_id']));
        header('Location: cart.php');
        exit;
    }

    if (isset($_POST['save_for_later'])) {
        $Cart->saveForLater($currentUserId, intval($_POST['product_id']));
        header('Location: cart.php');
        exit;
    }
}

$cartItems  = $Cart->getData($currentUserId, 'cart');
$cartCount  = count($cartItems);

$subDiscount = [];
$subPrice    = [];
$subTotal    = [];

foreach ($cartItems as $item) {
    $cart = $product->getProducts($item['product_id']);
    foreach ($cart as $p) {
        $subDiscount[] = [($p['product_cutted_price'] - $p['product_price'])];
        $subPrice[]    = [$p['product_cutted_price']];
        $subTotal[]    = [$p['product_price']];
    }
}

$grandTotal    = $Cart->getSum($subTotal);
$grandDiscount = $Cart->getSum($subDiscount);
$grandMRP      = $Cart->getSum($subPrice);
?>

<!-- main sections starts -->
<main class="w-full mt-20">

    <!-- row -->
    <div class="flex flex-col sm:flex-row gap-3.5 w-full sm:w-11/12 mt-0 sm:mt-4 m-auto sm:mb-7">

        <!-- cart column -->
        <div class="flex-1">

            <!-- cart items container -->
            <div class="flex flex-col shadow bg-white">
                <span class="font-medium text-lg px-2 sm:px-8 py-4 border-b">
                    My Cart (<?php echo $cartCount; ?>)
                </span>

                <?php if ($cartCount < 1): ?>
                <!-- empty cart -->
                <div class="flex items-center flex-col gap-2 m-6">
                    <div class="w-52 h-44">
                        <img draggable="false" class="w-full h-full object-contain" src="assets/images/cart-empty.png" alt="Empty Cart">
                    </div>
                    <span class="text-lg">Your cart is empty!</span>
                    <p class="text-xs">Add items to it now.</p>
                    <a href="index.php" class="bg-primary-blue text-sm text-white px-12 py-2.5 rounded-sm shadow mt-3">Shop Now</a>
                </div>
                <!-- empty cart -->
                <?php endif; ?>

                <?php foreach ($cartItems as $item):
                    $cartProduct = $product->getProducts($item['product_id']);
                    if (empty($cartProduct)) continue;
                    $p = $cartProduct[0];
                ?>
                <!-- cart item -->
                <div class="flex flex-col gap-3 py-5 pl-2 sm:pl-6 border-b overflow-hidden">

                    <a class="flex flex-col sm:flex-row gap-5 items-stretch w-full group"
                        href="product.php?product_id=<?php echo $item['product_id']; ?>">
                        <!-- product image -->
                        <div class="w-full sm:w-1/6 h-28 flex-shrink-0 sm:flex-shrink">
                            <img draggable="false" class="h-full w-full object-contain"
                                src="assets/images/products/<?php echo htmlspecialchars($item['product_img']); ?>.png"
                                alt="<?php echo htmlspecialchars($item['product_img_alt']); ?>">
                        </div>

                        <!-- description -->
                        <div class="flex flex-col sm:gap-5 w-full p-1 pr-6">
                            <div class="flex flex-col sm:flex-row justify-between items-start pr-5 gap-1 sm:gap-0">
                                <div class="flex flex-col gap-0.5 w-11/12 sm:w-3/5">
                                    <p class="truncate group-hover:text-primary-blue">
                                        <?php echo htmlspecialchars(strlen($item['product_title']) > 50 ? substr($item['product_title'], 0, 50) . '...' : $item['product_title']); ?>
                                    </p>
                                    <span class="text-sm text-gray-500">Seller: <?php echo htmlspecialchars($item['product_seller']); ?></span>
                                </div>
                                <div class="flex flex-col sm:gap-2">
                                    <p class="text-sm">Delivery by <?php echo date('D M d', strtotime('+5 days')); ?> | <span class="text-primary-green">Free</span> <span class="line-through">₹40</span></p>
                                    <span class="text-xs text-gray-500">7 Days Replacement Policy</span>
                                </div>
                            </div>

                            <!-- price -->
                            <div class="flex items-baseline gap-2 text-xl font-medium">
                                <span>₹<?php echo number_format($item['product_price']); ?></span>
                                <span class="text-sm text-gray-500 line-through font-normal">₹<?php echo number_format($item['product_cutted_price']); ?></span>
                                <span class="text-sm text-primary-green"><?php calcDiscount($item['product_price'], $item['product_cutted_price']); ?>%&nbsp;off</span>
                            </div>
                        </div>
                    </a>

                    <!-- actions -->
                    <div class="flex justify-evenly sm:justify-start sm:gap-6">
                        <!-- quantity -->
                        <div class="flex gap-1 items-center">
                            <div class="w-7 h-7 text-3xl font-light bg-gray-50 rounded-full border p-1 flex items-center justify-center cursor-pointer qtyDecr" data-id="<?php echo $item['product_id']; ?>">-</div>
                            <input type="text" class="w-11 border outline-none text-center rounded-sm py-0.5 font-medium text-sm qtyInput" value="1" disabled data-id="<?php echo $item['product_id']; ?>">
                            <div class="w-7 h-7 text-xl font-light bg-gray-50 rounded-full border p-1 flex items-center justify-center cursor-pointer qtyIncr" data-id="<?php echo $item['product_id']; ?>">+</div>
                        </div>

                        <form method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                            <button type="submit" name="save_for_later" class="font-medium hover:text-primary-blue">SAVE FOR LATER</button>
                        </form>

                        <form method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                            <button type="submit" name="remove_from_cart" class="font-medium hover:text-primary-blue">REMOVE</button>
                        </form>
                    </div>

                </div>
                <!-- cart item -->
                <?php endforeach; ?>

                <!-- bottom bar: proceed to checkout -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center px-2 sm:px-6 py-4 gap-2 sm:gap-0">
                    <div class="flex flex-col gap-1 text-sm">
                        <?php if (isLoggedIn()): ?>
                            <?php foreach ($user->getUserData($_SESSION['login']) as $u): ?>
                            <p class="font-medium">Logged in as: <?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name']); ?></p>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-gray-500">You're shopping as a guest. Fill your details at checkout.</p>
                        <?php endif; ?>
                    </div>

                    <?php if ($cartCount < 1): ?>
                        <button disabled class="w-full sm:w-auto px-16 py-3 font-medium text-white bg-primary-grey shadow rounded-sm cursor-not-allowed">PLACE ORDER</button>
                    <?php else: ?>
                        <a href="order_form.php" class="w-full sm:w-auto px-16 py-3 font-medium text-white bg-primary-orange shadow rounded-sm text-center block">PLACE ORDER</a>
                    <?php endif; ?>
                </div>

            </div>
            <!-- cart items container -->

            <?php include '_save_for_later.php'; ?>

        </div>
        <!-- cart column -->

        <!-- price sidebar -->
        <div class="flex sticky top-16 sm:h-screen flex-col sm:w-4/12 sm:px-1">
            <div class="flex flex-col bg-white rounded-sm shadow">
                <h1 class="px-6 py-3 border-b font-medium text-gray-500">PRICE DETAILS</h1>
                <div class="flex flex-col gap-4 p-6 pb-3">
                    <p class="flex justify-between">Price (<?php echo $cartCount; ?> item<?php echo $cartCount != 1 ? 's' : ''; ?>)
                        <span>₹<span id="subPrice"><?php echo number_format($grandMRP); ?></span></span>
                    </p>
                    <p class="flex justify-between">Discount
                        <span class="text-primary-green">- ₹<span id="subDiscount"><?php echo number_format($grandDiscount); ?></span></span>
                    </p>
                    <p class="flex justify-between">Delivery Charges <span class="text-primary-green">FREE</span></p>
                    <div class="border border-dashed"></div>
                    <p class="flex justify-between text-lg font-medium">Total Amount
                        <span>₹<span id="subTotal"><?php echo number_format($grandTotal); ?></span></span>
                    </p>
                    <div class="border border-dashed"></div>
                    <p class="font-medium text-primary-green">You will save ₹<?php echo number_format($grandDiscount); ?> on this order</p>
                </div>
            </div>
        </div>
        <!-- price sidebar -->

    </div>
    <!-- row -->

</main>
