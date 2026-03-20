
            <?php
            $clave = $_SESSION["minervapass"];
            $usuario = "MINERVA_".$_SESSION['idanalitica'];
            $nombreBaseDeDatos = "ANALITICA_".$_SESSION['idanalitica'];
            $rutaServidor = "108.181.192.32";

            $conn = mysqli_connect($rutaServidor, $usuario, $clave);

            $txtmes='mia';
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
            