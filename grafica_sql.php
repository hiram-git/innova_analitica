<?php
/*Analisis de vencimiento clientes*/
                                    $sql1 = "SELECT SUM(SALDO) AS SALDO, DIASVENCE FROM  (SELECT *, CASE WHEN DIAS <=0 THEN SALDO ELSE 0 END  AS PORVENCER,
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
                                           when TRANSACCMAESTRO.TIPTRAN in (N'PAGxFAC', N'PAGxGIRO',
                                           N'N/CxFAC', N'P/AxFAC', N'N/CxIMP', N'P/AxN/D', N'N/CxGIRO')
                                           then TRANSACCMAESTRO.MONTOTOT else 0 end) as CANCELADO,
                                           BASECLIENTESPROVEEDORES.NUMTEL,
                                           BASECLIENTESPROVEEDORES.ANTICIPOS, (DATEDIFF ('$fec_selec_inv',CAST(TRANSACCMAESTRO.FECVENCS As Date) ) + 1) as  DIAS,            
                                           TRANSACCMAESTRO.COM_FISCAL, TRANSACCMAESTRO.ODC, 
                                    TRANSACCMAESTRO.CONTROL
                                      from ((TRANSACCMAESTRO TRANSACCMAESTRO
                                      inner join BASECLIENTESPROVEEDORES BASECLIENTESPROVEEDORES
                                           on ((BASECLIENTESPROVEEDORES.CODIGO = TRANSACCMAESTRO.CODIGO)
                                           and (BASECLIENTESPROVEEDORES.TIPREG = TRANSACCMAESTRO.TIPREG))))
                                     where ((BASECLIENTESPROVEEDORES.TIPREG = 1)
                                           and TRANSACCMAESTRO.TIPTRAN in (N'FAC', N'N/D', N'GIRO')
                                           and (CAST(TRANSACCMAESTRO.FECEMISS As Date)  <= '$fec_selec_inv') and (CAST(TRANSACCMAESTRO.FECEMISS As Date)  <= '$fec_selec_inv'))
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
                                    
                                    where saldo>0 AND fecha<='$fec_selec_inv'
                                    order by fecha) AS BUSQUEDAS
                                    GROUP BY DIASVENCE";
                                    //echo $sql1;
                                    $result1 = $conn->query($sql1);
                                    $monto_total=0;
                                    
                                    if ($result1->num_rows > 0) {
                                        // output data of each row
                                        //$pie_chart_data = array();
                                        $pie_chart_data = "[['Task', 'Hours per Day'],";
                                        while($row1 = $result1->fetch_assoc()) {
                                            $monto_total+=$row1["SALDO"];
                                            //$pie_chart_data[] = array($row1["DIASVENCE"],(double)$row1["SALDO"]);
                                            $pie_chart_data.="['".$row1["DIASVENCE"]."',".(double)$row1["SALDO"]."],";
                                            //$pie_chart_link[] = array($row1["DIASVENCE"]);
                                        }  
                                        $pie_chart_data.= "]";
                                        //$pie_chart_data = json_encode($pie_chart_data);   
                                    }else{
                                      $pie_chart_data ="";
                                      /*$pie_chart_data[] = array('sin data',1);
                                      $pie_chart_data = json_encode($pie_chart_data);   */
                                    }
                                    //echo($pie_chart_data);                        
                                    ?>
                                    
