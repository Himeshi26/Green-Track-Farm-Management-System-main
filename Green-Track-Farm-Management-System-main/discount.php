

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grocery Sale Form</title>
    <style>
        /* General body styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Container for the form */
        .form-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 800px;
            text-align: center;
        }

        /* Header styling */
        .header {
            background-color: #28a745;
            color: #fff;
            padding: 20px;
            border-radius: 10px 10px 0 0;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 2.5rem;
        }

        .header p {
            margin: 10px 0 0;
            font-size: 1.2rem;
        }

        /* Product grid styling */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .product-card {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .product-card img {
            width: 100%;
            max-width: 150px;
            height: auto;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .product-card h3 {
            margin: 0 0 10px;
            font-size: 1.5rem;
            color: #333;
        }

        .product-card p {
            margin: 0;
            font-size: 1rem;
            color: #777;
        }

        .product-card .price {
            font-size: 1.2rem;
            color: #777;
            text-decoration: line-through; /* Strikethrough for regular price */
            margin-top: 10px;
        }

        .product-card .discounted-price {
            font-size: 1.5rem;
            color: #28a745;
            font-weight: bold;
            margin-top: 5px;
        }

        /* Footer styling */
        .footer {
            background-color: #333;
            color: #fff;
            padding: 20px;
            border-radius: 0 0 10px 10px;
            margin-top: 20px;
        }

        .footer p {
            margin: 0;
            font-size: 1rem;
        }

        .footer a {
            color: #28a745;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <!-- Header Section -->
        <div class="header">
            <h1>Fresh and Healthy Vegetables</h1>
            <h2>Labuduwa Farm Product</h2>
        </div>

        <div class="product-grid">
            <!-- Product 1 -->
            <div class="product-card">
                <img src="SKU-0953_0-1732604591293.webp" alt="Product 1">
                <h3>Chiken</h3>
                <p>REGULAR PRICE</p>
                <p class="price">Rs:1100</p>
                <p class="discounted-price">Rs:900</p>
            </div>

            <div class="product-card">
                <img src="images.jpeg" alt="Product 2">
                <h3>Tomato</h3>
                <p>REGULAR PRICE</p>
                <p class="price">Rs:300</p>
                <p class="discounted-price">Rs:190</p>
            </div>

            <div class="product-card">
                <img src="carrots on wood-1.webp" alt="Product 3">
                <h3>Carrots</h3>
                <p>REGULAR PRICE</p>
                <p class="price">Rs:500</p>
                <p class="discounted-price">Rs:350</p>
            </div>

            <div class="product-card">
                <img src="Watermelon.webp" alt="Product 4">
                <h3>Watermellon</h3>
                <p>REGULAR PRICE</p>
                <p class="price">Rs:400</p>
                <p class="discounted-price">$200</p>
            </div>

            <div class="product-card">
                <img src="kiwi.jpg.webp" alt="Product 5">
                <h3>Kiwi</h3>
                <p>REGULAR PRICE</p>
                <p class="price">Rs:300</p>
                <p class="discounted-price">Rs:250</p>
            </div>

            <div class="product-card">
                <img src="original-imagzzmhwnmbhm9d.webp" alt="Product 6">
                <h3>Thuba</h3>
                <p>REGULAR PRICE</p>
                <p class="price">RS:400</p>
                <p class="discounted-price">Rs:300</p>
            </div>
              
            <div class="product-card">
                <img src="mango.jpg" alt="Product 6">
                <h3>Mango</h3>
                <p>REGULAR PRICE</p>
                <p class="price">RS:400</p>
                <p class="discounted-price">Rs:300</p>
            </div>
             <div class="product-card">
                <img src= "katu anoda.jpg" alt="Product 6">
                <h3>Soursoup</h3>
                <p>REGULAR PRICE</p>
                <p class="price">RS:500</p>
                <p class="discounted-price">Rs:300</p>
            </div>
             <div class="product-card">
                <img src= "fresh-cabbage-isolated-white-background_454083-186.avif"alt="Product 6">
                <h3>Cabage</h3>
                <p>REGULAR PRICE</p>
                <p class="price">RS:300</p>
                <p class="discounted-price">Rs:150</p>
            </div>
        </div>

        <!-- Footer Section -->
        <div class="footer">
            <p>MARKET | +123456780 | <a href="http:greentract.com">www.greentrack.com</a></p>
        </div>
    </div>
</body>
</html>

