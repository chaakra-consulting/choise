<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * DISC Test
 *
 *
 * tb_soal_disc (one row per question, 24 rows):
 *   no_soal, pernyataan1..pernyataan4, aspek_m1..aspek_m4, aspek_l1..aspek_l4
 *   aspek_mN = the code (e.g. sM) saved when statement N is picked as M (most)
 *   aspek_lN = the code (e.g. dL) saved when statement N is picked as L (least)
 *
 * The applicant picks two different statements per question. The page sends the
 * statement numbers (1-4); this controller looks up the codes and saves them in
 * tb_data_jawaban_disc (one row per applicant per question):
 *   id_jawaban_disc, id_pelamar, id_lowongan, id_ujian, no_soal,
 *   jawaban   = M code (e.g. sM)
 *   jawaban2  = L code (e.g. dL)
 *   pilihan_m = statement number picked as M (1-4)
 *   pilihan_l = statement number picked as L (1-4)
 *
 * The statement numbers are needed because two statements in one question can
 * share the same code, so the code alone cannot tell which one was picked.
 *
 * Run once before using this file:
 *   ALTER TABLE tb_data_jawaban_disc
 *     ADD pilihan_m TINYINT NULL,
 *     ADD pilihan_l TINYINT NULL;
 */
class Disc extends CI_Controller
{
	const TBL_SOAL       = 'tb_soal_disc';
	const TBL_JAWABAN    = 'tb_data_jawaban_disc';
	const PK_JAWABAN     = 'id_jawaban_disc';
	const COL_M          = 'jawaban';   // holds the M code
	const COL_L          = 'jawaban2';  // holds the L code
	const COL_PILIH_M    = 'pilihan_m'; // holds the M statement number
	const COL_PILIH_L    = 'pilihan_l'; // holds the L statement number
	const JML_PERNYATAAN = 4;

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(['url', 'form']);
		$this->load->database();

