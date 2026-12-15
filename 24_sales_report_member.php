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

//filter member
$member_sql = "SELECT member_id, full_name
               FROM member
               ORDER BY full_name ASC";
$member_result = mysqli_query($conn, $member_sql);
$member_list   = mysqli_fetch_all($member_result, MYSQLI_ASSOC);

//tahun
$year_sql = "SELECT DISTINCT YEAR(sale.sale_datetime) AS year
             FROM sale
             ORDER BY year DESC";
$year_result = mysqli_query($conn, $year_sql);
$year        = mysqli_fetch_all($year_result, MYSQLI_ASSOC);


$selected_member = "all";
$selected_month  = "all";
$selected_year   = "all";


$sql = "SELECT sale.*,
        member.full_name,
        user.full_name AS cashier_name,
        DATE_FORMAT(sale.sale_datetime, '%d %b %Y') AS date_formatted,
        DATE_FORMAT(sale.sale_datetime, '%h:%i %p') AS time_formatted,
        SUM(sale_item.unit_price * sale_item.quantity) AS subtotal
        FROM sale
        LEFT JOIN member
        ON sale.member_id = member.member_id
        LEFT JOIN user
        ON sale.cashier_user_id = user.user_id
        LEFT JOIN sale_item
        ON sale.sale_id = sale_item.sale_id
        WHERE sale.sale_id > 0";


if (isset($_POST['filter'])) {
    $selected_member = trim($_POST['member']);
    $selected_month  = $_POST['month'];
    $selected_year   = $_POST['year'];

    if ($selected_member == "") {
    } else {
        $clean_id = (int) str_ireplace("MEM", "", $selected_member);
        if ($clean_id > 0) {
            $sql = $sql . " AND (sale.member_id = '$clean_id' OR member.full_name = '$selected_member' OR member.phone = '$selected_member')";
        } else {
            $sql = $sql . " AND (member.full_name = '$selected_member' OR member.phone = '$selected_member')";
        }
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

$sql = $sql . " GROUP BY sale.sale_id, member.full_name, user.full_name
                ORDER BY sale.sale_datetime DESC";

$result     = mysqli_query($conn, $sql);
$sales_list = mysqli_fetch_all($result, MYSQLI_ASSOC);

//untuk total
$total_transactions = count($sales_list);
$grand_total        = 0;

for ($i = 0; $i < count($sales_list); $i++) {
    $subtotal = $sales_list[$i]['subtotal'];
    if ($subtotal == NULL) {
        $subtotal = 0;
    }

    $discount_rate = $sales_list[$i]['quantity_discount_rate'];
    if ($discount_rate == NULL) {
        $discount_rate = 0;
    }

    if ($discount_rate > 1) {
        $discount_amount = $subtotal * ($discount_rate / 100);
    } else {
        $discount_amount = $subtotal * $discount_rate;
    }

    $after_discount = $subtotal - $discount_amount;

    $gift_box_fee = 0;
    if ($sales_list[$i]['gift_box'] == 1) {
        $gift_box_fee = 4;
    }

    $before_surcharge = $after_discount + $gift_box_fee;

    $surcharge = 0;
    if ($sales_list[$i]['payment_method'] == "credit card") {
        $surcharge = $before_surcharge * 0.02;
    }

    $row_total   = $before_surcharge + $surcharge;
    $grand_total = $grand_total + $row_total;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sales Report by Member - Sweet Box Bakery</title>
</head>
<body>

    <?php include("11_nav_manager.php"); ?>

    <h1>Sweet Box Bakery</h1>
    <hr>
    <h2>Sales Report by Member</h2>


    <form method="POST" action="24_sales_report_member.php">
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <td>Member</td>
                <td>
                    <select name="member">
                        <option value="all">All</option>
                        <?php for ($i = 0; $i < count($member_list); $i++) { ?>
                            <option value="<?php echo "MEM" . str_pad($member_list[$i]['member_id'], 4, "0", STR_PAD_LEFT); ?>"
                                <?php if ($selected_member == "MEM" . str_pad($member_list[$i]['member_id'], 4, "0", STR_PAD_LEFT)) { echo "selected"; } ?>>
                                <?php echo "MEM" . str_pad($member_list[$i]['member_id'], 4, "0", STR_PAD_LEFT) . " - " . $member_list[$i]['full_name']; ?>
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

    <h3>Sales by Member</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Receipt No.</th>
            <th>Date / Time</th>
            <th>Member</th>
            <th>Cashier</th>
            <th>Total Amount</th>
            <th>Action</th>
        </tr>

        <?php for ($i = 0; $i < count($sales_list); $i++) {
            $subtotal = $sales_list[$i]['subtotal'];
            if ($subtotal == NULL) {
                $subtotal = 0;
            }

            $discount_rate = $sales_list[$i]['quantity_discount_rate'];
            if ($discount_rate == NULL) {
                $discount_rate = 0;
            }

            if ($discount_rate > 1) {
                $discount_amount = $subtotal * ($discount_rate / 100);
            } else {
                $discount_amount = $subtotal * $discount_rate;
            }

            $after_discount = $subtotal - $discount_amount;

            $gift_box_fee = 0;
            if ($sales_list[$i]['gift_box'] == 1) {
                $gift_box_fee = 4;
            }

            $before_surcharge = $after_discount + $gift_box_fee;

            $surcharge = 0;
            if ($sales_list[$i]['payment_method'] == "credit card") {
                $surcharge = $before_surcharge * 0.02;
            }

            $total_amount = $before_surcharge + $surcharge;
        ?>
        <tr>
            <td><?php echo "INV" . str_pad($sales_list[$i]['sale_id'], 6, "0", STR_PAD_LEFT); ?></td>
            <td><?php echo $sales_list[$i]['date_formatted'] . " " . $sales_list[$i]['time_formatted']; ?></td>
            <?php
            if ($sales_list[$i]['member_id'] == NULL) {
                echo "<td>Walk-in</td>";
            } else {
                $mem_code = "MEM" . str_pad($sales_list[$i]['member_id'], 4, "0", STR_PAD_LEFT);
                echo "<td>" . $mem_code . " - " . $sales_list[$i]['full_name'] . "</td>";
            }
            ?>
            <td><?php echo $sales_list[$i]['cashier_name']; ?></td>
            <td align="right">RM <?php echo number_format($total_amount, 2); ?></td>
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
            <td colspan="6" align="center">No sales records found.</td>
        </tr>
        <?php } ?>
    </table>

    <p>Number of Transactions: <b><?php echo $total_transactions; ?></b></p>
    <p>Total Amount: <b>RM <?php echo number_format($grand_total, 2); ?></b></p>

    <hr>

    <form method="POST" action="07_dashboard_cashier.php">
        <input type="submit" value="Back to Dashboard">
    </form>

</body>
</html>