<?php
/*Analisis de vencimiento proveedores*/
                                    $sql1 = "SELECT  SUM(SALDO) AS SALDO, DIASVENCE FROM (


                                      SELECT *, CASE WHEN DIAS <=0 THEN SALDO ELSE 0 END  AS PORVENCER,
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
                                                                                 when TRANSACCMAESTRO.TIPTRAN in (N'PAGxFAC', N'N/DxFAC',
                                                                                 N'P/AxFAC', N'N/DxIMP', N'PAGxGIRO', N'N/DxGIRO')
                                                                                 then TRANSACCMAESTRO.MONTOTOT else 0 end) as CANCELADO,
                                                                                 BASECLIENTESPROVEEDORES.NUMTEL,
                                                                                 BASECLIENTESPROVEEDORES.ANTICIPOS, (DATEDIFF ('$fec_selec_inv',CAST(TRANSACCMAESTRO.FECVENCS As Date) ) + 1) as    DIAS,            
                                                                                 TRANSACCMAESTRO.COM_FISCAL, TRANSACCMAESTRO.ODC, 
                                                                          TRANSACCMAESTRO.CONTROL,BASECLIENTESPROVEEDORES.NOMBRE AS PROVEEDOR
                                                                            from ((TRANSACCMAESTRO TRANSACCMAESTRO
                                                                            inner join BASECLIENTESPROVEEDORES BASECLIENTESPROVEEDORES
                                                                                 on ((BASECLIENTESPROVEEDORES.CODIGO = TRANSACCMAESTRO.CODIGO)
                                                                                 and (BASECLIENTESPROVEEDORES.TIPREG = TRANSACCMAESTRO.TIPREG))))
                                                                           where ((BASECLIENTESPROVEEDORES.TIPREG = 0)
                                                                                 and TRANSACCMAESTRO.TIPTRAN in (N'FAC', N'N/C', N'GIRO')
                                                                                 and (CAST(TRANSACCMAESTRO.FECEMISS As Date)  <= '$fec_selec_inv') and (CAST(TRANSACCMAESTRO.FECEMISS As Date)  <= '$fec_selec_inv'))  AND TRANSACCMAESTRO.MONTOSAL>0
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
                                                                          
                                                                          where saldo>0 AND fecha<='$fec_selec_inv'
                                                                          order by fecha) as B
                                                                          
                                                                          GROUP BY DIASVENCE";
                                    $result1 = $conn->query($sql1);
                                    $monto_total2=0;
                                    
                                    if ($result1->num_rows > 0) {
                                        // output data of each row
                                        $pie_chart_data2 = array();
                                        while($row1 = $result1->fetch_assoc()) {
                                            $monto_total2+=$row1["SALDO"];
                                            $pie_chart_data2[] = array($row1["DIASVENCE"], (double)$row1["SALDO"]);
                                        }  
                                        $pie_chart_data2 = json_encode($pie_chart_data2);   
                                    }else{
                                      //$pie_chart_data2 ="";
                                      $pie_chart_data2[] = array('sin data',1);
                                      $pie_chart_data2 = json_encode($pie_chart_data2);  
                                    }
                                    //echo($pie_chart_data2);                        
                                    ?>

<?php
$fec_mes=date("m", strtotime($fec_selec));
$fec_anio=date("Y", strtotime($fec_selec));
/*datos de grafica ventas por vendedores*/
$sql1 = "SELECT
bv.CODVEN,
bv.NOMBRE,
sum((
    CASE
        
        WHEN ( t1.TIPTRAN = N'FAC' ) THEN
        1 ELSE - 1 
      END * td.TOTAL 
    )) AS VENTAS 
FROM
TRANSACCMAESTRO t1
INNER JOIN TRANSACCDETALLES td ON ((
    td.CONTROL = t1.CONTROL 
    ) 
AND ( td.TIPREG = t1.TIPREG ))
LEFT JOIN BASEVENDEDORES bv ON t1.CODVEN = bv.CODVEN 
WHERE
( td.TIPREG = 1 ) 
AND t1.TIPTRAN IN ( N'FAC', N'DEVxFAC' ) 
AND t1.TIPODOC = 0 
AND MONTH (
CAST( t1.FECEMISS AS Date )) = '$fec_mes'
AND YEAR (
CAST( t1.FECEMISS AS Date )) = '$fec_anio'
GROUP BY
bv.CODVEN 
ORDER BY
VENTAS DESC 
LIMIT 10";
  $result1 = $conn->query($sql1);

  
  $colors=array('#0F4F8D','#2B85C1','#CE93D8','#F44336','#F2C38D','#E6AC03','#81C784','#4DD0E1','#FF8A65','#2B85C1','#F09B35','#90CAF9','#66BB6A');
  if ($result1->num_rows > 0) {
      // output data of each row
      $i=0;
      $bar_chart_ventas_vendedor = "[['Element', '', { role: 'style' } ],";
      while($row1 = $result1->fetch_assoc()) {
          $nom_dept = str_replace("'", "", $row1["NOMBRE"]);
          $bar_chart_ventas_vendedor.= "['".$nom_dept."', ".(double)$row1["VENTAS"].", '".$colors[$i]."'],";
          $i++;
      }  

      $bar_chart_ventas_vendedor.="]";
  }else{
    $bar_chart_ventas_vendedor ="";
  }
  
  //echo ($bar_chart_ventas_vendedor);
?>

