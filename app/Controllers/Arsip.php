<?php

namespace App\Controllers;

use App\Models\SuratKeluarModel;
use App\Models\SuratMasukModel;
use App\Models\UserModel;

class Arsip extends BaseController
{
    public function index(): string
    {
        return view('auth/login');
    }

    // Manajemen view
    public function checkAccess($segment, $userRole)
    {
        $data = [
            'userRole' => $userRole
        ];
        if ($segment === 'home') {
            if (session('isLoggedIn')) {
                return $this->dataDashboard();
            }
            return view('auth/login');
        } elseif ($segment === 'dash') {
            if (session('isLoggedIn')) {
                return $this->dataDashboard();
            }
            return view('auth/login');
        } elseif ($segment === 'ArMa') {
            if (session('isLoggedIn')) {
                return view('surat_masuk', $data);
            }
            return view('auth/login');
        } elseif ($segment === 'ArKe') {
            if (session('isLoggedIn')) {
                return view('surat_keluar', $data);
            }
            return view('auth/login');
        } elseif ($segment === 'AcSe') {
            if (session('isLoggedIn') && session('userRole') == 'master') {
                return view('account_setting', $data);
            }
            return view('auth/login');
        } elseif ($segment === 'SiUp') {
            return view('auth/signup');
        }
    }

    public function arsipDigital()
    {
        $segment = $this->request->uri->getSegment(2);

        $userRole = session('userRole');

        return $this->checkAccess($segment, $userRole);
    }


    // Login
    public function login()
    {
        if ($this->request->isAJAX()) {
            $jsonData = $this->request->getJSON();
            $email = $jsonData->email;
            $password = $jsonData->password;
            $model = new UserModel();
            $user = $model->where('email', $email)->first();

            if ($user && $password === $user['password']) {
                session()->set([
                    'isLoggedIn' => true,
                    'userRole' => $user['role'],
                    'userName' => $user['user_name'],
                    'userEmail' => $user['email'],
                    'userPassword' => $user['password'],
                ]);

                $response = [
                    'status' => 'success',
                    'message' => 'Login berhasil',
                    'redirect' => '/Arsipline/Ar/dash'
                ];
            } else {
                $response = [
                    'status' => 'error',
                    'message' => 'Email and password are invalid'
                ];
            }

            return $this->response->setJSON($response);
        }
    }


    // Sign Up
    public function signUp()
    {
        $request = $this->request->getJSON();
        $email = $request->email;
        $password = $request->password;
        $userModel = new UserModel();
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !strpos($email, '@gmail.com')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Format email tidak valid']);
        }

        if (strlen($password) < 8) {
            return $this->response->setJSON(['success' => false, 'message' => 'Panjang password harus minimal 8 karakter']);
        }

        $userCek = $userModel->where('email', $email)->first();

        if ($userCek) {
            return $this->response->setJSON(['success' => false, 'message' => 'Email sudah ada']);
        }

        $data = [
            'user_name' => $request->user_name,
            'role' => 'karyawan',
            'email' => $email,
            'password' => $request->password,
        ];

        $added = $userModel->insert($data);

        if ($added) {
            return $this->response->setJSON(['success' => true, 'redirect' => '/Arsipline']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Penambahan data gagal']);
        }

    }


    // Log Out
    public function logout()
    {
        session()->destroy();

        return view('auth/login');
    }


    // Dashboard
    public function dataDashboard()
    {
        date_default_timezone_set('Asia/Jakarta');
        $arsipModel = new SuratMasukModel();
        $arsipModel2 = new SuratKeluarModel();

        $data['masuk'] = $arsipModel->findAll();
        $data['keluar'] = $arsipModel2->findAll();

        $data['total_surat'] = count($data['masuk']) + count($data['keluar']);

        $data['surat_masuk'] = count($data['masuk']);

        $data['surat_keluar'] = count($data['keluar']);

        $data['surat_hari_ini']['masuk'] = $arsipModel->where("DATE_FORMAT(created_at, '%Y-%m-%d')", date('Y-m-d'))->countAllResults();
        $data['surat_hari_ini']['keluar'] = $arsipModel2->where("DATE_FORMAT(created_at, '%Y-%m-%d')", date('Y-m-d'))->countAllResults();

        return view('dash', $data);
    }


