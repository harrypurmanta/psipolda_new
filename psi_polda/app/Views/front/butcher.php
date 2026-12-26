<?= $this->include('front/include/header') ?>

<body class="layout-top-nav bg-body-tertiary">
    <div class="app-wrapper">
        <main class="app-main py-3">
            <div class="container">
                <div class="app-content">
                    <div class="col-md-12">
                        <object data="<?= base_url() ?>/images/pdf/MENUBUTCHERJUNI2023_susun.pdf" type="application/pdf" frameborder="0" width="100%" height="600px" style="padding: 20px;">
                            <embed src="<?= base_url() ?>/images/pdf/MENUBUTCHERJUNI2023_susun.pdf" width="100%" height="600px"/> 
                        </object>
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