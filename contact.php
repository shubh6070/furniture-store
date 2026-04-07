<?php include_once("includes/header.php"); ?>
<?php include_once("includes/db.php"); ?>

<style>
/* CONTAINER */
.contact-container {
    display: flex;
    gap: 30px;
    padding: 40px;
    flex-wrap: wrap;
    background: #f5f5f5;
}

/* FORM BOX */
.contact-form {
    flex: 1;
    min-width: 320px;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.contact-form h2 {
    margin-bottom: 20px;
    color: #2c3e50;
}

/* INPUTS */
.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
    outline: none;
    transition: 0.3s;
}

/* FOCUS */
.contact-form input:focus,
.contact-form textarea:focus {
    border-color: #f39c12;
    box-shadow: 0 0 5px rgba(243,156,18,0.5);
}

/* BUTTON */
.contact-form button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(45deg, #f39c12, #e67e22);
    color: #fff;
    border: none;
    border-radius: 8px;
}

/* MAP */
.map-box {
    flex: 1;
    min-width: 320px;
}

.map-box iframe {
    width: 100%;
    height: 380px;
    border-radius: 12px;
}

.map-btn {
    display: block;
    margin-top: 10px;
    text-align: center;
    background: #2c3e50;
    color: #fff;
    padding: 12px;
    border-radius: 8px;
    text-decoration: none;
}
</style>

<?php
if(isset($_POST['send_message'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    mysqli_query($conn, "INSERT INTO contact_messages (name,email,phone,message)
    VALUES ('$name','$email','$phone','$message')");

    echo "<script>alert('Message Sent Successfully')</script>";
}
?>

<div class="contact-container">

    <!-- LEFT: FORM -->
    <div class="contact-form">

        <h2>Contact Us</h2>

        <form method="POST">

            <input type="text" name="name" placeholder="👤 Your Name" required>

            <input type="email" name="email" placeholder="📧 Your Email" required>

            <input type="text" name="phone" placeholder="📱 Mobile Number" pattern="[0-9]{10}" required>

            <textarea name="message" placeholder="✉️ Your Message" required></textarea>

            <button type="submit" name="send_message">Send Message</button>

        </form>

    </div>

    <!-- RIGHT: MAP -->
    <div class="map-box">

        <iframe src="https://www.google.com/maps?q=YCCE%20Nagpur&output=embed"></iframe>

        <a href="https://www.google.com/maps/dir/?api=1&destination=YCCE+Nagpur"
           target="_blank"
           class="map-btn">
           Get Directions
        </a>

    </div>

</div>

<?php include("includes/footer.php"); ?>