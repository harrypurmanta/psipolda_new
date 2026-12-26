<?= $this->include('admin/template/head') ?>
<body class="layout-top-nav bg-body-tertiary">
<div class="app-wrapper">

  <!-- Navbar -->
  <?= $this->include('admin/navbar') ?>
  <!-- /.navbar -->

  <!-- Content Wrapper. Contains page content -->
  <main class="app-main">
    <!-- Content Header (Page header) -->
    <div class="app-content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
          
          </div><!-- /.col -->
          <div class="col-sm-6">
        
          </div><!-- /.col -->
        </div><!-- /.row -->
      </main>
</div>
    <div class="app-content">
      <div class="container">
        <div class="row">
        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="col-md-6">
                                                <p class="text-center">KEPOLISIAN NEGARA REPUBLIK INDONESIA <br>
                                                        DAERAH SUMATERA SELATAN <br>
                                                        BIRO SUMBER DAYA MANUSIA
                                                    </p>
                                                    <hr style="border: 1px solid black; margin-top: -12px !important;">
                                            </div>
                                            

                                            <div class="text-center"><h2>BDI</h2></div>
                                            <hr>

                                            <div class="card">
                                                <div class="card-body" style="padding-left: 0px; padding-right: 0px;">
                                                <div class="row col-md-12">
                                                    <div class="col-md-6" style="padding-left: 10px; padding-right: 0px;">
                                                        <table border="0" width="100%">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="vertical-align: top;" class="text-left text-bold" width="110">Nama</td>
                                                                    <td style="vertical-align: top;" class="text-cente text-boldr" width="20">:</td>
                                                                    <td style="vertical-align: top;" class="text-left"><?= $user[0]->person_nm ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="vertical-align: top;" class="text-left text-bold" width="110">Pangkat/NRP</td>
                                                                    <td style="vertical-align: top;" class="text-center text-bold" width="20">:</td>
                                                                    <td style="vertical-align: top;" class="text-left"><?= $user[0]->pangkat ?> / <?= $user[0]->nrp ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="vertical-align: top;" class="text-left text-bold" width="110">Kesatuan</td>
                                                                    <td style="vertical-align: top;" class="text-center text-bold" width="20">:</td>
                                                                    <td style="vertical-align: top;" class="text-left"><?= $user[0]->satuan_nm ?></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="col-md-6" style="padding-left: 10px; padding-right: 0px;">
                                                        <table border="0" width="100%">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="vertical-align: top;" class="text-left text-bold" width="150">Jenis Kelamin/Usia</td>
                                                                    <td style="vertical-align: top;" class="text-center text-bold" width="20">:</td>
                                                                    <td style="vertical-align: top;" class="text-left"><?= ($user[0]->gender_cd=="m"?"Laki-laki":"Perempuan") ?> / <?= $thn_lahir ?> Thn</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="vertical-align: top;" class="text-left text-bold" width="150">tgl Pemeriksaan</td>
                                                                    <td style="vertical-align: top;" class="text-center text-bold" width="20">:</td>
                                                                    <td style="vertical-align: top;" class="text-left"><?= date("d-m-Y",strtotime($tanggal_pemeriksaan[0]->created_dttm)) ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="vertical-align: top;" class="text-left text-bold" width="150">Pendidikan</td>
                                                                    <td style="vertical-align: top;" class="text-center text-bold" width="20">:</td>
                                                                    <td style="vertical-align: top;" class="text-left"><?= $user[0]->pendidikan_nm ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="vertical-align: top;" class="text-left text-bold" width="150">No. Peserta</td>
                                                                    <td style="vertical-align: top;" class="text-center text-bold" width="20">:</td>
                                                                    <td style="vertical-align: top;" class="text-left"><?= $notest ?></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                             </div>
                                                </div>
                                            </div>
                                             
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="col-md-12">
                                                        <table border="0">
                                                            <tbody>
                                                                <tr>
                                                                    <td width="100px"><strong>Total</strong></td>
                                                                    <td width="20px" class="text-center"><strong>:</strong></td>
                                                                    <td width="150px" id="td_total"><?= $total ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td width="100px"><strong>Kategori</strong></td>
                                                                    <td width="20px" class="text-center"><strong>:</strong></td>
                                                                    <td width="150px" id="td_kategori"><?= $kategori ?></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                            </div>
                        </div>
        </div>
      </div>
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.conl-sidebar -->

  <!-- Main Footer -->
  
</div>
<?= $this->include('admin/template/scriptjs') ?>
</body>
</html>

