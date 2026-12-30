
<?php
session_start();

include('config/config.php');
include('config/checklogin.php');
include('config/code-generator.php');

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
// ADD PRODUCT
// =====================================

if (isset($_POST['addProduct'])) {

    $prod_name = trim($_POST['prod_name'] ?? '');
    $prod_code = trim($_POST['prod_code'] ?? '');
    $prod_desc = trim($_POST['prod_desc'] ?? '');
    $prod_price = trim($_POST['prod_price'] ?? '');
    $prod_category = trim($_POST['prod_category'] ?? '');

    $prod_id = $_POST['prod_id'] ?? '';

    if (
        $prod_name === '' ||
        $prod_code === '' ||
        $prod_desc === '' ||
        $prod_price === '' ||
        $prod_category === ''
    ) {
        $err = "Please fill in all required fields.";

    } elseif (!in_array($prod_category, $categories, true)) {

        $err = "Invalid product category selected.";

    } elseif (!is_numeric($prod_price) || (float)$prod_price < 0) {

        $err = "Please enter a valid product price.";

    } elseif (
        !isset($_FILES['prod_img']) ||
        $_FILES['prod_img']['error'] !== UPLOAD_ERR_OK
    ) {

        $err = "Please upload a valid product image.";

    } else {

        // =====================================
        // VALIDATE IMAGE
        // =====================================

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
            // IMAGE UPLOAD DIRECTORY
            // =====================================

            $uploadDir = __DIR__ . '/assets/img/products/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // =====================================
            // KEEP ORIGINAL IMAGE NAME
            // =====================================

            $originalName = basename($_FILES['prod_img']['name']);

            // Remove unsafe characters from filename
            $fileNameWithoutExtension = pathinfo(
                $originalName,
                PATHINFO_FILENAME
            );

            $extension = $allowedTypes[$imageInfo['mime']];

            // Sanitize filename
            $safeName = preg_replace(
                '/[^a-zA-Z0-9_-]/',
                '_',
                $fileNameWithoutExtension
            );

            $safeName = trim($safeName, '_');

            if ($safeName === '') {
                $err = "Invalid image filename. Please rename the image and try again.";
            } else {

                // Standardize extension according to actual image type
                $prod_img = $safeName . '.' . $extension;

                $uploadPath = $uploadDir . $prod_img;

                // =====================================
                // PREVENT OVERWRITING EXISTING IMAGES
                // =====================================

                if (file_exists($uploadPath)) {

                    $err = "An image with this filename already exists. Please use a different filename.";

                } else {

                    // =====================================
                    // MOVE IMAGE TO COMMON PRODUCTS FOLDER
                    // =====================================

                    if (!move_uploaded_file(
                        $_FILES['prod_img']['tmp_name'],
                        $uploadPath
                    )) {

                        $err = "Image upload failed. Please try again.";

                    } else {

                        // =====================================
                        // INSERT PRODUCT INTO DATABASE
                        // =====================================

                        $postQuery = "INSERT INTO rpos_products
                            (
                                prod_id,
                                prod_code,
                                prod_name,
                                prod_category,
                                prod_img,
                                prod_desc,
                                prod_price
                            )
                            VALUES (?, ?, ?, ?, ?, ?, ?)";

                        try {

                            $postStmt = $mysqli->prepare($postQuery);

                            $postStmt->bind_param(
                                'sssssss',
                                $prod_id,
                                $prod_code,
                                $prod_name,
                                $prod_category,
                                $prod_img,
                                $prod_desc,
                                $prod_price
                            );

                            $postStmt->execute();
                            $postStmt->close();

                            // Redirect after successful insertion
                            header("Location: add_product.php?success=1");
                            exit();

                        } catch (mysqli_sql_exception $e) {

                            // Remove uploaded image if DB insertion fails
                            if (file_exists($uploadPath)) {
                                unlink($uploadPath);
                            }

                            error_log(
                                "Product insertion failed: " . $e->getMessage()
                            );

                            $err = "Unable to add product. Please try again.";
                        }
                    }
                }
            }
        }
    }
}

// =====================================
// SUCCESS MESSAGE
// =====================================

if (isset($_GET['success'])) {
    $success = "Product added successfully.";
}

require_once('partials/_head.php');

?>

<body>

<?php require_once('partials/_sidebar.php'); ?>

<div class="main-content">

    <?php require_once('partials/_topnav.php'); ?>

    <div
        style="background-image: url(assets/img/theme/restro00.jpg);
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

                        <h3>Add New Product</h3>

                    </div>

                    <div class="card-body">

                        <?php if (isset($err)) { ?>

                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($err); ?>
                            </div>

                        <?php } ?>

                        <?php if (isset($success)) { ?>

                            <div class="alert alert-success">
                                <?php echo htmlspecialchars($success); ?>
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
                                        required
                                    >

                                    <input
                                        type="hidden"
                                        name="prod_id"
                                        value="<?php echo htmlspecialchars($prod_id); ?>"
                                    >

                                </div>

                                <div class="col-md-6">

                                    <label>Product Code</label>

                                    <input
                                        type="text"
                                        name="prod_code"
                                        value="<?php echo htmlspecialchars($alpha . '-' . $beta); ?>"
                                        class="form-control"
                                        required
                                    >

                                </div>

                            </div>

                            <hr>

                            <!-- PRODUCT CATEGORY -->

                            <div class="form-row mt-3">

                                <div class="col-md-6">

                                    <label>Product Category</label>

                                    <select
                                        name="prod_category"
                                        class="form-control"
                                        required
                                    >

                                        <option value="" selected disabled>
                                            Choose category
                                        </option>

                                        <?php foreach ($categories as $category) { ?>

                                            <option value="<?php echo htmlspecialchars($category); ?>">
                                                <?php echo htmlspecialchars($category); ?>
                                            </option>

                                        <?php } ?>

                                    </select>

                                </div>

                            </div>

                            <hr>

                            <!-- PRODUCT IMAGE AND PRICE -->

                            <div class="form-row mt-3">

                                <div class="col-md-6">

                                    <label>Product Image</label>

                                    <input
                                        type="file"
                                        name="prod_img"
                                        class="form-control"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        required
                                    >

                                    <small class="text-muted">
                                        JPG, PNG or WEBP. Maximum size: 5 MB.
                                        Original filename will be used.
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
                                    ></textarea>

                                </div>

                            </div>

                            <br>

                            <button
                                type="submit"
                                name="addProduct"
                                class="btn btn-success"
                            >
                                Add Product
                            </button>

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
