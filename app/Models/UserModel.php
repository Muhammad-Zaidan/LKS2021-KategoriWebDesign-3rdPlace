<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username', 'password', 'salt', 'nama_lengkap', 'email', 'avatar', 'role', 'created_date', 'created_by', 'updated_date', 'updated_by',
    ];
    protected $returnType = 'App\Entities\User';
    protected $useTimestamps = false;

    // function untuk menghitung jumlah rows
    public function total_data()
    {
        return $this->db->table('user')->countAll();
    }

    // function untuk mengambil data user berdasarkan id
    public function information($id)
    {
        $q = $this->db->select('*')->from('user')->where('id', $id)->get();
        return $q->result();
    }
}
