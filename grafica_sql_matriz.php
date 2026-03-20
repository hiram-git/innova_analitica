<?php
$pie_chart_data="";
$pie_chart_data2="";
$bar_chart_data1="";
$bar_chart_data2="";
$bar_chart_data3="";
$bar_chart_data4="";
$column_chart_data1="";
// extrayendo data para la grafica venta versus utilidad
if(isset($_GET['nomsuc'])){
  $nomsuc=$_GET['nomsuc'];
  $newstr = str_replace('*', '&', $nomsuc);
  
  $sql1 = "SELECT Fecha, SUM(monto) AS Monto, SUM(utilidad) AS Utilidad, sucursal, nom_sucursal FROM GROUP_vw_ventas WHERE Nom_Sucursal='$newstr' AND Fecha BETWEEN DATE_ADD('$fec_selec_inv', INTERVAL -11 MONTH) AND '$fec_selec_inv' GROUP BY CAST((CONCAT(CONVERT(YEAR(Fecha), CHAR), '-', CONVERT(MONTH(Fecha), CHAR), '-1')) AS DATETIME) ";
}else{
  /*$sql1 = "SELECT CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME)  as Fecha, IFNULL(SUM((s.MONTOSUB)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Monto, IFNULL(SUM((s.MONTOIMP)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Impuesto, IFNULL(SUM((s.MONTOTOT)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Total, IFNULL(SUM((s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as Costo, IFNULL(SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as 'Utilidad', IFNULL(100*SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)) / IFNULL(NULLIF(SUM(s.MONTOSUB*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0),1),0) as 'PUtilidad' FROM GROUP_TRANSACCMAESTRO s  
  WHERE (SELECT m.PARAMMESESAPROCESAR FROM MINERVA_CONFIG m WHERE m.CODMOBILEUSER = '".$_SESSION['iduser']."' LIMIT 1) > ((YEAR('$fec_selec_inv')-YEAR(s.FECEMISS))*12)+(MONTH('$fec_selec_inv')-MONTH(s.FECEMISS)) AND s.TipTran in ('FAC','DEVxFAC') AND (s.TIPREG = 1) AND (s.TIPODOC = 0)
  AND CAST(s.FECEMISS AS DATE) 	BETWEEN DATE_ADD('$fec_selec_inv', INTERVAL -11 MONTH) AND '$fec_selec_inv'
  GROUP BY CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME) 
  ORDER BY CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME)  ASC  ";
*/
  if($_SESSION["tipo_sucursal"]=="Casa Matriz"){
    $sql1 = "SELECT Fecha, SUM(monto) AS Monto, SUM(utilidad) AS Utilidad, sucursal, nom_sucursal FROM GROUP_vw_ventas WHERE Fecha BETWEEN DATE_ADD('$fec_selec_inv', INTERVAL -11 MONTH) AND '$fec_selec_inv' GROUP BY CAST((CONCAT(CONVERT(YEAR(Fecha), CHAR), '-', CONVERT(MONTH(Fecha), CHAR), '-1')) AS DATETIME) ";
  }else{
    $sql1 = "SELECT CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME)  as Fecha, IFNULL(SUM((s.MONTOSUB)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Monto, IFNULL(SUM((s.MONTOIMP)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Impuesto, IFNULL(SUM((s.MONTOTOT)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Total, IFNULL(SUM((s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as Costo, IFNULL(SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as 'Utilidad', IFNULL(100*SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)) / IFNULL(NULLIF(SUM(s.MONTOSUB*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0),1),0) as 'PUtilidad' FROM GROUP_TRANSACCMAESTRO s  
  WHERE (SELECT m.PARAMMESESAPROCESAR FROM MINERVA_CONFIG m WHERE m.CODMOBILEUSER = '".$_SESSION['iduser']."' LIMIT 1) > ((YEAR('$fec_selec_inv')-YEAR(s.FECEMISS))*12)+(MONTH('$fec_selec_inv')-MONTH(s.FECEMISS)) AND s.TipTran in ('FAC','DEVxFAC') AND (s.TIPREG = 1) AND (s.TIPODOC = 0)
  AND CAST(s.FECEMISS AS DATE) 	BETWEEN DATE_ADD('$fec_selec_inv', INTERVAL -11 MONTH) AND '$fec_selec_inv'
  GROUP BY CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME) 
  ORDER BY CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME)  ASC  ";
  }
}

  $result1 = $conn->query($sql1);
  //echo "$sql1";
  //$monto_total2=0;
  
  $colors=array('#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF');
  if($result1){
    if ($result1->num_rows > 0) {
        // output data of each row
        $i=0;
        //$column_chart_data = array();
        $column_chart_data = "[['Year', 'Ventas', { role: 'annotation'} ,'Utilidad', { role: 'annotation'}],";
        while($row1 = $result1->fetch_assoc()) {
            $date_ = date_create($row1["Fecha"]);
            $fec_ = date_format($date_, 'M-Y');
            //$column_chart_data[] = array($fec_,(double)$row1["Monto"],(double)$row1["Monto"],(double)$row1["Utilidad"],(double)$row1["Utilidad"]);
            $column_chart_data.= "['".$fec_."',".(double)$row1["Monto"].",'".number_format($row1["Monto"],2)."',".(double)$row1["Utilidad"].",'".number_format($row1["Utilidad"],2)."'],";
            
            /*[
              ['Year', 'Ventas', { role: 'annotation'} ,'Utilidad', { role: 'annotation'}],
              <?php echo $column_chart_data;?>
          ]*/
            //['2012',  900,'900',      390, '390'],
            $i++;
        }  
        $column_chart_data.= "]";
        //$column_chart_data = json_encode($column_chart_data);   
        //$column_chart_data = substr($column_chart_data, 0, -1);
        //$column_chart_data = substr($column_chart_data, 1);
    }else{
      $column_chart_data ="";
    }
  }else{
    $column_chart_data ="";
  }
  
  
