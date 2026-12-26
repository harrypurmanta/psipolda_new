<?php

namespace App\Models;

use CodeIgniter\Model;

class Satuanmodel extends Model
{
    protected $table         = 'satuan';
    protected $primaryKey    = 'satuan_id';
    protected $allowedFields = ['satuan_id', 'satuan_nm', 'satuan_cd', 'status_cd'];

    public function getSatuan()
    {
        return $this->db->table('satuan')
            ->select('*')
            ->where('status_cd', 'normal')
            ->get();
    }

    public function getPendidikan()
    {
        return $this->db->table('pendidikan')
            ->select('*')
            ->where('status_cd', 'normal')
            ->get();
    }

    public function resetResponBySatuan($satuan_id)
    {
        return $this->db->query(
            "UPDATE respon a
             INNER JOIN users b ON b.user_id = a.created_user_id
             INNER JOIN person c ON c.person_id = b.person_id
             SET a.status_cd = 'reset'
             WHERE c.satuan = ? AND a.status_cd = 'finish'",
            [(int) $satuan_id]
        );
    }
}
