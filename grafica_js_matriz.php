<!--Load the AJAX API-->
<!--Load JQuery-->
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
<!-- <script type="text/javascript" src="https://www.google.com/jsapi"></script> -->
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    //google.charts.load("current", {packages:["corechart"]});
 
      // Set a callback to run when the Google Visualization API is loaded.
      //google.setOnLoadCallback(drawChart_pie);
      //google.setOnLoadCallback(drawChart_dunots);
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
    //google.charts.setOnLoadCallback(drawChart_top_dept);
    //google.charts.setOnLoadCallback(drawChart_top_prod);
    //google.charts.setOnLoadCallback(drawChart_cxc);
    //google.charts.setOnLoadCallback(drawChart_cxp);
    google.charts.setOnLoadCallback(drawChart_venta_util);
	  google.charts.setOnLoadCallback(drawChart_venta_util_ampliado);
    google.charts.setOnLoadCallback(drawChart_venta_util_suc);
    //google.charts.setOnLoadCallback(drawBarColors);
    //google.charts.setOnLoadCallback(drawChart_top_vent_cliente);
    /*function drawBarColors() {
        var data = google.visualization.arrayToDataTable([
          ['City', '2010 Population', '2000 Population', '1000 Population'],
          ['New York City, NY', 8175000, 8008000, 808000],
          ['Los Angeles, CA', 3792000, 3694000, 808000],
          ['Chicago, IL', 2695000, 2896000, 808000],
          ['Houston, TX', 2099000, 1953000, 808000],
          ['Philadelphia, PA', 1526000, 1517000, 808000]
        ]);

        var data = google.visualization.arrayToDataTable([
        <?php echo $column_chart_data7;?>
        ]);

        var options = {
          chart: {
            title: 'Company Performance',
            subtitle: 'Sales, Expenses, and Profit: 2014-2017',
          },
          bars: 'horizontal', // Required for Material Bar Charts.
          hAxis: {format: 'decimal'},
          height: 1000,
          colors: ['#1b9e77', '#d95f02', '#7570b3']
        };

        var chart = new google.visualization.BarChart(document.getElementById('chart_div'));
        chart.draw(data, options);
      }*/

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
        chartArea:{left:150,top:30,width:'100%',height:'80%'},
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
  
  function drawChart_venta_util_ampliado() {

      var data = google.visualization.arrayToDataTable([
			<?php echo $column_chart_data7;?>
			]);


			
        var options = {			
				colors:['#5AA7FF','#216FB7','#01D4F1','#0C78F4','#1E34A1','#002768', '#061b3d'],
				height: 700,
				fontSize:13,fontName: 'Montserrat',
				legend: { position: 'top', maxLines: 4 },
        chartArea:{left:0,top:40,width:'100%'},
				bar: { groupWidth: '95%' },
				isStacked: 'percent',
				
			};
			
			    /*    var options_fullStacked = {
          isStacked: 'percent',
          height: 300,
          legend: {position: 'top', maxLines: 3},
          vAxis: {
            minValue: 0,
            ticks: [0, .3, .6, .9, 1]
          }
        };*/
    

            // Instantiate and draw the chart.

            var chart = new google.visualization.ColumnChart(document.getElementById('columnchart_values7'));

            chart.draw(data, options);

	}

  function drawChart_venta_util_suc() {
            // Define the chart to be drawn.
            var data = google.visualization.arrayToDataTable(
               <?php echo $column_chart_data2;?>
               );

            var options = {
              //title: 'Population (in millions)'
              //chartArea:{'100%',height:'80%'}
              height: 380,
              colors: ['#02B2C9','#235CA3', '#D94308'],
              fontSize:11,fontName: 'Montserrat',
              //tooltip: { trigger: 'focus' },
              
              legend: { position: 'top', maxLines: 4 },
              chartArea:{left:0,top:30,width:'100%'},
            };  

            // Instantiate and draw the chart.
            var chart = new google.visualization.ColumnChart(document.getElementById('columnchart_values6'));
            chart.draw(data, options);

            var selectHandler = function(e) {
              //var toppings = data.getValue(selectedItem.row, 0);
              //alert(data.getValue(chart.getSelection()[0]['row'], 0 ));
              str=data.getValue(chart.getSelection()[0]['row'], 0 )
              let newStr = str.replace('&','*');
              var arrayDeCadenas = newStr.split("-");
              //alert(arrayDeCadenas[1]);
              window.location = "switch_conex.php?id_access="+arrayDeCadenas[1];
              //window.location = "inicio.php?nomsuc="+newStr;
            }

            // Add our selection handler.
            google.visualization.events.addListener(chart, 'select', selectHandler);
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
	  drawChart_venta_util_ampliado();
    drawChart_top_vent_cliente();
    //drawBarColors();
  });