/************************************************************************/
//Ventas En Los Últimos 12 Meses Ampliado X Sucursal
// extrayendo data para la grafica venta x sucursal por mes
if(isset($_GET['nomsuc'])){
  $nomsuc=$_GET['nomsuc'];
  $newstr = str_replace('*', '&', $nomsuc);
  
  $sql1 = "SELECT Fecha, SUM(monto) AS Monto, SUM(utilidad) AS Utilidad, sucursal, nom_sucursal FROM GROUP_vw_ventas WHERE Nom_Sucursal='$newstr' AND Fecha BETWEEN DATE_ADD('$fec_selec_inv', INTERVAL -11 MONTH) AND '$fec_selec_inv' GROUP BY sucursal, CAST((CONCAT(CONVERT(YEAR(Fecha), CHAR), '-', CONVERT(MONTH(Fecha), CHAR), '-1')) AS DATETIME) ";
}else{
  /*$sql1 = "SELECT CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME)  as Fecha, IFNULL(SUM((s.MONTOSUB)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Monto, IFNULL(SUM((s.MONTOIMP)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Impuesto, IFNULL(SUM((s.MONTOTOT)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Total, IFNULL(SUM((s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as Costo, IFNULL(SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as 'Utilidad', IFNULL(100*SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)) / IFNULL(NULLIF(SUM(s.MONTOSUB*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0),1),0) as 'PUtilidad' FROM GROUP_TRANSACCMAESTRO s  
  WHERE (SELECT m.PARAMMESESAPROCESAR FROM MINERVA_CONFIG m WHERE m.CODMOBILEUSER = '".$_SESSION['iduser']."' LIMIT 1) > ((YEAR('$fec_selec_inv')-YEAR(s.FECEMISS))*12)+(MONTH('$fec_selec_inv')-MONTH(s.FECEMISS)) AND s.TipTran in ('FAC','DEVxFAC') AND (s.TIPREG = 1) AND (s.TIPODOC = 0)
  AND CAST(s.FECEMISS AS DATE) 	BETWEEN DATE_ADD('$fec_selec_inv', INTERVAL -11 MONTH) AND '$fec_selec_inv'
  GROUP BY CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME) 
  ORDER BY CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME)  ASC  ";
*/
  if($_SESSION["tipo_sucursal"]=="Casa Matriz"){
    $sql1 = "SELECT Fecha, SUM(monto) AS Monto, SUM(utilidad) AS Utilidad, sucursal, nom_sucursal FROM GROUP_vw_ventas WHERE Fecha BETWEEN DATE_ADD('$fec_selec_inv', INTERVAL -11 MONTH) AND '$fec_selec_inv' GROUP BY sucursal, CAST((CONCAT(CONVERT(YEAR(Fecha), CHAR), '-', CONVERT(MONTH(Fecha), CHAR), '-1')) AS DATETIME) ";
  }else{
    /*$sql1 = "SELECT CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME)  as Fecha, IFNULL(SUM((s.MONTOSUB)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Monto, IFNULL(SUM((s.MONTOIMP)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Impuesto, IFNULL(SUM((s.MONTOTOT)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Total, IFNULL(SUM((s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as Costo, IFNULL(SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as 'Utilidad', IFNULL(100*SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)) / IFNULL(NULLIF(SUM(s.MONTOSUB*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0),1),0) as 'PUtilidad' FROM GROUP_TRANSACCMAESTRO s  
  WHERE (SELECT m.PARAMMESESAPROCESAR FROM MINERVA_CONFIG m WHERE m.CODMOBILEUSER = '".$_SESSION['iduser']."' LIMIT 1) > ((YEAR('$fec_selec_inv')-YEAR(s.FECEMISS))*12)+(MONTH('$fec_selec_inv')-MONTH(s.FECEMISS)) AND s.TipTran in ('FAC','DEVxFAC') AND (s.TIPREG = 1) AND (s.TIPODOC = 0)
  AND CAST(s.FECEMISS AS DATE) 	BETWEEN DATE_ADD('$fec_selec_inv', INTERVAL -11 MONTH) AND '$fec_selec_inv'
  GROUP BY CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME) 
  ORDER BY CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME)  ASC  ";*/
  }
}

