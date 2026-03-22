<?php
// Connect to the database
$con = mysqli_connect("localhost", "root", "");

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Access the database
mysqli_select_db($con, "finalgreen");

?>
