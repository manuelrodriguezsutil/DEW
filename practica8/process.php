<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");


if (isset($_POST["x"])) {

        // POST: convertir la cadena JSON en objeto y devolverlo tal cual (rebote)
        $obj = json_decode($_POST["x"], false);

        if (!is_object($obj)) {
                echo json_encode(["error" => "Los datos enviados no son un JSON válido."], JSON_UNESCAPED_UNICODE);
        } else {
                $myJSON = json_encode($obj, JSON_UNESCAPED_UNICODE);
                echo $myJSON;
        }

} else {

        // GET: devolver un objeto fijo con las mismas claves que usa el formulario
        $myObj = new stdClass;
        $myObj->nombre = "Pepe";
        $myObj->apellido = "López Pérez";
        $myObj->dni = "12345678X";
        $myObj->fecha = "22/09/2000";
        $myObj->cp = "35500";
        $myObj->correo = "pepe@gmail.com";
        $myObj->{"teléfono"} = "928666666";
        $myObj->{"móvil"} = "666999666";
        $myObj->tarjeta = "4539955085883327";
        $myObj->iban = "ES7921000813610123456789";
        $myObj->{"contraseña"} = "Pepe1234567890";
        $myJSON = json_encode($myObj, JSON_UNESCAPED_UNICODE);
        echo $myJSON;

}
?>
