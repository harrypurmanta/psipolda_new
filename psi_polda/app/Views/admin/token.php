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
                            <h1>Data Token</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                <li class="breadcrumb-item active">Token</li>
                            </ol>
                        </div>

                </div><!-- /.container-fluid -->
            </div>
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
                                        <div class="col-md-3 col-sm-6">
                                            <label for="group_id" class="form-label fw-semibold small mb-1">Materi</label>
                                            <select class="form-select" name="group_id" id="group_id">
                                                <option value="all">Semua</option>
                                                <?php foreach ($group as $key) { ?>
                                                <option value="<?= $key->group_soal_id ?>"><?= $key->group_nm ?></option>
                                                <?php } ?>
                                                <option value="99">RH</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 col-sm-6 d-flex flex-wrap gap-2">
                                            <button class="btn btn-primary btn-sm px-3" type="button" onclick="tampilkantoken()">
                                                <i class="bi bi-search me-1"></i> Tampilkan
                                            </button>
                                            <button class="btn btn-success btn-sm px-3" type="button" onclick="tambahtoken()">
                                                <i class="bi bi-plus-lg me-1"></i> Tambah Token
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
<table id="table_token" class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;">No.</th>
                                                <th style="text-align:center;">Token</th>
                                                <th style="text-align:center;">Tanggal</th>
                                                <th style="text-align:center;">Materi</th>
                                                <th style="text-align:center;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- <?php
                                                $no = 1;
                                                foreach ($token as $key) {
                                            ?>
                                            
                                            <?php  } ?> -->
                                        </tbody>
                                    </table>
