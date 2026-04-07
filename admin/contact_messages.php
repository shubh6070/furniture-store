<?php
session_start();
include("../includes/db.php");
include("../includes/admin-auth.php");

// PROTECT PAGE
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// DELETE MESSAGE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM contact_messages WHERE id='$id'");

    echo "<script>alert('Message Deleted'); window.location='contact_messages.php';</script>";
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
    padding-left: 10px;
}

/* SEARCH */
.search-box {
    margin-bottom: 20px;
}

.search-box input {
    padding: 10px;
    width: 250px;
}

.search-box button {
    padding: 10px;
    background: #2c3e50;
    color: #fff;
    border: none;
}

/* TABLE */
.table-box {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

table th {
    background: #2c3e50;
    color: #fff;
}

/* DELETE BUTTON */
.delete-btn {
    background: red;
    color: white;
    padding: 6px 10px;
    text-decoration: none;
    border-radius: 5px;
}
</style>

<?php include("sidebar.php"); ?>

<div class="main">

    <h2>Contact Messages</h2>

    <!-- SEARCH -->
    <div class="search-box">
        <form method="GET">
            <input type="text" name="search" placeholder="Search messages...">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="table-box">

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Message</th>
                <th>Date</th>
                <th>Action</th>
            </tr>

<?php
// SEARCH LOGIC
if(isset($_GET['search']) && $_GET['search'] != ""){
    $search = $_GET['search'];

    $query = "SELECT * FROM contact_messages 
              WHERE name LIKE '%$search%' 
              OR email LIKE '%$search%' 
              OR phone LIKE '%$search%' 
              OR message LIKE '%$search%'
              ORDER BY id DESC";
}else{
    $query = "SELECT * FROM contact_messages ORDER BY id DESC";
}

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0){
    echo "<tr><td colspan='7' style='text-align:center;'>No Messages Found</td></tr>";
}

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['phone']; ?></td>
    <td><?= $row['message']; ?></td>
    <td><?= $row['created_at']; ?></td>
    <td>
        <a href="?delete=<?= $row['id']; ?>" class="delete-btn"
           onclick="return confirm('Delete this message?')">
           Delete
        </a>
    </td>
</tr>

<?php } ?>

        </table>

    </div>

</div>