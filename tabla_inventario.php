<?php
include("permiso.php");
include("config/db.php");


require_once 'paginar.php';
/* 
$conexion = new mysqli( '127.0.0.1', 'root', '', 'Solvetic');
$conexion->query("SET NAMES 'utf8'");*/
$precio_var=$_GET['precio_var']; // 1
$almacen_var=$_GET['almacen_var']; // 01
$util1=$_GET['util1']; 
$util2=$_GET['util2'];
$buscar=$_GET['buscar'];
$order_var=$_GET['order_var'];
/*
$precio_var ='1'; 
$almacen_var ='01';
$util1=0;
$util2=100;*/

?>
<!DOCTYPE html>
<html lang="en">

<head>
<?php
include("recursos_import.php");
/*$filtro=$_GET['filtro'];
$precio_var=$_GET['precio_var']; // 1
$almacen_var=$_GET['almacen_var']; // 01
$util1=$_GET['util1']; 
$util2=$_GET['util2'];*/
?>
<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" 
        integrity="sha384-1q8mTJOASx8j1Au+a5WDVnPi2lkFfwwEAa8hDDdjZlpLegxhjVME1fgjWPGmkzs7" 
        crossorigin="anonymous"> -->
<style>
    .table>thead>tr>th {
        font-size: 1em !important;
        font-weight: 600 !important;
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
                    <a class="navbar-brand">Análisis de Inventario</a>
                </div>
                </div>
            </nav>
            <!-- End Navbar -->
            <div class="panel-header">
                <div class="header text-center">
                    <h2 class="title">Análisis de Inventario</h2>
                    <!-- <p class="category">Handcrafted by our friends from <a target="_blank" href="https://fullcalendar.io/">FullCalendar.io</a>. Please checkout their <a href="https://fullcalendar.io/docs/" target="_blank">full documentation</a>.</p> -->
            </div>
            </div>
            <div class="content">
                <div class="row"> 
                    <div class="col-md-12"> 
                        <div class="card">
                            <div class="card-body">
                                <div class="toolbar">
                                    <form action='tabla_inventario.php' method='GET'>
                                        <div class="row">                  
                                            <div class="col-sm-6 col-lg-2">
                                                <select class="selectpicker" data-size="7" data-style="btn btn-info btn-round btn-block" name='almacen_var'>
                                                    <!-- <option disabled selected>ALMACENES</option> -->
                                                    <?php
                                                    $sql="SELECT * FROM INVENTARIOALMACENES";
                                                    $result = $conn->query($sql);
                                                    if ($result->num_rows > 0) {  
                                                        $k=1;                         
                                                        while($row = $result->fetch_assoc()) {   
                                                            if($row['CODIGO']==$almacen_var){
                                                                echo "<option value='".$row['CODIGO']."' selected>".$row['CODIGO']." | ".$row['NOMBRE']."</option>";
                                                            }else{
                                                                echo "<option value='".$row['CODIGO']."'>".$row['CODIGO']." | ".$row['NOMBRE']."</option>";
                                                                
                                                            }    
                                                            
                                                            if(($almacen_var=='') AND ($k==1)){
                                                                $almacen_var=$row['CODIGO'];
                                                            }
                                                            $k++;
                                                        }
                                                    }
                                                    ?>                
                                                </select>
                                            </div>
                                            <div class="col-sm-6 col-lg-2">
                                                <select class="selectpicker" data-size="7" data-style="btn btn-info btn-round btn-block" name='precio_var'>
                                                <!-- <option disabled selected>Precio</option> -->
                                                <?php
                                                $arr_p=array(1, 2, 3);
                                                $k=1;
                                                foreach($arr_p as $valor){
                                                    if($precio_var==$valor){
                                                        echo "<option value='$valor' selected>Precio $valor</option>";
                                                    }else{
                                                        echo "<option value='$valor'>Precio $valor</option>";
                                                    }

                                                    if(($precio_var=='') AND ($k==1)){
                                                        $precio_var=$valor;
                                                    }
                                                    $k++;
                                                }
                                                ?>
                                                </select>
                                            </div>   
                                            <div class="col-sm-6 col-lg-2">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name='util1' placeholder='Utilidad % desde >>' value='<?php echo $util1;?>'>                          
                                                </div>
                                            </div> 
                                            <div class="col-sm-6 col-lg-2">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name='util2' placeholder='<< Utilidad % hasta' value='<?php echo $util2;?>'>
                                                    
                                                </div>
                                            </div> 
                                            <div class="col-sm-6 col-lg-2">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name='buscar' placeholder='Buscar registro...' value='<?php echo $buscar;?>'>
                                                    
                                                </div>
                                            </div> 
                                            <div class="col-sm-6 col-lg-2">
                                                <select class="selectpicker" data-size="7" data-style="btn btn-info btn-round btn-block" name='order_var'>
                                                <!-- <option disabled selected>Precio</option> -->
                                                <?php
                                                //$arr_orden=array("Codigo"=>"Código", "Referencia"=>"Referencia", "Descripcion"=>"Descripción", "Cantidad"=>"Cantidad", "CostoPromedio"=>"Costo Promedio", "CostoTotal"=>"Costo Total", "Precio"=>"Precio", "PorcUtilidad"=>"Utilidad");
                                                $arr_orden=array("Codigo"=>"Código", "Referencia"=>"Referencia", "Descripcion"=>"Descripción", "Cantidad"=>"Cantidad", "CostoPromedio"=>"Costo Promedio", "CostoTotal"=>"Costo Total", "Precio"=>"Precio", "PorcUtilidad"=>"Utilidad");
                                                $k=1;
                                                echo "<option value=''>--Ordenar--</option>";
                                                foreach($arr_orden as $val_key => $val_or){
                                                    if($order_var==$val_key){
                                                        echo "<option value='$val_key' selected>$val_or</option>";
                                                    }else{
                                                        echo "<option value='$val_key'>$val_or</option>";
                                                    }

                                                    if(($order_var=='') AND ($k==1)){
                                                        $order_var=$val_key;
                                                    }
                                                    $k++;
                                                }

                                                //echo $order_var."jsdhjfhdsgj";
                                                ?>
                                                </select>
                                            </div>
                                            <div class="col-sm-6 col-lg-2">
                                                <button class="btn btn-primary btn-round btn-block" type='submit'>
                                                    <i class="now-ui-icons ui-1_check"></i>&nbsp;&nbsp;&nbsp;Filtrar                            
                                                </button>
                                            </div> 
                        
                                        </div>
                                    </form>
                                </div> <!-- fin div toolbar  -->
                                <br />
                                <?php
                                //echo "$almacen_var | $precio_var";
                                $sql_cadena="";
                                $bandera=false;
                                if($util1!=''){  
                                    if($util2==''){
                                        $util2=100;
                                        
                                    }
                                    $sql_cadena=" WHERE (b.PorcUtilidad>=$util1) AND (b.PorcUtilidad<=$util2)";
                                    $bandera=true;
                                }else if($util2!=''){  
                                    if($util1==''){
                                        $util1=0;
                                        
                                    }
                                    $sql_cadena=" WHERE (b.PorcUtilidad>=$util1) AND (b.PorcUtilidad<=$util2)";
                                    $bandera=true;
                                }

                                if($bandera){
                                    if($buscar!=''){
                                        $sql_cadena.=" AND ((Descripcion like '%$buscar%') OR (Codigo like '%$buscar%'))";
                                    }
                                }else{
                                    if($buscar!=''){
                                        $sql_cadena.=" WHERE (Descripcion like '%$buscar%') OR (Codigo like '%$buscar%')";
                                    }
                                }

                                $sql_cadena.=" ORDER BY b.$order_var ASC";

                                $pagina = ( isset( $_GET['page'] ) ) ? $_GET['page'] : 1;
                                $enlaces = ( isset( $_GET['enlaces'] ) ) ? $_GET['enlaces'] : 2;
                                $consulta = "SELECT INVENTARIO.CODPRO AS Codigo, CODREF AS Referencia,DESCRIP1 as Descripcion, ExistenciasPrecios.Existencia Cantidad, 
                                COSTOPRO as CostoPromedio, ExistenciasPrecios.Existencia*COSTOPRO as  CostoTotal, ExistenciasPrecios.Precio, 
                                IF(COSTOPRO>0 AND ExistenciasPrecios.Precio>0 ,(ExistenciasPrecios.Precio-COSTOPRO )/ ExistenciasPrecios.Precio,0)*100 as PorcUtilidad,URLIMAGENDQL
                                FROM INVENTARIO
                                LEFT OUTER JOIN
                                
                                (SELECT Codpro,
                                            CASE
                                                WHEN '$precio_var' ='1' THEN PRECIO1
                                                WHEN '$precio_var' ='2' THEN PRECIO2
                                                WHEN '$precio_var' ='3' THEN PRECIO3
                                                ELSE PRECIO1 
                                            END
                                                AS Precio,
                                    
                                            CASE
                                                WHEN '$almacen_var' ='01' THEN EXISTENCIA 
                                                WHEN '$almacen_var' ='02' THEN EXISTENCIA2
                                                WHEN '$almacen_var' ='03' THEN EXISTENCIA3 
                                                WHEN '$almacen_var' ='04' THEN EXISTENCIA4
                                                WHEN '$almacen_var' ='05' THEN EXISTENCIA5 
                                                WHEN '$almacen_var' ='06' THEN EXISTENCIA6
                                                WHEN '$almacen_var' ='07' THEN EXISTENCIA7 
                                                WHEN '$almacen_var' ='08' THEN EXISTENCIA8
                                                WHEN '$almacen_var' ='09' THEN EXISTENCIA9 
                                                WHEN '$almacen_var' ='10' THEN EXISTENCIA10
                                                WHEN '$almacen_var' ='11' THEN EXISTENCIA11 
                                                WHEN '$almacen_var' ='12' THEN EXISTENCIA12
                                                WHEN '$almacen_var' ='13' THEN EXISTENCIA13 
                                                WHEN '$almacen_var' ='14' THEN EXISTENCIA14
                                                WHEN '$almacen_var' ='15' THEN EXISTENCIA15 
                                                WHEN '$almacen_var' ='16' THEN EXISTENCIA16
                                                WHEN '$almacen_var' ='17' THEN EXISTENCIA17 
                                                WHEN '$almacen_var' ='18' THEN EXISTENCIA18
                                                WHEN '$almacen_var' ='19' THEN EXISTENCIA19 
                                                WHEN '$almacen_var' ='20' THEN EXISTENCIA20
                                
                                                ELSE	EXISTENCIA+EXISTENCIA2+EXISTENCIA3+EXISTENCIA4+EXISTENCIA5+  
                                                        EXISTENCIA+EXISTENCIA2+EXISTENCIA3+EXISTENCIA4+EXISTENCIA5+  
                                                        EXISTENCIA+EXISTENCIA2+EXISTENCIA3+EXISTENCIA4+EXISTENCIA5+  
                                                        EXISTENCIA+EXISTENCIA2+EXISTENCIA3+EXISTENCIA4+EXISTENCIA5
                                
                                            END  AS Existencia
                                FROM INVENTARIO  
                                WHERE TIPINV=0) as ExistenciasPrecios
                                ON ExistenciasPrecios.Codpro=INVENTARIO.CODPRO 
                                WHERE  TIPINV=0 ";

                                $consulta ="SELECT * FROM ($consulta) AS b $sql_cadena ";

                                //echo $consulta;
                                $paginar  = new Paginar($conn, $consulta);
                                $reg_total=$paginar->registro_total();
                                if($reg_total>0){
                                    $resultados = $paginar->getDatos($pagina);        
                                ?>

                                <!-- <ul class="pagination">
                                        <?php echo $paginar->crearLinks($enlaces, $almacen_var, $precio_var, $util1, $util2, $buscar, $order_var); ?>
                                </ul> -->
                
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="table-responsive">               
                                        <table class="table table-striped">
                                            <thead>
                                                <tr style="color:#000000;">
                                                    <th>Código</th>
                                                    <th>Ref.</th>
                                                    <th>Descripción</th>
                                                    <th>Cantidad</th>
                                                    <th>Costo promedio</th>
                                                    <th>Costo total</th>
                                                    <th>Precio</th>
                                                    <th>Utilidad</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                for( $i = 0; $i < count($resultados->datos); $i++ ): 
                                                    if ($resultados->datos[$i]['URLIMAGENDQL']!='') {
                                                        $link_photo_car = $resultados->datos[$i]['URLIMAGENDQL'];
                        
                                                        $url = $resultados->datos[$i]['URLIMAGENDQL'];
                                                        $url_no_permitido=saca_dominio($url);
                                                        
                                                        $arr_dom=array('www.gizmosolution.com', 'gizmosolution.com', 'www.tecnoredsolutions.com', 'tecnoredsolutions.com', 'sgfm.elcorteingles.es', 'elcorteingles.es');
                                                        if(!in_array($url_no_permitido, $arr_dom)){
                                                            if($url_no_permitido=='nmspanama.com'){
                                                                /*$urlexists = url_exists($url, $ms=0);
                                                                if ($urlexists)                             
                                                                {
                                                                    $show_path_photo_car = "<img src='".$link_photo_car."' width='100px'/>";
                                                                }
                                                                else
                                                                {*/
                                                                    $show_path_photo_car="";
                                                                //}
                                                            }else if($url_no_permitido=='total-panama.com'){
                                                                $show_path_photo_car = "<a href='".$link_photo_car."' target='_blank'><img src='".$link_photo_car."' width='100px'/></a>";                                           
                                                            }
                                                            else{
                                                                $urlexists = url_exists($url, $ms=800);
                                                                if ($urlexists)                             
                                                                {
                                                                    $show_path_photo_car = "<a href='".$link_photo_car."' target='_blank'><img src='".$link_photo_car."' width='100px'/></a>";
                                                                }else
                                                                {
                                                                    $show_path_photo_car="";
                                                                }
                                                            }
                                                        }else{
                                                            $show_path_photo_car="";
                                                        }
                                                    }else{
                                                        $show_path_photo_car="";
                                                    }   
                                                    
                                                        ?>
                                                        <tr>
                                                        <td><?php echo $resultados->datos[$i]['Codigo']; ?></td>
                                                        <td><?php echo $resultados->datos[$i]['Referencia']; ?></td>
                                                        <td><?php echo utf8_encode($resultados->datos[$i]['Descripcion']); ?></td>
                                                        <td><?php echo round($resultados->datos[$i]['Cantidad']); ?></td>
                                                        <td><?php echo round($resultados->datos[$i]['CostoPromedio'], 2); ?></td>
                                                        <td><?php echo round($resultados->datos[$i]['CostoTotal'], 2); ?></td>
                                                        <td><?php echo round($resultados->datos[$i]['Precio'], 2); ?></td>
                                                        <td><?php echo round($resultados->datos[$i]['PorcUtilidad'], 2)."%"; ?></td>
                                                        <td><?php echo $show_path_photo_car; ?></td>
                                                        </tr>
                                                        <?php
                                                    
                                                ?>
                                                <?php endfor; ?>
                                            </tbody>
                                        </table>
                                        </div>
                                    </div> <!--fin col-sm-12 -->
                                </div> <!--fin row -->
                                <div class="row">
                                    <div class="col-sm-12 col-md-5"> 
                                        <div class="dataTables_info" id="datatable_info" role="status" aria-live="polite">
                                            <?php 
                                            //$reg_total=$paginar->registro_total();
                                            echo "$reg_total registros encontrados";
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-7">
                                        <div class="dataTables_paginate paging_full_numbers" id="datatable_paginate">
                                            <ul class="pagination justify-content-end">
                                                <?php echo $paginar->crearLinks( $enlaces, $almacen_var, $precio_var, $util1, $util2, $buscar, $order_var); ?>
                                            </ul>
                                        </div>
                                    </div>
                                    <?php
                                    }// fin de if donde se valida si hay registros
                                    else{
                                        echo "<div class='col-md-6 ml-auto mr-auto'> Sin data disponible</div>";
                                    }
                                    ?>
                                </div> <!-- fin row -->
                            </div> <!--fin card-body -->
                        </div><!--  fin card  -->
                    </div> <!--  fin col-md-12 -->
                </div>  <!--fin row -->
            </div>  <!--fin content -->
            <?php include("footer.php");?>
        </div>
    </div>
  <?php
  function url_exists($url = NULL, $ms) {

        if( empty($url) ){
            return false;
        }

        $ch = curl_init( $url );
    
        // Establecer un tiempo de espera
        curl_setopt($ch, CURLOPT_TIMEOUT, 5 );
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5 );

        // Establecer NOBODY en true para hacer una solicitud tipo HEAD
        curl_setopt($ch, CURLOPT_NOBODY, true );
        // Permitir seguir redireccionamientos
        //curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, true );
        // Recibir la respuesta como string, no output
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true );
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 1); 
        curl_setopt($ch, CURLOPT_TIMEOUT_MS, $ms);
        //curl_setopt($ch, CURLOPT_TIMEOUT, 1);
        //curl_setopt($ch, CURLOPT_TIMEOUT, 200); //timeout in seconds

        // Descomentar si tu servidor requiere un user-agent, referrer u otra configuración específica
        // $agent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36';
        // curl_setopt($ch, CURLOPT_USERAGENT, $agent)

        $data = curl_exec($ch);
        // ¿Ocurrió un error? Si es así, tírelo.
        if (curl_errno ($ch)) {
            //echo (curl_error ($ch))." --- $url<br />";
        }else{
            //echo (curl_error ($ch))." --- $url<br />";
        }
        // Obtener el código de respuesta
        $httpcode = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
        $httptype = curl_getinfo( $ch, CURLINFO_CONTENT_TYPE );
        //echo "$url ||| $httptype<br />";
        //cerrar conexión
        curl_close($ch);

        // Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
        $accepted_response = array(200);
        if( in_array( $httpcode, $accepted_response ) ) {
            if($httptype=='image/jpeg'){
                return true;
            }else{
                return false;
            }            
        } else {
            return false;
        }

    }

    function saca_dominio($url){
        $protocolos = array('http://', 'https://', 'ftp://', 'www.');
        $url = explode('/', str_replace($protocolos, '', $url));
        return $url[0];
    }
  ?>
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


  </script>
</body>

</html>