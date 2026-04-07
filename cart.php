<?php
session_start();
include_once("includes/header.php");
include_once("includes/functions.php");
include_once("includes/db.php");

/* LOGIN CHECK */
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

/* GET USER */
$user_email = $_SESSION['user'];
$user_q = mysqli_query($conn, "SELECT * FROM users WHERE email='$user_email'");
$user = mysqli_fetch_assoc($user_q);

if(!$user){
    die("User not found");
}

/* CART ACTIONS */
if(isset($_GET['add'])){
    addToCart($_GET['add']);
}

if(isset($_GET['inc'])){
    $_SESSION['cart'][$_GET['inc']]++;
    header("Location: cart.php");
    exit();
}

if(isset($_GET['dec'])){
    $id = $_GET['dec'];

    if($_SESSION['cart'][$id] > 1){
        $_SESSION['cart'][$id]--;
    } else {
        unset($_SESSION['cart'][$id]);
    }

    header("Location: cart.php");
    exit();
}

/* PLACE ORDER */
if(isset($_POST['confirm_order']) && !empty($_SESSION['cart'])){

    $user_id = $user['id'];

    foreach($_SESSION['cart'] as $id => $qty){

        $product = mysqli_fetch_assoc(getProductById($id));

        if(!$product) continue;

        $sub = $product['price'] * $qty;

        $query = "INSERT INTO orders 
        (user_id, product_id, quantity, total_price, name, mobile, village, city, pincode)
        VALUES 
        ('$user_id','$id','$qty','$sub',
        '{$_POST['name']}','{$_POST['mobile']}',
        '{$_POST['village']}','{$_POST['city']}','{$_POST['pincode']}')";

        mysqli_query($conn, $query) or die(mysqli_error($conn));
    }

    unset($_SESSION['cart']);

    echo "<script>alert('Order Placed Successfully'); window.location='profile.php';</script>";
    exit();
}
?>

<style>
.cart{padding:40px}
table{width:100%;background:#fff;border-collapse:collapse}
th,td{padding:12px;border:1px solid #ddd;text-align:center}
img{width:70px}

/* LAYOUT */
.total{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:20px;
}

/* LEFT */
.more-btn{
    padding:10px 20px;
    background:#2c3e50;
    color:#fff;
    border-radius:5px;
    text-decoration:none;
}

/* RIGHT */
.checkout-btn{
    padding:10px 20px;
    background:#f39c12;
    color:#fff;
    border:none;
    border-radius:5px;
}
</style>

<div class="cart">
<h2>Your Cart</h2>

<?php
$total = 0;

if(empty($_SESSION['cart'])){
    echo "<p>Cart is empty</p>";
} else {
?>

<table>
<tr>
<th>Image</th><th>Name</th><th>Price</th><th>Qty</th><th>Total</th>
</tr>

<?php
foreach($_SESSION['cart'] as $id=>$qty){

$row = mysqli_fetch_assoc(getProductById($id));
if(!$row) continue;

$sub = $row['price'] * $qty;
$total += $sub;
?>

<tr>
<td><img src="uploads/<?php echo $row['image']; ?>"></td>
<td><?php echo $row['name']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td>
<a href="?dec=<?php echo $id; ?>">-</a>
<?php echo $qty; ?>
<a href="?inc=<?php echo $id; ?>">+</a>
</td>
<td>₹<?php echo $sub; ?></td>
</tr>

<?php } ?>
</table>

<div class="total">

<a href="category.php" class="more-btn">+ Add More Products</a>

<div>
<h3>Total: ₹<?php echo $total; ?></h3>

<form method="POST">
<button name="checkout" class="checkout-btn">Checkout</button>
</form>
</div>

</div>

<?php } ?>

<!-- CHECKOUT FORM -->
<?php if(isset($_POST['checkout'])){ ?>

<form method="POST" style="margin-top:20px;">
<input name="name" value="<?php echo $user['name']; ?>" required>
<input name="mobile" value="<?php echo $user['mobile']; ?>" required>
<input name="village" value="<?php echo $user['village']; ?>" required>
<input name="city" value="<?php echo $user['city']; ?>" required>
<input name="pincode" value="<?php echo $user['pincode']; ?>" required>

<button name="confirm_order" class="checkout-btn">Place Order</button>
</form>

<?php } ?>

</div>

<?php include("includes/footer.php"); ?>