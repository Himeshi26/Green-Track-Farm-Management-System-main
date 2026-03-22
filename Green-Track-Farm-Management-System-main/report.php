<?php
$con = mysqli_connect("localhost", "root", "");
mysqli_select_db($con, "finalgreen");

$sql = "SELECT 
        DATE(order_date) AS order_day,
        COUNT(*) AS number_of_orders,
        SUM(total_price) AS total_sales
        FROM 
            orders
        WHERE 
            order_date >= CURDATE() - INTERVAL 6 DAY
        GROUP BY 
            DATE(order_date)
        ORDER BY 
            DATE(order_date) DESC";

$result = mysqli_query($con, $sql);

// Set report week period
$report_week = date("d M Y", strtotime("-6 days")) . " - " . date("d M Y");

mysqli_close($con);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="https://pixinvent.com/stack-responsive-bootstrap-4-admin-template/app-assets/css/bootstrap-extended.min.css">
  <link rel="stylesheet" type="text/css" href="https://pixinvent.com/stack-responsive-bootstrap-4-admin-template/app-assets/fonts/simple-line-icons/style.min.css">
  <link rel="stylesheet" type="text/css" href="https://pixinvent.com/stack-responsive-bootstrap-4-admin-template/app-assets/css/colors.min.css">
  <link href="https://fonts.googleapis.com/css?family=Montserrat&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .report-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #f0fff0;
            padding: 20px;
            border: 1px solid #d4d4d4;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1, h2 {
            color: #228B22;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #228B22;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .signature-section {
            margin-top: 30px;
            text-align: right;
        }

        /* Hide print button when printing */
        @media print {
            .print-btn {
                display: none;
            }
        }

        body {
    font-family: 'Montserrat', sans-serif;
    background-color: #f9fdf9;
    margin: 0;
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

    .main-panel {
      margin-left: 250px;
      padding: 20px;
    }

    .breadcrumb {
      margin-bottom: 20px;
      font-size: 14px;
      color: #888;
    }

    .card-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .card {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      flex: 1 1 calc(33.3333% - 20px);
      min-width: 300px;
      box-sizing: border-box;
    }

    .card-header {
      font-weight: bold;
      margin-bottom: 10px;
    }

    .bar-chart-card .card-body {
      height: 200px;
      background-color: #f0f0f0;
    }

    @media (max-width: 991px) {
      .sidebar {
        width: 200px;
      }

      .main-panel {
        margin-left: 200px;
      }
    }

    @media (max-width: 767px) {
      .card {
        flex: 1 1 100%;
      }
    }

    .messages-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      overflow: hidden;
    }

    .messages-table th,
    .messages-table td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    .messages-table th {
      background-color: #f2f2f2;
      font-weight: bold;
    }

    .messages-table tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .ccard {
      background: green;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px;
      background-color: #f0f0f0;
    }

    nav ul {
      list-style: none;
      display: flex;
    }

    nav ul li {
      margin-left: 20px;
    }

    nav ul li a {
      text-decoration: none;
      color: #333;
    }

    .hero {
      background-image: url('your-image.jpg');
      /* Replace with your image path */
      background-size: cover;
      background-position: center;
      height: 500px;
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      text-align: center;
    }



    .addre.form {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 128, 0, 0.2);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }

        .addre.label {
            font-size: 18px;
            color: #2e7d32;
            display: block;
            margin-bottom: 10px;
        }

        .addre.input[type="file"] {
            padding: 10px;
            border: 2px solid #c8e6c9;
            border-radius: 8px;
            width: 100%;
            margin-bottom: 20px;
            cursor: pointer;
        }

        .addre.button {
            background-color: #4caf50;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .addre.button:hover {
            background-color: #388e3c;
        }

        .addre.body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eafaf1; /* light green background */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }


        @media print {
    body * {
        visibility: hidden;
    }

    .report-container, .report-container * {
        visibility: visible;
    }

    .report-container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }

    .print-btn {
        display: none;
    }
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


    <div class="report-container">
        <h1>WEEKLY SALES REPORT</h1>
        <h2>Labuduwa Farm</h2>
        <p>Labuduwa Farm, Labuduwa, Akmeenana, Galle.</p>
        <p>PHONE: +123 456 7890 | EMAIL: adgreentracking@gmail.com</p>
        <hr>
        <p><strong>REPORT WEEK OF:</strong> <?php echo $report_week; ?></p>
        <p><strong>REPORT PREPARED BY:</strong> Admin</p>

        <table>
            <thead>
                <tr>
                    <th>Order Day</th>               
                    <th>Number of Orders</th>
                    <th>Total Sales</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0) : ?>
                    <?php while ($row = $result->fetch_assoc()) : ?>
                        <tr>
                            <td><?php echo $row["order_day"]; ?></td>
                            <td><?php echo $row["number_of_orders"]; ?></td>
                            <td><?php echo number_format($row["total_sales"], 2); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7">No sales data available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <button class="print-btn" onclick="window.print()">Print Report</button>
    </div>
    <br>
    <br>
 
</body>
</html>
