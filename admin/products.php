
<?php
session_start();

include('config/config.php');
include('config/checklogin.php');

check_login();

// =====================================
// DELETE PRODUCT
// =====================================

if (isset($_GET['delete'])) {

    $id = trim($_GET['delete']);

    if ($id !== '') {

        try {

            $deleteQuery = "DELETE FROM rpos_products WHERE prod_id = ?";

            $stmt = $mysqli->prepare($deleteQuery);
            $stmt->bind_param('s', $id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $stmt->close();

                header("Location: products.php?deleted=1");
                exit();

            } else {

                $stmt->close();

                header("Location: products.php?delete_error=1");
                exit();
            }

        } catch (mysqli_sql_exception $e) {

            error_log("Product deletion failed: " . $e->getMessage());

            header("Location: products.php?delete_error=1");
            exit();
        }
    }
}

// =====================================
// STATUS MESSAGES
// =====================================

if (isset($_GET['deleted'])) {
    $success = "Product deleted successfully.";
}

if (isset($_GET['updated'])) {
    $success = "Product updated successfully.";
}

if (isset($_GET['delete_error'])) {
    $err = "Unable to delete product. Please try again.";
}

require_once('partials/_head.php');

?>

<body>

<?php require_once('partials/_sidebar.php'); ?>

<div class="main-content">

    <?php require_once('partials/_topnav.php'); ?>

    <!-- HEADER -->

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

    <!-- PAGE CONTENT -->

    <div class="container-fluid mt--8">

        <div class="row">

            <div class="col">

                <div class="card shadow">

                    <div class="card-header border-0">

                        <h3 class="mb-3">Manage Products</h3>

                        <a href="add_product.php" class="btn btn-outline-success">

                            <i class="fas fa-utensils"></i>
                            Add New Product

                        </a>

                    </div>

                    <!-- ALERT MESSAGES -->

                    <div class="card-body pb-0">

                        <?php if (isset($success)) { ?>

                            <div class="alert alert-success">
                                <?php echo htmlspecialchars($success); ?>
                            </div>

                        <?php } ?>

                        <?php if (isset($err)) { ?>

                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($err); ?>
                            </div>

                        <?php } ?>

                    </div>

                    <!-- PRODUCT TABLE -->

                    <div class="table-responsive">

                        <table class="table align-items-center table-flush">

                            <thead class="thead-light">

                                <tr>

                                    <th scope="col">Image</th>
                                    <th scope="col">Product Code</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Actions</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php

                                $query = "SELECT * FROM rpos_products ORDER BY prod_category, prod_name";

                                $stmt = $mysqli->prepare($query);
                                $stmt->execute();

                                $res = $stmt->get_result();

                                if ($res->num_rows > 0) {

                                    while ($prod = $res->fetch_object()) {

                                        // Image filename from database
                                        $imageFilename = basename($prod->prod_img ?? '');

                                        $imageDirectory = __DIR__ . '/assets/img/products/';

                                        if (
                                            $imageFilename !== '' &&
                                            is_file($imageDirectory . $imageFilename)
                                        ) {

                                            $imagePath = 'assets/img/products/' .
                                                rawurlencode($imageFilename);

                                        } else {

                                            $imagePath = 'assets/img/products/default.jpg';

                                        }

                                ?>

                                        <tr>

                                            <!-- PRODUCT IMAGE -->

                                            <td>

                                                <img
                                                    src="<?php echo htmlspecialchars($imagePath); ?>"
                                                    alt="<?php echo htmlspecialchars($prod->prod_name); ?>"
                                                    height="60"
                                                    width="60"
                                                    class="img-thumbnail"
                                                    style="object-fit:cover;"
                                                    onerror="this.onerror=null;this.src='assets/img/products/default.jpg';"
                                                >

                                            </td>

                                            <!-- PRODUCT CODE -->

                                            <td>
                                                <?php echo htmlspecialchars($prod->prod_code); ?>
                                            </td>

                                            <!-- PRODUCT NAME -->

                                            <td>
                                                <?php echo htmlspecialchars($prod->prod_name); ?>
                                            </td>

                                            <!-- CATEGORY -->

                                            <td>
                                                <span class="badge badge-info">
                                                    <?php echo htmlspecialchars($prod->prod_category); ?>
                                                </span>
                                            </td>

                                            <!-- PRICE -->

                                            <td>
                                                ₹<?php echo number_format((float)$prod->prod_price, 2); ?>
                                            </td>

                                            <!-- ACTIONS -->

                                            <td>

                                                <a
                                                    href="update_product.php?update=<?php echo urlencode($prod->prod_id); ?>"
                                                    class="btn btn-sm btn-primary mb-1"
                                                >

                                                    <i class="fas fa-edit"></i>
                                                    Update

                                                </a>

                                                <a
                                                    href="products.php?delete=<?php echo urlencode($prod->prod_id); ?>"
                                                    class="btn btn-sm btn-danger mb-1"
                                                    onclick="return confirm('Are you sure you want to delete this product?');"
                                                >

                                                    <i class="fas fa-trash"></i>
                                                    Delete

                                                </a>

                                            </td>

                                        </tr>

                                <?php

                                    }

                                } else {

                                ?>

                                    <tr>

                                        <td colspan="6" class="text-center">

                                            No products available.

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

            </div>

        </div>

        <?php require_once('partials/_footer.php'); ?>

    </div>

</div>

<?php require_once('partials/_scripts.php'); ?>

</body>
</html>
