<?php
// filepath: c:\Users\usuario\Desktop\comanda\login.php

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "comanda";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Verificar si se enviaron datos del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    // Validar que los campos no estén vacíos
    if (!empty($user) && !empty($pass)) {
        // Encriptar contraseña para comparar
        $hashedPass = md5($pass);

        // Consultar la base de datos
        $sql = "SELECT * FROM usuarios WHERE username = ? AND password = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $user, $hashedPass);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "✅ Bienvenido, $user!";
        } else {
            echo "❌ Usuario o contraseña incorrectos.";
        }

        $stmt->close();
    } else {
        echo "❌ Por favor, completa todos los campos.";
    }
}

$conn->close();
