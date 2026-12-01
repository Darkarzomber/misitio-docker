<?php
$conn = new mysqli(getenv("DB_HOST"), getenv("DB_USER"), getenv("DB_PASSWORD"), getenv("DB_NAME"));

if ($conn->connect_error) { 
    die("Error de conexión: " . $conn->connect_error); 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Si tus inputs en HTML tienen otros 'name', cámbialos aquí
    $nombre = $_POST['nombre_completo']; 
    $correo = $_POST['correo']; 
    $telefono = $_POST['telefono'];
    $ciudad = $_POST['ciudad'];

    $stmt = $conn->prepare("INSERT INTO Registros (NombreCompleto, Correo, Telefono, Ciudad) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $correo, $telefono, $ciudad);

    if ($stmt->execute()) {
        echo "Registro guardado exitosamente. <a href='vista.php'>Ver registros (Punto 2)</a>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>
