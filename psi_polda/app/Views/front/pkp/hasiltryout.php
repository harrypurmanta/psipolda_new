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
                                <h2 style="margin-bottom: 5px;"><b>TERIMA KASIH</b></h2>
                                <h2 style="margin-top: 5px;"><b>Anda telah selesai mengerjakan materi J</b></h2>
                                
                                <div class="col-md-12" style="display: flex;justify-content: center;margin-top:10px;padding-bottom:20px;">
                                    <a href="<?= base_url() ?>" class="btn btn-primary">Kembali</a>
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