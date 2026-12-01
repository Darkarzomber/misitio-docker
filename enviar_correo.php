<?php
// Importar las clases de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Cargar los archivos que descargó Composer
require 'vendor/autoload.php';

$conn = new mysqli(getenv("DB_HOST"), getenv("DB_USER"), getenv("DB_PASSWORD"), getenv("DB_NAME"));

if(isset($_POST['id'])) {
    $id = $_POST['id'];
    $result = $conn->query("SELECT * FROM Registros WHERE Id = $id");
    
    if($result && $row = $result->fetch_assoc()) {
        
        $correo_destino = getenv('SMTP_USER'); 
        
        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor de Gmail
            $mail->isSMTP();
            $mail->Host       = getenv('SMTP_HOST');
            $mail->SMTPAuth   = true;
            
            // TU CORREO Y CONTRASEÑA DE APLICACIÓN
            $mail->Username   = getenv('SMTP_USER'); 
            $mail->Password   = getenv('SMTP_PASSWORD'); 
            
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int) getenv('SMTP_PORT');

            // Remitente y destinatario
            $mail->setFrom(getenv('SMTP_USER'), 'Mi Landing Page');
            $mail->addAddress($correo_destino);

            // Contenido del correo
            $mail->isHTML(false);
            $mail->Subject = 'Datos de registro: ' . $row['NombreCompleto'];
            $mail->Body    = "Se ha registrado un nuevo usuario desde tu página:\n\n" .
                             "Nombre: " . $row['NombreCompleto'] . "\n" .
                             "Correo: " . $row['Correo'] . "\n" .
                             "Teléfono: " . $row['Telefono'] . "\n" .
                             "Ciudad: " . $row['Ciudad'] . "\n";

            // Enviar correo
            $mail->send();
            echo "<h3>¡Correo enviado exitosamente a tu Gmail usando PHPMailer!</h3>";
            
        } catch (Exception $e) {
            echo "<h3>Error al enviar el correo. Detalle: {$mail->ErrorInfo}</h3>";
        }
        
        echo "<br><a href='vista.php'>Volver a la vista de datos</a>";
    }
}
$conn->close();
?>
