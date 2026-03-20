<?php


header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Maneja la solicitud preflight de CORS
    http_response_code(204);
    exit;
}
/*
define('ID_DEL_COMERCIO',"e04d59f4-3dc8-4e1f-a1fa-2af171a15ffd", true);
define('CLAVE_SECRETA',"WVBfRUIyQkEwNkEtOEFGNS0zNkRFLUFBRTEtNDVDODkxRDg5RDhGLmUwNGQ1OWY0LTNkYzgtNGUxZi1hMWZhLTJhZjE3MWExNWZmZA==", true);
define('MODO_DE_PRUEBAS',true, true);
define('YAPPY_PLUGIN_VERSION',"P1.0.0", true);*/
include ("env.php")
$array = array("ID_DEL_COMERCIO" =>  ID_DEL_COMERCIO,"CLAVE_SECRETA" =>  CLAVE_SECRETA);

// Leer el cuerpo de la solicitud
$input = file_get_contents('php://input');

// Decodificar el JSON recibido
$data = json_decode($input, true);
$id_del_comercio = $data["id_del_comercio"] ?? ID_DEL_COMERCIO;
$api_key    = $data["api_key"] ?? CLAVE_SECRETA;
// IMPORTAR ARCHIVO BgFirma.php
include '../yappy/src/BgFirma.php';

use Bg\BgFirma;

$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 8080 ) ? "https://" : "http://";

$webpage = explode( ":", $_SERVER['HTTP_HOST']);
$domain = $protocol . $webpage[0];

$data["successUrl"] = $data["successUrl"] ?? "https://yappy.innovasoftlatam.com:8080/yappy/";
$data["failUrl"] = $data["failUrl"] ?? "https://yappy.innovasoftlatam.com:8080/api/";
$domain = $data["domainUrl"] ?? $domain;

// verificar credenciales
$response = BgFirma::checkCredentials($id_del_comercio, $api_key, $domain);
if ($response && $response['success']) {
    // Inicializar objeto para poder generar el hash

    $bg = new BgFirma(
        limpiar_total($data["total"]),
        $id_del_comercio,
        'USD',
        limpiar_total($data["subtotal"]),
        limpiar_total($data["impuestos"]),
        $response['unixTimestamp'],
        'YAP',
        'VEN',
        $data["orderId"],
        $data["successUrl"],
        $data["failUrl"],
        $domain,
        $api_key,
        MODO_DE_PRUEBAS,
        $response['accessToken'],
        $data["tel"]
    );
    //print_r($bg);exit;
    $response = $bg->createHash();
    if ($response['success']) {
        /**
         * Al verificar si se creó con éxito el hash, podremos obtener el url de la siguiente manera
         * @var response contiente los valores
         * @var response['url'] = contiene el url a redireccionar para continuar con el pago.
         */
        $url = $response['url'];
        /*echo "
                <script type=\"text/javascript\">
                window.location.replace(\"$url\");
                </script>
            ";*/
        echo json_encode($response);exit;
    } else {
        /**
         * Aquí es donde se mostrarán los errores generados por
         * cualquier tipo de validación de campos necesarios para realizar la transacción.
         * @var response contiene los valores
         * @var response['msg'] = contiene el mensaje de error a mostrar
         * @var response['class'] = contiene la clase de error que es, pueden ser: alert (amarillo), invalid (rojo)
         */
        echo json_encode($response);exit;
        
    }
} else {
    /*echo '<style>';
    include 'main.css';
    echo '</style>';
    echo "<div class='alert'>Algo salió mal. Contacta con el administrador</div>";*/

    $array = array('success' => false, 'msg' => "Algo salió mal. Revise la configuración. Contacta con el administrador.");
    echo json_encode($array);exit;

}

function limpiar_total($string) {
    // Reemplazar las comas y el símbolo de dólar
    $amountString = str_replace(['$'], '', $string);
    $amountFloat = (float)$amountString;
    $divisor = 10000;
    
    // Convertir el string resultante en un número flotante
    if($amountFloat > $divisor)
    {
        $amountFloat = $amountFloat/$divisor;
    }
    $amountFloat = number_format($amountFloat,4);
    return $amountFloat;
}