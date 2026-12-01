<?php
require "conexion.php";

if (!isset($_GET["dni"]) || $_GET["dni"] === "") {
        responderError("No se ha indicado ningún DNI.");
}

$dni = $_GET["dni"];

// DATE_FORMAT devuelve la fecha en formato DD/MM/AAAA, como la espera el formulario
$sql = "SELECT dni, nombre, apellido, DATE_FORMAT(fecha, '%d/%m/%Y') AS fecha, cp, correo,
        telefono, movil, tarjeta, iban, contrasena FROM usuarios WHERE dni = ?";

try {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $dni);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();

                // Crear el objeto con las mismas claves que usa el formulario
                $myObj = new stdClass;
                $myObj->nombre = $row["nombre"];
                $myObj->apellido = $row["apellido"];
                $myObj->dni = $row["dni"];
                $myObj->fecha = $row["fecha"];
                $myObj->cp = $row["cp"];
                $myObj->correo = $row["correo"];
                $myObj->{"teléfono"} = $row["telefono"];
                $myObj->{"móvil"} = $row["movil"];
                $myObj->tarjeta = $row["tarjeta"];
                $myObj->iban = $row["iban"];
                $myObj->{"contraseña"} = $row["contrasena"];
                echo json_encode($myObj, JSON_UNESCAPED_UNICODE);
        } else {
                responderError("No hay ningún registro con el DNI " . $dni . ".");
        }
} catch (mysqli_sql_exception $e) {
        responderError("No se han podido leer los datos: " . $e->getMessage());
}

$conn->close();
?>
