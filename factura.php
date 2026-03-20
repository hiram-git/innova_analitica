<?php
include("permiso.php");
include("config/db.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <link rel="apple-touch-icon" sizes="76x76" href="assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="imgs/logo.ico">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <title>
    Innova Soft
  </title>
  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
  <!-- CSS Files -->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
  <link href="assets/css/now-ui-dashboard.css?v=1.6.0" rel="stylesheet" />
  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link href="assets/demo/demo.css" rel="stylesheet" />
</head>

<body class="invoice-page sidebar-mini ">
<?php
$idfac=$_GET['idfac'];
$idcontrol=$_GET['idcontrol'];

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
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-transparent  bg-primary  navbar-absolute">
    <div class="container-fluid">
      <div class="navbar-wrapper">
        <a onClick="window.history.back();">
          <i class="fa fa-arrow-left" aria-hidden="true"></i>&nbsp;&nbsp;<p>Volver</p>   
        </a>
      </div>
    </div>
  </nav>
  <!-- End Navbar -->
  <?php
                            $sql1="SELECT NOMBRE, DIRECC1, DIRECC2, IDIMPUESTO, IMPPOR FROM BASEEMPRESA limit 1";
                            //echo $sql1;
                            $result1 = $conn->query($sql1);
                    
                            if ($result1->num_rows > 0) {
                              while($row1 = $result1->fetch_assoc()) {
                                $nom_empresa=$row1['NOMBRE'];
                                $dir_empresa=$row1['DIRECC1']." ".$row1['DIRECC2'];
                                $idimpuesto=$row1['IDIMPUESTO'];
                                $porcent_imp=$row1['IMPPOR'];
                              }
                            }
  ?>
  <?php
                            $subtotal=0;
                            $total=0;
                            $total_bruto=0;
                            $total_monto_desc_global=0;
                            $total_monto_desc_parcial=0;
                            $total_imp=0;
                            $label_imp=0;
                            $label_imp2="";
                            $sql1="SELECT DESCRIP1, MONTOSUB, MONTOIMP, MONTOTOT, NOMBRE, DIRECCION, MONTODES, MONTODESCUENTO, MONTOBRU, PORDES, FECEMISS  FROM TRANSACCMAESTRO WHERE CONTROL='$idcontrol'";
                            //echo $sql1;
                            $result1 = $conn->query($sql1);
                            $porcentaje_descto="";
                            if ($result1->num_rows > 0) {
                                $row1 = $result1->fetch_assoc();
                                $detalle=$row1['DESCRIP1'];
                                $subtotal=$row1["MONTOSUB"];
                                $total_bruto=$row1["MONTOBRU"];
                                $porcentaje_descto=round($row1["PORDES"]);
                                $total=$row1["MONTOTOT"];
                                $total_imp=$row1["MONTOIMP"];
                                $total_monto_desc_global=$row1["MONTODES"];
                                $total_monto_desc_parcial=$row1["MONTODESCUENTO"];
                                $nom_fac=$row1["NOMBRE"];
                                $dir=$row1["DIRECCION"];
                                $f_factura=$row1["FECEMISS"];

                            }
                      $diassemana = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
                      $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
                      
                      $datetime = new DateTime($f_factura);
                      //echo $datetime->format('w');
                      $f_factura= $diassemana[$datetime->format('w')]." ".$datetime->format('d')." de ".$meses[$datetime->format('n')-1]. " del ".$datetime->format('Y');
  ?>
  <div class="wrapper wrapper-full-page ">
    <div class="full-page invoice-page section-image" filter-color="black" data-image="assets/img/bg14.jpg">
      <!--   you can change the color of the filter page using: data-color="blue | green | orange | red | purple" -->
      <div class="content">
        <div class="container">
          <div class="col-md-6 ml-auto mr-auto">
            <div class="card card-invoice mt-5">
              <div class="card-header text-center" data-color-icon="warning">
                <div class="row">
                  <div class="col-12 text-right">
                    <a href='pdf.php'><button type="button" name="button" class="btn btn-primary btn-round btn-sm">Descargar</button></a>
                  </div>
                </div>
                <div class="row">
                  <div class="col-12">
                    <h4 class="card-title">Factura de Venta <span class="font-weight-light">#<?php echo $idfac;?></span></h4>
                    <h6 class="card-description mt-3 font-weight-bold">
                      <hr>Facturado a <br /><h5 class="font-weight-bold text-capitalize"><?php echo "$nom_fac";?></h5><?php echo "$f_factura";?>
                    </h6>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-12">
                    <div class="table-responsive">
                      <table class="table mt-3">
                        <thead>
                          <tr>
                            <th class='pl-0' width="33%">
                            <h6 class="font-weight-bold text-capitalize">Producto</h6>
                            </th>
                            <th class='px-0' style="text-align:center;">
                              <h6 class="font-weight-bold text-capitalize">Precio/Unitario</h6>
                            </th>
                            <th class='pr-0 text-right'>
                              <h6 class="font-weight-bold text-capitalize">Total</h6>
                            </th>
                          </tr>
                        </thead>
                        <tbody>
                            
                            <?php
                            $sql1="SELECT DESCRIP1,CANTIDAD,TOTAL, MONTOIMP, IMPPOR, PRECOSUNI, MONTODESCUENTO, MONTODESCUENTOGLO FROM TRANSACCDETALLES WHERE CONTROL='$idcontrol'";
                            //echo $sql1;
                            $result1 = $conn->query($sql1);
                            
                            if ($result1->num_rows > 0) {
                                while($row1 = $result1->fetch_assoc()) {
                                    $porcent_imp=0;
                                    $label_imp2="";
                                    if($row1["IMPPOR"]>0){
                                      $porcent_imp=number_format($row1["IMPPOR"]);
                                    }else{
                                      $label_imp2="(E)";
                                    }

                                    if($total_monto_desc_global>0){
                                      $total_=$row1["PRECOSUNI"]*$row1["CANTIDAD"];
                                      $total_nota_entrega=$total_bruto;
                                    }else{
                                      $total_=$row1["TOTAL"];
                                      $total_nota_entrega=$subtotal;
                                    }

                                    echo "<tr>
                                    <td class='pl-0'>
                                      ".utf8_encode($row1["DESCRIP1"])."<br />
                                      <strong style='font-size:15px;'>Cantidad: ".round($row1["CANTIDAD"])."</strong><br />
                                      <strong style='font-size:15px;'>Desct. Parcial: $moneda ".number_format($row1["MONTODESCUENTO"], 2)."</strong><br />
                                      
                                    </td>
                                    <td class='px-0 text-center'>
                                    $moneda ".number_format($row1["PRECOSUNI"], 2)."
                                    </td>
                                    <td class='pr-0 text-right'>
                                    $moneda ".number_format($total_, 2)." $label_imp2
                                    </td>
                                  </tr>";
                                  /*<strong style='font-size:15px;'>Desct. Global: ".number_format($row1["MONTODESCUENTOGLO"], 2)."</strong>*/
                                }
                            }
                            ?>
                          <tr>
                            <td class="px-0 font-weight-bold">
                              Total NOTA DE ENTREGA
                            </td>
                            <td></td>
                            <td class="px-0 text-right">
                              <h3>
                                <?php echo "$moneda ".number_format($total_nota_entrega, 2);?>
                              </h3>
                            </td>
                          </tr> 
                          <tr>
                            <td class="px-0 font-weight-bold">
                              Desct. Global&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $porcentaje_descto;?>%
                            </td>
                            <td></td>
                            <td class="px-0 text-right">
                              <h3>
                              <?php echo "$moneda ".number_format($total_monto_desc_global, 2);?>
                              </h3>
                            </td>
                          </tr>
                          <tr>
                            <td class="px-0 font-weight-bold">
                              Total Neto
                            </td>
                            <td></td>
                            <td class="px-0 text-right">
                              <h3>
                              <?php echo "$moneda ".number_format($subtotal, 2);?>
                              </h3>
                            </td>
                          </tr>
                          <!-- <tr>
                            <td class="px-0 font-weight-bold">
                              Desct. Parcial
                            </td>
                            <td></td>
                            <td class="px-0 text-right">
                              <h3 style='text-decoration: line-through;'>
                              <?php echo number_format($total_monto_desc_parcial, 2);?>
                              </h3>
                            </td>
                          </tr> -->
                          <tr>
                            <td class="px-0 font-weight-bold">
                              (<?php echo $porcent_imp;?>%) <?php echo $idimpuesto;?>
                            </td>
                            <td></td>
                            <td class="px-0 text-right">
                              <h3>
                                <?php echo "$moneda ".number_format($total_imp, 2);?>
                              </h3>
                            </td>
                          </tr>               
                          <tr>
                            <td class="px-0 font-weight-bold">
                              Total
                            </td>
                            <td></td>
                            <td class="px-0 text-right">
                              <h3>
                              <?php echo "$moneda ".number_format($total, 2);?>
                              </h3>
                            </td>
                          </tr> 
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <div class="row mt-5">
                  <div class="col-12 col-md-6">
                    <h6 class="text-uppercase card-description font-weight-bold mb-3">
                      Facturado por
                    </h6>
                    
                    <p class="mb-4">
                      <strong><?php echo $nom_empresa;?></strong> <br>
                      <?php
                      echo utf8_encode($dir_empresa);
                      ?>
                    </p>
                  </div>
                  <div class="col-12 col-md-6 text-md-right">
                    <h6 class="text-uppercase card-description font-weight-bold mb-3">
                      Facturado a
                    </h6>
                    <p class="mb-4">
                      <strong><?php echo $nom_fac;?></strong> <br>
                      <?php echo utf8_encode($dir);?>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--   you can change the color of the filter page using: data-color="blue | green | orange | red | purple" -->
      <?php
      $sql1="SELECT NOMBRE, DIRECC1, DIRECC2, IDIMPUESTO, IMPPOR FROM BASEEMPRESA limit 1";
      //echo $sql1;
      $result1 = $conn->query($sql1);

      if ($result1->num_rows > 0) {
        while($row1 = $result1->fetch_assoc()) {
          $nom_empresa=$row1['NOMBRE'];
          $dir_empresa=$row1['DIRECC1']." ".$row1['DIRECC2'];
          $idimpuesto=$row1['IDIMPUESTO'];
          $porcent_imp=$row1['IMPPOR'];
        }
      }

      
      $subtotal=0;
                            $total=0;
                            $total_bruto=0;
                            $subtotal=0;
                            $total_monto_desc_global=0;
                            $total_monto_desc_parcial=0;
                            $total_imp=0;
                            $label_imp=0;
                            $label_imp2="";
                            $sql1="SELECT DESCRIP1, MONTOSUB, MONTOIMP, MONTOTOT, NOMBRE, DIRECCION, MONTODES, MONTODESCUENTO, MONTOBRU, PORDES, FECEMISS  FROM TRANSACCMAESTRO WHERE CONTROL='$idcontrol'";
                            //echo $sql1;
                            $result1 = $conn->query($sql1);
                            $porcentaje_descto="";
                            if ($result1->num_rows > 0) {
                                $row1 = $result1->fetch_assoc();
                                $detalle=$row1['DESCRIP1'];
                                $subtotal=$row1["MONTOSUB"];
                                $total_bruto=$row1["MONTOBRU"];
                                $porcentaje_descto=round($row1["PORDES"]);
                                $total=$row1["MONTOTOT"];
                                $total_imp=$row1["MONTOIMP"];
                                $total_monto_desc_global=$row1["MONTODES"];
                                $total_monto_desc_parcial=$row1["MONTODESCUENTO"];
                                $nom_fac=$row1["NOMBRE"];
                                $dir=$row1["DIRECCION"];
                                $f_factura=$row1["FECEMISS"];
                            }
                            $diassemana = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
                            $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
                            
                            $datetime = new DateTime($f_factura);
                            //echo $datetime->format('w');
                            $f_factura= $diassemana[$datetime->format('w')]." ".$datetime->format('d')." de ".$meses[$datetime->format('n')-1]. " del ".$datetime->format('Y');
  
      $html="
      <div class='content'>
        <div class='container'>
          <div class='col-md-6 ml-auto mr-auto'>
            <div class='card card-invoice mt-5'>
              <div class='card-header text-center' data-color-icon='warning'>
                <div class='row'>
                  <div class='col-12'>
                    <h4 class='card-title'>Factura de Venta <span class='font-weight-bold'>#$idfac</span></h4>
                    <h6 class='card-description mt-3 font-weight-bold'>
                      <hr><br /><br />Facturado a <br /><h5 class='font-weight-bold text-capitalize' style='color:#000000 !important;'>".$nom_fac." </h5><br /><br /><br />$f_factura
                    </h6>
                  </div>
                </div>
              </div>
              <div class='card-body'>
                <div class='row'>
                  <div class='col-12'>
                    <div class='table-responsive'>
                      <br /><br />
                      <table width='100%'>
                        <thead>
                          <tr>
                            <th class='pl-0'>
                            <h6 class='font-weight-bold text-capitalize'>Producto</h6>
                            </th>
                            <th class='px-0 text-center'>
                              <h6 class='font-weight-bold text-capitalize'>Precio/Unitario</h6>
                            </th>
                            <th class='pr-0 text-right'>
                              <h6 class='font-weight-bold text-capitalize'>Total</h6>
                            </th>
                          </tr>
                        </thead>
                        <tbody>";
                            
                            $sql1="SELECT DESCRIP1,CANTIDAD,TOTAL, MONTOIMP, IMPPOR, PRECOSUNI, MONTODESCUENTO, MONTODESCUENTOGLO FROM TRANSACCDETALLES WHERE CONTROL='$idcontrol'";
                            //echo $sql1;
                            $result1 = $conn->query($sql1);
                            
                            if ($result1->num_rows > 0) {
                                /*$subtotal=0;
                                $total=0;
                                $label_imp2="";*/
                                while($row1 = $result1->fetch_assoc()) {
                                    /*$subtotal+=$row1["TOTAL"];
                                    $total+=$row1["MONTOIMP"]+$row1["TOTAL"];*/

                                    $porcent_imp=0;
                                    if($row1["IMPPOR"]>0){
                                      $porcent_imp=number_format($row1["IMPPOR"]);
                                    }else{
                                      $label_imp2="(E)";
                                    }

                                    if($total_monto_desc_global>0){
                                      $total_=$row1["PRECOSUNI"]*$row1["CANTIDAD"];
                                      $total_nota_entrega=$total_bruto;
                                    }else{
                                      $total_=$row1["TOTAL"];
                                      $total_nota_entrega=$subtotal;
                                    }

                                    $html.= "<tr>
                                    <td class='pl-0'>
                                      ".utf8_encode($row1["DESCRIP1"])."<br />
                                      <strong style='font-size:16px;'>Cantidad: ".round($row1["CANTIDAD"])."</strong><br />
                                      <strong style='font-size:16px;'>Desct. Parcial: $moneda ".round($row1["MONTODESCUENTO"])."</strong>
                                    </td>
                                    <td class='px-0' style='text-align:center;'>
                                    $moneda ".round($row1["PRECOSUNI"])."
                                    </td>
                                    <td class='pr-0 text-right'>
                                    $moneda ".number_format($total_, 2)." $label_imp2
                                    </td>
                                  </tr>";
                                }
                            }
                      $html.="
                          <tr>
                            <td class='px-0 font-weight-bold'>
                            Total NOTA DE ENTREGA
                            </td>
                            <td></td>
                            <td class='px-0 text-right'>
                              <h3>
                              $moneda ".number_format($total_nota_entrega, 2)."
                              </h3>
                            </td>
                          </tr> 
                          <tr>
                            <td class='px-0 font-weight-bold'>
                              Desct. Global&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$porcentaje_descto%
                            </td>
                            <td></td>
                            <td class='px-0 text-right'>
                              <h3>
                              $moneda ".number_format($total_monto_desc_global, 2)."
                              </h3>
                            </td>
                          </tr>
                          <tr>
                            <td class='px-0 font-weight-bold'>
                              Total Neto
                            </td>
                            <td></td>
                            <td class='px-0 text-right'>
                              <h3>
                              $moneda ".number_format($subtotal, 2)."
                              </h3>
                            </td>
                          </tr>
                          <tr>
                            <td class='px-0 font-weight-bold'>
                            ($porcent_imp%) $idimpuesto
                            </td>
                            <td></td>
                            <td class='px-0 text-right'>
                              <h3>
                              $moneda ".number_format($total_imp, 2)."
                              </h3>
                            </td>
                          </tr> 
                          
                          <tr>
                            <td class='px-0 font-weight-bold'>
                              Total
                            </td>
                            <td></td>
                            <td class='px-0 text-right'>
                              <h3>
                              $moneda ".number_format($total, 2)."
                              </h3>
                            </td>
                          </tr> 
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div><br /><br /><br />
                <div class='row mt-5'>
                  <div class='col-12 col-md-6'>
                    <h6 class='text-uppercase card-description font-weight-bold mb-3'>
                      Facturado por
                    </h6>";
                    
                    
              $html.="
                    <p class='mb-4'>
                      <strong>$nom_empresa</strong> <br>
                      ".utf8_encode($dir_empresa)."                   
                    </p>
                  </div><br /><br />
                  <div class='col-12 col-md-6 text-md-right'>
                    <h6 class='text-uppercase card-description font-weight-bold mb-3'>
                      Facturado a
                    </h6>
                    <p class='mb-4'>
                      <strong>".$nom_fac."</strong> <br>
                      ".utf8_encode($dir)."
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>";

      $html="<html><head>
      <style>
      body{
        color: #2c2c2c;
        font-size: 14px;
        font-family: 'Montserrat', 'Helvetica Neue', Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
      }

      .full-page>.content {
        padding-bottom: 150px;
        padding-top: 150px;
        width: 100%;
      }

      .full-page>.content, .full-page>.footer {
        position: relative;
        z-index: 4;
      }

      .section-image .container {
        z-index: 2;
        position: relative;
      }

      .ml-auto, .mx-auto {
        margin-left: auto!important;
      }

      .mr-auto, .mx-auto {
        margin-right: auto!important;
      }

      .col, .col-1, .col-10, .col-11, .col-12, .col-2, .col-3, .col-4, .col-5, .col-6, .col-7, .col-8, .col-9, .col-auto, .col-lg, .col-lg-1, .col-lg-10, .col-lg-11, .col-lg-12, .col-lg-2, .col-lg-3, .col-lg-4, .col-lg-5, .col-lg-6, .col-lg-7, .col-lg-8, .col-lg-9, .col-lg-auto, .col-md, .col-md-1, .col-md-10, .col-md-11, .col-md-12, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9, .col-md-auto, .col-sm, .col-sm-1, .col-sm-10, .col-sm-11, .col-sm-12, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-auto, .col-xl, .col-xl-1, .col-xl-10, .col-xl-11, .col-xl-12, .col-xl-2, .col-xl-3, .col-xl-4, .col-xl-5, .col-xl-6, .col-xl-7, .col-xl-8, .col-xl-9, .col-xl-auto {
        position: relative;
        width: 100%;
        padding-right: 15px;
        padding-left: 15px;
      }

      .card {
        border: 0;
        border-radius: 0.1875rem;
        display: inline-block;
        position: relative;
        width: 100%;
        margin-bottom: 20px;
        box-shadow: 0 1px 15px 1px rgb(39 39 39 / 10%);
      }

      .table>thead>tr>th, .table>tbody>tr>th, .table>tfoot>tr>th, .table>thead>tr>td, .table>tbody>tr>td, .table>tfoot>tr>td {
        padding: 12px 7px;
        vertical-align: middle;
        position: absolute;
      }

      .table>thead>tr>th {
        border-bottom-width: 1px;
        font-size: 1.45em;
        font-weight: 300;
        border: 0;
        
    }

    .table td, .table th {
      padding: .75rem;
      vertical-align: top;
      border-top: 1px solid #dee2e6;
    }

    .font-weight-bold {
      font-weight: 700!important;
    }

    .text-capitalize {
      text-transform: capitalize!important;
    }

    h6, .h6 {
        font-size: 1em;
        font-weight: 700;
        text-transform: uppercase;
        line-height: 0.2;
        margin-top:2px !important;
        margin-bottom:5px !important;
    }

    .text-right {
        text-align: right!important;
    }

    .pl-0, .px-0 {
        padding-left: 0!important;
    }

    .pr-0, .px-0 {
      padding-right: 0!important;
    }

    th {
      text-align: inherit;
      text-align: -webkit-match-parent;
    }

    .text-center {
      text-align: center!important;
    }

    .row {
      -ms-flex-wrap: wrap;
      flex-wrap: wrap;
      margin-right: -15px;
      margin-left: -15px;
    }

    .card .card-header .card-title {
      margin-top: 10px;
    }

    .card-title {
      margin-bottom: .75rem;
    }

    h4, .h4 {
      font-size: 1.714em;
      /*line-height: 1.45em;*/
      margin-top: 2px !important;
      margin-bottom: 0px !important;
    }

    h5, .h5 {
      font-size: 1.57em;
      line-height: 1.4em;
      margin-bottom: 2px !important;
      margin-top:2px !important;
    }

    .font-weight-light {
      font-weight: 300!important;
      font-family: 'Montserrat', 'Helvetica Neue', Arial, sans-serif !important;
    }

    hr {
      margin-top: 1rem;
      margin-bottom: 1rem;
      border: 0;
      border-top: 1px solid rgba(0,0,0,.1);
    }

    .description, .card-description, .footer-big p, .card .footer .stats {
      color: #9A9A9A;
      font-weight: 300;
    }

    .font-weight-bold {
      font-weight: 700!important;
    }

    .mt-3, .my-3 {
      /*margin-top: 1rem!important;*/
    }
      </style>
      </head><body>$html</body></html>";
      $file = fopen("data.txt", "w");
      fwrite($file, "$html");
      fclose($file);
      
      ?>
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
      demo.checkFullPageBackgroundImage();
    });

  </script>
</body>

</html>