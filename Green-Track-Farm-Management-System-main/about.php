<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Labuduwa Farm - Home</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto|Open+Sans|Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <style>
        body {
            background: #e2eaef;
            font-family: "Montserrat", sans-serif;
        }
        .container {
            backdrop-filter: blur(16px) saturate(180%);
            background-color: rgba(105, 205, 175, 0.25);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.125);
            padding: 2rem;
            box-shadow: 0 30px 10px rgba(0, 0, 0, 0.125);
            margin: 20px auto;
            max-width: 1200px;
            text-align: center;
        }
        .banner-image {
            background-image: url("Images/slide33.jpg");
            background-position: center;
            background-size: cover;
            height: 500px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.255);
        }
        .c-h2 h1 {
            font-size: 3.5rem;
            font-weight: bold;
            color: #006400;
            margin-bottom: 10px;
        }
        .c-h2 h4 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #333;
        }
        .c-h2 p {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        .wrap {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .box {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .box:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        }
        .box-top {
            padding: 20px;
        }
        .box-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }
        .title-flex {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 15px 0;
        }
        .box-title {
            font-size: 1.5rem;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .user-follow-info {
            font-size: 0.9rem;
            color: #7ac400;
        }
        .description {
            font-size: 0.95rem;
            color: #666;
            text-align: center;
        }
        .shop-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.08);
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            text-align: center;
        }
        .shop-card h2 {
            font-size: 1.8rem;
            color: #006400;
            margin-bottom: 20px;
        }
        .hours-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        .hours-list li {
            display: flex;
            justify-content: space-between;
            font-size: 1rem;
            margin-bottom: 10px;
            color: #333;
        }
        .hours-list strong {
            color: #2c3e50;
        }
        .contact p {
            font-size: 1rem;
            color: #666;
            margin: 10px 0;
        }
        .contact a {
            color: #7ac400;
            text-decoration: none;
        }
        .contact a:hover {
            text-decoration: underline;
        }
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            .banner-image {
                height: 300px;
            }
            .c-h2 h1 {
                font-size: 2.5rem;
            }
            .c-h2 h4 {
                font-size: 1.2rem;
            }
            .c-h2 p {
                font-size: 1rem;
            }
            .box-image {
                height: 150px;
            }
        }
        @media (max-width: 576px) {
            .container {
                margin: 10px;
            }
            .banner-image {
                height: 200px;
            }
            .c-h2 h1 {
                font-size: 1.8rem;
            }
            .c-h2 h4 {
                font-size: 1rem;
            }
            .shop-card {
                margin: 10px;
                padding: 15px;
            }
        }
    </style>
    <script>
        $(document).ready(function(){
            const shopHours = [
                { day: "Monday", hours: "8:00 AM - 4:00 PM" },
                { day: "Tuesday", hours: "8:00 AM - 4:00 PM" },
                { day: "Wednesday", hours: "8:00 AM - 4:00 PM" },
                { day: "Thursday", hours: "8:00 AM - 4:00 PM" },
                { day: "Friday", hours: "8:00 AM - 4:00 PM" },
                { day: "Saturday", hours: "8:00 AM - 4:00 PM" },
                { day: "Sunday", hours: "8:00 AM - 4:00 PM" }
            ];
            const hoursList = document.getElementById('hours-list');
            shopHours.forEach(entry => {
                const li = document.createElement('li');
                li.innerHTML = <strong>${entry.day}</strong> <span>${entry.hours}</span>;
                hoursList.appendChild(li);
            });
        });
    </script>
