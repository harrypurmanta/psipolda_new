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
</body>
</html>

