<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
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

      /* Content Styling */
      .content {
        margin-left: 270px;
        padding: 0 20px 20px 20px; 

      .container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0;  
      }

      .container h1 {
        margin-top: 0; 
        padding-top: 0;  
        text-align: center;
        font-size: 32px;
        font-family: 'Montserrat', sans-serif;
      }


      table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0px; 
        font-size: 18px;
      }

      th, td {
        padding: 15px; 
        border: 1px solid #ddd;
        text-align: left;
      }

      th {
        background-color: #28a745; 
        color: white;
        text-align: center;
        font-size: 20px;
      }

      tr:hover {
        background-color: #f1f1f1; 
      }

      .action-buttons a {
        margin-right: 10px;
        text-decoration: none;
      }

      .delete-btn {
        color: green;
      }

      .edit-btn {
        color: blue;
      }

      /* Header Styling */
      header {
        color: white;
        padding: 15px;
        text-align: center;
        font-family: 'Montserrat', sans-serif;
      }

      header .logo {
        font-size: 28px;
        font-weight: bold;
      }

      header nav ul {
        list-style: none;
        padding: 0;
        margin: 10px 0 0;
        display: flex;
        justify-content: center;
      }

      header nav ul li {
        margin: 0 10px;
      }

      header nav ul li a {
        color: white;
        text-decoration: none;
        font-weight: bold;
      }

      header nav ul li a:hover {
        text-decoration: underline;
      }
</style>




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


<div class="content">
    <div class="container mt-4">
        <div class="row mt-4">
            <div class="col-md-12">
              

                <div class="card p shadow-sm">
                    <h2 class="mt-4"><center>Users</center></h2>
                    <!-- Display Categories -->
                    <table class="table mt-4">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Phone Number</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $con = mysqli_connect("localhost", "root", "");
                                mysqli_select_db($con, "finalgreen");

                                $sql = "SELECT u.user_id, u.user_name, u.phone, u.email, r.role_name 
                                        FROM users u 
                                        JOIN roles r ON u.role_id = r.role_id 
                                        ORDER BY u.user_id";
                                $result = mysqli_query($con, $sql);
                                

                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_array($result)) {
                                        echo "<tr>";
                                        echo "<td>" . $row["user_id"] . "</td>";
                                        echo "<td>" . $row["user_name"] . "</td>";
                                        echo "<td>" . $row["phone"] . "</td>";
                                        echo "<td>" . $row["email"] . "</td>";
                                        echo "<td>" . $row["role_name"] . "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5'>No users found</td></tr>";
                                }

                                echo "</table>";

                                mysqli_close($con);
                            ?>


                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

