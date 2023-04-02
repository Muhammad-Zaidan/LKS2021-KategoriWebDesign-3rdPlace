<?php

namespace App\Controllers;

class coba extends BaseController
{
    public function __construct()
    {
        $this->session = session();
    }
    public function index()
    {
        return view('about/coba', [
            'title' => 'About'
        ]);
    }
}
