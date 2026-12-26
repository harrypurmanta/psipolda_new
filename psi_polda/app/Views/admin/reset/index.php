<?= $this->include('admin/template/head') ?>
<body class="layout-top-nav bg-body-tertiary">
<div class="app-wrapper">
 <?= $this->include('admin/navbar') ?>
<main class="app-main">
    <!-- Content Header (Page header) -->
    <div class="app-content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Reset Data Jawaban Peserta</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
              <li class="breadcrumb-item active">Reset</li>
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
              <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0"><i class="bi bi-arrow-counterclockwise me-2 text-warning"></i>Daftar Satuan / Polres</h5>
                <span class="badge text-bg-warning">Hati-hati: Reset mengizinkan peserta di satuan terpilih mengulang ujian</span>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="table-responsive">
<table id="example2" class="table table-bordered table-hover">
                  <thead>
                  <tr>
                    <th style="text-align:center;">No.</th>
                    <th style="text-align:center;">Nama Satuan</th>
                    <th style="text-align:center;">Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $no = 1;
                        foreach ($satuan as $key) {
                         
                    ?>
                  <tr>
                    <td style="text-align:center;"><?= $no++ ?></td>
                    <td><?= $key->satuan_nm ?></td>
                    <td style="text-align: center;">
                        <button type="button" class="btn btn-sm btn-warning" onclick="resetsatuan(<?= $key->satuan_id ?>)">Reset</button>
                    </td>
                  </tr>
                    <?php
                        }
                    ?>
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
                        <div class="d-none" id='loader-wrapper'>
                            <div class="loader"></div>
                        </div>
  </main>
  <footer class="app-footer"><div class="container-fluid px-lg-4 d-flex justify-content-between align-items-center"><div><strong>&copy; <?= date('Y') ?> Bagian Psikologi Biro SDM Polda Sumsel.</strong></div><div class="d-none d-sm-inline text-muted">AdminLTE v4</div></div></footer>

</div>
<?= $this->include('admin/template/scriptjs') ?>
<!-- Page specific script -->
<script>
  $(function () {
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
  });

  function resetsatuan(satuan_id) {
    Swal.fire({
        title: "Apakah anda yakin reset semua jawaban satuan ini?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yakin"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
            url: "<?= base_url('admin/reset/resetResponBySatuan') ?>",
            type: "post",
            // dataType: "json",
            data: {
                "satuan_id": satuan_id
            },
            beforeSend: function() {
                $("#loader-wrapper").removeClass("d-none");
            },
            success: function(data) {
                Swal.fire("Data berhasil direset", "", "success");
                $("#loader-wrapper").addClass("d-none");
            },
            error: function() {
                alert("error");
                $("#loader-wrapper").addClass("d-none");
            }
        });
        }
    });
  }
</script>
</body>
</html>