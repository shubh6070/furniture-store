<?php
include("../includes/admin-auth.php");
include("../includes/db.php");

// SEARCH + FILTER
$search = "";
$category = "";

$query = "SELECT * FROM products WHERE 1";

if(isset($_GET['search'])){
    $search = $_GET['search'];
    $query .= " AND name LIKE '%$search%'";
}

if(isset($_GET['category']) && $_GET['category'] != ""){
    $category = $_GET['category'];
    $query .= " AND category='$category'";
}

$query .= " ORDER BY id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Products</title>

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

h2 {
    margin-bottom: 20px;
    font-size: 28px;
    color: #db5f1c;
    position: relative;
    padding-left: 10px;
}

h2::after {
    content: "";
    width: 50px;
    height: 3px;
    background: #bb5323;
    position: absolute;
    left: 0;
    bottom: -5px;
}

/* SEARCH BOX */
.search-box {
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.search-box input,
.search-box select {
    padding: 8px;
    margin-right: 10px;
}

.search-box button {
    padding: 8px 15px;
    background: #2c3e50;
    color: #fff;
    border: none;
    border-radius: 5px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
}

th {
    background: #2c3e50;
    color: #fff;
}

th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}

img {
    width: 70px;
    border-radius: 5px;
}

/* BUTTONS */
.btn {
    padding: 6px 10px;
    text-decoration: none;
    border-radius: 5px;
    color: #fff;
    font-size: 14px;
}

.edit {
    background: #3498db;
}

.delete {
    background: #e74c3c;
}

.edit:hover {
    background: #2980b9;
}

.delete:hover {
    background: #c0392b;
}
</style>

</head>
<body>

<?php include("sidebar.php"); ?>

<div class="main">

<h2>Manage Products</h2>

<!-- SEARCH + FILTER -->
<form method="GET" class="search-box">

    <input type="text" name="search" placeholder="Search product..."
           value="<?php echo $search; ?>">

    <select name="category">
        <option value="">All Categories</option>
        <option value="sofa" <?php if($category=='sofa') echo 'selected'; ?>>Sofa</option>
        <option value="bed" <?php if($category=='bed') echo 'selected'; ?>>Bed</option>
        <option value="chair" <?php if($category=='chair') echo 'selected'; ?>>Chair</option>
        <option value="dining" <?php if($category=='dining') echo 'selected'; ?>>Dining</option>
    </select>

    <button type="submit">Search</button>

</form>

<!-- TABLE -->
<table>

<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Category</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>

    <td>
        <img src="../uploads/<?php echo $row['image']; ?>">
    </td>

    <td><?php echo $row['name']; ?></td>

    <td>₹<?php echo $row['price']; ?></td>

    <td><?php echo $row['category']; ?></td>

    <td>
        <!-- EDIT -->
        <a href="edit-product.php?id=<?php echo $row['id']; ?>" class="btn edit">
            ✏️ Edit
        </a>

        <!-- DELETE -->
        <a href="delete-product.php?id=<?php echo $row['id']; ?>" 
           class="btn delete"
           onclick="return confirm('Are you sure you want to delete?')">
           🗑️ Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>