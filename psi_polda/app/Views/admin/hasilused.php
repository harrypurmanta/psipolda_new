<?= $this->include('admin/template/head') ?>
<body class="layout-top-nav bg-body-tertiary">
<div class="app-wrapper">
<?= $this->include('admin/navbar') ?>
<!-- Content Wrapper. Contains page content -->
<div id="contentwrapper" class="content-wrapper" style="background-color: rgb(88, 129, 87);">

<!-- Main content -->
<div class="content" style="padding-top: 30px;">
  <div class="container" style="padding:0px;min-width: 90%;">
    <div class="row">
      <div class="col-lg-12">
        <div id="card" class="card" style="background-color: rgb(218, 215, 205);">
          <div class="card-body">
            <div id="cardbody"><!-- END ID CARDBODY -->
    
<div>
  <?= $ret; ?>
</div>

            </div><!-- END ID CARDBODY -->
          </div>
        </div>
      </div>
    </div>
    <!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->


</div>
<?= $this->include('admin/template/scriptjs') ?>
<!-- AdminLTE App -->
<script src="<?= base_url() ?>/plugins/chart.js/Chart.min.js"></script>
<script>
var barChartCanvas = $("#barChart").get(0).getContext("2d")
            var areaChartData = {
            labels  : <?= json_encode($kolom_nm) ?>,
            datasets: [
                {
                  label               : "Jawaban Benar",
                  backgroundColor     : "rgba(60,141,188,0.9)",
                  borderColor         : "rgba(60,141,188,0.8)",
                  pointRadius          : false,
                  pointColor          : "#3b8bba",
                  pointStrokeColor    : "rgba(60,141,188,1)",
                  pointHighlightFill  : "#fff",
                  pointHighlightStroke: "rgba(60,141,188,1)",
                  data                : <?= json_encode($jawaban_benar_chart)?>,
                  bezierCurve : false
                },
                {
                  label               : "Soal Terjawab",
                  backgroundColor     : "rgba(210, 214, 222, 1)",
                  borderColor         : "rgba(210, 214, 222, 1)",
                  pointRadius         : false,
                  pointColor          : "rgba(210, 214, 222, 1)",
                  pointStrokeColor    : "#c1c7d1",
                  pointHighlightFill  : "#fff",
                  pointHighlightStroke: "rgba(220,220,220,1)",
                  data                : <?= json_encode($soal_terjawab_chart)?>
                },
              ]
          }
          
            
            var barChartData = $.extend(true, {}, areaChartData)
            var temp0 = areaChartData.datasets[0]
            var temp1 = areaChartData.datasets[1]
            barChartData.datasets[0] = temp1
            barChartData.datasets[1] = temp0

            var barChartOptions = {
              responsive              : true,
              maintainAspectRatio     : false,
              datasetFill             : false,
             
            }

            new Chart(barChartCanvas, {
              type: "bar",
              data: barChartData,
              options: barChartOptions
            });
  
</script>
</body>
</html>

