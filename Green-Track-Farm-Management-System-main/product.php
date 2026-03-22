<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Green Market - Products</title>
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
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            background-color: rgba(105, 205, 175, 0.25);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.125);
            padding: 38px;
            filter: drop-shadow(0 30px 10px rgba(0, 0, 0, 0.125));
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin: 20px auto;
            max-width: 1200px;
        }
        .banner-image1 {
            background-image: url("Images/r4-4.jpg");
            background-position: center;
            background-size: cover;
            height: 500px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.255);
        }
        h2 {
            color: #000;
            font-size: 26px;
            font-weight: 300;
            text-align: center;
            text-transform: uppercase;
            position: relative;
            margin: 30px 0 60px;
        }
        h2::after {
            content: "";
            width: 100px;
            position: absolute;
            margin: 0 auto;
            height: 4px;
            border-radius: 1px;
            background: #7ac400;
            left: 0;
            right: 0;
            bottom: -20px;
        }
        .carousel {
            margin: 50px auto;
            padding: 0 70px;
        }
        .carousel .item {
            color: #747d89;
            min-height: 325px;
            text-align: center;
            overflow: hidden;
        }
        .carousel .thumb-wrapper {
            padding: 25px 15px;
            background: #fff;
            border-radius: 6px;
            text-align: center;
            position: relative;
            box-shadow: 0 2px 3px rgba(0,0,0,0.2);
        }
        .carousel .item .img-box {
            height: 120px;
            margin-bottom: 20px;
            width: 100%;
            position: relative;
        }
        .carousel .item img {
            max-width: 100%;
            max-height: 100%;
            display: inline-block;
            position: absolute;
            bottom: 0;
            margin: 0 auto;
            left: 0;
            right: 0;
        }
        .carousel .item h4 {
            font-size: 18px;
        }
        .carousel .thumb-content .btn {
            color: #7ac400;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: bold;
            background: none;
            border: 1px solid #7ac400;
            padding: 6px 14px;
            margin-top: 5px;
            line-height: 16px;
            border-radius: 20px;
        }
        .carousel .thumb-content .btn:hover {
            color: #fff;
            background: #7ac400;
        }
        .carousel .item-price {
            font-size: 13px;
            padding: 2px 0;
        }
        .carousel-control-prev, .carousel-control-next {
            height: 44px;
            width: 40px;
            background: #7ac400;
            margin: auto 0;
            border-radius: 4px;
            opacity: 0.8;
        }
        .carousel-control-prev:hover, .carousel-control-next:hover {
            background: #78bf00;
            opacity: 1;
        }
        .carousel-control-prev i, .carousel-control-next i {
            font-size: 36px;
            position: absolute;
            top: 50%;
            display: inline-block;
            margin: -19px 0 0 0;
            z-index: 5;
            left: 0;
            right: 0;
            color: #fff;
            text-shadow: none;
            font-weight: bold;
        }
        .carousel-control-prev i {
            margin-left: -2px;
        }
        .carousel-control-next i {
            margin-right: -4px;
        }
        .carousel-indicators {
            bottom: -50px;
        }
        .carousel-indicators li, .carousel-indicators li.active {
            width: 10px;
            height: 10px;
            margin: 4px;
            border-radius: 50%;
            border: none;
            background: rgba(0, 0, 0, 0.2);
        }
        .carousel-indicators li.active {
            background: rgba(0, 0, 0, 0.6);
        }
        .carousel .wish-icon {
            position: absolute;
            right: 10px;
            top: 10px;
            z-index: 99;
            cursor: pointer;
            font-size: 16px;
        }
        .carousel .wish-icon .fa-heart {
            color: #ff6161;
        }
        .star-rating i {
            font-size: 14px;
            color: #ffc000;
        }
        .categories-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .category-card {
            width: 240px;
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.08);
            text-align: center;
            transition: all 0.3s ease;
            overflow: hidden;
            cursor: pointer;
        }
        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 25px rgba(0,0,0,0.12);
        }
        .category-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }
        .category-name {
            color: #2c3e50;
            font-size: 20px;
            margin: 0;
            padding: 25px 10px;
            font-weight: 600;
        }
        .product-card {
            width: 200px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            background: #fff;
            transition: all 0.3s ease;
        }
        .product-card:hover {
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            transform: translateY(-5px);
        }
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            .banner-image1 {
                height: 300px;
            }
            .carousel {
                padding: 0 20px;
            }
        }
        @media (max-width: 576px) {
            .category-card {
                width: 100%;
                max-width: 300px;
            }
            .product-card {
                width: 100%;
                max-width: 200px;
                margin: 5px auto;
            }
        }
    </style>
    <script>
        $(document).ready(function(){
            $(".wish-icon i").click(function(){
                $(this).toggleClass("fa-heart fa-heart-o");
            });
            $('.category-card').click(function(){
                const categoryName = $(this).find('.category-name').text();
                alert(You selected the ${categoryName} category);
            });
        });
    </script>
