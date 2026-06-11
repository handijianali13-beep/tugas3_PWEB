<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct()
    {
        parent::__construct();

        $this->load->model('MahasiswaModel');
    }
    public function save()
    {
        $data = 'Ini session';
        $this->session->set_userdata('info', $data);
    }

    public function check()
    {
        $sesi = $this->session->userdata('info');
        echo $sesi;
    }

    public function remove()
    {
        $this->session->unset_userdata('info');
    }
    public function login()
    {
        $formulir['email']  = 'handijianali13@gmail.com';
        $formulir['password'] = '123456';

        $status = $this->MahasiswaModel->Checkaccount($formulir);
        if ($status == 'berhasil') {
            echo "Anda berhasil login";
        }
        else {
            echo "Cek kembali nim dan nama Anda";
        }
    }
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('', 'refresh');
    }
}