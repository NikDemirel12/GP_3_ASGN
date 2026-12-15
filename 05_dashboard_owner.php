<?php
session_start();
include("04_db_connect.php");

// 1. Pastikan user dah log masuk
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'owner') {
        $user_id = $_SESSION['user_id'];
    } else {
        header("Location: 02_login.php");
        exit();
    }
} else {
    header("Location: 02_login.php");
    exit();
}


// 2. Kira Total Managers dan Total Cashiers dari jadual user
$mgr_sql = "SELECT COUNT(user_id) AS total_managers FROM user WHERE role = 'manager'";
$mgr_result = mysqli_query($conn, $mgr_sql);
$mgr_rows = mysqli_fetch_all($mgr_result, MYSQLI_ASSOC);
$total_managers = 0;
if (count($mgr_rows) > 0) {
    $total_managers = $mgr_rows[0]['total_managers'];
}

$csh_sql = "SELECT COUNT(user_id) AS total_cashiers FROM user WHERE role = 'cashier'";
$csh_result = mysqli_query($conn, $csh_sql);
$csh_rows = mysqli_fetch_all($csh_result, MYSQLI_ASSOC);
$total_cashiers = 0;
if (count($csh_rows) > 0) {
    $total_cashiers = $csh_rows[0]['total_cashiers'];
}

// 3. Ambil kadar caj dari jadual discount
$disc_sql = "SELECT * FROM discount WHERE discount_id = 1";
$disc_result = mysqli_query($conn, $disc_sql);
$disc_rows = mysqli_fetch_all($disc_result, MYSQLI_ASSOC);

$gift_box_fee = 0;
$card_surcharge_rate = 0;
if (count($disc_rows) > 0) {
    $gift_box_fee = $disc_rows[0]['gift_box_fee'];
    $card_surcharge_rate = $disc_rows[0]['card_surcharge_rate'];
}

// 4. Tarik semua transaksi jualan dan kira jumlah sebenar dari nilai mentah
$sales_sql = "SELECT sale.*,
              SUM(sale_item.unit_price * sale_item.quantity) AS subtotal
              FROM sale
              LEFT JOIN sale_item
              ON sale.sale_id = sale_item.sale_id
              GROUP BY sale.sale_id
              ORDER BY sale.sale_datetime ASC";
$sales_result = mysqli_query($conn, $sales_sql);
$sales_rows = mysqli_fetch_all($sales_result, MYSQLI_ASSOC);

$total_sales = 0;
$total_transactions = count($sales_rows);

// Sediakan array jumlah jualan mengikut bulan (1 hingga 12)
$monthly_sales = array();
for ($m = 1; $m <= 12; $m++) {
    $monthly_sales[$m] = 0;
}

for ($i = 0; $i < count($sales_rows); $i++) {
    $subtotal = $sales_rows[$i]['subtotal'];
    if ($subtotal == NULL) {
        $subtotal = 0;
    }

    $qty_rate = $sales_rows[$i]['quantity_discount_rate'];
    if ($qty_rate == NULL) {
        $qty_rate = 0;
    }

    $qty_discount = $subtotal * ($qty_rate / 100);
    $after_discount = $subtotal - $qty_discount;

    $applied_gift_box = 0;
    if ($sales_rows[$i]['gift_box'] == 1) {
        $applied_gift_box = $gift_box_fee;
    }

    $before_surcharge = $after_discount + $applied_gift_box;

    $surcharge = 0;
    if ($sales_rows[$i]['payment_method'] == "credit card") {
        $surcharge = $before_surcharge * ($card_surcharge_rate / 100);
    }

    $final_amount = $before_surcharge + $surcharge;
    $total_sales = $total_sales + $final_amount;

    $month_num = (int) date("n", strtotime($sales_rows[$i]['sale_datetime']));
    if ($month_num >= 1) {
        if ($month_num <= 12) {
            $monthly_sales[$month_num] = $monthly_sales[$month_num] + $final_amount;
        }
    }
}

