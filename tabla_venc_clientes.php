<?php
include("permiso.php");
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
<?php
include("recursos_import.php");
$filtro=$_GET['filtro'];
?>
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
            <a class="navbar-brand" href="#pablo">Análisis de Vencimiento</a>
          </div>
          <!--<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
          </button>
           <div class="collapse navbar-collapse justify-content-end" id="navigation">
            <form>
              <div class="input-group no-border">
                <input type="text" value="" class="form-control" placeholder="Buscar...">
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
          </div> -->
        </div>
      </nav>
      <!-- End Navbar -->
      <div class="panel-header">
      </div>
      <div class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h4 class="card-title"><?php echo "Análisis de Vencimiento clientes ".$filtro;?></h4>
              </div>
              <div class="card-body">
                <div class="toolbar">
                  <!--        Here you can write extra buttons/actions for the toolbar              -->
                </div>
                <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                  <thead>
                    <tr>        
                      <th>Cliente</th>
                      <th>Código</th>
                      <th>Detalle</th>
                      <th>Vencimiento</th>
                      <th>Saldo</th>
                      <!-- <th class="disabled-sorting text-right">Actions</th> -->
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>                    
                      <th>Cliente</th>
                      <th>Código</th>
                      <th>Detalle</th>
                      <th>Vencimiento</th>
                      <th>Saldo</th>
                      <!-- <th class="disabled-sorting text-right">Actions</th> -->
                    </tr>
                  </tfoot>
                  <tbody>
                    <?php
                    $sql1="SELECT * FROM (SELECT *, CASE WHEN DIAS <=0 THEN SALDO ELSE 0 END  AS PORVENCER,
                    CASE WHEN (DIAS >=1 and DIAS <=30) THEN SALDO ELSE 0 END  AS MONTO30,
                    CASE WHEN (DIAS >=31 and DIAS <=60) THEN SALDO ELSE 0 END  AS MONTO60,
                    CASE WHEN (DIAS >=61 and DIAS <=90) THEN SALDO ELSE 0 END  AS MONTO90,
                    CASE WHEN (DIAS >=91) THEN SALDO ELSE 0 END  AS MONTO91MAS,
                    CASE 
                        WHEN (DIAS <=0) THEN 'POR VENCER'
                        WHEN (DIAS >=1 and DIAS <=30) THEN ' De 0 a 30'
                        WHEN (DIAS >=31 and DIAS <=60) THEN 'De 31 a 60'
                        WHEN (DIAS >=61 and DIAS <=90) THEN 'De 61 a 90'
                        WHEN (DIAS >=91) THEN 'MAS DE 90' END
                    AS DIASVENCE
                    
                    
                    from (select TRANSACCMAESTRO.TIPTRAN AS TRAN,CAST(TRANSACCMAESTRO.FECEMISS As Date)  as FECHA, TRANSACCMAESTRO.CODVEN,
                           TRANSACCMAESTRO.DESCRIP1 as DETALLE, TRANSACCMAESTRO.MONTOTOT AS MONTO,
                           TRANSACCMAESTRO.MONTOSAL AS SALDO,
                           BASECLIENTESPROVEEDORES.NOMBRE AS CLIENTE,
                           BASECLIENTESPROVEEDORES.LIMITECRE,
                           TRANSACCMAESTRO.NUMREF AS DOCUMENTO, TRANSACCMAESTRO.CODIGO,
                          CAST(TRANSACCMAESTRO.FECEMISS As Date)  as FechaEmi, CAST(TRANSACCMAESTRO.FECVENCS As Date)  as VENCIMIENTO, 
                        sum(case
                           when TRANSACCMAESTRO_1.TIPTRAN in (N'PAGxFAC', N'PAGxGIRO',
                           N'N/CxFAC', N'P/AxFAC', N'N/CxIMP', N'P/AxN/D', N'N/CxGIRO')
                           then TRANSACCMAESTRO_1.MONTOTOT else 0 end) as CANCELADO,
                           BASECLIENTESPROVEEDORES.NUMTEL,
                           BASECLIENTESPROVEEDORES.ANTICIPOS, (DATEDIFF (NOW(),CAST(TRANSACCMAESTRO.FECVENCS As Date) ) + 1) as	DIAS,			 
                           TRANSACCMAESTRO.COM_FISCAL, TRANSACCMAESTRO.ODC, 
                    TRANSACCMAESTRO.CONTROL
                      from ((TRANSACCMAESTRO TRANSACCMAESTRO
                      inner join BASECLIENTESPROVEEDORES BASECLIENTESPROVEEDORES
                           on ((BASECLIENTESPROVEEDORES.CODIGO = TRANSACCMAESTRO.CODIGO)
                           and (BASECLIENTESPROVEEDORES.TIPREG = TRANSACCMAESTRO.TIPREG)))
                      left
                      join TRANSACCMAESTRO TRANSACCMAESTRO_1
                           on ((TRANSACCMAESTRO_1.CONTROLDOC = TRANSACCMAESTRO.CONTROLDOC)
                           and (TRANSACCMAESTRO_1.TIPREG = TRANSACCMAESTRO.TIPREG)
                           and (TRANSACCMAESTRO_1.CODIGO = TRANSACCMAESTRO.CODIGO)))
                     where ((BASECLIENTESPROVEEDORES.TIPREG = 1)
                           and TRANSACCMAESTRO.TIPTRAN in (N'FAC', N'N/D', N'GIRO')
                           and (CAST(TRANSACCMAESTRO.FECEMISS As Date)  <= NOW()) and (CAST(TRANSACCMAESTRO.FECEMISS As Date)  <= NOW()))
                          AND TRANSACCMAESTRO.MONTOSAL>0
                    group by TRANSACCMAESTRO.TIPTRAN, TRANSACCMAESTRO.DIASVEN,
                           TRANSACCMAESTRO.FECVENC, TRANSACCMAESTRO.CODVEN,
                           TRANSACCMAESTRO.DESCRIP1, TRANSACCMAESTRO.MONTOTOT,
                           TRANSACCMAESTRO.MONTOSAL, CAST(TRANSACCMAESTRO.FECVENCS As Date) ,
                           CAST(TRANSACCMAESTRO.FECEMISS As Date) ,
                           TRANSACCMAESTRO.CONTROLDOC, TRANSACCMAESTRO.CONTROL,
                           TRANSACCMAESTRO.CODIGO, TRANSACCMAESTRO.NUMREF,
                           BASECLIENTESPROVEEDORES.LIMITECRE,
                           BASECLIENTESPROVEEDORES.NOMBRE,
                           BASECLIENTESPROVEEDORES.NUMTEL,
                           BASECLIENTESPROVEEDORES.ANTICIPOS
                        , TRANSACCMAESTRO.COM_FISCAL,
                           TRANSACCMAESTRO.ODC) as a 
                    
                    where saldo>0 
                    order by fecha) AS A WHERE DIASVENCE='$filtro'";
                    $result1 = $conn->query($sql1);

                    if ($result1->num_rows > 0) {
                        
                        while($row1 = $result1->fetch_assoc()) {
                            //if($row1['DIASVENCE']==$filtro){
                            echo "<tr>";
                            echo "<td>".$row1['CLIENTE']."</td>";
                            echo "<td>".$row1['CODIGO']."</td>";
                            echo "<td>".$row1['DETALLE']."</td>";
                            echo "<td>".$row1['VENCIMIENTO']."</td>";
                            echo "<td>".$row1['SALDO']."</td>";
                            echo "</tr>";
                           //}
                        }
                        
                    }
                    ?>
                  </tbody>
                </table>
              </div><!-- end content-->
            </div><!--  end card  -->
          </div> <!-- end col-md-12 -->
        </div> <!-- end row -->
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
      $('#datatable').DataTable({
        "pagingType": "full_numbers",
        "lengthMenu": [
          [10, 25, 50, -1],
          [10, 25, 50, "All"]
        ],
        responsive: true,
        language: {
          search: "_INPUT_",
          searchPlaceholder: "Buscar registro",
        }

      });

      var table = $('#datatable').DataTable();

      // Edit record
      table.on('click', '.edit', function() {
        $tr = $(this).closest('tr');
        if ($($tr).hasClass('child')) {
          $tr = $tr.prev('.parent');
        }

        var data = table.row($tr).data();
        alert('You press on Row: ' + data[0] + ' ' + data[1] + ' ' + data[2] + '\'s row.');
      });

      // Delete a record
      table.on('click', '.remove', function(e) {
        $tr = $(this).closest('tr');
        if ($($tr).hasClass('child')) {
          $tr = $tr.prev('.parent');
        }
        table.row($tr).remove().draw();
        e.preventDefault();
      });

      //Like record
      table.on('click', '.like', function() {
        alert('You clicked on Like button');
      });
    });
  </script>
</body>

</html>