<?php
session_start();
include("../includes/db.php");

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['admin'] = $username;

        echo "<script>alert('Admin Login Successful'); window.location='dashboard.php';</script>";

    } else {
        echo "<script>alert('Invalid Username or Password');</script>";
    }
}
?>

<style>

/* BACKGROUND */
body {
    background: linear-gradient(135deg, #2c3e50, #34495e);
    font-family: Arial;
}

/* LOGIN CARD */
.admin-login {
    max-width: 420px;
    margin: 100px auto;
    background: #fff;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    text-align: center;
}

/* TITLE */
.admin-login h2 {
    margin-bottom: 25px;
    color: #2c3e50;
}

/* INPUT */
.admin-login input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ddd;
    transition: 0.3s;
}

.admin-login input:focus {
    border-color: #2c3e50;
    outline: none;
}

/* PASSWORD BOX */
.password-box {
    position: relative;
}

.password-box i {
    position: absolute;
    right: 10px;
    top: 12px;
    cursor: pointer;
    color: #888;
}

/* BUTTON */
.admin-login button {
    width: 100%;
    padding: 12px;
    background: #2c3e50;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.admin-login button:hover {
    background: #1a252f;
}

/* FOOTER */
.admin-login p {
    margin-top: 15px;
    font-size: 13px;
    color: #777;
}

</style>

<div class="admin-login">

    <h2>🔐 Admin Panel</h2>

    <form method="POST">

        <input type="text" name="username" placeholder="Enter Username" required>

        <div class="password-box">
            <input type="password" name="password" id="pass" placeholder="Enter Password" required>
            <i onclick="togglePass()">👁️</i>
        </div>

        <button type="submit" name="login">Login</button>

    </form>

    <p>Only authorized users allowed</p>

</div>

<script>
function togglePass(){
    var x = document.getElementById("pass");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>