<?php $this->load->view('layout3/header2') ?>
<?php $this->load->view('layout3/navbar') ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    :root {
        --primary-color: #F59E0B;
        /* Modern Amber */
        --primary-light: #FEF3C7;
        --success-color: #10B981;
        --text-dark: #1E293B;
        --text-muted: #64748B;
        --bg-body: #F8FAFC;
        --border-color: #E2E8F0;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-body);
    }

    .question-text img,
    .choice-text img {
        max-width: 100% !important;
        height: auto !important;
        max-height: 300px;
        object-fit: contain;
    }

    /* Typography */
    .exam-header-title {
        color: var(--text-dark);
        font-weight: 700;
        margin-top: 20px;
        font-size: 24px;
    }

    .timer-badge {
        background-color: #FEE2E2;
        color: #EF4444;
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 16px;
        font-weight: 600;
        display: inline-block;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.1);
    }

    .question-number {
        font-size: 18px;
        color: var(--text-muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }

    .question-text {
        font-size: 20px;
        color: var(--text-dark);
        font-weight: 600;
        line-height: 1.5;
        margin-bottom: 10px;
    }

    .question-text img {
        width: 300px;
        border-radius: 8px;
    }

    .question-block + .question-block {
        border-top: 1px solid var(--border-color);
        margin-top: 30px;
        padding-top: 30px;
    }

    /* Cards */
    .modern-card {
        background: #ffffff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(0, 0, 0, 0.02);
        margin-top: 10px;
        margin-bottom: 20px;
    }

    .info-card {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        border-radius: 16px;
        padding: 24px 30px;
        margin-top: 10px;
        margin-bottom: 20px;
        color: var(--text-dark);
    }

    .info-card h4 {
        font-weight: 700;
        margin-top: 0;
        margin-bottom: 12px;
        color: #B45309;
    }

    .info-card p {
        line-height: 1.6;
    }

    .info-card ul {
        padding-left: 20px;
        margin-bottom: 0;
        line-height: 1.6;
    }

    /* Example (read-only) */
    .example-image {
        width: 300px;
        max-width: 100%;
        border-radius: 8px;
        margin: 6px 0 14px;
        display: block;
    }

    .example-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 8px 0 14px;
    }

    .example-card {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        padding: 10px 14px;
        border: 2px solid var(--border-color);
        border-radius: 10px;
        background: #fff;
    }

    .example-card img {
        width: 50px;
        height: auto;
        border-radius: 5px;
    }

    .example-card.is-answer {
        border-color: var(--primary-color);
        background: var(--primary-light);
    }

    .example-card.is-answer .choice-letter {
        color: #B45309;
    }

    /* Example question: 2 columns (question | options + answer), stacked on small screens */
    .example-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
        align-items: start;
        margin-top: 4px;
    }

    .example-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .example-grid .example-image {
        width: 100%;
        max-width: 360px;
        margin: 0;
    }

    .example-grid .example-row {
        margin-top: 0;
    }

    @media (max-width: 768px) {
        .example-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }

    /* Options (radio cards) */
    .options-container {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 15px;
        margin-bottom: 10px;
    }

    .custom-radio-card {
        display: block;
        cursor: pointer;
        margin: 0;
        width: 100%;
    }

    /* Visually hidden but still keyboard-focusable */
    .custom-radio-card input[type="radio"],
    .custom-radio-card input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .custom-radio-card .card-content {
        border: 2px solid var(--border-color);
        border-radius: 10px;
        padding: 12px 24px;
        text-align: left;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        background-color: #fff;
        display: flex;
        align-items: flex-start;
        cursor: pointer;
        width: 100%;
        justify-content: flex-start;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    /* Hover, focus and selected states */
    .custom-radio-card:hover .card-content {
        border-color: #CBD5E1;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .custom-radio-card input:focus-visible + .card-content {
        outline: 3px solid var(--primary-light);
        border-color: var(--primary-color);
    }

    .custom-radio-card input[type="radio"]:checked + .card-content,
    .custom-radio-card input[type="checkbox"]:checked + .card-content {
        border-color: var(--primary-color);
        background-color: var(--primary-light);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.15);
        transform: translateY(-2px);
    }

    .choice-letter {
        font-weight: 700;
        color: var(--text-muted);
        font-size: 16px;
    }

    .choice-text {
        font-size: 16px;
        font-weight: 600;
        margin-left: 6px;
        color: var(--text-dark);
    }

    .choice-text img {
        width: 64px;
        border-radius: 5px;
    }

    .custom-radio-card input[type="radio"]:checked + .card-content .choice-letter,
    .custom-radio-card input[type="radio"]:checked + .card-content .choice-text,
    .custom-radio-card input[type="checkbox"]:checked + .card-content .choice-letter,
    .custom-radio-card input[type="checkbox"]:checked + .card-content .choice-text {
        color: #B45309;
    }

    /* Practice questions: 2 columns (question | options), options in a grid */
    .question-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
        align-items: start;
    }

    .question-grid .question-text {
        margin-bottom: 0;
    }

    .question-grid .question-text img {
        width: 100%;
        max-width: 360px;
    }

    .question-grid .options-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 12px;
        margin: 0;
    }

    .question-grid .custom-radio-card .card-content {
        padding: 12px 16px;
    }

    @media (max-width: 768px) {
        .question-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }

    /* Buttons */
    .btn-modern {
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-modern-primary {
        background-color: var(--primary-color);
        color: white;
        box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);
    }

    .btn-modern-primary:hover {
        background-color: #D97706;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(245, 158, 11, 0.4);
    }