    // Arsip Dokumen Surat Masuk
    public function dataTabelSuratMasuk()
    {
        $arsipModel = new SuratMasukModel();
        $dataSuratMasuk = $arsipModel->findAll();

        $data = [];
        $dataSuratMasuk = array_reverse($dataSuratMasuk);
        foreach ($dataSuratMasuk as $dataSuratMasuk) {

            $data[] = [
                'id' => $dataSuratMasuk['id'],
                'nama_file' => $dataSuratMasuk['nama_file'],
                'no_surat' => $dataSuratMasuk['no_surat'],
                'perihal' => $dataSuratMasuk['perihal'],
                'sub_bagian' => $dataSuratMasuk['sub_bagian'],
                'asal_surat' => $dataSuratMasuk['asal_surat'],
                'date_surat' => $dataSuratMasuk['date_surat'],
                'role' => session('userRole')
            ];
        }

        return $this->response->setJSON(['data' => $data]);
    }

    public function tambahSuratMasuk()
    {
        $no_surat = $this->request->getPost('no_surat');
        $perihal = $this->request->getPost('perihal');
        $sub_bagian = $this->request->getPost('sub_bagian');
        $asal_surat = $this->request->getPost('asal_surat');
        $date_surat = $this->request->getPost('date_surat');
        $arsipFile = $this->request->getFile('arsipFile');

        try {
            $allowedMimeTypes = ['application/pdf'];
            if ($arsipFile->isValid() && !$arsipFile->hasMoved() && in_array($arsipFile->getClientMimeType(), $allowedMimeTypes)) {

                $arsipModel = new SuratMasukModel();
                $fileContent = base64_encode(file_get_contents($arsipFile->getPathname()));
                $nama_file = $arsipFile->getName();

                if ($arsipModel->where('no_surat', $no_surat)->first()) {
                    $errorMessage = "Duplikat No Surat";
                    return $this->response->setJSON(['success' => false, 'error' => $errorMessage])->setStatusCode(400);
                }
                if ($arsipModel->where('nama_file', $nama_file)->first()) {
                    $errorMessage = "Duplikat Nama File";
                    return $this->response->setJSON(['success' => false, 'error' => $errorMessage])->setStatusCode(400);
                }
                $arsipModel->insert([
                    'no_surat' => $no_surat,
                    'perihal' => $perihal,
                    'sub_bagian' => $sub_bagian,
                    'asal_surat' => $asal_surat,
                    'date_surat' => $date_surat,
                    'nama_file' => $arsipFile->getName(),
                    'ukuran_file' => $arsipFile->getSize(),
                    'file_content' => $fileContent,
                ]);

                return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil ditambahkan']);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Berkas harus berekstensi PDF']);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }

    public function unduhSuratMasuk($id)
    {
        $arsipModel = new SuratMasukModel();
        $file = $arsipModel->find($id);

        if (!$file) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $fileContent = base64_decode($file['file_content']);
        $fileName = $file['nama_file'];

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Length: ' . strlen($fileContent));

        ob_clean();
        flush();

        echo $fileContent;
        exit();
    }

