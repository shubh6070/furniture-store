<?php
session_start();
include("../includes/db.php");
include("../includes/admin-auth.php"); 

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// UPDATE STATUS
if(isset($_GET['status']) && isset($_GET['id'])){
    $id = $_GET['id'];
    $status = $_GET['status'];

    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$id'");
    header("Location: manage-orders.php");
}

// FETCH DATA (FIXED)
$result = mysqli_query($conn, "
    SELECT orders.*, users.name, users.mobile, users.village, users.city, users.pincode
    FROM orders 
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
");
?>

<style>
body { margin:0; font-family:Arial; background:#f4f6f9; }

.main { padding:30px; }


/* TABLE */
table {
    width:100%;
    border-collapse:collapse;
    background:#fff;
    border-radius:10px;
    overflow:hidden;
}
h2 {
    margin-bottom: 20px;
    font-size: 28px;
    color: #db5f1c;
    position: relative;
    padding-left: 10px;
}
th {
    background:#2c3e50;
    color:#fff;
}

th, td {
    padding:12px;
    text-align:center;
}

tr:nth-child(even){ background:#f2f2f2; }

/* STATUS */
.status {
    padding:5px 10px;
    border-radius:20px;
    color:#fff;
    font-size:12px;
}

.pending { background:#e67e22; }
.placed { background:#3498db; }
.shipped { background:#9b59b6; }
.delivered { background:#27ae60; }

/* BUTTON */
.btn {
    padding:5px 8px;
    margin:2px;
    border-radius:5px;
    color:#fff;
    text-decoration:none;
    font-size:12px;
}

.place { background:#3498db; }
.ship { background:#9b59b6; }
.deliver { background:#27ae60; }

.btn:hover { opacity:0.8; }
</style>

<?php include("sidebar.php"); ?>

<div class="main">

<h2>Manage Orders</h2>

<table>
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Mobile</th>
    <th>Total</th>
    <th>Status</th>
    <th>Date</th>
    <th>Address</th>
    <th>Action</th>
</tr>

<?php
if(mysqli_num_rows($result) == 0){
    echo "<tr><td colspan='8'>No Orders Found</td></tr>";
}

while($row = mysqli_fetch_assoc($result)){
    $status = strtolower($row['status']);
?>

<tr>
<td>#<?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['mobile'] ?: '-'; ?></td>

<td>₹<?php echo $row['total_price']; ?></td>

<td>
    <span class="status <?php echo $status; ?>">
        <?php echo $row['status']; ?>
    </span>
</td>

<td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>

<td>
<?php 
echo ($row['village'] ?: '') . ", " . 
     ($row['city'] ?: '') . " - " . 
     ($row['pincode'] ?: '');
?>
</td>

<td>
    <a href="?id=<?php echo $row['id']; ?>&status=Placed" class="btn place">Placed</a>
    <a href="?id=<?php echo $row['id']; ?>&status=Shipped" class="btn ship">Shipped</a>
    <a href="?id=<?php echo $row['id']; ?>&status=Delivered" class="btn deliver">Delivered</a>
</td>
</tr>

<?php } ?>

</table>

</div>