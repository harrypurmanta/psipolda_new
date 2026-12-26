<?= $this->include('front/include/header') ?>

<body class="layout-top-nav bg-body-tertiary">
    <div class="app-wrapper">
        <main class="app-main py-3">
            <div class="container">
                <div class="app-content">
                    <div class="col-md-12">
                        <iframe id="myIframe" src="<?= base_url() ?>/images/pdf/PrevLVBMenuKecil_merged.pdf" style="width: 100%;height: 900px;border: none;"></iframe>
                    </div>
                </div>
            </div>
        </main>
</div>
    <?= $this->include('front/include/js') ?>
    <script>
    var iframe = document.getElementById("myIframe");
 
    iframe.onload = function(){
    iframe.contentWindow.document.body.scrollHeight + 'px';
    }
    </script>
</body>
</html>