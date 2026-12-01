<?php
require "conexion.php";

if (!isset($_POST["x"])) {
        responderError("No se han recibido datos.");
}

// Convertir la cadena JSON recibida en objeto
$obj = json_decode($_POST["x"], false);

if (!is_object($obj)) {
        responderError("Los datos enviados no son un JSON válido.");
}

// Comprobar que llegan todos los campos
$claves = ["nombre", "apellido", "dni", "fecha", "cp", "correo", "teléfono", "móvil", "tarjeta", "iban", "contraseña"];

foreach ($claves as $clave) {
        if (!isset($obj->$clave) || $obj->$clave === "") {
                responderError("Falta el campo " . $clave . ".");
        }
}

// Consulta preparada: los valores van aparte de la SQL (evita inyección SQL)
// STR_TO_DATE convierte la fecha DD/MM/AAAA al formato DATE de MySQL
$sql = "INSERT INTO usuarios (dni, nombre, apellido, fecha, cp, correo, telefono, movil, tarjeta, iban, contrasena)
        VALUES (?, ?, ?, STR_TO_DATE(?, '%d/%m/%Y'), ?, ?, ?, ?, ?, ?, ?)";

try {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssss",
                $obj->dni, $obj->nombre, $obj->apellido, $obj->fecha, $obj->cp, $obj->correo,
                $obj->{"teléfono"}, $obj->{"móvil"}, $obj->tarjeta, $obj->iban, $obj->{"contraseña"});
        $stmt->execute();

        // Devolver el objeto guardado para confirmarlo en el formulario
        echo json_encode($obj, JSON_UNESCAPED_UNICODE);
} catch (mysqli_sql_exception $e) {
        // 1062: clave primaria duplicada
        if ($e->getCode() == 1062) {
                responderError("Ya existe un registro con el DNI " . $obj->dni . ".");
        }
        responderError("No se han podido guardar los datos: " . $e->getMessage());
}

$conn->close();
?>
