<?php

namespace App\Controllers;

use App\Models\Usersmodel;

class Belakang  extends BaseController
{

	protected $usersmodel;
	public function __construct()
	{
		$this->session = \Config\Services::session();
		$this->usersmodel = new Usersmodel();
	}

	public function index()
	{
		if ($this->session->get("user_nm") != "") {
			if ($this->session->get("user_group") == "siswa") {
				return redirect()->to(base_url('home'));
			} else if ($this->session->get("user_group") == "owner") {
                return redirect()->to(base_url('admin'));
            } else {
				return redirect()->to(base_url('admin'));
			}
		} else {
			return view('loginadmin');
		}
		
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
    	
		$res = $this->usersmodel->checkloginadmin($u,$p);
		if ($res !== null) {
			$this->session->set($res);
			if ($this->session->user_group == "owner" || $this->session->user_group == "manajer") {
				return redirect()->to(base_url('admin'));
			} else {
				$this->session->setFlashdata('error', 'Akun Anda tidak memiliki akses ke panel admin.');
				return redirect()->to(base_url('belakang'));
			}
		} else {
			$this->session->setFlashdata('error', 'Username atau password tidak sesuai.');
			return redirect()->to(base_url('belakang'));
		} 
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