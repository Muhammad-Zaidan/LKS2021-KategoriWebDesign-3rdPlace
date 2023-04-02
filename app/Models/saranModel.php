<?php

namespace App\Models;

use CodeIgniter\Model;

class saranModel extends Model
{
    protected $table = 'pesan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_user', 'email', 'pesan', 'created_date', 'created_by', 'updated_date', 'updated_by'
    ];
    protected $returnType = 'App\Entities\saran';
    protected $useTimestamps = false;

    public function total_data()
    {
        return $this->db->table('user')->countAll();
    }
}
