
<?php
session_start();

include('config/config.php');
include('config/checklogin.php');

check_login();

// =====================================
// PRODUCT CATEGORIES
// =====================================

$categories = [
    'Breakfast',
    'Main Course',
    'Snacks & Starters',
    'Soups',
    'Salads',
    'Beverages',
    'Curries & Gravies',
    'Breads & Millets',
    'Rice & Biriyani',
    'Desserts & Sweets',
    'Fruits',
    'Vegetables'
];

// =====================================
// GET PRODUCT ID
// =====================================

if (!isset($_GET['update']) || trim($_GET['update']) === '') {
    header("Location: products.php");
    exit();
}

$update = $_GET['update'];

// =====================================
// FETCH EXISTING PRODUCT
// =====================================

$query = "SELECT * FROM rpos_products WHERE prod_id = ?";

$stmt = $mysqli->prepare($query);
$stmt->bind_param('s', $update);
$stmt->execute();

$prod = $stmt->get_result()->fetch_object();
$stmt->close();

if (!$prod) {
    header("Location: products.php");
    exit();
}

// =====================================
// UPDATE PRODUCT
// =====================================

if (isset($_POST['UpdateProduct'])) {

    $prod_code = trim($_POST['prod_code'] ?? '');
    $prod_name = trim($_POST['prod_name'] ?? '');
    $prod_category = trim($_POST['prod_category'] ?? '');
    $prod_desc = trim($_POST['prod_desc'] ?? '');
    $prod_price = trim($_POST['prod_price'] ?? '');

    if (
        $prod_code === '' ||
        $prod_name === '' ||
        $prod_category === '' ||
        $prod_desc === '' ||
        $prod_price === ''
    ) {

        $err = "Please fill in all required fields.";

    } elseif (!in_array($prod_category, $categories, true)) {

        $err = "Invalid product category selected.";

    } elseif (!is_numeric($prod_price) || (float)$prod_price < 0) {

        $err = "Please enter a valid product price.";

    } else {

        // Preserve existing image by default
        $prod_img = $prod->prod_img;
        $newImagePath = null;
        $oldImagePath = null;

        // =====================================
        // PROCESS NEW IMAGE IF SELECTED
        // =====================================

        if (
            isset($_FILES['prod_img']) &&
            $_FILES['prod_img']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['prod_img']['error'] !== UPLOAD_ERR_OK) {

                $err = "Image upload failed. Please try again.";

            } else {

                $allowedTypes = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp'
                ];

                $imageInfo = getimagesize($_FILES['prod_img']['tmp_name']);

                if (
                    $imageInfo === false ||
                    !isset($allowedTypes[$imageInfo['mime']]) ||
                    $_FILES['prod_img']['size'] > 5 * 1024 * 1024
                ) {

                    $err = "Only JPG, PNG and WEBP images up to 5 MB are allowed.";

                } else {

                    // =====================================
                    // COMMON PRODUCT IMAGE DIRECTORY
                    // =====================================

                    $uploadDir = __DIR__ . '/assets/img/products/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    // =====================================
                    // ORIGINAL IMAGE NAME
                    // =====================================

                    $originalName = basename($_FILES['prod_img']['name']);

                    $fileNameWithoutExtension = pathinfo(
                        $originalName,
                        PATHINFO_FILENAME
                    );

                    $extension = $allowedTypes[$imageInfo['mime']];

                    $safeName = preg_replace(
                        '/[^a-zA-Z0-9_-]/',
                        '_',
                        $fileNameWithoutExtension
                    );

                    $safeName = trim($safeName, '_');

                    if ($safeName === '') {

                        $err = "Invalid image filename. Please rename the image and try again.";

                    } else {

                        $prod_img = $safeName . '.' . $extension;

                        $newImagePath = $uploadDir . $prod_img;

                        // =====================================
                        // CHECK EXISTING IMAGE NAME
                        // =====================================

                        $sameImage = (
                            !empty($prod->prod_img) &&
                            basename($prod->prod_img) === $prod_img
                        );

                        if (
                            file_exists($newImagePath) &&
                            !$sameImage
                        ) {

                            $err = "An image with this filename already exists. Please use a different filename.";

                        } elseif (!$sameImage) {

                            if (!move_uploaded_file(
                                $_FILES['prod_img']['tmp_name'],
                                $newImagePath
                            )) {

                                $err = "Unable to upload the new image.";

                            } else {

                                $oldImagePath = __DIR__
                                    . '/assets/img/products/'
                                    . basename($prod->prod_img ?? '');

                            }

                        } else {

                            // Same filename selected again.
                            // Existing file is retained.
                            $newImagePath = null;

                        }
                    }
                }
            }
        }

        // =====================================
        // UPDATE DATABASE
        // =====================================

        if (!isset($err)) {

            try {

                $postQuery = "UPDATE rpos_products
                              SET prod_code = ?,
                                  prod_name = ?,
                                  prod_category = ?,
                                  prod_img = ?,
                                  prod_desc = ?,
                                  prod_price = ?
                              WHERE prod_id = ?";

                $postStmt = $mysqli->prepare($postQuery);

                $postStmt->bind_param(
                    'sssssss',
                    $prod_code,
                    $prod_name,
                    $prod_category,
                    $prod_img,
                    $prod_desc,
                    $prod_price,
                    $update
                );

                $postStmt->execute();
                $postStmt->close();

                // =====================================
                // DELETE OLD IMAGE AFTER SUCCESS
                // =====================================

                if (
                    $newImagePath !== null &&
                    $oldImagePath !== null &&
                    is_file($oldImagePath) &&
                    realpath($oldImagePath) !== realpath($newImagePath)
                ) {

                    unlink($oldImagePath);

                }

                header("Location: products.php?updated=1");
                exit();

            } catch (mysqli_sql_exception $e) {

                // Remove newly uploaded image if DB update fails
                if (
                    $newImagePath !== null &&
                    is_file($newImagePath)
                ) {

                    unlink($newImagePath);

                }

                error_log("Product update failed: " . $e->getMessage());

                $err = "Unable to update product. Please try again.";
            }
        }
    }

    // Reload product information for the form after validation errors
    $query = "SELECT * FROM rpos_products WHERE prod_id = ?";

    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('s', $update);
    $stmt->execute();

    $prod = $stmt->get_result()->fetch_object();
    $stmt->close();
}