</style>

<?php
$idUjian = (int) $this->session->userdata('ses_ujian');
$id_pelamar = $this->session->userdata('ses_id');

// Practice end time (parameterized query, safe default when no row is found)
$end_lat4 = '';
$ujian = $this->db->query("SELECT end_lat_sub4 FROM tb_ujian WHERE id_ujian = 1");
$rowUjian = $ujian->row();
if ($rowUjian) {
	$end_lat4 = (string) $rowUjian->end_lat_sub4;
}

$img_path = 'upload/bank_soal/cfit/';
$choices = array('a', 'b', 'c', 'd', 'e');

// Practice questions. Option images are named "{prefix}{letter}4.jpg" (e.g. 2a4.jpg)
$latihan = array(
	array('no' => 1, 'name' => 'latcfit41', 'soal' => 'contoh22.jpg', 'prefix' => '2'),
	array('no' => 2, 'name' => 'latcfit42', 'soal' => 'contoh32.jpg', 'prefix' => '3'),
);
?>

<div class="col-sm-12 main">
	<div class="row">
		<div class="col-lg-9">
			<h3 class="exam-header-title">Soal Latihan</h3>
		</div>
		<div class="col-lg-3 text-right" style="margin-top: 20px;">
			<span class="timer-badge">Waktu latihan <span id="time">--:--</span></span>
		</div>
	</div><!--/.row-->

	<div class="info-card">
		<h4>Petunjuk Pengerjaan Subtes 4</h4>
		<ul>
			<li>Di setiap soal terdapat sebuah kotak besar, di mana di dalamnya terdapat 2 bangun yang saling beririsan satu sama lain.</li>
			<li>Irisan 2 bangun tersebut ditandai dengan sebuah tanda titik (.).</li>
			<li>Tugas Anda: carilah kesamaan gambar soal dengan 5 pilihan gambar yang ada di masing-masing jawaban.</li>
			<li><b>Ingat:</b> tanda titik (.) akan dihilangkan pada masing-masing pilihan jawaban, sehingga visualisasikan gambar soal dengan pilihan jawaban yang tersedia.</li>
		</ul>

		<p style="margin: 16px 0 12px;"><b>Contoh soal:</b></p>
		<div class="example-grid">
			<!-- Kolom kiri: soal -->
			<div class="example-col">
				<div class="example-label">Soal</div>
				<img class="example-image" src="<?php echo base_url($img_path . 'contoh12.jpg') ?>" alt="">
			</div>
			<!-- Kolom kanan: pilihan jawaban + jawaban -->
			<div class="example-col">
				<div class="example-label">Pilihan jawaban</div>
				<div class="example-row">
					<?php foreach ($choices as $c): ?>
						<div class="example-card<?php echo ($c === 'c') ? ' is-answer' : '' ?>">
							<span class="choice-letter"><?php echo $c ?>.</span>
							<img src="<?php echo base_url($img_path . '1' . $c . '4.jpg') ?>" alt="">
						</div>
					<?php endforeach; ?>
				</div>
				<p style="margin: 0;">Jawaban: <b>(c)</b> karena pola tersebut dapat diletakkan pada titik yang sama seperti pada soal.</p>
			</div>
		</div>
	</div>

	<div class="modern-card">
		<p>Soal di bawah ini merupakan soal latihan sebelum mengerjakan subtes 4. Cobalah untuk mengerjakan contoh soal di bawah ini! Apa pun jawaban Anda pada tahap latihan ini tidak akan dihitung poinnya.</p>

		<form method="post" action="<?php echo base_url('Pelamar/Daftar_ujian/Cfit/jawaban_contoh4') ?>">

			<?php foreach ($latihan as $q): ?>
				<!-- Soal <?php echo $q['no'] ?> -->
				<div class="question-block">
					<div class="question-number">Soal <?php echo $q['no'] ?></div>
					<div class="question-grid">
						<!-- Kolom kiri: soal -->
						<div class="question-text">
							<img src="<?php echo base_url($img_path . $q['soal']) ?>" alt="">
						</div>
						<!-- Kolom kanan: pilihan jawaban (grid) -->
						<div class="options-container">
							<?php foreach ($choices as $c): ?>
								<label class="custom-radio-card">
									<input type="radio" name="<?php echo $q['name'] ?>" value="<?php echo $c ?>">
									<span class="card-content">
										<span class="choice-letter"><?php echo $c ?>.</span>
										<span class="choice-text">
											<img src="<?php echo base_url($img_path . $q['prefix'] . $c . '4.jpg') ?>" alt="">
										</span>
									</span>
								</label>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>

			<div class="text-center" style="margin-top: 30px;">
				<button type="submit" class="btn btn-modern btn-modern-primary">Selanjutnya</button>
			</div>
		</form>
	</div>
