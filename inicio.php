<?php

include("permiso.php");
include("config/db.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
  
<?php
if(isset($_GET['fec'])){
  $fec_selec=$_GET['fec'];
}else{
  $fec_selec=date("d-m-Y");
}
//echo $fec_selec;
//$fec_selec=$_GET['fec'];
$fec_selec_inv=date("Y-m-d", strtotime($fec_selec)); 
include("recursos_import.php");
//echo $_SESSION["tipo_sucursal"]."kjkdjfkdjfkdjf";
if($_SESSION["tipo_sucursal"]=="Casa Matriz"){
  include("grafica_sql_matriz.php");
  include("grafica_js_matriz.php");
}else{
  include("grafica_sql.php");
  include("grafica_js.php");
}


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
@media screen and (max-width: 991px){
.navbar .dropdown-menu .dropdown-item:focus, .navbar .dropdown-menu .dropdown-item:hover {
  color: #888 !important;
}
}
</style>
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
            <!-- <a class="navbar-brand" href="#pablo">Dashboard</a> -->
            <?php
            //if($_SESSION["tipo_sucursal"]!="Casa Matriz"){
            ?>
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="GET">
                      <p><input type="date" name="fec" value='' class="form-control" style="color: #ccc;" placeholder="" onchange="window.location='inicio.php?fec='+this.value+''"> </p>   
                      <!-- <input type="submit" value="Ir"> -->
            </form>
            <?php
            //}
            ?>

          </div>
          <!-- <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
          </button> -->
          <div class="" id="navigation">
            <!-- <form>
              <div class="input-group no-border">
                <input type="text" value="" class="form-control" placeholder="Search...">
                <div class="input-group-append">
                  <div class="input-group-text">
                    <i class="now-ui-icons ui-1_zoom-bold"></i>
                  </div>
                </div>
              </div>
            </form>  
           
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="GET">
                      <p><input type="date" name="fec" value='' class="form-control" placeholder="" onchange="window.location='inicio.php?fec='+this.value+''"> </p>   
                      
                    </form>-->
                    
            <ul class="navbar-nav">
            <!--  <li class="nav-item">
                <a class="nav-link" href="#pablo">
                  <i class="now-ui-icons media-2_sound-wave"></i>
                  <p>
                    <span class="d-lg-none d-md-block">Stats</span>
                  </p>
                </a>
              </li>
          -->
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                  <i class="now-ui-icons location_world"></i>
                  <p>
                    <span class="d-lg-none d-md-block"></span>
                  </p>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink" style="position: absolute !important;background-color: white !important;margin: 0px 0rem !important;border: 1px solid #ccc;">
                  <!--<a class="dropdown-item" href="#">Action</a>
                  <a class="dropdown-item" href="#">Another action</a>
                  <a class="dropdown-item" href="#">Something else here</a>-->
                <?php
                  foreach($timezones as $valz => $wall){
                    /*if($_SESSION['zonah']==$valz){
                      $moneda=$wall;
                    }*/
                ?>
                    <a class='dropdown-item' href='#' onClick="pais('<?php echo $valz;?>');"><?php echo $valz;?></a>
                <?php
                  }
                ?>
                </div>
              </li>
              <!--
              <li class="nav-item">
                <a class="nav-link" href="#pablo">
                  <i class="now-ui-icons users_single-02"></i>
                  <p>
                    <span class="d-lg-none d-md-block">Account</span>
                  </p>
                </a>
              </li>-->
            </ul> 
          </div>
        </div> <!-- container-fluid -->
      </nav>
      <!-- End Navbar -->
      <div class="panel-header panel-header-lg">
        <canvas id="bigDashboardChart"></canvas>
      </div>
      <div class="content">
        <!--resumen venta-->
        <?php
        $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $meses_contract = array("Ene","Feb","Mar","Abr","May","Jun","Jul","Agost","Sept","Oct","Nov","Dic");
        if($_SESSION["tipo_sucursal"]=="Casa Matriz")
        {
          if(isset($_GET['nomsuc']))
          {
            $nomsuc=$_GET['nomsuc'];
            $newstr = str_replace('*', '&', $nomsuc);
            $sql1="SELECT * FROM GROUP_vw_ventas WHERE Fecha<='$fec_selec_inv' AND Nom_Sucursal='$newstr' ORDER BY Fecha DESC";
          }
          else
          {
            $sql1="SELECT * FROM GROUP_vw_ventas WHERE Fecha<='$fec_selec_inv' ORDER BY Fecha DESC";
            $sql_total_dia = "SELECT SUM(Monto) Monto, Fecha
                              FROM GROUP_vw_ventas 
                              WHERE Fecha <= '2024-07-06'
                              GROUP BY Fecha
                              ORDER BY Fecha DESC
                              limit 2;";

            $result_total_dia = $conn->query($sql_total_dia);
            
            if ($result_total_dia) {
                $key = 0;
                $array_total_fecha = array();
                $array_total_monto = array();
                while ($fila = $result_total_dia->fetch_assoc()) {
                    $array_total_fecha[$key] = $fila["Fecha"];
                    $array_total_monto[$key] = $fila["Monto"];
                    $key++;
                }
            }
            
          }      
        }else{
          $sql1="SELECT * FROM vw_ventas WHERE Fecha<='$fec_selec_inv' ORDER BY Fecha DESC";
        }
        //echo $sql1;exit;
        $result1 = $conn->query($sql1);
        //echo $fec_selec_inv;
        //SELECT * FROM `TRANSACCDETALLES` where TIPTRAN='FAC'
        $cant_prom_tot=0;
        $cant_prom_tot2=0;
        $monto_venta_mes1=0;
        $monto_venta_mes2=0;
        $monto_venta1=0;
        $monto_venta2=0;
        $fecha_venta1='';
        $fecha_venta2='';
        $fecha_venta_mes_label1='';
        $fecha_venta_mes_label2='';
        $porcentaje_monto_venta_mes='';
        $porcentaje_monto_venta_anual='';
        $porcentaje_monto_venta_dia='';
        $monto_venta_anual1=0;
        $monto_venta_anual2=0;
        $fecha_venta_anual_label1='';
        $fecha_venta_anual_label2='';
        $cad="";
        if($result1){
          if ($result1->num_rows > 0) {
              // output data of each row
              $kat=0;
              $monto_venta_mes1=0;$monto_venta_mes2=0;$monto_venta_anual1=0;$monto_venta_anual2=0;
              $data_chart_main = array(0,0,0,0,0,0,0,0,0,0,0,0,0);
              $array = array();
              while($row1 = $result1->fetch_assoc()) {
                  $kat++;
                  $date = date_create($row1["Fecha"]);
                  if($kat==1){
                    
                  $array[] = $row1;
                    $fecha_venta1=date_format($date, 'd-M-Y');
                    $fecha_venta1=date("d",strtotime(date_format($date, 'd-M-Y')))." ".$meses_contract[date("n", strtotime(date_format($date, 'd-M-Y')))-1]." ".date("Y",  strtotime(date_format($date, 'd-M-Y')));
                    $monto_venta1=$row1["Monto"];

                    /*fechas para extraer el monto mensual del ultimo mes*/
                    $fechaActual = date_format($date, 'Ymd');
                    $fechaInicial = date_format($date, 'Ym')."01";
                    $fecha_venta_mes_label1=date_format($date, 'M-Y');
                    $fecha_venta_mes_label1=$meses_contract[date("n", strtotime(date_format($date, 'd-M-Y')))-1]." ".date("Y",  strtotime(date_format($date, 'd-M-Y')));

                    /*fechas para extraer el monto mensual del mes anterior*/
                    $fechaActual_ = date_format($date, 'Ym01');
                    $fechaMesPasado = strtotime ('-1 month', strtotime($fechaActual_));
                    $fechaMesPasadoDate_fin=date("Ymt", strtotime("$fechaActual_ -1 month")); 
                    //$fechaMesPasadoDate_fin = date('Ymt', $fechaMesPasado);
                    //$fechaMesPasadoDate_ini = date('Ym01', $fechaMesPasado);
                    $fechaMesPasadoDate_ini=date("Ym01", strtotime("$fechaActual_ -1 month")); 
                    $fecha_venta_mes_label2=date('M-Y', $fechaMesPasado);
                    $fecha_venta_mes_label2=$meses_contract[date('n', $fechaMesPasado)-1]." ".date('Y', $fechaMesPasado);
                    //$temporal=$row1["Fecha"];

                    /*fechas para extraer el monto anual*/
                    //$fechaActual_ = date_format($date, 'Y-m-d');
                    $fechaAnioActual = date_format($date, 'Y1231');
                    $fechaAnioInicial = date_format($date, 'Y0101');
                    $fecha_venta_anual_label1=date_format($date, 'Y');

                    $fechaAnioPasado = strtotime ('-1 year', strtotime($fechaActual_));
                    $fechaAnioPasadoDate_fin = date('Y1231', $fechaAnioPasado);
                    $fechaAnioPasadoDate_ini = date('Y0101', $fechaAnioPasado);
                    $fecha_venta_anual_label2=date('Y', $fechaAnioPasado);

                  }else if($kat==2){
                    $fecha_venta2=date_format($date, 'd-M-Y');
                    $fecha_venta2=date("d",strtotime(date_format($date, 'd-M-Y')))." ".$meses_contract[date("n", strtotime(date_format($date, 'd-M-Y')))-1]." ".date("Y",  strtotime(date_format($date, 'd-M-Y')));
                    $monto_venta2=$row1["Monto"];
                  }

                  /*sumando ultimo mes*/
                  $fecha_venta_mes1=date_format($date, 'Ymd');
                  //echo "$fecha_venta_mes1>=$fechaInicial) && ($fecha_venta_mes1<=$fechaActual";
                  if(($fecha_venta_mes1>=$fechaInicial) && ($fecha_venta_mes1<=$fechaActual)){
                    $monto_venta_mes1+=$row1["Monto"];
                    //echo "($fecha_venta_mes1>=$fechaInicial) && ($fecha_venta_mes1<=$fechaActual) ---".$row1["Monto"]."<br />";
                    $cant_prom_tot++;
                  }

                  /*sumando mes anterior*/
                  if(($fecha_venta_mes1<=$fechaMesPasadoDate_fin) && ($fecha_venta_mes1>=$fechaMesPasadoDate_ini)){
                    //echo $row1["Fecha"]."<br />";
                    $monto_venta_mes2+=$row1["Monto"];

                    $cant_prom_tot2++;
                  }

                  /*sumando ultimo Anio*/
                  //$fecha_venta_mes1=date_format($date, 'Ymd');
                  if(($fecha_venta_mes1>=$fechaAnioInicial) && ($fecha_venta_mes1<=$fechaAnioActual)){
                    $monto_venta_anual1+=$row1["Monto"];
                  }

                  /*sumando anual anterior*/
                  if(($fecha_venta_mes1<=$fechaAnioPasadoDate_fin) && ($fecha_venta_mes1>=$fechaAnioPasadoDate_ini)){
                    $monto_venta_anual2+=$row1["Monto"];
                  }

                  /*acumulando los montos por mes*/
                  if($fecha_venta_anual_label1==date_format($date, 'Y')){
                    $data_chart_main[date_format($date, 'n')]=$row1["Monto"]+$data_chart_main[date_format($date, 'n')];
                  }

                  file_put_contents("1.txt", json_encode($row1));
              } // fin while


              

              if($monto_venta_anual2>0){
                $porcentaje_monto_venta_anual=number_format(($monto_venta_anual1/($monto_venta_anual2/100))-100, 2);
              }else{
                $porcentaje_monto_venta_anual="100";
              }
              
              if($monto_venta_mes2>0){
                $porcentaje_monto_venta_mes=number_format(($monto_venta_mes1/($monto_venta_mes2/100))-100, 2);
              }else{
                $porcentaje_monto_venta_mes="100";
              }
              
              if($monto_venta2>0){
                $porcentaje_monto_venta_dia=number_format(($monto_venta1/($monto_venta2/100))-100, 2);
              }else{
                $porcentaje_monto_venta_dia="100";
              }
              
              $sum_venta=$monto_venta1+$monto_venta2;

              $cad="";
              unset($data_chart_main[0]);
              foreach($data_chart_main as $valor_dat){
                $cad.=$valor_dat.",";
              }
              $cad = substr($cad, 0, -1);
          } // fin IF
        }// fin IF
        $promedio_fac=$monto_venta_mes1/($cant_prom_tot ?: 1);
        $promedio_fac2=$monto_venta_mes2/($cant_prom_tot ?: 1);

        if($promedio_fac2>0){
          $porcentaje_monto_venta_mes_fac=number_format(($promedio_fac/($promedio_fac2/100))-100, 2);
        }else{
          $porcentaje_monto_venta_mes_fac="100";
        }
        ?>
        <div class="row">
          <div class="col-md-12">
            <div class="card card-stats">
              <div class="card-body">
                <div class="row">
                  <!-- <div class="col-md-3">
                    <div class="statistics">
                      <div class="info">
                        <div class="icon icon-primary">
                          <i class="now-ui-icons ui-2_chat-round"></i>
                        </div>
                        <h3 class="info-title">859</h3>
                        <h6 class="stats-title">Messages</h6>
                      </div>
                    </div>
                  </div> -->
                  <div class="col-md-3">
                    <div class="statistics">
                      <div class="info">
                        <div class="icon icon-success">
                         <!--  <h5 class="info-title"><i class="fa fa-chevron-circle-up" aria-hidden="true"></i> 25%</h5>-->
                           <i class="now-ui-icons business_money-coins"></i><label class="info-title" style='font-size:25px !important;'><?php 
                           if($_SESSION["tipo_sucursal"] == "Casa Matriz"){
                            echo number_format(($array_total_monto[0]/$array_total_monto[1])-100, 2);
                          }else{
                            echo $porcentaje_monto_venta_dia;

                          }?>%</label> 
                        </div>
                        <h5 class="card-category">Ventas del día</h5>               
                        <h5 class="info-title"><small><?php echo $moneda;?> </small><strong>
                          <?php 
                          if($_SESSION["tipo_sucursal"] == "Casa Matriz"){
                            echo number_format($array_total_monto[0],2);
                          }else{
                            echo number_format($monto_venta1,2);

                          }
                        ?>
                          
                        </strong></h5>
                        <h5 class="stats-title"><small><?php 

                          if($_SESSION["tipo_sucursal"] == "Casa Matriz"){
                            echo $array_total_fecha[0];
                          }else{
                            echo $fecha_venta1;

                          }?></small></h5>        
                        <h5 class="info-title"> <small><?php echo $moneda;?> </small><strong><?php 
                          if($_SESSION["tipo_sucursal"] == "Casa Matriz"){
                            echo number_format($array_total_monto[1],2);
                          }else{
                            echo number_format($monto_venta2,2);

                          }?></strong></h5>
                        <h5 class="stats-title"><small><?php 

                          if($_SESSION["tipo_sucursal"] == "Casa Matriz"){
                            echo $array_total_fecha[1];
                          }else{
                            echo $fecha_venta2;

                          }?></small></h5>  
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="statistics">
                      <div class="info">
                        
                        <div class="icon icon-info">
                          <i class="now-ui-icons objects_spaceship"></i><label class="info-title" style='font-size:25px !important;'><?php echo $porcentaje_monto_venta_mes;?>%</label> 
                        </div>
                        <h5 class="card-category">Ventas del mes</h5>
                        <h5 class="info-title"><small><?php echo $moneda;?> </small><strong><?php echo number_format($monto_venta_mes1,2);?></strong></h5> 
                        <h5 class="stats-title"><small><?php echo $fecha_venta_mes_label1;?></small></h5>         
                        <h5 class="info-title"> <small><?php echo $moneda;?> </small><strong><?php echo number_format($monto_venta_mes2,2);?></strong></h5>
                        <h5 class="stats-title"><small><?php echo $fecha_venta_mes_label2;?></small></h5>  
                        <!-- <h3 class="info-title">562</h3>
                        <h6 class="stats-title">Customers</h6> -->
                        
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="statistics">
                      <div class="info">
                        
                        <div class="icon icon-warning">
                          <i class="now-ui-icons business_bulb-63"></i><label class="info-title" style='font-size:25px !important;'><?php echo $porcentaje_monto_venta_mes_fac;?>%</label> 
                        </div>
                        <h5 class="card-category">Factura Promedio del Mes</h5>
                        <h5 class="info-title"><small><?php echo $moneda;?> </small><strong><?php echo number_format($promedio_fac,2);?></strong></h5>
                        <h5 class="stats-title"><small><?php echo $fecha_venta_mes_label1;?></small></h5>          
                        <h5 class="info-title"> <small><?php echo $moneda;?> </small><strong><?php echo number_format($promedio_fac2,2);?></strong></h5>
                        <h5 class="stats-title"><small><?php echo $fecha_venta_mes_label2;?></small></h5>   
                        <!-- <h3 class="info-title">562</h3>
                        <h6 class="stats-title">Customers</h6> -->
                        
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="statistics">
                      <div class="info">
                        <div class="icon icon-danger">
                          <i class="now-ui-icons objects_planet"></i><label class="info-title" style='font-size:25px !important;'><?php echo $porcentaje_monto_venta_anual;?>%</label> 
                        </div>
                        <h5 class="card-category">Ventas Anual</h5>
                        <h5 class="info-title"><small><?php echo $moneda;?> </small><strong><?php echo number_format($monto_venta_anual1,2);?></strong></h5>
                        <h5 class="stats-title"><small><?php echo $fecha_venta_anual_label1;?></small></h5>            
                        <h5 class="info-title"> <small><?php echo $moneda;?> </small><strong><?php echo number_format($monto_venta_anual2,2);?></strong></h5>
                        <h5 class="stats-title"><small><?php echo $fecha_venta_anual_label2;?></small></h5>  
                        <!-- <h3 class="info-title">353</h3>
                        <h6 class="stats-title">Support Requests</h6> -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      <!-- datos de mas -->  
      <?php 
      if($_SESSION["tipo_sucursal"]!="Casa Matriz"){
      ?>

      <?php 
      if($_SESSION["tipo_usuario"]!="matriz"){
      ?>
      <div class="row">
          <div class="col-lg-4 col-md-6">
            <div class="card card-stats">
              <div class="card-body ">
                <?php 
                echo $meses[date("n", strtotime($fec_selec))-1]."-".date("Y",  strtotime($fec_selec));
                ?>
                <div class="card-progress">
                  <div class="progress-container">
                    <span class="progress-badge">Contado</span> <strong style="font-size:18px;"><?php echo $moneda;?> <?php echo number_format($data_money_varios['Contado'],2);?></strong>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $data_money_varios['porcentaje_contado'];?>%;">
                        <span class="progress-value"><?php echo $data_money_varios['porcentaje_contado'];?>%</span>
                      </div>
                    </div>
                  </div>
                  <div class="progress-container progress-success">
                    <span class="progress-badge">Credito</span> <strong style="font-size:18px;"><?php echo $moneda;?> <?php echo number_format($data_money_varios['Credito'],2);?></strong>
                    <div class="progress">
                      <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $data_money_varios['Credito'];?>%;">
                        <span class="progress-value"><?php echo $data_money_varios['porcentaje_credito'];?>%</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div> 
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card card-stats">
              <div class="card-body ">
              <?php 
                echo $meses[date("n", strtotime($fec_selec))-1]."-".date("Y",  strtotime($fec_selec));
                ?>
                <div class="card-progress">
                <div class="progress-container progress-info">
                    <span class="progress-badge">Productos</span>  <strong style="font-size:18px;"><?php echo $moneda;?> <?php echo number_format($data_money_varios['Productos'],2);?></strong>
                    <div class="progress">
                      <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $data_money_varios['porcentaje_prod'];?>%;">
                        <span class="progress-value"><?php echo $data_money_varios['porcentaje_prod'];?>%</span>
                      </div>
                    </div>
                  </div>
                  <div class="progress-container progress-warning">
                    <span class="progress-badge">Servicios</span>  <strong style="font-size:18px;"><?php echo $moneda;?> <?php echo number_format($data_money_varios['Servicios'],2);?></strong>
                    <div class="progress">
                      <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $data_money_varios['porcentaje_serv'];?>%;">
                        <span class="progress-value"><?php echo $data_money_varios['porcentaje_serv'];?>%</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div> 
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card card-stats">
              <div class="card-body ">
                <?php 
                echo $meses[date("n", strtotime($fec_selec))-1]."-".date("Y",  strtotime($fec_selec));
                ?>
                <div class="card-progress">
                  <div class="progress-container progress-danger">
                    <span class="progress-badge">Costo</span> <strong style="font-size:18px;"><?php echo $moneda;?> <?php echo number_format($data_money_varios['Costo'],2);?></strong>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $data_money_varios['porcentaje_costo'];?>%;">
                        <span class="progress-value"><?php echo $data_money_varios['porcentaje_costo'];?>%</span>
                      </div>
                    </div>
                  </div>
                  <div class="progress-container">
                    <span class="progress-badge">Utilidad</span> <strong style="font-size:18px;"><?php echo $moneda;?> <?php echo number_format($data_money_varios['Utilidad'],2);?></strong>
                    <div class="progress">
                      <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $data_money_varios['porcentaje_util'];?>%;">
                        <span class="progress-value"><?php echo $data_money_varios['porcentaje_util'];?>%</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div> 
            </div>
          </div>
      </div>
      <?php
      }
      }
      ?>
      <!-- datos de mas -->  

      <!-- integrando grafica -->
      <?php 
      if($_SESSION["tipo_sucursal"]!="Casa Matriz"){
      ?>

      <?php 
      if($_SESSION["tipo_usuario"]!="matriz"){
      ?>
      <div class="row">
        
        <div class="col-md-6 ml-auto mr-auto">
          <div class="card card-chart">
              <div class="card-header">
                <?php 
                $etiqueta="";
                if($bar_chart_data1==""){
                  $etiqueta="<label style='color:red;'>Sin Data</label>";
                }
                ?>
                <h5 class="card-category">Ventas x Vendedor <b><?php echo date("d",  strtotime($fec_selec))." ".$meses[date("n", strtotime($fec_selec))-1]." ".date("Y",  strtotime($fec_selec));?></b> </h5>
                <div id="barchart_vendedores" style='pointer-events: fill'></div>
              </div>
          </div>
        </div>
        <div class="col-md-6 ml-auto mr-auto">
            <div class="card card-chart">
              <div class="card-header">
              <?php 
                $etiqueta="";
                if($pie_chart_data==""){
                  $etiqueta="<label style='color:red;'>Sin Data</label>";
                }
                ?>
                <h5 class="card-category">Análisis de Vencimiento Hasta <b><?php echo date("d",  strtotime($fec_selec))." ".$meses[date("n", strtotime($fec_selec))-1]." ".date("Y",  strtotime($fec_selec));?></b> | Clientes <?php echo $etiqueta;?></h5>
                <h2 class="card-title"><?php echo number_format($monto_total,2);?></h2>
                <div id="piechart"></div>
              </div>
            </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 ml-auto mr-auto">
          <div class="card card-chart">
              <div class="card-header">
                <h5 class="card-category">Análisis de Vencimiento Hasta <b><?php echo date("d",  strtotime($fec_selec))." ".$meses[date("n", strtotime($fec_selec))-1]." ".date("Y",  strtotime($fec_selec));?></b> | Proveedores</h5>
                <h2 class="card-title"><?php echo number_format($monto_total2,2);?></h2>
                <div id="donutchart" ></div>
              </div>
          </div>
        </div>
        <div class="col-md-6 ml-auto mr-auto">
        </div><br /> 
      </div>

      <div class="row">
          <div class="col-md-12">
            <div class="card card-chart">
              <div class="card-header">
                <?php 
                $etiqueta="";
                if($column_chart_data1==""){
                  $etiqueta="<label style='color:red;'>Sin Data</label>";
                }
                ?>
                <h5 class="card-category">Top 10 Ventas Clientes <b><?php echo $meses[date("n", strtotime($fec_selec))-1]." ".date("Y",  strtotime($fec_selec));?></b> <?php echo $etiqueta;?></h5>   
                <div class="card-body">  
                    <div id="columnchart_values1" style='pointer-events: fill'></div>
                </div>
              </div>
            </div>
          </div>
      </div>
      <?php 
      }
      ?>
      <div class="row">
      <div class="col-md-6 ml-auto mr-auto">
          <div class="card card-chart">
              <div class="card-header">
                <?php 
                $etiqueta="";
                if($bar_chart_data1==""){
                  $etiqueta="<label style='color:red;'>Sin Data</label>";
                }
                ?>
                <h5 class="card-category">Top 10 Ventas Departamentos <b><?php echo $meses[date("n", strtotime($fec_selec))-1]." ".date("Y",  strtotime($fec_selec));?></b> <?php echo $etiqueta;?></h5>
                <div id="barchart_values1" ></div>
              </div>
          </div>
      </div>
      
      <div class="col-md-6 ml-auto mr-auto">
          <div class="card card-chart">
              <div class="card-header">
                <?php 
                $etiqueta="";
                if($bar_chart_data2==""){
                  $etiqueta="<label style='color:red;'>Sin Data</label>";
                }
                ?>
                <h5 class="card-category">Top 10 Ventas Productos <b><?php echo $meses[date("n", strtotime($fec_selec))-1]." ".date("Y",  strtotime($fec_selec));?></b>  <?php echo $etiqueta;?></h5>
                <div id="barchart_values2" ></div>
              </div>
          </div>
      </div>
      </div>

      <?php 
      if($_SESSION["tipo_usuario"]!="matriz"){
      ?>
      <div class="row">
      <div class="col-md-6 ml-auto mr-auto">
          <div class="card card-chart">
              <div class="card-header">
                <?php 
                $etiqueta="";
                if($bar_chart_data3==""){
                  $etiqueta="<label style='color:red;'>Sin Data</label>";
                }
                ?>
                <h5 class="card-category">Top 10 Cuentas por Cobrar Hasta <b><?php echo date("d",  strtotime($fec_selec))." ".$meses[date("n", strtotime($fec_selec))-1]." ".date("Y",  strtotime($fec_selec));?></b> <?php echo $etiqueta;?></h5>
                <div id="barchart_values3" style='pointer-events: fill'></div>
              </div>
          </div>
      </div>
      
      <div class="col-md-6 ml-auto mr-auto">
          <div class="card card-chart">
              <div class="card-header">
              <?php 
                $etiqueta="";
                if($bar_chart_data4==""){
                  $etiqueta="<label style='color:red;'>Sin Data</label>";
                }
                ?>
                <h5 class="card-category">Top 10 Cuentas por Pagar Hasta <b><?php echo date("d",  strtotime($fec_selec))." ".$meses[date("n", strtotime($fec_selec))-1]." ".date("Y",  strtotime($fec_selec));?></b> <?php echo $etiqueta;?></h5>
                <div id="barchart_values4" style='pointer-events: fill'></div>
              </div>
          </div>
      </div>
      </div>
      <?php
      }
      }
      ?>
      <?php
      if($_SESSION["tipo_sucursal"]=="Casa Matriz"){
      ?>
      <div class="row">
          <div class="col-md-12">
            <div class="card card-chart">
              <div class="card-header">
                <?php 
                $etiqueta="";
                if($column_chart_data2==""){
                  $etiqueta="<label style='color:red;'>Sin Data</label>";
                }
                ?>
                <h5 class="card-category">Ventas Por Sucursal - Mes Corriente <?php echo $etiqueta;?></h5>   
                <div class="card-body">  
                    <div id="columnchart_values6" style='pointer-events: fill'></div>
                </div>
              </div>
            </div>
          </div>
      </div>  
      <div class="row">
          <div class="col-md-12">
            <div class="card card-chart">
              <div class="card-header">
                <?php 
                $etiqueta="";
                if($column_chart_data7==""){
                  $etiqueta="<label style='color:red;'>Sin Data</label>";
                }else if(isset($_GET['nomsuc'])){
                  $etiqueta="<label style='color:red;'>".$_GET['nomsuc']."</label>";
                }
                ?>
                <h5 class="card-category">Ventas en los últimos 12 meses ampliado X sucursal<?php echo $etiqueta;?></h5>   
                <div class="card-body">  
                    <div id="columnchart_values7" style='pointer-events: fill;height:700px;'></div>
                </div>
              </div>
            </div>
          </div>
      </div>
      <?php
      }
      ?>
      <div class="row">
          <div class="col-md-12">
            <div class="card card-chart">
              <div class="card-header">
                <?php 
                $etiqueta="";
                if($column_chart_data==""){
                  $etiqueta="<label style='color:red;'>Sin Data</label>";
                }else if(isset($_GET['nomsuc'])){
                  $etiqueta="<label style='color:red;'>".$_GET['nomsuc']."</label>";
                }
                ?>
                <h5 class="card-category">Ventas y Utilidad en los últimos 12 meses <?php echo $etiqueta;?></h5>   
                <div class="card-body">  
                    <div id="columnchart_values5" style='pointer-events: fill'></div>
                </div>
              </div>
            </div>
          </div>
      </div>
      <div>
        <form class="form-inline" style="background-color:#fff;">
          <div class="form-group mx-sm-3">
              <label for="inputUser" class="sr-only">Usuario</label>
              <input type="text" class="form-control" id="inputUser" placeholder="Usuario">
          </div>
          <div class="form-group mx-sm-3">
              <label for="inputPass" class="sr-only">Contraseña</label>
              <input type="password" class="form-control" id="inputPass" placeholder="Contraseña">
          </div>
          <div class="form-group mx-sm-3">
              <label for="inputanalitic" class="sr-only">ID Analítica</label>
              <input type="text" class="form-control" id="inputanalitic" placeholder="Id Analítica">
          </div>
          <div class="form-group mx-sm-3">
              <!--<label for="inputanalitic" class="sr-only">Tipo Web</label>
               <input type="text" class="form-control" id="inputanalitic" placeholder="Id Analítica"> -->
               
                <select class="form-control" id="select_tipo">
                  <option></option>
                  <option value='Sucursal' >Sucursal</option>
                  <option value='Casa Matriz' >Casa Matriz</option>
                </select>
             

          </div>
          <div class="form-group mx-sm-3">
              <button type="button" class="btn btn-primary" onClick='registrar_analitic();'>Registrar</button>
              </div>
        </form>
        <div id='mensaje'></div>
      </div>
      <!-- integrando grafica -->
        <!-- <div class="row">
          <div class="col-lg-4 col-md-6">
            <div class="card card-chart">
              <div class="card-header">
                <h5 class="card-category">Active Users</h5>
                <h2 class="card-title">34,252</h2>
                <div class="dropdown">
                  <button type="button" class="btn btn-round btn-icon dropdown-toggle btn-outline-default no-caret" data-toggle="dropdown">
                    <i class="now-ui-icons loader_gear"></i>
                  </button>
                  <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <a class="dropdown-item" href="#">Something else here</a>
                    <a class="dropdown-item text-danger" href="#">Remove Data</a>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="chart-area">
                  <canvas id="activeUsers"></canvas>
                </div>
                <div class="table-responsive">
                  <table class="table">
                    <tbody>
                      <tr>
                        <td>
                          <div class="flag">
                            <img src="assets/img/US.png">
                          </div>
                        </td>
                        <td>USA</td>
                        <td class="text-right">
                          2.920
                        </td>
                        <td class="text-right">
                          53.23%
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="flag">
                            <img src="assets/img/DE.png">
                          </div>
                        </td>
                        <td>Germany</td>
                        <td class="text-right">
                          1.300
                        </td>
                        <td class="text-right">
                          20.43%
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="flag">
                            <img src="assets/img/AU.png">
                          </div>
                        </td>
                        <td>Australia</td>
                        <td class="text-right">
                          760
                        </td>
                        <td class="text-right">
                          10.35%
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="flag">
                            <img src="assets/img/GB.png">
                          </div>
                        </td>
                        <td>United Kingdom</td>
                        <td class="text-right">
                          690
                        </td>
                        <td class="text-right">
                          7.87%
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="flag">
                            <img src="assets/img/RO.png">
                          </div>
                        </td>
                        <td>Romania</td>
                        <td class="text-right">
                          600
                        </td>
                        <td class="text-right">
                          5.94%
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="flag">
                            <img src="assets/img/BR.png">
                          </div>
                        </td>
                        <td>Brasil</td>
                        <td class="text-right">
                          550
                        </td>
                        <td class="text-right">
                          4.34%
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="card-footer">
                <div class="stats">
                  <i class="now-ui-icons arrows-1_refresh-69"></i> Just Updated
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card card-chart">
              <div class="card-header">
                <h5 class="card-category">Summer Email Campaign</h5>
                <h2 class="card-title">55,300</h2>
                <div class="dropdown">
                  <button type="button" class="btn btn-round dropdown-toggle btn-outline-default btn-icon no-caret" data-toggle="dropdown">
                    <i class="now-ui-icons loader_gear"></i>
                  </button>
                  <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <a class="dropdown-item" href="#">Something else here</a>
                    <a class="dropdown-item text-danger" href="#">Remove Data</a>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="chart-area">
                  <canvas id="emailsCampaignChart"></canvas>
                </div>
                <div class="card-progress">
                  <div class="progress-container">
                    <span class="progress-badge">Delivery Rate</span>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 90%;">
                        <span class="progress-value">90%</span>
                      </div>
                    </div>
                  </div>
                  <div class="progress-container progress-success">
                    <span class="progress-badge">Open Rate</span>
                    <div class="progress">
                      <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                        <span class="progress-value">60%</span>
                      </div>
                    </div>
                  </div>
                  <div class="progress-container progress-info">
                    <span class="progress-badge">Click Rate</span>
                    <div class="progress">
                      <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 12%;">
                        <span class="progress-value">12%</span>
                      </div>
                    </div>
                  </div>
                  <div class="progress-container progress-warning">
                    <span class="progress-badge">Hard Bounce</span>
                    <div class="progress">
                      <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 5%;">
                        <span class="progress-value">5%</span>
                      </div>
                    </div>
                  </div>
                  <div class="progress-container progress-danger">
                    <span class="progress-badge">Spam Report</span>
                    <div class="progress">
                      <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 0.11%;">
                        <span class="progress-value">0.11%</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-footer">
                <div class="stats">
                  <i class="now-ui-icons arrows-1_refresh-69"></i> Just Updated
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card card-chart">
              <div class="card-header">
                <h5 class="card-category">Active Countries</h5>
                <h2 class="card-title">105</h2>
              </div>
              <div class="card-body">
                <div class="chart-area">
                  <canvas id="activeCountries"></canvas>
                </div>
                <div id="worldMap" class="map"></div>
              </div>
              <div class="card-footer">
                <div class="stats">
                  <i class="now-ui-icons ui-2_time-alarm"></i> Last 7 days
                </div>
              </div>
            </div>
          </div>
        </div> -->
        <!-- <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h4 class="card-title"> Best Selling Products</h4>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-shopping">
                    <thead class="">
                      <th class="text-center">
                      </th>
                      <th>
                        Product
                      </th>
                      <th>
                        Color
                      </th>
                      <th>
                        Size
                      </th>
                      <th class="text-right">
                        Price
                      </th>
                      <th class="text-right">
                        Qty
                      </th>
                      <th class="text-right">
                        Amount
                      </th>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          <div class="img-container">
                            <img src="assets/img/saint-laurent.jpg" alt="...">
                          </div>
                        </td>
                        <td class="td-name">
                          <a href="#jacket">Suede Biker Jacket</a>
                          <br /><small>by Saint Laurent</small>
                        </td>
                        <td>
                          Black
                        </td>
                        <td>
                          M
                        </td>
                        <td class="td-number">
                          <small>€</small>3,390
                        </td>
                        <td class="td-number">
                          1
                        </td>
                        <td class="td-number">
                          <small>€</small>549
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="img-container">
                            <img src="assets/img/balmain.jpg" alt="...">
                          </div>
                        </td>
                        <td class="td-name">
                          <a href="#pants">Jersey T-Shirt</a>
                          <br /><small>by Balmain</small>
                        </td>
                        <td>
                          Black
                        </td>
                        <td>
                          M
                        </td>
                        <td class="td-number">
                          <small>€</small>499
                        </td>
                        <td class="td-number">
                          2
                        </td>
                        <td class="td-number">
                          <small>€</small>998
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="img-container">
                            <img src="assets/img/prada.jpg" alt="...">
                          </div>
                        </td>
                        <td class="td-name">
                          <a href="#nothing">Slim-Fit Swim Short</a>
                          <br /><small>by Prada</small>
                        </td>
                        <td>
                          Red
                        </td>
                        <td>
                          M
                        </td>
                        <td class="td-number">
                          <small>€</small>200
                        </td>
                        <td class="td-number">
                          1
                        </td>
                        <td class="td-number">
                          <small>€</small>799
                        </td>
                      </tr>
                      <tr>
                        <td colspan="5">
                        </td>
                        <td class="td-total">
                          Total
                        </td>
                        <td class="td-price">
                          <small>€</small>2,346
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div> -->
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
  <!--  Plugin for Select, full documentation here: http://silviomoreto.github.io/bootstrap-select -->
  <script src="assets/js/plugins/bootstrap-selectpicker.js"></script>
  <!--  Plugin for the DateTimePicker, full documentation here: https://eonasdan.github.io/bootstrap-datetimepicker/ -->
  <script src="assets/js/plugins/bootstrap-datetimepicker.js"></script>
  <!--  DataTables.net Plugin, full documentation here: https://datatables.net/    -->
  <script src="assets/js/plugins/jquery.dataTables.min.js"></script>
  <!--  Plugin for Tags, full documentation here: https://github.com/bootstrap-tagsinput/bootstrap-tagsinputs  -->
  <script src="assets/js/plugins/bootstrap-tagsinput.js"></script>
  <!-- Plugin for Fileupload, full documentation here: http://www.jasny.net/bootstrap/javascript/#fileinput -->
  <script src="assets/js/plugins/jasny-bootstrap.min.js"></script>
  <!--  Full Calendar Plugin, full documentation here: https://github.com/fullcalendar/fullcalendar    -->
  <script src="assets/js/plugins/fullcalendar.min.js"></script>
  <!-- Vector Map plugin, full documentation here: http://jvectormap.com/documentation/ -->
  <script src="assets/js/plugins/jquery-jvectormap.js"></script>
  <!--  Plugin for the Sliders, full documentation here: http://refreshless.com/nouislider/ -->
  <script src="assets/js/plugins/nouislider.min.js"></script>
  <!--  Google Maps Plugin    
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>-->
  <!-- Chart JS -->
  <script src="assets/js/plugins/chartjs.min.js"></script>
  <!--  Notifications Plugin    -->
  <script src="assets/js/plugins/bootstrap-notify.js"></script>
  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="assets/js/now-ui-dashboard.min.js?v=1.6.0" type="text/javascript"></script><!-- Now Ui Dashboard DEMO methods, don't include it in your project! -->
  <script src="assets/demo/demo.js"></script>
  <script>
    $(document).ready(function() {
      // Javascript method's body can be found in assets/js/demos.js
      demo.initDashboardPageCharts();

      demo.initVectorMap();

    });

    function mydata(){
      var dat="<?php echo $cad;?>";
      return dat;
    }

    function pais(pais){
      //alert(pais);
      var xhttp = new XMLHttpRequest();
      xhttp.onreadystatechange = function() {
          if (this.readyState == 4 && this.status == 200) {
                //alert(this.responseText);
                //var fu=this.responseText.trim();
                window.location.reload(true);
          }
      };
      xhttp.open("GET", "validar_pais.php?pais="+pais, true);
      xhttp.send();
    }
    function registrar_analitic(){
      txt_log_name=document.getElementById("inputUser").value;
      txt_log_pass=document.getElementById("inputPass").value;
      txt_log_analitic=document.getElementById("inputanalitic").value;
      select_tipo=document.getElementById("select_tipo").value;
      //ida = document.getElementById("ida").value;
      valores = document.getElementById("ida").value;
      const myArr = valores.split("|");
      ida=myArr[0];
      nomid=myArr[1];
      //txt_log_suc=document.getElementById("inputSuc").value;
      txt_log_name=txt_log_name.trim();
      txt_log_pass=txt_log_pass.trim();
      txt_log_analitic=txt_log_analitic.trim();
      //txt_log_suc=txt_log_suc.trim();
      //alert(txt_log_analitic);
      const mensaje = document.getElementById("mensaje");
      var xhttp = new XMLHttpRequest();
      xhttp.onreadystatechange = function() {
          if (this.readyState == 4 && this.status == 200) {
                //alert(this.responseText);
                var fu=this.responseText.trim();
                const myArr=fu.split('|');
                if(myArr[0]=='1'){
                  //$("#myModal").modal('hide');
                  if(select_tipo=='Casa Matriz'){
                    window.location="cerrar_session.php";
                  }else{
                    location.reload();
                  }
                  //mensaje.innerHTML = 'Sucursal asignado!';
                }else if(myArr[0]=='0'){
                  mensaje.innerHTML = myArr[1];
                } 
          }
      };
      xhttp.open("GET", "validar_analitic.php?inputusuario="+txt_log_name+"&inputPassword="+txt_log_pass+"&inputanalitic="+txt_log_analitic+"&ida="+ida+"&nomid="+nomid+"&tipo="+select_tipo, true);
      xhttp.send();
    }
  </script>
</body>
</html>
<?php
//}
?>
