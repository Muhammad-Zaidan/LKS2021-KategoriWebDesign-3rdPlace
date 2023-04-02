<?php

namespace App\Controllers;

class about extends BaseController
{
    public function __construct()
    {
        $this->session = session();
    }
    public function index()
    {
        return view('about/index', [
            'title' => 'About',
        ]);
    }
}
