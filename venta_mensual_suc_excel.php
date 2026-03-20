<?php
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0&#8243;");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0&#8243;");
header("content-disposition: attachment;filename=Reporte_venta_mensual.xls");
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
                                echo "";        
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
                            echo "";    
                            ?>
  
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