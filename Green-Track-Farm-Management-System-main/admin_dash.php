
<?php
$con = mysqli_connect("localhost", "root", "");
mysqli_select_db($con, "finalgreen");

$sql = "SELECT COUNT(*) AS total_orders FROM orders";
$ret = mysqli_query($con, $sql);
$row = mysqli_fetch_array($ret);
$total_orders = $row['total_orders'];

mysqli_close($con);
?>

<?php
$con = mysqli_connect("localhost", "root", "");
mysqli_select_db($con, "finalgreen");

$sql = "SELECT COUNT(*) AS total_users FROM users";
$ret = mysqli_query($con, $sql);
$row = mysqli_fetch_array($ret);
$total_users = $row['total_users'];

mysqli_close($con);
?>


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

  .main-panel {
    margin-left: 250px;
    padding: 20px;
  }

  .card-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
  }

  .card {
    background-color: #ffffff;
    border: 1px solid #c8e6c9;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0, 128, 0, 0.1);
    padding: 20px;
    flex: 1 1 calc(33.3333% - 20px);
    min-width: 300px;
    transition: transform 0.2s;
  }

  .card:hover {
    transform: translateY(-5px);
  }

  .card-header {
    font-weight: bold;
    font-size: 18px;
    color: #2e7d32;
    margin-bottom: 10px;
  }

  .messages-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    box-shadow: 0 2px 4px rgba(0, 100, 0, 0.1);
    border-radius: 8px;
    overflow: hidden;
  }

  .messages-table th {
    background-color: #c8e6c9;
    font-weight: bold;
    padding: 12px 15px;
  }

  .messages-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
  }

  .messages-table tr:nth-child(even) {
    background-color: #f1f8e9;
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
</style>
</head>

<body>
  <!-- <div class="ccard">
    <header>
      <div class="logo">GreenTrack</div>
      <nav>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
        </ul>
      </nav>
    </header>
  </div> -->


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


  <div class="main-panel">
    <section id="minimal-statistics">
      <div class="row">
        <div class="col-12 mt-3 mb-1">
          <h4 class="text-uppercase">Sales Overview</h4>
          <p>Summary of sales, customers, and revenue.</p>
        </div>
      </div>
      <div class="card-grid">
        <div class="card">
          <div class="card-content">
            <div class="card-body">
              <div class="media d-flex">
                <div class="align-self-center">
                  <i class="icon-basket primary font-large-2 float-left"></i>
                </div>
                <div class="media-body text-right">
                  <h3><?php echo $total_orders; ?></h3>
                  <span>Total Orders</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-content">
            <div class="card-body">
              <div class="media d-flex">
                <div class="align-self-center">
                  <i class="icon-user success font-large-2 float-left"></i>
                </div>
                <div class="media-body text-right">
                  <h3><?php echo $total_users; ?></h3>
                  <span>Total Users</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-content">
            <div class="card-body">
              <div class="media d-flex">
                <div class="align-self-center">
                  <i class="icon-wallet warning font-large-2 float-left"></i>
                </div>
                <div class="media-body text-right">
                  <h3>RS.86,000</h3>
                  <span>Total Revenue</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        
      </div>
    </section>

    <div class="card">
      <div class="card-header">Messages</div>
      <div class="card-body">
        <table class="messages-table">
          <thead>
            <tr>
              <th>Category</th>
              <th>Name</th>
              <th>Contact Number</th>
              <th>Email</th>
              <th>Message</th>
              <th>Created At</th>
            </tr>
          </thead>
          <tbody>

          <?php 
          $con = mysqli_connect("localhost", "root", "");
          mysqli_select_db($con, "finalgreen");

          $sql = "SELECT category, name, contact_number, email, message, created_at FROM comments";
          $result = mysqli_query($con, $sql);

          if (mysqli_num_rows($result) > 0) {
              while($row = mysqli_fetch_assoc($result)) {
                  echo "<tr>";
                  echo "<td>" . $row["category"] . "</td>";
                  echo "<td>" . $row["name"] . "</td>";
                  echo "<td>" . $row["contact_number"] . "</td>";
                  echo "<td>" . $row["email"] . "</td>";
                  echo "<td>" . $row["message"] . "</td>";
                  echo "<td>" . $row["created_at"] . "</td>";
                  echo "</tr>";
              }
          } else {
              echo "<tr><td colspan='6'>No comments found.</td></tr>";
          }

          mysqli_close($con);
          ?>

          </tbody>
        </table>
      </div>
    </div>

    <div class="card-grid">
      <div class="card">
        <div class="card-header">Orders</div>
        <div class="card-body">
          <table class="messages-table">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Order Status</th>
                <th>Total Price</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $con = mysqli_connect("localhost", "root", "");
              mysqli_select_db($con, "finalgreen");
              
              $sql = "SELECT * FROM orders";
              $ret = mysqli_query($con, $sql);
              while($row = mysqli_fetch_array($ret)){
                  echo "<tr>";
                  echo "<td>".$row['order_id']."</td>";
                  echo "<td>".$row['order_date']."</td>";
                  echo "<td>".$row['order_status']."</td>";
                  echo "<td>".$row['total_price']."</td>";
                  echo "</tr>";
              }
              echo "</table>";

              mysqli_close($con);
              ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card-header">Products</div>
        <div class="card-body">
          <table class="messages-table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Image</th>
                <th>Category ID</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $con = mysqli_connect("localhost", "root", "");
              mysqli_select_db($con, "finalgreen");
              
              $sql = "SELECT * FROM product";
              $ret = mysqli_query($con, $sql);

              while($row = mysqli_fetch_array($ret)){
                  echo "<tr>";
                  echo "<td>".$row['name']."</td>";
                  echo "<td>".$row['description']."</td>";
                  echo "<td>".$row['quantity']."</td>";
                  echo "<td>".$row['price']."</td>";
                  echo "<td><img src='".$row['image']."' width='80' height='80'></td>";
                  echo "<td>".$row['category_id']."</td>";
                  echo "</tr>";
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

  <!-- JavaScript to Toggle Sub-Sections -->
  <script>
    // Get all main sidebar items with sub-sections
    const sidebarItems = document.querySelectorAll('.sidebar-item');

    sidebarItems.forEach(item => {
      item.addEventListener('click', function(e) {
        e.preventDefault(); // Prevent default link behavior

        // Find the next sibling element (the subnav)
        const subnav = this.nextElementSibling;

        // Toggle the display of the subnav
        if (subnav && subnav.classList.contains('sidebar-subnav')) {
          subnav.style.display = subnav.style.display === 'block' ? 'none' : 'block';
        }

        // Close other open subnavs
        sidebarItems.forEach(otherItem => {
          if (otherItem !== item) {
            const otherSubnav = otherItem.nextElementSibling;
            if (otherSubnav && otherSubnav.classList.contains('sidebar-subnav')) {
              otherSubnav.style.display = 'none';
            }
          }
        });
      });
    });
  </script>

</body>

</html>