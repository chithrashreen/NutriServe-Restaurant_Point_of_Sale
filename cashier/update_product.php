
<?php
session_start();
include('config/config.php');
include('config/checklogin.php');
include('config/code-generator.php');

check_login();

$update = $_GET['update'] ?? '';

if (empty($update)) {
    die("Invalid product ID.");
}

// Fetch existing product
$ret = "SELECT * FROM rpos_products WHERE prod_id = ?";
$stmt = $mysqli->prepare($ret);
$stmt->bind_param('s', $update);
$stmt->execute();
$res = $stmt->get_result();
$prod = $res->fetch_object();
$stmt->close();

if (!$prod) {
    die("Product not found.");
}

$err = '';
$success = '';

if (isset($_POST['UpdateProduct'])) {

    if (
        empty(trim($_POST['prod_code'])) ||
        empty(trim($_POST['prod_name'])) ||
        empty(trim($_POST['prod_desc'])) ||
        !isset($_POST['prod_price']) ||
        $_POST['prod_price'] === ''
    ) {
        $err = "Blank Values Not Accepted";
    } elseif (!is_numeric($_POST['prod_price']) || $_POST['prod_price'] < 0) {
        $err = "Please enter a valid product price.";
    } else {

        $prod_code = trim($_POST['prod_code']);
        $prod_name = trim($_POST['prod_name']);
        $prod_desc = trim($_POST['prod_desc']);
        $prod_price = $_POST['prod_price'];

        // Keep the existing image unless a new image is uploaded
        $prod_img = $prod->prod_img;

        if (
            isset($_FILES['prod_img']) &&
            $_FILES['prod_img']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['prod_img']['error'] !== UPLOAD_ERR_OK) {
                $err = "Image upload failed. Please try again.";
            } elseif ($_FILES['prod_img']['size'] > 5 * 1024 * 1024) {
                $err = "Image size must not exceed 5 MB.";
            } else {

                $tmpName = $_FILES['prod_img']['tmp_name'];
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($tmpName);

                $allowedTypes = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($allowedTypes[$mime])) {
                    $err = "Only JPG, PNG and WEBP images are allowed.";
                } else {

                    $originalName = pathinfo(
                        $_FILES['prod_img']['name'],
                        PATHINFO_FILENAME
                    );

                    $safeName = preg_replace(
                        '/[^a-zA-Z0-9_-]/',
                        '_',
                        $originalName
                    );

                    $fileName = $safeName . '.' . $allowedTypes[$mime];

                    $uploadDir = __DIR__ . '/../admin/assets/img/products/';

                    if (!is_dir($uploadDir)) {
                        $err = "Product image folder not found.";
                    } elseif (
                        file_exists($uploadDir . $fileName) &&
                        $fileName !== $prod->prod_img
                    ) {
                        $err = "An image with this filename already exists. Please rename the image.";
                    } elseif (
                        !move_uploaded_file($tmpName, $uploadDir . $fileName)
                    ) {
                        $err = "Unable to save the uploaded image.";
                    } else {
                        $prod_img = $fileName;
                    }
                }
            }
        }

        if (empty($err)) {

            $postQuery = "UPDATE rpos_products
                          SET prod_code = ?,
                              prod_name = ?,
                              prod_img = ?,
                              prod_desc = ?,
                              prod_price = ?
                          WHERE prod_id = ?";

            $postStmt = $mysqli->prepare($postQuery);

            $postStmt->bind_param(
                'ssssss',
                $prod_code,
                $prod_name,
                $prod_img,
                $prod_desc,
                $prod_price,
                $update
            );

            if ($postStmt->execute()) {
                $success = "Product Updated Successfully";
                header("refresh:1; url=products.php");
            } else {
                $err = "Please Try Again Or Try Later.";
            }

            $postStmt->close();
        }
    }
}

require_once('partials/_head.php');
?>

<body>
    <?php require_once('partials/_sidebar.php'); ?>

    <div class="main-content">

        <?php require_once('partials/_topnav.php'); ?>

        <div style="background-image: url(../admin/assets/img/theme/restro00.jpg); background-size: cover;"
             class="header pb-8 pt-5 pt-md-8">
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

                            <?php if (!empty($err)) { ?>
                                <div class="alert alert-danger">
                                    <?php echo htmlspecialchars($err); ?>
                                </div>
                            <?php } ?>

                            <?php if (!empty($success)) { ?>
                                <div class="alert alert-success">
                                    <?php echo htmlspecialchars($success); ?>
                                </div>
                            <?php } ?>

                            <form method="POST" enctype="multipart/form-data">

                                <div class="form-row">
                                    <div class="col-md-6">
                                        <label>Product Name</label>
                                        <input type="text"
                                               name="prod_name"
                                               class="form-control"
                                               value="<?php echo htmlspecialchars($prod->prod_name); ?>"
                                               required>
                                    </div>

                                    <div class="col-md-6">
                                        <label>Product Code</label>
                                        <input type="text"
                                               name="prod_code"
                                               class="form-control"
                                               value="<?php echo htmlspecialchars($prod->prod_code); ?>"
                                               required>
                                    </div>
                                </div>

                                <hr>

                                <div class="form-row">

                                    <div class="col-md-6">
                                        <label>Current Product Image</label><br>

                                        <?php if (!empty($prod->prod_img)) { ?>
                                            <img src="../admin/assets/img/products/<?php echo rawurlencode(basename($prod->prod_img)); ?>"
                                                 alt="Product Image"
                                                 style="width:100px; height:100px; object-fit:cover;">
                                        <?php } ?>

                                        <br><br>

                                        <label>Choose New Image (Optional)</label>
                                        <input type="file"
                                               name="prod_img"
                                               class="form-control"
                                               accept=".jpg,.jpeg,.png,.webp">
                                        <small>Leave empty to keep the current image.</small>
                                    </div>

                                    <div class="col-md-6">
                                        <label>Product Price</label>
                                        <input type="number"
                                               name="prod_price"
                                               class="form-control"
                                               step="0.01"
                                               min="0"
                                               value="<?php echo htmlspecialchars($prod->prod_price); ?>"
                                               required>
                                    </div>

                                </div>

                                <hr>

                                <div class="form-row">
                                    <div class="col-md-12">
                                        <label>Product Description</label>
                                        <textarea rows="5"
                                                  name="prod_desc"
                                                  class="form-control"
                                                  required><?php echo htmlspecialchars($prod->prod_desc); ?></textarea>
                                    </div>
                                </div>

                                <br>

                                <button type="submit"
                                        name="UpdateProduct"
                                        class="btn btn-success">
                                    Update Product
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
