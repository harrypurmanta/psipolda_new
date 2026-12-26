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
                        <div class="col-md-12" style="height: 100%; display: flex; justify-content: center; align-items: center;">
                            <div class="bg-gray col-md-10">
                                <h3 style="padding-top:10px;" class="text-center"><b>PETUNJUK PENGERJAAN KOSTICK PAPI</b></h3>
                                <div class="row col-md-12">
                                    <label for="contoh1">Petunjuk :</label>
                                    <p>Ada sembilan puluh ( 90 ) pasang,pilihlah satu dari setiap pasangan tersebut yang Saudara anggap paling dekat menggambarkan diri saudara. Bila tidak satupun dari sebuah pasangan pernyataan yang cocok,pilihlah yang Saudara anggap paling mendekati Isilah jawaban pada kolom yang sudah disediakan pada setiap pernyataan yang Saudara pilih. </p>

                                    <label for="contoh2">Sebagai Contoh :</label>
                                    <table>
                                        <tr>
                                            <td rowspan="2">1.</td>
                                            <td style="padding-left: 10px;">a. Saya adalah pekerja keras</td>
                                        </tr>
                                        <tr>
                                            <td style="padding-left: 10px;">b. Saya tidak mudah murung</td>
                                        </tr>
                                    </table>

                                    <p style="margin-top: 20px;">Dalam hal ini Saudara memilih pernyataan " a ", karena pernyataan " a " merupakan gambaran diri Saudara.
                                    Tetapi jika pernyataan " b " lebih menggambarkan diri Saudara,maka lingkarilah tanda anak panah pada pernyataan " b "</p>
                                    <p>
                                        Kerjakan secepat mungkin dan pilihlah hanya satu pernyataan dari tiap pasang.
                                    </p>
                                    <p>SELAMAT BEKERJA</p>
                                </div>
                                <div class="row col-md-12 text-center" style="margin-top: 20px; padding-bottom: 20px;">
                                    <a href='<?= base_url() ?>/papi/ujian/<?= $request->getUri()->setSilent()->getSegment(3) ?>/<?= $request->getUri()->setSilent()->getSegment(4) ?>' class='btn btn-success' style='font-size:18px;'>Mulai</a>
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