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
                            <div class="bg-gray col-md-8 text-center" style="top: 50%;left: 50%;transform: translate(-50%, -50%);height: 300px;">
                                <h3 style="padding-top:10px;"><b>Petunjuk Pengerjaan Soal</b></h3>
                                <p>Pada Materi ini, Anda akan mengerjakan 225 Soal yang berupa pernyataan A dan B.
                                Pilihlah Pernyataan A dan B tersebut berdasarkan pribadi anda.</p>
                                <a href='<?= base_url() ?>/tryout/ujian/<?= $request->getUri()->setSilent()->getSegment(3) ?>/<?= $request->getUri()->setSilent()->getSegment(4) ?>' class='btn btn-success' style='font-size:18px;'>Mulai</a>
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