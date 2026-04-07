<?php
session_start();
include("../includes/db.php");
include("../includes/admin-auth.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* ===== BASIC STATS ===== */
$total_orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
$total_products = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));

$rev_q = mysqli_query($conn, "SELECT SUM(total_price) as total FROM orders");
$revenue = mysqli_fetch_assoc($rev_q)['total'] ?? 0;

/* ===== LAST 30 DAYS DATA ===== */
$dates = [];
$orders_data = [];
$revenue_data = [];

for($i = 29; $i >= 0; $i--){

    $date = date("Y-m-d", strtotime("-$i days"));
    $dates[] = date("d M", strtotime($date));

    // Orders
    $o = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE DATE(created_at)='$date'");
    $orders_data[] = mysqli_fetch_assoc($o)['total'];

    // Revenue
    $r = mysqli_query($conn, "SELECT SUM(total_price) as total FROM orders WHERE DATE(created_at)='$date'");
    $revenue_data[] = mysqli_fetch_assoc($r)['total'] ?: 0;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Analytics Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI';
    background: #eef2f7;
}

/* MAIN */
.main {
    padding: 30px;
}

/* TITLE */
h2 {
    margin-bottom: 25px;
    color: #2c3e50;
}

/* CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    padding: 25px;
    border-radius: 12px;
    color: #fff;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

.card h3 {
    margin-bottom: 10px;
}

.card p {
    font-size: 28px;
    font-weight: bold;
}

/* COLORS */
.orders { background: linear-gradient(135deg, #3498db, #6dd5fa); }
.products { background: linear-gradient(135deg, #9b59b6, #c084fc); }
.revenue { background: linear-gradient(135deg, #27ae60, #6ee7b7); }

/* CHARTS */
.charts {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    margin-top: 30px;
}

.chart-box {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.chart-box h3 {
    margin-bottom: 15px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .charts {
        grid-template-columns: 1fr;
    }
}
</style>

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main">

<h2>📊 Analytics Dashboard</h2>

<!-- CARDS -->
<div class="cards">

    <div class="card orders">
        <h3>Total Orders</h3>
        <p><?php echo $total_orders; ?></p>
    </div>

    <div class="card products">
        <h3>Total Products</h3>
        <p><?php echo $total_products; ?></p>
    </div>

    <div class="card revenue">
        <h3>Total Revenue</h3>
        <p>₹<?php echo $revenue; ?></p>
    </div>

</div>

<!-- CHARTS -->
<div class="charts">

    <!-- LINE -->
    <div class="chart-box">
        <h3>📈 Orders (Last 30 Days)</h3>
        <canvas id="ordersChart"></canvas>
    </div>

    <!-- DOUGHNUT -->
    <div class="chart-box">
        <h3>💰 Revenue Overview</h3>
        <canvas id="revenueChart"></canvas>
    </div>

</div>

</div>

<script>

// LINE CHART
new Chart(document.getElementById('ordersChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [{
            label: 'Orders',
            data: <?php echo json_encode($orders_data); ?>,
            borderColor: '#3498db',
            backgroundColor: 'rgba(52,152,219,0.2)',
            borderWidth: 2,
            tension: 0.3,
            fill: true
        }]
    }
});

// DOUGHNUT CHART
new Chart(document.getElementById('revenueChart'), {
    type: 'doughnut',
    data: {
        labels: ['Revenue'],
        datasets: [{
            data: [<?php echo array_sum($revenue_data); ?>],
            backgroundColor: ['#27ae60']
        }]
    }
});

</script>

</body>
</html>