</div>

<script type="text/javascript">
	(function() {
		var timeEl = document.getElementById("time");
		// "YYYY-MM-DD HH:MM:SS" -> "YYYY-MM-DDTHH:MM:SS" so Safari/iOS can parse it too
		var countDownDate = new Date(<?php echo json_encode($end_lat4); ?>.replace(" ", "T")).getTime();

		// No (valid) end time from the database: don't run a broken countdown
		if (isNaN(countDownDate)) {
			return;
		}

		function pad(n) {
			return n < 10 ? '0' + n : n;
		}

		var x = setInterval(tick, 1000);

		function tick() {
			var distance = countDownDate - new Date().getTime();

			if (distance <= 0 ) {
				clearInterval(x);
				timeEl.innerHTML = "00:00";
				alert('Waktu latihan subtes 4 sudah berakhir, selamat mengerjakan subtes 4');
				window.location.href = <?php echo json_encode(base_url('Pelamar/Daftar_ujian/Cfit/subtes_4')); ?>;
				return;
			}

			var minutes = Math.floor(distance / (1000 * 60));
			var seconds = Math.floor((distance % (1000 * 60)) / 1000);
			timeEl.innerHTML = pad(minutes) + ":" + pad(seconds);
		}

		tick(); // show the time immediately instead of after the first second
	})();
</script>

<?php $this->load->view('layout3/footer') ?>