<?= $this->include('front/include/header') ?>

<body class="layout-top-nav bg-body-tertiary">
    <div class="app-wrapper">
        <?= $this->include('front/navbar') ?>

        <main class="app-main py-3">
            <div class="container">
                <div class="app-content">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-12" style="display: flex;justify-content: center;margin-bottom:20px;">
                                <h2><b>PEMBAHASAN</b></h2>
                            </div>
                            <div class="col-md-12">
                                <?php
                                foreach ($materi as $key) {
                                    if ($key->materi_id == 1) {
                                        $group_id = 2;
                                    } else {
                                        $group_id = 2;
                                    }
                            ?>
                                <div class="col-lg-3" style="width: 20%;border-radius:10px;">
                                    <div class="small-box bg-gray" style="border-radius:10px;">
                                        <div class="inner text-center">
                                            <h3><?= $key->materi_nm ?></h3>
                                        </div>
                                        <a href="<?= base_url() ?>/pembahasan/pilihanmateri/<?= $key->materi_id ?>/<?= $group_id ?>"
                                            class="small-box-footer" style="color:black;">
                                            More info <i class="fa fa-arrow-circle-right"></i>
                                        </a>
                                    </div>
                                </div>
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