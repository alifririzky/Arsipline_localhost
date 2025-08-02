<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratMasukModel extends Model
{
    protected $table = 'surat_masuk';
    protected $primaryKey = 'id';
    protected $allowedFields = ['no_surat', 'perihal', 'sub_bagian', 'asal_surat', 'date_surat', 'nama_file', 'ukuran_file', 'file_content'];

    public function cekDuplikat($no_surat, $nama_file)
    {
        $item = $this->where('no_surat', $no_surat)
            ->where('nama_file', $nama_file)
            ->first();

        return $item !== null;
    }
}