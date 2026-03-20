<?php
include("permiso.php");
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
<?php
include("recursos_import.php");

?>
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
            <a class="navbar-brand" href="#pablo">Calendar</a>
          </div>
          <!--<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
          </button>
          <div class="collapse navbar-collapse justify-content-end" id="navigation">
            <form>
              <div class="input-group no-border">
                <input type="text" value="" class="form-control" placeholder="Search...">
                <div class="input-group-append">
                  <div class="input-group-text">
                    <i class="now-ui-icons ui-1_zoom-bold"></i>
                  </div>
                </div>
              </div>
            </form>
             <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link" href="#pablo">
                  <i class="now-ui-icons media-2_sound-wave"></i>
                  <p>
                    <span class="d-lg-none d-md-block">Stats</span>
                  </p>
                </a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="now-ui-icons location_world"></i>
                  <p>
                    <span class="d-lg-none d-md-block">Some Actions</span>
                  </p>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                  <a class="dropdown-item" href="#">Action</a>
                  <a class="dropdown-item" href="#">Another action</a>
                  <a class="dropdown-item" href="#">Something else here</a>
                </div>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#pablo">
                  <i class="now-ui-icons users_single-02"></i>
                  <p>
                    <span class="d-lg-none d-md-block">Account</span>
                  </p>
                </a>
              </li>
            </ul> 
          </div>-->
        </div>
      </nav>
      <!-- End Navbar -->
      <div class="panel-header">
        <div class="header text-center">
          <h2 class="title">Calendario Ventas</h2>
          <!-- <p class="category">Handcrafted by our friends from <a target="_blank" href="https://fullcalendar.io/">FullCalendar.io</a>. Please checkout their <a href="https://fullcalendar.io/docs/" target="_blank">full documentation</a>.</p> -->
        </div>
      </div>
      <div class="content">
        <div class="row">
          <div class="col-md-10 ml-auto mr-auto">
            <div class="card card-calendar">
              <div class="card-body ">
                <?php 
                if($_GET['mes']=='-1'){
                  $fechaMesPasado = strtotime ('-1 month', strtotime($_GET['fecha']));
                  $mes_actual_ini = date('Ym', $fechaMesPasado)."01";

                  $fechac = new DateTime($mes_actual_ini);
                  $fechac->modify('last day of this month');
                  $mes_actual_fin=$fechac->format('Ymd'); // imprime por ejemplo: 31/12/2012
                  //$mes_actual_fin = date('Ymd', $fechaMesPasado);
                }else if($_GET['mes']=='1'){
                  $fechaMesPasado = strtotime ('+1 month', strtotime($_GET['fecha']));
                  $mes_actual_ini = date('Ym', $fechaMesPasado)."01";

                  $fechac = new DateTime($mes_actual_ini);
                  $fechac->modify('last day of this month');
                  $mes_actual_fin=$fechac->format('Ymd'); // imprime por ejemplo: 31/12/2012
                  //$mes_actual_fin = date('Ymd', $fechaMesPasado);
                }else{
                  $mes_actual_ini=date("Ym")."01";
                  $mes_actual_fin=date("Ymd");
                }
                
                /*if(){

                }*/
                ?>
                <p>
                  <a href="calendario_demo.php?mes=-1&fecha=<?php echo $mes_actual_ini;?>"><button id='prev' class="fc-today-button fc-button fc-button-primary">Anterior</button></a>
                  <a href='calendario_demo.php?mes=1&fecha=<?php echo $mes_actual_ini;?>'><button id='next' class="fc-today-button fc-button fc-button-primary">Próximo</button></a>
                  <a href='calendario_demo.php?mes=0&fecha=<?php echo $mes_actual_ini;?>'><button id='today' class="fc-today-button fc-button fc-button-primary">Today</button></a>
                </p> 
                <?php
                include 'calendario_data.php';
                $calendar = new Calendar($mes_actual_ini);
                //$calendar->add_event('Birthday', '2021-02-03', 1, 'green');
                //$calendar->add_event('Doctors', '2021-02-04', 1, 'red');
                //$calendar->add_event('Holiday', '2021-02-16', 7);
                                
                // extrayendo data para la grafica top 10 venta clientes
                $sql1 = "SELECT DATE_ADD('1900-01-01',INTERVAL (TRANSACCMAESTRO.FECEMIS - 36163) DAY) as Fecha,sum((case when
          (TRANSACCMAESTRO.TIPTRAN = N'FAC') then
          1 else - 1 end *
          TRANSACCMAESTRO.MONTOSUB)) as 'Ventas',
         
          sum((case when
          (TRANSACCMAESTRO.TIPTRAN = N'FAC') then
          1 else - 1 end *
          (TRANSACCMAESTRO.MONTOSUB -
          TRANSACCMAESTRO.MONTOCOS))) as Utilidad,
   
           sum(case when
          (TRANSACCMAESTRO.TIPTRAN = N'FAC') then
          1 else 0 end) as Facturas, sum(case when
          (TRANSACCMAESTRO.TIPTRAN = N'DEVxFAC')
          then 1 else 0 end) as Devoluciones from TRANSACCMAESTRO where ((TRANSACCMAESTRO.TIPTRAN = N'FAC')
          or (TRANSACCMAESTRO.TIPTRAN = N'DEVxFAC'))
          and (TRANSACCMAESTRO.TIPREG = 1)
          and (TRANSACCMAESTRO.TIPODOC = N'0')
                
                GROUP BY  DATE_ADD('1900-01-01',INTERVAL (TRANSACCMAESTRO.FECEMIS -
          36163) DAY)";
                $result1 = $conn->query($sql1);
                //$monto_total2=0;
                //$colors=array('#04B4AE','#01A9DB','#4971D0','#966ACC','#C960BD','#FA8258','#FEAC18','#F8D265','#FBE399','#6E6E6E');
                if ($result1->num_rows > 0) {
                    // output data of each row
                    $i=0;
                    $data_calender="";
                    $arr=array();
                    $sum_ventas=0;
                    $sum_util=0;
                    //$column_chart_data1 = array();
                    while($row1 = $result1->fetch_assoc()) {
                        //$date_ = date_create($row1["Fecha"]);
                        //$fec_ = date_format($date_, 'M-Y');
                        //$column_chart_data1[] = array($row1["Cliente"],(double)$row1["Monto"],(double)$row1["Monto"], $colors[$i]);
                        //['2012',  900,'900',      390, '390'],
                        //$mes_actual_ini=date("Ym")."01";
                        //$mes_actual_fin=date("Ymd");
                        $date = date_create($row1["Fecha"]);
                        $fec_format=date_format($date, 'Ymd');
                        //$fec_format=$row1["Fecha"];

                        $ventas=number_format($row1["Ventas"],2);
                        $util=number_format($row1["Utilidad"],2);
                        if(($fec_format>=$mes_actual_ini) AND ($fec_format<=$mes_actual_fin)){
                          $sum_ventas+=$row1["Ventas"];
                          $sum_util+=$row1["Utilidad"];
                          //echo "($fec_format>=$mes_actual_ini) ||| $sum_util  ||| ($fec_format<=$mes_actual_fin)<br />";
                        }
                        
                        $fec=$row1["Fecha"];
                        $calendar->add_event("$ventas", "$fec", 1, 'green');
                        $calendar->add_event("$util", "$fec", 1, 'blue');
                        //array_push($arr,array("title" => "V= $ventas", "start" => "$fec", "className" => "event-default"));
                        //array_push($arr,array("title" => "U= $util", "start" => "$fec", "className" => "event-azure"));
                        //$data_calender= {"title": "Ventas:524.990","start":"2021-07-14","allDay": "true","className": "event-red"},{"title": "Utilidad:467.140","start": "2021-07-14 00:00:00","allDay": "true","className": "event-azure"};
                        //$data_calender='{"title": "Ventas:".$row1["Ventas"].",start: new Date('".$row1["Fecha"]." 00:00:00'),allDay: true,className: 'event-red'},{title: 'Utilidad:".$row1["Utilidad"]."',start: new Date('".$row1["Fecha"]." 00:00:00'),allDay: true,className: 'event-azure'},';
                        $i++;
                    }  

                    $calendar->add_event_tot(number_format($sum_ventas, 2), "Ventas", '#888');
                    $calendar->add_event_tot(number_format($sum_util, 2), "Utilidad", '#518fce');

                    //$column_chart_data1 = json_encode($column_chart_data1); 
                    //$arr = json_encode($arr);
                    //$data_calender = "[".substr($data_calender, 0, -1)."]";
                    //$data_calender = json_encode($data_calender);
                    //echo $arr;
                }
                //$column_chart_data1 = substr($column_chart_data1, 0, -1);
                //$column_chart_data1 = substr($column_chart_data1, 1);
                //echo($column_chart_data);  
                //echo $mes_actual_fin;
                ?>
                <!-- <i class="fa fa-circle" aria-hidden="true" style='color:#888888;font-size:25px;'></i> Ventas <strong style='font-size:20px;'><?php echo number_format($sum_ventas, 2);?></strong>
                <i class="fa fa-circle" aria-hidden="true" style='color:#2CA8FF;font-size:25px;'></i> Utilidad <strong style='font-size:20px;'><?php echo number_format($sum_util, 2);?></strong> -->
                <div id="fullCalendar3">



                  <!-- <div class="content home"> -->
                    <?php echo $calendar;?>
                  <!-- </div> -->
                </div>
              </div><!-- fin de body -->
            </div>
          </div>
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