<?php
session_start();
include("../includes/db.php");
include("../includes/admin-auth.php"); 

// PROTECT PAGE
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// ADD PRODUCT
if(isset($_POST['add_product'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $category = $_POST['category'];

    // IMAGE
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $new_name = time() . "_" . $image;

    move_uploaded_file($tmp, "../uploads/" . $new_name);

    // INSERT
    $query = "INSERT INTO products (name, price, description, category, image)
              VALUES ('$name','$price','$desc','$category','$new_name')";

    mysqli_query($conn, $query);

    echo "<script>alert('Product Added Successfully')</script>";
}
?>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f4f6f9;
}

/* CONTAINER */
.container {
    display: flex;
}
/* MAIN */
.main {
    flex: 1;
    padding: 30px;
}

h2 {
    margin-bottom: 20px;
    font-size: 28px;
    color: #db5f1c;
    position: relative;
    padding-left: 10px;
}
/* FORM */
.form-box {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    max-width: 500px;
}

.form-box input,
.form-box textarea,
.form-box select {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
}

.form-box button {
    width: 100%;
    padding: 10px;
    background: #2c3e50;
    color: #fff;
    border: none;
}
</style>

<?php include("sidebar.php"); ?>

    <!-- MAIN -->
    <div class="main">

        <h2>Add Product</h2>

        <div class="form-box">

            <form method="POST" enctype="multipart/form-data">

                <input type="text" name="name" placeholder="Product Name" required>

                <input type="number" name="price" placeholder="Price" required>

                <textarea name="description" placeholder="Description"></textarea>

                <select name="category">
                    <option value="sofa">Sofa</option>
                    <option value="bed">Bed</option>
                    <option value="chair">Chair</option>
                    <option value="dining">Dining</option>
                </select>

                <input type="file" name="image" required>

                <button type="submit" name="add_product">Add Product</button>

            </form>

        </div>

    </div>
