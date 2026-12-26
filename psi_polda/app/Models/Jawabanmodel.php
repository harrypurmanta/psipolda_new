<?php

namespace App\Models;

use CodeIgniter\Model;

class Jawabanmodel extends Model
{
    protected $table         = 'jawaban';
    protected $primaryKey    = 'jawaban_id';
    protected $allowedFields = ['jawaban_id', 'soal_id', 'jawaban_nm', 'status_cd', 'pilihan_nm', 'jawaban_img'];

    public function getjawAllJawaban()
    {
        return $this->db->table('jawaban a')
            ->select('*')
            ->join('soal b', 'b.soal_id=a.soal_id', 'inner')
            ->where('a.status_cd', 'normal')
            ->where('b.status_cd', 'normal')
            ->orderBy('b.materi', 'ASC')
            ->orderBy('a.jawaban_id', 'ASC')
            ->get();
    }

    public function getJawbanGroupMateri($group_id, $materi)
    {
        return $this->db->table('jawaban a')
            ->select('*')
            ->join('soal b', 'b.soal_id=a.soal_id', 'inner')
            ->where('a.status_cd', 'normal')
            ->where('b.status_cd', 'normal')
            ->where('b.group_id', $group_id)
            ->where('b.materi', $materi)
            ->orderBy('b.materi', 'ASC')
            ->orderBy('a.jawaban_id', 'ASC')
            ->get();
    }

    public function getJawabanByid($jawaban_id)
    {
        return $this->db->table('jawaban')
            ->select('*')
            ->where('jawaban_id', $jawaban_id)
            ->get();
    }

    public function simpanjawaban($data)
    {
        return $this->db->table('jawaban')
            ->insert($data);
    }

    public function updatejawaban($jawaban_id, $data)
    {
        return $this->db->table('jawaban')
            ->set($data)
            ->where('jawaban_id', $jawaban_id)
            ->update();
    }

    public function hapusjawaban($jawaban_id)
    {
        return $this->db->table('jawaban')
            ->set('status_cd', 'nullified')
            ->where('jawaban_id', $jawaban_id)
            ->update();
    }
}