// Cari nilai tertinggi bulanan untuk peratus lebar bar
$max_month_val = 0;
for ($m = 1; $m <= 12; $m++) {
    if ($monthly_sales[$m] > $max_month_val) {
        $max_month_val = $monthly_sales[$m];
    }
}

$month_names = array(
    1 => "January", 2 => "February", 3 => "March", 4 => "April",
    5 => "May", 6 => "June", 7 => "July", 8 => "August",
    9 => "September", 10 => "October", 11 => "November", 12 => "December"
);

// 5. Semak butang laporan mana yang ditekan untuk dipaparkan di dashboard ini
$active_report = "";
$cashier_report_rows = array();
$product_report_rows = array();
$member_report_rows = array();

if (isset($_POST['view_cashier_report'])) {
    $active_report = "cashier";

    $csh_rep_sql = "SELECT user.user_id,
                    user.full_name AS cashier_name,
                    COUNT(sale.sale_id) AS total_orders,
                    SUM(sale_item.unit_price * sale_item.quantity) AS raw_subtotal
                    FROM user
                    LEFT JOIN sale
                    ON user.user_id = sale.cashier_user_id
                    LEFT JOIN sale_item
                    ON sale.sale_id = sale_item.sale_id
                    WHERE user.role = 'cashier'
                    GROUP BY user.user_id, user.full_name
                    ORDER BY user.full_name ASC";
    $csh_rep_result = mysqli_query($conn, $csh_rep_sql);
    if ($csh_rep_result) {
        $cashier_report_rows = mysqli_fetch_all($csh_rep_result, MYSQLI_ASSOC);
    }
}

if (isset($_POST['view_product_report'])) {
    $active_report = "product";

    $prod_rep_sql = "SELECT product.product_id,
                     product.product_name,
                     product.normal_price,
                     SUM(sale_item.quantity) AS total_qty,
                     SUM(sale_item.unit_price * sale_item.quantity) AS total_amount
                     FROM product
                     LEFT JOIN sale_item
                     ON product.product_id = sale_item.product_id
                     GROUP BY product.product_id, product.product_name, product.normal_price
                     ORDER BY product.product_id ASC";
    $prod_rep_result = mysqli_query($conn, $prod_rep_sql);
    if ($prod_rep_result) {
        $product_report_rows = mysqli_fetch_all($prod_rep_result, MYSQLI_ASSOC);
    }
}

