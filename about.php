<?php include_once("includes/header.php"); ?>

<style>

/* SECTION */
.about {
    padding: 60px 20px;
    background: #f8f9fa;
}

/* CONTAINER */
.about-container {
    max-width: 1100px;
    margin: auto;
}

/* TITLE */
.about-title {
    text-align: center;
    font-size: 36px;
    margin-bottom: 30px;
    color: #2c3e50;
}

/* FLEX */
.about-flex {
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
    align-items: center;
}

/* TEXT */
.about-text {
    flex: 1;
    min-width: 300px;
}

.about-text p {
    line-height: 1.7;
    color: #555;
    margin-bottom: 15px;
}

/* IMAGE */
.about-img {
    flex: 1;
    min-width: 300px;
}

.about-img img {
    width: 100%;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* BOXES */
.about-boxes {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 40px;
}

/* BOX */
.about-box {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    transition: 0.3s;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.about-box:hover {
    transform: translateY(-5px);
}

/* ICON */
.about-box i {
    font-size: 30px;
    color: #f39c12;
    margin-bottom: 10px;
}

/* HEADING */
.about-box h3 {
    margin-bottom: 10px;
    color: #2c3e50;
}

/* TEXT */
.about-box p {
    font-size: 14px;
    color: #666;
}

/* RESPONSIVE */
@media(max-width:768px){
    .about-flex {
        flex-direction: column;
    }

    .about-title {
        font-size: 26px;
    }
}

</style>

<div class="about">

    <div class="about-container">

        <h2 class="about-title">About Furniture House</h2>

        <!-- FLEX SECTION -->
        <div class="about-flex">

            <!-- TEXT -->
            <div class="about-text">
                <p>
                    Welcome to <b>Furniture House</b>, your one-stop destination for stylish and high-quality furniture. 
                    We are passionate about transforming your living and working spaces into something comfortable, 
                    modern, and elegant.
                </p>

                <p>
                    Our collection includes a wide range of furniture such as sofas, beds, chairs, and dining sets, 
                    designed to match your lifestyle. We focus on durability, affordability, and modern design.
                </p>

                <p>
                    Whether you're decorating a new home or upgrading your current space, we are here to help you 
                    find the perfect furniture that suits your needs.
                </p>
            </div>

            <!-- IMAGE -->
            <div class="about-img">
                <img src="assets/images/banner.jpg" alt="Furniture">
            </div>

        </div>

        <!-- FEATURES -->
        <div class="about-boxes">

            <div class="about-box">
                <i class="fas fa-bullseye"></i>
                <h3>Our Mission</h3>
                <p>To deliver stylish, durable, and affordable furniture for every home.</p>
            </div>

            <div class="about-box">
                <i class="fas fa-eye"></i>
                <h3>Our Vision</h3>
                <p>To become a trusted and leading furniture brand across the country.</p>
            </div>

            <div class="about-box">
                <i class="fas fa-star"></i>
                <h3>Why Choose Us</h3>
                <p>Premium quality, modern design, fast delivery, and customer satisfaction.</p>
            </div>

            <div class="about-box">
                <i class="fas fa-truck"></i>
                <h3>Fast Delivery</h3>
                <p>Quick and reliable delivery service right to your doorstep.</p>
            </div>

        </div>

    </div>

</div>

<?php include("includes/footer.php"); ?>