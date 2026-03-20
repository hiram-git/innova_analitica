<?php
session_destroy();
session_start();
$user=$_GET['inputusuario'];  
$pass=$_GET['inputPassword'];  
$analic=$_GET['inputanalitic']; 


#define ("SYS_LICENCIAS","http://108.181.156.39//sqlsrv");
define ("SYS_LICENCIAS","https://plataforma.innovasoftlatam.com:8080/");
    $servername = "108.181.192.32"; // Nombre/IP del servidor
    //$database = "ANALITICA_$analic"; // Nombre de la BBDD
    $database = "global"; // Nombre de la BBDD
    $username = "nmspanama"; // Nombre del usuario
    $password = "Nmspanama-2020$"; // Contraseña del usuario
/*
    $servername = "localhost"; // Nombre/IP del servidor
    //$database = "ANALITICA_$analic"; // Nombre de la BBDD
    $database = "global"; // Nombre de la BBDD
    $username = "root"; // Nombre del usuario
    $password = ""; // Contraseña del usuario
*/    
    // Creamos la conexión
    $conn = mysqli_connect($servername, $username, $password);
    // Comprobamos la conexión
    $txtmes='mia';
    $ban=false;
    if (!$conn) {
        die("0|La conexión al server ha fallado: " . mysqli_connect_error());
    }else{
        $db = mysqli_select_db($conn, $database);
        if(!$db){
            die("0|La conexión a DB ha fallado: " . mysqli_connect_error());
        }else{
            //$title="Conexión satisfactoria global<br />";
    
            //$sql = "SELECT * FROM BASEUSUARIOS WHERE IdAnalitica='$analic'";
            $sql2 = "SELECT x.PassConnector, x.FinalUser FROM MINERVA_CONNECTORS x WHERE x.IDAnalitica = '$analic'";
            $result2 = $conn->query($sql2);
    
            if ($result2->num_rows > 0) {
                $row2 = $result2->fetch_assoc();

                $sql = "SELECT s.UserPassword, s.Expiration, s.License FROM TBL_USERS s WHERE  s.UserID = '$user' AND s.IdAnalitica='$analic'";
                $result = $conn->query($sql);
                //Aquí hay que 
        
                if ($result->num_rows > 0) {
                    // output data of each row
                    $row = $result->fetch_assoc();

                    $curl = curl_init();

                    $data_json = json_encode(array(
                        'searchLicense' => 'yes',
                        'License' => $row["License"]
                    ));

                    $api_sqlserver = SYS_LICENCIAS .'/ajax/buscarLicencia.php';
                    curl_setopt($curl, CURLOPT_URL, $api_sqlserver);
                    curl_setopt(
                        $curl, CURLOPT_HTTPHEADER, array(
                            'Accept: application/json',
                            'Content-Type: application/json',
                        )
                    );
                    curl_setopt($curl, CURLOPT_POST, 1);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($curl, CURLOPT_POSTFIELDS,$data_json);
                    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($curl);
                    $data = json_decode($response,1);

                    $sqlw = "UPDATE global.TBL_USERS SET Expiration='".$data["Expiration"]."' WHERE id_analitica='$analic'";
                    $conn->query($sqlw);
                    //print_r($response);exit;
                    if(strtotime((new DateTime())->format("Y-m-d H:i:s")) > strtotime($data["Expiration"])){
                            echo "0|Instancia de Innova Analitica expirada";
                            /**validamos en db xanto licencia si existe una fecha renovada */
                            /*echo "<script type='text/javascript'>
                            validar_fecha();
                            </script>";*/
                    }else if($row["UserPassword"]!=$pass){
                            echo "0|Contraseña incorrecta";
                    }else{
                            $_SESSION['sesion_iniciada'] = true;
                            $_SESSION['iduser'] = $user;
                            $_SESSION['idanalitica'] = $analic;
                            $_SESSION['minervapass'] = $row2["PassConnector"];
                            $_SESSION['finaluser'] = $row2["FinalUser"];
                            $_SESSION['zonah']="America/Panama";

                            /*$sql = "CREATE TABLE IF NOT EXISTS global.CONTROL_ACCESS_SUC (
                                `ID_ACCESS` int(11) NOT NULL AUTO_INCREMENT,
                                `NOM_SUC` varchar(50) NOT NULL,
                                `USER` varchar(20) NOT NULL,
                                `PASS` varchar(20) NOT NULL,
                                `ID_ANALITIC` varchar(20) NOT NULL,
                                `TIPO` varchar(12) NOT NULL,
                              PRIMARY KEY (`ID_ACCESS`)
                            ) ENGINE=InnoDB DEFAULT CHARSET=latin1;";
                                
                            // Se verifica si la tabla ha sido creado
                            if($conn->query($sql) === TRUE) {
                                //echo "la tabla alumnos ha sido creado";
                            }else{
                                //echo "Hubo un error al crear la tabla alumnos: " . $conn->error;
                            }*/

                            /*$sql = "CREATE TABLE IF NOT EXISTS global.CONEX_SUC (
                                `ID_CONEX` int(11) NOT NULL AUTO_INCREMENT,
                                `ID_ANALITIC` varchar(20) NOT NULL,
                                `ID_GRUPO` varchar(20) NOT NULL,
                              PRIMARY KEY (`ID_CONEX`)
                            ) ENGINE=InnoDB DEFAULT CHARSET=latin1;";
                                
                            // Se verifica si la tabla ha sido creado
                            if($conn->query($sql) === TRUE) {
                                //echo "la tabla alumnos ha sido creado";
                            }else{
                                //echo "Hubo un error al crear la tabla alumnos: " . $conn->error;
                            }*/


                            $sql2 = "SELECT * FROM global.CONTROL_ACCESS_SUC WHERE USER= '$user' AND ID_ANALITIC='$analic'";

                            $result2 = $conn->query($sql2);
                    
                            if ($result2->num_rows > 0) {
                                $row22 = $result2->fetch_assoc();

                                $_SESSION['tipo_sucursal'] = $row22["TIPO"];

                            }else{
                                //$id_grupo=date("YmdHis");
                                $sql3 = "INSERT INTO global.CONTROL_ACCESS_SUC (NOM_SUC, USER, PASS, ID_ANALITIC) VALUES ('".$row2["FinalUser"]."', '$user', '".$row2["PassConnector"]."', '$analic')";
                                if($conn->query($sql3) === TRUE) {
                                    //echo "la tabla alumnos ha sido creado";
                                }else{
                                    //echo "Hubo un error al crear la tabla alumnos: " . $conn->error;
                                }

                                $_SESSION['tipo_sucursal'] = "";
                            }
                            $_SESSION["tipo_usuario"]="";
                            if($_SESSION["tipo_sucursal"]=="Casa Matriz"){
                                $_SESSION["tipo_usuario"]="matriz";
                                $sqlz = "CREATE TABLE IF NOT EXISTS ANALITICA_".$analic.".GROUP_vw_ventas (
                                        `Fecha` date NULL,
                                        `Monto` decimal(51,3) NULL,
                                        `Impuesto` decimal(51,3) NULL,
                                        `Total` decimal(51,3) NULL,
                                        `Costo` decimal(51,3) NULL,
                                        `Utilidad` decimal(52,3) NULL,
                                        `PUtilidad` decimal(62,7) NULL,
                                        `Sucursal` varchar(10) NOT NULL,
                                        `Nom_Sucursal` varchar(30) NOT NULL                          
                                    ) ENGINE=InnoDB DEFAULT CHARSET=latin1;
                                ";   
                                $conn->query($sqlz);
                                
                                $sqlz = "CREATE TABLE IF NOT EXISTS ANALITICA_".$analic.".GROUP_TRANSACCMAESTRO LIKE ANALITICA_".$analic.".TRANSACCMAESTRO";   
                                $conn->query($sqlz);
                                
                                
                                
                                $sqlr = "SELECT * FROM global.TBL_ANALITICA_TIME WHERE id_analitica='$analic'";
                                $resultr = $conn->query($sqlr);
                                //echo $resultr->num_rows." *** ";
                                if ($resultr->num_rows > 0) {
                                    $row22r = $resultr->fetch_assoc();
                                    $ultima_fecha=$row22r['ultima_fecha'];

                                    $sqlw = "UPDATE global.TBL_ANALITICA_TIME SET ultima_fecha='".date('Y-m-d H:i:s')."' WHERE id_analitica='$analic'";                           
                                    $conn->query($sqlw);
                                }else{
                                    $sqlw = "INSERT INTO global.TBL_ANALITICA_TIME (id_analitica, ultima_fecha) VALUES ('$analic', '".date('Y-m-d H:i:s')."')";                           
                                    $conn->query($sqlw);
                                    $ultima_fecha=date('Y-m-d H:i:s');
                                }

                                $fechaActual = date('Y-m-d H:i:s');
                                $fechaRegistro = $ultima_fecha;
                                $segundosFechaActual = strtotime($fechaActual);
                                $segundosFechaRegistro = strtotime($fechaRegistro);
                                $segundosTranscurridos = $segundosFechaActual - $segundosFechaRegistro;
                                //echo $segundosTranscurridos;
                                //echo $diasTranscurridos;

                                $sqlvalid = "SELECT COUNT(*) FROM ANALITICA_".$analic.".GROUP_vw_ventas";
                                //if (($conn->query($sqlvalid)) && ($segundosTranscurridos<25200)) 
                                if (($conn->query($sqlvalid)) && ($segundosTranscurridos<7200)) 
                                {
                                    //si tiene registro no hago carga de dato
                                }else{

                                    $sql = "TRUNCATE TABLE ANALITICA_".$analic.".GROUP_vw_ventas";    
                                    $conn->query($sql);  
                                    
                                    $sql = "TRUNCATE TABLE ANALITICA_".$analic.".GROUP_TRANSACCMAESTRO";    
                                    $conn->query($sql);  

                                    $sql2 = "SELECT * FROM CONEX_SUC WHERE ID_ANALITIC='".$analic."'";
                                    $result2 = $conn->query($sql2);
                                    //echo $sql2;
                                    if ($result2->num_rows > 0) {
                                            while($row22 = $result2->fetch_assoc()){
                                                $ids=$row22['ID_GRUPO'];
                                                $sql29 = "SELECT * FROM CONTROL_ACCESS_SUC WHERE ID_ANALITIC='".$ids."'";
                                                $result29 = $conn->query($sql29);
                                                //echo $sql2;
                                                if ($result29->num_rows > 0) {
                                                    while($row29 = $result29->fetch_assoc()){
                                                        $ids_nom=$row29['NOM_SUC'];
                                                    }
                                                }

                                                $sql = "INSERT INTO ANALITICA_".$analic.".GROUP_vw_ventas (Fecha,Monto,Impuesto,Total,Costo,Utilidad,PUtilidad) SELECT * FROM ANALITICA_".$ids.".vw_ventas";                           
                                                $conn->query($sql);

                                                $sql = "INSERT INTO ANALITICA_".$analic.".GROUP_TRANSACCMAESTRO SELECT * FROM ANALITICA_".$ids.".TRANSACCMAESTRO";                           
                                                $conn->query($sql);

                                                $sql = "UPDATE ANALITICA_".$analic.".GROUP_vw_ventas SET Sucursal='$ids', Nom_Sucursal='$ids_nom' WHERE Sucursal=''";                           
                                                $conn->query($sql);
                                                
                                            }
                                            //$_SESSION['tipo_sucursal'] = $row22["TIPO"];
                                    } 
                                }
                                /*extrayendo las sucursales con su ID*/
                                $sql = "SELECT B.ID_ACCESS, B.NOM_SUC, B.ID_ANALITIC FROM CONEX_SUC AS A, CONTROL_ACCESS_SUC AS B WHERE A.ID_GRUPO='$analic' AND A.ID_ANALITIC=B.ID_ANALITIC GROUP BY B.ID_ANALITIC";
                                //echo $sql;
                                $result = $conn->query($sql);
                                $_SESSION['aDatos_id'] = array();
                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()){
                                    $b=array("nom_s"=>$row['NOM_SUC'],"nom_sid"=>$row['ID_ACCESS']);
                                    array_push($_SESSION['aDatos_id'],$b);
                                    }
                                }
                                /*extrayendo las sucursales con su ID*/

                                //echo $sqlr."    ".$sqlw;
                            }// IF validando si es casa matriz 
                            echo "1";
                    }
                }else{
                    echo "0|Usuario incorrecto";
                }
            }else{
                echo "0|ID de Innova Analitica incorrecto";
            }
        }
    }
?>