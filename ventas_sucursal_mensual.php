<?php
include("permiso.php");
include("config/db.php");
$fec_selec=$_GET['fec'];
$fec_selec_inv=date("Y-m-d", strtotime($fec_selec)); 
$fec_mes=date("m", strtotime($fec_selec));
$fec_anio=date("Y", strtotime($fec_selec));
if(isset($_GET["desde"])){
  $desde=$_GET["desde"];
  $hasta=$_GET["hasta"];
  $fec_ini=date("Y-m-d", strtotime($_GET["desde"]));
  $fec_fin=date("Y-m-d", strtotime($_GET["hasta"]));
}else{
  $desde=date("Y-m-01", strtotime($_GET['fec']));
  $hasta=date("Y-m-d", strtotime($_GET['fec']));
  $fec_ini=date("Y-m-01", strtotime($_GET['fec']));
  $fec_fin=date("Y-m-d", strtotime($_GET['fec']));
}
?>
<!DOCTYPE html>
<html lang="en">
<?php
include("recursos_import.php");

$timezones = array(
  'America/Panama'=>'B/.', 'America/Lima'=>'S/.', 'America/Puerto_Rico'=>'$', 'America/Santo_Domingo'=>'$',
  'America/Santiago'=>'$', 'America/Montevideo'=>'$', 'America/Mexico_City'=>'$', 'America/La_Paz'=>'Bs.',   
  'America/Havana'=>'$', 'America/Guatemala'=>'Q', 'America/El_Salvador'=>'$', 'America/Costa_Rica'=>'₡',
  'America/Caracas'=>'Bs F', 'America/Bogota'=>'$', 'America/Sao_Paulo'=>'R$', 'America/New_York'=>'$', 
  'America/Managua'=>'C$', 'America/Tegucigalpa'=>'L', 'America/Guayaquil'=>'$'
  );

foreach($timezones as $valz => $wall){
  if($_SESSION['zonah']==$valz){
    $moneda=$wall;
  }
}
?>

<style>
.ex3 {
  /*background-color: lightblue;*/
  width: auto;
  height: 285px;
  z-index:  auto;
  overflow: auto;
}
.tarjetas1 a, a:link {
  color: #2CA8FF;
  text-decoration: none;
}
.tarjetas1 a:visited {
    color:#2CA8FF;
    text-decoration: none;
}
.tarjetas1 a:hover {
    color: #2CA8FF;
  text-decoration: none;
}
.tarjetas1 a:active {
color: #2CA8FF;
   text-decoration: none;
}

.tarjetas2 a, a:link {
  color: #000;
  text-decoration: none;
}
.tarjetas2 a:visited {
    color:#000;
    text-decoration: none;
}
.tarjetas2 a:hover {
    color: #000;
  text-decoration: none;
}
.tarjetas2 a:active {
color: #000;
   text-decoration: none;
}
/*quede aqui con lo de scroll que no se mueve*/
.snap-container {
  /*height: 100vh;*/
  overflow: auto;  
  scroll-snap-type: y mandatory;  
}

.snap-section {
  text-align: center;
  /*padding: 200px 300px 0 300px;*/
  /*scroll-snap-align: start;
  min-height: 20vh;  */
}
/*
.snap-section:nth-child(1) {
  background: #556270;
}

.snap-section:nth-child(2) {
  background: #4ecdc4;
}

.snap-section:nth-child(3) {
  background: #c7f464;
}

.snap-section:nth-child(4) {
  background: #ff6b6b;
}

.snap-section:nth-child(5) {
  background: #c44d58;
}*/

.snap-section h3 {
  font-family: 'Pacifico', cursive;
  font-size: 52px;
  color: white;
  margin-bottom: 30px;
}

.snap-section p {
  font-family: 'Arimo', sans-serif;
  color: white;
  font-size: 26px;
}

/*quede aqui con lo de scroll que no se mueve*/
</style>
<head>

<link href="calendario.css" rel="stylesheet" />
</head>

