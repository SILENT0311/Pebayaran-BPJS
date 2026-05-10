<?php

namespace App\Models;

use CodeIgniter\Model;

class TpembayaranModel extends Model
{
  protected $table = 'tpembayaran';
  protected $primaryKey = "kode";
  protected $useAutoIncrement = false;
  protected $allowedFields = ['kode', 'nama', 'nobpjs', 'harga'];
  public function getBayar($kode = false)
  {
    if ($kode == false) {
      return $this->findAll();
    }
    return $this->where(['kode' =>
    $kode])->first();
  }
  public function laprelasi()
  {
      $query = $this->db->table('tpembayaran')
          ->join('transaksi', 'tpembayaran.kode=transaksi.kode')
          ->get();

      return $query;
  }
}
