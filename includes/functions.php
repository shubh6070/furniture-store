
<?php
include("db.php");

// 🔹 Get all products
function getProducts(){
    global $conn;

    $query = "SELECT * FROM products ORDER BY id DESC";
    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result)){
        echo '
        <div class="product-card">
            <img src="uploads/'.$row['image'].'" alt="'.$row['name'].'">

            <div class="product-info">
                <h3>'.$row['name'].'</h3>
                <p class="price">₹'.$row['price'].'</p>

                <div class="product-btns">
                    <a href="product.php?id='.$row['id'].'" class="view-btn">View</a>
                    <a href="cart.php?add='.$row['id'].'" class="cart-btn">Add to Cart</a>
                </div>
            </div>
        </div>
        ';
    }
}

// 🔹 Get products by category
function getCategoryProducts($category){
    global $conn;

    $query = "SELECT * FROM products WHERE category='$category'";
    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result)){
        echo '
        <div class="product">
            <img src="uploads/'.$row['image'].'">
            <h3>'.$row['name'].'</h3>
            <p>₹'.$row['price'].'</p>
            <a href="product.php?id='.$row['id'].'">View</a>
        </div>
        ';
    }
}

// 🔹 Get single product
function getProductById($id){
    global $conn;

    $query = "SELECT * FROM products WHERE id='$id'";
    return mysqli_query($conn, $query);
}

// 🔹 Add to cart
function addToCart($product_id){
    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    if(isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
}

// 🔹 Count cart items
function cartCount(){
    if(isset($_SESSION['cart'])){
        return array_sum($_SESSION['cart']);
    } else {
        return 0;
    }
}

// 🔹 Total cart price
function cartTotal(){
    global $conn;

    $total = 0;

    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $id => $qty){
            $query = "SELECT price FROM products WHERE id='$id'";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);

            $total += $row['price'] * $qty;
        }
    }

    return $total;
}
?>