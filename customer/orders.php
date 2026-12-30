
<?php
session_start();

include('config/config.php');
include('config/checklogin.php');

check_login();

require_once('partials/_head.php');
?>

<body>

<?php require_once('partials/_sidebar.php'); ?>

<div class="main-content">

    <?php require_once('partials/_topnav.php'); ?>

    <style>
        :root {
            --ns-orange: #FF6F00;
            --ns-orange-dark: #E66300;
            --ns-orange-light: #FFF1E6;
            --ns-background: #F8F9FB;
            --ns-text: #343A40;
            --ns-muted: #89939E;
        }

        body {
            background: var(--ns-background);
            color: var(--ns-text);
        }

        .order-wrapper {
            padding: 25px;
        }

        .order-hero {
            background:
                linear-gradient(
                    110deg,
                    rgba(42, 35, 27, .88),
                    rgba(42, 35, 27, .55)
                ),
                url("../assets/img/background.png")
                center/cover no-repeat;

            border-radius: 16px;
            padding: 35px;
            margin-bottom: 28px;
        }

        .order-hero h2 {
            color: #fff;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .order-hero p {
            color: rgba(255,255,255,.85);
            font-size: 14px;
            margin: 0;
        }

        .order-card {
            background: #fff;
            border: 1px solid #F0F1F3;
            border-radius: 15px;
            box-shadow: 0 4px 16px rgba(0,0,0,.035);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .order-card-header {
            padding: 22px 25px;
            border-bottom: 1px solid #EDF0F3;
        }

        .order-card-header h3 {
            font-size: 17px;
            font-weight: 700;
            color: #30343B;
            margin: 0;
        }

        .order-card-header p {
            color: var(--ns-muted);
            font-size: 12px;
            margin: 5px 0 0;
        }

        .product-table {
            margin: 0;
        }

        .product-table thead th {
            background: #FAFAFA;
            color: #747D88;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 16px 20px;
            border-top: none;
            border-bottom: 1px solid #EDF0F3;
            white-space: nowrap;
        }

        .product-table tbody td {
            padding: 15px 20px;
            vertical-align: middle;
            font-size: 13px;
            color: #535D68;
            border-top: 1px solid #F2F3F5;
        }

        .product-table tbody tr:hover {
            background: #FFFAF6;
        }

        .product-image {
            width: 65px;
            height: 65px;
            object-fit: contain;
            border-radius: 10px;
            padding: 5px;
            background: #fff;
            border: 1px solid #F0F1F3;
        }

        .product-name {
            color: #343A40;
            font-weight: 700;
        }

        .product-price {
            color: var(--ns-orange-dark);
            font-weight: 700;
            white-space: nowrap;
        }

        .product-code {
            color: #89939E;
            font-size: 12px;
        }

        .order-btn {
            background: var(--ns-orange);
            color: #fff !important;
            border: none;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .order-btn:hover {
            background: var(--ns-orange-dark);
            transform: translateY(-1px);
        }

        .empty-products {
            padding: 50px 20px;
            text-align: center;
            color: var(--ns-muted);
        }

        .empty-products i {
            font-size: 35px;
            color: #D5D9DE;
            margin-bottom: 15px;
        }

        @media (max-width: 767.98px) {
            .order-wrapper {
                padding: 15px;
            }

            .order-hero {
                padding: 25px 20px;
            }

            .order-hero h2 {
                font-size: 22px;
            }

            .product-table tbody td,
            .product-table thead th {
                padding: 12px;
            }

            .product-image {
                width: 55px;
                height: 55px;
            }
        }
    </style>

    <div class="order-wrapper">

        <!-- HEADER -->

        <div class="order-hero">
            <h2>Make an Order</h2>
            <p>
                Explore our food collection and choose your favourite products.
            </p>
        </div>

        <!-- PRODUCT LIST -->

        <div class="order-card">

            <div class="order-card-header">
                <h3>
                    <i class="fas fa-utensils mr-2"
                       style="color:#FF6F00;"></i>
                    Available Products
                </h3>

                <p>
                    Select any product to continue with your order.
                </p>
            </div>

            <div class="table-responsive">

                <table class="table product-table">

                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product Code</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php

                    $ret = "
                        SELECT *
                        FROM rpos_products
                        ORDER BY created_at DESC
                    ";

                    $stmt = $mysqli->prepare($ret);
                    $stmt->execute();

                    $res = $stmt->get_result();

                    if ($res->num_rows > 0) {

                        while ($prod = $res->fetch_object()) {

                            $imageName = basename($prod->prod_img ?? '');

                            $imagePath = "../admin/assets/img/products/" . $imageName;

                            if (
                                $imageName === '' ||
                                !is_file(__DIR__ . "/../admin/assets/img/products/" . $imageName)
                            ) {
                                $imagePath = "../admin/assets/img/products/default.jpg";
                            }

                            $orderUrl = "make_oder.php?" . http_build_query([
                                'prod_id' => $prod->prod_id,
                                'prod_name' => $prod->prod_name,
                                'prod_price' => $prod->prod_price
                            ]);

                    ?>

                        <tr>

                            <td>
                                <img
                                    src="<?php echo htmlspecialchars($imagePath); ?>"
                                    alt="<?php echo htmlspecialchars($prod->prod_name); ?>"
                                    class="product-image"
                                >
                            </td>

                            <td>
                                <span class="product-code">
                                    <?php echo htmlspecialchars($prod->prod_code); ?>
                                </span>
                            </td>

                            <td>
                                <span class="product-name">
                                    <?php echo htmlspecialchars($prod->prod_name); ?>
                                </span>
                            </td>

                            <td>
                                <span class="product-price">
                                    ₹ <?php echo number_format((float)$prod->prod_price, 2); ?>
                                </span>
                            </td>

                            <td>
                                <a
                                    href="<?php echo htmlspecialchars($orderUrl); ?>"
                                    class="order-btn"
                                >
                                    <i class="fas fa-cart-plus mr-1"></i>
                                    Place Order
                                </a>
                            </td>

                        </tr>

                    <?php
                        }

                    } else {
                    ?>

                        <tr>
                            <td colspan="5">
                                <div class="empty-products">
                                    <i class="fas fa-utensils"></i>
                                    <h4>No Products Available</h4>
                                    <p>Please check again later.</p>
                                </div>
                            </td>
                        </tr>

                    <?php
                    }

                    $stmt->close();
                    ?>

                    </tbody>

                </table>

            </div>

        </div>

        <?php require_once('partials/_footer.php'); ?>

    </div>

</div>

<?php require_once('partials/_scripts.php'); ?>

</body>
</html>
