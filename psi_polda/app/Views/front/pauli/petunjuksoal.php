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
                                <p>Pada Materi ini, Anda harus menjumlahkan angka yang tampil pada layar, Untuk Menjawab soal tersebut, klik pada pilihan 0 sampai 9. 
                                jika hasil penjumlahan hasil nya 2 angka, maka pilihlah angka di belakang nya. 
                                contoh : 
                                6 + 4 = 10 ,anda cukup memilih angka 0, jika 7 + 7 = 14 , anda cukup memilih angka 4 nya saja.
                                Selamat Mengerjakan</p>
                                <p>Anda bisa menggunakan KEYBOARD atau menekan angka pada layar</p>
                                <a href='<?= base_url() ?>/pauli/ujian/<?= $request->getUri()->setSilent()->getSegment(3) ?>/<?= $request->getUri()->setSilent()->getSegment(4) ?>' class='btn btn-success' style='font-size:18px;'>Mulai</a>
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