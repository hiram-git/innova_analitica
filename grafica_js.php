<!--Load the AJAX API-->
<!--Load JQuery-->
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
<!-- <script type="text/javascript" src="https://www.google.com/jsapi"></script> -->
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load("current", {packages:["corechart"]});
 
      // Set a callback to run when the Google Visualization API is loaded.
      google.setOnLoadCallback(drawChart_pie);
      google.setOnLoadCallback(drawChart_dunots);
      // Callback that creates and populates a data table,
      // instantiates the pie chart, passes in the data and
      // draws it.
      function drawChart_pie() {
 
        // Create the data table.
        /*var data = new google.visualization.DataTable();
        data.addColumn('string', 'Age Range');
        //data.addColumn('string', 'link');
        data.addColumn('number', 'Number');
        data.addRows(<?php echo $pie_chart_data;?>);*/

        var data = google.visualization.arrayToDataTable(
          <?php echo $pie_chart_data;?>
        );
 
        // Set chart options
        var options = {
          //title:'The Percent Of People Within Age Range',
         //titleTextStyle: {fontName: 'Lato', fontSize: 18, bold: true},
                       height: 391,
                       fontName: 'Montserrat',
                       //legend:'bottom',
                       legend: { position: 'labeled', maxLines: 2 },
                       //tooltip: { trigger: 'focus' },
                       
                       //pieSliceText: 'label',
         colors:['#0F4F8D','#2B85C1','#F2C38D','#E6AC03','#F09B35', '#D94308', '#013453'],
         
         chartArea:{left:0,top:30,width:'100%',height:'80%'}};
 
        // Instantiate and draw our chart, passing in some options.
        var chart = new google.visualization.PieChart(document.getElementById('piechart'));
        const cars = new Array(0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);
        var temp=0;
        function selectHandler() {
            var selectedItem = chart.getSelection()[0];
            if (selectedItem) {
              var row = selectedItem.row;
              if(temp!=row){
                temp = row;
                cars[temp]= 0;
              }
                        
              cars[row]= cars[row]+1;
              if(cars[row]>1){               
                var topping = data.getValue(selectedItem.row, 0);
                cars[row]= 0;
                //google.setOnLoadCallback(drawChart_dunots);
                setTimeout(function(){ window.location='tabla_venc_clientes_all.php?filtro='+topping; }, 0);
              }
            }
        }

        google.visualization.events.addListener(chart, 'select', selectHandler);    
        chart.draw(data, options);
/*
        function resizeHandler () {
          
          chart.draw(data, options);
        }

        if (window.addEventListener) {
            window.addEventListener('resize', resizeHandler, false);
        }
        else if (window.attachEvent) {
            window.attachEvent('onresize', resizeHandler);
        }*/
      }


      function drawChart_dunots() {
        //alert();
        // Create the data table.
        var data = new google.visualization.DataTable();
        data.addColumn('string', 'Age Range');
        data.addColumn('number', 'Number');
        data.addRows(<?php echo $pie_chart_data2;?>);

        // Set chart options
        var options = {
          //title:'The Percent Of People Within Age Range',
        //titleTextStyle: {fontName: 'Lato', fontSize: 18, bold: true},
                      height: 391,
                      fontName: 'Montserrat',
                      legend: { position: 'labeled', maxLines: 3 },
                      //tooltip: { trigger: 'focus' },
                      //pieHole: 0.4,
                      
        colors:['#0F4F8D','#E6AC03','#F09B35', '#D94308', '#013453','#2B85C1','#F2C38D'],
        chartArea:{left:0,top:30,width:'100%',height:'80%'}};

        // Instantiate and draw our chart, passing in some options.
        var chart = new google.visualization.PieChart(document.getElementById('donutchart'));  
        const cars = new Array(0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);
        var temp=0;
        function selectHandler() {
            var selectedItem = chart.getSelection()[0];
            if (selectedItem) {
              var row = selectedItem.row;
              if(temp!=row){
                temp = row;
                cars[temp]= 0;
              }
                        
              cars[row]= cars[row]+1;
              if(cars[row]>1){               
                var topping = data.getValue(selectedItem.row, 0);
                cars[row]= 0;
                //google.setOnLoadCallback(drawChart_dunots);
                setTimeout(function(){ window.location='tabla_venc_proveedor_all.php?filtro='+topping; }, 0);
              }
            }
        }

        google.visualization.events.addListener(chart, 'select', selectHandler);  
        chart.draw(data, options);
      }

</script>


