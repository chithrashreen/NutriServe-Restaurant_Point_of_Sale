
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="NutriServe Restaurant POS">
    <meta name="author" content="NutriServe">
    <title>NutriServe - Restaurant POS</title>

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="../admin/assets/img/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../admin/assets/img/icons/nutriserve-favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../admin/assets/img/icons/nutri-servefavicon-16x16.png">
    <link rel="manifest" href="../admin/assets/img/icons/site.webmanifest">
    <link rel="mask-icon" href="../admin/assets/img/icons/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">

    <!-- NutriServe CSS -->
    <link rel="stylesheet" href="../admin/assets/css/nutriserve.css">

    <!-- Icons -->
    <link href="assets/vendor/nucleo/css/nucleo.css" rel="stylesheet">
    <link href="assets/vendor/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">

    <!-- Argon CSS -->
    <link type="text/css" href="assets/css/argon.css?v=1.0.0" rel="stylesheet">

    <!-- SweetAlert -->
    <script src="assets/js/swal.js"></script>

    <?php if (isset($success) && trim((string)$success) !== '') { ?>
        <script>
            setTimeout(function() {
                swal("Success", <?php echo json_encode($success); ?>, "success");
            }, 100);
        </script>
    <?php } ?>

    <?php if (isset($err) && trim((string)$err) !== '') { ?>
        <script>
            setTimeout(function() {
                swal("Failed", <?php echo json_encode($err); ?>, "error");
            }, 100);
        </script>
    <?php } ?>

    <?php if (isset($info) && trim((string)$info) !== '') { ?>
        <script>
            setTimeout(function() {
                swal("Success", <?php echo json_encode($info); ?>, "info");
            }, 100);
        </script>
    <?php } ?>

    <script>
        function getCustomer(val) {
            $.ajax({
                type: "POST",
                url: "customer_ajax.php",
                data: 'custName=' + val,
                success: function(data) {
                    $('#customerID').val(data);
                }
            });
        }
    </script>

</head>
</html>
