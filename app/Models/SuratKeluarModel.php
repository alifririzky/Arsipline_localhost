<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratKeluarModel extends Model
{
    protected $table = 'surat_keluar';
    protected $primaryKey = 'id';
    protected $allowedFields = ['no_surat', 'perihal', 'sub_bagian', 'tujuan_surat', 'date_surat', 'nama_file', 'ukuran_file', 'file_content'];
}