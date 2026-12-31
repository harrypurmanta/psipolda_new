<?= $this->include('front/include/header') ?>
<body class="layout-top-nav bg-body-tertiary">
    <div class="app-wrapper">
        <?= $this->include('front/navbar') ?>

                <main class="app-main py-4">
            <div class="container">
                <div class="app-content">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold mb-1">MATERI UJIAN</h2>
                        <p class="text-muted small mb-0">Pilih paket materi yang tersedia untuk memulai tes</p>
                    </div>

                    <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-warning text-center" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>

                    <div class="row g-3 g-md-4">
                            <?php
                                $session = session();
                                $user_id = (int) (session()->get("user_id") ?? 0);
                                $db = db_connect();
                                foreach ($group as $key) {
                                    $query = $db->query("SELECT * FROM respon WHERE materi = $key->materi_id AND group_id = $key->group_soal_id AND created_user_id = $user_id AND status_cd = 'finish'")->getResultArray();

                                        if (count($query)>0) {
                                            if ($key->group_soal_id != 5) {
                                                $click = "";
                                                $class_bg = "bg-green";
                                                $a_bg = "bg-green";
                                                $icon= "fa-check";
                                                $text= "Selesai";
                                            } else {
                                                $click = "onclick='showtoken(".$key->group_soal_id.", ".$key->materi_id.")'";
                                                $class_bg = "bg-gray";
                                                $a_bg = "bg-blue";
                                                $icon= "fa-arrow-circle-right";
                                                $text= "Mulai";
                                            }
                                        } else {
                                            $click = "onclick='showtoken(".$key->group_soal_id.", ".$key->materi_id.")'";
                                            $class_bg = "bg-gray";
                                            $a_bg = "bg-blue";
                                            $icon= "fa-arrow-circle-right";
                                            $text= "Mulai";
                                        }
                            ?>
                            <div class="col-12 col-md-6">
                                <div class="small-box h-100 mb-0 <?= $class_bg ?>" style="border-radius:12px;">
                                    <div class="inner text-center py-4">
                                        <h3 class="mb-0 fw-bold"><?= $key->group_nm ?></h3>
                                    </div>
                                    <a <?= $click ?> href="#" class="btn small-box-footer <?= $a_bg ?>" style="font-size:16px;">
                                        <?= $text ?> <i class="fa <?= $icon ?> ms-1"></i>
                                    </a>
                                </div>
                            </div>
                            <?php } ?>
                    </div>
                </div>
            </div>
        </main>

                <div class="modal fade" id="modal-token" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-blue">
                        <h5 class="modal-title fw-bold mb-0"><i class="bi bi-key me-2"></i>Masukkan Token</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div id="modal_body" class="modal-body p-4">
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-sm-8">
                                <label for="token" class="form-label fw-semibold small mb-1">Token</label>
                                <input class="form-control form-control-lg text-center font-monospace fw-bold" type="text" name="token" id="token" placeholder="Masukkan Token" maxlength="6" minlength="6" autocomplete="off">
                                <input type="hidden" name="group_idx" id="group_idx">
                                <input type="hidden" name="materi_id" id="materi_id">
                            </div>
                            <div class="col-12 col-sm-4">
                                <button class="btn btn-primary btn-lg w-100" type="button" onclick="checktoken()">
                                    Next <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-noTest" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-blue">
                        <h5 class="modal-title fw-bold mb-0"><i class="bi bi-hash me-2"></i>Masukkan Nomor Test</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div id="modal_body" class="modal-body p-4">
                        <p class="text-muted small mb-3">Masukkan Nomor Tes peserta Anda (maksimal 6 karakter) untuk memulai ujian.</p>
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-sm-8">
                                <label for="notest" class="form-label fw-semibold small mb-1">Nomor Test</label>
                                <input class="form-control form-control-lg text-center font-monospace fw-bold" type="text" name="notest" id="notest" placeholder="Nomor Tes" maxlength="6" minlength="6" autocomplete="off">
                                <input type="hidden" name="group_id_notest" id="group_id_notest">
                                <input type="hidden" name="materi_id_notest" id="materi_id_notest">
                            </div>
                            <div class="col-12 col-sm-4">
                                <button class="btn btn-success btn-lg w-100" type="button" onclick="InsertNoTest()">
                                    Submit <i class="bi bi-check-lg ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?= $this->include('front/footer') ?>
    </div>
    <?= $this->include('front/include/js') ?>
    <script>
        function showtoken(group_id, materi_id) {
            $("#token").val("");
            $("#group_idx").val(group_id);
            $("#materi_id").val(materi_id);
            $("#modal-token").modal("show");
        }

        function checktoken() {
            var token = $("#token").val();
            var group_id = $("#group_idx").val();
            var materi_id = $("#materi_id").val();
            $.ajax({
                url: "<?= base_url('token/checktoken') ?>",
                type: "post",
                dataType: "json",
                data: {
                    "token": token,
                    "group_id": group_id,
                    "materi_id": materi_id
                },
                beforeSend: function() {
                    $("#loader-wrapper").removeClass("d-none");
                },
                success: function(data) {
                    if (data == "sukses") {
                        $("#modal-token").modal("hide");
                        $("#modal-noTest").modal("show");
                        $("#group_id_notest").val(group_id);
                        $("#materi_id_notest").val(materi_id);
                    } else {
                        alert(data == "terkunci" ? "Terlalu banyak percobaan token. Coba lagi dalam beberapa menit." : "Token salah/tidak ada, hubungi administrator");
                    }
                    $("#loader-wrapper").addClass("d-none");
                },
                error: function() {
                    alert("Error");
                    $("#loader-wrapper").addClass("d-none");
                }
            });
        }

        function InsertNoTest() {
            var notest = $("#notest").val();
            var group_id = $("#group_id_notest").val();
            var materi_id = $("#materi_id_notest").val();
            $.ajax({
                url: "<?= base_url('token/InsertNoTest') ?>",
                type: "post",
                dataType: "json",
                data: {
                    "notest": notest,
                    "group_id": group_id,
                    "materi_id": materi_id
                },
                beforeSend: function() {
                    $("#loader-wrapper").removeClass("d-none");
                },
                success: function(data) {
                    if (data == "sukses") {
                        alert("No Test berhasil di simpan");
                        if (group_id == 3) {
                            window.location.href = "<?= base_url() ?>/kreplin/petunjukkreplin/"+materi_id+"/"+group_id;
                        } else if (group_id == 2) {
                            window.location.href = "<?= base_url() ?>/tryout/petunjukkedua/"+materi_id+"/"+group_id;
                        } else if (group_id == 1) {
                            window.location.href = "<?= base_url() ?>/tryout/petunjukpertama/"+materi_id+"/"+group_id;
                        } else if (group_id == 4) {
                            window.location.href = "<?= base_url() ?>/dass/petunjukdass/"+materi_id+"/"+group_id;
                        } else if (group_id == 5) {
                            window.location.href = "<?= base_url() ?>/tiu5/index/"+materi_id+"/"+group_id;
                        } else if (group_id == 6) {
                            window.location.href = "<?= base_url() ?>/papi/petunjukpapi/"+materi_id+"/"+group_id;
                        } else if (group_id == 7) {
                            window.location.href = "<?= base_url() ?>/materiG/petunjukmaterig/"+materi_id+"/"+group_id;
                        } else if (group_id == 8) {
                            window.location.href = "<?= base_url() ?>/dbi/petunjukdbi/"+materi_id+"/"+group_id;
                        } else if (group_id == 9) {
                            window.location.href = "<?= base_url() ?>/pauli/petunjukpauli/"+materi_id+"/"+group_id;
                        } else if (group_id == 10) {
                            window.location.href = "<?= base_url() ?>/pkp/petunjukpkp/"+materi_id+"/"+group_id+"/1";
                        } else if (group_id == 11) {
                            window.location.href = "<?= base_url() ?>/katosus/petunjukkatosus/"+materi_id+"/"+group_id;
                        } else if (group_id == 12) {
                            window.location.href = "<?= base_url() ?>/srq29/petunjuksrq29/"+materi_id+"/"+group_id;
                        } else if (group_id == 13) {
                            window.location.href = "<?= base_url() ?>/sikapkerja/index/"+materi_id+"/"+group_id;
                        } else if (group_id == 14) {
                            window.location.href = "<?= base_url() ?>/materiN/petunjukmaterin/"+materi_id+"/"+group_id;
                        }
                    } 
                    $("#loader-wrapper").addClass("d-none");
                },
                error: function() {
                    alert("Error");
                    $("#loader-wrapper").addClass("d-none");
                }
            });

            
        }
    </script>
</body>

</html>