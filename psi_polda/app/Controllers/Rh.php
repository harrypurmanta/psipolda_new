<?php
namespace App\Controllers;
use App\Models\Riwayathidupmodel;
use App\Models\Soalmodel;
class Rh extends BaseController
{
    protected $riwayathidupmodel;
    protected $soalmodel;
    protected $session;
    public function __construct()
	{
		$this->session = \Config\Services::session();
        $this->riwayathidupmodel = new Riwayathidupmodel();
        $this->soalmodel = new Soalmodel();
	}


    // Pemilik data selalu dari session, bukan dari person_id kiriman browser.
    private function personId(): int
    {
        return $this->session->get('user_nm') == '' ? 0 : (int) $this->session->get('person_id');
    }

    private function milikSendiri(string $tabel, int $id): bool
    {
        return $this->riwayathidupmodel->isMilikPerson($tabel, $id, $this->personId());
    }

    private function tolakAkses(int $status = 403)
    {
        $pesan = $status === 401 ? 'Silakan login terlebih dahulu.' : 'Data tidak ditemukan.';

        return $this->response->setStatusCode($status)->setJSON(['error' => $pesan]);
    }

    public function index()
    {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        
        $data = [
            'pengajuan' => $this->riwayathidupmodel->getJenisPengajuan()->getResult(),
            'NoTest' => $this->riwayathidupmodel->getNotest($this->session->user_id)->getResult(),
            'agama' => $this->riwayathidupmodel->getAgama()->getResult(),
            'merried' => $this->riwayathidupmodel->getStatusPernikahan()->getResult(),
            'jenjang' => $this->riwayathidupmodel->getJenjangPendidikan()->getResult(),
            'riwayathidup' => $this->riwayathidupmodel->getRiwayatHidupByUserId($this->session->user_id)->getResult(),
            'no_soal' => $this->riwayathidupmodel->getPertanyaanInventori()->getResult()
        ];
        
        return view('front/rh/index',$data);
        
    }

    public function simpanjawaban() {
        if ($this->personId() === 0) {
            return $this->tolakAkses(401);
        }
        $jawaban = $this->request->getPost('jawaban');
        foreach ($jawaban as $pertanyaan_id => $isi) {
            

            $res = $this->riwayathidupmodel->getJawabanInventori($pertanyaan_id, $this->session->person_id)->getResult();
            if (count($res)>0) {
                $data = [
                    'jawaban' => $isi
                ];
                $simpan = $this->riwayathidupmodel->updatejawaban($pertanyaan_id, $this->session->person_id, $data);
            } else {
                $data = [
                    'inventori_pertanyaan_id' => $pertanyaan_id,
                    'jawaban' => $isi,
                    'person_id' => $this->session->person_id
                ];
                $simpan = $this->riwayathidupmodel->simpanjawaban($data);
            }
        }
        if ($simpan) {
            echo json_encode('success');
        } else {
            echo json_encode('gagal');
        }
    }

    public function simpantandatangan()
    {
        // Pemilik tanda tangan selalu dari session, bukan dari person_id kiriman browser.
        $person_id = (int) $this->session->get('person_id');
        if ($this->session->get('user_nm') == '' || $person_id === 0) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Silakan login terlebih dahulu.']);
        }

