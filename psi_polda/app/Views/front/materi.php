<?= $this->include('front/include/header') ?>

<body class="layout-top-nav bg-body-tertiary">
    <div class="app-wrapper">
        <?= $this->include('front/navbar') ?>

        <main class="app-main py-3">
            <div class="container">
                <div class="app-content">
                    <div class="row">
                    <div class="col-md-12" style="display: flex;justify-content: center;margin-bottom:20px;">
                                <h2><b>MATERI</b></h2>
                    </div>
                        <div class="col-md-12">
                            <?php
                                $session = session();
                                $user_id = (int) (session()->get("user_id") ?? 0);
                                $db = db_connect();
                                foreach ($materi as $key) {
                                    if ($key->materi_id == 1) {
                                        $group_id = 1;
                                    } else {
                                        $group_id = 2;
                                    }

                                    
                                    // $query = $db->query("SELECT * FROM respon a LEFT JOIN times_remaining b ON b.user_id = a.created_user_id AND b.materi_id = a.materi WHERE a.materi = $key->materi_id AND a.created_user_id = $user_id AND a.status_cd = 'normal'")->getResultArray();
                                    $query = $db->query("SELECT * FROM respon WHERE materi = $key->materi_id AND created_user_id = $user_id AND status_cd = 'normal'")->getResultArray();
                                    if (count($query)>0) {
                                        // if ($query[0]['isFinish'] == "finish") {
                                        //     $click = base_url()."/materi/hasiltryout/".$key->materi_id;
                                        //     $class_bg = "bg-green";
                                        // } else {
                                        //     $click = base_url()."/materi/pilihanMateri/".$key->materi_id."/".$group_id;
                                        //     $class_bg = "bg-orange";
                                        // }
                                        $click = base_url()."/materi/hasiltryout/".$key->materi_id;
                                        $class_bg = "bg-green";
                                    } else {
                                        $click = base_url()."/materi/pilihanMateri/".$key->materi_id."/".$group_id;
                                        $class_bg = "bg-gray";
                                    }
                            ?>
                            <div class="col-lg-3" style="width: 20%;border-radius:10px;">
                                <div class="small-box <?= $class_bg ?>" style="border-radius:10px;">
                                    <div class="inner text-center">
                                        <h3><?= $key->materi_nm ?></h3>
                                    </div>
                                    <a href="<?= $click ?>" class="small-box-footer" style="color:black;">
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