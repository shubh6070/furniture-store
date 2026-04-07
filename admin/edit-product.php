<?php
include("../includes/admin-auth.php");
include("../includes/db.php");

// CHECK ID
if(!isset($_GET['id'])){
    header("Location: manage-products.php");
    exit();
}

$id = $_GET['id'];

// FETCH PRODUCT
$result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($result);

// IF NOT FOUND
if(!$product){
    echo "Product not found!";
    exit();
}

// UPDATE PRODUCT
if(isset($_POST['update_product'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $category = $_POST['category'];

    $image = $_FILES['image']['name'];

    if(!empty($image)){
        $tmp = $_FILES['image']['tmp_name'];
        $new_name = time() . "_" . $image;

        move_uploaded_file($tmp, "../uploads/" . $new_name);

        $update = "UPDATE products SET 
            name='$name',
            price='$price',
            description='$desc',
            category='$category',
            image='$new_name'
            WHERE id='$id'";
    } else {
        $update = "UPDATE products SET 
            name='$name',
            price='$price',
            description='$desc',
            category='$category'
            WHERE id='$id'";
    }

    mysqli_query($conn, $update);

    echo "<script>alert('Product Updated Successfully');</script>";
    echo "<script>window.location='manage-products.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f4f6f9;
}

/* MAIN */
.main {
    margin-left: 250px;
    padding: 30px;
}

/* FORM */
.form-box {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    max-width: 500px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-box input,
.form-box textarea,
.form-box select {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.form-box button {
    width: 100%;
    padding: 10px;
    background: #2c3e50;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.form-box button:hover {
    background: #f39c12;
}
h2 {
    margin-bottom: 20px;
    font-size: 28px;
    color: #db5f1c;
    position: relative;
    padding-left: 10px;
}
/* IMAGE */
img {
    border-radius: 5px;
    margin-bottom: 10px;
}
</style>

</head>
<body>

<?php include("sidebar.php"); ?>

<div class="main">

<h2>Edit Product</h2>

<div class="form-box">

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="name"
        value="<?php echo $product['name']; ?>" required>

    <input type="number" name="price"
        value="<?php echo $product['price']; ?>" required>

    <textarea name="description"><?php echo $product['description']; ?></textarea>

    <select name="category">
        <option value="sofa" <?php if($product['category']=='sofa') echo 'selected'; ?>>Sofa</option>
        <option value="bed" <?php if($product['category']=='bed') echo 'selected'; ?>>Bed</option>
        <option value="chair" <?php if($product['category']=='chair') echo 'selected'; ?>>Chair</option>
        <option value="dining" <?php if($product['category']=='dining') echo 'selected'; ?>>Dining</option>
    </select>

    <!-- CURRENT IMAGE -->
    <p><b>Current Image:</b></p>
    <img src="../uploads/<?php echo $product['image']; ?>" width="120">

    <!-- NEW IMAGE -->
    <input type="file" name="image">

    <button type="submit" name="update_product">Update Product</button>

</form>

</div>

</div>

</body>
</html>