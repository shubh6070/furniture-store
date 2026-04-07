<?php include_once("includes/header.php"); ?>
<?php include_once("includes/functions.php"); ?>

<style>
/* ===== GLOBAL ===== */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f5f5f5;
}

/* ===== HERO ===== */
.hero {
    background: url('assets/images/banner.jpg') no-repeat center/cover;
    height: 300px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: white;
    text-align: center;
}

.hero h1 {
    font-size: 36px;
    margin-bottom: 10px;
}

.hero p {
    margin-bottom: 15px;
}

.btn {
    background: #f39c12;
    color: #fff;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
}

/* ===== CATEGORIES ===== */
.categories {
    text-align: center;
    padding: 40px 20px;
}

.category-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
}

.cat-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: 0.3s;
    text-align: center;
}

.cat-card:hover {
    transform: translateY(-5px);
}

.cat-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.cat-card h3 {
    margin: 10px 0;
}

.cat-card a {
    display: inline-block;
    margin-bottom: 15px;
    padding: 8px 15px;
    background: #f39c12;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
}

.cat-card a:hover {
    background: #e67e22;
}

</style>

<!-- HERO -->
<section class="hero">
    <h1>Modern Furniture for Your Home</h1>
    <p>Stylish • Comfortable • Affordable</p>
    <a href="category.php" class="btn">Shop Now</a>
</section>

<!-- CATEGORIES -->
<section class="categories">
    <h2>Shop by Category</h2>

    <div class="category-container">

        <div class="cat-card">
            <img src="assets/images/sofa.jpg">
            <h3>Sofa</h3>
            <a href="category.php?cat=sofa">Shop Now</a>
        </div>

        <div class="cat-card">
            <img src="assets/images/bed.jpg">
            <h3>Bed</h3>
            <a href="category.php?cat=bed">Shop Now</a>
        </div>

        <div class="cat-card">
            <img src="assets/images/chair.jpg">
            <h3>Chair</h3>
            <a href="category.php?cat=chair">Shop Now</a>
        </div>

        <div class="cat-card">
            <img src="assets/images/dining.jpg">
            <h3>Dining</h3>
            <a href="category.php?cat=dining">Shop Now</a>
        </div>

    </div>
</section>


<!-- PRODUCTS -->
<section class="products">
    <h2>Latest Products</h2>

    <div class="product-container">
        <?php getProducts(); ?>
    </div>
</section>

<?php include("includes/footer.php"); ?>