<?php
$con = mysqli_connect("localhost", "root", "");
mysqli_select_db($con, "finalgreen");

// Handle viewing PDF when ID is provided
if (isset($_GET['view'])) {
    $report_id = $_GET['view'];

    $sql = "SELECT report_name, report_data FROM pdf_reports WHERE report_id = $report_id";
    $result = mysqli_query($con, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $row['report_name'] . '"');
        echo $row['report_data'];
        exit(); // Stop further page rendering
    } else {
        echo "PDF not found.";
        exit();
    }
}

// Normal page to list PDFs
$sql = "SELECT report_id, report_date, report_name FROM pdf_reports ORDER BY report_date DESC";
$result = mysqli_query($con, $sql);

mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View PDF Reports</title>
</head>
<body>
    <h1>Uploaded PDF Reports</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Report ID</th>
                <th>Report Date</th>
                <th>Report Name</th>
                <th>View PDF</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($result) && mysqli_num_rows($result) > 0) : ?>
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?php echo $row['report_id']; ?></td>
                        <td><?php echo $row['report_date']; ?></td>
                        <td><?php echo $row['report_name']; ?></td>
                        <td><a href="?view=<?php echo $row['report_id']; ?>" target="_blank">View</a></td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr>
                    <td colspan="4">No reports found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
