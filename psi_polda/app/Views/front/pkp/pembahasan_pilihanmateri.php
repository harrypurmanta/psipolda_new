<?= $this->include('front/include/header') ?>
<body class="layout-top-nav bg-body-tertiary">
    <div class="app-wrapper">
        <?= $this->include('front/navbar') ?>

        <main class="app-main py-3">
            <div class="container">
                <div class="app-content">
                    <div class="row">
                        <div class="col-md-12" style="height: 400px;">
                            <div class="bg-gray col-md-8 text-center" style="top: 50%;left: 50%;transform: translate(-50%, -50%);height: 300px;">
                                <h3 style="padding-top:10px;"><b>Petunjuk Pengerjaan Soal</b></h3>
                                <h3><b><?= $group[0]->group_nm ?></b></h3>
                                <p>Saat anda klik tombol <b><i>Mulai</i></b>, Maka akan langsung masuk ke Pengerjaan soal Selamat Mengerjakan</p>
                                <?php
                                    if ($group[0]->group_soal_id == 4) {
                                        echo "<a href='".base_url()."/pembahasan/sikapkerja/".$materi_id."/".$group[0]->group_soal_id."' class='btn btn-success' style='font-size:18px;'>Mulai</a>";
                                    } else {
                                        echo "<a href='".base_url()."/pembahasan/ujian/".$materi_id."/".$group[0]->group_soal_id."' class='btn btn-success' style='font-size:18px;'>Mulai</a>";
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?= $this->include('front/footer') ?>
    </div>
    <?= $this->include('front/include/js') ?>
</body>

</html>