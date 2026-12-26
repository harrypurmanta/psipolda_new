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
                            <h1>Data Riwayat Hidup</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                <li class="breadcrumb-item active">Riwayat Hidup</li>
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
                                            <label for="tanggal_tes" class="form-label fw-semibold small mb-1">Tanggal Tes</label>
                                            <input type="date" class="form-control" id="tanggal_tes" name="tanggal_tes" autocomplete="off" value="<?= date('Y-m-d') ?>">
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <button onclick="loadDataPerson()" type="button" class="btn btn-primary btn-sm px-3">
                                                <i class="bi bi-search me-1"></i> Tampilkan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
<table id="table_person" class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;" width="20px;">No.</th>
                                                <th class="text-center">Nama</th>
                                                <th style="text-align:center;">Satuan</th>
                                                <th style="text-align:center;">NRP</th>
                                                <th style="text-align:center;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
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
        loadDataPerson();
    });

    loadDataPerson = () => {
        var tanggal = $("#tanggal_tes").val();
            $("#table_person").DataTable({
                ajax: {
                    url: "/admin/rh/getDataPersonRh",
                    type: "POST",
                    data: function(d) {
                        d.tanggal = tanggal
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
                        data: "person_nm",
                        className: "text-left"
                    },
                    {
                        data: "satuan_nm",
                        className: "text-center"
                    },
                    {
                        data: "nrp",
                        className: "text-center"
                    },
                    {
                        data: null,
                        className: "text-center",
                        render: function(data) {
                            return `<a class="btn btn-primary btn-sm" href="<?= base_url() ?>/admin/rh/hasilpdfrh/${data.person_id}/${data.user_id}/${tanggal}" target="_blank">Download</a>`;
                        }
                    }
                ]
            })
        }
    </script>
</body>

</html>