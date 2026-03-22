<?php 
if (isset($_POST['submit'])) {
    $cat = $_POST['category'];
    $name = trim($_POST['firstName']); 
    $phone = trim($_POST['contactNumber']); 
    $email = trim($_POST['email']);
    $msg = trim($_POST['message']);

    // Server-side validation
    $errors = [];
    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (empty($msg)) {
        $errors[] = "Message is required.";
    }
    if (!in_array($cat, ['Product', 'General', 'Service'])) {
        $errors[] = "Invalid category selected.";
    }

    if (empty($errors)) {
        $con = mysqli_connect("localhost", "root", "", "finalgreen");
        if (!$con) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Use prepared statement to insert data
        $stmt = $con->prepare("INSERT INTO comments (category, name, contact_number, email, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $cat, $name, $phone, $email, $msg);

        if ($stmt->execute()) {
            echo "<script>alert(' Comment submitted successfully!'); document.querySelector('form').reset();</script>";
        } else {
            echo "<script>alert(' Error submitting comment: " . addslashes($stmt->error) . "');</script>";
        }

        $stmt->close();
        mysqli_close($con);
    } else {
        $error_msg = implode("\\n", array_map('addslashes', $errors));
        echo "<script>alert(' Errors:\\n" . $error_msg . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Labuduwa Farm - Contact Us</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto|Open+Sans|Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <style>
        body {
            background: #e2eaef;
            font-family: "Montserrat", sans-serif;
        }
        .container {
            backdrop-filter: blur(16px) saturate(180%);
            background-color: rgba(105, 205, 175, 0.25);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.125);
            padding: 2rem;
            box-shadow: 0 30px 10px rgba(0, 0, 0, 0.125);
            margin: 20px auto;
            max-width: 1200px;
            text-align: center;
        }
        .banner-image {
            background-image: url("Images/slide33.jpg");
            background-position: center;
            background-size: cover;
            height: 500px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.255);
        }
        .h11 {
            font-size: 2.5rem;
            font-weight: bold;
            color: #006400;
            margin-bottom: 20px;
        }
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.08);
            max-width: 600px;
            margin: 20px auto;
            padding: 30px;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            font-weight: bold;
            color: #2c3e50;
            display: block;
            margin-bottom: 0.5rem;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            font-family: "Montserrat", sans-serif;
            transition: border-color 0.3s ease;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #7ac400;
            outline: none;
            box-shadow: 0 0 5px rgba(122, 196, 0, 0.3);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        .tab-buttons {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        .tab-buttons button {
            background: #f1f1f1;
            border: none;
            padding: 10px 20px;
            margin: 0 5px;
            border-radius: 20px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .tab-buttons button.active,
        .tab-buttons button:hover {
            background: #7ac400;
            color: white;
        }
        .submit-btn {
            background: #7ac400;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s ease;
        }
        .submit-btn:hover {
            background: #68a300;
        }
        .contact-info p {
            font-size: 1rem;
            color: #666;
            margin: 10px 0;
        }
        .contact-info a {
            color: #7ac400;
            text-decoration: none;
        }
        .contact-info a:hover {
            text-decoration: underline;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            .banner-image {
                height: 300px;
            }
            .h11 {
                font-size: 2rem;
            }
            .form-card {
                padding: 20px;
                max-width: 90%;
            }
            .form-group input,
            .form-group select,
            .form-group textarea {
                font-size: 0.9rem;
            }
        }
        @media (max-width: 576px) {
            .container {
                margin: 10px;
            }
            .banner-image {
                height: 200px;
            }
            .h11 {
                font-size: 1.5rem;
            }
            .form-card {
                padding: 15px;
            }
            .submit-btn {
                padding: 10px;
            }
        }
    </style>
    <script>
        $(document).ready(function(){
            const shopHours = [
                { day: "Monday", hours: "8:00 AM - 4:00 PM" },
                { day: "Tuesday", hours: "8:00 AM - 4:00 PM" },
                { day: "Wednesday", hours: "8:00 AM - 4:00 PM" },
                { day: "Thursday", hours: "8:00 AM - 4:00 PM" },
                { day: "Friday", hours: "8:00 AM - 4:00 PM" },
                { day: "Saturday", hours: "8:00 AM - 4:00 PM" },
                { day: "Sunday", hours: "8:00 AM - 4:00 PM" }
            ];
            const hoursList = document.getElementById('hours-list');
            shopHours.forEach(entry => {
                const li = document.createElement('li');
                li.innerHTML = <strong>${entry.day}</strong> <span>${entry.hours}</span>;
                hoursList.appendChild(li);
            });
        });

        function showTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            document.querySelectorAll('.tab-buttons button').forEach(button => button.classList.remove('active'));
            document.querySelector(button[onclick="showTab('${tabId}')"]).classList.add('active');
        }
    </script>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <section class="long-section">
        <h2 class="h11">Here to Help!</h2>
        <p>We value your feedback! At Green Track, we are committed to providing the best farm products and services. If you have any suggestions, comments, or complaints, please let us know. Your insights help us improve and serve you better. Whether it’s about product quality, customer service, or your overall experience, we’re here to listen. Feel free to share your thoughts below!</p>
    </section>

    <section class="contact-info">
        <h2>Contact Us</h2>
        <p>📍 Sri Lanka School of Agriculture - Labuduwa | 42/A/1 Morris Rd, Galle, Sri Lanka</p>
        <p>📞 <a href="tel:+940714441555">+94 071 444 1555</a></p>
        <p>📧 <a href="mailto:customercare@greentrack.com">customercare@greentrack.com</a></p>
    </section>

    <section>
        <div class="form-card">
            <div class="tab-buttons">
                <button class="active" onclick="showTab('comments')">Add Your Comment</button>
            </div>

            <form action="" method="post">
                <div id="comments" class="tab-content active">
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" required>
                            <option value="General">General</option>
                            <option value="Product">Product</option>
                            <option value="Service">Service</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="firstName">Name</label>
                        <input type="text" id="firstName" name="firstName" required>
                    </div>
                    <div class="form-group">
                        <label for="contactNumber">Contact Number</label>
                        <input type="tel" id="contactNumber" name="contactNumber">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" name="submit" class="submit-btn">Submit</button>
                </div>
                <div id="complaints" class="tab-content">
                    <p>Complaint form fields will go here.</p>
                </div>
            </form>
        </div>
    </section>
</div>

<?php include 'footer.php'; ?>
</body>
</html>