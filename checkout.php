<?php
session_start();

include_once("includes/header.php");
include_once("includes/functions.php");
include_once("includes/db.php");

// 🔐 CHECK LOGIN
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// 🛒 CHECK CART
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    echo "<h2 style='text-align:center;'>Cart is Empty</h2>";
    exit();
}

// GET USER ID
$user_id = $_SESSION['user_id'];
?>

<style>
.checkout {
    max-width: 500px;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.checkout h2 {
    margin-bottom: 15px;
    color: #2c3e50;
}

.checkout input, 
.checkout textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.checkout button {
    width: 100%;
    padding: 12px;
    background: #f39c12;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.checkout button:hover {
    background: #e67e22;
}
</style>

<?php
// 💰 CALCULATE TOTAL
$total = cartTotal();

// 📦 PLACE ORDER
if(isset($_POST['place_order'])){

    $name = $_POST['name'];
    $address = $_POST['address'];

    // INSERT ORDER
    $query = "INSERT INTO orders (user_id, total_price, status)
              VALUES ('$user_id', '$total', 'Pending')";
    mysqli_query($conn, $query);

    $order_id = mysqli_insert_id($conn);

    // INSERT ORDER ITEMS
    foreach($_SESSION['cart'] as $id => $qty){

        $res = getProductById($id);
        $row = mysqli_fetch_assoc($res);

        $price = $row['price'];

        mysqli_query($conn, "INSERT INTO order_items 
        (order_id, product_id, quantity, price)
        VALUES ('$order_id','$id','$qty','$price')");
    }

    // CLEAR CART
    unset($_SESSION['cart']);

    echo "<script>alert('Order Placed Successfully');</script>";
    echo "<script>window.location='index.php';</script>";
}
?>

<div class="checkout">
    <h2>Checkout</h2>

    <p><b>Total Amount:</b> ₹<?php echo $total; ?></p>

    <form method="POST">

        <input type="text" name="name" placeholder="Your Name" required>

        <textarea name="address" placeholder="Address" required></textarea>

        <button type="submit" name="place_order">Place Order</button>

    </form>
</div>

<?php include("includes/footer.php"); ?>