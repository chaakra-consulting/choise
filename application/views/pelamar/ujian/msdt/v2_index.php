<?php $this->load->view('layout3/header2') ?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    :root {
        --primary-color: #F59E0B; /* Modern Amber */
        --primary-light: #FEF3C7;
        --success-color: #10B981; /* Modern Emerald Green */
        --text-dark: #1E293B;
        --text-muted: #64748B;
        --bg-body: #F8FAFC;
        --border-color: #E2E8F0;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-body);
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
    }

    .question-text {
        font-size: 17px;
        color: var(--text-muted);
        font-weight: 500;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    /* Main Card Layout */
    .modern-card {
        background: #ffffff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(0,0,0,0.02);
        margin-top: 10px;
    }

    .left-panel {
        border-right: 1px solid var(--border-color);
        min-height: 400px;
        padding-right: 30px;
    }

    @media (max-width: 768px) {
        .left-panel {
            border-right: none;
            border-bottom: 1px solid var(--border-color);
            padding-right: 15px;
            margin-bottom: 30px;
            padding-bottom: 20px;
        }
    }

    /* Options: two stacked cards, each holds one full statement */
    .options-container {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-top: 10px;
        margin-bottom: 30px;
    }

    .custom-radio-card {
        display: block;
        width: 100%;
        cursor: pointer;
        margin: 0;
    }

    .custom-radio-card input[type="radio"] {
        display: none;
    }

    .custom-radio-card .card-content {
        width: 100%;
        margin: 0;
        border: 2px solid var(--border-color);
        border-radius: 10px;
        padding: 16px 20px;
        text-align: left;
        font-weight: normal;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        background-color: #fff;
        display: flex;
        align-items: flex-start;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    /* Hover and Selected States */
    .custom-radio-card:hover .card-content {
        border-color: #CBD5E1;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .custom-radio-card input[type="radio"]:checked+.card-content {
        border-color: var(--primary-color);
        background-color: var(--primary-light);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.15);
    }

    .choice-letter {
        flex-shrink: 0;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: #F1F5F9;
        color: var(--text-muted);
        font-weight: 700;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .choice-text {
        flex: 1;
        min-width: 0;
        margin-left: 14px;
        padding-top: 3px;
        font-size: 16px;
        font-weight: 500;
        line-height: 1.55;
        color: var(--text-dark);
    }

    .custom-radio-card input[type="radio"]:checked+.card-content .choice-letter {
        background-color: var(--primary-color);
        color: #ffffff;
    }

    .custom-radio-card input[type="radio"]:checked+.card-content .choice-text {
        color: #B45309; /* Darker amber for contrast */
    }

    /* Grid layout for question numbers */
    .grid-title {
        font-weight: 700;
        font-size: 16px;
        color: var(--text-dark);
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .grid-container {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
        max-height: 500px;
        overflow-y: auto;
        padding-right: 5px;
    }

    /* Custom Scrollbar for Grid */
    .grid-container::-webkit-scrollbar {
        width: 6px;
    }
    .grid-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .grid-container::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }

    .grid-item {
        width: 100%;
        aspect-ratio: 1 / 1;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s;
        font-size: 14px;
        border: 2px solid transparent;
    }

    .grid-item:hover {
        transform: scale(1.05);
        opacity: 0.9;
    }

    .grid-item.selected {
        border: 2px solid var(--primary-color) !important;
        box-shadow: 0 0 0 3px var(--primary-light);
    }

    /* Modern Buttons */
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

    .btn-modern-secondary {
        background-color: #F1F5F9;
        color: var(--text-dark);
    }

    .btn-modern-secondary:hover {
        background-color: #E2E8F0;
        color: var(--text-dark);
    }

    .btn-modern-success {
        background-color: var(--success-color);
        color: white;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
    }

    .btn-modern-success:hover {
        background-color: #059669;
        color: white;
    }

    /* Skeleton Loading Animation */
    @keyframes shimmer {
        0% { background-position: -468px 0; }
        100% { background-position: 468px 0; }
    }

    .skeleton-box {
        display: block;
        position: relative;
        overflow: hidden;
        background-color: #F1F5F9;
        border-radius: 6px;
    }

    .skeleton-box::after {
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        transform: translateX(-100%);
        background-image: linear-gradient(90deg,
                rgba(255, 255, 255, 0) 0,
                rgba(255, 255, 255, 0.4) 20%,
                rgba(255, 255, 255, 0.8) 60%,
                rgba(255, 255, 255, 0));
        animation: shimmer 1.5s infinite;
        content: '';
    }

    .skel-opt-1 { width: 100%; height: 16px; margin-bottom: 8px; }
    .skel-opt-2 { width: 65%; height: 16px; }

    @media (prefers-reduced-motion: reduce) {
        .skeleton-box::after { animation: none; }
        .custom-radio-card .card-content, .grid-item, .choice-letter { transition: none; }
    }
</style>

<?php $this->load->view('layout3/navbar') ?>

<div class="col-sm-12 main">
    <div class="row" style="margin-bottom: 10px; z-index: 1; display: flex; align-items: center;">
        <div class="col-xs-6 col-lg-6">
            <h3 class="exam-header-title">Managerial Style Diagnostic Test</h3>
        </div>
        <div class="col-xs-6 col-lg-6 text-right" style="text-align: right; margin-top: 20px;">
            <div class="timer-badge">
                Waktu: <span id="time" style="font-family: monospace; font-size: 18px;"></span>
            </div>
        </div>
    </div>

    <?php
    $id_ujian = 1;
    $end_lat  = null;
    // NOTE: confirm the WHERE column name in tb_ujian_msdt (originally copied as id_ujian_cepat)
    $ujian = $this->db->query("SELECT * FROM tb_ujian_msdt WHERE id_ujian_msdt = 1");
    foreach ($ujian->result() as $key) {
        $end_lat = $key->waktu_akhir;
    }
    ?>

    <div class="col-sm-12 modern-card">
        <div class="row">

            <div class="col-md-8 col-sm-12 left-panel">
                <h3 class="question-number">Soal Nomor <span id="display-number">1</span></h3>
                <hr style="margin-top: 15px; margin-bottom: 25px; border-top: 2px solid #F1F5F9;">

                <form id="form-ujian" method="post" onsubmit="return false;">
                    <div style="width: 100%;">
                        <div class="question-text" id="display-pertanyaan">
                            Pilih satu pernyataan, A atau B, yang paling menggambarkan diri Anda.
                        </div>
                    </div>

                    <div class="options-container">
                        <div class="custom-radio-card">
                            <input type="radio" id="optionA" name="jawaban" value="A">
                            <label for="optionA" class="card-content">
                                <span class="choice-letter">A</span>
                                <span class="choice-text" id="text-opsi-a"></span>
                            </label>
                        </div>
                        <div class="custom-radio-card">
                            <input type="radio" id="optionB" name="jawaban" value="B">
                            <label for="optionB" class="card-content">
                                <span class="choice-letter">B</span>
                                <span class="choice-text" id="text-opsi-b"></span>
                            </label>
                        </div>
                    </div>

                    <input type="hidden" name="id_ujian" id="id_ujian" value="<?php echo $id_ujian; ?>">
                    <input type="hidden" name="nomor_soal" id="nomor_soal" value="1">

                    <div class="row" style="margin-top: 20px;">
                        <div class="col-xs-6 text-left" style="text-align: left;">
                            <button type="button" class="btn-modern btn-modern-secondary" id="btn-prev" style="display:none;">&laquo; Sebelumnya</button>
                        </div>
                        <div class="col-xs-6 text-right" style="text-align: right;">
                            <button type="button" class="btn-modern btn-modern-primary" id="btn-next">Selanjutnya &raquo;</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-md-4 col-sm-12" style="padding-left: 30px;">
                <div class="grid-title">Navigasi Soal</div>
                <div id="question-grid" class="grid-container"></div>
            </div>

        </div>
    </div>
</div>

<?php $this->load->view('layout3/footer') ?>

<script type="text/javascript">
    $(document).ready(function() {

        const URL_GRID     = '<?php echo base_url("Pelamar/Daftar_ujian/msdt/get_grid"); ?>';
        const URL_QUESTION = '<?php echo base_url("Pelamar/Daftar_ujian/msdt/get_question"); ?>';
        const URL_SAVE     = '<?php echo base_url("Pelamar/Daftar_ujian/msdt/save_answer"); ?>';
        const URL_FINISH   = '<?php echo base_url("Pelamar/Pelamar/testulispsikotes/"); ?>';

        let id_ujian = $('#id_ujian').val();
        let currentSoal = 1;
        let totalSoal = 0;
        let answered = new Set();

        const colorDone = {
            'background-color': 'var(--success-color)',
            'color': '#ffffff'
        };

        loadGrid(function() {
            loadQuestion(1);
        });

        function loadGrid(callback = null) {
            $.ajax({
                url: URL_GRID,
                type: 'POST',
                dataType: 'json',
                data: {
                    id_ujian: id_ujian
                },
                success: function(res) {
                    totalSoal = parseInt(res.total);
                    answered = new Set(res.dijawab.map(Number));

                    let html = '';
                    for (let i = 1; i <= totalSoal; i++) {
                        let isAnswered = answered.has(i);
                        let bg = isAnswered ? 'var(--success-color)' : '#F1F5F9';
                        let fg = isAnswered ? '#ffffff' : 'var(--text-dark)';

                        html += `<div id="grid-${i}" class="grid-item"
                                  style="background-color: ${bg}; color: ${fg};"
                                  onclick="loadQuestion(${i})">
                                  ${i}
                             </div>`;
                    }
                    $('#question-grid').html(html);

                    if (callback) callback();
                },
                error: function() {
                    $('#question-grid').text('Gagal memuat navigasi soal. Muat ulang halaman.');
                }
            });
        }

        window.loadQuestion = function(nomor) {
            const target = parseInt(nomor);
            currentSoal = target;
            $('#nomor_soal').val(target);
            $("#question-grid .selected").removeClass('selected');
            $("#question-grid #grid-" + target).addClass('selected');
            $('#display-number').text(target);

            // --- SKELETON LOADING (both statements) ---
            const skeleton = '<span class="skeleton-box skel-opt-1"></span><span class="skeleton-box skel-opt-2"></span>';
            $('#text-opsi-a, #text-opsi-b').html(skeleton);

            // Reset radio buttons
            $('input[name="jawaban"]').prop('checked', false);

            $('#btn-prev').toggle(target !== 1);

            if (target === totalSoal) {
                $('#btn-next').removeClass('btn-modern-primary').addClass('btn-modern-success').html('Selesai &#10003;');
            } else {
                $('#btn-next').removeClass('btn-modern-success').addClass('btn-modern-primary').html('Selanjutnya &raquo;');
            }

            $.ajax({
                url: URL_QUESTION,
                type: 'POST',
                dataType: 'json',
                data: {
                    id_ujian: id_ujian,
                    nomor_soal: target
                },
                success: function(res) {
                    // Ignore a late response if the user already moved to another question
                    if (target !== currentSoal) return;

                    if (!res.status) {
                        $('#text-opsi-a').text(res.message || 'Soal tidak ditemukan.');
                        $('#text-opsi-b').text('');
                        return;
                    }

                    // Statement 1 -> A, statement 2 -> B
                    $('#text-opsi-a').text(res.opsi_a);
                    $('#text-opsi-b').text(res.opsi_b);

                    if (res.jawaban) {
                        $('input[name="jawaban"][value="' + res.jawaban + '"]').prop('checked', true);
                    }
                },
                error: function() {
                    if (target !== currentSoal) return;
                    $('#text-opsi-a').text('Gagal memuat soal. Klik nomor soal ini lagi untuk mencoba kembali.');
                    $('#text-opsi-b').text('');
                }
            });
        };

        $('#btn-prev').click(function() {
            if (currentSoal > 1) {
                loadQuestion(currentSoal - 1);
            }
        });

        $('#btn-next').click(function() {
            if (currentSoal < totalSoal) {
                loadQuestion(currentSoal + 1);
            } else if (currentSoal === totalSoal) {
                const belum = totalSoal - answered.size;
                const pesan = belum > 0 ?
                    "Masih ada " + belum + " soal yang belum dijawab. Yakin ingin menyelesaikan ujian ini?" :
                    "Apakah Anda yakin ingin menyelesaikan ujian ini?";

                if (confirm(pesan)) {
                    window.location.href = URL_FINISH;
                }
            }
        });

        $('input[name="jawaban"]').on('change', function() {
            const jawaban_terpilih = $(this).val(); // "A" or "B"
            const soalDijawab = currentSoal;

            $.ajax({
                url: URL_SAVE,
                type: 'POST',
                dataType: 'json',
                data: {
                    id_ujian: id_ujian,
                    nomor_soal: soalDijawab,
                    jawaban: jawaban_terpilih
                },
                success: function(res) {
                    if (!res.status) {
                        alert('Jawaban belum tersimpan. Silakan pilih ulang.');
                        return;
                    }
                    answered.add(soalDijawab);
                    $('#grid-' + soalDijawab).css(colorDone);
                },
                error: function() {
                    alert('Jawaban belum tersimpan. Periksa koneksi Anda lalu pilih ulang.');
                }
            });
        });

        // ---- Timer ----
  var countDownDate = new Date("<?php echo $end_lat ?>").getTime();

        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = countDownDate - now;

            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Added monospace font style in HTML to prevent jittering numbers
            document.getElementById("time").innerHTML = minutes + " : " + (seconds < 10 ? "0" : "") + seconds;

            if (distance < 0) {
                clearInterval(x);
                alert('Waktu Ujian Cepat Teliti Telah Berakhir, Semua Jawaban Telah Terekam');
                window.location.href = '<?php echo base_url("Pelamar/Pelamar/testulispsikotes/" . $id_ujian); ?>';
            }
        }, 1000);
    });
</script>