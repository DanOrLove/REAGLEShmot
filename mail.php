<?php
// Включаем отображение ошибок (для теста)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Подключаем PHPMailer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// 🔍 Отладка: смотрим, что пришло
echo '<h3>Отладка: содержимое $_POST</h3>';
echo '<pre>';
print_r($_POST);
echo '</pre>';

// Получаем данные из формы
$name         = trim($_POST['name'] ?? '');
$telegram     = trim($_POST['email'] ?? '');     // Telegram (в форме name="email")
$phone        = trim($_POST['phone'] ?? '');
$address      = trim($_POST['address'] ?? '');
$product      = trim($_POST['product'] ?? '');
$product_size = trim($_POST['product_size'] ?? '');
$quantity     = trim($_POST['quantity'] ?? '');

// Проверка обязательных полей
if (empty($name) || empty($phone) || empty($telegram)) {
    die("Ошибка: заполните обязательные поля (Имя, Телефон, Telegram).<br><br>
         Получено: <pre>" . print_r($_POST, true) . "</pre>");
}

// Создаём экземпляр PHPMailer
$mail = new PHPMailer(true);

try {
    // Настройки SMTP (Mail.ru)
    $mail->isSMTP();
    $mail->Host       = 'smtp.mail.ru';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'shopskybox8132@mail.ru'; // Ваш логин
    $mail->Password   = 'gd8EKCVXB0FNSgpPDDpV'; // Пароль приложения
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    // От кого и кому
    $mail->setFrom('shopskybox8132@mail.ru', 'Заявка с сайта');
    $mail->addAddress('wisaut8@gmail.com'); // Письмо будет приходить вам

    // Контент письма
    $mail->isHTML(true);
    $mail->Subject = 'Новая заявка с сайта';
    $mail->Body    = "
        <h2>📦 Новая заявка</h2>
        <p><strong>Имя:</strong> {$name}</p>
        <p><strong>Telegram:</strong> @{$telegram}</p>
        <p><strong>Телефон:</strong> {$phone}</p>
        <p><strong>Адрес доставки:</strong> {$address}</p>
        <p><strong>Товар:</strong> {$product}</p>
        <p><strong>Размер:</strong> {$product_size}</p>
        <p><strong>Количество:</strong> {$quantity} шт.</p>
    ";

    // Отправляем письмо
    if ($mail->send()) {
        // Убираем отладку после тестов!
        header('Location: success.html');
        exit();
    } else {
        echo "Письмо не отправлено.";
    }

} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
?>