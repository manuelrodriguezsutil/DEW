<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Datos de conexión al servidor MySQL (los mismos que en crear_bd.sql)
$servername = "localhost";
$username = "admin";
$password = "1234";
$dbname = "dew";

// Devuelve un error en JSON y termina el script
function responderError($mensaje) {
        echo json_encode(["error" => $mensaje], JSON_UNESCAPED_UNICODE);
        exit;
}

// Hace que mysqli lance excepciones al fallar, así se capturan con try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Crear conexión
try {
        $conn = new mysqli($servername, $username, $password, $dbname);
        $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
        responderError("No se puede conectar con la base de datos: " . $e->getMessage());
}
?>