<?php
$fec_mes=date("m", strtotime($fec_selec));
$fec_anio=date("Y", strtotime($fec_selec));
/*datos de grafica top ten departamentos*/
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

  and month(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_mes' and
 year(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_anio'
   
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

GROUP BY DEPARTAMENTO ORDER BY VENTAS  DESC limit 10";
  $result1 = $conn->query($sql1);

  //echo "$sql1";
  //echo " -- ".$_SESSION['idanalitica'];
  //$monto_total2=0;
  
  $colors=array('#0F4F8D','#2B85C1','#CE93D8','#F44336','#F2C38D','#E6AC03','#81C784','#4DD0E1','#FF8A65','#2B85C1','#F09B35','#90CAF9','#66BB6A');
  if ($result1->num_rows > 0) {
      // output data of each row
      $i=0;
      //$bar_chart_data1 = array();
      $bar_chart_data1 = "[['Element', '', { role: 'style' } ],";
      while($row1 = $result1->fetch_assoc()) {
          //$nom_dept=$row1["DEPARTAMENTO"].replaceAll("'", '%27');
          $nom_dept = str_replace("'", "", $row1["DEPARTAMENTO"]);
         // $bar_chart_data1[] = array($row1["DEPARTAMENTO"], (double)$row1["VENTAS"], $colors[$i]);
          $bar_chart_data1.= "['".$nom_dept."', ".(double)$row1["VENTAS"].", '".$colors[$i]."'],";
          $i++;
      }  

      $bar_chart_data1.="]";
      //$bar_chart_data1 = json_encode($bar_chart_data1);   
      //$bar_chart_data1 = substr($bar_chart_data1, 0, -1);
      //$bar_chart_data1 = substr($bar_chart_data1, 1);
  }else{
    $bar_chart_data1 ="";
    /*$bar_chart_data1[] = array('sin data',1,'');
    $bar_chart_data1 = json_encode($bar_chart_data1);  
    $bar_chart_data1 = substr($bar_chart_data1, 0, -1);
    $bar_chart_data1 = substr($bar_chart_data1, 1);*/
  }
  
  //echo ($bar_chart_data1);
?>

<?php
/*datos de grafica top ten de productos*/
$sql1 = "SELECT CODIGO, DESCRIPCION, SUM(CANTIDADES) AS CANTIDADES, SUM(VENTAS) AS VENTAS, SUM(COSTOS) AS COSTOS, SUM(VENTAS-COSTOS) AS UTILIDAD from (select CAST(TRANSACCMAESTRO.FECEMISS As Date) as FECHA,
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

  and month(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_mes' and
 year(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_anio'
   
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

GROUP BY CODIGO, DESCRIPCION ORDER BY VENTAS  DESC limit 10";
  $result1 = $conn->query($sql1);
  //$monto_total2=0;
  
  $colors=array('#235CA3','#7FCFB6','#CAECE3','#424242','#02B2C9','#235CA3','#7FCFB6','#CAECE3','#424242','#02B2C9','#235CA3','#7FCFB6','#CAECE3','#424242','#02B2C9');
  if ($result1->num_rows > 0) {
      // output data of each row
      $i=9;
      //$bar_chart_data2 = array();
      $bar_chart_data2 = "[['Element', '', { role: 'style' } ],";
      while($row1 = $result1->fetch_assoc()) {
          $nom_dept = str_replace("'", "", $row1["DESCRIPCION"]);
          //$bar_chart_data2[] = array(substr($row1["DESCRIPCION"], 0, 50), (double)$row1["VENTAS"], $colors[$i]);
          $bar_chart_data2.= "['".substr($nom_dept, 0, 50)."', ".(double)$row1["VENTAS"].", '".$colors[$i]."'],";
          $i--;
      }  

      $bar_chart_data2.="]";
      //$bar_chart_data2 = json_encode($bar_chart_data2);   
      //$bar_chart_data2 = substr($bar_chart_data2, 0, -1);
      //$bar_chart_data2 = substr($bar_chart_data2, 1);
  }else{
    $bar_chart_data2 ="";
    //$bar_chart_data2[] = array('sin data',1,'');
    //$bar_chart_data2 = json_encode($bar_chart_data2);  
    //$bar_chart_data2 = substr($bar_chart_data2, 0, -1);
    //$bar_chart_data2 = substr($bar_chart_data2, 1);
  }
  
  //echo($bar_chart_data2);  
?>

<?php
// extrayendo data para la grafica cuentas por cobrar
$sql1 = "SELECT  * FROM (select 
         
SUM(

    IF(
                 TRANSACCMAESTRO.TIPTRAN in ('FAC',
                 'N/D', 'GIRO') ,
                TRANSACCMAESTRO.MONTOTOT
                 , 0
            )
            
    +
    
    IF(
                 TRANSACCMAESTRO.TIPTRAN in (N'PAGxFAC',
                 'PAGxGIRO', 'N/CxFAC', 'P/AxFAC',
                 'N/CxIMP', 'P/AxN/D', 'N/CxGIRO') ,
                    TRANSACCMAESTRO.MONTOTOT *-1
                    , 0
                    )

)  as SALDO,
       BASECLIENTESPROVEEDORES.NOMBRE AS CLIENTE
  from (TRANSACCMAESTRO TRANSACCMAESTRO
  inner join BASECLIENTESPROVEEDORES
       BASECLIENTESPROVEEDORES
       on ((BASECLIENTESPROVEEDORES.CODIGO = TRANSACCMAESTRO.CODIGO)
       and (BASECLIENTESPROVEEDORES.TIPREG = TRANSACCMAESTRO.TIPREG)))
  
 where (BASECLIENTESPROVEEDORES.TIPREG = 1)
       and CAST(TRANSACCMAESTRO.FECEMISS As Date)<='$fec_selec_inv'
       and TRANSACCMAESTRO.TIPTRAN in (N'FAC',
       N'N/D', N'GIRO',N'PAGxFAC',
       'PAGxGIRO', 'N/CxFAC', 'P/AxFAC',
       'N/CxIMP', 'P/AxN/D', 'N/CxGIRO') 
group by 
       BASECLIENTESPROVEEDORES.NOMBRE

             HAVING SUM(

    IF(
                 TRANSACCMAESTRO.TIPTRAN in ('FAC',
                 'N/D', 'GIRO') ,
                TRANSACCMAESTRO.MONTOTOT
                 , 0
            )
+
    IF(
                 TRANSACCMAESTRO.TIPTRAN in (N'PAGxFAC',
                 'PAGxGIRO', 'N/CxFAC', 'P/AxFAC',
                 'N/CxIMP', 'P/AxN/D', 'N/CxGIRO') ,
                    TRANSACCMAESTRO.MONTOTOT *-1
                    , 0
                    )

)>0) AS A
             ORDER BY SALDO DESC limit 10";

  //echo $sql1;
  $result1 = $conn->query($sql1);
  //$monto_total2=0;
  
  $colors=array('#203864','#2B6BA9','#649FD7','#203864','#2B6BA9','#649FD7','#203864','#2B6BA9','#649FD7','#203864','#2B6BA9','#649FD7','#66BB6A');
  if ($result1->num_rows > 0) {
      // output data of each row
      $i=9;
      //$bar_chart_data3 = array();
      $bar_chart_data3 = "[['Element', '', { role: 'style' } ],";
      while($row1 = $result1->fetch_assoc()) {
        $bar_chart_data3.= "['".$row1["CLIENTE"]."', ".(double)$row1["SALDO"].", '".$colors[$i]."'],";
        //$bar_chart_data3[] = array(substr($row1["CLIENTE"], 0, 50), (double)$row1["SALDO"], $colors[$i]);
          $i--;
      }  
      $bar_chart_data3.="]";
      //$bar_chart_data3 = json_encode($bar_chart_data3);   
      //$bar_chart_data3 = substr($bar_chart_data3, 0, -1);
      //$bar_chart_data3 = substr($bar_chart_data3, 1);
  }else{
    $bar_chart_data3 ="";
    /*$bar_chart_data3[] = array('sin data',1,'');
    $bar_chart_data3 = json_encode($bar_chart_data3);  
    $bar_chart_data3 = substr($bar_chart_data3, 0, -1);
    $bar_chart_data3 = substr($bar_chart_data3, 1);*/
  }
  
  //echo($bar_chart_data2);  
?>

<?php
// extrayendo data para la grafica cuentas por pagar
$sql1 = "SELECT  * FROM (select 
         
SUM(

    IF(
                 TRANSACCMAESTRO.TIPTRAN in ('FAC',
                 'N/C', 'GIRO') ,
                TRANSACCMAESTRO.MONTOTOT
                 , 0
            )
            
    +
    
    IF(
                 TRANSACCMAESTRO.TIPTRAN in ('PAGxFAC', 
                'N/DxFAC','P/AxFAC','N/DxIMP','PAGxGIRO','N/DxGIRO') ,
                    TRANSACCMAESTRO.MONTOTOT *-1
                    , 0
                    )

)  as SALDO,
       BASECLIENTESPROVEEDORES.NOMBRE AS CLIENTE
  from (TRANSACCMAESTRO TRANSACCMAESTRO
  inner join BASECLIENTESPROVEEDORES
       BASECLIENTESPROVEEDORES
       on ((BASECLIENTESPROVEEDORES.CODIGO = TRANSACCMAESTRO.CODIGO)
       and (BASECLIENTESPROVEEDORES.TIPREG = TRANSACCMAESTRO.TIPREG)))
  
 where (BASECLIENTESPROVEEDORES.TIPREG = 0)
       and CAST(TRANSACCMAESTRO.FECEMISS As Date)<='$fec_selec_inv'
       and TRANSACCMAESTRO.TIPTRAN in ('FAC',
                 'N/C', 'GIRO','PAGxFAC', 
                'N/DxFAC','P/AxFAC','N/DxIMP','PAGxGIRO','N/DxGIRO') 
group by 
       BASECLIENTESPROVEEDORES.NOMBRE

             HAVING SUM(

    IF(
                TRANSACCMAESTRO.TIPTRAN in ('FAC',
                 'N/C', 'GIRO')  ,
                TRANSACCMAESTRO.MONTOTOT
                 , 0
            )
+
    IF(
                 TRANSACCMAESTRO.TIPTRAN in ('PAGxFAC', 
                'N/DxFAC','P/AxFAC','N/DxIMP','PAGxGIRO','N/DxGIRO')  ,
                    TRANSACCMAESTRO.MONTOTOT *-1
                    , 0
                    )

)>0) AS A
             ORDER BY SALDO DESC limit 10";
  $result1 = $conn->query($sql1);
  //$monto_total2=0;
  //echo $sql1;
  $colors=array('#203864','#2B6BA9','#649FD7','#203864','#2B6BA9','#649FD7','#203864','#2B6BA9','#649FD7','#203864','#2B6BA9','#649FD7','#66BB6A');
  if ($result1->num_rows > 0) {
      // output data of each row
      $i=0;
      //$bar_chart_data4 = array();
      $bar_chart_data4 = "[['Element', '', { role: 'style' } ],";
      while($row1 = $result1->fetch_assoc()) {
          //$bar_chart_data4[] = array(substr($row1["CLIENTE"], 0, 50), (double)$row1["SALDO"], $colors[$i]);
          $bar_chart_data4.= "['".substr($row1["CLIENTE"], 0, 50)."', ".(double)$row1["SALDO"].", '".$colors[$i]."'],";
          $i++;
      }  
      $bar_chart_data4.="]";
      /*$bar_chart_data4 = json_encode($bar_chart_data4);   
      $bar_chart_data4 = substr($bar_chart_data4, 0, -1);
      $bar_chart_data4 = substr($bar_chart_data4, 1);*/
  }else{
    $bar_chart_data4 ="";
    /*$bar_chart_data4[] = array('sin data',1,'');
    $bar_chart_data4 = json_encode($bar_chart_data4);  
    $bar_chart_data4 = substr($bar_chart_data4, 0, -1);
    $bar_chart_data4 = substr($bar_chart_data4, 1);*/
  }
  
  //echo($bar_chart_data2);  
?>


<?php
// extrayendo data para la grafica venta versus utilidad
$sql1 = "SELECT CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME)  as Fecha, IFNULL(SUM((s.MONTOSUB)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Monto, IFNULL(SUM((s.MONTOIMP)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Impuesto, IFNULL(SUM((s.MONTOTOT)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Total, IFNULL(SUM((s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as Costo, IFNULL(SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as 'Utilidad', IFNULL(100*SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)) / IFNULL(NULLIF(SUM(s.MONTOSUB*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0),1),0) as 'PUtilidad' FROM TRANSACCMAESTRO s  
WHERE (SELECT m.PARAMMESESAPROCESAR FROM MINERVA_CONFIG m WHERE m.CODMOBILEUSER = '".$_SESSION['iduser']."' LIMIT 1) > ((YEAR('$fec_selec_inv')-YEAR(s.FECEMISS))*12)+(MONTH('$fec_selec_inv')-MONTH(s.FECEMISS)) AND s.TipTran in ('FAC','DEVxFAC') AND (s.TIPREG = 1) AND (s.TIPODOC = 0)

AND CAST(s.FECEMISS AS DATE)    BETWEEN DATE_ADD('$fec_selec_inv', INTERVAL -11 MONTH) AND '$fec_selec_inv'
GROUP BY CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME) 
ORDER BY CAST((CONCAT(CONVERT(YEAR(s.FECEMISS), CHAR), '-', CONVERT(MONTH(s.FECEMISS), CHAR), '-1')) AS DATETIME)  ASC  ";
  $result1 = $conn->query($sql1);
  //$monto_total2=0;
  
  $colors=array('#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF','#F96332','#2CA8FF');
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
  
  //echo($column_chart_data);  
?>

<?php
// extrayendo data para la grafica top 10 venta clientes
$sql1 = "SELECT SUM(Monto) AS Monto, Cliente FROM (SELECT CAST(s.FECEMISS As Date) as Fecha, s.nombre as Cliente,IFNULL(SUM((s.MONTOSUB)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Monto, IFNULL(SUM((s.MONTOIMP)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Impuesto, 
IFNULL(SUM((s.MONTOTOT)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) AS Total,
IFNULL(SUM((s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as Costo,
IFNULL(SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0) as 'Utilidad', 
IFNULL(100*SUM((s.MONTOSUB-s.MONTOCOS)*(ABS(6-CHAR_LENGTH(s.TipTran))-2)) / IFNULL(NULLIF(SUM(s.MONTOSUB*(ABS(6-CHAR_LENGTH(s.TipTran))-2)),0),1),0) as 'PUtilidad'
FROM TRANSACCMAESTRO s  
WHERE  (SELECT m.PARAMDIASAPROCESAR FROM MINERVA_CONFIG m WHERE m.CODMOBILEUSER = '".$_SESSION['iduser']."'  LIMIT 1) > DATEDIFF('$fec_selec_inv',s.FECEMISS) AND  s.TipTran in ('FAC','DEVxFAC') AND (s.TIPREG = 1) AND (s.TIPODOC = 0) 
AND YEAR(CAST(s.FECEMISS As Date)) = '$fec_anio'
AND MONTH(CAST(s.FECEMISS As Date)) = '$fec_mes'
GROUP BY CAST(s.FECEMISS As Date)  , s.nombre
ORDER BY CAST(s.FECEMISS As Date) DESC  , s.codigo) AS BUSQUEDAS
                                    GROUP BY Cliente ORDER BY Monto DESC limit 10";
  $result1 = $conn->query($sql1);
  //$monto_total2=0;
  
  $colors=array('#04B4AE','#01A9DB','#4971D0','#966ACC','#C960BD','#FA8258','#FEAC18','#F8D265','#FBE399','#6E6E6E');
  if ($result1->num_rows > 0) {
      // output data of each row
      $i=0;
      //$column_chart_data1 = array();
      $column_chart_data1 = "[['Clientes', 'Ventas', { role: 'annotation'} , { role: 'style' }],";
      while($row1 = $result1->fetch_assoc()) {
          //$date_ = date_create($row1["Fecha"]);
          //$fec_ = date_format($date_, 'M-Y');
          //$column_chart_data1[] = array($row1["Cliente"],(double)$row1["Monto"],number_format($row1["Monto"],2), $colors[$i]);
          //['2012',  900,'900',      390, '390'],
          $column_chart_data1.= "['".$row1["Cliente"]."',".(double)$row1["Monto"].",'".number_format($row1["Monto"],2)."', '".$colors[$i]."'],";        
          $i++;
      }  
      $column_chart_data1.= "]";

      //$column_chart_data1 = json_encode($column_chart_data1); 
      //$column_chart_data1 = substr($column_chart_data1, 0, -1);
      //$column_chart_data1 = substr($column_chart_data1, 1);  
  }else{
    $column_chart_data1 ="";
  }
  
  //echo($column_chart_data1);  
?>

<?php
// extrayendo data para credito contado
$data_money_varios=array();
$sql1 = "SELECT Venta, sum(monto) as monto  from (

    SELECT CAST(TRANSACCMAESTRO.fecemiss AS DATE) as Fecha, ifnull(
        ( montoefe + montoche + montotar + montoinstru1 + montoinstru2 + montopa ) - (cambio),  0) *
        (CASE WHEN TRANSACCMAESTRO.tiptran = 'FAC' THEN 1 ELSE -1 END) AS Monto , 'Contado' as Venta
    FROM TRANSACCMAESTRO 
    WHERE TRANSACCMAESTRO.tiptran IN (N'FAC', N'DEVxFAC')  
          AND (TRANSACCMAESTRO.tipreg = 1) 
          AND TRANSACCMAESTRO.tipodoc = 0
           and month(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_mes' and
     year(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_anio'
    UNION ALL
    
    SELECT  CAST(TRANSACCMAESTRO.fecemiss AS DATE) as Fecha, ifnull(ifnull(montotot, 0) - 
            (montoefe + montoche + montotar + montoinstru1 + montoinstru2 + montopa- (cambio)), 0)  *
        (CASE WHEN TRANSACCMAESTRO.tiptran = 'FAC' THEN 1 ELSE -1 END) AS Monto , 'Credito' as Venta
    FROM TRANSACCMAESTRO 
    WHERE TRANSACCMAESTRO.tiptran IN (N'FAC', N'DEVxFAC')  
          AND (TRANSACCMAESTRO.tipreg = 1) 
          AND TRANSACCMAESTRO.tipodoc = 0
            and month(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_mes' and
     year(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_anio') as a
          group by venta";
//echo $sql1;   
$result1 = $conn->query($sql1);
if ($result1->num_rows > 0) {
      $monto_tot=0;
      while($row1 = $result1->fetch_assoc()) {
        $monto_tot+=$row1["monto"];
        $data_money_varios += [$row1["Venta"] => $row1["monto"]];    
      }  
      
      if (array_key_exists('Credito', $data_money_varios)) {
        if(($data_money_varios['Credito']>0) AND ($monto_tot>0)){
          $porcentaje_credito=round(($data_money_varios['Credito']*100)/$monto_tot);
          $data_money_varios += ["porcentaje_credito" => $porcentaje_credito];
        }else{
          $data_money_varios += ["Credito" => "0"]; 
          $data_money_varios += ["porcentaje_credito" => 0];
        }
      }else{
        $data_money_varios += ["Credito" => "0"]; 
        $data_money_varios += ["porcentaje_credito" => 0];
      }

      if (array_key_exists('Contado', $data_money_varios)) {
        if(($data_money_varios['Contado']>0) AND ($monto_tot>0)){
          $porcentaje_contado=round(($data_money_varios['Contado']*100)/$monto_tot);
          $data_money_varios += ["porcentaje_contado" => $porcentaje_contado];
        }else{
          $data_money_varios += ["Contado" => "0"];  
          $data_money_varios += ["porcentaje_contado" => 0];
        }
      }else{
        $data_money_varios += ["Contado" => "0"];  
        $data_money_varios += ["porcentaje_contado" => 0];
      }
}else{
  $data_money_varios += ["Credito" => "0"]; 
  $data_money_varios += ["Contado" => "0"];  
  $data_money_varios += ["porcentaje_credito" => 0];
  $data_money_varios += ["porcentaje_contado" => 0];
}
  //var_dump($data_money_varios);
?>


<?php
// extrayendo data de servicio y productos
//$data_money_varios=array();
$sql1 = "SELECT (CASE WHEN TRANSACCDETALLES.TIPINV=0 THEN 'Productos' else 'Servicios' end ) as Tipo,
sum(case when TRANSACCMAESTRO.TIPTRAN = 'FAC' then 1 else - 1 end * TRANSACCDETALLES.TOTAL) as Monto
  from TRANSACCMAESTRO 
  inner join BASECLIENTESPROVEEDORES
       on BASECLIENTESPROVEEDORES.CODIGO = TRANSACCMAESTRO.CODIGO
       and BASECLIENTESPROVEEDORES.TIPREG = TRANSACCMAESTRO.TIPREG
  inner join TRANSACCDETALLES 
       on TRANSACCDETALLES.CONTROL = TRANSACCMAESTRO.CONTROL
       and TRANSACCDETALLES.TIPREG = TRANSACCMAESTRO.TIPREG
 where BASECLIENTESPROVEEDORES.TIPREG = 1 AND TRANSACCDETALLES.TIPTRAN IN ('FAC' ,'DEVxFAC')  AND   
 month(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_mes' and
 year(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_anio'
   
group by CASE WHEN TRANSACCDETALLES.TIPINV=0 THEN 'Productos'   else 'Servicios' end
ORDER BY Tipo";
    
$result1 = $conn->query($sql1);
if ($result1->num_rows > 0) {
    $monto_tot=0;
      while($row1 = $result1->fetch_assoc()) {
        $monto_tot+=$row1["Monto"];
        $data_money_varios += [$row1["Tipo"] => $row1["Monto"]];    
      }   

      if (array_key_exists('Productos', $data_money_varios)) {
        if($data_money_varios['Productos']>0){
          $porcentaje_prod=round(($data_money_varios['Productos']*100)/$monto_tot);
          $data_money_varios += ["porcentaje_prod" => $porcentaje_prod];
        }else{
          $data_money_varios += ['Productos' => "0"]; 
          $data_money_varios += ["porcentaje_prod" => 0];
        }
      }else{
        $data_money_varios += ['Productos' => "0"]; 
        $data_money_varios += ["porcentaje_prod" => 0];
      }

      if (array_key_exists('Servicios', $data_money_varios)) {
        if($data_money_varios['Servicios']>0){
          $porcentaje_serv=round(($data_money_varios['Servicios']*100)/$monto_tot);
          $data_money_varios += ["porcentaje_serv" => $porcentaje_serv];
        }else{
          $data_money_varios += ['Servicios' => "0"]; 
          $data_money_varios += ["porcentaje_serv" => 0];
        }
      }else{
        $data_money_varios += ['Servicios' => "0"]; 
        $data_money_varios += ["porcentaje_serv" => 0];
      }
}else{
  $data_money_varios += ['Productos' => "0"]; 
  $data_money_varios += ['Servicios' => "0"]; 
  $data_money_varios += ["porcentaje_prod" => 0];
  $data_money_varios += ["porcentaje_serv" => 0];
}
//var_dump($data_money_varios);
?>

<?php
// extrayendo data de costo utilidad
//$data_money_varios=array();
$sql1 = "SELECT 'Costo' as Tipo, sum(case when
TRANSACCMAESTRO.TIPTRAN in ('FAC',
'DEVxFAC') then (case when
(TRANSACCMAESTRO.TIPTRAN = 'FAC') then
1 else - 1 end *
TRANSACCMAESTRO.MONTOCOS) else 0
end) as Monto

from TRANSACCMAESTRO TRANSACCMAESTRO
where TRANSACCMAESTRO.TIPTRAN IN ('FAC','DEVxFAC')
 and (TRANSACCMAESTRO.TIPREG = 1)
 and (TRANSACCMAESTRO.TIPODOC = 0)
and month(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_mes' and
year(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_anio'
UNION ALL
 
select 'Utilidad' as Tipo , sum(case when
TRANSACCMAESTRO.TIPTRAN in ('FAC',
'DEVxFAC') then (case when
(TRANSACCMAESTRO.TIPTRAN = 'FAC') then
1 else - 1 end *
(TRANSACCMAESTRO.MONTOSUB -
TRANSACCMAESTRO.MONTOCOS)) else 0
end) as Monto
from TRANSACCMAESTRO TRANSACCMAESTRO
where TRANSACCMAESTRO.TIPTRAN IN ('FAC','DEVxFAC')
 and (TRANSACCMAESTRO.TIPREG = 1)
 and (TRANSACCMAESTRO.TIPODOC = 0)

and month(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_mes' and
year(CAST(TRANSACCMAESTRO.FECEMISS As Date)) = '$fec_anio'";
    
$result1 = $conn->query($sql1);
if ($result1->num_rows > 0) {
    $monto_tot=0;
      while($row1 = $result1->fetch_assoc()) {
        $monto_tot+=$row1["Monto"];
        $data_money_varios += [$row1["Tipo"] => $row1["Monto"]];    
      }  
      
      if (array_key_exists('Costo', $data_money_varios)) {
        if($data_money_varios['Costo']>0){
          $porcentaje_costo=round(($data_money_varios['Costo']*100)/$monto_tot);
          $data_money_varios += ["porcentaje_costo" => $porcentaje_costo];
        }else{
          $data_money_varios += ["Costo" => "0"];  
          $data_money_varios += ["porcentaje_costo" => 0];
        }
      }else{
        $data_money_varios += ["Costo" => "0"];  
        $data_money_varios += ["porcentaje_costo" => 0];
      }

      if (array_key_exists('Utilidad', $data_money_varios)) {
        if($data_money_varios['Utilidad']>0){
          $porcentaje_util=round(($data_money_varios['Utilidad']*100)/$monto_tot);
          $data_money_varios += ["porcentaje_util" => $porcentaje_util];
        }else{
          $data_money_varios += ["Utilidad" => "0"]; 
          $data_money_varios += ["porcentaje_util" => 0];
        }
      }else{
        $data_money_varios += ["Utilidad" => "0"]; 
        $data_money_varios += ["porcentaje_util" => 0];
      }
}else{
  $data_money_varios += ["Costo" => "0"];  
  $data_money_varios += ["Utilidad" => "0"]; 
  $data_money_varios += ["porcentaje_costo" => 0];
  $data_money_varios += ["porcentaje_util" => 0];
}
//var_dump($data_money_varios);
?>