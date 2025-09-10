<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">


<!-- Mirrored from themesflat.co/html/ecomus/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 06 Nov 2024 14:40:41 GMT -->

<head>
    <meta charset="utf-8">
    <title>N4 Fashion Shopping Cart</title>

    <meta name="author" content="themesflat.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- font -->
    <link rel="stylesheet" href="assets/Users/fonts/fonts.css">
    <link rel="stylesheet" href="assets/Users/fonts/font-icons.css">
    <link rel="stylesheet" href="assets/Users/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/Users/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/Users/css/animate.css">
    <link rel="stylesheet" type="text/css" href="assets/Users/css/styles.css" />

    <!-- Favicon and Touch Icons  -->
    <link rel="shortcut icon" href="assets/Users/images/logo/favicon.png">
    <link rel="apple-touch-icon-precomposed" href="assets/Users/images/logo/favicon.png">
    <style>
        .header-default {
            margin-bottom: 0 !important;
        }
    </style>

</head>

<body class="preload-wrapper popup-loader">

    <!-- RTL -->
    <a href="javascript:void(0);" id="toggle-rtl" class="tf-btn animate-hover-btn btn-fill">RTL</a>
    <!-- /RTL  -->

    <!-- preload -->
    <!-- <div class="preload preload-container">
        <div class="preload-logo">
            <div class="spinner"></div>
        </div>
    </div> -->
    <!-- /preload -->
    <div id="wrapper">
        <!-- Header -->
        <?php include 'app/Views/Users/layouts/header.php' ?>
        <!-- /Header -->
        <div class="tf-page-title style-2">
            <div class="container-full">
                <div class="heading text-center">Shopping Cart</div>
            </div>
        </div>

        <section class="flat-spacing-11">
            <div class="container">
                <div class="tf-page-cart-wrap">
                    <div class="tf-page-cart-item">
                        <form>
                            <table class="tf-table-page-cart">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($data) > 0): ?>
                                    <?php foreach ($data as $key => $value):  ?>
                                        <tr class="tf-cart-item file-delete">
                                            <td class="tf-cart-item_product">
                                                <a href="<?= BASE_URL ?>?act=product-detail&product_id=<?= $value->product_id ?>" class="img-box">
                                                    <img src="<?= $value->image_main ?>" alt="img-product">
                                                </a>
                                                <div class="cart-info">
                                                    <a href="<?= BASE_URL ?>?act=product-detail&product_id=<?= $value->product_id ?>" class="cart-title link"><?= $value->name ?></a>
                                                    <span class="remove-cart link remove" onclick="handleUpdate('<?= $value->id ?>','delete')">Remove</span>
                                                </div>
                                            </td>
                                            <td class="tf-cart-item_price" cart-data-title="Price">
                                                <div class="cart-price">
                                                    <?php if ($value->price_sale == null): ?>
                                                        <?= number_format($value->price) ?> VNĐ
                                                    <?php else: ?>
                                                        <?= number_format($value->price_sale) ?> VNĐ
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="tf-cart-item_quantity" cart-data-title="Quantity">
                                                <div class="cart-quantity">
                                                    <div class="wg-quantity">
                                                        <span class="btn-quantity" onclick="handleUpdate('<?= $value->id ?>','decrease')">
                                                            <svg class="d-inline-block" width="9" height="1" viewBox="0 0 9 1" fill="currentColor">
                                                                <path d="M9 1H5.14286H3.85714H0V1.50201e-05H3.85714L5.14286 0L9 1.50201e-05V1Z"></path>
                                                            </svg>
                                                        </span>
                                                        <input type="text" name="number" value="<?= $value->quantity ?>">
                                                        <span class="btn-quantity" onclick="handleUpdate('<?= $value->id ?>','increase')">
                                                            <svg class="d-inline-block" width="9" height="9" viewBox="0 0 9 9" fill="currentColor">
                                                                <path d="M9 5.14286H5.14286V9H3.85714V5.14286H0V3.85714H3.85714V0H5.14286V3.85714H9V5.14286Z"></path>
                                                            </svg>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tf-cart-item_total" cart-data-title="Total">
                                                <div class="cart-total">
                                                    <?php
                                                    if ($value->price_sale != null) {
                                                        $total = intval($value->price_sale) * intval($value->quantity);
                                                        echo number_format($total) . " VNĐ";
                                                    } else {
                                                        $total = intval($value->price) * intval($value->quantity);
                                                        echo number_format($total) . " VNĐ";
                                                    }
                                                    ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach;  ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4">Không có sản phẩm</td>
                                        </tr>
                                    <?php endif;?>
                                </tbody>
                            </table>
                        </form>
                    </div>
                    <div class="tf-page-cart-footer">
                        <div class="tf-cart-footer-inner">
                            <div class="tf-page-cart-checkout">
                                
                                <div class="tf-cart-totals-discounts">
                                    <h3>Subtotal</h3>
                                    <span class="total-value">
                                            <?php
                                                $total = 0; // Initialize $total to 0
                                                foreach ($data as $key => $value) {
                                                    if ($value->price_sale != null) {
                                                        $total += intval($value->price_sale) * intval($value->quantity);
                                                    } else {
                                                        $total += intval($value->price) * intval($value->quantity);
                                                    }
                                                }
                                                echo number_format($total) . " VNĐ";
                                            ?>
                                    </span>
                                </div>
                                <div class="cart-checkbox">
                                    <input type="checkbox" class="tf-check" id="check-agree">
                                    <label for="check-agree" class="fw-4">
                                        I agree with the <a href="terms-conditions.html">terms and conditions</a>
                                    </label>
                                </div>
                                <div class="cart-checkout-btn">
                                <?php if(count($data) > 0): ?>
                                    <a href="#" id="btn-check-out"
                                     class="tf-btn w-100 btn-fill animate-hover-btn radius-3 justify-content-center">
                                        <span>Check out</span>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Footer -->
        <?php include 'app/Views/Users/layouts/footer.php' ?>
        <!-- /Footer -->

    </div>



    <!-- gotop -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 286.138;"></path>
        </svg>
    </div>
    <!-- /gotop -->















    <!-- Javascript -->
    <script type="text/javascript" src="assets/Users/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="assets/Users/js/jquery.min.js"></script>
    <script type="text/javascript" src="assets/Users/js/swiper-bundle.min.js"></script>
    <script type="text/javascript" src="assets/Users/js/carousel.js"></script>
    <script type="text/javascript" src="assets/Users/js/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="assets/Users/js/lazysize.min.js"></script>
    <script type="text/javascript" src="assets/Users/js/count-down.js"></script>
    <script type="text/javascript" src="assets/Users/js/wow.min.js"></script>
    <script type="text/javascript" src="assets/Users/js/multiple-modal.js"></script>
    <script type="text/javascript" src="assets/Users/js/main.js"></script>

    <script>
        function handleUpdate(cart_detail_id, action) {
            if (action == "delete") {
                let check = confirm("Bạn có muốn xóa không?")
                if (!check) {
                    return
                }
            }

            let formData = new FormData();
            formData.append('cart_detail_id', cart_detail_id)
            formData.append('action', action)

            fetch('<?= BASE_URL ?>?act=update-to-cart', {
                    method: "POST",
                    body: formData

                })
                .then(response => response.json())
                .then(data => {
                    // console.log(data)
                    // showCart(data)
                    window.location.reload();
                })
        }

                $("#btn-check-out").click(function(event) {
                event.preventDefault();
                if ($("#check-agree").is(":checked")) {
                    window.location.replace("<?= BASE_URL ?>?act=check-out");
                } else {
                    alert("Vui lòng đồng ý điều khoản");
                }
            });
    </script>





</body>


<!-- Mirrored from themesflat.co/html/ecomus/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 06 Nov 2024 14:42:11 GMT -->

</html>