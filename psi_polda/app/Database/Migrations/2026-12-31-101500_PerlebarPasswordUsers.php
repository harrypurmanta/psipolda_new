<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

/**
 * Memperlebar users.pwd0 agar muat hash dari password_hash().
 */
class PerlebarPasswordUsers extends Migration
{
    public function up()
    {
        $this->ubahPanjang(255);
    }

    public function down()
    {
        if ($this->db->table('users')->where('LENGTH(pwd0) >', 40)->countAllResults() > 0) {
            throw new RuntimeException('Tidak bisa dikembalikan: sudah ada password dengan hash baru yang akan terpotong.');
        }

        $this->ubahPanjang(40);
    }

    private function ubahPanjang(int $panjang): void
    {
        $this->forge->modifyColumn('users', [
            'pwd0' => ['type' => 'VARCHAR', 'constraint' => $panjang, 'null' => false],
        ]);
    }
}