//echo "$sql1";
$result1 = $conn->query($sql1);
$arr_suc=array();
$arr_suc_f=array();
if($result1){
  if ($result1->num_rows > 0) {
      $i=0;
		  $temp="";
		  $temp_f="";
		  $column_chart_data7="['Genre',";

      while($row1 = $result1->fetch_assoc()) {
        if($row1["nom_sucursal"]!=$temp){

          $nom_suc = remove_sp_chr($row1["nom_sucursal"]);

          $column_chart_data7.="'".$nom_suc."',{ role: 'annotation' } ,";
          $temp=$row1["nom_sucursal"];
          array_push ($arr_suc, ['Suc'=>$row1["nom_sucursal"]]);
        }
        
        $date_ = date_create($row1["Fecha"]);
        $fec_ = date_format($date_, 'M-Y');
        $temp_f=$fec_;
        if(!in_array($fec_, $arr_suc_f)) {
          array_push ($arr_suc_f, "$fec_");
        }
        /*cargando arreglo de sucursales*/
        $newdata =  array (
          'Fecha'=> $fec_,
          'Monto' => round($row1["Monto"], 2),
          'sucursal' => $row1["sucursal"],
          'nom_sucursal' => "'".$row1["nom_sucursal"]."'"
        );
        
        $md_array[$row1["nom_sucursal"]][] = $newdata;
		  }
		  $column_chart_data7.="{ role: 'annotation' } ],";
	}
}
  
//var_dump($md_array);
$colors=array('#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF');
//var_dump($arr_suc_f);
foreach($arr_suc_f as $key_f => $val_f){
	//echo "$val_ => $bol<br />";
	$cadena_dat="";
	$tot_monto_suc=0;
	foreach($arr_suc as $val_suc){
		/*foreach($md_array as $valor_f => $bola){
			echo "$valor_f --".$bola[0]['Monto']."<br />";
		}*/
		
		for($k=0;$k<=count($arr_suc_f);$k++){
			if(isset($md_array[$val_suc['Suc']][$k]['Fecha'])){
        if($md_array[$val_suc['Suc']][$k]['Fecha']==$val_f){
          $cadena_dat.=$md_array[$val_suc['Suc']][$k]['Monto'].",'".number_format(round($md_array[$val_suc['Suc']][$k]['Monto'], 2), 2)."',";
          $tot_monto_suc+=$md_array[$val_suc['Suc']][$k]['Monto'];
          break;
        }
			}else{
        $cadena_dat.="0.00,'0.00',";
				//$tot_monto_suc+=$md_array[$val_suc['Suc']][$k]['Monto'];
        break;
      }	
		}// fin for 
	}//fin $arr_suc
	$column_chart_data7.="['$val_f', $cadena_dat '".number_format(round($tot_monto_suc,2),2)."'],";
	//echo $md_array["FC PRINT S.A. (POST NET .S.A.)"][1]['Monto'];
  
} //fin $arr_suc_f