</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.content -->
            <div class="modal fade" id="modal-tambah">
                <div class="modal-dialog modal-md">
                    <div class="modal-content">
                        <div class="modal-header bg-blue">
                            <h4>Form Tambah Token</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div id="modal_body" class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="token">Token</label>
                                        <input class="form-control" type="text" name="token_tambah" id="token_tambah" maxlength="6" minlength="6">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="token">Materi</label>
                                        <select class="form-control" name="group_id_tambah" id="group_id_tambah">
                                            <option value="0" disabled>Pilih Materi</option>
                                            <?php
                                                foreach ($group as $key) {
                                            ?>
                                            <option value="<?= $key->group_soal_id ?>"><?= $key->group_nm ?></option>
                                            <?php } ?>
                                            <option value="99">RH</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_dttm">Tanggal Berlaku</label>
                                        <input class="form-control" type="date" name="start_dttm_tambah" id="start_dttm_tambah">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_dttm">Tanggal Expired</label>
                                        <input class="form-control" type="date" name="end_dttm_tambah" id="end_dttm_tambah">
                                    </div>
                                </div>
                            </div>
                            <div>
                            <div class="col-md-12 d-flex justify-content-end">
                                    <div class="form-group">
                                        <button class="btn btn-primary" type="button" onclick="simpantoken()">Simpan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modal-edit">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-blue">
                            <h4>Form Edit Token</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div id="modal_body" class="modal-body">
                            <input type="hidden" id="token_id_edit" name="token_id_edit">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="token">Token</label>
                                        <input class="form-control" type="text" name="token_edit" id="token_edit" maxlength="6" minlength="6">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="token">Materi</label>
                                        <select class="form-control" name="group_id_edit" id="group_id_edit">
                                            <option value="0" disabled>Pilih Materi</option>
                                            <?php
                                                foreach ($group as $key) {
                                            ?>
                                            <option value="<?= $key->group_soal_id ?>"><?= $key->group_nm ?></option>
                                            <?php } ?>
                                            <option value="99">RH</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_dttm">Tanggal Awal</label>
                                        <input class="form-control" type="date" name="start_dttm_edit" id="start_dttm_edit">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_dttm">Tanggal Akhir</label>
                                        <input class="form-control" type="date" name="end_dttm_edit" id="end_dttm_edit">
                                    </div>
                                </div>
                            </div>
                            <div>
                            <div class="col-md-12 d-flex justify-content-center">
                                    <div class="form-group">
                                        <button class="btn btn-primary" type="button" onclick="updatetoken()">Simpan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-none" id='loader-wrapper'>
                <div class="loader"></div>
            </div>
        </div>
    </div>


    <!-- jQuery -->
    <?= $this->include('admin/template/scriptjs') ?>
    <!-- Page specific script -->
    <script>
    $(document).ready(function(){
        loadDataToken();
    });

    function tambahtoken() {

        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0'); // Bulan (dimulai dari 0)
        const dd = String(today.getDate()).padStart(2, '0'); // Tanggal

        const formattedDate = `${yyyy}-${mm}-${dd}`;

        $("#start_dttm_tambah").val(formattedDate);
        $("#end_dttm_tambah").val(formattedDate);
        $("#token_tambah").val("");
        $("#group_id_tambah").val("");
        $("#modal-tambah").modal("show");
    }

    function clearFormTambah() {
        $("#token_tambah").val("")
        $("#start_dttm_tambah").val("")
        $("#end_dttm_tambah").val("")
        $("#group_id_tambah").val("")
    }

    function simpantoken() {
      var token = $("#token_tambah").val()
      var start_dttm = $("#start_dttm_tambah").val()
      var end_dttm = $("#end_dttm_tambah").val()
      var group_id = $("#group_id_tambah").val()
      if (start_dttm == "") {
        alert("Tanggal berlaku token belum di tentukan");
        return;
      }
      if (end_dttm == "") {
        alert("Tanggal expired token belum di tentukan");
        return;
      }
      if (token == "") {
        alert("Token belum di entri");
        return;
      }
      if (group_id == 0) {
        alert("Materi belum dipilih");
        return;
      }
      $.ajax({
        url: "<?= base_url('admin/token/simpantoken') ?>",
        type: "post",
        dataType: "json",
        data: {
          "token": token,
          "start_date": start_dttm,
          "end_date": end_dttm,
          "group_id": group_id
        },
        beforeSend: function() {
            $("#loader-wrapper").removeClass("d-none");
        },
        success: function(data) {
          if (data == "sukses") {
              alert("Token berhasil disimpan");
          } else {
              alert("Token gagal disimpan");
          }
          $("#loader-wrapper").addClass("d-none");
          $("#modal-tambah").modal("hide");
          loadDataToken();
        },
        error: function() {
          alert("Error");
          $("#loader-wrapper").addClass("d-none");
        }
      });
    }

    function edit(edit) {
        const [token_id, start_date, end_date, token,group_id] = $(
                    edit).attr("value")
                .split("|")
        $("#modal-edit").modal("show");
        $("#token_id_edit").val(token_id);
        $("#start_dttm_edit").val(start_date);
        $("#end_dttm_edit").val(end_date);
        $("#token_edit").val(token);
        $("#group_id_edit").val(group_id);
    }

    function updatetoken() {
        let token_id = $("#token_id_edit").val();
        let start_date = $("#start_dttm_edit").val();
        let end_date = $("#end_dttm_edit").val();
        let token = $("#token_edit").val();
        let group_id = $("#group_id_edit").val();
        if (start_dttm == "") {
            alert("Tanggal berlaku token belum di tentukan");
            return;
        }
        if (end_dttm == "") {
            alert("Tanggal expired token belum di tentukan");
            return;
        }
        if (token == "") {
            alert("Token belum di entri");
            return;
        }
        if (group_id == 0) {
            alert("Materi belum dipilih");
            return;
        }
        $.ajax({
            url: "<?= base_url('admin/token/updatetoken') ?>",
            type: "post",
            dataType: "json",
            data: {
                "token": token,
                "start_date": start_date,
                "end_date": end_date,
                "token_id": token_id,
                "group_id": group_id
            },
            beforeSend: function() {
                $("#loader-wrapper").removeClass("d-none");
            },
            success: function(data) {
                if (data == "sukses") {
                    alert("Token berhasil disimpan");
                } else {
                    alert("Token gagal disimpan");
                }
                $("#loader-wrapper").addClass("d-none");
                $("#modal-tambah").modal("hide");
                loadDataToken();
            },
            error: function() {
                alert("Error");
                $("#loader-wrapper").addClass("d-none");
            }
        });
    }

    function hapus(token_id) {
        let text = "Apakah anda yakin menghapus data ini ?";
        if (confirm(text) == true) {
            $.ajax({
                url: "<?= base_url('admin/token/hapustoken') ?>",
                type: "post",
                dataType: "json",
                data: {
                    "token_id": token_id
                },
                beforeSend: function() {
                    $("#loader-wrapper").removeClass("d-none")
                },
                success: function(data) {
                    if (data == true) {
                        alert("hapus token berhasil");
                    } else {
                        alert("hapus token gagal");
                    }
                    $("#loader-wrapper").addClass("d-none");
                    loadDataToken();
                },
                error: function() {
                    alert("error");
                    $("#loader-wrapper").addClass("d-none");
                }
            });
        }
    }
    function tampilkantoken() {
        loadDataToken();
    }
    loadDataToken = () => {
        var start_date = $("#start_dttm").val();
        var end_date = $("#end_dttm").val();
        var group_id = $("#group_id").val();
        
            $("#table_token").DataTable({
                ajax: {
                    url: "/admin/token/loadDataToken",
                    type: "POST",
                    data: function(d) {
                        d.start_date = start_date,
                        d.end_date = end_date,
                        d.group_id = group_id
                    },
                    dataSrc: function(json) {
                        let nomor = 1
                        json.forEach((row, idx) => {
                            if (idx > 0) {
                                nomor++
                            }
                            row.nomor = nomor
                        });

                        return json
                    }
                },
                bDestroy: true,
                pageLength: 20,
                columns: [{
                        data: "nomor",
                        className: "text-center",
                        createdCell: function(td, cellData, rowData, row, col) {
                            $(td).css("vertical-align", "center")
                        }
                    },
                    {
                        data: "token",
                        className: "text-center"
                    },
                    {
                        data: null,
                        className: "text-center",
                        render: function(data) {
                            return `${data.start_date} s/d ${data.end_date}`;
                        }
                    },
                    {
                        data: null,
                        className: "text-center",
                        render: function(data) {
                            if (data.group_id == 99) {
                                return `RH`;
                            } else {
                                return `${data.group_nm}`;
                            }
                            
                        }
                    },
                    {
                        data: null,
                        className: "text-center",
                        render: function(data) {
                            return `<button
                                                        onclick="edit(this)"
                                                        value="${data.token_id}|${data.start_date}|${data.end_date}|${data.token}|${data.group_id}"
                                                        class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></button>
                                                        <button
                                                        onclick="hapus(${data.token_id})"
                                                        class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>`;
                        }
                    }
                ]
            })
        }
    </script>
</body>

</html>