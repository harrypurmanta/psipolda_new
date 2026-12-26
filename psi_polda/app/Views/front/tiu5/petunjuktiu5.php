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
                        <div class="col-md-12" style="height: 100%;">
                            <div class="bg-gray col-md-8">
                                <h3 style="padding-top:10px;" class="text-center"><b>PETUNJUK PENGERJAAN TIU 5</b></h3>
                                <div class="row col-md-12">
                                    <label for="contoh1">Contoh 1 :</label>
                                    <img src="../../../images/petunjuk/tiu5/contoh1.PNG" alt="" style="object-fit: contain; width: 100%; height: 100%;">
                                    <p>Bila A dikecilkan diperoleh B. Bila sekarang dengan C dilakukan hal yang serupa, jadi C dikecilkan, diperoleh gambar 2, maka dari itu gambar 2dicoret di bawahnya</p>

                                    <label for="contoh1">Contoh 2 :</label>
                                    <img src="../../../images/petunjuk/tiu5/contoh2.PNG" alt="" style="object-fit: contain; width: 100%; height: 100%;">
                                    <p>Bila A diputar diperoleh B. Bila C diputar diperoleh gambar . . . . . . . . Carilah gambar tersebut dan berilah coretan di bawahnya.</p>

                                    <label for="contoh1">Latihan :</label>
                                    <p>Seperti halnya A. diubah menjadi B, demikian pula C diubah menjadi salah satu dari kelima gambar berikutnya. Carilah gambar tersebut dan berilah coretan di bawahnya.</p>
                                    <img src="../../../images/petunjuk/tiu5/contoh3.PNG" alt="" style="object-fit: contain; width: 100%; height: 100%;">

                                </div>
                                <div class="row col-md-12 text-center" style="margin-top: 20px; padding-bottom: 20px;">
                                    <a href='<?= base_url() ?>/tiu5/ujian/<?= $request->getUri()->setSilent()->getSegment(3) ?>/<?= $request->getUri()->setSilent()->getSegment(4) ?>' class='btn btn-success' style='font-size:18px;'>Mulai</a>
                                </div>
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