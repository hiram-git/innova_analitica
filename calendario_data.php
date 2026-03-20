<?php
class Calendar {

    private $active_year, $active_month, $active_day;
    private $events = [];
    private $events_tot = [];
    //private $mes_actual_ini;

    public function __construct($date = "") {
        $this->active_year = $date != null ? date('Y', strtotime($date)) : date('Y');
        $this->active_month = $date != null ? date('m', strtotime($date)) : date('m');
        $this->active_day = $date != null ? date('d', strtotime($date)) : date('d');
    }

    public function add_event($txt, $date, $days = 1, $color = '') {
        $color = $color ? ' ' . $color : $color;
        $this->events[] = [$txt, $date, $days, $color];
    }

    public function add_event_tot($txt, $txt2, $color = '') {
        $color = $color ? ' ' . $color : $color;
        $this->events_tot[] = [$txt, $txt2, $color];
    }

    public function __toString() {
        $html= "";
        foreach ($this->events_tot as $event1 => $valores) {
            $html .= "<div style='border:0px solid #ccc;' class='inner'>
            <i class='fa fa-circle' aria-hidden='true' style='color:".$valores[2].";font-size:25px;'></i> ".$valores[1]." <strong style='font-size:20px;'>".$valores[0]."</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            </div>";
        }
        $html .= "";

        $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $num_days = date('t', strtotime($this->active_day . '-' . $this->active_month . '-' . $this->active_year));
        $num_days_last_month = date('j', strtotime('last day of previous month', strtotime($this->active_day . '-' . $this->active_month . '-' . $this->active_year)));
        $days = [0 => 'Domingo', 1 => 'Lunes', 2 => 'Martes', 3 => 'Miercoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado'];
        $first_day_of_week = array_search(date('D', strtotime($this->active_year . '-' . $this->active_month . '-1')), $days);
        $html .= '<div class="calendar">';
        $html .= '<div class="header">';
        $html .= '<div class="month-year">';
        $html .= $meses[date('n', strtotime($this->active_year . '-' . $this->active_month . '-' . $this->active_day))-1]." ".date('Y', strtotime($this->active_year . '-' . $this->active_month . '-' . $this->active_day));
        $html .= '</div>';
        $html .= '</div>';
        $html .= '<div class="days">';
        /*foreach ($days as $day) {
            $html .= '
                <div class="day_name">
                    ' . $day . '
                </div>
            ';
        }*/
        $diassemana = array('',"Lun","Mar","Mi","Ju","Vi","Sáb","Dom");
        for ($i = $first_day_of_week; $i > 0; $i--) {
            //$diario=$diassemana[date('N', strtotime($this->active_year . '-' . $this->active_month . '-' . ($num_days_last_month-$i+1)))];
            $html .= '
                <div class="day_num ignore"> 
                    ' . ($num_days_last_month-$i+1) . '
                    
                </div>
            ';
        }
        //$k=0;
        for ($i = 1; $i <= $num_days; $i++) {

            $selected = '';
            if ($i == $this->active_day) {
                $selected = ' selected';
            }

            $diario=$diassemana[date('N', strtotime($this->active_year . '-' . $this->active_month . '-' . $i))];
            //echo $diario." ".date('N', strtotime($this->active_year . '-' . $this->active_month . '-' . $i))." ".$i."<br />";
            $html .= '<div class="day_num' . $selected . '"> ';
            $html .= '<span>'.$diario.' ' . $i . '</span>';
            foreach ($this->events as $event) {
                for ($d = 0; $d <= ($event[2]-1); $d++) {
                    if (date('y-m-d', strtotime($this->active_year . '-' . $this->active_month . '-' . $i . ' -' . $d . ' day')) == date('y-m-d', strtotime($event[1]))) {
                        $html .= '<div class="event' . $event[3] . '">';
                        $html .= $event[0];
                        $html .= '</div>';
                    }
                }
            }
            $html .= '</div>';
        }
        for ($i = 1; $i <= (42-$num_days-max($first_day_of_week, 0)); $i++) {
            //$diario=$diassemana[date('N', strtotime($this->active_year . '-' . $this->active_month . '-' . $i))];
            $html .= '
                <div class="day_num ignore">
                    ' . $i . '
                </div>
            ';
        }
        $html .= '</div>';
        $html .= '</div>';
        return $html;
    }

}
?>