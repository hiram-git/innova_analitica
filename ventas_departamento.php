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
          <h2 class="title">Ventas Resumen General</h2>
          <!-- <p class="category">Handcrafted by our friends from <a target="_blank" href="https://fullcalendar.io/">FullCalendar.io</a>. Please checkout their <a href="https://fullcalendar.io/docs/" target="_blank">full documentation</a>.</p> -->
        </div>
      </div>
      
      <div class="content">
        
            <?php
                $sql1 = "SELECT DEPARTAMENTO, SUM(CANTIDADES) AS CANTIDADES, SUM(VENTAS) AS VENTAS, SUM(COSTOS) AS COSTOS, SUM(VENTAS-COSTOS) AS UTILIDAD from (select CAST(TRANSACCMAESTRO.FECEMISS As Date) as FECHA,
TRANSACCDETALLES.CODPRO AS CODIGO,INVENTARIO.DESCRIP1 AS DESCRIP,CONCAT(TRANSACCDETALLES.CODPRO,' - ', INVENTARIO.DESCRIP1) AS DESCRIPCION,
DEP.NOMBRE as DEPARTAMENTO,
GRU.NOMBRE AS GRUPO,
LIN.NOMBRE AS LINEA,
       sum((case when (TRANSACCMAESTRO.TIPTRAN = N'FAC') then 1
       else - 1 end * TRANSACCDETALLES.CANTIDAD)) as CANTIDADES,
       sum((case when (TRANSACCMAESTRO.TIPTRAN = N'FAC') then 1
       else - 1 end * TRANSACCDETALLES.TOTAL)) as VENTAS, case
       when (TRANSACCDETALLES.TIPINV = 0) then N'PRODUCTOS' else
       N'SERVICIOS' end as TIPO, sum((case when
       (TRANSACCMAESTRO.TIPTRAN = N'FAC') then 1 else - 1 end *
       TRANSACCDETALLES.MONTOCOS)) as COSTOS, sum((case when
       (TRANSACCMAESTRO.TIPTRAN = N'FAC') then 1 else - 1 end *
       (TRANSACCDETALLES.TOTAL -
       TRANSACCDETALLES.MONTOCOS))) as UTILIDAD ,INVENTARIOMARCAS.NOMBRE AS MARCA
  from ((TRANSACCMAESTRO TRANSACCMAESTRO
  inner join BASECLIENTESPROVEEDORES BASECLIENTESPROVEEDORES
       on ((BASECLIENTESPROVEEDORES.CODIGO = TRANSACCMAESTRO.CODIGO)
       and (BASECLIENTESPROVEEDORES.TIPREG = TRANSACCMAESTRO.TIPREG)))
  inner join TRANSACCDETALLES TRANSACCDETALLES
       on ((TRANSACCDETALLES.CONTROL = TRANSACCMAESTRO.CONTROL)
       and (TRANSACCDETALLES.TIPREG = TRANSACCMAESTRO.TIPREG)))

			 inner join INVENTARIODEPARTAMENTOS DEP ON DEP.CODIGO=TRANSACCDETALLES.CODIGODEP
			 left join INVENTARIOGRUPOS GRU ON GRU.GRUPOINV=TRANSACCDETALLES.GRUPOINV
			 left join INVENTARIOLINEAS LIN ON LIN.LINEAINV=TRANSACCDETALLES.LINEAOINV
INNER JOIN INVENTARIO ON INVENTARIO.CODPRO=TRANSACCDETALLES.CODPRO		 
	LEFT JOIN INVENTARIOMARCAS ON INVENTARIOMARCAS.CODMARCA=INVENTARIO.CODMARCA		 
 where (TRANSACCDETALLES.TIPREG = 1)
       and TRANSACCMAESTRO.TIPTRAN in (N'FAC', N'DEVxFAC')
	   AND TRANSACCMAESTRO.TIPODOC=0

  and CAST(TRANSACCMAESTRO.FECEMISS As Date) >= '$fec_ini' and
 CAST(TRANSACCMAESTRO.FECEMISS As Date) <= '$fec_fin'
   
group by 

DEP.NOMBRE,
GRU.NOMBRE,
LIN.NOMBRE ,
TRANSACCDETALLES.CODPRO, case when
       (TRANSACCDETALLES.TIPINV = 0) then N'PRODUCTOS' else
       N'SERVICIOS' end,
CAST(TRANSACCMAESTRO.FECEMISS As Date)
order by TRANSACCDETALLES.CODPRO,
 CAST(TRANSACCMAESTRO.FECEMISS As Date)) as a

