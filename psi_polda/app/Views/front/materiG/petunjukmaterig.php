<?php
$request = \Config\Services::request();
?>
<?= $this->include('front/include/header') ?>
<body class="layout-top-nav bg-body-tertiary">
    <div class="app-wrapper">
        <?= $this->include('front/navbar') ?>

        <main class="app-main py-3">
            <div class="container">
                <div class="app-content">
                    <div class="row">
                        <div class="col-md-12" style="height: 400px;">
                            <div class="bg-gray col-md-8 text-center" style="top: 50%;left: 50%;transform: translate(-50%, -50%);height: 350px;">
                                <h3 style="padding-top:10px;"><b>PETUNJUK PENGERJAAN</b></h3>
                                <p class="col-md-12" style="text-align: justify; font-size: 18px;">Jawablah pernyataan-pernyataan berikut sesuai dengan kondisi yang anda rasakan maupun alami dengan membuat tanda silang (x) pada kolom sebelah kanan setiap soal. Tidak ada jawaban salah benar dalam hal ini. </p>
                                
                                <a href='<?= base_url() ?>/materiG/ujian/<?= $request->getUri()->setSilent()->getSegment(3) ?>/<?= $request->getUri()->setSilent()->getSegment(4) ?>' class='btn btn-success' style='font-size:18px;'>Mulai</a>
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