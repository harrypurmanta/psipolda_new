<?= $this->include('front/include/header') ?>
<body class="layout-top-nav bg-body-tertiary">
    <div class="app-wrapper">
        <?= $this->include('front/navbar') ?>

        <main class="app-main py-3">
            <div class="container">
                <div class="app-content">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bg-gray col-md-12 text-center">
                                <h3 style="margin-bottom: 5px;"><b>Selamat</b></h3>
                                <h2 style="margin-top: 5px;"><b>SKOR ANDA</b></h2>
                                <?php
                                    if ($total_skor >= 61) {
                                        $style = "color:green;";
                                    } else {
                                        $style = "color:red;";
                                    }
                                ?>
                                <label style="font-size:72px;<?= $style ?>"><?= $total_skor ?></label><br>
                                <?php
                                    if ($total_skor >= 61) {
                                        echo "<label style='color:green'>(Memenuhi Syarat - MS)</label>";
                                    } else {
                                        echo "<label style='color:red'>(Tidak Memenuhi Syarat - TMS)</label>";
                                    }
                                ?>
                                <div class="col-md-12" style="display: flex;justify-content: center;margin-top:10px;padding-bottom:20px;">
                                    <table class="table" style="width:80%;marign:0 auto;">
                                        <body>
                                            <tr><td style="font-size:25px;text-align:left;font-weight:bold;border-top:1px solid black;">Passhand</td><td style="font-size:25px;text-align:center;font-weight:bold;border-top:1px solid black;">-</td></tr>
                                            <tr><td style="font-size:25px;text-align:left;font-weight:bold;border-top:1px solid black;">Kecerdasan</td><td style="font-size:25px;text-align:center;font-weight:bold;border-top:1px solid black;"><?= $persen_kec ?></td></tr>
                                            <tr><td style="font-size:25px;text-align:left;font-weight:bold;border-top:1px solid black;">Kepribadian</td><td style="font-size:25px;text-align:center;font-weight:bold;border-top:1px solid black;"><?= $persen_kep ?></td></tr>
                                            <tr><td style="font-size:25px;text-align:left;font-weight:bold;border-top:1px solid black;border-bottom:1px solid black;">Sikap Kerja</td><td style="font-size:25px;text-align:center;font-weight:bold;border-top:1px solid black;border-bottom:1px solid black;">-</td></tr>
                                        </body>
                                    </table>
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