<?php
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GreenTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        
        body {
            font-family: "Montserrat", sans-serif;
            font-weight: bold;
            text-decoration: none;
        }

        
        .carousel-control-prev-icon, .carousel-control-next-icon {
            background-color: white; 
        }

        .carousel-inner {
            position: relative;
            overflow: hidden;
            height: 500px;
        }

        .carousel-item img {
            width: 100%;
            height: 300%;
            object-fit: cover;
        }

       
        .carousel-caption {
            color: white;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 10px;
        }

        .carousel-caption h5 {
            font-size: 2rem;
        }

       
        .carousel-control-prev-icon, .carousel-control-next-icon {
            background-color: #009900; 
            border-radius: 50%;
            height: 40px;
            width: 40px;
        }

        .carousel-indicators [data-bs-target] {
            background-color: #009900; 
        }





         * {
  box-sizing: border-box;
  padding: 0;
  margin: 0;
}

:root {
  --purple: hsl(240, 80%, 89%);
  --pink: hsl(0, 59%, 94%);
  --light-bg: hsl(204, 37%, 92%);
  --light-gray-bg: hsl(0, 0%, 94%);
  --white: hsl(0, 0%, 100%);
  --dark: hsl(0, 0%, 7%);
  --text-gray: hsl(0, 0%, 30%);
}

body {
  background: var(--light-bg);
  font-family: "Space Grotesk", sans-serif;
  color: var(--dark);
}

h3 {
  font-size: 1.5em;
  font-weight: 700;
}

p {
  font-size: 1em;
  line-height: 1.7;
  font-weight: 300;
  color: var(--text-gray);
}

.description {
  white-space: wrap;
}

a {
  text-decoration: none;
  color: inherit;
}

.c-h2 {
    text-align: center; 
    margin-bottom: 40px; 
}

.c-h2 h1 {
    font-size: 3.5em; /* Larger font size */
    font-weight: bold; /* Bold text */
    color: green; /* Green color */
    margin-bottom: 10px; /* Spacing below h1 */
}

.c-h2 h4 {
    font-size: 1.5em; 
    margin-bottom: 10px; 
}

.c-h2 p {
    font-size: 1.2em; 
    color: var(--text-gray); 
    max-width: 600px; 
    margin: 0 auto; 
}

.wrap {
  display: flex;
  justify: space-between;
  align-items: stretch;
  width: 100%;
  gap: 24px;
  padding: 24px;
  flex-wrap: wrap;
}

.box {
  display: flex;
  flex-direction: column;
  flex-basis: 100%;
  position: relative;
  padding: 24px;
  background: #fff;
   border-radius: 15px;
}

.box-top {
  display: flex;
  flex-direction: column;
  position: relative;
  gap: 12px;
  margin-bottom: 36px;
}

.box-image {
  width: 100%;
  height: 360px;
  object-fit: cover;
  object-position: 50% 20%;
}