<!-- <script type="text/javascript" src="https://www.google.com/jsapi"></script> -->
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load("current", {packages:["corechart"]});
    google.charts.setOnLoadCallback(drawChart_top_dept);
    google.charts.setOnLoadCallback(drawChart_top_prod);
    google.charts.setOnLoadCallback(drawChart_cxc);
    google.charts.setOnLoadCallback(drawChart_cxp);
    google.charts.setOnLoadCallback(drawChart_venta_util);
    google.charts.setOnLoadCallback(drawChart_top_vent_cliente);
    google.charts.setOnLoadCallback(drawChart_venta_vendedores);

    function drawChart_venta_vendedores() {
      var data = google.visualization.arrayToDataTable(
        <?php echo $bar_chart_ventas_vendedor;?>
      );

      var view = new google.visualization.DataView(data);
      view.setColumns([0, 1,
                      { calc: "stringify",
                        sourceColumn: 1,
                        type: "string",
                        role: "annotation" },
                      2]);

      var options = {
        height: 400,
        fontSize:11,fontName: 'Montserrat',
        bar: {groupWidth: "100%"},
        legend: { position: "none" },
      };
      var chart = new google.visualization.BarChart(document.getElementById("barchart_vendedores"));
      chart.draw(view, options);
    }

    function drawChart_top_dept() {
      var data = google.visualization.arrayToDataTable(
        <?php echo $bar_chart_data1;?>
      );

      var view = new google.visualization.DataView(data);
      view.setColumns([0, 1,
                       { calc: "stringify",
                         sourceColumn: 1,
                         type: "string",
                         role: "annotation" },
                       2]);

      var options = {
        //title: "Density of Precious Metals, in g/cm^3",
        //width: 300,
        height: 400,
        fontSize:11,fontName: 'Montserrat',
        //tooltip: { trigger: 'focus' },
        //chartArea:{left:150,top:30,width:'100%',height:'80%'},
        bar: {groupWidth: "100%"},
        legend: { position: "none" },
      };
      var chart = new google.visualization.BarChart(document.getElementById("barchart_values1"));
      chart.draw(view, options);
    }

    function drawChart_top_prod() {
      var data = google.visualization.arrayToDataTable(
        <?php echo $bar_chart_data2;?>
      );

      var view = new google.visualization.DataView(data);
      view.setColumns([0, 1,
                       { calc: "stringify",
                         sourceColumn: 1,
                         type: "string",
                         role: "annotation" },
                       2]);

      var options = {
        //title: "Density of Precious Metals, in g/cm^3",
        //width: 500,
        height: 400,
        fontSize:11,fontName: 'Montserrat',
        //tooltip: { trigger: 'focus' },
        chartArea:{left:180,top:30,width:'100%',height:'80%'},
        bar: {groupWidth: "100%"},
        legend: { position: "none" },
      };
      var chart = new google.visualization.BarChart(document.getElementById("barchart_values2"));
      chart.draw(view, options);
    }

    function drawChart_cxc() {
      var data = google.visualization.arrayToDataTable(
        <?php echo $bar_chart_data3;?>
      );

      var view = new google.visualization.DataView(data);
      view.setColumns([0, 1,
                       { calc: "stringify",
                         sourceColumn: 1,
                         type: "string",
                         role: "annotation" },
                       2]);

      var options = {
        //title: "Density of Precious Metals, in g/cm^3",
        //width: 500,
        height: 400,
        fontSize:11,fontName: 'Montserrat',
        //tooltip: { trigger: 'focus' },
        chartArea:{left:180,top:30,width:'100%',height:'80%'},
        bar: {groupWidth: "100%"},
        legend: { position: "none" },
      };
      var chart = new google.visualization.BarChart(document.getElementById("barchart_values3"));
      chart.draw(view, options);
    }

    function drawChart_cxp() {
      var data = google.visualization.arrayToDataTable(
        <?php echo $bar_chart_data4;?>
      );

      var view = new google.visualization.DataView(data);
      view.setColumns([0, 1,
                       { calc: "stringify",
                         sourceColumn: 1,
                         type: "string",
                         role: "annotation" },
                       2]);

      var options = {
        //title: "Density of Precious Metals, in g/cm^3",
        //width: 500,
        height: 400,
        fontSize:11,fontName: 'Montserrat',
        //tooltip: { trigger: 'focus' },
        chartArea:{left:180,top:30,width:'100%',height:'80%'},
        bar: {groupWidth: "100%"},
        legend: { position: "none" },
      };
      var chart = new google.visualization.BarChart(document.getElementById("barchart_values4"));
      chart.draw(view, options);
    }

    function drawChart_venta_util() {
            // Define the chart to be drawn.
            var data = google.visualization.arrayToDataTable(
               <?php echo $column_chart_data;?>
               );

            var options = {
              //title: 'Population (in millions)'
              //chartArea:{'100%',height:'80%'}
              height: 380,
              colors: ['#F96332','#2CA8FF','#F96332'],
              fontSize:11,fontName: 'Montserrat',
              //tooltip: { trigger: 'focus' },
              
              legend: { position: 'top', maxLines: 4 },
              chartArea:{left:0,top:30,width:'100%'},
            };  

            // Instantiate and draw the chart.
            var chart = new google.visualization.ColumnChart(document.getElementById('columnchart_values5'));
            chart.draw(data, options);
  }

  function drawChart_top_vent_cliente() {
            // Define the chart to be drawn.
            var data = google.visualization.arrayToDataTable(
               <?php echo $column_chart_data1;?>
            );

            /*
            var view = new google.visualization.DataView(data);
            view.setColumns([0, 1,
                       { calc: "stringify",
                         sourceColumn: 1,
                         type: "string",
                         role: "annotation" },
                       2]);*/

            var options = {
              //title: 'Population (in millions)'
              height: 380,
              colors: ['#02B2C9','#235CA3'],
              fontSize:11,fontName: 'Montserrat',
              //tooltip: { trigger: 'focus' },
              
              //legend: { position: 'top', maxLines: 4 },
              chartArea:{left:0,top:30,width:'100%'},
              }; 

            // Instantiate and draw the chart.
            var chart = new google.visualization.ColumnChart(document.getElementById('columnchart_values1'));
            chart.draw(data, options);
  }
         

  $(window).resize(function(){
    //alert('resize');
    drawChart_pie();
    drawChart_dunots();
    drawChart_top_dept();
    drawChart_top_prod();
    drawChart_cxc();
    drawChart_cxp();
    drawChart_venta_util();
    drawChart_top_vent_cliente();
    drawChart_venta_vendedores();
  });
  </script>