    public function editSuratMasuk()
    {
        $request = $this->request->getJSON();
        $itemModel = new SuratMasukModel();
        $data = [
            'no_surat' => $request->no_surat,
            'perihal' => $request->perihal,
            'sub_bagian' => $request->sub_bagian,
            'asal_surat' => $request->asal_surat,
            'date_surat' => $request->date_surat,
        ];

        $updated = $itemModel->update($request->id, $data);

        if ($updated) {
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil diubah']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Pengubahan data gagal']);
        }
    }

    public function deleteSuratMasuk()
    {
        $request = $this->request->getJSON();

        $itemModel = new SuratMasukModel();
        $deleted = $itemModel->delete($request->id);

        if ($deleted) {
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil dihapus']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Data gagal dihapus']);
        }
    }



    // Arsip Dokumen Surat Keluar
    public function dataTabelSuratKeluar()
    {
        $arsipModel = new SuratKeluarModel();
        $dataSuratKeluar = $arsipModel->findAll();

        $data = [];
        $dataSuratKeluar = array_reverse($dataSuratKeluar);
        foreach ($dataSuratKeluar as $dataSuratKeluar) {

            $data[] = [
                'id' => $dataSuratKeluar['id'],
                'nama_file' => $dataSuratKeluar['nama_file'],
                'no_surat' => $dataSuratKeluar['no_surat'],
                'perihal' => $dataSuratKeluar['perihal'],
                'sub_bagian' => $dataSuratKeluar['sub_bagian'],
                'tujuan_surat' => $dataSuratKeluar['tujuan_surat'],
                'date_surat' => $dataSuratKeluar['date_surat'],
                'role' => session('userRole')
            ];
        }

        return $this->response->setJSON(['data' => $data]);
    }

    public function tambahSuratKeluar()
    {
        $no_surat = $this->request->getPost('no_surat');
        $perihal = $this->request->getPost('perihal');
        $sub_bagian = $this->request->getPost('sub_bagian');
        $tujuan_surat = $this->request->getPost('tujuan_surat');
        $date_surat = $this->request->getPost('date_surat');
        $arsipFile = $this->request->getFile('arsipFile');

        try {
            $allowedMimeTypes = ['application/pdf'];
            if ($arsipFile->isValid() && !$arsipFile->hasMoved() && in_array($arsipFile->getClientMimeType(), $allowedMimeTypes)) {

                $arsipModel = new SuratKeluarModel();
                $fileContent = base64_encode(file_get_contents($arsipFile->getPathname()));
                $nama_file = $arsipFile->getName();

                if ($arsipModel->where('no_surat', $no_surat)->first()) {
                    $errorMessage = "Duplikat No Surat";
                    return $this->response->setJSON(['success' => false, 'error' => $errorMessage])->setStatusCode(400);
                }
                if ($arsipModel->where('nama_file', $nama_file)->first()) {
                    $errorMessage = "Duplikat Nama File";
                    return $this->response->setJSON(['success' => false, 'error' => $errorMessage])->setStatusCode(400);
                }
                $arsipModel->insert([
                    'no_surat' => $no_surat,
                    'perihal' => $perihal,
                    'sub_bagian' => $sub_bagian,
                    'tujuan_surat' => $tujuan_surat,
                    'date_surat' => $date_surat,
                    'nama_file' => $arsipFile->getName(),
                    'ukuran_file' => $arsipFile->getSize(),
                    'file_content' => $fileContent,
                ]);

                return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil ditambahkan']);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Berkas harus berupa PDF']);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }

    public function unduhSuratKeluar($id)
    {
        $arsipModel = new SuratKeluarModel();
        $file = $arsipModel->find($id);

        if (!$file) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $fileContent = base64_decode($file['file_content']);
        $fileName = $file['nama_file'];

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Length: ' . strlen($fileContent));

        ob_clean();
        flush();

        echo $fileContent;
        exit();
    }

    public function editSuratKeluar()
    {
        $request = $this->request->getJSON();
        $itemModel = new SuratKeluarModel();
        $data = [
            'no_surat' => $request->no_surat,
            'perihal' => $request->perihal,
            'sub_bagian' => $request->sub_bagian,
            'tujuan_surat' => $request->tujuan_surat,
            'date_surat' => $request->date_surat,
        ];

        $updated = $itemModel->update($request->id, $data);

        if ($updated) {
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil diubah']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Pengubahan data gagal']);
        }
    }

    public function deleteSuratKeluar()
    {
        $request = $this->request->getJSON();

        $itemModel = new SuratKeluarModel();
        $deleted = $itemModel->delete($request->id);

        if ($deleted) {
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil dihapus']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Penghapusan data gagal']);
        }
    }



    //Account Setting
    public function dataTabelAkun()
    {
        $userModel = new UserModel();
        $dataAkun = $userModel->findAll();

        $data = [];
        $dataAkun = array_reverse($dataAkun);
        foreach ($dataAkun as $dataAkun) {

            $data[] = [
                'id' => $dataAkun['id'],
                'user_name' => $dataAkun['user_name'],
                'role' => $dataAkun['role'],
                'email' => $dataAkun['email'],
                'password' => $dataAkun['password']
            ];
        }

        return $this->response->setJSON(['data' => $data]);
    }

    public function tambahAkun()
    {
        $request = $this->request->getJSON();
        $itemModel = new UserModel();

        $data = [
            'user_name' => $request->user_name,
            'role' => $request->role,
            'email' => $request->email,
            'password' => $request->password,
        ];

        $cekOmbak = $itemModel->where('email', $request->email)->first();

        if ($cekOmbak) {
            return $this->response->setJSON(['success' => false, 'message' => 'Email sudah ada']);
        }

        $added = $itemModel->insert($data);

        if ($added) {
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil ditambahkan']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Penambahan data gagal']);
        }
    }
    public function editAkun()
    {
        $request = $this->request->getJSON();
        $itemModel = new UserModel();
        $data = [
            'user_name' => $request->user_name,
            'role' => $request->role,
            'email' => $request->email,
            'password' => $request->password,
        ];

        $updated = $itemModel->update($request->id, $data);

        if ($updated) {
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil diubah']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Pengubahan data gagal']);
        }
    }

    public function deleteAkun()
    {
        $request = $this->request->getJSON();

        $itemModel = new UserModel();
        $deleted = $itemModel->delete($request->id);

        if ($deleted) {
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil dihapus']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Data gagal dihapus']);
        }
    }

}
