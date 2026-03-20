<?php
//session_start();
//echo "holaaaaa mack cansari cabrera";
$licencia=$_POST['licencia'];  
$f_expiracion=$_POST['f_exp'];  
$idanalitica=$_POST['idanalitica'];  


DEFINE ("SYS_ENGINE","sqlsrv");
DEFINE ("SYS_CHARSET", "utf8");
DEFINE ("SYS_HOST",'216.172.100.206');
DEFINE ("SYS_USER","saint");
DEFINE ("SYS_PASS","2fbmLmmKXOpG491");
DEFINE ("SYS_BBDD","Mack");

try{
    $base = new PDO(SYS_ENGINE.':server='.SYS_HOST.';Database='.SYS_BBDD,SYS_USER,SYS_PASS,array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)); 
    $base->setAttribute(PDO::SQLSRV_ATTR_ENCODING, PDO::SQLSRV_ENCODING_UTF8);
    return $base;
}catch (PDOException $e){
    die('ERROR: ' . $e->getMessage());
}

$sql3="SELECT License, Expiration FROM XSU_LICENSE WHERE License='$licencia'";
$result = $base_de_datos->query($sql3); //$pdo sería el objeto conexión
$total_reg = $result->fetchColumn();
if($total_reg!=''){
    $sentencia4 = $base_de_datos->prepare($sql3, [
        PDO::ATTR_CURSOR => PDO::CURSOR_SCROLL,
        ]);
    
    $sentencia4->execute();
    while ($data2 = $sentencia4->fetchObject()){
        $f_expiracion_lic=$data2->Expiration;
    }
}
//echo "hello world $f_expiracion -- $f_expiracion_lic ";
?>