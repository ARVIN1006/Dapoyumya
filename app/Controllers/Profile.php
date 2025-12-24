<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AddressModel;
use App\Models\PaymentModel;
use App\Models\UserModel;

class Profile extends BaseController
{
    protected $userId;
    protected $userModel;
    protected $paymentModel;
    protected $addressModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->paymentModel = new PaymentModel();
        $this->addressModel = new AddressModel();
        $this->userId = session()->get('user_id');
    }

    public function index()
    {
        if (!$this->userId) return redirect()->to('login');
        $user = $this->userModel->find($this->userId);

        // Update session foto agar header sinkron saat refresh
        if (session()->get('foto_profil') !== $user['foto_profil']) {
            session()->set('foto_profil', $user['foto_profil']);
        }

        $parts = explode(' ', $user['name'], 2);
        $data = [
            'firstName' => $parts[0],
            'lastName'  => $parts[1] ?? '',
            'email'     => $user['email'],
            'phone'     => $user['phone'] ?? '-', 
            'join_date' => date('Y-m-d', strtotime($user['created_at'])),
            'role'      => ucfirst($user['role']),
            'foto'      => $user['foto_profil']
        ];
        return view('profile/index', $data);
    }

    public function updateProfile()
    {
        if (!$this->userId) return redirect()->to('login');

        // Logika Upload Foto & Ganti Nama (Sama seperti sebelumnya)
        $fileFoto = $this->request->getFile('foto_profil');
        $newName = $this->request->getPost('first_name') . ' ' . $this->request->getPost('last_name');

        $dataUpdate = ['name' => trim($newName)];

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $fileName = $fileFoto->getRandomName();
            $fileFoto->move('uploads/profile', $fileName);

            // Hapus foto lama
            $oldUser = $this->userModel->find($this->userId);
            if ($oldUser['foto_profil'] && file_exists('uploads/profile/' . $oldUser['foto_profil'])) {
                unlink('uploads/profile/' . $oldUser['foto_profil']);
            }

            $dataUpdate['foto_profil'] = $fileName;
            session()->set('foto_profil', $fileName); 
        }

        $this->userModel->update($this->userId, $dataUpdate);
        session()->set('name', $dataUpdate['name']); 

        return redirect()->to(base_url('profile'))->with('success', 'Profil berhasil diperbarui!');
    }

    public function updateContact()
    {
        if (!$this->userId) return redirect()->to('login');

        $action = $this->request->getPost('action'); 
        $type   = $this->request->getPost('type');   
        $val    = $this->request->getPost('value');

        $data = [];
        if ($action === 'delete') {
            // Jika delete, set null atau string kosong
            $data[$type] = ($type == 'email') ? '' : null;
        } else {
            $data[$type] = $val;
        }

        $this->userModel->update($this->userId, $data);
        return redirect()->to(base_url('profile'))->with('success', 'Kontak berhasil diperbarui.');
    }

    public function payment()
    {
        if (!$this->userId) return redirect()->to('login');
        $data = [
            'payments' => $this->paymentModel->where('user_id', $this->userId)->findAll()
        ];
        return view('profile/payment', $data);
    }

    public function savePayment()
    {
        if (!$this->userId) return redirect()->to('login');

        $id = $this->request->getPost('id'); 

        $data = [
            'user_id'        => $this->userId,
            'category'       => $this->request->getPost('category'),
            'bank_name'      => $this->request->getPost('bank_name'),
            'account_number' => $this->request->getPost('account_number'),
            'account_holder' => $this->request->getPost('account_holder'),
        ];

        if (!empty($id)) {
            $this->paymentModel->update($id, $data); 
        } else {
            $this->paymentModel->insert($data);
        }

        return redirect()->to(base_url('profile/payment'))->with('success', 'Rekening berhasil disimpan!');
    }

    public function deletePayment($id)
    {
        if (!$this->userId) return redirect()->to('login');
        $this->paymentModel->delete($id);
        return redirect()->to(base_url('profile/payment'))->with('success', 'Rekening dihapus.');
    }

    public function address()
    {
        if (!$this->userId) return redirect()->to('login');
        $data = [
            'addresses' => $this->addressModel->where('user_id', $this->userId)->findAll()
        ];
        return view('profile/address', $data);
    }

    public function saveAddress()
    {
        if (!$this->userId) return redirect()->to('login');

        $id = $this->request->getPost('id');

        $data = [
            'user_id'        => $this->userId,
            'label'          => $this->request->getPost('label'),
            'recipient_name' => $this->request->getPost('recipient_name'), 
            'full_address'   => $this->request->getPost('full_address'),
            'description'    => $this->request->getPost('description'),
            'phone'          => $this->request->getPost('phone') ?? '-', 
        ];

        if (!empty($id)) {
            $this->addressModel->update($id, $data);
        } else {
            $this->addressModel->insert($data);
        }

        return redirect()->to(base_url('profile/address'))->with('success', 'Alamat berhasil disimpan!');
    }

    public function deleteAddress($id)
    {
        if (!$this->userId) return redirect()->to('login');
        $this->addressModel->delete($id);
        return redirect()->to(base_url('profile/address'))->with('success', 'Alamat dihapus.');
    }

    public function security()
    {
        return view('profile/security');
    }
    public function updatePassword()
    { 
    }
}