if (isset($_POST['view_member_report'])) {
    $active_report = "member";

    $mem_rep_sql = "SELECT member.member_id,
                    member.full_name AS member_name,
                    member.phone,
                    COUNT(sale.sale_id) AS total_orders,
                    SUM(sale_item.unit_price * sale_item.quantity) AS total_spent
                    FROM member
                    LEFT JOIN sale
                    ON member.member_id = sale.member_id
                    LEFT JOIN sale_item
                    ON sale.sale_id = sale_item.sale_id
                    GROUP BY member.member_id, member.full_name, member.phone
                    ORDER BY member.member_id ASC";
    $mem_rep_result = mysqli_query($conn, $mem_rep_sql);
    if ($mem_rep_result) {
        $member_report_rows = mysqli_fetch_all($mem_rep_result, MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Owner Dashboard - Sweet Box Bakery</title>
</head>
<body>

    <h2>Owner Dashboard</h2>
    <p>Welcome, Owner.</p>

    <!-- 1. Ringkasan Perniagaan (4 Kotak Utama) -->
    <table border="1" cellpadding="15" cellspacing="0" width="760">
        <tr align="center">
            <th width="25%">TOTAL MANAGERS</th>
            <th width="25%">TOTAL CASHIERS</th>
            <th width="25%">TOTAL SALES (RM)</th>
            <th width="25%">TOTAL ORDERS</th>
        </tr>
        <tr align="center">
            <td><b><?php echo $total_managers; ?></b></td>
            <td><b><?php echo $total_cashiers; ?></b></td>
            <td><b>RM <?php echo number_format($total_sales, 2); ?></b></td>
            <td><b><?php echo $total_transactions; ?> Receipts</b></td>
        </tr>
    </table>

    <br>
    <hr>

    <!-- 2. Sales Overview (Graf Bar HTML) -->
    <h3>SALES OVERVIEW (MONTHLY)</h3>
    <table cellpadding="6" cellspacing="0">
        <?php
        for ($m = 1; $m <= 12; $m++) {
            $val = $monthly_sales[$m];
            $bar_percent = 0;
            if ($max_month_val > 0) {
                $bar_percent = round(($val / $max_month_val) * 100);
            }
            $empty_percent = 100 - $bar_percent;
        ?>
        <tr>
            <td width="110"><b><?php echo $month_names[$m]; ?> :</b></td>
            <td>
                <table border="1" cellpadding="8" cellspacing="0" width="250">
                    <tr>
                        <?php
                        if ($bar_percent == 0) {
                        ?>
                            <td width="100%"></td>
                        <?php
                        } else {
                            if ($bar_percent == 100) {
                        ?>
                            <td bgcolor="grey" width="100%"></td>
                        <?php
                            } else {
                        ?>
                            <td bgcolor="grey" width="<?php echo $bar_percent; ?>%"></td>
                            <td width="<?php echo $empty_percent; ?>%"></td>
                        <?php
                            }
                        }
                        ?>
                    </tr>
                </table>
            </td>
            <td>RM <?php echo number_format($val, 2); ?></td>
        </tr>
        <?php
        }
        ?>
    </table>

    <br>
    <hr>

    <!-- 3. Butang Navigasi & Laporan Terus di Dashboard -->
    <table cellpadding="4" cellspacing="0">
        <tr>
            <td>
                <form method="post" action="08_manager.php">
                    <input type="submit" value="Manager Management">
                </form>
            </td>
            <td>
                <form method="post" action="05_dashboard_owner.php">
                    <input type="submit" name="view_cashier_report" value="Sales Report by Cashier">
                </form>
            </td>
            <td>
                <form method="post" action="05_dashboard_owner.php">
                    <input type="submit" name="view_product_report" value="Sales Report by Product">
                </form>
            </td>
            <td>
                <form method="post" action="05_dashboard_owner.php">
                    <input type="submit" name="view_member_report" value="Sales Report by Member">
                </form>
            </td>
            <td>
                <form method="post" action="27_logout.php">
                    <input type="submit" value="Logout">
                </form>
            </td>
        </tr>
    </table>

    <?php if ($active_report == "cashier") { ?>
        <br>
        <hr>
        <h3>SALES REPORT BY CASHIER</h3>
        <table border="1" cellpadding="8" cellspacing="0" width="760">
            <tr>
                <th>Cashier ID</th>
                <th>Cashier Name</th>
                <th>Total Orders</th>
                <th>Total Sales (RM)</th>
            </tr>
            <?php
            $csh_grand_total = 0;
            for ($i = 0; $i < count($cashier_report_rows); $i++) {
                $orders = $cashier_report_rows[$i]['total_orders'];
                if ($orders == NULL) {
                    $orders = 0;
                }
                $amount = $cashier_report_rows[$i]['raw_subtotal'];
                if ($amount == NULL) {
                    $amount = 0;
                }
                $csh_grand_total = $csh_grand_total + $amount;
            ?>
            <tr>
                <td><?php echo "STF" . str_pad($cashier_report_rows[$i]['user_id'], 6, "0", STR_PAD_LEFT); ?></td>
                <td><?php echo $cashier_report_rows[$i]['cashier_name']; ?></td>
                <td align="center"><?php echo $orders; ?></td>
                <td align="right">RM <?php echo number_format($amount, 2); ?></td>
            </tr>
            <?php } ?>
            <?php if (count($cashier_report_rows) == 0) { ?>
            <tr>
                <td colspan="4" align="center">No cashier sales records found.</td>
            </tr>
            <?php } ?>
            <tr>
                <td colspan="3" align="right"><b>Total All Cashiers:</b></td>
                <td align="right"><b>RM <?php echo number_format($csh_grand_total, 2); ?></b></td>
            </tr>
        </table>
    <?php } ?>

    <?php if ($active_report == "product") { ?>
        <br>
        <hr>
        <h3>SALES REPORT BY PRODUCT</h3>
        <table border="1" cellpadding="8" cellspacing="0" width="760">
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Normal Price (RM)</th>
                <th>Units Sold</th>
                <th>Total Sales (RM)</th>
            </tr>
            <?php
            $prod_grand_total = 0;
            for ($i = 0; $i < count($product_report_rows); $i++) {
                $qty = $product_report_rows[$i]['total_qty'];
                if ($qty == NULL) {
                    $qty = 0;
                }
                $amount = $product_report_rows[$i]['total_amount'];
                if ($amount == NULL) {
                    $amount = 0;
                }
                $prod_grand_total = $prod_grand_total + $amount;
            ?>
            <tr>
                <td><?php echo "PRD" . str_pad($product_report_rows[$i]['product_id'], 6, "0", STR_PAD_LEFT); ?></td>
                <td><?php echo $product_report_rows[$i]['product_name']; ?></td>
                <td align="right">RM <?php echo number_format($product_report_rows[$i]['normal_price'], 2); ?></td>
                <td align="center"><?php echo $qty; ?></td>
                <td align="right">RM <?php echo number_format($amount, 2); ?></td>
            </tr>
            <?php } ?>
            <?php if (count($product_report_rows) == 0) { ?>
            <tr>
                <td colspan="5" align="center">No product sales records found.</td>
            </tr>
            <?php } ?>
            <tr>
                <td colspan="4" align="right"><b>Total All Products:</b></td>
                <td align="right"><b>RM <?php echo number_format($prod_grand_total, 2); ?></b></td>
            </tr>
        </table>
    <?php } ?>

    <?php if ($active_report == "member") { ?>
        <br>
        <hr>
        <h3>SALES REPORT BY MEMBER</h3>
        <table border="1" cellpadding="8" cellspacing="0" width="760">
            <tr>
                <th>Member ID</th>
                <th>Member Name</th>
                <th>Phone</th>
                <th>Total Orders</th>
                <th>Total Spent (RM)</th>
            </tr>
            <?php
            $mem_grand_total = 0;
            for ($i = 0; $i < count($member_report_rows); $i++) {
                $orders = $member_report_rows[$i]['total_orders'];
                if ($orders == NULL) {
                    $orders = 0;
                }
                $spent = $member_report_rows[$i]['total_spent'];
                if ($spent == NULL) {
                    $spent = 0;
                }
                $mem_grand_total = $mem_grand_total + $spent;
            ?>
            <tr>
                <td><?php echo "MEM" . str_pad($member_report_rows[$i]['member_id'], 6, "0", STR_PAD_LEFT); ?></td>
                <td><?php echo $member_report_rows[$i]['member_name']; ?></td>
                <td><?php echo $member_report_rows[$i]['phone']; ?></td>
                <td align="center"><?php echo $orders; ?></td>
                <td align="right">RM <?php echo number_format($spent, 2); ?></td>
            </tr>
            <?php } ?>
            <?php if (count($member_report_rows) == 0) { ?>
            <tr>
                <td colspan="5" align="center">No member sales records found.</td>
            </tr>
            <?php } ?>
            <tr>
                <td colspan="4" align="right"><b>Total All Members:</b></td>
                <td align="right"><b>RM <?php echo number_format($mem_grand_total, 2); ?></b></td>
            </tr>
        </table>
    <?php } ?>

</body>
</html>