<?php
include("permiso.php");
//include("config/db.php");
//$ida=$_GET['id_access'];
$servername = "108.181.192.32"; // Nombre/IP del servidor
//$database = "ANALITICA_$analic"; // Nombre de la BBDD
$database = "global"; // Nombre de la BBDD
$username = "nmspanama"; // Nombre del usuario
$password = "Nmspanama-2020$"; // Contraseña del usuario

$conn = mysqli_connect($servername, $username, $password);
// Comprobamos la conexión
//$txtmes='mia';
//$ban=false;
if (!$conn) {
        die("0|La conexión al server ha fallado: " . mysqli_connect_error());
}else{
    $db = mysqli_select_db($conn, $database);
    if(!$db){
        die("0|La conexión a DB ha fallado: " . mysqli_connect_error());
    }else{
        $id_access=$_GET['id_access'];

        $sql22 = "SELECT * FROM global.CONTROL_ACCESS_SUC WHERE ID_ACCESS='$id_access'";
        $result22 = $conn->query($sql22);
        //echo "$sql22";
        if ($result22->num_rows > 0) {
            $row = $result22->fetch_assoc();
            $usuario=$row['USER'];
            $clave=$row['PASS'];
            $id_analitic=$row['ID_ANALITIC'];
            $nom_suc=$row['NOM_SUC'];
            $_SESSION['tipo_sucursal'] = $row["TIPO"];
            /*$cadena='
            <?php
            $clave = "'.$password_.'";
            $usuario = "'.$usuario_.'";
            $nombreBaseDeDatos = "'.$dbname_.'";
            $rutaServidor = "'.$servidor_.'";
            try {
                $base_de_datos = new PDO("sqlsrv:server=$rutaServidor;database=$nombreBaseDeDatos", $usuario, $clave);
                $base_de_datos->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (Exception $e) {
                echo "Ocurri&oacute; un error con la conexi&oacute;n a Base de Datos: " . $e->getMessage();
            }
            ?>';*/

            //$_SESSION['sesion_iniciada'] = true;
            $_SESSION['iduser'] = $usuario;
            $_SESSION['idanalitica'] = $id_analitic;
            $_SESSION['minervapass'] = $clave;
            $_SESSION['finaluser'] = $nom_suc;

            $cadena='
            <?php
            $clave = $_SESSION["minervapass"];
            $usuario = "MINERVA_".$_SESSION[\'idanalitica\'];
            $nombreBaseDeDatos = "ANALITICA_".$_SESSION[\'idanalitica\'];
            $rutaServidor = "108.181.192.32";

            $conn = mysqli_connect($rutaServidor, $usuario, $clave);

            $txtmes=\'mia\';
            $ban=false;
            if (!$conn) {
                die("La conexión al server ha fallado: " . mysqli_connect_error());
            }else{
                $db = mysqli_select_db($conn, $nombreBaseDeDatos);
                if(!$db){
                    die("La conexión a DB ha fallado: " . mysqli_connect_error());
                }else{
                    $title="Conexión satisfactoria $nombreBaseDeDatos<br />";
                }
            }
            ?>
            ';

            $file = fopen("config/db.php", "w+");
            fwrite($file, "$cadena");
            fclose($file);

            echo "
                    <script>
                    setTimeout(function(){ history.go(-1); }, 0);
                    </script>
                    ";
        }else{
            $_SESSION['tipo_sucursal'] = "";
            echo "No se completo la operación";
        }
    }
    $conn->close();
}
?>