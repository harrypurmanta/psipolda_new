<?php

namespace App\Controllers;

use App\Models\Usersmodel;
use App\Models\Satuanmodel;
use App\Libraries\BatasPercobaan;

class Login extends BaseController
{

	protected $usersmodel;
	protected $satuanmodel;
	protected $session;
	public function __construct()
	{
		$this->session = \Config\Services::session();
		$this->usersmodel = new Usersmodel();
		$this->satuanmodel = new Satuanmodel();
	}

	public function index()
	{
		if ($this->session->get("user_nm") != "") {
			if ($this->session->get("user_group") == "siswa") {
				return redirect()->to(base_url('home'));
			} else {
				return redirect()->to(base_url('admin'));
			}
		} else {
			return view('login');
		}
		
	}

	public function register()
    {
		$data['satuan'] = $this->satuanmodel->getSatuan()->getResult();
		$data['pendidikan'] = $this->satuanmodel->getPendidikan()->getResult();
        return view('front/register', $data);
    }

	public function squrity()
	{
		if ($this->session->get("username") == "") {
			return redirect()->to(base_url('/'));
		} 
	}

	public function checklogin() {
		
		$u = $this->request->getPost('username');
		$p = $this->request->getPost('password');
    	
		$batas = new BatasPercobaan();
		$kunci = $this->usersmodel->kunciLogin($u);
		$tunggu = $batas->coba($kunci);
		if ($tunggu > 0) {
			return redirect()->to(base_url('/'))->with('error', BatasPercobaan::pesan($tunggu));
		}

		$res = $this->usersmodel->checklogin($u,$p);
			if ($res !== null) {
			$batas->reset($kunci);
			$this->session->set($res);
		  if ($this->session->user_group == "siswa") {
			$ressession = $this->usersmodel->getMaxSessionUser($this->session->user_id)->getResultArray();
			if (count($ressession) > 0) {
				foreach ($ressession as $sess) {
					$session = $sess['session_soal_nm'] + 1;
					$newdata = [
						'session'  => $session,
					];
					$this->session->set($newdata);
				}
			} else {
				$session = 1;
				$newdata = [
					'session'  => $session,
				];
				$this->session->set($newdata);
			}
			$date = date("Y-m-d H:i:s");
			$data = [
				"session_soal_nm" => $session,
				"user_id" => $this->session->user_id,
				"created_dttm" => $date
			];
			$this->usersmodel->simpanSessionUser($data);
			// echo $this->session->session;
		  	return redirect()->to(base_url('home'));
		  } else if ($this->session->user_group == 'owner') {
		  	return redirect()->to(base_url('admin'));
		  } else if ($this->session->user_group == 'kasir') {
		  	return redirect()->to(base_url('kasir'));
		  } else if ($this->session->user_group == 'manajer') {
		  	return redirect()->to(base_url('dashboard'));
		  } else {
		  	return redirect()->to(base_url('/'));
		  }
        } else {
          return redirect()->to(base_url('/'))->with('error', 'Username atau password tidak sesuai.');
        } 
	}

public function simpanregister() {
        $person_nm 		= $this->request->getPost("person_nm");
        $satuan 		= $this->request->getPost("satuan");
        $birth_place 	= $this->request->getPost("birth_place");
        $hari 			= $this->request->getPost("hari");
        $bulan 			= $this->request->getPost("bulan");
        $tahun 			= $this->request->getPost("tahun");
        $cellphone 		= $this->request->getPost("cellphone");
        $addr_txt 		= $this->request->getPost("addr_txt");
        $user_nm 		= $this->request->getPost("user_nm");
        $gender_cd 		= $this->request->getPost("gender_cd");
        // $nrp 			= $this->request->getPost("nrp");
        $pendidikan 	= $this->request->getPost("pendidikan");        
		$pangkat 		= $this->request->getPost("pangkat");
		$birth_dttm		= $tahun."-".$bulan."-".$hari;
// 		echo json_encode($satuan);exit;
        $user_group = "siswa";
        $resCellphone = $this->usersmodel->getbyCellphone($cellphone)->getResult();
        if ($pendidikan == "") {
            $ret = "pendidikankosong";
        } else if ($satuan == "") {
            $ret = "satuankosong";
        } else if (count($resCellphone)>0) {
			$ret = "cellphoneada";
		} else {
			$resnrp = $this->usersmodel->getbynrp($user_nm)->getResult();
			if (count($resnrp)>0) {
				$ret = "nrpada";
			} else {
				$resusernm = $this->usersmodel->checkUsernm($user_nm)->getResult();
				if (count($resusernm)>0) {
					$ret = "userada";
				} else {
					$data = [
						"person_nm" => $person_nm,
						"satuan" => $satuan,
						"birth_place" => $birth_place,
						"birth_dttm" => $birth_dttm,
						"cellphone" => $cellphone,
						"addr_txt" => $addr_txt,
						"gender_cd" => $gender_cd,
						"nrp" => $user_nm,
						"pendidikan" => $pendidikan,				
						"pangkat" => $pangkat,
						'status_cd' => 'normal'
					];
					$person_id = $this->usersmodel->simpanperson($data);
					$pwd = $this->usersmodel->hashPassword((string) $cellphone);
					$datas = [
						"user_nm" => $user_nm,
						"pwd0" => $pwd,
						"user_group" => $user_group,
						"person_id" => $person_id,
						'status_cd' => 'normal'
					];
					$user_id = $this->usersmodel->simpanuser($datas);
					$ret = "sukses";
				}
			}
		}
        echo json_encode($ret);
    }

	public function logout()
	{
		$session = session();
		$session->destroy();
		return redirect()->to('/');

		// $this->session->destroy();
		// return redirect()->to(site_url('/'));
	}
}