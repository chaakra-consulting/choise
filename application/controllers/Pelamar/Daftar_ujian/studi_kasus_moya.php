<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Studi_kasus_moya extends CI_Controller
{
    public function __construct() //MEMPERSIAPKAN
    {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
        $this->load->model('Mdl_ujian');
        $this->load->model('Mdl_data_ujian');
        $this->load->library('form_validation');
        $this->load->database();
    }


    function index()
    {
        // Load saved answers so the textareas are pre-filled (keyed by nomor_soal)
        $rows = $this->db->get_where('tb_data_jawaban_studi_kasus_moya', [
            'id_ujian' => 1,
            'id_pelamar' => $this->session->userdata('ses_id'),
            'id_lowongan' => $this->session->userdata('sesIdLowongan')
        ])->result();

        $data['jawaban'] = [];
        foreach ($rows as $row) {
            $data['jawaban'][$row->nomor_soal] = $row->jawaban;
        }

        $this->load->view('pelamar/ujian/studi_kasus_moya/index', $data);
    }

    public function save_answer()
    {
        $id_ujian = 1;
        $nomor_soal = $this->input->post('nomor_soal');
        $jawaban = $this->input->post('jawaban');

        try {
            // only question 1 and 2 exist in this case study
            if ($jawaban && in_array($nomor_soal, ['1', '2'])) {

                $id_pelamar = $this->session->userdata('ses_id');
                $id_lowongan = $this->session->userdata('sesIdLowongan');

                $where = [
                    'id_ujian' => $id_ujian,
                    'nomor_soal' => $nomor_soal,
                    'id_pelamar' => $id_pelamar,
                    'id_lowongan' => $id_lowongan
                ];

                $cek = $this->db->get_where('tb_data_jawaban_studi_kasus_moya', $where)->num_rows();

                if ($cek > 0) {
                    $this->db->where($where)->update('tb_data_jawaban_studi_kasus_moya', ['jawaban' => $jawaban]);
                } else {
                    $data = $where;
                    $data['jawaban'] = $jawaban;
                    $this->db->insert('tb_data_jawaban_studi_kasus_moya', $data);
                }

                echo json_encode(['status' => true]);
            } else {
                echo json_encode(['status' => false]);
            }
        } catch (\Throwable $th) {
            echo json_encode(['status' => $th->getMessage()]);
        }
    }
}