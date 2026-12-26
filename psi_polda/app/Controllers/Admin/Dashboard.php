<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Usersmodel;
use App\Models\Soalmodel;

class Dashboard extends BaseController
{
    protected $usermodel;
    protected $soalmodel;

    public function __construct()
    {
        $this->session   = \Config\Services::session();
        $this->usermodel = new Usersmodel();
        $this->soalmodel = new Soalmodel();
    }

    public function index()
    {
        if ($this->session->get('user_nm') == '') {
            return redirect()->to(base_url('/'));
        }

        $db    = db_connect();
        $today = date('Y-m-d');

        $stats = [
            'total_siswa' => (int) $db->table('users')
                ->where('user_group', 'siswa')
                ->where('status_cd', 'normal')
                ->countAllResults(),
            'total_soal' => (int) $db->table('soal')
                ->where('status_cd', 'normal')
                ->countAllResults(),
            'token_aktif' => (int) $db->table('token')
                ->where('status_cd', 'normal')
                ->where('start_date <=', $today)
                ->where('end_date >=', $today)
                ->countAllResults(),
            'ujian_hari_ini' => (int) $db->table('user_exam')
                ->where('status_cd', 'normal')
                ->where('created_dttm >=', $today . ' 00:00:00')
                ->where('created_dttm <=', $today . ' 23:59:59')
                ->countAllResults(),
        ];

        $recentTokens = $db->table('token a')
            ->select('a.token, a.start_date, a.end_date, a.group_id, b.group_nm')
            ->join('group_soal b', 'b.group_soal_id = a.group_id', 'left')
            ->where('a.status_cd', 'normal')
            ->where('a.end_date >=', $today)
            ->orderBy('a.token_id', 'DESC')
            ->limit(6)
            ->get()
            ->getResult();

        return view('admin/dashboard', [
            'title'        => 'Dashboard Administrator | Bagian Psikologi Polda Sumsel',
            'stats'        => $stats,
            'recentTokens' => $recentTokens,
        ]);
    }

    public function generateJawaban()
    {
        $db = \Config\Database::connect();

        $soalList = $db->table('soal')
            ->select('soal_id')
            ->where('status_cd', 'normal')
            ->where('group_id', 9)
            ->where('materi', 11)
            ->get()
            ->getResultArray();

        $pilihan = range(0, 9);
        $batch   = [];

        foreach ($soalList as $s) {
            foreach ($pilihan as $p) {
                $batch[] = [
                    'soal_id'     => $s['soal_id'],
                    'jawaban_nm'  => $p,
                    'status_cd'   => 'normal',
                    'pilihan_nm'  => $p,
                    'jawaban_img' => '',
                ];
            }
        }

        if (! empty($batch)) {
            $db->table('jawaban')->insertBatch($batch);
        }

        return 'Generate jawaban berhasil';
    }
}
