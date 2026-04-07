<?php include_once("includes/header.php"); ?>
<?php include_once("includes/functions.php"); ?>

<style>

/* MAIN LAYOUT */
.product-page {
    display: flex;
    gap: 50px;
    padding: 40px;
    flex-wrap: wrap;
    justify-content: center;
}

/* IMAGE SECTION */
.product-image {
    flex: 1;
    max-width: 400px;
}

.product-image img {
    width: 100%;
    border-radius: 10px;
    object-fit: cover;
}

/* DETAILS */
.product-details {
    flex: 1;
    max-width: 450px;
}

/* TITLE */
.product-details h2 {
    margin-bottom: 10px;
    font-size: 26px;
}

/* PRICE */
.price {
    color: #e67e22;
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 10px;
}

/* CATEGORY */
.category {
    color: #555;
    margin-bottom: 10px;
}

/* DESCRIPTION */
.desc {
    margin-bottom: 20px;
    line-height: 1.6;
}

/* QUANTITY */
.qty-box {
    margin-bottom: 20px;
}

.qty-box input {
    width: 60px;
    padding: 5px;
}

/* BUTTON */
.add-cart {
    background: #f39c12;
    color: #fff;
    padding: 12px 25px;
    text-decoration: none;
    border-radius: 5px;
    display: inline-block;
    margin-right: 10px;
}

/* BACK BUTTON */
.back-btn {
    background: #2c3e50;
    color: #fff;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 5px;
}

/* EXTRA INFO */
.extra-info {
    margin-top: 20px;
    font-size: 14px;
    color: #777;
}

/* RESPONSIVE */
@media(max-width: 768px){
    .product-page {
        flex-direction: column;
        align-items: center;
    }
}

</style>

<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];

    $result = getProductById($id);

    if(!$result){
        die("Error: " . mysqli_error($conn));
    }

    $product = mysqli_fetch_assoc($result);

    if(!$product){
        echo "Product not found";
        exit();
    }

} else {
    echo "No Product Selected";
    exit();
}
?>

<div class="product-page">

    <!-- IMAGE -->
    <div class="product-image">
        <img src="uploads/<?php echo $product['image'] ?: 'default.jpg'; ?>">
    </div>

    <!-- DETAILS -->
    <div class="product-details">

        <h2><?php echo $product['name']; ?></h2>

        <p class="price">₹<?php echo $product['price']; ?></p>

        <p class="category">
            Category: <b><?php echo ucfirst($product['category']); ?></b>
        </p>

        <p class="desc">
            <?php echo $product['description']; ?>
        </p>

        <!-- QUANTITY -->
        <div class="qty-box">
            Quantity:
            <input type="number" value="1" min="1">
        </div>

        <!-- BUTTONS -->
        <a href="cart.php?add=<?php echo $product['id']; ?>" class="add-cart">
            Add to Cart
        </a>

        <a href="category.php?cat=<?php echo $product['category']; ?>" class="back-btn">
            ← Back
        </a>

        <!-- EXTRA INFO -->
        <div class="extra-info">
            <p>✔ Free Delivery</p>
            <p>✔ Cash on Delivery Available</p>
            <p>✔ Easy Returns</p>
            <p>Added on: <?php echo date("d M Y", strtotime($product['created_at'])); ?></p>
        </div>

    </div>

</div>

<?php include("includes/footer.php"); ?>