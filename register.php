<?php
include_once("includes/header.php");
include_once("includes/db.php");

if(isset($_POST['register'])){

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $mobile   = $_POST['mobile'];
    $village  = $_POST['village'];
    $city     = $_POST['city'];
    $pincode  = $_POST['pincode'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // PASSWORD MATCH CHECK
    if($password != $cpassword){
        echo "<script>alert('Passwords do not match');</script>";
    } else {

        // CHECK EMAIL
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0){
            echo "<script>alert('Email already exists');</script>";
        } else {

            // INSERT USER
            $query = "INSERT INTO users (name, email, mobile, village, city, pincode, password)
                      VALUES ('$name','$email','$mobile','$village','$city','$pincode','$password')";

            if(mysqli_query($conn, $query)){
                echo "<script>alert('Registration Successful'); window.location='login.php';</script>";
            } else {
                echo mysqli_error($conn);
            }
        }
    }
}
?>

<style>

/* PAGE */
.register {
    max-width: 480px;
    margin: 60px auto;
    background: #fff;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

/* TITLE */
.register h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2c3e50;
}

/* INPUT */
.register input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ddd;
    transition: 0.3s;
}

.register input:focus {
    border-color: #f39c12;
    outline: none;
}

/* BUTTON */
.register button {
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

.register button:hover {
    background: #d68910;
}

/* PASSWORD TOGGLE */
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

/* LINK */
.register p {
    text-align: center;
    margin-top: 10px;
}

.register a {
    color: #2c3e50;
    text-decoration: none;
}

.register a:hover {
    color: #f39c12;
}

</style>

<div class="register">
    <h2>Create Account</h2>

    <form method="POST">

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="text" name="mobile" placeholder="Mobile Number" pattern="[0-9]{10}" required>

        <!-- ADDRESS -->
        <input type="text" name="village" placeholder="Village Name" required>
        <input type="text" name="city" placeholder="City Name" required>
        <input type="text" name="pincode" placeholder="Pincode" pattern="[0-9]{6}" required>

        <!-- PASSWORD -->
        <div class="password-box">
            <input type="password" name="password" id="pass" placeholder="Password" required>
            <i onclick="togglePass()">👁️</i>
        </div>

        <input type="password" name="cpassword" placeholder="Confirm Password" required>

        <button type="submit" name="register">Register</button>

    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

<script>
function togglePass(){
    var x = document.getElementById("pass");
    if(x.type === "password"){
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>

<?php include("includes/footer.php"); ?>