.title-flex {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.box-title {
  border-left: 3px solid var(--purple);
  padding-left: 12px;
}

.user-follow-info {
  color: hsl(0, 0%, 60%);
}

.button {
  display: block;
  justify-content: center;
  align-items: center;
  text-align: center;
  margin-top: auto;
  padding: 16px;
  color: #000;
  background: transparent;
  box-shadow: 0px 0px 0px 1px black inset;
  transition: background 0.4s ease;
}

.button:hover {
  background: var(--purple);
}

.fill-one {
  background: var(--light-bg);
}

.fill-two {
  background: var(--pink);
}

/* RESPONSIVE QUERIES */

@media (min-width: 320px) {
  .title-flex {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: start;
  }
  .user-follow-info {
    margin-top: 6px;
  }
}

@media (min-width: 460px) {
  .title-flex {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: start;
  }
  .user-follow-info {
    margin-top: 6px;
  }
}

@media (min-width: 640px) {
  .box {
    flex-basis: calc(50% - 12px);
  }
  .title-flex {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: start;
  }
  .user-follow-info {
    margin-top: 6px;
  }
}

@media (min-width: 840px) {
  .title-flex {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: start;
  }
  .user-follow-info {
    margin-top: 6px;
  }
}

@media (min-width: 1024px) {
  .box {
    flex-basis: calc(33.3% - 16px);
  }
  .title-flex {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: start;
  }
  .user-follow-info {
    margin-top: 6px;
  }
}

@media (min-width: 1100px) {
  .box {
    flex-basis: calc(25% - 18px);
  }
}


     @import url('https://fonts.googleapis.com/css2?family=Righteous&display=swap');
     @import url('https://fonts.googleapis.com/css2?family=Lato:wght@300&display=swap');

    

    .container {
      backdrop-filter: blur(16px) saturate(180%);
      -webkit-backdrop-filter: blur(16px) saturate(180%);
      background-color: rgba(17, 25, 40, 0.25);
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, 0.125);  
      padding: 38px;  
      filter: drop-shadow(0 30px 10px rgba(0,0,0,0.125));
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content:center;
      text-align: center;
    }

    .wrapper {
      width: 100%;
      height: 100%;
    }

    .banner-image {
      background-image:url(Images/fr3.jpg);
      background-position: center;
      background-size: cover;
      height: 300px;
      width: 100%;
      border-radius: 12px;
      border: 1px solid rgba(255,255,255, 0.255)
    }

    .button-wrapper {
      margin-top: 18px;
    }

    .btn {
      border: none;
      padding: 12px 24px;
      border-radius: 24px;
      font-size: 0.8rem;  
      letter-spacing: 2px;  
      cursor: pointer;
    }

    .btn + .btn {
      margin-left: 10px;
    }

    .outline {
      background: transparent;
      color: rgba(0, 212, 255, 0.9);
      border: 1px solid rgba(0, 212, 255, 0.6);
      transition: all .3s ease;
    }

    .outline:hover {
      transform: scale(1.125);
      color: rgba(255, 255, 255, 0.9);
      border-color: rgba(255, 255, 255, 0.9);
      transition: all .3s ease;  
    }

    .fill {
      background: #00ff7f;
      color: rgba(255,255,255,0.95);
      filter: drop-shadow(0);
      font-weight: bold;
      transition: all .3s ease; 
    }

    .fill:hover {
      transform: scale(1.125);  
      border-color: rgba(255, 255, 255, 0.9);
      filter: drop-shadow(0 10px 5px rgba(0,0,0,0.125));
      transition: all .3s ease;    
    }


    .card-container {
            display: flex;
            gap: 20px;
        }
        .card {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
           /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);*/
            text-align: center;
            width: 200px;
        }
        .card h1 {
            font-size: 24px;
            color: #333;
        }
        .card p {
            font-size: 18px;
            color: #666;
        }

        .btnn {
      border: none;
      padding: 12px 24px;
      border-radius: 24px;
      font-size: 0.8rem;  
      letter-spacing: 2px;  
      cursor: pointer;
    }

    .btnn + .btnn {
      margin-left: 10px;
    }

    .btnn.outline {
      background: transparent;
      color: rgba(0, 212, 255, 0.9);
      border: 1px solid rgba(0, 212, 255, 0.6);
      transition: all .3s ease;
    }

    .btnn.outline:hover {
      transform: scale(1.125);
      color: rgba(98, 223, 137, 0.4);
      border-color: rgba(255, 255, 255, 0.9);
      transition: all .3s ease;  
    }

        .filll {
      background: #00ff7f;
      color: rgba(255,255,255,0.95);
      filter: drop-shadow(0);
      font-weight: bold;
      transition: all .3s ease; 
    }

    .filll:hover {
      transform: scale(1.125);  
      border-color: rgba(255, 255, 255, 0.9);
      filter: drop-shadow(0 10px 5px rgba(0,0,0,0.125));
      transition: all .3s ease;    
    }

    .c-h22 {
    text-align: center; 
    margin-bottom: 40px; 
}

.c-h22 h1 {
    font-size: 3.5em;
    font-weight: bold;
    color: green;
    margin-bottom: 10px;
}

    </style>
</head>
<body>

<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
    <!-- Indicators -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="Images/f4.jpg" class="d-block w-100" alt="First Slide">
            <div class="carousel-caption d-none d-md-block">
                <h5>Fresh from the Farm, Delivered to You</h5>
                <p>Explore our wide range of organic farm products. From fresh vegetables to dairy, get the best quality, straight from the farm to your doorstep</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="Images/f6.jpg" class="d-block w-100" alt="Second Slide">
            <div class="carousel-caption d-none d-md-block">
                <h5>Second Slide</h5>
                <p>Description for the second slide.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="Images/f2.jpg" class="d-block w-100" alt="Third Slide">
            <div class="carousel-caption d-none d-md-block">
                <h5>Third Slide</h5>
                <p>Description for the third slide.</p>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<br>