// =====================================
// LOAD PAGE
// =====================================

require_once('partials/_head.php');

?>

<body>

<?php require_once('partials/_sidebar.php'); ?>

<div class="main-content">

    <?php require_once('partials/_topnav.php'); ?>

    <div
        style="background-image: url(assets/img/admindash.jpeg);
               background-size: cover;"
        class="header pb-8 pt-5 pt-md-8"
    >

        <span class="mask bg-gradient-dark opacity-8"></span>

        <div class="container-fluid">
            <div class="header-body"></div>
        </div>

    </div>

    <div class="container-fluid mt--8">

        <div class="row">

            <div class="col">

                <div class="card shadow">

                    <div class="card-header border-0">

                        <h3>Update Product</h3>

                    </div>

                    <div class="card-body">

                        <?php if (isset($err)) { ?>

                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($err); ?>
                            </div>

                        <?php } ?>

                        <form method="POST" enctype="multipart/form-data">

                            <!-- PRODUCT NAME AND CODE -->

                            <div class="form-row">

                                <div class="col-md-6">

                                    <label>Product Name</label>

                                    <input
                                        type="text"
                                        name="prod_name"
                                        class="form-control"
                                        value="<?php echo htmlspecialchars($prod->prod_name); ?>"
                                        required
                                    >

                                </div>

                                <div class="col-md-6">

                                    <label>Product Code</label>

                                    <input
                                        type="text"
                                        name="prod_code"
                                        class="form-control"
                                        value="<?php echo htmlspecialchars($prod->prod_code); ?>"
                                        required
                                    >

                                </div>

                            </div>

                            <hr>

                            <!-- PRODUCT CATEGORY -->

                            <div class="form-row">

                                <div class="col-md-6">

                                    <label>Product Category</label>

                                    <select
                                        name="prod_category"
                                        class="form-control"
                                        required
                                    >

                                        <option value="" disabled>
                                            Choose category
                                        </option>

                                        <?php foreach ($categories as $category) { ?>

                                            <option
                                                value="<?php echo htmlspecialchars($category); ?>"
                                                <?php echo ($prod->prod_category === $category) ? 'selected' : ''; ?>
                                            >

                                                <?php echo htmlspecialchars($category); ?>

                                            </option>

                                        <?php } ?>

                                    </select>

                                </div>

                            </div>

                            <hr>

                            <!-- PRODUCT IMAGE AND PRICE -->

                            <div class="form-row">

                                <div class="col-md-6">

                                    <label>Current Product Image</label>

                                    <div class="mb-2">

                                        <img
                                            src="assets/img/products/<?php echo rawurlencode(basename($prod->prod_img ?? '')); ?>"
                                            alt="Current product image"
                                            style="width:120px;height:120px;object-fit:cover;"
                                            class="img-thumbnail"
                                            onerror="this.onerror=null;this.src='assets/img/products/default.jpg';"
                                        >

                                    </div>

                                    <label>Upload New Image (Optional)</label>

                                    <input
                                        type="file"
                                        name="prod_img"
                                        class="form-control"
                                        accept=".jpg,.jpeg,.png,.webp"
                                    >

                                    <small class="text-muted">
                                        Leave empty to retain the current image.
                                        Images are saved in the common products folder.
                                        Maximum size: 5 MB.
                                    </small>

                                </div>

                                <div class="col-md-6">

                                    <label>Product Price (₹)</label>

                                    <input
                                        type="number"
                                        name="prod_price"
                                        class="form-control"
                                        min="0"
                                        step="0.01"
                                        value="<?php echo htmlspecialchars($prod->prod_price); ?>"
                                        required
                                    >

                                </div>

                            </div>

                            <hr>

                            <!-- PRODUCT DESCRIPTION -->

                            <div class="form-row">

                                <div class="col-md-12">

                                    <label>Product Description</label>

                                    <textarea
                                        rows="5"
                                        name="prod_desc"
                                        class="form-control"
                                        required
                                    ><?php echo htmlspecialchars($prod->prod_desc); ?></textarea>

                                </div>

                            </div>

                            <br>

                            <button
                                type="submit"
                                name="UpdateProduct"
                                class="btn btn-success"
                            >
                                Update Product
                            </button>

                            <a
                                href="products.php"
                                class="btn btn-secondary"
                            >
                                Cancel
                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

        <?php require_once('partials/_footer.php'); ?>

    </div>

</div>

<?php require_once('partials/_scripts.php'); ?>

</body>
</html>
