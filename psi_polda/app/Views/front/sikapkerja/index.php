<?= $this->include('front/include/header') ?>
<body class="layout-top-nav bg-body-tertiary">
    <div class="app-wrapper">
        <?= $this->include('front/navbar') ?>

        <main class="app-main py-3">
            <div class="container">
                <div class="app-content">
                    <div class="row">
                    <div class="col-md-12" style="display: flex;justify-content: center;margin-bottom:20px;">
                                <h2><b>MATERI</b></h2>
                    </div>
                    <div class="col-md-12">
                            <?php
                                $session = session();
                                $user_id = (int) (session()->get("user_id") ?? 0);
                                $db = db_connect();
                                foreach ($materi as $key) {
                                    $query = $db->query("SELECT * FROM respon WHERE materi = $key->materi_id AND group_id = $key->group_id AND created_user_id = $user_id AND status_cd = 'finish'")->getResultArray();

                                    if (count($query)>0) {
                                        $click = "";
                                        $class_bg = "bg-green";
                                        $a_bg = "bg-green";
                                        $icon= "fa-check";
                                        $text= "Selesai";
                                    } else {
                                        $click = "href='".base_url()."/sikapkerja/petunjuksikapkerja/". $key->materi_id ."/". $key->group_id."'";
                                        $class_bg = "bg-gray";
                                        $a_bg = "bg-blue";
                                        $icon= "fa-arrow-circle-right";
                                        $text= "Mulai";
                                    }
                            ?>
                            <div class="col-lg-4">
                                <div class="small-box <?= $class_bg ?>" style="border-radius:10px;">
                                    <div class="inner text-center">
                                        <h3><?= $key->materi_nm ?></h3>
                                    </div>
                                        <a <?= $click ?> class="btn small-box-footer <?= $a_bg ?>" style="color:black;font-size:16px;">
                                        <?= $text ?> <i class="fa <?= $icon ?>"></i>
                                        </a>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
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
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <button class="btn btn-primary btn-lg w-100" type="button" onclick="checktoken()">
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
        function showtoken(group_id) {
            $("#group_idx").val(group_id);
            $("#modal-token").modal("show");
        }
        function checktoken() {
            var token = $("#token").val();
            var group_id = $("#group_idx").val();
            
            $.ajax({
                url: "<?= base_url('token/checktoken') ?>",
                type: "post",
                dataType: "json",
                data: {
                    "token": token,
                    "group_id": group_id
                },
                beforeSend: function() {
                    $("#loader-wrapper").removeClass("d-none");
                },
                success: function(data) {
                    if (data == "sukses") {
                        alert("Token berhasil disimpan");
                        if (group_id == 3) {
                            window.location.href = "<?= base_url() ?>/kreplin/petunjukkreplin/1/"+group_id;
                        } else if (group_id == 2) {
                            window.location.href = "<?= base_url() ?>/tryout/petunjukkedua/1/"+group_id;
                        } else if (group_id == 1) {
                            window.location.href = "<?= base_url() ?>/tryout/petunjukpertama/1/"+group_id;
                        } else if (group_id == 4) {
                            window.location.href = "<?= base_url() ?>/dass/petunjukdass/1/"+group_id;
                        } else if (group_id == 5) {
                            window.location.href = "<?= base_url() ?>/sikapkerja/index/"+group_id;
                        }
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
    </script>
</body>

</html>