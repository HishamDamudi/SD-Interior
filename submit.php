<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sd_interiors";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $area = $_POST['area'];
    $property_type = $_POST['property-type'];
    $design_areas = isset($_POST['design-areas']) ? implode(", ", $_POST['design-areas']) : "";
    $notes = $_POST['notes'];

    // DB Insert
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $stmt = $conn->prepare("INSERT INTO service_requests (name, address, phone, area, property_type, design_areas, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $address, $phone, $area, $property_type, $design_areas, $notes);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    // Call Python Script
    $command = escapeshellcmd('python C:\xampp\htdocs\webpages\send_sms.py"');
    $output = shell_exec($command);

    // Show Thank You alert and prevent page redirection
    echo "<script type='text/javascript'>
            alert('Thank you for contacting us!');
            window.history.pushState({}, '', window.location.href); // Keeps the user on the same page
          </script>";
}
?>
