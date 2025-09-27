<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

// DB Connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "sd_interiors";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

// Insert into database
$sql = "INSERT INTO contact (name, email, message) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {
    // Set up PHPMailer
    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'dam.sam789456@gmail.com';
        $mail->Password = 'dakkbslbddsumsnf'; // Use App Password (not your Gmail login)
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Email settings
        $mail->setFrom('your_email@gmail.com', 'SD Interiors');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Thank you for contacting SD Interiors!';
        $mail->Body    = "
            <h3>Hi $name,</h3>
            <p>Thank you for reaching out. We've received your message:</p>
            <blockquote>$message</blockquote>
            <p>We'll get back to you as soon as possible.</p>
            <br>
            <p>— SD Interiors Team</p>
        ";

        $mail->send();

        // ✅ Show alert and redirect
        echo "<script>
            alert('Message sent successfully!');
            window.location.href = 'index.php'; // or 'thankyou.php'
        </script>";

    } catch (Exception $e) {
        echo "<script>
            alert('Message stored, but email could not be sent. Error: {$mail->ErrorInfo}');
            window.history.back();
        </script>";
    }
} else {
    echo "<script>
        alert('Error storing message. Please try again.');
        window.history.back();
    </script>";
}

$stmt->close();
$conn->close();
?>
