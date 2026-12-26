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
                                <?php if ($request->getUri()->setSilent()->getSegment(5) == 1) { ?>
                                    <p class="col-md-12" style="text-align: justify; font-size: 18px;">Dalam kuesioner ini terdapat 52 pernyataan yang perlu dibaca secara teliti dan selanjutnya dijawab. Jawablah semua pernyataan sesuai dengan kondisi diri Anda sebenarnya. </p>
                                    <p>Berikan jawaban pertama yang terlintas di pikiran Anda agar Anda dapat bekerja tepat, cepat, dan spontan.</p>
                                    <p>Apabila Anda merasa setuju dengan pernyataan itu, atau, merasa bahwa pernyataan itu sesuai dengan diri Anda, maka berilah jawaban dengan menghitamkan bulatan huruf "A" di Lembar Jawaban Komputer.</p>
                                    <p>Sedangkan apabila Anda merasa tidak setuju dengan pernyataan itu, atau, merasa tidak sesuai dengan diri Anda, maka berikanlah jawaban dengan menghitamkan bulatan huruf “B” di Lembar Jawaban Komputer..</p>
                                    <a href='<?= base_url() ?>/pkp/ujian/<?= $request->getUri()->setSilent()->getSegment(3) ?>/<?= $request->getUri()->setSilent()->getSegment(4) ?>/<?= $request->getUri()->setSilent()->getSegment(5) ?>' class='btn btn-success' style='font-size:18px;'>Mulai</a>
                                <?php } else if ($request->getUri()->setSilent()->getSegment(5) == 2) { ?>
                                    <p class="col-md-12 text-left" style="text-align: justify; font-size: 18px;">pada tes ini, anda akan menghadapi 22 buah pertanyaan dengan jawaban yang sudah tersedia untuk dipilih : </p>
                                    <div class="text-left" style="margin-left: 20px;">
                                         1. Bila sangat tidak menggambarkan diri anda <br>
                                        2. Bila tidak menggambarkan diri anda <br>
                                        3. Bila agak tidak menggambarkan diri anda <br>
                                        4. Bila agak menggambarkan diri anda <br>
                                        5. Bila menggambarkan diri anda <br>
                                        6. Bila sangat menggambarkan diri anda <br>
                                    </div>
                                    <br>

                                    <p>Pilihlah jawaban sesuai dengan kenyataan yang ada pada diri anda sendiri</p>

                                    <a href='<?= base_url() ?>/pkp/ujian/<?= $request->getUri()->setSilent()->getSegment(3) ?>/<?= $request->getUri()->setSilent()->getSegment(4) ?>/<?= $request->getUri()->setSilent()->getSegment(5) ?>' class='btn btn-success' style='font-size:18px;'>Mulai</a>
                                <?php } else { ?>
                                    <p class="col-md-12" style="text-align: justify; font-size: 18px;">Dibawah ini adalah pernyataan-pernyataan yang menggambarkan profesi anda sebagai anggota kepolisian.</p>
                                    <p>Silahkan pilih pernyataan sesuai tingkatan angka yang menggambarkan tingkat gangguan yang anda alami/rasakan dalam menjalankan tugas sehari-hari selama kurun waktu 6 bulan belakangan ini.</p>

                                    <a href='<?= base_url() ?>/pkp/ujian/<?= $request->getUri()->setSilent()->getSegment(3) ?>/<?= $request->getUri()->setSilent()->getSegment(4) ?>/<?= $request->getUri()->setSilent()->getSegment(5) ?>' class='btn btn-success' style='font-size:18px;'>Mulai</a>
                                <?php } ?>

                                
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