</head>
<body>
    <div class="container">
        <div class="wrapper">
            <div class="banner-image"></div>
            <h1 style="color: black; text-transform: uppercase; font-size: 2.4rem; font-weight: bold; margin-top: 20px;">
                <span style="color: #7ac400;">Welcome To Green Track</span> <br> Labuduwa Farm Product
            </h1>
            <p style="color: black; text-align: center; font-size: 0.8rem; line-height: 150%; letter-spacing: 2px; text-transform: uppercase; font-family: Arial;">
                Labuduwa Farm, located in Galle, Sri Lanka, is a renowned agricultural hub known for its diverse production of high-quality animal and plant-based products. With a commitment to sustainability and innovation, the farm specializes in fresh produce, dairy, and meat, all cultivated and harvested using eco-friendly practices. Labuduwa Farm serves as a model for modern agriculture, blending traditional farming methods with advanced technology to deliver fresh, organic, and chemical-free products to its customers. Its dedication to quality and sustainability makes it a trusted name in the region, providing a gateway to healthy and environmentally conscious living.
            </p>
        </div>
    </div>

    <div class="c-h2 text-center mb-10">
        <h1>Our Services</h1>
        <h4>YOUR GATEWAY TO FRESH, SUSTAINABLE LIVING</h4>
        <p>From farm-fresh produce to seamless shopping, we bring quality and sustainability to your table</p>
    </div>

    <div class="wrap">
        <div class="box">
            <div class="box-top">
                <img class="box-image" src="Images/OIPser1.jpg" alt="Fresh Farm Produce">
                <div class="title-flex">
                    <h3 class="box-title">🌿 Fresh Farm Produce</h3>
                    <p class="user-follow-info">📌 Buy fresh vegetables, fruits, dairy, and meat directly from our farm.</p>
                </div>
                <p class="description">We take pride in offering farm-fresh products grown and harvested with care. Our vegetables and fruits are hand-picked at peak freshness, while our dairy and meat come from healthy livestock. We ensure high-quality, organic, and chemical-free food for a healthier lifestyle.</p>
            </div>
        </div>
        <div class="box">
            <div class="box-top">
                <img class="box-image" src="Images/a-r34-1.jpg" alt="Easy Online Ordering">
                <div class="title-flex">
                    <h3 class="box-title">🛒 Easy Online Ordering</h3>
                    <p class="user-follow-info">📌 Browse, select, and order farm-fresh products in just a few clicks!</p>
                </div>
                <p class="description">Our platform makes it easy to explore and order farm products. With a smooth selection process, placing orders is quick and hassle-free. Secure your fresh items ahead of time and pick them up at your convenience.</p>
            </div>
        </div>
        <div class="box">
            <div class="box-top">
                <img class="box-image" src="Images/OIPor2.jpg" alt="Organic Farming">
                <div class="title-flex">
                    <h3 class="box-title">🌱 Organic & Chemical-Free Farming</h3>
                    <p class="user-follow-info">📌 We promote sustainable and eco-friendly farming practices.</p>
                </div>
                <p class="description">We use environmentally friendly methods, avoiding harmful pesticides and synthetic fertilizers. Our organic farming ensures safe, nutrient-rich produce while protecting soil and biodiversity. By prioritizing sustainability, we support eco-friendly agriculture.</p>
            </div>
        </div>
        <div class="box">
            <div class="box-top">
                <img class="box-image" src="Images/r4-4.jpg" alt="Seasonal Offers">
                <div class="title-flex">
                    <h3 class="box-title">🏷 Seasonal & Special Offers</h3>
                    <p class="user-follow-info">📌 Get exclusive discounts on fresh seasonal produce</p>
                </div>
                <p class="description">Enjoy the freshest in-season fruits, vegetables, and dairy products. We offer limited-time promotions and discounts on select farm products. Seasonal shopping provides better taste, nutrition, and affordability while supporting local farming.</p>
            </div>
        </div>
        <div class="box">
            <div class="box-top">
                <img class="box-image" src="Images/FarmtoTableDelivery.png" alt="Farm-to-Table Delivery">
                <div class="title-flex">
                    <h3 class="box-title">🚚 Farm-to-Table Delivery</h3>
                    <p class="user-follow-info">📌 Fresh products delivered straight to your doorstep.</p>
                </div>
                <p class="description">Experience the convenience of having our farm-fresh produce delivered directly to you. We ensure timely and safe delivery, maintaining the quality and freshness of our vegetables, fruits, dairy, and meat from farm to table.</p>
            </div>
        </div>
        <div class="box">
            <div class="box-top">
                <img class="box-image" src="Images/workshop.jpg" alt="Agricultural Workshops">
                <div class="title-flex">
                    <h3 class="box-title">🌾 Agricultural Workshops</h3>
                    <p class="user-follow-info">📌 Learn sustainable farming techniques from our experts.</p>
                </div>
                <p class="description">Join our hands-on workshops to discover organic farming, composting, and sustainable agriculture practices. Led by experienced farmers, these sessions empower you to grow your own food and contribute to a greener future.</p>
            </div>
        </div>
    </div>

    <div class="shop-card">
        <h2>Labuduwa Farm Shop</h2>
        <ul class="hours-list" id="hours-list"></ul>
        <div class="contact">
            <p>📍 80000 Akmeemana, Sri Lanka</p>
            <p>📞 <a href="tel:+912228832">+912 228 832</a></p>
            <p>🌍 <a href="http://hotline.lk/labuduwa%20farm%20shop" target="_blank">Visit Website</a></p>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>