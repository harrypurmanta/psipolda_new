<?php
$request = \Config\Services::request();
?>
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
                                            <div class="text-center"><h2>Tiu 5</h2></div>
                                            <hr>
                                            <div class="card">
                                                <div class="card-body">
                                                <div class="row col-md-12">
                                                    <div class="col-md-6">
                                                        <table border="0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="text-left text-bold" width="200">Nama</td>
                                                                    <td class="text-center" width="30">:</td>
                                                                    <td class="text-left"><?= $user[0]->person_nm ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-left text-bold" width="100">Pangkat/NRP</td>
                                                                    <td class="text-center" width="30">:</td>
                                                                    <td class="text-left"><?= $user[0]->pangkat ?> / <?= $user[0]->nrp ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-left text-bold" width="100">Kesatuan</td>
                                                                    <td class="text-center" width="30">:</td>
                                                                    <td class="text-left"><?= $user[0]->satuan_nm ?></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <table border="0">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="text-left text-bold" width="150">Jenis Kelamin/Usia</td>
                                                                    <td class="text-center" width="20">:</td>
                                                                    <td class="text-left"><?= ($user[0]->gender_cd=="m"?"Laki-laki":"Perempuan") ?> / <?= $thn_lahir ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-left text-bold" width="200">Tanggal Pemeriksaan</td>
                                                                    <td class="text-center" width="20">:</td>
                                                                    <td class="text-left"><?= date("d-m-Y",strtotime($tanggal_pemeriksaan[0]->created_dttm)) ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-left text-bold" width="200">Pendidikan</td>
                                                                    <td class="text-center" width="20">:</td>
                                                                    <td class="text-left"><?= $user[0]->pendidikan_nm ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-left text-bold" width="200">No. Peserta</td>
                                                                    <td class="text-center" width="20">:</td>
                                                                    <td class="text-left"><?= $notest ?></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                             </div>
                                                </div>
                                            </div>
                                             <div class="col-md-12 ">
                                                <div class="card">
                                                    <div class="card-body">
                                                    <div class="col-md-12">
                                                        <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-center" width="40%"></th>
                                                                <th class="text-center bg-green" width="20%">Benar</th>
                                                                <th class="text-center bg-red" width="20%">Salah</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-left text-bold bg-blue" style="padding-left:10px;">
                                                                    Tipe <?= $request->getUri()->setSilent()->getSegment(7) ?>
                                                                </td>
                                                                <td class="text-center text-bold" style="font-size: 20px;"><?= $benar ?></td>
                                                                <td class="text-center text-bold" style="font-size: 20px;"><?= $salah ?></td>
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