		if ($this->session->userdata('masuk') == FALSE) {
			if ($this->input->is_ajax_request()) {
				$this->_json(['status' => false, 'message' => 'Sesi berakhir, silakan login kembali.'], 401);
				$this->output->_display();
				exit;
			}
			redirect('Login_pelamar', 'refresh');
		}
	}

	/**
	 * Page. Adjust the view path to wherever you save disc/index.php.
	 */
	public function index()
	{
		$this->load->view('pelamar/ujian/disc/v2_index');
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
	 * One question (all four statements) + the applicant's saved M / L answer, if any.
	 * `pernyataan` is an array of 4 strings, index 0 = statement 1.
	 * jawaban_m / jawaban_l are the saved statement numbers (1-4). Rows without
	 * them (saved before the columns existed) are rebuilt from the codes.
	 */
	public function get_question()
	{
		$id_ujian   = (int) $this->input->post('id_ujian');
		$nomor_soal = (int) $this->input->post('nomor_soal');

		$soal = $this->db->get_where(self::TBL_SOAL, ['no_soal' => $nomor_soal], 1)->row();

		if (!$soal) {
			$this->_json(['status' => false, 'message' => 'Soal tidak ditemukan.'], 404);
			return;
		}

		$pernyataan = [];
		for ($i = 1; $i <= self::JML_PERNYATAAN; $i++) {
			$kolom        = 'pernyataan' . $i;
			$pernyataan[] = isset($soal->$kolom) ? $soal->$kolom : '';
		}

		$tersimpan = $this->db->select([self::COL_M, self::COL_L, self::COL_PILIH_M, self::COL_PILIH_L])
			->get_where(self::TBL_JAWABAN, [
				'id_ujian' => $id_ujian,
				'no_soal'  => $nomor_soal,
			] + $this->_pelamar(), 1)
			->row();

		$m = null;
		$l = null;

		if ($tersimpan && $tersimpan->{self::COL_PILIH_M} && $tersimpan->{self::COL_PILIH_L}) {
			$m = (int) $tersimpan->{self::COL_PILIH_M};
			$l = (int) $tersimpan->{self::COL_PILIH_L};
		} elseif ($tersimpan) {
			// Old rows: only the codes were saved
			$kandidat_m = $this->_kandidat($soal, 'aspek_m', $tersimpan->{self::COL_M});
			$kandidat_l = $this->_kandidat($soal, 'aspek_l', $tersimpan->{self::COL_L});

			// A code can appear on more than one statement in the same question, so
			// take the first M / L pair that does not land on the same statement.
			foreach ($kandidat_m as $a) {
				foreach ($kandidat_l as $b) {
					if ($a !== $b) {
						$m = $a;
						$l = $b;
						break 2;
					}
				}
			}
		}

		$this->_json([
			'status'     => true,
			'no_soal'    => $nomor_soal,
			'pernyataan' => $pernyataan,
			'jawaban_m'  => $m,
			'jawaban_l'  => $l,
		]);
	}

	/**
	 * Save the M / L answer for one question: update the existing row if the
	 * applicant already answered it, otherwise insert a new one.
	 * The page sends statement numbers; the codes saved come from tb_soal_disc.
	 * Both values are required, must be 1-4, and must be different.
	 */
	public function save_answer()
	{
		$id_ujian   = (int) $this->input->post('id_ujian');
		$nomor_soal = (int) $this->input->post('nomor_soal');
		$pilih_m    = (int) $this->input->post('jawaban_m');
		$pilih_l    = (int) $this->input->post('jawaban_l');

		$valid = function ($n) {
			return $n >= 1 && $n <= self::JML_PERNYATAAN;
		};

		if (!$valid($pilih_m) || !$valid($pilih_l)) {
			$this->_json(['status' => false, 'message' => 'Jawaban M dan L harus diisi (pernyataan 1-4).'], 400);
			return;
		}

		if ($pilih_m === $pilih_l) {
			$this->_json(['status' => false, 'message' => 'Jawaban M dan L tidak boleh pada pernyataan yang sama.'], 400);
			return;
		}

		$soal = $this->db->get_where(self::TBL_SOAL, ['no_soal' => $nomor_soal], 1)->row();

		if (!$soal) {
			$this->_json(['status' => false, 'message' => 'Soal tidak ditemukan.'], 404);
			return;
		}

		// Statement number -> aspect code (the client never sends the codes)
		$kolom_kode_m = 'aspek_m' . $pilih_m;
		$kolom_kode_l = 'aspek_l' . $pilih_l;
		$kode_m = isset($soal->$kolom_kode_m) ? trim((string) $soal->$kolom_kode_m) : '';
		$kode_l = isset($soal->$kolom_kode_l) ? trim((string) $soal->$kolom_kode_l) : '';

		if ($kode_m === '' || $kode_l === '') {
			log_message('error', 'DISC save_answer: kode aspek kosong pada soal ' . $nomor_soal);
			$this->_json(['status' => false, 'message' => 'Kunci jawaban soal ini belum lengkap.'], 500);
			return;
		}

		$where = [
			'id_ujian' => $id_ujian,
			'no_soal'  => $nomor_soal,
		] + $this->_pelamar();

		$data = [
			self::COL_M       => $kode_m,
			self::COL_L       => $kode_l,
			self::COL_PILIH_M => $pilih_m,
			self::COL_PILIH_L => $pilih_l,
		];

		// Turn off CI's HTML error page so a DB failure comes back as JSON
		$prev_debug = $this->db->db_debug;
		$this->db->db_debug = FALSE;

		$q  = $this->db->select(self::PK_JAWABAN)->get_where(self::TBL_JAWABAN, $where, 1);
		$ok = ($q !== FALSE);

		if ($ok) {
			if ($q->num_rows() > 0) {
				$ok = $this->db->where(self::PK_JAWABAN, $q->row()->{self::PK_JAWABAN})
					->update(self::TBL_JAWABAN, $data);
			} else {
				$ok = $this->db->insert(self::TBL_JAWABAN, $where + $data);
			}
		}

		$this->db->db_debug = $prev_debug;

		if (!$ok) {
			$err = $this->db->error();
			log_message('error', 'DISC save_answer: ' . $err['code'] . ' ' . $err['message']);
			$this->_json([
				'status'  => false,
				// Real DB message only outside production
				'message' => (ENVIRONMENT !== 'production')
					? 'DB error ' . $err['code'] . ': ' . $err['message']
					: 'Gagal menyimpan jawaban.',
			], 500);
			return;
		}

		$this->_json(['status' => true]);
	}

	// ------------------------------------------------------------------

	/**
	 * Statement numbers (1-4) whose aspek_m / aspek_l column equals $kode.
	 */
	private function _kandidat($soal, $awalan, $kode)
	{
		$hasil = [];
		$kode  = trim((string) $kode);

		if ($kode === '') {
			return $hasil;
		}

		for ($i = 1; $i <= self::JML_PERNYATAAN; $i++) {
			$kolom = $awalan . $i;
			if (isset($soal->$kolom) && strcasecmp(trim((string) $soal->$kolom), $kode) === 0) {
				$hasil[] = $i;
			}
		}

		return $hasil;
	}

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