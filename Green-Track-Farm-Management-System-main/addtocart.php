<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title> Cart</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
    }

    .product {
      border: 1px solid #ccc;
      padding: 10px;
      margin-bottom: 10px;
      border-radius: 8px;
    }

    .product h3 {
      margin: 0;
    }

    .cart {
      margin-top: 30px;
      padding: 10px;
      border: 2px dashed #444;
      border-radius: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 8px;
    }

    th {
      background-color: #f0f0f0;
    }

    .total {
      font-weight: bold;
      margin-top: 10px;
    }

    button {
      padding: 5px 10px;
      margin-top: 5px;
      cursor: pointer;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 4px;
    }

    button:hover {
      background-color: #218838;
    }
  </style>
</head>
<body>
  <div class="cart">
    <h2>Cart</h2>
    <table id="cart-table">
      <thead>
        <tr>
          <th>Item</th>
          <th>Price (Rs.)</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
    <p class="total" id="total">Total: Rs. 0</p>
  </div>

  <script>
    let total = 0;
    const cartTable = document.querySelector("#cart-table tbody");
    const totalDisplay = document.getElementById("total");

    function addToCart(item, price) {
      const row = cartTable.insertRow();
      row.insertCell(0).textContent = item;
      row.insertCell(1).textContent = price;
      total += price;
      totalDisplay.textContent = "Total: Rs. " + total;
    }
  </script>

</body>
</html>
