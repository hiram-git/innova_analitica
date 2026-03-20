<?php
include("config/db.php");
$filtro=$_POST['topping']
?>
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
                            /*echo "<tr>";
                            echo "<td>".$row1['CLIENTE']."</td>";
                            echo "<td>".$row1['TRAN']."</td>";
                            echo "<td>".$row1['DETALLE']."</td>";
                            echo "<td>".$row1['VENCIMIENTO']."</td>";
                            echo "<td>".$row1['SALDO']."</td>";
                            echo "</tr>";*/
                           //}

                           $output[] = array(
                            $row1['CLIENTE']   => $row1['SALDO'],
                           );
                        }
                        echo json_encode($output);
                    }
                    ?>