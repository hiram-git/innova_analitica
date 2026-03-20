<?php 
session_start();
$file ='config/db.php';
$exists = is_file($file);
if($exists){
    //var_dump($_SESSION);
    if(isset($_SESSION['sesion_iniciada'])){
        //echo "sesion iniciada";
        $inactivo = 6000;
 
        if(isset($_SESSION['tiempo']) ) {
            $vida_session = time() - $_SESSION['tiempo'];
            if($vida_session > $inactivo)
            {
                session_destroy();
                echo "<script type='text/javascript'>
                setTimeout(function(){ window.location='index.php'; }, 0);
                </script>";
                exit();
            }
            //echo $vida_session;
        }
    
        $_SESSION['tiempo'] = time();
    }else{
        //echo "aquiiii";
        echo "<script type='text/javascript'>
        setTimeout(function(){ window.location='index.php'; }, 0);
        </script>";
        exit();
    }
}else{
    echo "<script type='text/javascript'>
    setTimeout(function(){ window.location='index.php'; }, 0);
    </script>";
    exit();
}   
?>