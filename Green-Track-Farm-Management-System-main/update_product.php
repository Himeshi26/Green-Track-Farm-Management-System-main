<?php
$con = mysqli_connect("localhost", "root", "", "finalgreen");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET["edit_id"])) {
    $edit_id = intval($_GET["edit_id"]);
    $stmt = mysqli_prepare($con, "SELECT * FROM product WHERE product_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_array($result);
    mysqli_stmt_close($stmt);

    if (!$row) {
        die("Product not found.");
    }
}

if (isset($_POST["btnUpdate"])) {
    $pid = intval($_POST["txtProductId"]);
    $name = $_POST["txtName"];
    $des = $_POST["txtDescription"];
    $qt = intval($_POST["txtQuantity"]);
    $price = floatval($_POST["txtPrice"]);
    $category = intval($_POST["cmbCategory"]);

    $image = $_FILES["txtImage"]["name"];
    $tmpImage = $_FILES["txtImage"]["tmp_name"];
    $uploadPath = "";
    $updateImage = false;

    if (!file_exists("uploads")) {
        mkdir("uploads", 0777, true);
    }

    if (!empty($image)) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileType = mime_content_type($tmpImage);
        if (!in_array($fileType, $allowedTypes)) {
            die("Invalid image format. Only JPG, PNG, and GIF are allowed.");
        }

        if ($_FILES["txtImage"]["size"] > 2 * 1024 * 1024) {
            die("Image size should not exceed 2MB.");
        }

        $uploadPath = "uploads/" . basename($image);
        move_uploaded_file($tmpImage, $uploadPath);
        $updateImage = true;
    }

    if ($updateImage) {
        $stmt = mysqli_prepare($con, "UPDATE product SET name=?, description=?, quantity=?, price=?, image=?, category_id=? WHERE product_id=?");
        mysqli_stmt_bind_param($stmt, "ssidsii", $name, $des, $qt, $price, $uploadPath, $category, $pid);
    } 
  else {
    $stmt = mysqli_prepare($con, "UPDATE product SET name=?, description=?, quantity=?, price=?, category_id=? WHERE product_id=?");
    mysqli_stmt_bind_param($stmt, "ssidii", $name, $des, $qt, $price, $category, $pid);
    }


    $rsql = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($rsql) {
        echo "Product updated successfully.";
        echo "<script>window.opener.location.reload(); window.close();</script>";
    } else {
        echo "Update Error: " . mysqli_error($con);
    }
}

if (isset($_POST["btnDelete"])) {
    $pid = intval($_POST["txtProductId"]);
    $stmt = mysqli_prepare($con, "DELETE FROM product WHERE product_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $pid);
    $ret = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($ret) {
        echo "Product deleted successfully.";
        echo "<script>window.opener.location.reload(); window.close();</script>";
    } else {
        echo "Delete Error: " . mysqli_error($con);
    }
}

mysqli_close($con);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f8fa;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #555;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        input[type="file"] {
            margin-top: 5px;
        }

        img {
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .button-group {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }

        input[type="submit"] {
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[name="btnUpdate"] {
            background-color: #28a745;
            color: white;
        }

        input[name="btnUpdate"]:hover {
            background-color: #218838;
        }

        input[name="btnDelete"] {
            background-color: #dc3545;
            color: white;
        }

        input[name="btnDelete"]:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Update Product</h2>
    <form name="frmUpdate" method="post" action="" enctype="multipart/form-data">
        <label>Product ID:</label>
        <input type="text" name="txtProductId" value="<?php echo isset($row['product_id']) ? htmlspecialchars($row['product_id']) : ''; ?>" readonly>

        <label>Product Name:</label>
        <input type="text" name="txtName" size="40" value="<?php echo isset($row['name']) ? htmlspecialchars($row['name']) : ''; ?>" required>

        <label>Description:</label>
        <textarea name="txtDescription" cols="40" rows="4"><?php echo isset($row['description']) ? htmlspecialchars($row['description']) : ''; ?></textarea>

        <label>Quantity:</label>
        <input type="number" name="txtQuantity" value="<?php echo isset($row['quantity']) ? htmlspecialchars($row['quantity']) : ''; ?>" min="0" required>

        <label>Price (Rs.):</label>
        <input type="number" step="0.01" name="txtPrice" value="<?php echo isset($row['price']) ? htmlspecialchars($row['price']) : ''; ?>" min="0" required>

        <label>Image:</label>
        <input type="file" name="txtImage" accept="image/*">
        <br>
        <img src="<?php echo isset($row['image']) ? htmlspecialchars($row['image']) : ''; ?>" width="100" height="100">

        <label>Category:</label>
        <select name="cmbCategory" required>
            <option value="">-- Select Category --</option>
            <option value="1" <?php if(isset($row['category_id']) && $row['category_id'] == 1) echo "selected"; ?>>Vegetables</option>
            <option value="2" <?php if(isset($row['category_id']) && $row['category_id'] == 2) echo "selected"; ?>>Fruits</option>
            <option value="3" <?php if(isset($row['category_id']) && $row['category_id'] == 3) echo "selected"; ?>>Meat</option>
            <option value="4" <?php if(isset($row['category_id']) && $row['category_id'] == 4) echo "selected"; ?>>Milk</option>
            <option value="5" <?php if(isset($row['category_id']) && $row['category_id'] == 5) echo "selected"; ?>>Eggs</option>
        </select>

        <div class="button-group">
            <input type="submit" name="btnUpdate" value="Update Product">
            <input type="submit" name="btnDelete" value="Delete Product" onclick="return confirm('Are you sure you want to delete this product?')">
        </div>
    </form>
</div>
</body>
</html>