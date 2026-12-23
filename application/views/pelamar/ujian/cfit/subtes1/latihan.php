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
$idUjian = $this->session->userdata('ses_ujian');
$id_pelamar = $this->session->userdata('ses_id');
$end_lat1 = '';
$ujian = $this->db->query("SELECT * FROM tb_ujian WHERE id_ujian = 1");
foreach ($ujian->result() as $key) {
	$end_lat1 = $key->end_lat_sub1;
}
$img_path = 'assets3/images/soalcfit/subtes1/contoh/';
$choices = array('a', 'b', 'c', 'd', 'e', 'f');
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
		<h4>Petunjuk Pengerjaan Subtes 1</h4>
		<p>Disetiap soal terdapat 4 buah kotak, dimana 3 kotak diantaranya sudah terisi dengan gambar dengan pola tertentu yang berurutan. Tugas anda, carilah 1 gambar untuk mengisi kotak kosong terakhir berdasarkan 5 pilihan jawaban yang tersedia sehingga menjadi berurutan satu sama lain.</p>

		<p style="margin: 16px 0 0;"><b>Contoh soal:</b></p>
		<img class="example-image" src="<?php echo base_url($img_path . 'contoh1.jpg') ?>" alt="">
		<div class="example-row">
			<?php foreach ($choices as $c): ?>
				<div class="example-card<?php echo ($c === 'c') ? ' is-answer' : '' ?>">
					<span class="choice-letter"><?php echo $c ?>.</span>
					<img src="<?php echo base_url($img_path . '1' . $c . '.jpg') ?>" alt="">
				</div>
			<?php endforeach; ?>
		</div>
		<p style="margin: 0;">Jawaban: <b>(c)</b> karena ranting pohon perlahan bergerak ke kanan.</p>
	</div>

	<div class="modern-card">
		<p>Soal dibawah ini merupakan soal latihan sebelum mengerjakan subtes 1. Cobalah untuk mengerjakan contoh soal di bawah ini! Apapun jawaban anda pada tahap latihan ini tidak akan dihitung poinnya.</p>

		<form method="post" action="<?php echo base_url('Pelamar/Daftar_ujian/Cfit/jawaban_contoh1') ?>">

			<!-- Soal 1 -->
			<div class="question-block">
				<div class="question-number">Soal 1</div>
				<div class="question-text">
					<img src="<?php echo base_url($img_path . 'contoh2.jpg') ?>" alt="">
				</div>
				<div class="options-container">
					<?php foreach ($choices as $c): ?>
						<label class="custom-radio-card">
							<input type="radio" name="jawaban_latihan" value="<?php echo $c ?>">
							<span class="card-content">
								<span class="choice-letter"><?php echo $c ?>.</span>
								<span class="choice-text">
									<img src="<?php echo base_url($img_path . '2' . $c . '.jpg') ?>" alt="">
								</span>
							</span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- Soal 2 -->
			<div class="question-block">
				<div class="question-number">Soal 2</div>
				<div class="question-text">
					<img src="<?php echo base_url($img_path . 'contoh3.jpg') ?>" alt="">
				</div>
				<div class="options-container">
					<?php foreach ($choices as $c): ?>
						<label class="custom-radio-card">
							<input type="radio" name="jawaban_latihan2" value="<?php echo $c ?>">
							<span class="card-content">
								<span class="choice-letter"><?php echo $c ?>.</span>
								<span class="choice-text">
									<img src="<?php echo base_url($img_path . '3' . $c . '.jpg') ?>" alt="">
								</span>
							</span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="text-center" style="margin-top: 30px;">
				<button type="submit" class="btn btn-modern btn-modern-primary">Selanjutnya</button>
			</div>
		</form>
	</div>
</div>

<script type="text/javascript">
	var countDownDate = new Date("<?php echo $end_lat1 ?>").getTime();

	function pad(n) {
		return n < 10 ? '0' + n : n;
	}

	var x = setInterval(function() {
		var now = new Date().getTime();
		var distance = countDownDate - now;
        
        

		if (distance < 0) {
			clearInterval(x);
			document.getElementById("time").innerHTML = "00:00";
			alert('Waktu latihan subtes 1 sudah berakhir, selamat mengerjakan subtes 1');
			window.location.href = '<?php echo base_url('Pelamar/Daftar_ujian/Cfit/subtes_1'); ?>';
			return;
		}

		var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
		var seconds = Math.floor((distance % (1000 * 60)) / 1000);
		document.getElementById("time").innerHTML = pad(minutes) + ":" + pad(seconds);
	}, 1000);
</script>

<?php $this->load->view('layout3/footer') ?>