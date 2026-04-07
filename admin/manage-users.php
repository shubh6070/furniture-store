<?php
session_start();
include("../includes/db.php");
include("../includes/admin-auth.php"); 

// PROTECT PAGE
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// DELETE USER
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    header("Location: manage-users.php");
}

// SEARCH
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];

    $result = mysqli_query($conn, 
        "SELECT * FROM users 
         WHERE name LIKE '%$search%' 
         OR email LIKE '%$search%' 
         OR mobile LIKE '%$search%' 
         ORDER BY id DESC"
    );
} else {
    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
}

// COUNT USERS
$count_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$count = mysqli_fetch_assoc($count_q);
?>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f4f6f9;
}
h2 {
    margin-bottom: 20px;
    font-size: 28px;
    color: #db5f1c;
    position: relative;
    padding-left: 10px;
}
.main {
    flex: 1;
    padding: 30px;
}

/* HEADER */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.total-users {
    background: #3498db;
    color: #fff;
    padding: 8px 15px;
    border-radius: 20px;
}

/* SEARCH */
.search-box input {
    padding: 10px;
    width: 250px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

.search-box button {
    padding: 10px;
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
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: #2c3e50;
    color: #fff;
}

th, td {
    padding: 12px;
    text-align: center;
}

tr:nth-child(even){
    background: #f2f2f2;
}

/* STATUS */
.status {
    padding: 5px 10px;
    border-radius: 20px;
    background: #27ae60;
    color: #fff;
    font-size: 12px;
}

/* BUTTON */
.btn-delete {
    padding: 6px 12px;
    background: #e74c3c;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
}

.btn-delete:hover {
    background: #c0392b;
}
</style>

<?php include("sidebar.php"); ?>

<div class="main">

    <!-- HEADER -->
    <div class="top-bar">
        <h2>Manage Users</h2>
        <div class="total-users">
            Total: <?php echo $count['total']; ?>
        </div>
    </div>

    <!-- SEARCH -->
    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search user..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>

    <!-- TABLE -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Address</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

<?php
if(mysqli_num_rows($result) == 0){
    echo "<tr><td colspan='8'>No Users Found</td></tr>";
}

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['email']; ?></td>

    <td><?php echo $row['mobile'] ?: '-'; ?></td>

    <!-- ADDRESS -->
    <td>
        <?php 
        echo ($row['village'] ?: '') . ", " . 
             ($row['city'] ?: '') . " - " . 
             ($row['pincode'] ?: '');
        ?>
    </td>

    <td><span class="status">Active</span></td>

    <td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>

    <td>
        <a href="?delete=<?php echo $row['id']; ?>" 
           class="btn-delete"
           onclick="return confirm('Delete this user?')">
           Delete
        </a>
    </td>
</tr>

<?php } ?>

    </table>

</div>