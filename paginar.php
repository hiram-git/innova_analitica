<?php
    class Paginar {
    
        private $conexion;
        private $limite = 10;
        private $pagina;
        private $consulta;
        private $total;

        public function __construct($conex, $cons) {     
            $this->conexion = $conex;
            $this->consulta = $cons;
            $respuesta = $this->conexion->query($this->consulta);
            $this->total = $respuesta->num_rows; 
            
            //echo $respuesta->num_rows;
        }

        public function getDatos($p) {   
            if($this->limite>$this->total){
                $this->limite=$this->limite-($this->limite-$this->total);
            }

            $this->pagina = $p;
            $inicio = ( $this->pagina - 1 ) * $this->limite ;
                
            if($inicio < 0){
                $inicio = 0;
                $this->pagina = 1;
                
            }
            //echo "$inicio fsf";
            if($inicio > ($this->total-$this->limite)){
                $inicio = $this->total-$this->limite;
                $this->pagina = $this->pagina-1;
            }

            $consultar = $this->consulta.' limit '.$inicio.','.$this->limite;
            //echo "$consultar";
            $respuesta = $this->conexion->query($consultar);   

            while($row = $respuesta->fetch_assoc()) 
                $resultados[]  = $row;
                
            $result = new stdclass();
            $result->pagina = $this->pagina;
            $result->limite = $this->limite;
            $result->total = $this->total;
            $result->datos = $resultados;

            return $result;
        }
        
        public function registro_total(){
            return $this->total;
        }

        public function crearLinks( $enlaces, $almacen_var, $precio_var, $util1, $util2, $buscar, $order_var) {
            $ultimo  = ceil( $this->total / $this->limite);
            $comienzo = (($this->pagina - $enlaces) > 0) ? $this->pagina-$enlaces : 1;
            $fin  = (($this->pagina + $enlaces ) < $ultimo) ? $this->pagina+$enlaces : $ultimo;
            $clase = ($this->pagina == 1) ? "paginate_button page-item disabled" : "paginate_button page-item previous";
            $html = '<li class="'.$clase.'"><a class="paginate_button page-item page-link" href="?limit='.$this->limite.'&page='.($this->pagina-1).'&almacen_var='.$almacen_var.'&precio_var='.$precio_var.'&util1='.$util1.'&util2='.$util2.'&buscar='.$buscar.'&order_var='.$order_var.'"><i class="now-ui-icons arrows-1_minimal-left"></i></a></li>';
                
            if($comienzo > 1) {
                $html  .= '<li><a class="paginate_button page-item page-link" href="?limit='.$this->limite.'&page=1&almacen_var='.$almacen_var.'&precio_var='.$precio_var.'&util1='.$util1.'&util2='.$util2.'&buscar='.$buscar.'&order_var='.$order_var.'">1</a></li>';
                $html  .= '<li class="paginate_button page-item disabled"><span>...</span></li>';
            }
                
            for($i = $comienzo ; $i <= $fin; $i++) {
                $clase  = ( $this->pagina == $i ) ? "paginate_button page-item active" : "paginate_button page-item";
                $html  .= '<li class="'.$clase.'"><a class="paginate_button page-item page-link" href="?limit='.$this->limite.'&page='.$i.'&almacen_var='.$almacen_var.'&precio_var='.$precio_var.'&util1='.$util1.'&util2='.$util2.'&buscar='.$buscar.'&order_var='.$order_var.'">'.$i.'</a></li>';
            }
                
            if($fin < $ultimo) {
                $html  .= '<li class="paginate_button page-item disabled"><span>...</span></li>';
                $html  .= '<li><a class="paginate_button page-item page-link" href="?limit='.$this->limite.'&page='.$ultimo.'&almacen_var='.$almacen_var.'&precio_var='.$precio_var.'&util1='.$util1.'&util2='.$util2.'&buscar='.$buscar.'&order_var='.$order_var.'">'.$ultimo.'</a></li>';
            }
                
            $clase  = ( $this->pagina == $ultimo ) ? "paginate_button page-item disabled" : "paginate_button page-item next";
            $html  .= '<li class="'.$clase.'"><a class="paginate_button page-item page-link" href="?limit='.$this->limite.'&page='.($this->pagina+1).'&almacen_var='.$almacen_var.'&precio_var='.$precio_var.'&util1='.$util1.'&util2='.$util2.'&buscar='.$buscar.'&order_var='.$order_var.'"><i class="now-ui-icons arrows-1_minimal-right"></i></a></li>';
            return $html;
        }
    }
?>