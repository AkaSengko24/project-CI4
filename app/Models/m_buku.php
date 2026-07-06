<?php
namespace App\Models;

use CodeIgniter\Model;

class m_buku extends Model
{
    protected $table = 'buku';
    protected $allowedFields = ['KD_BUKU', 'JUDUL', 'PENGARANG', 'PENERBIT'];

    public function tambah($data)
    {
        return $this->insert($data);
    }
}

?>