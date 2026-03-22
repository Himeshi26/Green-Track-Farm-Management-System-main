
<?php

include 'header.php';
// Include database connection
include 'db_config.php';

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
//require 'vendor/autoload.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btnregistration'])) {
    $User_name = htmlspecialchars($_POST['txtname']);
    $phone = htmlspecialchars($_POST['txtnum']);
    $email = filter_var($_POST['txtemail'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['txtpassword'];
    $role_id = $_POST["role_id"];

    // Check if email already exists
    $checkQuery = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($con, $checkQuery);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='alert alert-danger'>Invalid email format</div>";
    } else if (mysqli_num_rows($result) > 0) {
        echo "<div class='alert alert-danger'>Email already exists</div>";
    } else {
        $sql = "INSERT INTO users (user_name, password, email, phone, role_id) VALUES ('$User_name', '$password', '$email', '$phone', '$role_id')";

        if (mysqli_query($con, $sql)) {
            echo "<div class='alert alert-success'>Registration successful!</div>";
            if ($role_id == 1) {
                try {
                    //Create a new PHPMailer instance
                    $mail = new PHPMailer(true);
                    //Server settings
                    //$mail->SMTPDebug = 1;                //Enable verbose debug output
                    $mail->isSMTP();                       //Send using SMTP
                    $mail->Host       = 'smtp.gmail.com';  //Set the SMTP server to send through
                    $mail->SMTPAuth   = true;              //Enable SMTP authentication
                    $mail->Username   = 'adgreentracking@gmail.com';  //SMTP username
                    $mail->Password   = 'ddlrrzvjydwdixom';       //SMTP password
                    $mail->SMTPSecure = 'tls';            //Enable implicit TLS encryption
                    $mail->Port       = 587;              //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
                    //Recipients
                    $mail->setFrom('adgreentracking@gmail.com', 'Green Track');
                    //Add a recipient
                    $mail->addAddress($email);
                    //$mail->addAddress('ellen@example.com');               //Name is optional
                        //$mail->addReplyTo('info@example.com', 'Information');
                      // $mail->addCC('cc@example.com');
                      // $mail->addBCC('bcc@example.com');
                        //Attachments
                        //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
                      // $mail->addAttachment('/tmp/image.jpg', 'new.jpg'); 
                          //Optional name
                    $mail->isHTML(true);

                    //$verification_code=substr(number_format(time()*rand(),0,'',''), 0,6);                          
                    //Set email format to HTML
                    $mail->Subject = 'Account Registration';
                    $mail->Body = '<div style="width: 700px; background-color: #4CAF50; padding: 20px; text-align: center; color: white; font-family: Arial, sans-serif; font-size: 28px; font-weight: bold; border-radius: 10px;">
                  Welcome ' . $User_name . ' to Green Track Family!
               </div>
               <div style="width: 700px; background-color: #ffffff; font-family: Arial, sans-serif; padding: 20px; border-radius: 10px;">
                  <p style="font-size: 16px; color: #333;">
                     Hi <b>' . $User_name . '</b>,<br><br>
                     Congratulations! Your <b>Green Track</b> Customer account has been successfully registered with the email: <b>' . $email . '</b>.
                  </p>

                  <div style="background-color: #f1f1f1; padding: 15px; border-radius: 8px; margin: 20px 0;">
                     <p style="font-size: 15px; color: #555;">
                        You can use this email to log in to the <b>Green Track website</b> and start managing our services efficiently.
                     </p>
                  </div>

                  <p style="font-size: 16px; color: #333;">
                     At Green Track, we are dedicated to sustainable farming and innovation, and we appreciate your efforts in contributing to our mission.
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

                    //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

                    $mail->send();
                    //echo 'Message has been sent';

                } catch (Exception $e) {
                    //echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                    echo '<script>alert("Email is not send...")</script>';
                }
            } else if ($role_id == 2) {
                try {
                    //Create a new PHPMailer instance
                    $mail = new PHPMailer(true);
                    //Server settings
                    //$mail->SMTPDebug = 1;                //Enable verbose debug output
                    $mail->isSMTP();                       //Send using SMTP
                    $mail->Host       = 'smtp.gmail.com';  //Set the SMTP server to send through
                    $mail->SMTPAuth   = true;              //Enable SMTP authentication
                    $mail->Username   = 'adgreentracking@gmail.com';  //SMTP username
                    $mail->Password   = 'ddlrrzvjydwdixom';       //SMTP password
                    $mail->SMTPSecure = 'tls';            //Enable implicit TLS encryption
                    $mail->Port       = 587;              //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
                    //Recipients
                    $mail->setFrom('adgreentracking@gmail.com', 'Green Track');
                    //Add a recipient
                    $mail->addAddress($email);
           
                    $mail->isHTML(true);

                    //$verification_code=substr(number_format(time()*rand(),0,'',''), 0,6);                          
                    //Set email format to HTML
                    $mail->Subject = 'Account Registration';
                    $mail->Body = '<div style="width: 700px; background-color: #4CAF50; padding: 20px; text-align: center; color: white; font-family: Arial, sans-serif; font-size: 28px; font-weight: bold; border-radius: 10px;">
                  Welcome ' . $User_name . ' to Green Track Family!
               </div>
               <div style="width: 700px; background-color: #ffffff; font-family: Arial, sans-serif; padding: 20px; border-radius: 10px;">
                  <p style="font-size: 16px; color: #333;">
                     Hi <b>Admin</b>,<br><br>
                     Congratulations! Your <b>Green Track</b> Supplier account has been successfully registered with the email: <b>' . $email . '</b>.
                  </p>

                  <div style="background-color: #f1f1f1; padding: 15px; border-radius: 8px; margin: 20px 0;">
                     <p style="font-size: 15px; color: #555;">
                        You can use this email to log in to the <b>Green Track Supplier Panel</b> and start managing our services efficiently.
                     </p>
                  </div>

                  <p style="font-size: 16px; color: #333;">
                     At Green Track, we are dedicated to sustainable farming and innovation, and we appreciate your efforts in contributing to our mission.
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

                    //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

                    $mail->send();
                    //echo 'Message has been sent';

                } catch (Exception $e) {
                    //echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                    echo '<script>alert("Email is not send...")</script>';
                }
                
            } else if ($role_id == 3) {
                $role = "Manager";
                try {
                    //Create a new PHPMailer instance
                    $mail = new PHPMailer(true);
                    //Server settings
                    //$mail->SMTPDebug = 1;                //Enable verbose debug output
                    $mail->isSMTP();                       //Send using SMTP
                    $mail->Host       = 'smtp.gmail.com';  //Set the SMTP server to send through
                    $mail->SMTPAuth   = true;              //Enable SMTP authentication
                    $mail->Username   = 'adgreentracking@gmail.com';  //SMTP username
                    $mail->Password   = 'ddlrrzvjydwdixom';       //SMTP password
                    $mail->SMTPSecure = 'tls';            //Enable implicit TLS encryption
                    $mail->Port       = 587;              //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
                    //Recipients
                    $mail->setFrom('adgreentracking@gmail.com', 'Green Track');
                    //Add a recipient
                    $mail->addAddress($email);
                    //$mail->addAddress('ellen@example.com');               //Name is optional
                        //$mail->addReplyTo('info@example.com', 'Information');
                      // $mail->addCC('cc@example.com');
                      // $mail->addBCC('bcc@example.com');
                        //Attachments
                        //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
                      // $mail->addAttachment('/tmp/image.jpg', 'new.jpg'); 
                          //Optional name
                    $mail->isHTML(true);

                    //$verification_code=substr(number_format(time()*rand(),0,'',''), 0,6);                          
                    //Set email format to HTML
                    $mail->Subject = 'Account Registration';
                    $mail->Body = '<div style="width: 700px; background-color: #4CAF50; padding: 20px; text-align: center; color: white; font-family: Arial, sans-serif; font-size: 28px; font-weight: bold; border-radius: 10px;">
                  Welcome ' . $User_name . ' to Green Track Family!
               </div>
               <div style="width: 700px; background-color: #ffffff; font-family: Arial, sans-serif; padding: 20px; border-radius: 10px;">
                  <p style="font-size: 16px; color: #333;">
                     Hi <b>' . $User_name . '</b>,<br><br>
                     Congratulations! Your <b>Green Track</b> Manager account has been successfully registered with the email: <b>' . $email . '</b>.
                  </p>

                  <div style="background-color: #f1f1f1; padding: 15px; border-radius: 8px; margin: 20px 0;">
                     <p style="font-size: 15px; color: #555;">
                        You can use this email to log in to the <b>Green Track Manager Panel</b> and start managing our services efficiently.
                     </p>
                  </div>

                  <p style="font-size: 16px; color: #333;">
                     At Green Track, we are dedicated to sustainable farming and innovation, and we appreciate your efforts in contributing to our mission.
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

                    //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

                    $mail->send();
                    //echo 'Message has been sent';

                } catch (Exception $e) {
                    //echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                    echo '<script>alert("Email is not send...")</script>';
                }
            } else if ($role_id == 4) {
                $role = "Admin";
                try {
                    //Create a new PHPMailer instance
                    $mail = new PHPMailer(true);
                    //Server settings
                    //$mail->SMTPDebug = 1;                //Enable verbose debug output
                    $mail->isSMTP();                       //Send using SMTP
                    $mail->Host       = 'smtp.gmail.com';  //Set the SMTP server to send through
                    $mail->SMTPAuth   = true;              //Enable SMTP authentication
                    $mail->Username   = 'adgreentracking@gmail.com';  //SMTP username
                    $mail->Password   = 'ddlrrzvjydwdixom';       //SMTP password
                    $mail->SMTPSecure = 'tls';            //Enable implicit TLS encryption
                    $mail->Port       = 587;              //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
                    //Recipients
                    $mail->setFrom('adgreentracking@gmail.com', 'Green Track');
                    //Add a recipient
                    $mail->addAddress($email);
                    //$mail->addAddress('ellen@example.com');               //Name is optional
                        //$mail->addReplyTo('info@example.com', 'Information');
                      // $mail->addCC('cc@example.com');
                      // $mail->addBCC('bcc@example.com');
                        //Attachments
                        //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
                      // $mail->addAttachment('/tmp/image.jpg', 'new.jpg'); 
                          //Optional name
                    $mail->isHTML(true);

                    //$verification_code=substr(number_format(time()*rand(),0,'',''), 0,6);                          
                    //Set email format to HTML
                    $mail->Subject = 'Account Registration';
                    $mail->Body = '<div style="width: 700px; background-color: #4CAF50; padding: 20px; text-align: center; color: white; font-family: Arial, sans-serif; font-size: 28px; font-weight: bold; border-radius: 10px;">
                  Welcome ' . $User_name . ' to Green Track Family!
               </div>
               <div style="width: 700px; background-color: #ffffff; font-family: Arial, sans-serif; padding: 20px; border-radius: 10px;">
                  <p style="font-size: 16px; color: #333;">
                     Hi <b>' . $User_name . '</b>,<br><br>
                     Congratulations! Your <b>Green Track</b> Admin account has been successfully registered with the email: <b>' . $email . '</b>.
                  </p>

                  <div style="background-color: #f1f1f1; padding: 15px; border-radius: 8px; margin: 20px 0;">
                     <p style="font-size: 15px; color: #555;">
                        You can use this email to log in to the <b>Green Track Admin Panel</b> and start managing our services efficiently.
                     </p>
                  </div>

                  <p style="font-size: 16px; color: #333;">
                     At Green Track, we are dedicated to sustainable farming and innovation, and we appreciate your efforts in contributing to our mission.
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

                    //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

                    $mail->send();
                    //echo 'Message has been sent';

                } catch (Exception $e) {
                    //echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                    echo '<script>alert("Email is not send...")</script>';
                }
            }

            header("Location: login.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($con) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white text-center">
                        <h2>Register Here</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" autocomplete="off">
                            <div class="mb-3">
                                <label class="form-label">User Name</label>
                                <input type="text" name="txtname" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="txtnum" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="txtemail" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="txtpassword" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select name="role_id" class="form-select" required>
                                    <option value="1">Customer</option>
                                    <option value="2">Supplier</option>
                                    <option value="3">Manager</option>
                                    <option value="4">Admin</option>
                                </select>
                            </div>
                            <button type="submit" name="btnregistration" class="btn btn-success w-100">Register</button>
                        </form>
                        <p class="mt-3 text-center">Already have an Account? <a href="login.php" class="text-success">Sign In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>


<?php include 'footer.php'; ?>