<?php
session_start();
$user=$_GET['inputusuario'];  
$pass=$_GET['inputPassword'];  
$analic=$_GET['inputanalitic']; 
$ida=$_GET['ida']; 
$nomid=$_GET['nomid']; 
$select_tipo=$_GET['tipo']; 
//$suc=$_GET['inputSuc']; 

    //$servername = "172.107.178.32"; // Nombre/IP del servidor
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

                $sql = "SELECT s.UserPassword, s.Expiration FROM TBL_USERS s WHERE  s.UserID = '$user' AND s.IdAnalitica='$analic'";
                $result = $conn->query($sql);
        
                if ($result->num_rows > 0) {
                    // output data of each row
                    $row = $result->fetch_assoc();
                    if(strtotime((new DateTime())->format("Y-m-d H:i:s")) > strtotime($row["Expiration"])){
                        echo "0|Instancia de InnovaAnalita expirada";
                    }else if($row["UserPassword"]!=$pass){
                        echo "0|Contraseña incorrecta";
                    }else{
                        $sql22 = "SELECT NOM_SUC FROM global.CONTROL_ACCESS_SUC WHERE USER= '$user' AND ID_ANALITIC='$analic'";
                        $result22 = $conn->query($sql22);
                        //echo "$sql22";
                        if ($result22->num_rows > 0) {
                            $sql3 = "UPDATE global.CONTROL_ACCESS_SUC SET TIPO='$select_tipo' WHERE USER= '$user' AND ID_ANALITIC='$analic'";
                            $conn->query($sql3); 
                        }else{
                            $sql3 = "INSERT INTO global.CONTROL_ACCESS_SUC (NOM_SUC, USER, PASS, ID_ANALITIC, TIPO) VALUES ('".$row2["FinalUser"]."', '$user', '".$row2["PassConnector"]."', '$analic', '$select_tipo')";
                            if($conn->query($sql3) === TRUE) {
                                //echo "la tabla alumnos ha sido creado";
                            }else{
                                //echo "Hubo un error al crear la tabla alumnos: " . $conn->error;
                            }
                        }

                        if($ida!=$analic){
                            $sql22 = "SELECT ID_CONEX FROM global.CONEX_SUC WHERE ID_ANALITIC='$analic' AND ID_GRUPO='$ida'";
                            $result22 = $conn->query($sql22);
                            //echo "$sql22";
                            if ($result22->num_rows > 0) {

                            }else{
                                $sql3 = "INSERT INTO global.CONEX_SUC (ID_ANALITIC, ID_GRUPO) VALUES ('$analic', '$ida')";
                                if($conn->query($sql3) === TRUE) {
                                    //echo "la tabla alumnos ha sido creado";
                                }else{
                                    //echo "Hubo un error al crear la tabla alumnos: " . $conn->error;
                                }
                            }

                        
                            $sql22 = "SELECT ID_CONEX FROM global.CONEX_SUC WHERE ID_ANALITIC='$ida' AND ID_GRUPO='$analic'";
                            $result22 = $conn->query($sql22);
                            //echo "$sql22";
                            if ($result22->num_rows > 0) {

                            }else{
                                $sql3 = "INSERT INTO global.CONEX_SUC (ID_ANALITIC, ID_GRUPO) VALUES ('$ida', '$analic')";
                                if($conn->query($sql3) === TRUE) {
                                    //echo "la tabla alumnos ha sido creado";
                                }else{
                                    //echo "Hubo un error al crear la tabla alumnos: " . $conn->error;
                                }
                            }
                        }
                                               
                        echo "1";
                    }
                }else {
                    echo "0|Usuario incorrecto";
                }
            }else{
                echo "0|ID de InnovaAnalitica incorrecto";
            }
        }
    }
?>