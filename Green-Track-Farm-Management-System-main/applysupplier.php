<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$name = $number = $product = $brand = $email = "";
$message = "";

if(isset($_POST["btnSave"])){
  $name = $_POST["txtsupplier_name"];
  $number = $_POST["txtphone_number"];
  $product = $_POST["txtproduct_supplied"];
  $brand = $_POST["txtbrand_details"];
  $email = $_POST["txtemail"];

  $uploadPath = "";

  if(isset($_FILES["txtcatalogue"]) && $_FILES["txtcatalogue"]["error"] === 0){
    $image = $_FILES["txtcatalogue"]["name"];
    $tmpImage = $_FILES["txtcatalogue"]["tmp_name"];
    $uploadPath = "Uploads/" . basename($image);

    if (!file_exists("Uploads")) {
        mkdir("Uploads", 0777, true);
    }

    move_uploaded_file($tmpImage, $uploadPath);
  }

  $con = mysqli_connect("localhost", "root", "");
  if (!$con) {
      die("Connection failed: " . mysqli_connect_error());
  }

  mysqli_select_db($con, "finalgreen");

  $name = mysqli_real_escape_string($con, $name);
  $number = mysqli_real_escape_string($con, $number);
  $product = mysqli_real_escape_string($con, $product);
  $brand = mysqli_real_escape_string($con, $brand);
  $email = mysqli_real_escape_string($con, $email);
  $uploadPath = mysqli_real_escape_string($con, $uploadPath);
  $submitted_at = date('Y-m-d H:i:s');

  $sql = "INSERT INTO supplier_applications 
  (supplier_name, phone_number, product_supplied, brand_details, email, catalogue_filename, submitted_at) 
  VALUES ('$name', '$number', '$product', '$brand', '$email', '$uploadPath', '$submitted_at')";

  $ret = mysqli_query($con, $sql);

  if($ret){
    // Send confirmation email
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'adgreentracking@gmail.com';
        $mail->Password = 'ddlrrzvjydwdixom';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->setFrom('adgreentracking@gmail.com', 'Green Track');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Supplier Application Received - Pending Agreement';

        $mail->Body = '<div style="width: 700px; background-color: #4CAF50; padding: 20px; text-align: center; color: white; font-family: Arial, sans-serif; font-size: 28px; font-weight: bold; border-radius: 10px;">
            Supplier Application Received
        </div>
        <div style="width: 700px; background-color: #ffffff; font-family: Arial, sans-serif; padding: 20px; border-radius: 10px;">
            <p style="font-size: 16px; color: #333;">
                Dear <b>' . htmlspecialchars($name) . '</b>,<br><br>
                Thank you for submitting your supplier application to <b>Green Track</b>! We have successfully received your application, and it is now pending review and agreement.
            </p>
            <div style="background-color: #f1f1f1; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <p style="font-size: 15px; color: #555;">
                    <strong>Application Details:</strong><br>
                    Supplier Name: ' . htmlspecialchars($name) . '<br>
                    Email: ' . htmlspecialchars($email) . '<br>
                    Phone Number: ' . htmlspecialchars($number) . '<br>
                    Product Supplied: ' . htmlspecialchars($product) . '<br>
                    Brand Details: ' . htmlspecialchars($brand) . '<br>
                    Submitted At: ' . htmlspecialchars($submitted_at) . '<br>
                    Catalogue: ' . ($uploadPath ? htmlspecialchars(basename($uploadPath)) : 'None') . '
                </p>
            </div>
            <p style="font-size: 16px; color: #333;">
                Our team will review your application within <b>3–5 working days</b>. Upon approval, we will send you a supplier agreement for your review and signature. If you have any questions in the meantime, please don’t hesitate to contact us.
            </p>
            <div style="text-align: center; margin-top: 20px;">
                <a href="mailto:greentrackgroup@gmail.com" style="background-color: #4CAF50; color: white; text-decoration: none; padding: 12px 25px; border-radius: 5px; font-size: 16px;">
                    Contact Us
                </a>
            </div>
            <p style="font-size: 14px; color: #666; margin-top: 20px;">
                We look forward to potentially partnering with you to deliver quality farm products to our community!
            </p>
            <p style="font-size: 16px; font-weight: bold; color: #333; margin-top: 30px;">
                Thank You!<br>
                <span style="color: #4CAF50;">The Green Track Team</span>
            </p>
        </div>';

        $mail->send();
        $message = "<div class='alert alert-success'>Application submitted successfully. A confirmation email has been sent to $email.</div>";
    } catch (Exception $e) {
        $message = "<div class='alert alert-warning'>Application submitted successfully, but the confirmation email could not be sent. Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    }

    $name = $number = $product = $brand = $email = "";
  } else {
    $message = "<div class='alert alert-danger'>Error: " . mysqli_error($con) . "</div>";
  }

  mysqli_close($con);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Application</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <style>
        body {
            padding: 20px;
            font-family: 'Montserrat', sans-serif;
            background-color: #e9f7ef;
        }
        .form-container {
            max-width: 700px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
            border-top: 5px solid #28a745;
        }
        .form-title {
            text-align: center;
            margin-bottom: 10px;
            color: #28a745;
            font-weight: bold;
            font-size: 2rem;
        }
        .form-subtitle {
            text-align: center;
            font-size: 16px;
            margin-bottom: 20px;
            color: #555;
        }
        .note-box {
            background-color: #d4edda;
            padding: 15px;
            border-left: 5px solid #28a745;
            margin-bottom: 20px;
            color: #155724;
        }
        .benefits-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 5px solid #17a2b8;
            margin-bottom: 20px;
            color: #0c5460;
        }
        .form-group label {
            font-weight: bold;
            color: #28a745;
        }
        .form-control, .form-control-file {
            border-radius: 5px;
            font-size: 1rem;
        }
        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.3);
        }
        .btn-custom {
            background-color: #28a745;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            padding: 12px;
        }
        .btn-custom:hover {
            background-color: #218838;
            color: white;
        }
        .btn-secondary {
            border-radius: 5px;
            padding: 12px;
        }
        .form-check-label a {
            color: #28a745;
            text-decoration: underline;
        }
        .form-check-label a:hover {
            color: #218838;
        }
        @media (max-width: 768px) {
            .form-container {
                max-width: 90%;
                padding: 20px;
            }
            .form-title {
                font-size: 1.8rem;
            }
            .form-subtitle {
                font-size: 14px;
            }
            .form-control, .form-control-file {
                font-size: 0.9rem;
            }
        }
        @media (max-width: 576px) {
            .form-container {
                max-width: 95%;
                padding: 15px;
            }
            .form-title {
                font-size: 1.5rem;
            }
            .form-subtitle {
                font-size: 13px;
            }
            .btn-custom, .btn-secondary {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="form-container">
    <h2 class="form-title">Supplier Application</h2>
    <p class="form-subtitle">Join us in delivering quality farm products to our community.</p>

    <?php echo $message; ?>

    <div class="note-box">
        Please complete the form below to submit your request. Our team will review your details and get in touch with you within 3–5 working days.
    </div>

    <div class="benefits-box">
        <h6><strong>Why become a GreenTracking supplier?</strong></h6>
        <ul>
            <li>Reach more customers in your region</li>
            <li>Fair and transparent collaboration</li>
            <li>Opportunity to grow with us</li>
        </ul>
    </div>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="supplierName">Supplier Name</label>
            <input type="text" class="form-control" id="supplierName" name="txtsupplier_name" value="<?php echo htmlspecialchars($name); ?>" required>
        </div>

        <div class="form-group">
            <label for="phoneNumber">Telephone Number</label>
            <input type="text" class="form-control" id="phoneNumber" name="txtphone_number" value="<?php echo htmlspecialchars($number); ?>" required>
        </div>

        <div class="form-group">
            <label for="productSupplied">Product Supplied</label>
            <input type="text" class="form-control" id="productSupplied" name="txtproduct_supplied" value="<?php echo htmlspecialchars($product); ?>" required>
        </div>

        <div class="form-group">
            <label for="brandDetails">Brand Details</label>
            <textarea class="form-control" id="brandDetails" name="txtbrand_details" rows="3" required><?php echo htmlspecialchars($brand); ?></textarea>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" class="form-control" id="email" name="txtemail" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>

        <div class="form-group">
            <label for="catalogue">Upload Product Catalogue (optional)</label>
            <input type="file" class="form-control-file" id="catalogue" name="txtcatalogue">
        </div>

        <div class="form-group form-check">
            <input type="checkbox" class="form-check-input" id="terms" required>
            <label class="form-check-label" for="terms">I agree to the <a href="supplierconditions.php">supplier terms and conditions</a></label>
        </div>

        <button type="submit" name="btnSave" class="btn btn-custom btn-block">Submit Application</button>
        <a href="index.php" class="btn btn-secondary btn-block">Back to Home</a>
    </form>
</div>

<?php include 'footer.php'; ?>
</body>
</html>