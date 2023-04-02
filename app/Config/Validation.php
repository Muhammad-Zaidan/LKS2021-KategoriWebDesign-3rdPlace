<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\CreditCardRules;
use CodeIgniter\Validation\FileRules;
use CodeIgniter\Validation\FormatRules;
use CodeIgniter\Validation\Rules;

class Validation extends BaseConfig
{
    //--------------------------------------------------------------------
    // Setup
    //--------------------------------------------------------------------

    /**
     * Stores the classes that contain the
     * rules that are available.
     *
     * @var string[]
     */
    public $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
    ];

    /**
     * Specifies the views that are used to display the
     * errors.
     *
     * @var array<string, string>
     */
    public $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    //--------------------------------------------------------------------
    // Rules
    //--------------------------------------------------------------------
    public $register = [
        'email' => [
            'rules' => 'required',
        ],
        'username' => [
            'rules' => 'required|min_length[5]|is_unique[user.username]',
        ],
        'password' => [
            'rules' => 'required|min_length[8]',
        ],
        'repeatPassword' => [
            'rules' => 'required|matches[password]',
        ],
    ];

    public $register_errors = [
        'email' => [
            'required' => '{field} Harus Diisi',
        ],
        'username' => [
            'required' => '{field} Harus Diisi',
            'min_length' => '{field} Minimal 5 Karakter',
            'is_unique' => 'Username sudah digunakan sebelumnya'
        ],
        'password' => [
            'required' => '{field} Harus Diisi',
            'min_length' => '{field} Minimal 8 Karakter',
        ],
        'repeatPassword' => [
            'required' => '{field} Harus Diisi',
            'matches' => '{field} Tidak Match Dengan Password'
        ],
    ];

    public $login = [
        'username' => [
            'rules' => 'required|min_length[5]',
        ],
        'password' => [
            'rules' => 'required',
        ],
    ];

    public $login_errors = [
        'username' => [
            'required' => '{field} Harus Diisi',
            'min_length' => '{field} Minimal 5 Karakter',
        ],
        'password' => [
            'required' => '{field} Harus Diisi',
        ],
    ];

    public $transaksi = [
        'id_barang' => [
            'rules' => 'required',
        ],
        'id_pembeli' => [
            'rules' => 'required',
        ],
        'jumlah' => [
            'rules' => 'required',
        ],
        'total_harga' => [
            'rules' => 'required',
        ],
        'alamat' => [
            'rules' => 'required',
        ],
        'ongkir' => [
            'rules' => 'required',
        ]
    ];

    public $barang = [
        'nama' => [
            'rules' => 'required|min_length[3]',
        ],
        'harga' => [
            'rules' => 'required|is_natural',
        ],
        'stok' => [
            'rules' => 'required|is_natural',
        ],
        'gambar' => [
            'rules' => 'uploaded[gambar]',
        ]
    ];

    public $cart = [
        'nama' => [
            'rules' => 'required|min_length[3]',
        ],
        'harga' => [
            'rules' => 'required|is_natural',
        ],
        'stok' => [
            'rules' => 'required|is_natural',
        ],
        'gambar' => [
            'rules' => 'uploaded[gambar]',
        ]
    ];


    public $barang_errors = [
        'nama' => [
            'required' => '{field} Harus diisi',
            'min_length' => '{field} Minimum 3 karakter',
        ],
        'harga' => [
            'required' => '{field} Harus diisi',
            'is_natural' => '{field} Tidak Boleh Negatif',
        ],
        'stok' => [
            'required' => '{field} Harus diisi',
            'is_natural' => '{field} Tidak Boleh Negatif',
        ],
        'gambar' => [
            'uploaded' => '{field} Harus di upload',
        ]
    ];

    public $barangupdate = [
        'nama' => [
            'rules' => 'required|min_length[3]',
        ],
        'harga' => [
            'rules' => 'required|is_natural',
        ],
        'stok' => [
            'rules' => 'required|is_natural',
        ],
    ];

    public $barangupdate_errors = [
        'nama' => [
            'required' => '{field} Harus diisi',
            'min_length' => '{field} Minimum 3 karakter',
        ],
        'harga' => [
            'required' => '{field} Harus diisi',
            'is_natural' => '{field} Tidak Boleh Negatif',
        ],
        'stok' => [
            'required' => '{field} Harus diisi',
            'is_natural' => '{field} Tidak Boleh Negatif',
        ],
    ];

    public $komentar = [
        'komentar' => [
            'rules' => 'required',
        ],
    ];

    public $saran = [
        'email' => [
            'rules' => 'required',
        ],
        'saran' => [
            'rules' => 'required',
        ],
    ];

    public $saran_errors = [
        'email' => [
            'rules' => 'required',
        ],
        'saran' => [
            'rules' => 'required',
        ],
    ];

    public $banner = [
        'gambar' => [
            'rules' => 'uploaded[gambar]',
        ]
    ];

    public $banner_errors = [
        'gambar' => [
            'uploaded' => '{field} Harus di upload',
        ]
    ];

    public $profile = [
        'Avatar' => [
            'rules' => 'required',
            'default' => 'default.svg',
        ],
        'nama_lengkap' => [
            'rules' => 'required|min_length[2]',
        ],
    ];

    public $profile_errors = [
        'Avatar' => [
            'required' => '{field} Harus diisi',
        ],
        'nama_lengkap' => [
            'required' => '{field} Harus diisi',
            'min_length' => '{field} Minimum 2 karakter',
        ],
    ];
}
