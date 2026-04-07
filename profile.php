<?php
include_once("includes/header.php");
include_once("includes/db.php");

if(!isset($_SESSION['user'])){
    echo "<h2 style='text-align:center;'>Please Login First</h2>";
    exit();
}

$user_email = $_SESSION['user'];
$user_q = mysqli_query($conn, "SELECT * FROM users WHERE email='$user_email'");
$user = mysqli_fetch_assoc($user_q);
?>

<style>
.profile { padding:40px; background:#f5f6fa; }

.user-box {
    background:#fff;
    padding:20px;
    border-radius:10px;
    margin-bottom:30px;
}

/* TABLE */
.order-table {
    width:100%;
    border-collapse:collapse;
    background:#fff;
}

.order-table th {
    background:#2c3e50;
    color:#fff;
}

.order-table th, .order-table td {
    padding:12px;
    text-align:center;
}

.order-table tr:nth-child(even){
    background:#f2f2f2;
}

/* IMAGE */
.product-img {
    width:70px;
    height:60px;
    object-fit:cover;
    border-radius:5px;
}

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
.review-btn {
    padding:6px 10px;
    background:green;
    color:#fff;
    text-decoration:none;
    border-radius:5px;
}
</style>

<div class="profile">

<!-- USER INFO -->
<div class="user-box">
    <h2>My Profile</h2>
    <p><b>Name:</b> <?php echo $user['name']; ?></p>
    <p><b>Email:</b> <?php echo $user['email']; ?></p>
    <p><b>Address:</b> 
        <?php echo $user['village'].", ".$user['city']." - ".$user['pincode']; ?>
    </p>
</div>

<!-- ORDERS -->
<h2>My Orders</h2>

<table class="order-table">
<tr>
    <th>ID</th>
    <th>Product</th>
    <th>Image</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Status</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php
$order_q = mysqli_query($conn,
"SELECT * FROM orders WHERE user_id='".$user['id']."' ORDER BY id DESC"
);

if(mysqli_num_rows($order_q) == 0){
    echo "<tr><td colspan='8'>No Orders Found</td></tr>";
}

while($order = mysqli_fetch_assoc($order_q)){

    // FETCH PRODUCT
    $product = null;
    if(!empty($order['product_id'])){
        $product_q = mysqli_query($conn,
            "SELECT * FROM products WHERE id='".$order['product_id']."'"
        );
        $product = mysqli_fetch_assoc($product_q);
    }

    $status = strtolower($order['status'] ?: 'pending');
?>

<tr>
<td>#<?php echo $order['id']; ?></td>

<td><?php echo $product['name'] ?? 'Product Removed'; ?></td>

<td>
<?php if($product && !empty($product['image'])){ ?>
    <img src="uploads/<?php echo $product['image']; ?>" class="product-img">
<?php } else { echo "-"; } ?>
</td>

<td><?php echo $order['quantity']; ?></td>

<td>₹<?php echo $order['total_price']; ?></td>

<td>
<span class="status <?php echo $status; ?>">
    <?php echo $order['status'] ?: 'Pending'; ?>
</span>
</td>

<td><?php echo date("d M Y", strtotime($order['created_at'])); ?></td>

<td>
<?php if($order['status'] == 'Delivered'){ ?>
    <a href="review.php?product_id=<?php echo $order['product_id']; ?>" class="review-btn">
        Review
    </a>
<?php } else { echo "-"; } ?>
</td>

</tr>

<?php } ?>

</table>

</div>

<?php include("includes/footer.php"); ?>