<?php
// Configuración de la base de datos
$servername = "localhost";
$username = "root";      // usuario de MySQL
$password = "";          // contraseña de MySQL
$dbname = "formulario_php";      // base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Recibir datos del formulario
$nombre    = $_POST['nombre'];
$telefono  = $_POST['telefono'];
$correo    = $_POST['correo'];
$direccion = $_POST['direccion'];
$notas     = $_POST['notas'];

// Insertar en la base de datos
$sql = "INSERT INTO contactos (nombre, telefono, correo, direccion, notas) 
        VALUES ('$nombre', '$telefono', '$correo', '$direccion', '$notas')";

if ($conn->query($sql) === TRUE) {
    echo "Contacto guardado exitosamente <a href='index.html'>Volver</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
