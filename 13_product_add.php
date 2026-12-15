<?php
session_start();
include("04_db_connect.php");

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'manager') {
        $user_id = $_SESSION['user_id'];
    } else {
        header("Location: 02_login.php");
        exit();
    }
} else {
    header("Location: 02_login.php");
    exit();
}


$product_id = "";
$product_name = "";
$normal_price = "";
$page_title = "Add Product";
$button_name = "Add Product";
$error = "";


if (isset($_POST['edit_id'])) {
    $product_id = $_POST['edit_id'];
    $page_title = "Edit Product";
    $button_name = "Update Product";


    $sql = "SELECT * FROM product WHERE product_id = '$product_id'";
    $result = mysqli_query($conn, $sql);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);


    if (count($rows) > 0) {
        $product_name = $rows[0]['product_name'];
        $normal_price = $rows[0]['normal_price'];
    }
}


//validation
if (isset($_POST['save_product'])) {
    
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $normal_price = $_POST['normal_price'];


    if ($product_name == "") {
        $error = "Product name is required.";

    } elseif ($normal_price == "") {
        $error = "Unit price is required.";

    } elseif (is_numeric($normal_price) == false) {
        $error = "Unit price must be a valid number.";

    } elseif ($normal_price <= 0) {
        $error = "Unit price must be more than 0.";
    }


    if ($error == "") {
        
        if ($product_id == "") {
            $sql = "INSERT INTO product (product_name, normal_price) 
                    VALUES ('$product_name', '$normal_price')";

        } else {
            $sql = "UPDATE product SET 
                    product_name = '$product_name', 
                    normal_price = '$normal_price' 
                    WHERE product_id = '$product_id'";
        }


        if (mysqli_query($conn, $sql)) {

            header("Location: 12_product.php");
            exit();

        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Box Bakery</title>
</head>
<body>

    <?php include("11_nav_manager.php"); ?>

    <h1>Sweet Box Bakery</h1>
    <hr>
    
    <h2><?php echo $page_title; ?></h2>

<?php
    if ($error == "") {
    echo "";
    } else {
    echo "<p style='color:red;'><b>$error</b></p>";
    }
?>

    <form method="post" action="13_product_add.php">
        
        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

        <table border="1">
            <tr>
                <td>Product Name</td>
                <td><input type="text" name="product_name" value="<?php echo $product_name; ?>"></td>
            </tr>
            <tr>
                <td>Normal Unit Price (RM)</td>
                <td><input type="text" name="normal_price" value="<?php echo $normal_price; ?>"></td>
            </tr>
        </table>
        
        <br>
        <input type="submit" name="save_product" value="<?php echo $button_name; ?>">
        
    </form>

    <hr>

    <form method="post" action="12_product.php">
        <input type="submit" value="Back to Product Directory">
    </form>

</body>
</html>