<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama', 'harga', 'stok', 'gambar', 'kategori', 'deskripsi', 'created_date', 'created_by', 'updated_date', 'updated_by'
    ];
    protected $returnType = 'App\Entities\Barang';
    protected $useTimestamps = false;

    public function total_data()
    {
        return $this->db->table('barang')->countAll();
    }
}
