<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\M_buku;

class BukuController extends Controller
{
    protected $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new m_buku();
    }

    public function tambah()
    {
        echo "Fungsi tambah() terpanggil!<br>";

        $data = [
            'KD_BUKU' => $this->request->getPost('kd_buku'),
            'JUDUL' => $this->request->getPost('judul_buku'),
            'PENGARANG' => $this->request->getPost('pengarang_buku'),
            'PENERBIT' => $this->request->getPost('penerbit_buku')
    ];
        if ($this->bukuModel->insert($data)) {
            echo "<script>alert('Data Buku Berhasil Disimpan');</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data buku');</script>";
            print_r($this->bukuModel->errors());
        }
    }
    public function tambahdata()
{
    return view('buku/tambah_buku');
}
}

?>