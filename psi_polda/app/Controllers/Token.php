<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\Usersmodel;
use App\Models\Soalmodel;
use App\Models\Tokenmodel;
use App\Libraries\BatasPercobaan;
use App\Libraries\IzinUjian;
use TCPDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class Token extends BaseController
{
    protected $usermodel;
    protected $soalmodel;
    protected $tokenmodel;
    public function __construct()
	{
		$this->session = \Config\Services::session();
        $this->usermodel = new Usersmodel();
        $this->soalmodel = new Soalmodel();
        $this->tokenmodel = new Tokenmodel();
	}


    public function checktoken()
    {
        if ($this->session->get("user_nm") == "") {
			return redirect()->to(base_url('/'));
		} else {
           
            $token = (string) $this->request->getPost('token');
            $group_id = (int) $this->request->getPost('group_id');
            $batas = new BatasPercobaan();
            $kunci = 'token:' . (int) $this->session->get('user_id');
            if ($batas->coba($kunci) > 0) {
                echo json_encode("terkunci");
                return;
            }
            $check = $this->tokenmodel->checktoken($token,$group_id)->getResult();
            if (count($check)>0) {
                $batas->batalkan($kunci);
                (new IzinUjian())->beri($group_id);
                $ret = "sukses";
            } else {
                $ret = "gagal";
            }
            echo json_encode($ret);
        }
        
    }

    public function InsertNoTest() {
        $notest = $this->request->getPost('notest');
        $group_id = $this->request->getPost('group_id');
       
        $dataexam = [
            "group_id" => $group_id,
            "materi_id" => 1,
            "user_id" => $this->session->user_id,
            "no_antrian" => $notest,
        ];
        $insertexam = $this->soalmodel->insertexam($dataexam);
        if ($insertexam) {
            $ret = "sukses"; 
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
    }
}
