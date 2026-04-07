<?php 
include_once("includes/header.php"); 
include_once("includes/db.php"); 
?>

<style>

/* TITLE */
.category-title {
    text-align: center;
    margin: 30px 0;
    font-size: 30px;
    color: #2c3e50;
}

/* CATEGORY MENU */
.category-menu {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.category-menu a {
    padding: 8px 15px;
    background: #eee;
    border-radius: 20px;
    text-decoration: none;
    color: #333;
    transition: 0.3s;
}

.category-menu a:hover {
    background: #f39c12;
    color: #fff;
}

.category-menu a.active {
    background: #2c3e50;
    color: #fff;
}

/* FILTER BAR */
.filter-bar {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    padding: 0 20px;
    margin-bottom: 20px;
}

.filter-left input {
    padding: 10px;
    width: 220px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.filter-right select {
    padding: 10px;
    border-radius: 6px;
}

/* GRID */
.product-container {
    display: grid;
    grid-template-columns: repeat(6, 1fr); /* 6 columns */
    gap: 20px;
    padding: 20px;
}

/* CARD */
.product-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: 0.3s;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-6px);
}

/* IMAGE */
.product-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

/* INFO */
.product-info {
    padding: 15px;
    text-align: center;
    flex-grow: 1;
}

.product-info h3 {
    font-size: 16px;
    margin-bottom: 8px;
}

/* PRICE */
.price {
    color: #e67e22;
    font-weight: bold;
    margin-bottom: 10px;
}

/* BUTTON */
.view-btn {
    display: inline-block;
    padding: 8px 12px;
    background: #2c3e50;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    font-size: 13px;
    transition: 0.3s;
}

.view-btn:hover {
    background: #f39c12;
}

/* NO PRODUCT */
.no-product {
    text-align: center;
    grid-column: 1 / -1;
    font-size: 18px;
}

/* RESPONSIVE */
@media(max-width:1400px){
    .product-container { grid-template-columns: repeat(4, 1fr); }
}
@media(max-width:992px){
    .product-container { grid-template-columns: repeat(3, 1fr); }
}
@media(max-width:768px){
    .product-container { grid-template-columns: repeat(2, 1fr); }
}
@media(max-width:480px){
    .product-container { grid-template-columns: 1fr; }
}

</style>

<?php
$category = $_GET['cat'] ?? '';
$search = $_GET['search'] ?? '';
$price = $_GET['price'] ?? '';
?>

<h2 class="category-title">
    <?php echo $category ? ucfirst($category)." Furniture" : "All Furniture"; ?>
</h2>

<!-- CATEGORY MENU -->
<div class="category-menu">
    <a href="category.php" class="<?php if(!$category) echo 'active'; ?>">All</a>
    <a href="category.php?cat=sofa" class="<?php if($category=='sofa') echo 'active'; ?>">Sofa</a>
    <a href="category.php?cat=chair" class="<?php if($category=='chair') echo 'active'; ?>">Chair</a>
    <a href="category.php?cat=table" class="<?php if($category=='table') echo 'active'; ?>">Table</a>
    <a href="category.php?cat=bed" class="<?php if($category=='bed') echo 'active'; ?>">Bed</a>
</div>

<!-- FILTER -->
<form method="GET" class="filter-bar">

    <input type="hidden" name="cat" value="<?php echo $category; ?>">

    <div class="filter-left">
        <input type="text" name="search" placeholder="Search products..." value="<?php echo $search; ?>">
    </div>

    <div class="filter-right">
        <select name="price">
            <option value="">Sort Price</option>
            <option value="low" <?php if($price=="low") echo "selected"; ?>>Low → High</option>
            <option value="high" <?php if($price=="high") echo "selected"; ?>>High → Low</option>
        </select>
    </div>

</form>

<!-- PRODUCTS -->
<div class="product-container">

<?php

$query = "SELECT * FROM products WHERE 1";

if($category != ""){
    $query .= " AND category='$category'";
}

if($search != ""){
    $query .= " AND name LIKE '%$search%'";
}

if($price == "low"){
    $query .= " ORDER BY price ASC";
} elseif($price == "high"){
    $query .= " ORDER BY price DESC";
}

$run = mysqli_query($conn, $query);

if(!$run){
    die("Error: " . mysqli_error($conn));
}

if(mysqli_num_rows($run) == 0){
    echo "<p class='no-product'>No Products Found</p>";
}

while($row = mysqli_fetch_assoc($run)){
?>

<div class="product-card">
    <img src="uploads/<?php echo $row['image'] ?: 'default.jpg'; ?>">

    <div class="product-info">
        <h3><?php echo $row['name']; ?></h3>
        <p class="price">₹<?php echo $row['price']; ?></p>

        <a href="product.php?id=<?php echo $row['id']; ?>" class="view-btn">
            View Details
        </a>
    </div>
</div>

<?php } ?>

</div>

<?php include("includes/footer.php"); ?>