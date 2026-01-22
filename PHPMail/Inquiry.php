<?php
require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $first_name = $_POST["first_name"] ?? '';
    $last_name  = $_POST["last_name"] ?? '';
    $email      = $_POST["email"] ?? '';
    $phone      = $_POST["phone"] ?? '';
    $messageTxt = $_POST["message"] ?? '';
    $budget     = $_POST["budget"] ?? '';

    // إعداد عنوان الرسالة
    $subject = "نموذج تواصل جديد من الموقع";

    // إعداد محتوى الرسالة (HTML)
    $message = "
        <h2>📩 تفاصيل التواصل</h2>
        <p><strong>الاسم:</strong> {$first_name} {$last_name}</p>
        <p><strong>البريد الإلكتروني:</strong> {$email}</p>
        <p><strong>رقم الهاتف:</strong> {$phone}</p>
        <p><strong>ميزانية المشروع:</strong> {$budget}</p>
        <hr>
        <h3>وصف المشروع:</h3>
        <p>{$messageTxt}</p>
    ";


    $receiver = 'cs@webkoit.com';

    // بيانات SMTP
    $sender = 'sender@webkoit.com';
    $passwd = 'Sender@2025';

    $mail = new PHPMailer(true);
    $response = [];

    try {
        $mail->CharSet = 'UTF-8';
        $mail->isHTML(true);
        $mail->isSMTP();
        $mail->ContentType = 'text/html; charset=utf-8';

        $mail->Host = 'smtp.hostinger.com';
        $mail->Port = 587;
        $mail->SMTPDebug = 0;
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = 'tls';
        $mail->Username = $sender;
        $mail->Password = $passwd;

        $mail->setFrom('sender@webkoit.com', 'Website Form');
        $mail->Subject = $subject;
        $mail->Body = $message;

        $mail->addAddress($receiver);

        // إرفاق الملف إذا تم رفعه
        if (isset($_FILES['userfile']) && $_FILES['userfile']['error'] == UPLOAD_ERR_OK) {
            $mail->addAttachment($_FILES['userfile']['tmp_name'], $_FILES['userfile']['name']);
        }

        if ($mail->send()) {
            $response['success'] = true;
            $response['message'] = ' تم إرسال الرسالة بنجاح';


            // حفظ نسخة في الـ Sent
            save_mail($mail, $sender, $passwd);

        } else {
            $response['success'] = false;
            $response['message'] = ' تعذر إرسال الرسالة.';
        }
    } catch (Exception $e) {
        $response['success'] = false;
        $response['message'] = 'خطأ في الإرسال: ' . $mail->ErrorInfo;
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

function save_mail($mail, $sender, $passwd)
{
    $path = '{imap.hostinger.com:993/imap/ssl/novalidate-cert}INBOX.Sent';
    $mail_string = $mail->getSentMIMEMessage();
    $imapStream = imap_open($path, $sender, $passwd);
    $result = imap_append($imapStream, $path, $mail_string);
    imap_close($imapStream);
    return $result;
}
?>