</head>
<body>
    <div class="container">
        <div class="wrapper">
            <div class="banner-image1"></div>
            <h1 style="color: white; text-transform: uppercase; font-size: 2.4rem; font-weight: bold;">
                OUR PRODUCTS
            </h1>
            <p style="color: black; text-align: center; font-family: 'Montserrat'; font-size: 0.8rem; line-height: 150%; letter-spacing: 2px; text-transform: uppercase;">
                Discover nature's finest selection of farm-fresh vegetables, hand-picked at peak ripeness for maximum flavor and nutrition; juicy, sun-ripened fruits bursting with natural sweetness and essential vitamins; premium cuts of humanely-raised meat aged to perfection for exceptional tenderness; farm-fresh eggs with golden yolks from free-range chickens; creamy, nutrient-rich milk from grass-fed cows; and vibrant plants to brighten your home or garden.
            </p>
        </div>
    </div>

    <div class="container-xl">
        <div class="header">
            <h2>Our Categories</h2>
        </div>
        <div class="categories-container">
            <?php
            $category_images = [
                'Vegetables' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
                'Fruits' => 'Images/f8.jpg - Copy',
                'Meat' => 'Images/F9.jpg',
                'Eggs' => 'Images/fresh-eggs-basket-wooden-table_318269-993 - Copy.avif',
                'Milk' => 'https://images.unsplash.com/photo-1550583724-b2692b85b150?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
                'OilSeed' => 'Images/oilseeds.jpeg',
                'Grains' => 'Images/grains.jpeg',
                'Honey & Beeswax' => 'Images/honey.jpeg',
                'Mushroom' => 'Images/mushroom.jpeg',
                'Spices' => 'Images/spices.jpeg',
                'Nuts' => 'Images/nuts.jpeg',
                'Roots' => 'Images/roots.jpeg'
            ];
            $con = mysqli_connect("localhost", "root", "", "finalgreen");
            $category_sql = "SELECT * FROM categories ORDER BY category_name";
            $category_ret = mysqli_query($con, $category_sql);
            while ($category = mysqli_fetch_array($category_ret)) {
                echo "<div class='category-card'>";
                echo "<img src='" . htmlspecialchars($category_images[$category['category_name']] ?? '') . "' alt='" . htmlspecialchars($category['category_name']) . "' class='category-image'>";
                echo "<p class='category-name'>" . htmlspecialchars($category['category_name']) . "</p>";
                echo "</div>";
            }
            ?>
        </div>

        <div class="row">
            <div class="col-md-12">
                <h2>Featured <b>Products</b></h2>
                <div id="myCarousel" class="carousel slide" data-ride="carousel" data-interval="0">
                    <ol class="carousel-indicators">
                        <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                        <li data-target="#myCarousel" data-slide-to="1"></li>
                        <li data-target="#myCarousel" data-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner">
                        <div class="item carousel-item active">
                            <div class="row">
                                <?php
                                $featured_products = [
                                    ['image' => 'Images/apple-red.jpg', 'name' => 'Red Apple', 'old_price' => 400.00, 'price' => 299.00],
                                    ['image' => 'Images/woodapple.jpg', 'name' => 'Woodapple', 'old_price' => 250.00, 'price' => 199.00],
                                    ['image' => 'Images/delum.jpg', 'name' => 'Delum', 'old_price' => 899.00, 'price' => 699.00],
                                    ['image' => 'Images/4.jpg', 'name' => 'Farm Eggs', 'old_price' => 315.00, 'price' => 250.00]
                                ];
                                foreach ($featured_products as $product) {
                                    echo "<div class='col-sm-3'>";
                                    echo "<div class='thumb-wrapper'>";
                                    echo "<span class='wish-icon'><i class='fa fa-heart-o'></i></span>";
                                    echo "<div class='img-box'>";
                                    echo "<img src='" . $product['image'] . "' class='img-fluid' alt='" . $product['name'] . "'>";
                                    echo "</div>";
                                    echo "<div class='thumb-content'>";
                                    echo "<h4>" . $product['name'] . "</h4>";
                                    echo "<div class='star-rating'>";
                                    echo "<ul class='list-inline'>";
                                    for ($i = 0; $i < 5; $i++) {
                                        echo "<li class='list-inline-item'><i class='fa fa-star " . ($i < 4 ? '' : 'fa-star-o') . "'></i></li>";
                                    }
                                    echo "</ul>";
                                    echo "</div>";
                                    echo "<p class='item-price'><strike>Rs." . number_format($product['old_price'], 2) . "</strike> <b>Rs." . number_format($product['price'], 2) . "</b></p>";
                                    echo "<a href='#' class='btn btn-primary'>Add to Cart</a>";
                                    echo "</div>";
                                    echo "</div>";
                                    echo "</div>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#myCarousel" data-slide="prev"><i class="fa fa-angle-left"></i></a>
                    <a class="carousel-control-next" href="#myCarousel" data-slide="next"><i class="fa fa-angle-right"></i></a>
                </div>
            </div>
        </div>

        <h2>Our Products</h2>
        <?php
        mysqli_data_seek($category_ret, 0);
        while ($category = mysqli_fetch_array($category_ret)) {
            $sql = "SELECT * FROM product WHERE category_id = " . $category['category_id'];
            $ret = mysqli_query($con, $sql);
            if (mysqli_num_rows($ret) > 0) {
                echo "<h3 style='margin: 20px 0 10px; color: #333;'>" . htmlspecialchars($category['category_name']) . "</h3>";
                echo "<div style='display: flex; flex-wrap: wrap; justify-content: center; gap: 10px;'>";
                while ($row = mysqli_fetch_array($ret)) {
                    echo "<div class='product-card'>";
                    echo "<img src='" . htmlspecialchars($row['image']) . "' width='100%' height='150px' style='object-fit: cover; border-radius: 5px;'>";
                    echo "<h3 style='font-size: 16px; margin: 10px 0;'>" . htmlspecialchars($row['name']) . "</h3>";
                    echo "<p style='color: #666; margin: 5px 0;'>Price: Rs. " . number_format($row['price'], 2) . "</p>";
                    echo "<form action='cart.php' method='POST'>";
                    echo "<input type='hidden' name='product_id' value='" . htmlspecialchars($row['product_id']) . "'>";
                    echo "<input type='hidden' name='product_name' value='" . htmlspecialchars($row['name']) . "'>";
                    echo "<input type='hidden' name='product_price' value='" . htmlspecialchars($row['price']) . "'>";
                    echo "<input type='hidden' name='product_image' value='" . htmlspecialchars($row['image']) . "'>";
                    echo "<input type='number' name='quantity' value='1' min='1' style='width: 50px; padding: 5px; margin: 5px 0; border: 1px solid #ccc; border-radius: 3px;' required>";
                    echo "<button type='submit' name='add_to_cart' style='padding: 5px 10px; background: #28a745; color: white; border: none; border-radius: 3px; cursor: pointer;'>Add to Cart</button>";
                    echo "</form>";
                    echo "</div>";
                }
                echo "</div>";
            }
        }
        mysqli_close($con);
        ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>