//var_dump($arr_suc_f);
//var_dump($arr_suc);
//echo "$column_chart_data7";
//Ventas En Los Últimos 12 Meses Ampliado X Sucursal
/**********************************************************/

$fec_mes=date("m", strtotime($fec_selec));
$fec_anio=date("Y", strtotime($fec_selec));
// extrayendo data para la grafica venta versus utilidad sucursal
$sql1 = "SELECT SUM(monto) AS Monto, SUM(utilidad) AS Utilidad, sucursal, nom_sucursal FROM GROUP_vw_ventas 
WHERE month(CAST(Fecha As Date)) = '$fec_mes' and year(CAST(Fecha As Date)) = '$fec_anio' GROUP BY sucursal";
//echo $sql1;exit;
/*$sql1 = "SELECT SUM(monto) AS Monto, SUM(utilidad) AS Utilidad, sucursal, nom_sucursal FROM GROUP_vw_ventas GROUP BY sucursal";*/
$result1 = $conn->query($sql1);
  //echo "$sql1";
  //$monto_total2=0;
  
  $colors=array('#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF');
  if($result1){
  if ($result1->num_rows > 0) {
      // output data of each row
      $i=0;
      //$column_chart_data = array();
      $max=sizeof($_SESSION['aDatos_id']);
      //var_dump($_SESSION['aDatos_id']);
      $column_chart_data2 = "[['Year', 'Ventas', { role: 'annotation'} ,'Utilidad', { role: 'annotation'}],";

      while($row1 = $result1->fetch_assoc()) {
        $nom_suc = remove_sp_chr($row1["nom_sucursal"]);

        for($i=0; $i<$max; $i++) {
          $k=0; 
          foreach($_SESSION['aDatos_id'][$i] as $key=> $val){
              $k++;

              if($k==1){ // codigo del producto
                $noms=remove_sp_chr($val);
              }else if($k==2){ // nombre del producto
                $nomsid=$val;
              }

              
          }

          if($nom_suc==$noms){
            $idacc=$nomsid;
          }
        }

        
        /*$sql14 = "SELECT * FROM global.CONTROL_ACCESS_SUC WHERE NOM_SUC='$nom_suc' AND TIPO='Sucursal'";
        //echo $sql14;
        $result14 = $conn->query($sql14);
        if($result14){
          //echo "dfdfdf";
          if ($result14->num_rows > 0) {
            //$row14 = $result14->fetch_assoc();
            while($row14 = $result14->fetch_assoc()) {
              $idacc=$row14['ID_ACCESS'];
            }
          }
        }*/
          //$date_ = date_create($row1["Fecha"]);
          //$fec_ = date_format($date_, 'M-Y');
          //$column_chart_data[] = array($fec_,(double)$row1["Monto"],(double)$row1["Monto"],(double)$row1["Utilidad"],(double)$row1["Utilidad"]);
          $column_chart_data2.= "['$nom_suc-$idacc',".(double)$row1["Monto"].",'".number_format($row1["Monto"],2)."',".(double)$row1["Utilidad"].",'".number_format($row1["Utilidad"],2)."'],";
          
          /*[
            ['Year', 'Ventas', { role: 'annotation'} ,'Utilidad', { role: 'annotation'}],
            <?php echo $column_chart_data;?>
         ]*/
          //['2012',  900,'900',      390, '390'],
          $i++;
      }  
      $column_chart_data2.= "]";
      //$column_chart_data = json_encode($column_chart_data);   
      //$column_chart_data = substr($column_chart_data, 0, -1);
      //$column_chart_data = substr($column_chart_data, 1);
  }else{
    $column_chart_data2 ="";
  }
}else{
  $column_chart_data2 ="";
}
  //echo($column_chart_data);  
function remove_sp_chr($str) {
    // Convertir a ASCII, reemplazando caracteres acentuados (á → a, ñ → n, etc.)
    
    // Eliminar caracteres no alfanuméricos, pero conservar espacios y guiones
    $str = preg_replace('/[^a-zA-Z0-9\s-]/', ' ', $str);
    
    // Reemplazar múltiples espacios o guiones por uno solo
    $str = preg_replace('/\s+/', ' ', $str);
    $str = preg_replace('/-+/', '-', $str);
    
    // Eliminar espacios o guiones al inicio y al final
    $str = trim($str, ' -');
    
    return $str;
}
?>