<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = "nofak";
    protected $useAutoIncrement = false;
    protected $allowedFields = ['nofak', 'kode', 'bayar'];
    public function getTrans($nofak = false)
    {
        if ($nofak == false) {
            return $this->findAll();
        }
        return $this->where(['nofak' => $nofak])->first();
    }
}
