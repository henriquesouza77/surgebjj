<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// CAMINHO AJUSTADO PARA A SUA ESTRUTURA DE PASTAS ATUAL
require_once __DIR__ . '/Backend/vendor/phpmailer/src/Exception.php';
require_once __DIR__ . '/Backend/vendor/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/Backend/vendor/phpmailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'surgebjj@gmail.com'; // Seu e-mail
    $mail->Password   = 'sua_senha_de_app_aqui'; // COLOQUE A SENHA DE 16 LETRAS AQUI (sem espaços)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom('surgebjj@gmail.com', 'SURGE Teste');
    $mail->addAddress('surgebjj@gmail.com', 'Admin SURGE'); 

    $mail->isHTML(true);
    $mail->Subject = 'Teste de E-mail SURGE';
    $mail->Body    = '<h1>Funcionou!</h1><p>O PHPMailer está configurado corretamente.</p>';

    $mail->send();
    echo '<h2 style="color:green;">E-mail enviado com sucesso!</h2>';
} catch (Exception $e) {
    echo "<h2 style='color:red;'>Erro ao enviar: {$mail->getMessage()}</h2>";
}