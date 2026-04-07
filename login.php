<?php
include_once("includes/header.php");
include_once("includes/db.php");

// LOGIN PROCESS
if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['user'] = $email;

        echo "<script>alert('Login Successful'); window.location='index.php';</script>";

    } else {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>

<style>

/* CONTAINER */
.login {
    max-width: 420px;
    margin: 80px auto;
    background: #fff;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

/* TITLE */
.login h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #2c3e50;
}

/* INPUT */
.login input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ddd;
    transition: 0.3s;
}

.login input:focus {
    border-color: #f39c12;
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
.login button {
    width: 100%;
    padding: 12px;
    background: #f39c12;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.login button:hover {
    background: #d68910;
}

/* FOOTER TEXT */
.login p {
    text-align: center;
    margin-top: 15px;
}

.login a {
    color: #2c3e50;
    text-decoration: none;
}

.login a:hover {
    color: #f39c12;
}

</style>

<div class="login">
    <h2>Welcome Back 👋</h2>

    <form method="POST">

        <input type="email" name="email" placeholder="Enter Email" required>

        <div class="password-box">
            <input type="password" name="password" id="pass" placeholder="Enter Password" required>
            <i onclick="togglePass()">👁️</i>
        </div>

        <button type="submit" name="login">Login</button>

    </form>

    <p>Don't have an account? <a href="register.php">Register</a></p>
</div>

<script>
function togglePass(){
    var x = document.getElementById("pass");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>

<?php include("includes/footer.php"); ?>