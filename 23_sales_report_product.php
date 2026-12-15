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

// filter product
$product_sql = "SELECT product_id, product_name
                FROM product
                ORDER BY product_name ASC";
$product_result = mysqli_query($conn, $product_sql);
$product_list   = mysqli_fetch_all($product_result, MYSQLI_ASSOC);

//tahun
$year_sql = "SELECT DISTINCT YEAR(sale.sale_datetime) AS year
             FROM sale
             ORDER BY year DESC";
$year_result = mysqli_query($conn, $year_sql);
$year        = mysqli_fetch_all($year_result, MYSQLI_ASSOC);


$selected_product = "all";
$selected_month   = "all";
$selected_year    = "all";

$sql = "SELECT sale_item.*,
        sale.sale_id,
        DATE_FORMAT(sale.sale_datetime, '%d %b %Y') AS date_formatted,
        DATE_FORMAT(sale.sale_datetime, '%h:%i %p') AS time_formatted,
        product.product_name,
        sale_item.unit_price * sale_item.quantity AS line_total
        FROM sale_item
        INNER JOIN sale    ON sale_item.sale_id    = sale.sale_id
        INNER JOIN product ON sale_item.product_id = product.product_id
        WHERE sale.sale_id > 0";


if (isset($_POST['filter'])) {
    $selected_product = $_POST['product'];
    $selected_month   = $_POST['month'];
    $selected_year    = $_POST['year'];

    if ($selected_product == "all") {
    } else {
        $sql = $sql . " AND sale_item.product_id = '$selected_product'";
    }

    if ($selected_month == "all" || $selected_month == "") {
    } else {
        $sql = $sql . " AND MONTH(sale.sale_datetime) = '$selected_month'";
    }

    if ($selected_year == "all" || $selected_year == "") {
    } else {
        $sql = $sql . " AND YEAR(sale.sale_datetime) = '$selected_year'";
    }
}

$sql = $sql . " ORDER BY sale.sale_datetime DESC, sale.sale_id DESC";

$result     = mysqli_query($conn, $sql);
$sales_list = mysqli_fetch_all($result, MYSQLI_ASSOC);


$total_transactions = count($sales_list);
$total_quantity     = 0;
$grand_total        = 0;

for ($i = 0; $i < count($sales_list); $i++) {
    $total_quantity = $total_quantity + $sales_list[$i]['quantity'];
    $grand_total    = $grand_total + $sales_list[$i]['line_total'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sales Report by Product - Sweet Box Bakery</title>
</head>
<body>

    <?php include("11_nav_manager.php"); ?>

    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Sales Report by Product</h2>

    <form method="POST" action="23_sales_report_product.php">
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <td>Product</td>
                <td>
                    <select name="product">
                        <option value="all">All</option>
                        <?php for ($i = 0; $i < count($product_list); $i++) { ?>
                            <option value="<?php echo $product_list[$i]['product_id']; ?>"
                                <?php if ($selected_product == $product_list[$i]['product_id']) { echo "selected"; } ?>>
                                <?php echo $product_list[$i]['product_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Month</td>
                <td>
                    <select name="month">
                        <option value="all">All</option>
                        <?php for ($i = 1; $i <= 12; $i++) { ?>
                            <option value="<?php echo $i; ?>"
                                <?php if ($selected_month == $i) { echo "selected"; } ?>>
                                <?php echo $i; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Year</td>
                <td>
                    <select name="year">
                        <option value="all">All</option>
                        <?php for ($i = 0; $i < count($year); $i++) { ?>
                            <option value="<?php echo $year[$i]['year']; ?>"
                                <?php if ($selected_year == $year[$i]['year']) { echo "selected"; } ?>>
                                <?php echo $year[$i]['year']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
        </table>
        <br>
        <input name="filter" type="submit" value="Filter Report">
    </form>

    <hr>

    <h3>Sales by Product</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Receipt No.</th>
            <th>Date / Time</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Unit Price Charged</th>
            <th>Line Total</th>
            <th>Action</th>
        </tr>

        <?php for ($i = 0; $i < count($sales_list); $i++) { ?>
        <tr>
            <td><?php echo "INV" . str_pad($sales_list[$i]['sale_id'], 6, "0", STR_PAD_LEFT); ?></td>
            <td><?php echo $sales_list[$i]['date_formatted'] . " " . $sales_list[$i]['time_formatted']; ?></td>
            <td><?php echo $sales_list[$i]['product_name']; ?></td>
            <td align="right"><?php echo $sales_list[$i]['quantity']; ?></td>
            <td align="right">RM <?php echo number_format($sales_list[$i]['unit_price'], 2); ?></td>
            <td align="right">RM <?php echo number_format($sales_list[$i]['line_total'], 2); ?></td>
            <td align="center">
                <form method="POST" action="25_reprint.php">
                    <input type="hidden" name="sale_id" value="<?php echo $sales_list[$i]['sale_id']; ?>">
                    <input type="submit" value="Reprint Receipt">
                </form>
            </td>
        </tr>
        <?php } ?>

        <?php if (count($sales_list) == 0) { ?>
        <tr>
            <td colspan="7" align="center">No sales records found.</td>
        </tr>
        <?php } ?>
    </table>

    <p>Total Quantity: <b><?php echo $total_quantity; ?></b></p>
    <p>Total Line Total: <b>RM <?php echo number_format($grand_total, 2); ?></b></p>
    <p>Number of Transactions: <b><?php echo $total_transactions; ?></b></p>
    <p>Total Amount: <b>RM <?php echo number_format($grand_total, 2); ?></b></p>

    <hr>

    <form method="POST" action="06_dashboard_manager.php">
        <input type="submit" value="Back to Manager Dashboard">
    </form>

</body>
</html>