<style>
/* SIDEBAR */
.sidebar {
    width: 230px;
    height: 100vh;
    background: linear-gradient(180deg, #2c3e50, #1a252f);
    color: #fff;
    padding: 20px;
    position: fixed;
}

/* TITLE */
.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
}

/* LINKS */
.sidebar a, .menu-title {
    display: block;
    padding: 12px;
    color: #fff;
    text-decoration: none;
    margin-bottom: 10px;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

/* HOVER */
.sidebar a:hover, .menu-title:hover {
    background: #f39c12;
}

/* SUBMENU */
.submenu {
    display: none;
    padding-left: 15px;
}

.submenu a {
    font-size: 14px;
    background: #34495e;
}

.submenu a:hover {
    background: #f39c12;
}

/* MAIN FIX (IMPORTANT) */
.main {
    margin-left: 250px;
    padding: 20px;
}
</style>


<div class="sidebar">
    <h1>Admin Panel</h1>

    <a href="dashboard.php">🏠 Dashboard</a>

    <!-- PRODUCTS DROPDOWN -->
    <div class="menu-title" onclick="toggleMenu()">
        📦 Products <span id="arrow">▼</span>
    </div>

        <div id="submenu" class="submenu">
            <a href="add-product.php">➕ Add Product</a>
            <a href="manage-products.php">📋 Manage Products</a>
        </div>


    <a href="manage-orders.php">🧾 Orders</a>
    <a href="manage-users.php">👤 Users</a>
    <a href="contact_messages.php">👁️ Contact message</a>
    <a href="analytics.php">📊 Analytics</a>
    <a href="logout.php">🚪 Logout</a>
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