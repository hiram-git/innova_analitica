<?php
include("permiso.php");
include("config/db.php");
$nom_dep=$_GET['nom_dep'];
?>
<!DOCTYPE html>
<html lang="en">
<?php
include("recursos_import.php");

?>

<style>
.ex3 {
  /*background-color: lightblue;*/
  width: auto;
  height: 205px;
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
    
}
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
          <h2 class="title">Ventas Resumen General<br /><?php echo $nom_dep;?></h2>
          <!-- <p class="category">Handcrafted by our friends from <a target="_blank" href="https://fullcalendar.io/">FullCalendar.io</a>. Please checkout their <a href="https://fullcalendar.io/docs/" target="_blank">full documentation</a>.</p> -->
        </div>
      </div>
      <div class="content">
        
            <?php
            
                $sql1 = "SELECT DEPARTAMENTO, DESCRIP, SUM(CANTIDADES) AS CANTIDADES, SUM(VENTAS) AS VENTAS, SUM(COSTOS) AS COSTOS, SUM(VENTAS-COSTOS) AS UTILIDAD from (select CAST(TRANSACCMAESTRO.FECEMISS As Date) as FECHA,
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

  and month(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = MONTH(NOW()) and
 year(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = YEAR(NOW())
   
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

GROUP BY DESCRIP ORDER BY VENTAS DESC";
//echo $sql1;
$sum_u_vendidas=0;
$sum_monto_ventas=0;
$sum_costo_util=0;
$sum_costo=0;
$sum_util=0;
//$a=array();
//$b=array();
            
            $result1 = $conn->query($sql1);
            if ($result1->num_rows > 0) {
                while($row1 = $result1->fetch_assoc()) {
                    //$nom_dep=$row1['DEPARTAMENTO'];
                    //echo $row1['DESCRIP']."==$nom_dep<br />";
                    if(trim($row1['DEPARTAMENTO'])==trim($nom_dep)){
                        $sum_u_vendidas+=$row1['CANTIDADES'];
                        $sum_monto_ventas+=$row1['VENTAS'];
                        $sum_costo_util+=$row1['COSTOS']+$row1['UTILIDAD'];
                        $sum_costo+=$row1['COSTOS'];
                        $sum_util+=$row1['UTILIDAD'];
                        //array_push($b, utf8_encode(strtoupper(trim($row1['DEPARTAMENTO']))));
                    }
                    //echo "$sum_u_vendidas<br />";
                }
                if($sum_util>0){
                    $sum_util_porcentaje=($sum_util*100)/$sum_costo_util;
                }else{
                    $sum_util_porcentaje=0;
                }
               
            } 
            //var_dump($b);
            
            ?>
            <div class="row">
            <?php

            $result1 = $conn->query($sql1);
            if ($result1->num_rows > 0) {
                while($row1 = $result1->fetch_assoc()) {
                    //echo $row1['DEPARTAMENTO']."==$nom_dep<br />";
                    if(trim($row1['DEPARTAMENTO'])==trim($nom_dep)){
                        $nom_prod=utf8_encode($row1['DESCRIP']);
                        //echo $nom_prod."<br />";
                        $u_vendidas_porcentaje=($row1['CANTIDADES']*100)/$sum_u_vendidas;
                        $u_vendidas=$row1['CANTIDADES'];

                        $monto_ventas_porcentaje=($row1['VENTAS']*100)/$sum_monto_ventas;
                        $monto_ventas=$row1['VENTAS'];

                        $sum_monto_costo_util=$row1['COSTOS']+$row1['UTILIDAD'];
                        $costo=$row1['COSTOS'];
                        $util=$row1['UTILIDAD'];
                        $util_porcentaje=($row1['UTILIDAD']*100)/$sum_monto_costo_util;
            ?>
            
            <div class="col-lg-4 col-md-6">
                <div class="card card-stats">
                    <div class="card-body ">
                        
                        <div class="card-progress">
                            <strong><?php echo $nom_prod;?></strong><br />
                            
                            <div class="progress-container progress-info">
                                <span class="progress-badge">Unidades Vendidas Vs General</span><br />
                                <strong style="font-size:18px;"><?php echo round($u_vendidas, 2);?></strong> de <strong style="font-size:18px;"><?php echo $sum_u_vendidas;?></strong>
                                <div class="progress" style="height: 12px !important;">
                                <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo round($u_vendidas_porcentaje, 2);?>%;">
                                    <span class="progress-value"><strong style="font-size:18px;"><?php echo round($u_vendidas_porcentaje, 2);?>%</strong></span>
                                </div>
                                </div>
                            </div>
                            <br />
                            
                            <div class="progress-container">
                                <span class="progress-badge">Ventas Vs General</span><br />
                                <strong style="font-size:18px;">$<?php echo round($monto_ventas, 2);?></strong> de <strong style="font-size:18px;">$<?php echo $sum_monto_ventas;?></strong>
                                <div class="progress" style="height: 12px !important;">
                                <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo round($monto_ventas_porcentaje, 2);?>%;">
                                    <span class="progress-value"><strong style="font-size:18px;"><?php echo round($monto_ventas_porcentaje, 2);?>%</strong></span>
                                </div>
                                </div>
                            </div>
                            <br />
                            <div class="progress-container">
                                <span class="">Costo $<strong><?php echo round($costo, 2);?></strong></span>&nbsp;&nbsp;<span class="">Utilidad $<strong><?php echo round($util, 2);?></strong> <b style='color:#2c7aca;'><?php echo round($util_porcentaje, 2);?>%</b></span><br />
                            </div>
                        </div>
                        
                    </div> 
                </div>
            </div>
            
            <?php
                    }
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