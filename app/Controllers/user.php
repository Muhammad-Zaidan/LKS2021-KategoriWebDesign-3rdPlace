<?php
namespace App\Controllers;

class User extends BaseController
{
    public function __construct()
    {
        $this->session = session();
    }

    public function index()
    {
        $model = new \App\Models\UserModel();

        $data = [
            'users' => $model->paginate(30),
            'pager' => $model->pager,
        ];

        return view('user/index',[
            'data' => $data,
            'total_user' => $model->total_Data(),
            'title' => 'User List'
        ]);
    }
}