/*
  google.charts.load('current', {'packages':['corechart', 'bar']});
      google.charts.setOnLoadCallback(drawStuff);

      function drawStuff() {

        var button = document.getElementById('change-chart');
        var chartDiv = document.getElementById('chart_div');

        var data = google.visualization.arrayToDataTable([
          ['Galaxy', 'Distance', 'Brightness', 'link'],
          ['Canis Major Dwarf', 8000, 23.3, 'www.google.com'],
          ['Sagittarius Dwarf', 24000, 4.5, 'www.google.com'],
          ['Ursa Major II Dwarf', 30000, 14.3, 'www.google.com'],
          ['Lg. Magellanic Cloud', 50000, 0.9, 'www.google.com'],
          ['Bootes I', 60000, 13.1, 'www.google.com']
        ]);

        var materialOptions = {
          width: 900,
          chart: {
            title: 'Nearby galaxies',
            subtitle: 'distance on the left, brightness on the right'
          },
          series: {
            0: { axis: 'distance' }, // Bind series 0 to an axis named 'distance'.
            1: { axis: 'brightness' } // Bind series 1 to an axis named 'brightness'.
          },
          axes: {
            y: {
              distance: {label: 'parsecs'}, // Left y-axis.
              brightness: {side: 'right', label: 'apparent magnitude'} // Right y-axis.
            }
          }
        };

        var classicOptions = {
          width: 900,
          series: {
            0: {targetAxisIndex: 0},
            1: {targetAxisIndex: 1}
          },
          title: 'Nearby galaxies - distance on the left, brightness on the right',
          vAxes: {
            // Adds titles to each axis.
            0: {title: 'parsecs'},
            1: {title: 'apparent magnitude'}
          }
        };

        function drawMaterialChart() {
          var materialChart = new google.charts.Bar(chartDiv);
          materialChart.draw(data, google.charts.Bar.convertOptions(materialOptions));
          button.innerText = 'Change to Classic';
          button.onclick = drawClassicChart;
        }

        function drawClassicChart() {
          var classicChart = new google.visualization.ColumnChart(chartDiv);
          classicChart.draw(data, classicOptions);
          button.innerText = 'Change to Material';
          button.onclick = drawMaterialChart;
        }

        drawMaterialChart();

        var selectHandler = function(e) {
          window.location = data.getValue(chart.getSelection()[0]['row'], 1 );
       }

       google.visualization.events.addListener(chart, 'select', selectHandler);
    };*/
/*
    google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable(
         
        );

        var view = new google.visualization.DataView(data);
        view.setColumns([0, 2]);

        var options = {
          title: 'My Daily Activities',
          height: 380,
              colors: ['#A49EC3','#00008B','#E0D8D7'],
              fontSize:11,fontName: 'Montserrat',
              //tooltip: { trigger: 'focus' },
              
              legend: { position: 'top', maxLines: 4 },
              chartArea:{left:0,top:30,width:'100%'},
          series: {
            0: { axis: 'distance' }, // Bind series 0 to an axis named 'distance'.
            1: { axis: 'brightness' } // Bind series 1 to an axis named 'brightness'.
          },
          axes: {
            y: {
              distance: {label: 'parsecs'}, // Left y-axis.
              brightness: {side: 'right', label: 'apparent magnitude'} // Right y-axis.
            }
          }
        };

        var chart = new google.visualization.ColumnChart( 
          document.getElementById('chart_div'));
        chart.draw(view, options);

        var selectHandler = function(e) {
         window.location = data.getValue(chart.getSelection()[0]['row'], 1 );
        }

        // Add our selection handler.
        google.visualization.events.addListener(chart, 'select', selectHandler);
      }*/
  </script>