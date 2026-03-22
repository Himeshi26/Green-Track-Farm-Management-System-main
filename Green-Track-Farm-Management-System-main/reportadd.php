<?php
if (isset($_POST['submit'])) {
    // File Upload Handling
    $file = $_FILES['pdf_file'];

    // Get file details
    $file_name = $_FILES['pdf_file']['name'];
    $file_tmp_name = $_FILES['pdf_file']['tmp_name'];
    $file_size = $_FILES['pdf_file']['size'];
    $file_error = $_FILES['pdf_file']['error'];

    // Check if the file was uploaded successfully
    if ($file_error === 0) {
        $file_data = file_get_contents($file_tmp_name);  

        $con = mysqli_connect("localhost", "root", "");
        mysqli_select_db($con, "finalgreen");

        
        $sql = "INSERT INTO pdf_reports (report_date, report_name, report_data)
                VALUES (CURDATE(), '$file_name', ?)";
        
        $result = mysqli_query($con, $sql);

        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, 's', $file_data);  

        if (mysqli_stmt_execute($stmt)) {
            
        } else {
            echo "Error: " . mysqli_error($con);
        }
        mysqli_stmt_close($stmt);
        mysqli_close($con);

        } else {
            echo "Error uploading the file.";
        }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload PDF Report</title>
</head>
<body>
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="pdf_file">Upload PDF Report:</label>
        <input type="file" name="pdf_file" id="pdf_file" accept=".pdf" required>
        <button type="submit" name="submit">Upload</button>
    </form>
</body>
</html>
