<?php 
include_once("includes/header.php"); 
include_once("includes/db.php"); 

// GET PRODUCT ID
if(isset($_GET['product_id'])){
    $product_id = $_GET['product_id'];
} else {
    echo "Invalid Access";
    exit();
}

// SUBMIT REVIEW
if(isset($_POST['submit_review'])){
    $name = $_POST['user_name'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $insert = "INSERT INTO reviews (product_id, user_name, rating, comment) 
               VALUES ('$product_id', '$name', '$rating', '$comment')";

    mysqli_query($conn, $insert);

    echo "<script>alert('Review Submitted'); window.location='product.php?id=$product_id';</script>";
}
?>

<style>
.review-box {
    max-width: 500px;
    margin: 50px auto;
}

.review-box input,
.review-box select,
.review-box textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
}
</style>

<div class="review-box">
    <h2>Write Review</h2>

    <form method="POST">
        <input type="text" name="user_name" placeholder="Your Name" required>

        <select name="rating" required>
            <option value="">Select Rating</option>
            <option value="5">⭐⭐⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
            <option value="2">⭐⭐</option>
            <option value="1">⭐</option>
        </select>

        <textarea name="comment" placeholder="Write your review..." required></textarea>

        <button type="submit" name="submit_review">Submit</button>
    </form>
</div>

<?php include("includes/footer.php"); ?>