<body class=" sidebar-mini ">
    <div class="wrapper ">
        <!-- ini menu -->
        <?php include("menu_naranja.php");?>
        <!-- fin menu -->
    
        <div class="main-panel" id="main-panel">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-transparent  bg-primary  navbar-absolute">
                <div class="container-fluid">
                <div class="navbar-wrapper">
                    <div class="navbar-toggle">
                    <button type="button" class="navbar-toggler">
                        <span class="navbar-toggler-bar bar1"></span>
                        <span class="navbar-toggler-bar bar2"></span>
                        <span class="navbar-toggler-bar bar3"></span>
                    </button>
                    </div>
                    <a onClick="window.history.back();">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i>&nbsp;&nbsp;<p>Volver</p>   
                    </a>
                </div>
                </div>
            </nav>
            <!-- End Navbar -->
            <div class="panel-header">
                <div class="header text-center">
                <h2 class="title">Venta Mensual Sucursales</h2>
                <!-- <p class="category">Handcrafted by our friends from <a target="_blank" href="https://fullcalendar.io/">FullCalendar.io</a>. Please checkout their <a href="https://fullcalendar.io/docs/" target="_blank">full documentation</a>.</p> -->
                </div>
            </div>
        
            <div class="content">
                <div class="row">
                    <div class="col-12 text-right">
                        <a href='venta_mensual_suc_excel.php'><button type="button" name="button" class="btn btn-primary btn-round btn-sm"><i class="fas fa-cloud-download-alt" style='color:#FFFFFF;font-size:20px;' aria-hidden="true"></i></button></a>
                    </div>
                    <div class="col-md-12">
                        <div class="card">
                            <?php
                            $analic = $_SESSION['idanalitica'];
                            $fec_mes=date("m", strtotime($fec_selec));
                            $fec_anio=date("Y", strtotime($fec_selec));
                            
                            $sql1 = "SELECT month(CAST(Fecha As Date)) AS mes, SUM(monto) AS Monto, SUM(utilidad) AS Utilidad, sucursal, nom_sucursal FROM ANALITICA_".$analic.".GROUP_vw_ventas 
                            WHERE year(CAST(Fecha As Date)) = '$fec_anio' GROUP BY sucursal ORDER BY mes, sucursal ASC";
                            //echo "$sql1";
                            $sum_ventas=0;
                            $arr_suc=array();
                            $temp="";
                            $st="";
                            $result1 = $conn->query($sql1);
                            if($result1){
                                if($result1->num_rows > 0){
                                    
                                    while($row1 = $result1->fetch_assoc()) {
                                        //foreach($arr_val as $value){
                                            if($row1["nom_sucursal"]!=$temp){
                                                $st.="<td><b>".$row1["nom_sucursal"]."</b></td>";
                                                
                                                $temp=$row1["nom_sucursal"];
                                                array_push ($arr_suc, ['Suc'=>$row1["nom_sucursal"]]);
                                            }
                                            
                                            $sum_ventas+=$row1["Monto"]*1.00;
                                        //}
                                    }
                                }
                            }

                            $arr_val=array();
                            //foreach($arr_suc as $value){ 
                            $sql1 = "SELECT month(CAST(Fecha As Date)) AS mes, SUM(monto) AS Monto, SUM(utilidad) AS Utilidad, sucursal, nom_sucursal FROM ANALITICA_".$analic.".GROUP_vw_ventas 
                            WHERE year(CAST(Fecha As Date)) = '$fec_anio' GROUP BY sucursal, month(CAST(Fecha As Date)) ORDER BY mes, sucursal ASC";
                            //echo "$sql1 ";
                                $j=0;
                                $result1 = $conn->query($sql1);
                                if($result1){
                                    if($result1->num_rows >0){
                                        while($row1 = $result1->fetch_assoc()){
                                            array_push($arr_val, ['mes'=>$row1["mes"], 'Monto'=>$row1["Monto"], 'Suc'=>$row1["nom_sucursal"]]);                         
                                        }
                                    } 
                                }
                            //} // fin for

                            /**buscando meses y sucursales faltantes */
                            $meses = array("","Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");

                            for($k=1;$k<count($meses);$k++){
                                foreach($arr_suc as $value){
                                    //echo is_in_array($arr_val, 'Suc', $value['Suc'], 'mes', $k);
                                    if('yes'==is_in_array($arr_val, 'Suc', $value['Suc'], 'mes', $k)){

                                    }else{
                                        array_push($arr_val, ['mes'=>$k, 'Monto'=>0.00, 'Suc'=>$value['Suc']]);
                                    }
                                }
                            }

                            /**buscando meses y sucursales faltantes */ 
                            if($st!=''){     
                                echo "<div style='overflow-x:scroll;'>";        
                                echo "<table border='1'>";
                                echo "<tr><td><b>Empresa</b></td>$st </tr>";
                                foreach($meses as $m => $mm){
                                    if($m>0){
                                        echo "<tr><td>$meses[$m]</td>";
                                        $i=0;
                                        foreach($arr_suc as $value_suc){
                                            foreach($arr_val as $value){  
                                                if($value_suc['Suc']==$value["Suc"]){
                                                    $ventas=number_format($value["Monto"]*1.00,2);
                                                    $fec=$meses[$value["mes"]];
                                                    
                                                    if($mm==$fec){
                                                        if($ventas>0){
                                                            echo "<td><b style='color:#0C2340;'>$ventas</b></td>";
                                                        }else{
                                                        echo "<td>$ventas</td>"; 
                                                        }
                                                        
                                                    }
                                                }
                                            } 
                                        }
                                        echo "</tr>"; 
                                    }
                                }
                            }

					        $sql0 = "SELECT month(CAST(Fecha As Date)) AS mes, SUM(monto) AS Monto, SUM(utilidad) AS Utilidad, sucursal, nom_sucursal FROM ANALITICA_".$analic.".GROUP_vw_ventas 
					        WHERE year(CAST(Fecha As Date)) = '$fec_anio' GROUP BY sucursal";
                            //echo $sql0."";
					        $result0 = $conn->query($sql0);
					        $cad_venta="";
                            if($result0){
                                if($result0->num_rows > 0){
                                    while($row0 = $result0->fetch_assoc()) {
                                        $cad_venta.="<td><b>".number_format($row0["Monto"], 2)."</b></td>";
                                    }
                                }
                                echo "<tr><td><b>Total Anual $fec_anio</b></td>$cad_venta</tr>";
                                //echo "<tr><td></td>$cad_venta</tr>";
                                echo "</table>";
                            }
                            echo "</div>";    
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php include("footer.php");?>
        </div><!-- main-panel-->
    </div><!-- fin wrapper-->
  <!--   Core JS Files   -->
  <script src="assets/js/core/jquery.min.js"></script>
  <script src="assets/js/core/popper.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>
  <script src="assets/js/plugins/perfect-scrollbar.jquery.min.js"></script>
  <script src="assets/js/plugins/moment.min.js"></script>
  <!--  Plugin for Switches, full documentation here: http://www.jque.re/plugins/version3/bootstrap.switch/ -->
  <script src="assets/js/plugins/bootstrap-switch.js"></script>
  <!--  Plugin for Sweet Alert -->
  <script src="assets/js/plugins/sweetalert2.min.js"></script>
  <!-- Forms Validations Plugin -->
  <script src="assets/js/plugins/jquery.validate.min.js"></script>
  <!--  Plugin for the Wizard, full documentation here: https://github.com/VinceG/twitter-bootstrap-wizard -->
  <script src="assets/js/plugins/jquery.bootstrap-wizard.js"></script>
  <!--	Plugin for Select, full documentation here: http://silviomoreto.github.io/bootstrap-select -->
  <script src="assets/js/plugins/bootstrap-selectpicker.js"></script>
  <!--  Plugin for the DateTimePicker, full documentation here: https://eonasdan.github.io/bootstrap-datetimepicker/ -->
  <script src="assets/js/plugins/bootstrap-datetimepicker.js"></script>
  <!--  DataTables.net Plugin, full documentation here: https://datatables.net/    -->
  <script src="assets/js/plugins/jquery.dataTables.min.js"></script>
  <!--	Plugin for Tags, full documentation here: https://github.com/bootstrap-tagsinput/bootstrap-tagsinputs  -->
  <script src="assets/js/plugins/bootstrap-tagsinput.js"></script>
  <!-- Plugin for Fileupload, full documentation here: http://www.jasny.net/bootstrap/javascript/#fileinput -->
  <script src="assets/js/plugins/jasny-bootstrap.min.js"></script>
  <!--  Full Calendar Plugin, full documentation here: https://github.com/fullcalendar/fullcalendar    -->
  <script src="assets/js/plugins/fullcalendar.min.js"></script>
  <!-- Vector Map plugin, full documentation here: http://jvectormap.com/documentation/ -->
  <script src="assets/js/plugins/jquery-jvectormap.js"></script>
  <!--  Plugin for the Sliders, full documentation here: http://refreshless.com/nouislider/ -->
  <script src="assets/js/plugins/nouislider.min.js"></script>
  <!--  Google Maps Plugin    -->
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <!-- Chart JS -->
  <script src="assets/js/plugins/chartjs.min.js"></script>
  <!--  Notifications Plugin    -->
  <script src="assets/js/plugins/bootstrap-notify.js"></script>
  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="assets/js/now-ui-dashboard.min.js?v=1.6.0" type="text/javascript"></script><!-- Now Ui Dashboard DEMO methods, don't include it in your project! -->
  <script src="assets/demo/demo.js"></script>
  <script>
 /*   $(document).ready(function() {
      demo.initFullCalendar();
    });

    function mydata_calender(){
      //alert();
      var dat_cal=<?php echo $arr;?>;
      //alert(dat_cal);
      return dat_cal;
    }*/
  </script>
<?php

function is_in_array($array, $key, $key_value, $key2, $key_value2){
    $within_array = 'no';
    foreach($array as $k=>$v){
        if(($v[$key]==$key_value) && ($v[$key2]==$key_value2)){
            $within_array = 'yes';
            break;
        }
    }
    return $within_array;
}
?>
</body>

</html>