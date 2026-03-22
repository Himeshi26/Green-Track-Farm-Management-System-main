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

    if (!move_uploaded_file($tmpImage, $uploadPath)) {
        echo "Error uploading image.<br>";
    }

    if ($pid == "" || $name == "" || $des == "" || $qt == "" || $price == "" || $category == "") {
        echo "Please fill in all fields.<br>";
    } else {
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
}

if(isset($_GET["delete_id"])){
    $del_id = $_GET["delete_id"];
    $con = mysqli_connect("localhost", "root", "");
    mysqli_select_db($con, "finalgreen");

    $sql = "DELETE FROM product WHERE product_id=$del_id";
    $ret = mysqli_query($con, $sql);



    mysqli_close($con);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Entry Form</title>
    <script type="text/javascript">
        function openPopup(url) {
            window.open(url, 'popup', 'width=600,height=600');
            return false;
        }
    </script>
</head>
<body>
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

echo "<table border='1' cellpadding='10'>";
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
            <a href='update_product.php?edit_id=".$row['product_id']."' onclick=\"openPopup(this.href); return false;\">Update</a> | 
            <a href='?delete_id=".$row['product_id']."' onclick=\"return confirm('Are you sure to delete?')\">Delete</a>
          </td>";
    echo "</tr>";
}
echo "</table>";

mysqli_close($con);
?>
</body>
</html>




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

if(isset($_GET["delete_id"])){
    $del_id = $_GET["delete_id"];
    $con = mysqli_connect("localhost", "root", "");
    mysqli_select_db($con, "finalgreen");

    $sql = "DELETE FROM product WHERE product_id=$del_id";
    $ret = mysqli_query($con, $sql);



    mysqli_close($con);
}

?>


<!DOCTYPE html>
<html>
<head>
    <title>Product Entry Form</title>
</head>
<body>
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

echo "<table border='1' cellpadding='10'>";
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
            <a href='update_product.php?edit_id=".$row['product_id']."' onclick=\"openPopup(this.href); return false;\">Update</a> | 
            <a href='?delete_id=".$row['product_id']."' onclick=\"return confirm('Are you sure to delete?')\">Delete</a>
          </td>";
    echo "</tr>";

}
echo "</table>";

mysqli_close($con);
?>
</body>
</html>

