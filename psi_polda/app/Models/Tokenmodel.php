<?php

namespace App\Models;

use CodeIgniter\Model;

class Tokenmodel extends Model
{
    protected $table         = 'token';
    protected $primaryKey    = 'token_id';
    protected $allowedFields = ['token', 'start_date', 'end_date', 'group_id', 'status_cd'];

    public function getAll()
    {
        return $this->db->table('token')
            ->select('*')
            ->where('status_cd', 'normal')
            ->get();
    }

    public function getTokeByDate($start_date, $end_date, $group_id)
    {
        $builder = $this->db->table('token a')
            ->select('*')
            ->join('group_soal b', 'b.group_soal_id = a.group_id', 'LEFT')
            ->where('a.status_cd', 'normal')
            ->where('a.start_date >=', $start_date)
            ->where('a.end_date >=', $start_date)
            ->where('a.start_date <=', $end_date)
            ->where('a.end_date <=', $end_date);

        if ($group_id !== 'all') {
            $builder->where('a.group_id', $group_id);
        }

        return $builder->get();
    }

    public function simpantoken($data)
    {
        return $this->db->table('token')
            ->insert($data);
    }

    public function updatetoken($token_id, $data)
    {
        return $this->db->table('token')
            ->set($data)
            ->where('token_id', $token_id)
            ->update();
    }

    public function checktoken($token, $group_id)
    {
        $date = date('Y-m-d');

        return $this->db->table('token')
            ->select('*')
            ->where('token', $token)
            ->where('status_cd', 'normal')
            ->where('start_date <=', $date)
            ->where('end_date >=', $date)
            ->where('group_id', $group_id)
            ->get();
    }
}
