<?php include_once("includes/header.php"); ?>
<?php include_once("includes/functions.php"); ?>
<?php include_once("includes/db.php"); ?>

<style>
.custom-form {
    max-width: 500px;
    margin: 40px auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.custom-form h2 {
    text-align: center;
    margin-bottom: 20px;
}

.custom-form input,
.custom-form select,
.custom-form textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
}

.custom-form button {
    width: 100%;
    padding: 10px;
    background: #f39c12;
    color: #fff;
    border: none;
    border-radius: 5px;
}
</style>

<?php
// HANDLE FORM SUBMIT
if(isset($_POST['submit_custom'])){

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $type = $_POST['type'];
    $details = $_POST['details'];

    $query = "INSERT INTO custom_orders (name, phone, furniture_type, details)
              VALUES ('$name','$phone','$type','$details')";

    $run = mysqli_query($conn, $query);

    if($run){
        echo "<script>alert('Request Submitted Successfully')</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="custom-form">

    <h2>Custom Furniture Request</h2>

    <form method="POST">

        <input type="text" name="name" placeholder="Your Name" required>

        <input type="text" name="phone" placeholder="Phone Number" required>

        <select name="type">
            <option value="sofa">Sofa</option>
            <option value="bed">Bed</option>
            <option value="chair">Chair</option>
            <option value="dining">Dining</option>
        </select>

        <textarea name="details" placeholder="Enter custom requirements..."></textarea>

        <button type="submit" name="submit_custom">Submit Request</button>

    </form>

</div>

<?php include("includes/footer.php"); ?>