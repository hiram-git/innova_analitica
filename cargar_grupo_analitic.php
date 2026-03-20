<?php 
session_start();
$ida=$_GET['ida'];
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
        //$_SESSION['aDatos_id'] = array();
        //echo "jfhdjshjfhjds";
        if($_SESSION["tipo_usuario"]=="matriz"){
        $sql = "SELECT B.ID_ACCESS, B.NOM_SUC, B.ID_ANALITIC FROM CONEX_SUC AS A, CONTROL_ACCESS_SUC AS B WHERE A.ID_GRUPO='$ida' AND A.ID_ANALITIC=B.ID_ANALITIC GROUP BY B.ID_ANALITIC";
        //echo $sql;
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            // output data of each row
            
            
            while($row = $result->fetch_assoc()){
              //$b=array("nom_s"=>$row['NOM_SUC'],"nom_sid"=>$row['ID_ACCESS']);
              //array_push($_SESSION['aDatos_id'],$b);
               //<i class='now-ui-icons ui-1_simple-delete'></i>  
                echo "<li>
                      <a href='switch_conex.php?id_access=".$row['ID_ACCESS']."'>  
                        <span class='sidebar-mini-icon'><i class='now-ui-icons ui-1_simple-delete'></i></span>  
                        <span class='sidebar-normal'> ".$row['NOM_SUC']." </span>
                      </a>
                    </li>";
            }
        }
        }
        //var_dump($_SESSION['aDatos_id']);
        /*$sql = "SELECT * FROM CONTROL_ACCESS_SUC WHERE ID_GRUPO='$ida'";
        //echo $sql;
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            // output data of each row
            while($row = $result->fetch_assoc()){
                echo "<li>
                      <a href='switch_conex.php?id_access=".$row['ID_ACCESS']."'>                    
                        <span class='sidebar-normal'> ".$row['NOM_SUC']." </span>
                      </a>
                    </li>";
            }
        }*/
    }
}
$conn->close();
?>