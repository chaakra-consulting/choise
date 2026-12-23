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

    .info-card ul {
        padding-left: 20px;
        margin-bottom: 0;
    }

    .info-card li {
        margin-bottom: 6px;
        line-height: 1.6;
    }

    .notice-text {
        color: #B45309;
        font-weight: 700;
        margin-bottom: 8px;
    }

    /* Example row (read-only) */
    .example-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 14px 0 10px;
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

    /* Options (checkbox cards) */
    .options-container {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 15px;
        margin-bottom: 30px;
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
		<h4>Petunjuk Pengerjaan Subtes 2</h4>
		<ul>
			<li>Disetiap soal terdapat 5 kotak yang didalamnya memiliki gambar yang berbeda-beda, dimana 3 kotak diantaranya memiliki gambar yang sama.</li>
			<li>Tugas anda, carilah 2 kotak dengan gambar yang berbeda dari 3 diantaranya. Kemudian isikan 2 (dua) abjadnya pada pilihan jawaban yang tersedia di masing-masing soal.</li>
			<li><b>INGAT: 1 soal berisi 2 jawaban!</b></li>
		</ul>

		<p style="margin: 16px 0 0;"><b>Contoh soal:</b></p>
		<div class="example-row">
			<div class="example-card">
				<span class="choice-letter">a.</span>
				<img src="<?php echo base_url('upload/bank_soal/cfit/contoh_2a.jpg') ?>" alt="">
			</div>
			<div class="example-card is-answer">
				<span class="choice-letter">b.</span>
				<img src="<?php echo base_url('upload/bank_soal/cfit/contoh_2b.jpg') ?>" alt="">
			</div>
			<div class="example-card">
				<span class="choice-letter">c.</span>
				<img src="<?php echo base_url('upload/bank_soal/cfit/contoh_2c.jpg') ?>" alt="">
			</div>
			<div class="example-card is-answer">
				<span class="choice-letter">d.</span>
				<img src="<?php echo base_url('upload/bank_soal/cfit/contoh_2d.jpg') ?>" alt="">
			</div>
			<div class="example-card">
				<span class="choice-letter">e.</span>
				<img src="<?php echo base_url('upload/bank_soal/cfit/contoh_2e.jpg') ?>" alt="">
			</div>
		</div>
		<p style="margin: 0;">Jawaban: <b>(b) dan (d)</b>. Karena bentuknya bukan segitiga seperti yang lainnya.</p>
	</div>

	<div class="modern-card">
		<p>Soal dibawah ini merupakan soal latihan sebelum mengerjakan subtes 2. Cobalah untuk mengerjakan contoh soal di bawah ini! Apapun jawaban anda pada tahap latihan ini tidak akan dihitung poinnya.</p>
		<p class="notice-text">HANYA DAPAT MEMILIH 2 JAWABAN. Jika anda memilih jawaban ketiga, pilihan yang pertama kali anda pilih akan otomatis diganti. Anda juga dapat menghilangkan centang secara manual.</p>
		<?php 
		$idUjian = $this->session->userdata('ses_ujian'); 
		$id_pelamar = $this->session->userdata('ses_id');
		$end_lat2 = '';
		$ujian = $this->db->query("SELECT * FROM tb_ujian WHERE id_ujian = 1");
		foreach ($ujian->result() as $key ) {
			$end_lat2 = $key->end_lat_sub2;
		}
		?>
		<form method="post" action="<?php echo base_url('Pelamar/Daftar_ujian/Cfit/jawaban_contoh2') ?>">
			<div class="options-container">
				<label class="custom-radio-card">
					<input type="checkbox" name="latcfit21[]" value="a">
					<span class="card-content">
						<span class="choice-letter">a.</span>
						<span class="choice-text">
							<img src="<?php echo base_url('upload/bank_soal/cfit/contoh_22a.jpg') ?>" alt="">
						</span>
					</span>
				</label>
				<label class="custom-radio-card">
					<input type="checkbox" name="latcfit21[]" value="b">
					<span class="card-content">
						<span class="choice-letter">b.</span>
						<span class="choice-text">
							<img src="<?php echo base_url('upload/bank_soal/cfit/contoh_22b.jpg') ?>" alt="">
						</span>
					</span>
				</label>
				<label class="custom-radio-card">
					<input type="checkbox" name="latcfit21[]" value="c">
					<span class="card-content">
						<span class="choice-letter">c.</span>
						<span class="choice-text">
							<img src="<?php echo base_url('upload/bank_soal/cfit/contoh_22c.jpg') ?>" alt="">
						</span>
					</span>
				</label>
				<label class="custom-radio-card">
					<input type="checkbox" name="latcfit21[]" value="d">
					<span class="card-content">
						<span class="choice-letter">d.</span>
						<span class="choice-text">
							<img src="<?php echo base_url('upload/bank_soal/cfit/contoh_22d.jpg') ?>" alt="">
						</span>
					</span>
				</label>
				<label class="custom-radio-card">
					<input type="checkbox" name="latcfit21[]" value="e">
					<span class="card-content">
						<span class="choice-letter">e.</span>
						<span class="choice-text">
							<img src="<?php echo base_url('upload/bank_soal/cfit/contoh_22e.jpg') ?>" alt="">
						</span>
					</span>
				</label>
			</div>
			<div class="text-center">
				<button type="submit" class="btn btn-modern btn-modern-primary">Selanjutnya</button>
			</div>
		</form>
	</div>
</div>

<script type="text/javascript">
	// Limit to 2 checked answers using FIFO (first in, first out).
	// Example: [A, B] -> user checks C -> A is unchecked -> [B, C]
	(function () {
		var MAX_CHOICES = 2;
		var queue = []; // checked checkboxes, oldest first
		var boxes = document.querySelectorAll('input[name="latcfit21[]"]');

		// Restore state if the browser kept checked boxes (back button, refresh)
		Array.prototype.forEach.call(boxes, function (box) {
			if (box.checked) {
				queue.push(box);
			}
		});
		while (queue.length > MAX_CHOICES) {
			queue.shift().checked = false;
		}

		Array.prototype.forEach.call(boxes, function (box) {
			box.addEventListener('change', function () {
				if (this.checked) {
					queue.push(this);                  // enqueue newest
					if (queue.length > MAX_CHOICES) {
						queue.shift().checked = false; // dequeue oldest and uncheck it
					}
				} else {
					var idx = queue.indexOf(this);     // manual uncheck: remove from queue
					if (idx > -1) {
						queue.splice(idx, 1);
					}
				}
			});
		});
	})();
</script>

<script type="text/javascript">
	var countDownDate = new Date("<?php echo $end_lat2 ?>").getTime();

	function pad(n) {
		return n < 10 ? '0' + n : n;
	}

        var x = setInterval(function() {
		var now = new Date().getTime();
		var distance = countDownDate - now;

		if (distance < 0) {
			clearInterval(x);
			document.getElementById("time").innerHTML = "00:00";
			alert('Waktu latihan subtes 2 sudah berakhir, selamat mengerjakan subtes 2');
			window.location.href = '<?php echo base_url('Pelamar/Daftar_ujian/Cfit/subtes_2'); ?>';
			return;
		}

		var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
		var seconds = Math.floor((distance % (1000 * 60)) / 1000);
		document.getElementById("time").innerHTML = pad(minutes) + ":" + pad(seconds);
	}, 1000);
</script>

<?php $this->load->view('layout3/footer') ?>