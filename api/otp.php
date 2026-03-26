<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';


$message = "";

if (isset($_POST['send'])) {

    $toEmail = $_POST['email'];

    // 🔥 GENERATE OTP
    $otp = rand(1000, 9999);

    $mail = new PHPMailer(true);

    try {
        // 🔥 SMTP CONFIG
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'creatorbalakumar@gmail.com';
        $mail->Password   = 'bgzyenwlewjmfsse';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // 🔥 EMAIL SETTINGS
        $mail->setFrom('creatorbalakumar@gmail.com', 'Wizinoa');
        $mail->addAddress($toEmail); // ✅ dynamic email

        // 🔥 EMAIL CONTENT
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code';

        $mail->Body = "
            <h2>Your OTP Code</h2>
            <h1 style='color:red;'>$otp</h1>
            <p>This OTP is valid for login.</p>
        ";

        $mail->send();

        $message = "✅ OTP sent to $toEmail (OTP: $otp)"; // show for testing

    } catch (Exception $e) {
        $message = "❌ Error: {$mail->ErrorInfo}";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send OTP</title>
</head>
<body style="font-family: Arial; text-align: center; margin-top: 100px;">

    <h2>Send OTP Email</h2>

    <form method="POST">
        <input 
            type="email" 
            name="email" 
            placeholder="Enter Email" 
            required
            style="padding:10px; width:250px;"
        >
        <br><br>

        <button 
            type="submit" 
            name="send"
            style="padding:10px 20px;"
        >
            Send OTP
        </button>
    </form>

    <p><?php echo $message; ?></p>

</body>
</html>