GROUP BY DEPARTAMENTO ORDER BY VENTAS DESC";
//echo $sql1;
$sum_u_vendidas=0;
$sum_monto_ventas=0;
$sum_costo_util=0;
$sum_util_porcentaje=0;
$sum_costo=0;
$sum_util=0;
$a=array();
$b=array();
            $result1 = $conn->query("SELECT * FROM INVENTARIODEPARTAMENTOS");
            if ($result1->num_rows > 0) {
                while($row1 = $result1->fetch_assoc()) {
                    array_push($a, utf8_encode(strtoupper(trim($row1['NOMBRE']))));
                }
                //$sum_util_porcentaje=($sum_util*100)/$sum_costo_util;
            }
            //var_dump($a);
            $result1 = $conn->query($sql1);
            if ($result1->num_rows > 0) {
                while($row1 = $result1->fetch_assoc()) {
                    //$nom_dep=$row1['DEPARTAMENTO'];
                    $sum_u_vendidas+=$row1['CANTIDADES'];
                    $sum_monto_ventas+=$row1['VENTAS'];
                    $sum_costo_util+=$row1['COSTOS']+$row1['UTILIDAD'];
                    $sum_costo+=$row1['COSTOS'];
                    $sum_util+=$row1['UTILIDAD'];
                    array_push($b, utf8_encode(strtoupper(trim($row1['DEPARTAMENTO']))));
                    //echo "$sum_u_vendidas<br />";
                }
                $sum_util_porcentaje=($sum_util*100)/(($sum_costo_util>0) ? $sum_costo_util:1);
            } 
            //var_dump($b);
            
            $resultado_ar = array_diff($a, $b);
            $sinmovimiento_procentaje=round((count($resultado_ar)*100)/count($a), 2);
            $movimiento_procentaje=round((count($b)*100)/count($a), 2);
            //var_dump($resultado_ar);

            $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
            $mes_n=date('n', strtotime($desde))-1;
            $mes_desde=date('d', strtotime($desde))." ".$meses[$mes_n]." ".date('Y', strtotime($desde));

            $mes_n=date('n', strtotime($hasta))-1;
            $mes_hasta=date('d', strtotime($hasta))." ".$meses[$mes_n]." ".date('Y', strtotime($hasta));
            ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="GET">
                            <label for="birthday">Desde:</label>
                            <input type="date" id="desde" name="desde" >
                            
                            <label for="birthday">Hasta:</label>
                            <input type="date" id="hasta" name="hasta">
                            <input type="submit" id="ir" name="ir" value="Consultar >>" class="fc-today-button fc-button fc-button-primary">
                            <input type='hidden' id='fec' name='fec' value='<?php echo $fec_selec;?>'>
                            </form>
                            <br />
                            <h5 class="title">Resumen General - <small><?php echo $mes_desde;?> - <?php echo $mes_hasta?></small></h5>
                        </div>
                        <div class="card-body">
                            <div class="progress-container progress-info">
                                <!-- <span class="progress-badge">Unidades Vendidas Vs General</span><br /> -->
                                Ventas <strong style="font-size:18px;"><?php echo $moneda;?> <?php echo round($sum_monto_ventas, 2);?></strong> vs Costos <strong style="font-size:18px;"><?php echo $moneda;?> <?php echo round($sum_costo, 2);?></strong>
                                <div class="progress" style="height: 12px !important;">
                                <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo round($sum_util_porcentaje, 2);?>%;">
                                    <span class="progress-value">Utilidad <?php echo $moneda;?> <?php echo round($sum_util, 2);?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong style="font-size:18px;"><?php echo round($sum_util_porcentaje, 2);?>%</strong></span>
                                </div>
                                </div>
                            </div><br />
                            <div class="progress-container progress-info">
                                <!-- <span class="progress-badge">Unidades Vendidas Vs General</span><br /> -->
                                Departamentos <strong style="font-size:18px;"><?php echo count($b);?></strong> de <strong style="font-size:18px;"><?php echo count($a);?></strong>
                                <div class="progress" style="height: 12px !important;">
                                <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $movimiento_procentaje;?>%;">
                                    <span class="progress-value"><strong style="font-size:18px;"><?php echo $movimiento_procentaje;?>%</strong></span>
                                </div>
                                </div>
                            </div><br />
                            <?php 
                            echo "<b>$sum_u_vendidas</b><br />Unidades Vendidas<br /><br />";
                            echo "<b>$moneda $sum_monto_ventas</b><br />Total de Ventas<br />";
                            ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-user">
                    <div class="card-header">
                        <h5 class="title">Departamentos sin Movimientos</h5>
                    </div>
                    <div class="card-body">
                            <div class="progress-container progress-info">
                                <!-- <span class="progress-badge">Unidades Vendidas Vs General</span><br /> -->
                                <strong style="font-size:18px;"><?php echo count($resultado_ar);?></strong> de <strong style="font-size:18px;"><?php echo count($a);?></strong>
                                <div class="progress" style="height: 12px !important;">
                                <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $sinmovimiento_procentaje;?>%;">
                                    <span class="progress-value"><strong style="font-size:18px;"><?php echo $sinmovimiento_procentaje;?>%</strong></span>
                                </div>
                                </div>
                                <?php
                                echo "<div class='snap-container'>";
                                foreach($resultado_ar as $valor){
                                  echo "<div class='snap-section' style='background: #eeeeee;'>
                                  <i class='fas fa-check'></i> $valor";

                                  echo "</div>";
                                  //echo "<div class='ex3'>
                                  //echo "<div style='padding:20px 0px 20px 20px;border-bottom:1px solid rgba(222, 222, 222, 0.5);'>".$valor."</div>";
                                  //</div>
                                }
                                echo "</div>";
                                ?>
                            </div>
                    </div>
                </div>
            </div>
            <?php

            $result1 = $conn->query($sql1);
            if ($result1->num_rows > 0) {
                while($row1 = $result1->fetch_assoc()) {
                    $nom_dep=$row1['DEPARTAMENTO'];
                    $u_vendidas_porcentaje=($row1['CANTIDADES']*100)/$sum_u_vendidas;
                    $u_vendidas=$row1['CANTIDADES'];

                    $monto_ventas_porcentaje=($row1['VENTAS']*100)/$sum_monto_ventas;
                    $monto_ventas=$row1['VENTAS'];

                    $sum_monto_costo_util=(($row1['COSTOS']+$row1['UTILIDAD'])>0)? ($row1['COSTOS']+$row1['UTILIDAD']):1;
                    $costo=$row1['COSTOS'];
                    $util=$row1['UTILIDAD'];
                    $util_porcentaje=($row1['UTILIDAD']*100)/$sum_monto_costo_util;
            ?>
            
            <div class="col-lg-4 col-md-6">
                <div class="card card-stats">
                    <div class="card-body ">
                        
                        <div class="card-progress">
                            <strong><?php echo $nom_dep;?></strong><br />
                            <a class='tarjetas1' href='ventas_departamento_det.php?fec=<?php echo $fec_selec;?>&nom_dep=<?php echo $nom_dep;?>&desde=<?php echo $desde;?>&hasta=<?php echo $hasta;?>'> 
                            <div class="progress-container progress-info">
                                <span class="progress-badge">Unidades Vendidas Vs General</span><br />
                                <strong style="font-size:18px;"><?php echo round($u_vendidas, 2);?></strong> de <strong style="font-size:18px;"><?php echo $sum_u_vendidas;?></strong>
                                <div class="progress" style="height: 12px !important;">
                                <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo round($u_vendidas_porcentaje, 2);?>%;">
                                    <span class="progress-value"><strong style="font-size:18px;"><?php echo round($u_vendidas_porcentaje, 2);?>%</strong></span>
                                </div>
                                </div>
                            </div>
                            </a><br />
                            <a class='tarjetas2' href='ventas_departamento_det.php?fec=<?php echo $fec_selec;?>&nom_dep=<?php echo $nom_dep;?>&desde=<?php echo $desde;?>&hasta=<?php echo $hasta;?>'> 
                            <div class="progress-container">
                                <span class="progress-badge">Ventas Vs General</span><br />
                                <strong style="font-size:18px;"><?php echo $moneda;?> <?php echo round($monto_ventas, 2);?></strong> de <strong style="font-size:18px;"><?php echo $moneda;?> <?php echo $sum_monto_ventas;?></strong>
                                <div class="progress" style="height: 12px !important;">
                                <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo round($monto_ventas_porcentaje, 2);?>%;">
                                    <span class="progress-value"><strong style="font-size:18px;"><?php echo round($monto_ventas_porcentaje, 2);?>%</strong></span>
                                </div>
                                </div>
                            </div>
                            </a><br />
                            <div class="progress-container">
                                <span class="">Costo <?php echo $moneda;?> <strong><?php echo round($costo, 2);?></strong></span>&nbsp;&nbsp;<span class="">Utilidad <?php echo $moneda;?> <strong><?php echo round($util, 2);?></strong> <b style='color:#2c7aca;'><?php echo round($util_porcentaje, 2);?>%</b></span><br />
                            </div>
                        </div>
                        
                    </div> 
                </div>
            </div>
            
            <?php
               }
            }
            ?>
        </div>
      </div>
      <?php include("footer.php");?>
    </div>
  </div>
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
    $(document).ready(function() {
      demo.initFullCalendar();
    });
/*
    function mydata_calender(){
      //alert();
      var dat_cal=<?php echo $arr;?>;
      //alert(dat_cal);
      return dat_cal;
    }*/
  </script>
</body>

</html>