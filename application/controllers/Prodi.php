<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi extends CI_Controller {
    public function __construct()
	{
		parent::__construct();

		$this->load->model('ProdiModel');

		// if (!$this->session->userdata('user')) {
        // 	redirect('', 'refresh');
    	// }
	}

    public function index()
	{
        $data['prodi'] = $this->ProdiModel->getAll();
		
        $header['title'] = "prodi";
		$this->load->view('layout/header', $header);
		$this->load->view('prodi/index', $data);
		$this->load->view('layout/footer');
	}

	public function tambah()
	{
		if ($this->input->post()) {
			$data = [
				'prodi_id' => $this->input->post('prodi_id', true),
				'prodi_name' => $this->input->post('prodi_name', true),
			];

			$this->prodiModel->insert($data);
			redirect('prodi');
		}

		$data['prodi'] = null;
		$data['action'] = base_url('prodi/tambah');
		$data['button'] = 'Simpan';
		
		$header['title'] = 'Tambah prodi';
		$this->load->view('layout/header', $header);
		$this->load->view('prodi/form', $data);
		$this->load->view('layout/footer');
	}

	public function ubah($id)
	{
		$prodi = $this->prodiModel->getById($id);

		if (!$prodi) {
			show_404();
		}

		if ($this->input->post()) {
			$data = [
				'prodi_id' => $this->input->post('prodi_id', true),
				'prodi_name' => $this->input->post('prodi_name', true),
			];

			$this->prodiModel->insert($data);
			redirect('prodi');
		}

		$data['prodi'] = null;
		$data['action'] = base_url('prodi/tambah');
		$data['button'] = 'Simpan';
		
		$header['title'] = 'Tambah prodi';
		$this->load->view('layout/header', $header);
		$this->load->view('prodi/form', $data);
		$this->load->view('layout/footer');
	}

	public function hapus($id)
	{
		$this->prodiModel->delete($id);
		redirect('prodi');
	}
}