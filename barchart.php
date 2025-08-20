<?php

include('config.php');
include('fungsi.php');
include('header.php');

?>

<?php
 $connect = mysqli_connect("localhost", "root", "", "ahp");
 $query = "SELECT alternatif.nama, nilai, count(*) FROM ranking INNER JOIN alternatif ON ranking.id_alternatif = alternatif.id GROUP BY alternatif.nama, nilai";
 $result = mysqli_query($connect, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Bar Chart Sistem Pendukung Keputusan Online Shops Metode AHP</title>
  <link rel="stylesheet" type="text/css" href="semantic/dist/semantic.min.css">
  <link rel="stylesheet" type="text/css" href="css/style.css">
  <script src="semantic/dist/semantic.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/apexcharts@latest/dist/apexcharts.min.css">
  <style>
    .barchart {
      text-align: center;
      margin-top: 50px;
    }
    h1 {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <div class="barchart">
    <h1>Bar Chart Sistem Pendukung Keputusan Online Shops Metode AHP</h1>
    <div id="barchart"></div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/apexcharts@latest"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function(event) {
      var options = {
        chart: {
          type: 'bar',
          height: 500,
          width: 1000,
        },
        series: [],
        labels: [],
        colors: ['#3CB371', '#1E90FF', '#4169E1', '#5F9EA0', '#B0C4DE'],
        title: {
          style: { fontSize: '25px' },
          text: 'Presentase Hasil Perankingan Alternatif',
        },
        tooltip: {
          y: {
            formatter: function(value) {
              return value + '%';
            }
          }
        },
        dataLabels: {
          enabled: true,
          formatter: function(val) {
            return val + '%';
          },
          style: {
            fontSize: '24px',
            fontcolor: ['#000000']
          },
        },
      };

      var chartData = [
        <?php
        while ($row = mysqli_fetch_array($result)) {
          echo "{ name: '" . $row["nama"] . "', data: [" . $row["nilai"] . "] },";
        }
        ?>
      ];

      chartData.forEach(function(data, index) {
        options.series.push(data);
        options.labels.push(data.name);
        options.colors.push('#' + Math.floor(Math.random() * 16777215).toString(16));
      });

      var chart = new ApexCharts(document.querySelector("#barchart"), options);
      chart.render();
    });
  </script>
</body>
</html>


<?php include('footer.php'); ?>
