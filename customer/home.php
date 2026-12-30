
<?php
session_start();

include('config/config.php');
include('config/checklogin.php');

check_login();

$customer_id = $_SESSION['customer_id'];

require_once('partials/_head.php');
require_once('partials/_analytics.php');

// =====================================
// FETCH CUSTOMER NAME
// =====================================

$customerStmt = $mysqli->prepare(
    "SELECT customer_name FROM rpos_customers WHERE customer_id = ?"
);

if (!$customerStmt) {
    die("Unable to fetch customer details.");
}

$customerStmt->bind_param('s', $customer_id);
$customerStmt->execute();
$customerStmt->bind_result($customer_name);
$customerStmt->fetch();
$customerStmt->close();

// =====================================
// SEARCH AND CATEGORY FILTER
// =====================================

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? 'All');

$allCategories = ['All'];

$catResult = $mysqli->query(
    "SELECT DISTINCT prod_category
     FROM rpos_products
     WHERE prod_category IS NOT NULL
     AND prod_category != ''
     ORDER BY prod_category ASC"
);

if ($catResult) {
    while ($row = $catResult->fetch_assoc()) {
        $allCategories[] = $row['prod_category'];
    }
}

// Validate selected category
if ($category !== 'All' && !in_array($category, $allCategories, true)) {
    $category = 'All';
}

// =====================================
// FETCH PRODUCTS AND NUTRITION
// =====================================

$baseQuery = "
    SELECT p.*, r.serving_size_g
    FROM rpos_products p
    LEFT JOIN rpos_recipes r ON r.prod_id = p.prod_id
";

if ($search !== '' && $category !== 'All') {

    $productStmt = $mysqli->prepare(
        $baseQuery . "
        WHERE p.prod_name LIKE ?
        AND p.prod_category = ?
        ORDER BY p.prod_name ASC"
    );

    $searchTerm = "%{$search}%";
    $productStmt->bind_param('ss', $searchTerm, $category);

} elseif ($search !== '') {

    $productStmt = $mysqli->prepare(
        $baseQuery . "
        WHERE p.prod_name LIKE ?
        ORDER BY p.prod_name ASC"
    );

    $searchTerm = "%{$search}%";
    $productStmt->bind_param('s', $searchTerm);

} elseif ($category !== 'All') {

    $productStmt = $mysqli->prepare(
        $baseQuery . "
        WHERE p.prod_category = ?
        ORDER BY p.prod_name ASC"
    );

    $productStmt->bind_param('s', $category);

} else {

    $productStmt = $mysqli->prepare(
        $baseQuery . "
        ORDER BY p.prod_name ASC"
    );
}

if (!$productStmt) {
    die("Unable to load products.");
}

if (!$productStmt->execute()) {
    die("Unable to execute product query.");
}

