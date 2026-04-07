<?php 
include_once("includes/header.php"); 
include_once("includes/db.php");
?>

<style>

/* SECTION */
.gallery {
    padding: 50px 20px;
    background: #f5f6fa;
    text-align: center;
}

/* TITLE */
.gallery h2 {
    font-size: 32px;
    margin-bottom: 30px;
    color: #2c3e50;
}

/* GRID (FIXED 5 COLUMNS) */
.gallery-container {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    max-width: 1300px;
    margin: auto;
}

/* CARD */
.gallery-card {
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* IMAGE */
.gallery-card img {
    width: 100%;
    height: 180px; /* fixed height (no overlap) */
    object-fit: cover;
    transition: 0.4s;
}

/* HOVER EFFECT */
.gallery-card:hover img {
    transform: scale(1.08);
}

/* PRODUCT NAME */
.product-name {
    padding: 10px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 14px;
    min-height: 40px; /* prevent overlap */
}

/* OVERLAY */
.overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: 0.3s;
}

.overlay a {
    color: #fff;
    background: #f39c12;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 13px;
}

.gallery-card:hover .overlay {
    opacity: 1;
}

/* RESPONSIVE */
@media(max-width:1200px){
    .gallery-container {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media(max-width:992px){
    .gallery-container {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media(max-width:768px){
    .gallery-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width:480px){
    .gallery-container {
        grid-template-columns: 1fr;
    }
}

</style>

<div class="gallery">
    <h2>Furniture Gallery</h2>

    <div class="gallery-container">

<?php
$query = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");

if(mysqli_num_rows($query) == 0){
    echo "<p style='text-align:center;'>No Products Found</p>";
}

while($row = mysqli_fetch_assoc($query)){
?>

    <div class="gallery-card">

        <img src="uploads/<?php echo $row['image']; ?>" alt="product">

        <div class="product-name">
            <?php echo $row['name']; ?>
        </div>

        <div class="overlay">
            <a href="product.php?id=<?php echo $row['id']; ?>">View</a>
        </div>

    </div>

<?php } ?>

    </div>
</div>

<?php include("includes/footer.php"); ?>