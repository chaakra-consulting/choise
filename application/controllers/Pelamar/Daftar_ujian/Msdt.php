<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * MSDT (Managerial Style Diagnostic Test)
 *
 * Place at: application/controllers/Pelamar/Daftar_ujian/Msdt.php
 *
 * Each question has two statements:
 *   - Option A = tb_soal_msdt.pernyataan1  (scores aspek1)
 *   - Option B = tb_soal_msdt.pernyataan2  (scores aspek2)
 * The applicant can only answer "A" or "B".
 */
class Msdt extends CI_Controller
{
	const TBL_SOAL    = 'tb_soal_msdt';
	const TBL_JAWABAN = 'tb_data_jawaban_msdt';

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(['url', 'form']);
		$this->load->database();

		if ($this->session->userdata('masuk') == FALSE) {
			if ($this->input->is_ajax_request()) {
				$this->_json(['status' => false, 'message' => 'Sesi berakhir, silakan login kembali.'], 401);
				exit;
			}
			redirect('Login_pelamar', 'refresh');
		}
	}

	/**
	 * Page. Adjust the view path to wherever you save msdt_index.php.
	 */
	public function index()
	{
		$this->load->view('pelamar/ujian/msdt/v2_index');
	}

	/**
	 * Total questions + the question numbers this applicant already answered.
	 */
	public function get_grid()
	{
		$id_ujian = (int) $this->input->post('id_ujian');

		$total = $this->db->count_all(self::TBL_SOAL);

		$rows = $this->db->select('no_soal')
			->get_where(self::TBL_JAWABAN, ['id_ujian' => $id_ujian] + $this->_pelamar())
			->result_array();

		$this->_json([
			'total'   => $total,
			'dijawab' => array_map('intval', array_column($rows, 'no_soal')),
		]);
	}

	/**
	 * One question (both statements) + the applicant's saved answer, if any.
	 * opsi_a / opsi_b are the keys the view reads.
	 */
	public function get_question()
	{
		$id_ujian   = (int) $this->input->post('id_ujian');
		$nomor_soal = (int) $this->input->post('nomor_soal');

		$soal = $this->db->get_where(self::TBL_SOAL, ['no_soal' => $nomor_soal])->row();

		if (!$soal) {
			$this->_json(['status' => false, 'message' => 'Soal tidak ditemukan.'], 404);
			return;
		}

		$jawaban = $this->db->select('jawaban')
			->get_where(self::TBL_JAWABAN, [
				'id_ujian' => $id_ujian,
				'no_soal'  => $nomor_soal,
			] + $this->_pelamar())
			->row();

		$this->_json([
			'status'  => true,
			'no_soal' => $nomor_soal,
			'opsi_a'  => $soal->pernyataan1,
			'opsi_b'  => $soal->pernyataan2,
			'jawaban' => $jawaban ? $jawaban->jawaban : null,
		]);
	}

	/**
	 * Save (insert or overwrite) the answer for one question.
	 * Also stores which aspect the chosen statement belongs to, so scoring
	 * later is just a GROUP BY on tb_data_jawaban_msdt.aspek.
	 */
	public function save_answer()
	{
		$id_ujian   = (int) $this->input->post('id_ujian');
		$nomor_soal = (int) $this->input->post('nomor_soal');
		$jawaban    = strtoupper(trim((string) $this->input->post('jawaban')));

		if (!in_array($jawaban, ['A', 'B'], true)) {
			$this->_json(['status' => false, 'message' => 'Jawaban harus A atau B.'], 400);
			return;
		}

		$soal = $this->db->get_where(self::TBL_SOAL, ['no_soal' => $nomor_soal])->row();

		if (!$soal) {
			$this->_json(['status' => false, 'message' => 'Soal tidak ditemukan.'], 404);
			return;
		}

		$aspek = ($jawaban === 'A') ? $soal->aspek1 : $soal->aspek2;
		$p     = $this->_pelamar();

		// Needs the UNIQUE KEY from tb_data_jawaban_msdt.sql
		$sql = 'INSERT INTO ' . self::TBL_JAWABAN . '
				(id_ujian, id_pelamar, id_lowongan, no_soal, jawaban, aspek)
				VALUES (?, ?, ?, ?, ?, ?)
				ON DUPLICATE KEY UPDATE jawaban = VALUES(jawaban), aspek = VALUES(aspek)';

		$ok = $this->db->query($sql, [
			$id_ujian,
			$p['id_pelamar'],
			$p['id_lowongan'],
			$nomor_soal,
			$jawaban,
			$aspek,
		]);

		$this->_json(['status' => (bool) $ok]);
	}

	// ------------------------------------------------------------------

	private function _pelamar()
	{
		return [
			'id_pelamar'  => $this->session->userdata('ses_id'),
			'id_lowongan' => $this->session->userdata('sesIdLowongan'),
		];
	}

	private function _json($data, $code = 200)
	{
		$this->output
			->set_status_header($code)
			->set_content_type('application/json')
			->set_output(json_encode($data));
	}
}