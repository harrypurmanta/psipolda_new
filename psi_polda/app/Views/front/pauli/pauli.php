<?= $this->include('front/include/header') ?>

<body class="layout-top-nav bg-body-tertiary">
    <div class="app-wrapper">
        <?= $this->include('front/navbar') ?>

        <main class="app-main py-3">
            <div class="container">
                <div class="app-content">
                    <div class="row">
                    <div class="col-md-12" style="display: flex;justify-content: center;margin-bottom:20px;">
                                <h2><b>SIKAP KERJA</b></h2>
                            </div>
                        <div class="col-md-12">
                            <?php
                                foreach ($group as $key) {
                            ?>
                            <div class="col-lg-3" style="width: 20%;border-radius:10px;">
                                <div class="small-box bg-gray" style="border-radius:10px;">
                                    <div class="inner text-center">
                                        <h4><?= $key->sk_group_nm ?></h4>
                                    </div>
                                    <a href="<?= base_url() ?>/sikapkerja/pilihansk/<?= $key->sk_group_id ?>" class="small-box-footer" style="color:black;">
                                        More info <i class="fa fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                            <?php } ?>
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