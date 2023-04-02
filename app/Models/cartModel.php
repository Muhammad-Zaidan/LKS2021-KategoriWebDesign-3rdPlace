<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table = 'keranjang';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_barang', 'id_user', 'jumlah', 'total_harga', 'created_date', 'created_by', 'updated_date', 'updated_by',
    ];
    protected $returnType = 'App\Entities\cart';
    protected $useTimestamps = false;

    // function untuk menghitung jumlah rows
    public function total_data()
    {
        return $this->db->table('keranjang')->countAll();
    }

    // function untuk mengambil data user berdasarkan id
    public function information($id)
    {
        $q = $this->db->select('*')->from('keranjang')->where('id', $id)->get();
        return $q->result();
    }
}
