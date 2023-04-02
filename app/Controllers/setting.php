<?php

namespace App\Controllers;

class setting extends BaseController
{
    public function __construct()
    {
        $this->session = session();
    }
    public function index()
    {
        return view('setting/index', [
            'title' => 'Setting',
        ]);
    }
}
