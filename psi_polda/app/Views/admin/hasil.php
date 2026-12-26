<?= $this->include('admin/template/head') ?>
<body class="layout-top-nav bg-body-tertiary">
<div class="app-wrapper">
 <!-- Navbar -->
 

 <?= $this->include('admin/navbar') ?>
  <!-- /.navbar -->
<!-- Content Wrapper. Contains page content -->
<main class="app-main">
    <!-- Content Header (Page header) -->
    <div class="app-content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Data Hasil</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
              <li class="breadcrumb-item active">Hasil</li>
            </ol>
          </div>

      </div><!-- /.container-fluid -->
    </div>

    <!-- Main content -->
    <div class="app-content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
                <div class="card-header">
                  <div class="row g-3 align-items-end">
                    <div class="col-md-3 col-sm-6">
                      <label for="start_dttm" class="form-label fw-semibold small mb-1">Tanggal Awal</label>
                      <input class="form-control" type="date" name="start_dttm" id="start_dttm" value="<?= date("Y-m-d") ?>">
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <label for="end_dttm" class="form-label fw-semibold small mb-1">Tanggal Akhir</label>
                      <input class="form-control" type="date" name="end_dttm" id="end_dttm" value="<?= date("Y-m-d") ?>">
                    </div>
                    <div class="col-md-6 text-md-end">
                      <span class="text-muted small"><i class="bi bi-info-circle me-1"></i>Pilih rentang tanggal lalu klik tombol pada kolom Hasil.</span>
                    </div>
                  </div>
                </div>
              <div class="card-body">
              <div class="table-responsive">
<table id="example2" class="table table-bordered table-hover">
                  <thead>
                  <tr>
                    <th style="text-align:center;">No.</th>
                    <th style="text-align:center;">Materi</th>
                    <th style="text-align:center;">Hasil</th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php
                    $no = 1;
                            foreach ($group as $km) {
                        ?>
                  <tr>
                    <td class="text-center" width="30"><?= $no++; ?></td>
                    <td class="text-center"> <?= $km->group_nm ?> </td>
                    <td class="text-center">
                      <div class="psi-action-group">
                        <button onclick="unduhexcel(<?= $km->group_soal_id ?>, <?= $km->materi_id ?>)" class="btn btn-sm btn-primary px-3" title="Lihat / Unduh Hasil">
                          <i class="bi bi-eye me-1"></i> Lihat Hasil
                        </button>
                        <?php if($km->group_soal_id == 12) { ?>
                          <button onclick="hasilAkhirExcelsrq29(<?= $km->group_soal_id ?>, <?= $km->materi_id ?>)" class="btn btn-sm btn-warning px-3" title="Rekap Klinis SRQ-29">
                            <i class="bi bi-file-earmark-excel me-1"></i> Rekap Klinis
                          </button>
                        <?php } ?>
                      </div>
                    </td>
                  </tr>
                  <?php  } ?>
                  </tbody>
                </table>
</div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

        
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </div>
    <!-- /.content -->
    <div class="modal fade" id="modal-lg">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header" style="padding: 0px 10px;">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div id="modal_body" class="modal-body">

          </div>
          
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>

  </main>
</div>
<?= $this->include('admin/template/scriptjs') ?>
<!-- Page specific script -->
<script>
  function hasilAkhirExcelsrq29(group_id, materi_id) {
    let start_dttm = $("#start_dttm").val();
    let end_dttm = $("#end_dttm").val();
    if (group_id == 12) {
      window.location.href = "<?= base_url() ?>/admin/hasil/hasilAkhirExcelsrq29/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    }
  }
 function unduhexcel(group_id, materi_id) {
    let start_dttm = $("#start_dttm").val();
    let end_dttm = $("#end_dttm").val();
    if (group_id == 1) {
      window.location.href = "<?= base_url() ?>/admin/hasil/hasilexcel/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 2) {
      window.location.href = "<?= base_url() ?>/admin/hasil/hasilexcel/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 3){
      window.location.href = "<?= base_url() ?>/admin/hasil/userkreplin/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 4){
      window.location.href = "<?= base_url() ?>/admin/hasil/userdass/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 5){
      window.location.href = "<?= base_url() ?>/admin/hasil/usertiu5/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 6){
      window.location.href = "<?= base_url() ?>/admin/hasil/hasilexcelpapi/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 7){
      window.location.href = "<?= base_url() ?>/admin/hasil/hasilexcelmaterig/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 8){
      window.location.href = "<?= base_url() ?>/admin/hasil/userdbi/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 9){
      window.location.href = "<?= base_url() ?>/admin/hasil/userpauli/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 10){
      window.location.href = "<?= base_url() ?>/admin/hasil/hasilexcelpkp/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 11){
      window.location.href = "<?= base_url() ?>/admin/hasil/hasilexcelkatosus/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 12){
      window.location.href = "<?= base_url() ?>/admin/hasil/hasilexcelsrq29/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    } else if (group_id == 13){
      window.location.href = "<?= base_url() ?>/admin/hasil/usersikapkerja/"+start_dttm+"/"+end_dttm+"/"+group_id+"/"+materi_id
    }
    
 }
</script>
</body>
</html>