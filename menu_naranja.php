<div class="sidebar" data-color="orange">
      
      <div class="logo">
        <!--<a href="http://www.creative-tim.com" class="simple-text logo-mini">
          CT
        </a>-->
        <a href="http://innovasoftlatam.com" class="simple-text logo-normal" target='_blank'>
          Innova soft<br /><?php echo $_SESSION['finaluser'];?>
          <input id='ida' type='hidden' value='<?php echo $_SESSION['idanalitica'];?>|<?php echo $_SESSION['finaluser'];?>'>
        </a>
        <div class="navbar-minimize">
          <button id="minimizeSidebar" class="btn btn-outline-white btn-icon btn-round">
            <i class="now-ui-icons text_align-center visible-on-sidebar-regular"></i>
            <i class="now-ui-icons design_bullet-list-67 visible-on-sidebar-mini"></i>
          </button>
        </div>
      </div>
       <div class="sidebar-wrapper" id="sidebar-wrapper">
        <!--<div class="user">
          <div class="photo">
            <img src="assets/img/james.jpg" />
          </div>
          <div class="info">
            <a data-toggle="collapse" href="#collapseExample" class="collapsed">
              <span>
                James Amos
                <b class="caret"></b>
              </span>
            </a>
            <div class="clearfix"></div>
            <div class="collapse" id="collapseExample">
              <ul class="nav">
                <li>
                  <a href="#">
                    <span class="sidebar-mini-icon">MP</span>
                    <span class="sidebar-normal">My Profile</span>
                  </a>
                </li>
                <li>
                  <a href="#">
                    <span class="sidebar-mini-icon">EP</span>
                    <span class="sidebar-normal">Edit Profile</span>
                  </a>
                </li>
                <li>
                  <a href="#">
                    <span class="sidebar-mini-icon">S</span>
                    <span class="sidebar-normal">Settings</span>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div> -->
        <ul class="nav">
          <li class="active">
            <a href="inicio.php?fec=<?php echo $fec_selec;?>">
              <i class="now-ui-icons design_app"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <!-- 
          <li>
            <a data-toggle="collapse" href="#pagesExamples">
              <i class="now-ui-icons design_image"></i>
              <p>
                Pages <b class="caret"></b>
              </p>
            </a>
            <div class="collapse " id="pagesExamples">
              <ul class="nav">
                <li>
                  <a href="examples/pages/pricing.html">
                    <span class="sidebar-mini-icon">P</span>
                    <span class="sidebar-normal"> Pricing </span>
                  </a>
                </li>
                <li>
                  <a href="examples/pages/rtl.html">
                    <span class="sidebar-mini-icon">RS</span>
                    <span class="sidebar-normal"> RTL Support </span>
                  </a>
                </li>
                <li>
                  <a href="examples/pages/invoice.html">
                    <span class="sidebar-mini-icon">I</span>
                    <span class="sidebar-normal"> Invoice </span>
                  </a>
                </li>
                <li>
                  <a href="examples/pages/timeline.html">
                    <span class="sidebar-mini-icon">T</span>
                    <span class="sidebar-normal"> Timeline </span>
                  </a>
                </li>
                <li>
                  <a href="examples/pages/login.html">
                    <span class="sidebar-mini-icon">L</span>
                    <span class="sidebar-normal"> Login </span>
                  </a>
                </li>
                <li>
                  <a href="examples/pages/register.html">
                    <span class="sidebar-mini-icon">R</span>
                    <span class="sidebar-normal"> Register </span>
                  </a>
                </li>
                <li>
                  <a href="examples/pages/lock.html">
                    <span class="sidebar-mini-icon">LS</span>
                    <span class="sidebar-normal"> Lock Screen </span>
                  </a>
                </li>
                <li>
                  <a href="examples/pages/user.html">
                    <span class="sidebar-mini-icon">UP</span>
                    <span class="sidebar-normal"> User Profile </span>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <li>
            <a data-toggle="collapse" href="#componentsExamples">
              <i class="now-ui-icons education_atom"></i>
              <p>
                Components <b class="caret"></b>
              </p>
            </a>
            <div class="collapse " id="componentsExamples">
              <ul class="nav">
                <li>
                  <a href="examples/components/buttons.html">
                    <span class="sidebar-mini-icon">B</span>
                    <span class="sidebar-normal"> Buttons </span>
                  </a>
                </li>
                <li>
                  <a href="examples/components/grid.html">
                    <span class="sidebar-mini-icon">G</span>
                    <span class="sidebar-normal"> Grid System </span>
                  </a>
                </li>
                <li>
                  <a href="examples/components/panels.html">
                    <span class="sidebar-mini-icon">P</span>
                    <span class="sidebar-normal"> Panels </span>
                  </a>
                </li>
                <li>
                  <a href="examples/components/sweet-alert.html">
                    <span class="sidebar-mini-icon">SA</span>
                    <span class="sidebar-normal"> Sweet Alert </span>
                  </a>
                </li>
                <li>
                  <a href="examples/components/notifications.html">
                    <span class="sidebar-mini-icon">N</span>
                    <span class="sidebar-normal"> Notifications </span>
                  </a>
                </li>
                <li>
                  <a href="examples/components/icons.html">
                    <span class="sidebar-mini-icon">I</span>
                    <span class="sidebar-normal"> Icons </span>
                  </a>
                </li>
                <li>
                  <a href="examples/components/typography.html">
                    <span class="sidebar-mini-icon">T</span>
                    <span class="sidebar-normal"> Typography </span>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <li>
            <a data-toggle="collapse" href="#formsExamples">
              <i class="now-ui-icons files_single-copy-04"></i>
              <p>
                Forms <b class="caret"></b>
              </p>
            </a>
            <div class="collapse " id="formsExamples">
              <ul class="nav">
                <li>
                  <a href="examples/forms/regular.html">
                    <span class="sidebar-mini-icon">RF</span>
                    <span class="sidebar-normal"> Regular Forms </span>
                  </a>
                </li>
                <li>
                  <a href="examples/forms/extended.html">
                    <span class="sidebar-mini-icon">EF</span>
                    <span class="sidebar-normal"> Extended Forms </span>
                  </a>
                </li>
                <li>
                  <a href="examples/forms/validation.html">
                    <span class="sidebar-mini-icon">V</span>
                    <span class="sidebar-normal"> Validation Forms </span>
                  </a>
                </li>
                <li>
                  <a href="examples/forms/wizard.html">
                    <span class="sidebar-mini-icon">W</span>
                    <span class="sidebar-normal"> Wizard </span>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <li>
            <a data-toggle="collapse" href="#tablesExamples">
              <i class="now-ui-icons design_bullet-list-67"></i>
              <p>
                Tables <b class="caret"></b>
              </p>
            </a>
            <div class="collapse " id="tablesExamples">
              <ul class="nav">
                <li>
                  <a href="examples/tables/regular.html">
                    <span class="sidebar-mini-icon">RT</span>
                    <span class="sidebar-normal"> Regular Tables </span>
                  </a>
                </li>
                <li>
                  <a href="examples/tables/extended.html">
                    <span class="sidebar-mini-icon">ET</span>
                    <span class="sidebar-normal"> Extended Tables </span>
                  </a>
                </li>
                <li>
                  <a href="examples/tables/datatables.net.html">
                    <span class="sidebar-mini-icon">DT</span>
                    <span class="sidebar-normal"> DataTables.net </span>
                  </a>
                </li>
              </ul>
            </div>
          </li>-->
          <?php 
          if($_SESSION["tipo_sucursal"]!="Casa Matriz"){
          ?>

          <?php 
          if($_SESSION["tipo_usuario"]!="matriz"){
          ?>
          <li>
            <a href="tabla_venc_clientes_all.php?filtro=&fec=<?php echo $fec_selec;?>">
              <i class="now-ui-icons business_chart-bar-32"></i>
              <p>Análisis Clientes</p>
            </a>
          </li>
          <li>
            <a href="tabla_venc_proveedor_all.php?filtro=&fec=<?php echo $fec_selec;?>">
              <i class="now-ui-icons business_chart-pie-36"></i>
              <p>Análisis Proveedor</p>
            </a>
          </li> 
          <?php
          }
          ?>
          <li>
            <?php
            $mes_actual_ini=date("Ymd");
            ?>
            <a href="calendario_demo.php?mes=0&fecha=<?php echo $mes_actual_ini;?>&fec=<?php echo $fec_selec;?>">
              <i class="now-ui-icons ui-1_calendar-60"></i>
              <p>Calendario</p>
            </a>
          </li>
          <li>
            <?php
            $mes_actual_ini=date("Ymd");
            ?>
            <a href="ventas_departamento.php?fec=<?php echo $fec_selec;?>">
              <i class="now-ui-icons education_paper"></i>
              <p>Ventas Departamentos</p>
            </a>
          </li>

          <?php 
          if($_SESSION["tipo_usuario"]!="matriz"){
          ?>
          <li>
            <a href="tabla_inventario.php?almacen_var=&precio_var=&util1=&util2=&buscar=&order_var=&fec=<?php echo $fec_selec;?>">
              <i class="now-ui-icons files_box"></i>
              <p>Inventario</p>
            </a>
          </li>
          <?php
          }
          }
          ?>

          <?php 
          if($_SESSION["tipo_usuario"]=="matriz"){
          ?>
          <li>
            <a data-toggle="collapse" href="#mapsExamples">
              <i class="now-ui-icons ui-1_simple-add"></i>
              <p>
                Sucursales <b class="caret"></b>
              </p>
            </a>
            <div class="collapse " id="mapsExamples">
              <ul class="nav" id='res_switch'>
                <!--<div id='res_switch'>
                </div>
                <li>
                  <a href="examples/tables/regular.html">
                    <span class="sidebar-mini-icon">RT</span>
                    <span class="sidebar-normal"> Regular Tables </span>
                  </a>
                </li>
                <li>
                  <a href="examples/tables/extended.html">
                    <span class="sidebar-mini-icon">ET</span>
                    <span class="sidebar-normal"> Extended Tables </span>
                  </a>
                </li>
                <li>
                  <a href="examples/tables/datatables.net.html">
                    <span class="sidebar-mini-icon">DT</span>
                    <span class="sidebar-normal"> DataTables.net </span>
                  </a>
                </li>               -->
              </ul>
            </div>
          </li> 		  
          <li>  
          <?php 
          }

          if($_SESSION["tipo_sucursal"]=="Casa Matriz"){
          ?>          
            <?php            
            $mes_actual_ini=date("Ymd");            
            ?>            
            <a href="ventas_sucursal_mensual.php?fec=<?php echo $fec_selec;?>">              
            <i class="now-ui-icons ui-1_calendar-60"></i>              
            <p>Venta Mensual Sucursales</p>            </a>          
          </li>
          <?php
          }
          ?>
          <li>
            <a href="cerrar_session.php">
              <i class="now-ui-icons gestures_tap-01"></i>
              <p>Salir</p>
            </a>
          </li>
        </ul>
      </div>
    </div>