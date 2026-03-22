<?php 
if(isset($_POST["btnSave"])){
    $pid = $_POST["txtProductId"];
    $name = $_POST["txtName"];
    $des = $_POST["txtDescription"];
    $qt = $_POST["txtQuantity"];
    $price = $_POST["txtPrice"];
    $category = $_POST["cmbCategory"];

    $image = $_FILES["txtImage"]["name"];
    $tmpImage = $_FILES["txtImage"]["tmp_name"];
    $uploadPath = "uploads/" . basename($image);

    if (!file_exists("uploads")) {
        mkdir("uploads", 0777, true);
    }

    move_uploaded_file($tmpImage, $uploadPath);

    $con = mysqli_connect("localhost", "root", "");
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    mysqli_select_db($con, "finalgreen");

    $sql = "INSERT INTO product (product_id, name, description, quantity, price, image, category_id) 
            VALUES ($pid, '$name', '$des', $qt, $price, '$uploadPath', $category)";
    
    $ret = mysqli_query($con, $sql);

    mysqli_close($con);
}


?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="https://pixinvent.com/stack-responsive-bootstrap-4-admin-template/app-assets/css/bootstrap-extended.min.css">
  <link rel="stylesheet" type="text/css" href="https://pixinvent.com/stack-responsive-bootstrap-4-admin-template/app-assets/fonts/simple-line-icons/style.min.css">
  <link rel="stylesheet" type="text/css" href="https://pixinvent.com/stack-responsive-bootstrap-4-admin-template/app-assets/css/colors.min.css">
  <link href="https://fonts.googleapis.com/css?family=Montserrat&display=swap" rel="stylesheet">
  <style>
  body {
    font-family: 'Montserrat', sans-serif;
    background-color: #f9fdf9;
    margin: 0;
    padding: 20px;
  }

  .ccard {
    background: white
    color: white;
  }

  header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
  }

  .logo {
    font-size: 24px;
    font-weight: bold;
  }

  nav ul {
    list-style: none;
    display: flex;
    margin: 0;
    padding: 0;
  }

  nav ul li {
    margin-left: 20px;
  }

  nav ul li a {
    text-decoration: none;
    color: white;
    font-weight: 500;
  }

  .sidebar {
    width: 250px;
    background-color: white; /* light green */
    height: 100vh;
    padding: 20px;
    position: fixed;
    top: 0;
    left: 0;
    overflow-y: auto;
  }

  .sidebar-logo {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
    color: #1b5e20;
  }

  .sidebar-nav a {
    display: flex;
    align-items: center;
    padding: 10px;
    text-decoration: none;
    color: #1b5e20;
    transition: background-color 0.3s;
    font-size: 16px;
    border-radius: 6px;
  }

  .sidebar-nav a:hover {
    background-color: #66bb6a;
    color: white;
  }

  .sidebar-nav a.active {
    background-color: #388e3c;
    color: white;
    font-weight: bold;
  }

  .sidebar-nav i {
    margin-right: 10px;
    width: 20px;
    text-align: center;
  }

  .sidebar-subnav {
    margin-left: 20px;
    margin-bottom: 10px;
  }

  .sidebar-subnav a {
    padding: 8px 10px;
    font-size: 14px;
    color: #2e7d32;
    display: block;
  }

  .sidebar-subnav a:hover {
    background-color: #c8e6c9;
    border-radius: 5px;
  }


        form {
            width: 400px;
            margin: 0 auto;
            background-color:#f0fff0;
            padding: 20px;
            box-shadow: 0 0 10px #ccc;
            border-radius: 8px;
            sfont-weight: bold;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-weight: bold;
        }

        input[type="submit"],
        input[type="reset"] {
            width: 48%;
            padding: 10px;
            margin-top: 10px;
            border: none;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        input[name="btnSave"] {
            background-color: #28a745;
            float: left;
        }

        input[name="btnReset"] {
            background-color: #dc3545;
            float: right;
        }

        table {
            width: 70%;
            margin-top: 40px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ccc;
        }

        th {
            background-color: #28a745;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #e6f7ff;
        }

        img {
            border-radius: 4px;
        }

        a {
            text-decoration: none;
            color: #007bff;
        }

        a:hover {
            /*text-decoration: underline;*/
        }
    </style>
</head>

<body>
  <div class="ccard">
    <header>
      <div class="logo">GreenTrack</div>
      <nav>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
        </ul>
      </nav>
    </header>
  </div>


  <aside class="sidebar">
    <div class="sidebar-logo">DASHBOARD</div>
    <nav class="sidebar-nav">
    

      <a href="Managerdashboard.php" class="sidebar-item active">
        <i class="fas fa-tachometer-alt"></i> Dashboard
      </a>

      <a href="/products" class="sidebar-item">
        <i class="fas fa-box"></i> Product & Inventory
      </a>

      <nav class="sidebar-subnav">
        <a href="addproduct.php">- Manage Products</a>
        <a href="viewcategory.php">- Manage Product Categories</a>
      </nav>

      <a href="/sales" class="sidebar-item">
        <i class="fas fa-shopping-cart"></i> Sales & Orders
      </a>
      <nav class="sidebar-subnav">
        <a href="orderlist.php">- Manage Orders</a>
      </nav>

      <a href="/suppliers" class="sidebar-item">
        <i class="fas fa-truck"></i> Supplier Management
      </a>
      <nav class="sidebar-subnav">
        <a href="supplierlist.php">- View Suppliers List</a>
      </nav>

      <a href="/customers" class="sidebar-item">
        <i class="fas fa-users"></i> Customer Management
      </a>
      <nav class="sidebar-subnav">
        <a href="customerlist.php">- View Customers List</a>
        <a href="viewfeedback.php">- Manage Customer Complaints & Feedback</a>
      </nav>

      <a href="/reports" class="sidebar-item">
        <i class="fas fa-file-alt"></i> Reports & Analyses
      </a>
      <nav class="sidebar-subnav">
        <a href="report.php">- Genarate Weekly Report</a>
        <a href="newsupplier.php">- Genarate Supplier Report</a>
        <a href="uploadreport.php">- Upload Report</a>
        <a href="viewreport.php">- View Report</a>
      </nav>

      <a href="/users" class="sidebar-item">
        <i class="fas fa-user-cog"></i> User & Role Management
      </a>
      <nav class="sidebar-subnav">
        <a href="userlist.php">- Manage Users</a>
      </nav>
      
      <a href="/profile" class="sidebar-item">
        <i class="fas fa-user"></i> Profile
      </a>
    </nav>
  </aside>

<form name="frmProduct" method="post" action="" enctype="multipart/form-data">
    <h2>Enter Product Details</h2>

    Product ID: <input type="text" name="txtProductId" required><br><br>

    Product Name: <input type="text" name="txtName" size="40" required><br><br>

    Description:<br>
    <textarea name="txtDescription" cols="40" rows="4"></textarea><br><br>

    Quantity: <input type="number" name="txtQuantity" min="0" required><br><br>

    Price (Rs.): <input type="number" step="0.01" name="txtPrice" min="0" required><br><br>

    Image: <input type="file" name="txtImage" accept="image/*"><br><br>

    Category:
    <select name="cmbCategory" required>
        <option value="">-- Select Category --</option>
        <option value="1">Vegetables</option>
        <option value="2">Fruits</option>
        <option value="3">Meat</option>
        <option value="4">Milk</option>
        <option value="5">Eggs</option>
        <option value="6">Oilseed</option>
        <option value="7">Grains</option>
        <option value="8">Honey & Beeswax</option>
        <option value="9">Mushroom</option>
        <option value="10">Spices</option>
        <option value="11">Nuts</option>
        <option value="12">Roots</option>
    </select><br><br>

    <input type="submit" name="btnSave" value="Save Product">
    <input type="reset" name="btnReset" value="Reset">
</form>

<br><hr><br>

<h2>All Products</h2>

<?php
$con = mysqli_connect("localhost", "root", "");
mysqli_select_db($con, "finalgreen");

$sql = "SELECT * FROM product";
$ret = mysqli_query($con, $sql);

echo "<center><table border='1' cellpadding='10'>";
echo "<tr>
        <th>Product ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Image</th>
        <th>Category ID</th>
        <th>Actions</th>
      </tr>";

while($row = mysqli_fetch_array($ret)){
    echo "<tr>";
    echo "<td>".$row['product_id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['description']."</td>";
    echo "<td>".$row['quantity']."</td>";
    echo "<td>".$row['price']."</td>";
    echo "<td><img src='".$row['image']."' width='80' height='80'></td>";
    echo "<td>".$row['category_id']."</td>";
    echo "<td>
    <a href='update_product.php?edit_id=".$row['product_id']."' onclick=\"openPopup(this.href); return false;\">Edit</a> | 
  </td>";
    echo "</tr>";
}
echo "</table></center>";

mysqli_close($con);
?>
</body>
</html>