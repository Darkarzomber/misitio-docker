<?php
$conn = new mysqli(getenv("DB_HOST"), getenv("DB_USER"), getenv("DB_PASSWORD"), getenv("DB_NAME"));
$result = $conn->query("SELECT * FROM Registros");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Datos Almacenados</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 20px;}
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn-enviar { background-color: #4CAF50; color: white; border: none; padding: 8px 12px; cursor: pointer; border-radius: 4px; }
        .btn-eliminar { background-color: #f44336; color: white; border: none; padding: 8px 12px; cursor: pointer; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Interfaz Visual de Datos</h2>
    <table>
        <tr>
            <th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Ciudad</th><th>Opciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['NombreCompleto']; ?></td>
            <td><?php echo $row['Correo']; ?></td>
            <td><?php echo $row['Telefono']; ?></td>
            <td><?php echo $row['Ciudad']; ?></td>
            <td>
                <!-- Botón Enviar -->
                <form action="enviar_correo.php" method="POST" style="display:inline-block; margin:0;">
                    <input type="hidden" name="id" value="<?php echo $row['Id']; ?>">
                    <button type="submit" class="btn-enviar" title="Enviar por correo">✉️ Enviar</button>
                </form>
                
                <!-- Botón Eliminar -->
                <form action="eliminar.php" method="POST" style="display:inline-block; margin:0;" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este registro?');">
                    <input type="hidden" name="id" value="<?php echo $row['Id']; ?>">
                    <button type="submit" class="btn-eliminar" title="Eliminar registro">🗑️ Eliminar</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <a href="index.html">Volver al Formulario</a>
</body>
</html>
<?php $conn->close(); ?>