        $riwayat_hidup_id = (int) $this->request->getPost('riwayat_hidup_id');
        if (! $this->milikSendiri('riwayat_hidup', $riwayat_hidup_id)) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Data riwayat hidup tidak ditemukan.']);
        }

        $parts  = explode(',', (string) $this->request->getPost('foto'));
        $binary = base64_decode(end($parts), true);
        $info   = $binary === false || $binary === '' ? false : @getimagesizefromstring($binary);
        if ($info === false || $info[2] !== IMAGETYPE_PNG) {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'Foto tidak valid.']);
        }

        $person = $this->riwayathidupmodel->getByPersonId($person_id)->getResult();
        $nama   = preg_replace('/[^A-Za-z0-9_-]+/', '_', $person[0]->person_nm ?? '');

        $namaFile   = 'ttd_' . $person_id . '_' . substr($nama, 0, 100) . '_' . date('Ymd') . '.png';
        $folderPath = FCPATH . 'images/ttd/';
        if (! is_dir($folderPath)) {
            mkdir($folderPath, 0755, true);
        }

        $filePath = $folderPath . $namaFile;
        if (file_put_contents($filePath, $binary) === false) {
            return $this->response->setStatusCode(500)->setJSON(['error' => 'gagal']);
        }

        $simpan = $this->riwayathidupmodel->updateriwayathidup($riwayat_hidup_id, [
            'person_id'   => $person_id,
            'nama_file'   => $namaFile,
            'lokasi_file' => $filePath,
            'tempat_ttd'  => $this->request->getPost('tempat_ttd'),
            'tanggal_ttd' => date('Y-m-d'),
        ]);

        return $this->response->setJSON(json_encode($simpan ? 'sukses' : 'gagal'));
    }

    public function InsertNoTest() {
        if ($this->personId() === 0) {
            return $this->tolakAkses(401);
        }
        $notest = $this->request->getPost('notest');
        $group_id = $this->request->getPost('group_id');

        $dataexam = [
            "group_id" => $group_id,
            "materi_id" => 1,
            "user_id" => $this->session->user_id,
            "no_antrian" => $notest,
        ];

        $res_user_exam = $this->riwayathidupmodel->getUserExam($this->session->user_id, $group_id)->getResult();

        if (count($res_user_exam)>0) {
            $insertexam = $this->riwayathidupmodel->updateexam($res_user_exam[0]->user_exam, $dataexam);
        } else {
            $insertexam = $this->riwayathidupmodel->insertexam($dataexam);
        }
        
        if ($insertexam) {
            $ret = "sukses"; 
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
    }
    
    public function loadExistingIdentitas() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        
        $riwayathidup = $this->riwayathidupmodel->getRiwayatHidupByUserId($this->session->user_id)->getResult();
        echo json_encode($riwayathidup);
    }

    public function getDataKeluarga() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        $person_id = $this->personId();
        $keluarga = $this->riwayathidupmodel->getDataKeluargaByPersonId($person_id)->getResult();
        echo json_encode($keluarga);
    }

    public function getDataPendidikanFormal() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        $person_id = $this->personId();
        $formal = $this->riwayathidupmodel->getDataPendidikanFormalByPersonId($person_id)->getResult();
        echo json_encode($formal);
    }

    public function getDataPendidikanFormalById() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        $riwayat_pendidikan_formal_id = (int) $this->request->getPost('riwayat_pendidikan_formal_id');
        if (! $this->milikSendiri('riwayat_pendidikan_formal', $riwayat_pendidikan_formal_id)) {
            return $this->tolakAkses();
        }
        $keluarga = $this->riwayathidupmodel->getDataPendidikanFormalById($riwayat_pendidikan_formal_id)->getResult();
        echo json_encode($keluarga);
    }

    public function getDataPendidikanPolri() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        $person_id = $this->personId();
        $res = $this->riwayathidupmodel->getDataPendidikanPolriByPersonId($person_id)->getResult();
        echo json_encode($res);
    }

    public function getDataPendidikanPolriById() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        $riwayat_pendidikan_polri_id = (int) $this->request->getPost('riwayat_pendidikan_polri_id');
        if (! $this->milikSendiri('riwayat_pendidikan_polri', $riwayat_pendidikan_polri_id)) {
            return $this->tolakAkses();
        }
        $res = $this->riwayathidupmodel->getDataPendidikanPolriById($riwayat_pendidikan_polri_id)->getResult();
        echo json_encode($res);
    }

    public function getDataPendidikanSpesialis() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        $person_id = $this->personId();
        $res = $this->riwayathidupmodel->getDataPendidikanSpesialisByPersonId($person_id)->getResult();
        echo json_encode($res);
    }

    public function getDataPendidikanSpesialisById() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        $riwayat_pendidikan_spesialis_id = (int) $this->request->getPost('riwayat_pendidikan_spesialis_id');
        if (! $this->milikSendiri('riwayat_pendidikan_polri', $riwayat_pendidikan_spesialis_id)) {
            return $this->tolakAkses();
        }
        $res = $this->riwayathidupmodel->getDataPendidikanSpesialisById($riwayat_pendidikan_spesialis_id)->getResult();
        echo json_encode($res);
    }

    public function getDataRiwayatPekerjaan() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        $person_id = $this->personId();
        $res = $this->riwayathidupmodel->getDataRiwayatPekerjaanByPersonId($person_id)->getResult();
        echo json_encode($res);
    }

    public function getDataRiwayatPekerjaanById() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        $riwayat_pekerjaan_id = (int) $this->request->getPost('riwayat_pekerjaan_id');
        if (! $this->milikSendiri('riwayat_pekerjaan', $riwayat_pekerjaan_id)) {
            return $this->tolakAkses();
        }
        $res = $this->riwayathidupmodel->getDataRiwayatPekerjaanById($riwayat_pekerjaan_id)->getResult();
        echo json_encode($res);
    }

    function simpanidentitas() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        
        $riwayat_hidup_id = (int) $this->request->getPost('riwayat_hidup_id');
        if ($riwayat_hidup_id !== 0 && ! $this->milikSendiri('riwayat_hidup', $riwayat_hidup_id)) {
            return $this->tolakAkses();
        }
        $jenis_pengajuan_id = $this->request->getPost('jenis_pengajuan_id');
        $person_id = $this->personId();
        $person_nm = $this->request->getPost('person_nm');
        $birth_place = $this->request->getPost('birth_place');
        // $birth_dttm = $this->request->getPost('birth_dttm');
        $gender_cd = $this->request->getPost('gender_cd');
        $addr_txt = $this->request->getPost('addr_txt');
        $religion = $this->request->getPost('religion');
        $status_pernikahan = $this->request->getPost('status_pernikahan');
        $jabatan_id = $this->request->getPost('jabatan_id');
        $pangkat = $this->request->getPost('pangkat');
        $nrp = $this->request->getPost('nrp');
        $addr_txt_office = $this->request->getPost('addr_txt_office');
        $nama_atasan = $this->request->getPost('nama_atasan');
        $jabatan_atasan = $this->request->getPost('jabatan_atasan');
        $cellphone = $this->request->getPost('cellphone');
        $email = $this->request->getPost('email');
        $hari 			= $this->request->getPost("hari_lahir");
        $bulan 			= $this->request->getPost("bulan_lahir");
        $tahun 			= $this->request->getPost("tahun_lahir");
        $birth_dttm		= $tahun."-".$bulan."-".$hari;

        $data = [
            'person_nm' => $person_nm,
            'birth_place' => $birth_place,
            'birth_dttm' => $birth_dttm,
            'gender_cd' => $gender_cd,
            'addr_txt' => $addr_txt,
            'religion' => $religion,
            'status_pernikahan' => $status_pernikahan,
            'jabatan' => $jabatan_id,
            'pangkat' => $pangkat,
            'nrp' => $nrp,
            'addr_txt_office' => $addr_txt_office,
            'nama_atasan' => $nama_atasan,
            'jabatan_atasan' => $jabatan_atasan,
            'cellphone' => $cellphone,
            'email' => $email
        ];
        
        $update = $this->riwayathidupmodel->updateidentitas($person_id, $data);

        $data_riwayat_hidup = [
            'jenis_pengajuan_id' => $jenis_pengajuan_id,
            'person_id' => $person_id,
        ];

        if (empty($riwayat_hidup_id)) {
            $riwayat_hidup = $this->riwayathidupmodel->simpanriwayathidup($data_riwayat_hidup);
        } else {
            $riwayat_hidup = $this->riwayathidupmodel->updateriwayathidup($riwayat_hidup_id, $data_riwayat_hidup);
        }
        
        if ($riwayat_hidup) {
            echo json_encode("berhasil");
        } else {
            echo json_encode("gagal");
        }
    }

    function simpankeluarga() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        $person_id = $this->personId();
        $keluarga_id = (int) $this->request->getPost('keluarga_id');
        if ($keluarga_id !== 0 && ! $this->milikSendiri('keluarga', $keluarga_id)) {
            return $this->tolakAkses();
        }
        $person_nm_keluarga = $this->request->getPost('person_nm_keluarga');
        $hubungan = $this->request->getPost('hubungan');
        $jenis_kelamin = $this->request->getPost('jenis_kelamin');
        $tempat_lahir = $this->request->getPost('tempat_lahir');
        // $tanggal_lahir = $this->request->getPost('tanggal_lahir');
        $hari 			= $this->request->getPost("hari_lahir_keluarga");
        $bulan 			= $this->request->getPost("bulan_lahir_keluarga");
        $tahun 			= $this->request->getPost("tahun_lahir_keluarga");
        $tanggal_lahir		= $tahun."-".$bulan."-".$hari;
        $pendidikan_keluarga = $this->request->getPost('pendidikan_keluarga');
        $pekerjaan = $this->request->getPost('pekerjaan');

        $data = [
            'person_id' => $person_id,
            'keluarga_nm' => $person_nm_keluarga,
            'hubungan' => $hubungan,
            'jenis_kelamin' => $jenis_kelamin,
            'tempat_lahir' => $tempat_lahir,
            'tanggal_lahir' => $tanggal_lahir,
            'pendidikan' => $pendidikan_keluarga,
            'pekerjaan' => $pekerjaan
        ];

        if (empty($keluarga_id)) {
            $res = $this->riwayathidupmodel->simpankeluarga($data);
        } else {
            $res = $this->riwayathidupmodel->updatekeluarga($keluarga_id, $data);
        }
         
        if ($res) {
            echo json_encode("berhasil");
        } else {
            echo json_encode("gagal");
        }
    }

    public function simpanpendidikanformal() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}

        $riwayat_pendidikan_formal_id = (int) $this->request->getPost('riwayat_pendidikan_formal_id');
        if ($riwayat_pendidikan_formal_id !== 0 && ! $this->milikSendiri('riwayat_pendidikan_formal', $riwayat_pendidikan_formal_id)) {
            return $this->tolakAkses();
        }
        $person_id = $this->personId();
        $nama_sekolah = $this->request->getPost('nama_sekolah');
        $jenjang_pendidikan_id = $this->request->getPost('jenjang_pendidikan_id');
        $jurusan = $this->request->getPost('jurusan');
        $tempat = $this->request->getPost('tempat');
        $tahun_mulai = $this->request->getPost('tahun_mulai');
        $tahun_selesai = $this->request->getPost('tahun_selesai');
        $keterangan = $this->request->getPost('keterangan');

        $data = [
            'person_id' => $person_id,
            'nama_sekolah' => $nama_sekolah,
            'jenjang_pendidikan_id' => $jenjang_pendidikan_id,
            'jurusan' => $jurusan,
            'tempat' => $tempat,
            'tahun_mulai' => $tahun_mulai,
            'tahun_selesai' => $tahun_selesai,
            'keterangan' => $keterangan
        ];

        if (empty($riwayat_pendidikan_formal_id)) {
            $res = $this->riwayathidupmodel->simpanpendidikanformal($data);
        } else {
            $res = $this->riwayathidupmodel->updatependidikanformal($riwayat_pendidikan_formal_id, $data);
        }
         
        if ($res) {
            echo json_encode("berhasil");
        } else {
            echo json_encode("gagal");
        }
    }

    public function simpanpendidikanpolri() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}

        $riwayat_pendidikan_polri_id = (int) $this->request->getPost('riwayat_pendidikan_polri_id');
        if ($riwayat_pendidikan_polri_id !== 0 && ! $this->milikSendiri('riwayat_pendidikan_polri', $riwayat_pendidikan_polri_id)) {
            return $this->tolakAkses();
        }
        $person_id = $this->personId();
        $jenis_pendidikan_polri = $this->request->getPost('jenis_pendidikan_polri');
        $tempat_pendidikan_polri = $this->request->getPost('tempat_pendidikan_polri');
        $tahun_pendidikan_polri = $this->request->getPost('tahun_pendidikan_polri');
        $keterangan_pendidikan_polri = $this->request->getPost('keterangan_pendidikan_polri');
        $tipe_pendidikan_polri = $this->request->getPost('tipe_pendidikan_polri');

        $data = [
            'person_id' => $person_id,
            'jenis' => $jenis_pendidikan_polri,
            'tempat' => $tempat_pendidikan_polri,
            'tahun' => $tahun_pendidikan_polri,
            'keterangan' => $keterangan_pendidikan_polri,
            'tipe' => 1,
        ];

        if (empty($riwayat_pendidikan_polri_id)) {
            $res = $this->riwayathidupmodel->simpanpendidikanpolri($data);
        } else {
            $res = $this->riwayathidupmodel->updatependidikanpolri($riwayat_pendidikan_polri_id, $data);
        }
         
        if ($res) {
            echo json_encode("berhasil");
        } else {
            echo json_encode("gagal");
        }
    }

    public function simpanpendidikanspesialis() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}

        $riwayat_pendidikan_spesialis_id = (int) $this->request->getPost('riwayat_pendidikan_spesialis_id');
        if ($riwayat_pendidikan_spesialis_id !== 0 && ! $this->milikSendiri('riwayat_pendidikan_polri', $riwayat_pendidikan_spesialis_id)) {
            return $this->tolakAkses();
        }
        $person_id = $this->personId();
        $jenis_pendidikan_spesialis = $this->request->getPost('jenis_pendidikan_spesialis');
        $tempat_pendidikan_spesialis = $this->request->getPost('tempat_pendidikan_spesialis');
        $tahun_pendidikan_spesialis = $this->request->getPost('tahun_pendidikan_spesialis');
        $keterangan_pendidikan_spesialis = $this->request->getPost('keterangan_pendidikan_spesialis');
        $tipe_pendidikan_spesialis = $this->request->getPost('tipe_pendidikan_spesialis');

        $data = [
            'person_id' => $person_id,
            'jenis' => $jenis_pendidikan_spesialis,
            'tempat' => $tempat_pendidikan_spesialis,
            'tahun' => $tahun_pendidikan_spesialis,
            'keterangan' => $keterangan_pendidikan_spesialis,
            'tipe' => 2,
        ];

        if (empty($riwayat_pendidikan_spesialis_id)) {
            $res = $this->riwayathidupmodel->simpanpendidikanspesialis($data);
        } else {
            $res = $this->riwayathidupmodel->updatependidikanspesialis($riwayat_pendidikan_spesialis_id, $data);
        }
         
        if ($res) {
            echo json_encode("berhasil");
        } else {
            echo json_encode("gagal");
        }
    }

    public function simpanriwayatpekerjaan() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}

        $riwayat_pekerjaan_id = (int) $this->request->getPost('riwayat_pekerjaan_id');
        if ($riwayat_pekerjaan_id !== 0 && ! $this->milikSendiri('riwayat_pekerjaan', $riwayat_pekerjaan_id)) {
            return $this->tolakAkses();
        }
        $person_id = $this->personId();
        $riwayat_jabatan = $this->request->getPost('riwayat_jabatan');
        // $riwayat_mulai = $this->request->getPost('riwayat_mulai');
        // $riwayat_selesai = $this->request->getPost('riwayat_selesai');
        $riwayat_bagian = $this->request->getPost('riwayat_bagian');
        $riwayat_satker = $this->request->getPost('riwayat_satker');
        
        $hari			        = '01';
        $bulan_mulai 			= $this->request->getPost("bulan_mulai_pekerjaan");
        $tahun_mulai 			= $this->request->getPost("tahun_mulai_pekerjaan");
        $riwayat_mulai		    = $tahun_mulai."-".$bulan_mulai."-".$hari;

        $bulan_selesai			= $this->request->getPost("bulan_selesai_pekerjaan");
        $tahun_selesai 			= $this->request->getPost("tahun_selesai_pekerjaan");
        $riwayat_selesai	    = $tahun_selesai."-".$bulan_selesai."-".$hari;

        $data = [
            'person_id' => $person_id,
            'jabatan' => $riwayat_jabatan,
            'mulai' => $riwayat_mulai,
            'selesai' => $riwayat_selesai,
            'bagian' => $riwayat_bagian,
            'satker' => $riwayat_satker
        ];

        if (empty($riwayat_pekerjaan_id)) {
            $res = $this->riwayathidupmodel->simpanriwayatpekerjaan($data);
        } else {
            $data['riwayat_pekerjaan_id'] = $riwayat_pekerjaan_id;
            $res = $this->riwayathidupmodel->updateriwayatpekerjaan($riwayat_pekerjaan_id, $data);
        }
         
        if ($res) {
            echo json_encode("berhasil");
        } else {
            echo json_encode("gagal");
        }
    }

    public function getKeluargaById() {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		}
        $keluarga_id = (int) $this->request->getPost('keluarga_id');
        if (! $this->milikSendiri('keluarga', $keluarga_id)) {
            return $this->tolakAkses();
        }
        $keluarga = $this->riwayathidupmodel->getDataKeluargaById($keluarga_id)->getResult();
        echo json_encode($keluarga);
    }

    public function hapuskeluarga() {
        if ($this->personId() === 0) {
            return $this->tolakAkses(401);
        }
        $keluarga_id = (int) $this->request->getPost('keluarga_id');
        if (! $this->milikSendiri('keluarga', $keluarga_id)) {
            return $this->tolakAkses();
        }
        $data = [
            'status_cd' => 'nullified'
        ];
        $res = $this->riwayathidupmodel->updatekeluarga($keluarga_id, $data);
        if ($res) {
            echo json_encode("berhasil");
        } else {
            echo json_encode("gagal");
        }
    }

    public function hapuspendidikanformal() {
        if ($this->personId() === 0) {
            return $this->tolakAkses(401);
        }
        $riwayat_pendidikan_formal_id = (int) $this->request->getPost('riwayat_pendidikan_formal_id');
        if (! $this->milikSendiri('riwayat_pendidikan_formal', $riwayat_pendidikan_formal_id)) {
            return $this->tolakAkses();
        }
        $data = [
            'status_cd' => 'nullified'
        ];
        $res = $this->riwayathidupmodel->updatependidikanformal($riwayat_pendidikan_formal_id, $data);
        if ($res) {
            echo json_encode("berhasil");
        } else {
            echo json_encode("gagal");
        }
    }

    public function hapuspendidikanpolri() {
        if ($this->personId() === 0) {
            return $this->tolakAkses(401);
        }
        $riwayat_pendidikan_polri_id = (int) $this->request->getPost('riwayat_pendidikan_polri_id');
        if (! $this->milikSendiri('riwayat_pendidikan_polri', $riwayat_pendidikan_polri_id)) {
            return $this->tolakAkses();
        }
        $data = [
            'status_cd' => 'nullified'
        ];
        $res = $this->riwayathidupmodel->updatependidikanpolri($riwayat_pendidikan_polri_id, $data);
        if ($res) {
            echo json_encode("berhasil");
        } else {
            echo json_encode("gagal");
        }
    }

    public function hapuspendidikanspesialis() {
        if ($this->personId() === 0) {
            return $this->tolakAkses(401);
        }
        $riwayat_pendidikan_spesialis_id = (int) $this->request->getPost('riwayat_pendidikan_spesialis_id');
        if (! $this->milikSendiri('riwayat_pendidikan_polri', $riwayat_pendidikan_spesialis_id)) {
            return $this->tolakAkses();
        }
        $data = [
            'status_cd' => 'nullified'
        ];
        $res = $this->riwayathidupmodel->updatependidikanspesialis($riwayat_pendidikan_spesialis_id, $data);
        if ($res) {
            echo json_encode("berhasil");
        } else {
            echo json_encode("gagal");
        }
    }

    public function hapusriwayatpekerjaan() {
        if ($this->personId() === 0) {
            return $this->tolakAkses(401);
        }
        $riwayat_pekerjaan_id = (int) $this->request->getPost('riwayat_pekerjaan_id');
        if (! $this->milikSendiri('riwayat_pekerjaan', $riwayat_pekerjaan_id)) {
            return $this->tolakAkses();
        }
        $data = [
            'status_cd' => 'nullified'
        ];
        $res = $this->riwayathidupmodel->updateriwayatpekerjaan($riwayat_pekerjaan_id, $data);
        if ($res) {
            echo json_encode("berhasil");
        } else {
            echo json_encode("gagal");
        }
    }
    
    
}