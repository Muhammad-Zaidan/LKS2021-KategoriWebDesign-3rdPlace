<?php

namespace App\Controllers;

class cart extends BaseController
{
    public function __construct()
    {
        $this->session = session();
    }
    public function index()
    {
        return view('cart/index', [
            'title' => 'Cart',
        ]);
    }

    public function add()
    {

        if ($this->request->getPost()) {
            //jika ada data yang di post
            $data = $this->request->getPost();
            $this->validation->run($data, 'cart');
            $errors = $this->validation->getErrors();

            $id = $this->request->uri->getSegment(3);

            $barangModel = new \App\Models\BarangModel();

            $barang = $barangModel->find($id);

            if (!$errors) {
                //simpan datanya
                $cartModel = new \App\Models\cartModel();

                $cart = new \App\Entities\cart();

                $cart->fill($data);
                $cart->id_user = $this->session->get('id');
                $cart->id_barang = $barang->id;
                $cart->jumlah = $barang->jumlah;
                $cart->total_harga = $barang->total_harga;
                $cart->created_by = $this->session->get('id');
                $cart->created_date = date("Y-m-d H:i:s");

                $cartModel->save($cart);

                $id = $barangModel->insertID();

                return redirect()->to(site_url('cart/index'));
            }

            return view('cart/index', [
                'title' => 'Cart'
            ]);
        }
    }
}
