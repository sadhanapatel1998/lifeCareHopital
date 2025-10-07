<?php
ob_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$nameErr = $emailErr = $phoneErr = $subjectErr = '';
$name = $email = $phone = $subject = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $hasError = false;

    if (!$name) {
        $nameErr = "Name is required";
        $hasError = true;
    } elseif (strlen($name) > 30) {
        $nameErr = "Name must not exceed 30 characters";
        $hasError = true;
    } elseif (!preg_match("/^[a-zA-Z\s.,!?'-]*$/", $name)) {
        $nameErr = "Name can only contain alphabets and spaces";
        $hasError = true;
    }

    if (!$email) {
        $emailErr = "Email is required";
        $hasError = true;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
        $hasError = true;
    }

    if (!$phone) {
        $phoneErr = "Phone number is required";
        $hasError = true;
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $phoneErr = "Phone number must be 10 digits";
        $hasError = true;
    }

    if ($subject) {
        if (strlen($subject) > 50) {
            $subjectErr = "Subject must not exceed 50 characters";
            $hasError = true;
        } elseif (!preg_match("/^[a-zA-Z\s.,!?'-]*$/", $subject)) {
            $subjectErr = "Subject can only contain alphabets and spaces";
            $hasError = true;
        }
    }

    if (!$hasError) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'shivampal.hovermedia@gmail.com'; 
            $mail->Password   = 'fhltoiupggjbnzeg';               
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true,
                ],
            ];

            $mail->setFrom('yourgmail@gmail.com', 'Appointment');
            $mail->addAddress('patelsadhana98@gmail.com', 'Sadhana');

            $mail->isHTML(true);
            $mail->Subject = "New Appointment" . ($subject ? ": $subject" : '');
            $mail->Body = "
                <h3>New Appointment Submission</h3>
                <p><b>Name:</b> $name</p>
                <p><b>Email:</b> $email</p>
                <p><b>Phone:</b> $phone</p>
                <p><b>Subject:</b> $subject</p>
            ";

            if ($mail->send()) {
                header("Location: thankyou.php");
                exit();
            } else {
                echo "Mail could not be sent. Error: " . $mail->ErrorInfo;
                exit();
            }

        } catch (Exception $e) {
            header("Location: error-404.php");
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            exit();
        }
    }
}

ob_end_flush();
?>
