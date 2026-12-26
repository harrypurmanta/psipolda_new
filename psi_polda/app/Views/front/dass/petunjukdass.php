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
                                <h3 style="padding-top:10px;"><b>PETUNJUK PENGISIAN KUESIONER</b></h3>
                                <p class="col-md-12" style="text-align: justify;">Kuesioner ini terdiri dari berbagai pernyataan yang mungkin sesuai dengan pengalaman saudara dalam menghadapi situasi sehari - hari dalam kurun waktu 3 bulan ini. Anda dapat memilih salah satu jawaban dan memberi tanda silang (X) pada pilihan jawaban yang sesuai dengan diri anda. Terdapat empat pilihan jawaban yang disediakan untuk setiap pernyataan yaitu:</p>
                                <div class="col-md-12" style="text-align: justify;">
                                    <p>0 : Tidak sesuai dengan saya sama sekali, atau tidak pernah.</p>
                                    <p>1 : Sesuai dengan saya sampai tingkat tertentu, atau kadang - kadang.</p>
                                    <p>2 : Sesuai dengan saya sampai batas yang dipertimbangkan, atau lumayan sering.</p>
                                    <p>3 : Sangat sesuai dengan saya, atau sering sekali</p>
                                </div>
                                <a href='<?= base_url() ?>/dass/ujian/<?= $request->getUri()->setSilent()->getSegment(3) ?>/<?= $request->getUri()->setSilent()->getSegment(4) ?>' class='btn btn-success' style='font-size:18px;'>Mulai</a>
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