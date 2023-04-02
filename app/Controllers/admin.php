<?php

namespace App\Controllers;

class admin extends BaseController
{
    public function __construct()
    {
        $this->session = session();
    }
    public function index()
    {
        return view('admin/index.php', [
            'title' => 'Admin Dashboard',
        ]);
    }
}
