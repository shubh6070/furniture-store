<?php
include("../includes/admin-auth.php");
include("../includes/db.php");
// COUNTS
$product_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
$order_count   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
$user_count    = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', Arial;
    background: #f1f3f6;
}

/* LAYOUT */
.container {
    display: flex;
}
h2 {
    margin-bottom: 20px;
    font-size: 28px;
    color: #db5f1c;
    position: relative;
    padding-left: 10px;
}

/* MAIN */
.main {
    flex: 1;
    padding: 25px;
}

/* HEADER */
.header {
    background: #fff;
    padding: 18px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

/* CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 20px;
}

.card {
    background: #fff;
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    margin-bottom: 10px;
    color: #555;
}

.card p {
    font-size: 26px;
    font-weight: bold;
    color: #f39c12;
}
</style>
</head>

<body>

<?php include("sidebar.php"); ?>

    <!-- MAIN -->
    <div class="main">

        <div class="header">
            <h2>Welcome Admin 👋</h2>
            <p>Manage your furniture store easily</p>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Total Products</h3>
                <p><?php echo $product_count; ?></p>
            </div>

            <div class="card">
                <h3>Total Orders</h3>
                <p><?php echo $order_count; ?></p>
            </div>

            <div class="card">
                <h3>Total Users</h3>
                <p><?php echo $user_count; ?></p>
            </div>

        </div>

    </div>


<script>
function toggleMenu() {
    var menu = document.getElementById("submenu");
    var arrow = document.getElementById("arrow");

    if (menu.style.display === "block") {
        menu.style.display = "none";
        arrow.innerHTML = "▼";
    } else {
        menu.style.display = "block";
        arrow.innerHTML = "▲";
    }
}
</script>

</body>
</html>