<footer class="footer">
        <div class=" container-fluid ">
          <nav>
            <ul>
              <!--<li>
                <a href="https://www.creative-tim.com">
                  Innova Soft
                </a>
              </li>
               <li>
                <a href="http://presentation.creative-tim.com">
                  Acerca de nosotros
                </a>
              </li>
              <li>
                <a href="http://blog.creative-tim.com">
                  Blog
                </a>
              </li> -->
            </ul>
          </nav>
          <div class="copyright" id="copyright">
            &copy; <script>
              document.getElementById('copyright').appendChild(document.createTextNode(new Date().getFullYear()))
            </script>, Designed by <a href="https://innovasoftlatam.com/" target="_blank">Innova Soft Latam</a>. 
            <!-- Coded by <a href="https://www.creative-tim.com" target="_blank">Creative Tim</a>. -->
          </div>
        </div>
      </footer>
<script>
window.onload = function() {
  // Some code
  valores = document.getElementById("ida").value;
  const myArr = valores.split("|");
  ida=myArr[0];
  res_switch = document.getElementById("res_switch");
  //alert(ida);
  var xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
          //alert(this.responseText);   
          res_switch.innerHTML= this.responseText;
    }
  };
  xhttp.open("GET", "cargar_grupo_analitic.php?ida="+ida, true);
  xhttp.send();
};
</script>
