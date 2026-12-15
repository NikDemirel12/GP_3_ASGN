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


$membership_rate = 5;
$disc_sql = "SELECT * FROM discount_setting";
$disc_result = mysqli_query($conn, $disc_sql);

if ($disc_result) {
    $disc_rows = mysqli_fetch_all($disc_result, MYSQLI_ASSOC);
    if (count($disc_rows) > 0) {
        $membership_rate = $disc_rows[0]['membership_discount_rate'];
    }
}

//cari product
$search_product = "";

if (isset($_POST['search_btn'])) {
    $search_product = trim($_POST['search_product']);
}

if ($search_product == "") {
    $sql = "SELECT * FROM product ORDER BY product_id ASC";

} else {
    // kalau user cari guna kod, buang 'PRD' dan kosong
    $clean_id = str_ireplace("PRD", "", $search_product);
    $clean_id = ltrim($clean_id, "0");

    if ($clean_id == "") {
        $sql = "SELECT * FROM product 
                WHERE product_name LIKE '%$search_product%' 
                ORDER BY product_id ASC";

    } else {
        $sql = "SELECT * FROM product 
                WHERE product_name LIKE '%$search_product%' 
                OR product_id LIKE '%$clean_id%' 
                ORDER BY product_id ASC";
    }
}

$result = mysqli_query($conn, $sql);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Directory - Sweet Box Bakery</title>
</head>
<body>

    <?php include("11_nav_manager.php"); ?>

    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Product Directory</h2>

    <form method="post" action="12_product.php">
        <table border="1">
            <tr>
                <td>Search Product by Name or ID</td>
                <td><input type="text" name="search_product" value="<?php echo $search_product; ?>"></td>
            </tr>
        </table>

        <input type="submit" name="search_btn" value="Search">
        <input type="submit" name="show_all" value="Show All">
    </form>

    <hr>

    <h3>Product List</h3>
    <table border="1">
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Normal Unit Price</th>
            <th>Member Price (<?php echo $membership_rate; ?>% Discount)</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        if (count($products) > 0) {
            for ($i = 0; $i < count($products); $i++) {
                $product_code = "PRD" . str_pad($products[$i]['product_id'], 6, "0", STR_PAD_LEFT);
                $normal_price = $products[$i]['normal_price'];
                $member_price = $normal_price - ($normal_price * ($membership_rate / 100));
                $status_label = ucfirst($products[$i]['status']);
        ?>
        <tr>
            <td><?php echo $product_code; ?></td>
            <td><?php echo $products[$i]['product_name']; ?></td>
            <td>RM<?php echo number_format($normal_price, 2); ?></td>
            <td>RM<?php echo number_format($member_price, 2); ?></td>
            <td><?php echo $status_label; ?></td>
            <td>
                <form method="post" action="13_product_add.php">
                    <input type="hidden" name="edit_id" value="<?php echo $products[$i]['product_id']; ?>">
                    <input type="submit" value="Edit">
                </form>
            </td>
        </tr>

        <?php
            }
        } else {
        ?>

        <tr>
            <td colspan="6">No product records found.</td>
        </tr>
        
        <?php
        }
        ?>
    </table>

    <hr>

    <form method="post" action="13_product_add.php">
        <input type="submit" value="Add Product">
    </form>

    <form method="post" action="06_dashboard_manager.php">
        <input type="submit" value="Back to Manager Dashboard">
    </form>

</body>
</html>