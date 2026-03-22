<?php
session_start();

// Include PHPMailer classes
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// DB connection
$conn = new mysqli("localhost", "root", "", "finalgreen");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the total from session
$payment_amount = isset($_SESSION['total_payment']) ? $_SESSION['total_payment'] : 0;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first-name'];
    $last_name = $_POST['last-name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $payment_amount = $_POST['amount'];
    $name_on_card = $_POST['name'];
    $card_number = $_POST['card-number'];
    $expiry_date = $_POST['expiry'];

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO payment 
        (first_name, last_name, email, phone, payment_amount, name_on_card, card_number, expiry_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssdsss", 
        $first_name, $last_name, $email, $phone, $payment_amount, $name_on_card, $card_number, $expiry_date);

    if ($stmt->execute()) {
        // Send confirmation email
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
            $mail->Subject = 'Payment Confirmation - Green Track';

            // Build cart details table if cart exists
            $cart_details = '';
            $total = 0;
            if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                $cart_details .= '<table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
                    <tr style="background-color: #f1f1f1;">
                        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Product</th>
                        <th style="padding: 10px; text-align: center; border: 1px solid #ddd;">Quantity</th>
                        <th style="padding: 10px; text-align: right; border: 1px solid #ddd;">Price</th>
                        <th style="padding: 10px; text-align: right; border: 1px solid #ddd;">Subtotal</th>
                    </tr>';
                foreach ($_SESSION['cart'] as $item) {
                    $subtotal = $item['quantity'] * $item['price'];
                    $total += $subtotal;
                    $cart_details .= '<tr>
                        <td style="padding: 10px; border: 1px solid #ddd;">' . htmlspecialchars($item['name']) . '</td>
                        <td style="padding: 10px; text-align: center; border: 1px solid #ddd;">' . htmlspecialchars($item['quantity']) . '</td>
                        <td style="padding: 10px; text-align: right; border: 1px solid #ddd;">Rs. ' . number_format($item['price'], 2) . '</td>
                        <td style="padding: 10px; text-align: right; border: 1px solid #ddd;">Rs. ' . number_format($subtotal, 2) . '</td>
                    </tr>';
                }
                $cart_details .= '<tr>
                    <td colspan="3" style="padding: 10px; text-align: right; font-weight: bold; border: 1px solid #ddd;">Total:</td>
                    <td style="padding: 10px; text-align: right; font-weight: bold; border: 1px solid #ddd;">Rs. ' . number_format($total, 2) . '</td>
                </tr></table>';
            } else {
                $cart_details = '<p style="font-size: 15px; color: #555;">Total Payment: Rs. ' . number_format($payment_amount, 2) . '</p>';
            }

            $mail->Body = '<div style="width: 700px; background-color: #4CAF50; padding: 20px; text-align: center; color: white; font-family: Arial, sans-serif; font-size: 28px; font-weight: bold; border-radius: 10px;">
                Payment Confirmation
            </div>
            <div style="width: 700px; background-color: #ffffff; font-family: Arial, sans-serif; padding: 20px; border-radius: 10px;">
                <p style="font-size: 16px; color: #333;">
                    Hi <b>' . htmlspecialchars($first_name) . ' ' . htmlspecialchars($last_name) . '</b>,<br><br>
                    Thank you for your purchase at <b>Green Track</b>! Your payment has been successfully processed.
                </p>
                <div style="background-color: #f1f1f1; padding: 15px; border-radius: 8px; margin: 20px 0;">
                    <p style="font-size: 15px; color: #555;">
                        <strong>Payment Details:</strong><br>
                        Name: ' . htmlspecialchars($first_name) . ' ' . htmlspecialchars($last_name) . '<br>
                        Email: ' . htmlspecialchars($email) . '<br>
                        Phone: ' . htmlspecialchars($phone) . '<br>
                        Payment Amount: Rs. ' . number_format($payment_amount, 2) . '<br>
                        Payment Date: ' . date('Y-m-d H:i:s') . '
                    </p>
                </div>
                <div style="margin: 20px 0;">
                    <strong>Order Summary:</strong><br>
                    ' . $cart_details . '
                </div>
                <p style="font-size: 16px; color: #333;">
                    We appreciate your support for sustainable farming and look forward to serving you again!
                </p>
                <div style="text-align: center; margin-top: 20px;">
                    <a href="mailto:greentrackgroup@gmail.com" style="background-color: #4CAF50; color: white; text-decoration: none; padding: 12px 25px; border-radius: 5px; font-size: 16px;">
                        Contact Us
                    </a>
                </div>
                <p style="font-size: 14px; color: #666; margin-top: 20px;">
                    If you have any questions, feel free to reach out. We are happy to assist you!
                </p>
                <p style="font-size: 16px; font-weight: bold; color: #333; margin-top: 30px;">
                    Thank You!<br>
                    <span style="color: #4CAF50;">The Green Track Team</span>
                </p>
            </div>';

            $mail->send();

            // Clear session data
            unset($_SESSION['total_payment']);
            unset($_SESSION['cart']);

            // Redirect to products page
            echo "<script>alert('✅ Payment Successful! A confirmation email has been sent.');</script>";
            echo "<script>window.location.href='product.php';</script>";
        } catch (Exception $e) {
            echo "<script>alert('❌ Payment Successful, but email could not be sent. Error: " . addslashes($e->getMessage()) . "');</script>";
            echo "<script>window.location.href='product.php';</script>";
        }
    } else {
        echo "<script>alert('❌ Error: " . addslashes($stmt->error) . "');</script>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Page</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; padding: 20px; }
        .form-container {
            max-width: 500px;
            background: white;
            padding: 30px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #28a745;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #28a745;
            color: white;
            font-size: 16px;
            padding: 12px;
            border: none;
            border-radius: 5px;
            width: 100%;
            margin-top: 20px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Complete Your Payment</h2>
    <form method="POST" action="">
        <label for="first-name">First Name</label>
        <input type="text" name="first-name" id="first-name" required>

        <label for="last-name">Last Name</label>
        <input type="text" name="last-name" id="last-name" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>

        <label for="phone">Phone</label>
        <input type="tel" name="phone" id="phone">

        <label for="amount">Payment Amount</label>
        <input type="text" name="amount" id="amount" value="<?php echo htmlspecialchars($payment_amount); ?>" readonly>

        <label for="name">Name on Card</label>
        <input type="text" name="name" id="name" required>

        <label for="card-number">Card Number</label>
        <input type="text" name="card-number" id="card-number" required>

        <label for="expiry">Expiry Date (MM/YY)</label>
        <input type="text" name="expiry" id="expiry" required>

        <button type="submit">Submit Payment</button>
        <button type="button" onclick="window.location.href='product.php'">Go Back</button>
    </form>
</div>

</body>
</html>