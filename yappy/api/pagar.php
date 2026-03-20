<?php


function buildChallenge($comToken, $srvToken, $cardNumb, $cardMail) {
    try 
    {
        $clearChallenge = $comToken . "-" . $cardNumb . "-" . $cardMail . "-" . $srvToken;
        return  hashValue($clearChallenge); // 512 hash
        /*echo "\t\tClear -> " . $clearChallenge . "\n";
        echo "\t\tHashed -> " . $hashedChallenge . "\n";*/
    }catch (Exception $ex) {
        error_log("Error: " . $ex->getMessage());
    }
}

function hashValue($string) {
    $result = null;
    if (!empty($string)) {
        $result = hash('sha512', $string);
    }
    return $result;
}

// Función auxiliar para convertir un array de bytes a una cadena hexadecimal
function byteArrayToHex($byteArray) {
    return bin2hex($byteArray);
}

// Configuración para permitir solicitudes de cualquier origen
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Leer el cuerpo de la solicitud
$input = file_get_contents('php://input');

// Decodificar el JSON recibido
$data = json_decode($input, true);

// Configuración para permitir solicitudes de cualquier origen


if ($data) {
    // Acceder a los datos del formulario
    $mesa = $data['mesa'] ?? '';
    $orderId = $data['orderId'] ?? '';
    $firstName = $data['firstName'] ?? '';
    $lastName = $data['lastName'] ?? '';
    $address = substr($data['address'], 0,19) ?? '';
    $zipCode = $data['zipCode'] ?? '';
    $cardNumber = $data['cardNumber'] ?? '';
    $cardExpDate = $data['cardExpDate'] ?? '';
    $cardCvv = $data['cardCvv'] ?? '';
    $cardType = $data['cardType'] ?? '';
    $amount = $data['amount'] ?? '';

    $commerceToken = "At9Athpp";
    $serviceToken = "dPqnMdsf";
    
    $cardMail = "nmolina@nmspanama.com";


    // Ejecutar la función buildChallenge
    $challenge_string = buildChallenge($commerceToken, $serviceToken, $cardNumber, $cardMail );

    // Construir el JSON para la solicitud cURL
    //$amount = number_format($amount,2);
    $amountString = str_replace(',', '', $amount);

    // Convertir el valor a un número decimal
    $amount = floatval($amountString);

    // Dividir el número entre 10000
    $amount = $amount / 10000;
    $jsonData = json_encode([
        "comToken" => "$commerceToken",
        "challenge" => "$challenge_string",
        "ccPayInfo" => [
            "amount" => $amount,
            "tax" => 0,
            "cardNumber" => $cardNumber,
            "cardExpDate" => $cardExpDate,
            "cardCvv" => $cardCvv,
            "guidBric" => "",
            "currencyCode" => 840,
            "numTranf" => $orderId,
            "firstName" => $firstName,
            "lastName" => $lastName,
            "address" => $address,
            "city" => "",
            "state" => "",
            "zipCode" => $zipCode,
            "descriptor" => "Pago Comanda Online"
        ],
        "processDate" => "",
        "email" => "$cardMail",
        "description" => "Pago Comanda Online Online Payment",
        "returnUrlString" => "",
        "additionalParamsUrlString" => "",
        "lang" => "EN"
    ]);
    /*$jsonData = "{\n \"comToken\": \"$commerceToken\",\n\t\"challenge\":\"$challenge_string\",\n
        \"ccPayInfo\": {\n \"amount\": $amount,\n\t\t\"tax\": 0,\n \"cardNumber\": \"$cardNumber\",\n \"cardExpDate\":
        \"1219\",\n \"cardCvv\": \"$cardCvv\",\n \"guidBric\": \"\",\n \"currencyCode\": 840,\n \"numTranf\": 123,\n
        \"firstName\": \"$firstName\",\n \"lastName\": \"$lastName\",\n \"address\": \"$address\",\n \"city\": \"\",\n \"state\": \"\",\n
        \"zipCode\": \"$zipCode\",\n \"descriptor\": \"Purchase\"\n },\n \"processDate\": \"\",\n \"email\":
        \"$cardMail\",\n \"description\": \"Pago Comanda Online Payment\",\n \"returnUrlString\": \"\",\n
        \"additionalParamsUrlString\": \"\",\n \"lang\": \"EN\"\n}";*/

   $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://atomo.mposglobal.com/RestEngine/sale',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS =>$jsonData,
      CURLOPT_HTTPHEADER => array(
        'Authorization: lCVcDu3UfVGfRuK5MsetZgJGpwkc2vQn',
        'Content-Type: application/json'
      ),
    ));

    $jsonString = curl_exec($curl);

    // Cerrar cURL
    curl_close($curl);
    $err = curl_error($curl);
    /*$jsonString = '{
        "isProcessed": "1",
        "isApproved": "1",
        "service": {
            "code": "200",
            "description": "Success"
        },
        "transaction": {
            "date": "2018-07-20T12:31:22",
            "authCode": "006515",
            "authStatus": "00",
            "cardRef": "1111",
            "cardType": "VISA",
            "cardHolder": "Soporte Mposglobal",
            "authDesc": "APPROVAL",
            "amountPaid": "5.0",
            "trxToken": "09KG1EW497Z6KN8LKJW",
            "amountRequested": "5.0",
            "email": "soporte@mposglobal.com",
            "codOper": "RE-5yQuBDcT-C42UWZXA",
            "status": "1"
        }
    }';*/

    $phpArray = json_decode($jsonString, true);
    // Verificar si hubo un error
    if (!$err) {
        $response = [
            'status' => 'error',
            'message' => "cURL Error #: " . $err
        ];
    } else {

        try {
            if (!defined('IS_INCLUDED')) {
                include_once "../permiso.php";
                define('IS_INCLUDED', true); // Set the constant to indicate inclusion
            }

            if (!defined('DB_CONFIG_LOADED')) {
                include_once "../config/db.php";
                define('DB_CONFIG_LOADED', true); // Set the constant to indicate inclusion
            }

            // Preparar la sentencia SQL para insertar los datos
            $stmt = $base_de_datos->prepare("
                INSERT INTO TRANSACCMPOS (
                    IS_PROCESSED, IS_APPROVED, SERVICE_CODE, SERVICE_DESCRIPTION, TRANSACTION_DATE,
                    AUTH_CODE, AUTH_STATUS, CARD_REF, CARD_TYPE, CARD_HOLDER, AUTH_DESC, AMOUNT_PAID,
                    TRX_TOKEN, AMOUNT_REQUESTED, EMAIL, COD_OPER, STATUS
                ) VALUES (
                    :IS_PROCESSED, :IS_APPROVED, :SERVICE_CODE, :SERVICE_DESCRIPTION, :TRANSACTION_DATE,
                    :AUTH_CODE, :AUTH_STATUS, :CARD_REF, :CARD_TYPE, :CARD_HOLDER, :AUTH_DESC, :AMOUNT_PAID,
                    :TRX_TOKEN, :AMOUNT_REQUESTED, :EMAIL, :COD_OPER, :STATUS
                )
            ");
            // Asignar los valores de los parámetros
            $stmt->execute([
                ':IS_PROCESSED' => $phpArray['isProcessed'],
                ':IS_APPROVED' => $phpArray['isApproved'],
                ':SERVICE_CODE' => $phpArray['service']['code'],
                ':SERVICE_DESCRIPTION' => $phpArray['service']['description'],
                ':TRANSACTION_DATE' => $phpArray['transaction']['date'],
                ':AUTH_CODE' => $phpArray['transaction']['authCode'],
                ':AUTH_STATUS' => $phpArray['transaction']['authStatus'],
                ':CARD_REF' => $phpArray['transaction']['cardRef'],
                ':CARD_TYPE' => $phpArray['transaction']['cardType'],
                ':CARD_HOLDER' => $phpArray['transaction']['cardHolder'],
                ':AUTH_DESC' => $phpArray['transaction']['authDesc'],
                ':AMOUNT_PAID' => $phpArray['transaction']['amountPaid'],
                ':TRX_TOKEN' => $phpArray['transaction']['trxToken'],
                ':AMOUNT_REQUESTED' => $phpArray['transaction']['amountRequested'],
                ':EMAIL' => $phpArray['transaction']['email'],
                ':COD_OPER' => $phpArray['transaction']['codOper'],
                ':STATUS' => $phpArray['transaction']['status']
            ]);
            include("../grabar_precuenta.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
        $response = [
            'status' => 'success',
            'message' => 'Datos enviados correctamente',
            'data' => json_decode($jsonDataResponse, true)
        ];
    }
} else {
    // Responder con un error si no se recibieron datos
    $response = [
        'status' => 'error',
        'message' => 'No se recibieron datos'
    ];
}

// Enviar la respuesta como JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
?>