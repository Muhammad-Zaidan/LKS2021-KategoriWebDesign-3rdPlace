<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function __construct()
    {
        $this->session = session();
    }
    public function index()
    {

        $barang = new \App\Models\BarangModel();
        $model = $barang->findAll();

        $barangData = [
            'model'  => $barang->paginate(16),
            'pager'  => $barang->pager,
        ];


        return view('home.php', [
            'barangData' => $barangData,
            'title' => 'HOME',
        ]);
    }
}
