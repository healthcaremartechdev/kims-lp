<?php
session_start();
date_default_timezone_set('Asia/Kolkata');


require '../php-mailer/src/PHPMailer.php';
require '../php-mailer/src/SMTP.php';
require '../php-mailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sender Data
    $name = str_replace(array("\r","\n"),array(" "," "), strip_tags(trim($_POST["name"])));
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $country = trim($_POST["country"]);
    $speciality = trim($_POST["speciality"]);
    $message = trim($_POST["message"]);
    $subject = trim("KIMSHEALTH : International Patient Relations - " . $speciality);

    if (empty($name) || empty($phone)) {
        // Set a 400 (bad request) response code and exit.
        http_response_code(400);
        echo "Please complete the form and try again.";
        exit;
    }
	
    $_SESSION['phone'] = $phone; // Store the phone number in the session
	
	/*$recaptchaResponse = $_REQUEST[ 'g-recaptcha-response' ];

	$verifyUrl = "https://www.google.com/recaptcha/api/siteverify";
	$data = [
		'secret' => '6LfZd-gqAAAAAD9t_fHlQ60nwue56R1KxGd9xLD0',
		'response' => $recaptchaResponse,
	];

	$options = [
		'http' => [
			'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
			'method' => 'POST',
			'content' => http_build_query( $data ),
		],
	];

	$context = stream_context_create( $options );
	$response = file_get_contents( $verifyUrl, false, $context );
	$recaptchaResult = json_decode( $response, true );

	if(!$recaptchaResult[ 'success' ])
	{
		echo "Invalid Captcha";
		exit;
	}*/
	
	// $userAnswer = isset($_POST['captcha']) ? (int)$_POST['captcha'] : 0;
    // $correctAnswer = isset($_SESSION['captcha_answer']) ? (int)$_SESSION['captcha_answer'] : 0;

    // if ($userAnswer != $correctAnswer) {
    //     echo "❌ Wrong answer. Try again.";
    //     exit;
    // }
	
	// Create a new PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        // Enable verbose debug output
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;

        // Set the mailer to use SMTP
        $mail->isSMTP();

        // Specify the SMTP server credentials
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'design.web@kimsglobal.com'; // Your Gmail email address
        $mail->Password = 'nerturiteotrklgy'; // Your Gmail password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
		$mail->isHTML(true);


        // Set the email sender and recipients
        $mail->setFrom('design.web@kimsglobal.com', 'KIMSHEALTH');
    
		
		$recipients = [
			'digitaladvt@kimsglobal.com', 'appointments@kimsglobal.com'
        ]; 
		
        foreach ($recipients as $recipient) {
            $mail->addAddress($recipient);
        }

        // Add recipients to BCC
        $bccRecipients = [
            'mohit@healthcaremartech.com'
        ];
        foreach ($bccRecipients as $bccRecipient) {
            $mail->addBCC($bccRecipient);
        }

        // Set the email subject and body
        $mail->Subject = $subject;
        $mail->Body = "
                        <strong>Name:</strong> $name<br>
                        <strong>Email:</strong> $email<br>
                        <strong>Phone:</strong> $phone<br>
                        <strong>Country:</strong> $country<br>
                        <strong>Speciality:</strong> $speciality<br>
                        <strong>Message:</strong> $message
                    ";

        // Send the email
        $mail->send();
        //echo 'Email sent successfully!';
        //header("location: thank-you.php"); // Redirect to thank-you.php page
		
		echo '<script>
				  window.location.href = "thank-you.php";
				</script>';
        exit;
    } catch (Exception $e) {
        echo "Email could not be sent. Error: {$mail->ErrorInfo}";
    }
}
?>
