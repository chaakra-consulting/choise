<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cfit extends CI_Controller
{
    public function __construct() //MEMPERSIAPKAN
	{
		parent::__construct();
		$this->load->helper('url', 'form');
		$this->load->model('Mdl_ujian');
		$this->load->model('Mdl_data_ujian');
		$this->load->library('form_validation');
		$this->load->database();
		// if ($this->session->userdata('masuk') == FALSE) {
		// 	redirect('Login_pelamar', 'refresh');
		// }
	}

	function index()
	{
		$this->load->view('pelamar/ujian/cfit/subtes1/latihan');
	}

    function jawaban_contoh1(){
        $jawaban1 = $this->input->post('jawaban_latihan');
        $jawaban2 = $this->input->post('jawaban_latihan2');
        $this->load->view('pelamar/ujian/cfit/subtes1/jawaban_latihan', compact('jawaban1', 'jawaban2'));
    }

    function subtes_1() {
        $this->load->view('pelamar/ujian/cfit/subtes1/ujian');
    }

    function latihan_subtes2() {
        $this->load->view('pelamar/ujian/cfit/subtes2/latihan');
    }

	function jawaban_contoh2() {
		$jawaban = $this->input->post('latcfit21');
		$this->session->set_userdata('ses_jawab1', $jawaban[0]);
		$this->session->set_userdata('ses_jawab2', $jawaban[1]);
		$this->load->view('pelamar/ujian/cfit/subtes2/jawaban_latihan');
	}

	function subtes_2() {
		$this->load->view('pelamar/ujian/cfit/subtes2/ujian');
	}

	function latihan_subtes3() {
        $this->load->view('pelamar/ujian/cfit/subtes3/latihan');
    }
	
	function jawaban_contoh3() {
		$jawaban = $this->input->post('latcfit31');
		$jawaban2 = $this->input->post('latcfit32');
		$this->session->set_userdata('ses_jawab1', $jawaban);
		$this->session->set_userdata('ses_jawab2', $jawaban2);
		$this->load->view('pelamar/ujian/cfit/subtes3/jawaban_latihan');
	}

	function subtes_3() {
		$this->load->view('pelamar/ujian/cfit/subtes3/ujian');
	}

	function latihan_subtes4() {
        $this->load->view('pelamar/ujian/cfit/subtes4/latihan');
    }

	public function jawaban_contoh4()
	{
		$jawaban = $this->input->post('latcfit41');
		$jawaban2 = $this->input->post('latcfit42');
		$this->session->set_userdata('ses_jawab1', $jawaban);
		$this->session->set_userdata('ses_jawab2', $jawaban2);

		$this->load->view('pelamar/ujian/cfit/subtes4/jawaban_latihan');
	}
	function subtes_4() {
		$this->load->view('pelamar/ujian/cfit/subtes4/ujian');
	}

	public function get_all_data()
	{
		$id_ujian = 1;
		$id_pelamar = $this->session->userdata('ses_id');
		$id_lowongan = $this->session->userdata('sesIdLowongan');

		$subtes = $this->input->post('subtes');
		$this->db->order_by('nomor_soal', 'ASC');
		$soal = $this->db->get('tb_soal_cfit')->where(['subtes' => $subtes, 'type_soal' => 'ujian'])->result();

		$jawaban_query = $this->db->get_where('tb_data_jawaban_cfit', [
			'id_ujian' => $id_ujian,
			'id_pelamar' => $id_pelamar,
			'id_lowongan' => $id_lowongan,
		])->result();
		$dijawab = [];
		foreach ($jawaban_query as $j) {
			$dijawab[$j->nomor_soal] = $j->jawaban;
		}

		echo json_encode([
			'soal' => $soal,
			'dijawab' => $dijawab
		]);
	}

	public function get_question()
	{
		$id_ujian = 1;
		$nomor_soal = $this->input->post('nomor_soal');
		$id_pelamar = $this->session->userdata('ses_id');
		$id_lowongan = $this->session->userdata('sesIdLowongan');
		$subtes = $this->input->post('subtes');

		$soal = $this->db->get_where('tb_soal_cfit', [
			'nomor_soal' => $nomor_soal,
			'subtes' => $subtes,
			'type_soal'=>'ujian',
			
		])->row();
		$jawaban = $this->db->get_where('tb_data_jawaban_cfit', [
			'nomor_soal' => $nomor_soal,
			'id_pelamar' => $id_pelamar,
			'id_lowongan' => $id_lowongan,
            'subtes' => $subtes
		])->row();

		echo json_encode([
			'status' => true,
			'soal' => $soal ? $soal->soal : 'Soal tidak ditemukan.',
			'opsi_a' => $soal ? $soal->opsi_a : '',
			'opsi_b' => $soal ? $soal->opsi_b : '',
			'opsi_c' => $soal ? $soal->opsi_c : '',
			'opsi_d' => $soal ? $soal->opsi_d : '',
			'opsi_e' => $soal ? $soal->opsi_e : '',
			'opsi_f' => $soal ? $soal->opsi_f : '',
			'jawaban' => $jawaban ? $jawaban->jawaban : '',
			'jawaban2' => $jawaban ? $jawaban->jawaban2 : '',
		]);
	}

	public function get_grid()
	{
		$id_ujian = 1;
		$id_pelamar = $this->session->userdata('ses_id');
		$id_lowongan = $this->session->userdata('sesIdLowongan');
		$subtes = $this->input->post('subtes');

		// Total number of questions
		$total_soal = $this->db->where(['subtes' => $subtes,
			'type_soal'=>'ujian',])->count_all_results('tb_soal_cfit');

		// Fetch only the question numbers that have been answered by this user
		$dijawab_query = $this->db->select('nomor_soal')->get_where('tb_data_jawaban_cfit', [
			'id_ujian' => $id_ujian,
			'id_pelamar' => $id_pelamar,
			'id_lowongan' => $id_lowongan,
            'subtes' => $subtes
		])->result_array();

		// Convert multidimensional array to a flat array of numbers: [1, 3, 5]
		$answered_array = array_column($dijawab_query, 'nomor_soal');

		echo json_encode([
			'total' => $total_soal,
			'dijawab' => $answered_array
		]);
	}

	public function save_answer()
	{
		$id_ujian = 1;
		$nomor_soal = $this->input->post('nomor_soal');
		$jawaban = $this->input->post('jawaban');
		$jawaban2 = $this->input->post('jawaban2');
		$subtes = $this->input->post('subtes');

		if ($jawaban) {

			$id_pelamar = $this->session->userdata('ses_id');
			$id_lowongan = $this->session->userdata('sesIdLowongan');

			$where = [
				'id_ujian' => $id_ujian,
				'nomor_soal' => $nomor_soal,
				'id_pelamar' => $id_pelamar,
				'id_lowongan' => $id_lowongan,
                'subtes' => $subtes
			];

			$cek = $this->db->get_where('tb_data_jawaban_cfit', $where)->num_rows();

			if ($cek > 0) {
				$this->db->where($where)->update('tb_data_jawaban_cfit', ['jawaban' => $jawaban, 'jawaban2' => $jawaban2]);
			} else {
				$data = $where;
				$data['jawaban'] = $jawaban;
				$data['jawaban2'] = $jawaban2;
				$this->db->insert('tb_data_jawaban_cfit', $data);
			}

			echo json_encode(['status' => true]);
		}
	}
}