$products = $productStmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NutriServe - Customer Home</title>

    <style>

        :root {
            --primary-color: #FF6F00;
            --bg-light: #F8F9FA;
            --text-dark: #343A40;
            --card-hover-shadow: rgba(0, 0, 0, 0.15);
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .header-custom {
            background: url("../assets/img/background.png") no-repeat center center;
            background-size: cover;
            padding: 80px 0;
            position: relative;
            color: #fff;
            z-index: 1;
            overflow: hidden;
        }

        .header-custom::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 0;
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .search-wrapper {
            max-width: 600px;
            margin: 0 auto 30px auto;
        }

        .search-box {
            display: flex;
            border: 1px solid #ccc;
            background: #fff;
            overflow: hidden;
            border-radius: 4px;
        }

        .search-box input {
            border: none;
            padding: 10px 15px;
            flex: 1;
            font-size: 1rem;
            min-width: 0;
        }

        .search-box input:focus {
            outline: none;
        }

        .search-box button {
            background: none;
            border: none;
            padding: 0 15px;
            font-size: 1.2rem;
            color: var(--text-dark);
            cursor: pointer;
        }

        .category-btn {
            border: 2px solid #fff;
            color: #fff;
            border-radius: 4px;
            padding: 6px 12px;
            margin: 2px;
            text-decoration: none;
        }

        .category-btn:hover {
            background-color: #fff;
            color: var(--primary-color);
        }

        .category-btn.active {
            background-color: #fff;
            color: var(--primary-color);
        }

        .card-custom {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #fff;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px var(--card-hover-shadow);
        }

        .card-img-top {
            width: 100%;
            height: 220px;
            object-fit: contain;
            object-position: center;
            background-color: #ffffff;
            padding: 8px;
            display: block;
            cursor: pointer;
        }

        .btn-order {
            background-color: var(--primary-color);
            color: #fff;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-order:hover {
            background-color: #e66300;
            color: #fff;
        }

        .btn-order i {
            margin-right: 8px;
        }

        .price-tag {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary-color);
        }

        .product-title {
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: .5rem;
        }

        .no-products {
            margin-top: 40px;
        }

        .clear-filter {
            color: #fff;
            display: inline-block;
            margin-top: 12px;
            text-decoration: underline;
        }

        /* Nutrition modal */

        .nutrition-modal .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 18px 50px rgba(0, 0, 0, 0.18);
        }

        .nutrition-modal .modal-header {
            border: 0;
            padding: 22px 24px 12px;
            background: #fff;
        }

        .nutrition-modal .modal-title {
            color: #252525;
            font-weight: 700;
        }

        .nutrition-modal .modal-body {
            padding: 12px 24px 24px;
        }

        .nutrition-product-name {
            color: #6c757d;
            font-size: .82rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .nutrition-serving {
            color: #6c757d;
            font-size: .9rem;
            margin-bottom: 18px;
        }

        .nutrition-energy {
            background: linear-gradient(135deg, #fff1e5, #fff8f1);
            border: 1px solid #ffe0c2;
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 16px;
        }

        .nutrition-energy-label {
            color: #9a4b0b;
            font-size: .85rem;
            font-weight: 600;
        }

        .nutrition-energy-value {
            color: #e76500;
            font-size: 2rem;
            line-height: 1.2;
            font-weight: 800;
        }

        .nutrition-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .nutrition-item {
            background: #f7f8fa;
            border: 1px solid #edf0f2;
            border-radius: 12px;
            padding: 14px;
        }

        .nutrition-item-label {
            display: block;
            color: #6c757d;
            font-size: .82rem;
            margin-bottom: 5px;
        }

        .nutrition-item-value {
            color: #252525;
            font-size: 1.2rem;
            font-weight: 700;
        }

        .nutrition-note {
            color: #7a7f85;
            font-size: .76rem;
            line-height: 1.5;
            margin: 16px 0 0;
        }

        .nutrition-trigger-hint {
            color: #737373;
            font-size: .76rem;
            margin-top: -8px;
            margin-bottom: 12px;
        }

        .nutrition-close-btn {
            background: none;
            border: none;
            font-size: 30px;
            font-weight: bold;
            color: #555;
            cursor: pointer;
            line-height: 1;
            padding: 0 5px;
        }

        .nutrition-close-btn:hover {
            color: #FF6F00;
        }

        @media (max-width: 575.98px) {

            .nutrition-modal .modal-dialog {
                margin: 12px;
            }

            .nutrition-modal .modal-body {
                padding: 10px 18px 20px;
            }

        }

    </style>

</head>

<body>

    <?php require_once('partials/_sidebar.php'); ?>

    <div class="main-content">

        <?php require_once('partials/_topnav.php'); ?>

        <!-- HEADER -->

        <div class="header-custom">

            <div class="container text-center header-content">

                <h1 class="display-4 mb-3" style="color: white;">
                    Welcome, <?php echo htmlspecialchars($customer_name ?? 'Customer'); ?>!
                </h1>

                <p class="lead mb-4">
                    What would you like to eat today?
                </p>

                <!-- SEARCH FORM -->

                <div class="search-wrapper">

                    <form method="GET" action="home.php" class="search-box">

                        <input
                            type="text"
                            name="search"
                            placeholder="Search for food or drink..."
                            value="<?php echo htmlspecialchars($search); ?>"
                        >

                        <input
                            type="hidden"
                            name="category"
                            value="<?php echo htmlspecialchars($category); ?>"
                        >

                        <button type="submit" aria-label="Search">
                            <i class="fas fa-search"></i>
                        </button>

                    </form>

                </div>

                <!-- CATEGORY FILTERS -->

                <div class="d-flex justify-content-center flex-wrap">

                    <?php foreach ($allCategories as $cat): ?>

                        <?php
                        $isActive = ($cat === $category) ? 'active' : '';

                        $params = [
                            'category' => $cat
                        ];

                        if ($search !== '') {
                            $params['search'] = $search;
                        }

                        $url = 'home.php?' . http_build_query($params);
                        ?>

                        <a
                            href="<?php echo htmlspecialchars($url); ?>"
                            class="btn btn-sm category-btn <?php echo $isActive; ?>"
                        >
                            <?php echo htmlspecialchars($cat); ?>
                        </a>

                    <?php endforeach; ?>

                </div>

                <!-- CLEAR FILTERS -->

                <?php if ($search !== '' || $category !== 'All'): ?>

                    <a href="home.php" class="clear-filter">
                        Clear search and filters
                    </a>

                <?php endif; ?>

            </div>

        </div>

        <!-- PRODUCT SECTION -->

        <div class="container mt-5 mb-5">

            <div class="row">

                <?php if ($products && $products->num_rows > 0): ?>

                    <?php while ($prod = $products->fetch_assoc()): ?>

                        <?php
                        // PRODUCT IMAGE PATH

                        $imageFilename = basename($prod['prod_img'] ?? '');

                        $imageDirectory = __DIR__ . '/../assets/img/products/';

                        $imagePath = '../assets/img/products/';

                        if (
                            $imageFilename !== '' &&
                            is_file($imageDirectory . $imageFilename)
                        ) {
                            $imagePath .= rawurlencode($imageFilename);
                        } else {
                            $imagePath .= 'default.jpg';
                        }
                        ?>

                        <div class="col-sm-6 col-md-4 col-lg-3 mb-4">

                            <div class="card card-custom h-100">

                                <img
                                    src="<?php echo htmlspecialchars($imagePath); ?>"
                                    class="card-img-top product-image"
                                    alt="<?php echo htmlspecialchars($prod['prod_name']); ?>"
                                    onerror="this.onerror=null; this.src='../assets/img/products/default.jpg';"

                                    data-name="<?php echo htmlspecialchars($prod['prod_name'], ENT_QUOTES, 'UTF-8'); ?>"

                                    data-serving="<?php echo htmlspecialchars(
                                        $prod['serving_size_g'] !== null
                                            ? number_format((float)$prod['serving_size_g'], 0)
                                            : 'Not specified',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>"

                                    data-calories="<?php echo htmlspecialchars(
                                        $prod['calories'] !== null
                                            ? number_format((float)$prod['calories'], 2)
                                            : 'N/A',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>"

                                    data-carbs="<?php echo htmlspecialchars(
                                        $prod['carbs'] !== null
                                            ? number_format((float)$prod['carbs'], 2)
                                            : 'N/A',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>"

                                    data-protein="<?php echo htmlspecialchars(
                                        $prod['protein'] !== null
                                            ? number_format((float)$prod['protein'], 2)
                                            : 'N/A',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>"

                                    data-fat="<?php echo htmlspecialchars(
                                        $prod['fat'] !== null
                                            ? number_format((float)$prod['fat'], 2)
                                            : 'N/A',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>"

                                    data-fiber="<?php echo htmlspecialchars(
                                        $prod['fiber'] !== null
                                            ? number_format((float)$prod['fiber'], 2)
                                            : 'N/A',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>"
                                >

                                <div class="nutrition-trigger-hint text-center">
                                    <i class="fas fa-heartbeat"></i>
                                    Click image to view nutrition
                                </div>

                                <div class="card-body d-flex flex-column">

                                    <div class="product-title">
                                        <?php echo htmlspecialchars($prod['prod_name']); ?>
                                    </div>

                                    <div class="price-tag mb-3">
                                        ₹<?php echo number_format((float)$prod['prod_price'], 2); ?>
                                    </div>

                                    <div class="mt-auto">

                                        <form method="GET" action="make_oder.php">

                                            <input
                                                type="hidden"
                                                name="prod_id"
                                                value="<?php echo htmlspecialchars($prod['prod_id']); ?>"
                                            >

                                            <button type="submit" class="btn btn-order w-100">
                                                <i class="fas fa-shopping-cart"></i>
                                                Place Order
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="col-12 no-products">

                        <div class="alert alert-info text-center">

                            <?php if ($search !== '' && $category !== 'All'): ?>

                                No products found matching
                                "<strong><?php echo htmlspecialchars($search); ?></strong>"
                                in category
                                "<strong><?php echo htmlspecialchars($category); ?></strong>".

                            <?php elseif ($search !== ''): ?>

                                No products found for
                                "<strong><?php echo htmlspecialchars($search); ?></strong>".

                            <?php elseif ($category !== 'All'): ?>

                                No products found in category
                                "<strong><?php echo htmlspecialchars($category); ?></strong>".

                            <?php else: ?>

                                No products available at the moment.

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </div>

        <!-- NUTRITION MODAL -->

        <div
            class="modal fade nutrition-modal"
            id="nutritionModal"
            tabindex="-1"
            aria-labelledby="nutritionModalLabel"
            aria-hidden="true"
        >

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <div>

                            <h5 class="modal-title" id="nutritionModalLabel">
                                <i class="fas fa-leaf" style="color:#FF6F00;"></i>
                                Nutrition Information
                            </h5>

                            <div class="nutrition-product-name mt-2" id="nutr-name"></div>

                        </div>

                        <button
                            type="button"
                            class="nutrition-close-btn"
                            id="closeNutritionModal"
                            aria-label="Close"
                        >
                            &times;
                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="nutrition-serving">

                            <i class="fas fa-utensils"></i>
                            Serving size:

                            <strong>
                                <span id="nutr-serving"></span>
                            </strong>

                        </div>

                        <div class="nutrition-energy">

                            <div class="nutrition-energy-label">
                                <i class="fas fa-fire"></i>
                                Energy per serving
                            </div>

                            <div class="nutrition-energy-value">

                                <span id="nutr-calories"></span>

                                <span style="font-size:1rem;font-weight:600;">
                                    kcal
                                </span>

                            </div>

                        </div>

                        <div class="nutrition-grid">

                            <div class="nutrition-item">

                                <span class="nutrition-item-label">
                                    Carbohydrates
                                </span>

                                <span class="nutrition-item-value">
                                    <span id="nutr-carbs"></span> g
                                </span>

                            </div>

                            <div class="nutrition-item">

                                <span class="nutrition-item-label">
                                    Protein
                                </span>

                                <span class="nutrition-item-value">
                                    <span id="nutr-protein"></span> g
                                </span>

                            </div>

                            <div class="nutrition-item">

                                <span class="nutrition-item-label">
                                    Fat
                                </span>

                                <span class="nutrition-item-value">
                                    <span id="nutr-fat"></span> g
                                </span>

                            </div>

                            <div class="nutrition-item">

                                <span class="nutrition-item-label">
                                    Dietary fibre
                                </span>

                                <span class="nutrition-item-value">
                                    <span id="nutr-fiber"></span> g
                                </span>

                            </div>

                        </div>

                        <p class="nutrition-note">

                            <i class="fas fa-info-circle"></i>

                            Nutrition values are estimates based on standard recipes and serving sizes.
                            Actual values may vary depending on ingredients and preparation.

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <?php require_once('partials/_footer.php'); ?>

    </div>

    <?php require_once('partials/_scripts.php'); ?>

    <!-- NUTRITION MODAL SCRIPT -->

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const modalEl = document.getElementById('nutritionModal');

        const closeButton = document.getElementById('closeNutritionModal');

        let nutritionModalInstance = null;

        // OPEN NUTRITION MODAL

        document.querySelectorAll('.product-image').forEach(function (img) {

            img.addEventListener('click', function () {

                const getValue = (attribute) => {
                    return this.getAttribute(attribute) || 'N/A';
                };

                document.getElementById('nutr-name').textContent =
                    getValue('data-name');

                const serving = getValue('data-serving');

                document.getElementById('nutr-serving').textContent =
                    serving === 'Not specified' ? serving : serving + ' g';

                document.getElementById('nutr-calories').textContent =
                    getValue('data-calories');

                document.getElementById('nutr-carbs').textContent =
                    getValue('data-carbs');

                document.getElementById('nutr-protein').textContent =
                    getValue('data-protein');

                document.getElementById('nutr-fat').textContent =
                    getValue('data-fat');

                document.getElementById('nutr-fiber').textContent =
                    getValue('data-fiber');

                // Bootstrap modal

                if (window.bootstrap && window.bootstrap.Modal) {

                    if (!nutritionModalInstance) {
                        nutritionModalInstance =
                            new window.bootstrap.Modal(modalEl);
                    }

                    nutritionModalInstance.show();

                } else if (window.jQuery && jQuery.fn.modal) {

                    jQuery(modalEl).modal('show');

                } else {

                    console.error('Bootstrap modal is unavailable.');

                }

            });

        });

        // CLOSE NUTRITION MODAL

        if (closeButton) {

            closeButton.addEventListener('click', function () {

                if (nutritionModalInstance) {

                    nutritionModalInstance.hide();

                } else if (window.jQuery && jQuery.fn.modal) {

                    jQuery(modalEl).modal('hide');

                }

            });

        }

    });
    </script>

</body>
</html>

<?php
// Close the product statement after rendering the products.
if (isset($productStmt) && $productStmt instanceof mysqli_stmt) {
    $productStmt->close();
}
?>
