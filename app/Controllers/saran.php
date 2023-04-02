<?php
namespace App\Controllers;

class saran extends BaseController
{
    public function __construct()
    {
        $this->validation = \Config\Services::validation();
        $this->session = session();
        helper('form');
    }

    public function index()
    {
        return view('contact/index', [
             'title' => 'Contact'
        ]);
    }

    public function create()
    {
        if ($this->request->getPost()) {
            //jika ada data yang di post
            $data = $this->request->getPost();
            $this->validation->run($data, 'saran');
            $errors = $this->validation->getErrors();

            if (!$errors) {
                //simpan datanya
                $saranModel = new \App\Models\saranModel();

                $saran = new \App\Entities\saran();

                $saran->fill($data);
                $saran->created_by = $this->session->get('id');
                $saran->created_date = date("Y-m-d H:i:s");

                $saranModel->save($saran);

                $id = $saranModel->insertID();

                return view('contact/index', [
                    'title' => 'Contact'
                ]);
            }
        }
        return view('contact/index', [
            'title' => 'Contact'
        ]);
    }

    public function box()
    {
        $saranModel = new \App\Models\saranModel();

        $saranData = [
            'model'  => $saranModel->paginate(30),
            'pager'  => $saranModel->pager,
        ];

        return view('contact/contact_box', [
            'saranData' => $saranData,
            'total_data' => $saranModel->total_Data(),
            'title' => 'Contact Box'
        ]);
    }

}