<br>
<br>


<div class="container">
    <div class="wrapper">
      <div class="banner-image"> </div>
      <h1 style="color: rgba(255,255,255,0.98); text-transform: uppercase; font-size: 2.4rem;">
        Welcome To <br>The World of GreenTrack
      </h1>

      <p style="color: #fff; text-align: center; font-size: 0.8rem; line-height: 150%; letter-spacing: 2px; text-transform: uppercase;">
        At GreenTracking, we are passionate about bringing fresh, sustainable, and <br>organic farm products straight to your door. Join us in supporting local <br>agriculture and living a healthier, eco-friendly lifestyle.
      </p>

    </div>
    <div class="button-wrapper"> 
      <button class="btn fill"><a href="about.php">View More</a></button>
    </div>
  </div>

 <div class="c-h2">
        <h1>Our Services</h1>
        <h4>YOUR GATEWAY TO FRESH, SUSTAINABLE LIVING</h4>
        <p>From farm-fresh produce to seamless shopping, we bring quality and sustainability to your table</p>
    </div>
 <div class="wrap">
  <div class="box">
    <div class="box-top">
      <img class="box-image" src="Images/OIPser1.jpg">
      <div class="title-flex">
        <h3 class="box-title">🌿Fresh Farm Produce</h3>
        <p class="user-follow-info">📌 Buy fresh vegetables, fruits, dairy, and meat directly from our farm.</p>
      </div>
      <p class="description">We take pride in offering farm-fresh products grown and harvested with care. Our vegetables and fruits are hand-picked at peak freshness, while our dairy and meat come from healthy livestock. We ensure high-quality, organic, and chemical-free food for a healthier lifestyle.</p>
    </div>
  </div>
  <div class="box">
    <div class="box-top">
      <img class="box-image" src="Images/a-r34-1.jpg" >
      <div class="title-flex">
        <h3 class="box-title">🛒Easy Online Ordering</h3>
        <p class="user-follow-info">📌 Browse, select, and order farm-fresh products in just a few clicks!</p>
      </div>
      <p class="description">Our platform makes it easy to explore and order farm products. With a smooth selection process, placing orders is quick and hassle-free. Secure your fresh items ahead of time and pick them up at your convenience.</p>
    </div>
  </div>
  <div class="box">
    <div class="box-top">
      <img class="box-image" src="Images/OIPor2.jpg">
      <div class="title-flex">
        <h3 class="box-title">🌱Organic & Chemical-Free Farming</h3>
        <p class="user-follow-info">📌 We promote sustainable and eco-friendly farming practices.</p>
      </div>
      <p class="description">We use environmentally friendly methods, avoiding harmful pesticides and synthetic fertilizers. Our organic farming ensures safe, nutrient-rich produce while protecting soil and biodiversity. By prioritizing sustainability, we support eco-friendly agriculture.</p>
    </div>
  </div>
  <div class="box">
    <div class="box-top">
      <img class="box-image" src="Images/r4-4.jpg">
      <div class="title-flex">
        <h3 class="box-title">🏷Seasonal & Special Offers</h3>
        <p class="user-follow-info">📌 Get exclusive discounts on fresh seasonal produce</p>
      </div>
      <p class="description">Enjoy the freshest in-season fruits, vegetables, and dairy products. We offer limited-time promotions and discounts on select farm products. Seasonal shopping provides better taste, nutrition, and affordability while supporting local farming.</p>
    </div>
  </div>
</div>

<br>
<br>
<br>

<div class="c-h22">
        <h1>🌿 GreenTracking's Ultimate Savings – <br>Shop & Save Big! 🌿</h1>
    </div>
<div class="card-container" style="font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 50vh;  margin: 0;">
         <div class="card">
            <h1>🎉Discount 1🎉</h1>
            <p>10% OFF On All Products!</p>
            <button class="btnn fill"><a href ="discount.php">View More</a></button>
        </div>

        
        <div class="card">
            <h1>🎉Discount 2🎉</h1>
            <p>15% OFF on All Meat Products!</p>
            <button class="btnn fill"><a href ="discount.php">View More</a></button>
        </div>
        <div class="card">
            <h1>🎉Discount 3🎉</h1>
            <p>10% OFF On All Products!</p>
            <button class="btnn fill"><a href ="discount.php">View More</a></button>
        </div>
   
  </div>



<?php include 'footer.php'; ?>

</body>
</html>