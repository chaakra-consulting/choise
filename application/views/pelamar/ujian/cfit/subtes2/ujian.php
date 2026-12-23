<?php $this->load->view('layout3/header2') ?>
<script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    :root {
        --primary-color: #F59E0B;
        /* Modern Amber */
        --primary-light: #FEF3C7;
        --success-color: #10B981;
        /* Modern Emerald Green */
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
    .choice-text img,
    #text-wrapper img {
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
    }

    .question-text {
        font-size: 20px;
        color: var(--text-dark);
        font-weight: 600;
        line-height: 1.5;
        margin-bottom: 25px;
    }

    /* Main Card Layout */
    .modern-card {
        background: #ffffff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(0, 0, 0, 0.02);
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

    /* Multi-select hint */
    .choice-hint {
        font-size: 14px;
        color: var(--text-muted);
        margin-top: 5px;
        line-height: 1.5;
    }

    .choice-hint .selected-summary {
        display: inline-block;
        margin-top: 6px;
        padding: 4px 12px;
        border-radius: 50px;
        background-color: var(--primary-light);
        color: #B45309;
        font-weight: 600;
    }

    /* Options Styling */
    .options-container {
        display: flex;
        flex-direction: column;
        /* Changed from row to stack them neatly */
        gap: 12px;
        /* Adjusted gap for vertical list */
        margin-top: 15px;
        margin-bottom: 40px;
    }

    .custom-radio-card {
        display: block;
        cursor: pointer;
        margin: 0;
        width: 100%;
        /* Ensures all cards have a consistent full width */
    }

    .custom-radio-card input[type="checkbox"] {
        display: none;
    }

    .custom-radio-card .card-content {
        border: 2px solid var(--border-color);
        border-radius: 10px;
        padding: 12px 24px;
        text-align: left;
        /* FIX: Aligns the text to the left */
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        background-color: #fff;
        display: flex;
        align-items: flex-start;
        /* FIX: Keeps the letter (a, b, c) at the top if the text wraps to multiple lines */
        cursor: pointer;
        width: 100%;
        justify-content: flex-start;
        /* FIX: Aligns the flex items to the left */
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    /* Hover and Selected States */
    .custom-radio-card:hover .card-content {
        border-color: #CBD5E1;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .custom-radio-card input[type="checkbox"]:checked+.card-content {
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

    .custom-radio-card input[type="checkbox"]:checked+.card-content .choice-letter,
    .custom-radio-card input[type="checkbox"]:checked+.card-content .choice-text {
        color: #B45309;
        /* Darker amber for contrast */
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
        /* FIX: Added padding (top, right, bottom, left) to prevent hover/active state clipping */
        padding: 5px 5px 15px 5px;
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
        0% {
            background-position: -468px 0;
        }

        100% {
            background-position: 468px 0;
        }
    }

    .skeleton-box {
        display: inline-block;
        position: relative;
        overflow: hidden;
        background-color: #F1F5F9;
        border-radius: 6px;
    }

    .skeleton-box::after {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        transform: translateX(-100%);
        background-image: linear-gradient(90deg,
                rgba(255, 255, 255, 0) 0,
                rgba(255, 255, 255, 0.4) 20%,
                rgba(255, 255, 255, 0.8) 60%,
                rgba(255, 255, 255, 0));
        animation: shimmer 1.5s infinite;
        content: '';
    }

    .skel-q-line-1 {
        width: 100%;
        height: 22px;
        margin-bottom: 12px;
    }

    .skel-q-line-2 {
        width: 85%;
        height: 22px;
        margin-bottom: 12px;
    }

    .skel-q-line-3 {
        width: 60%;
        height: 22px;
    }

    .skel-choice {
        width: 70px;
        height: 18px;
        margin: 2px 0;
    }
</style>

<?php $this->load->view('layout3/navbar') ?>

<div class="col-sm-12 main">
    <div class="row" style="margin-bottom: 10px; z-index: 1; display: flex; align-items: center;">
        <div class="col-xs-6 col-lg-6">
            <h3 class="exam-header-title">CFIT Sub Tes 2</h3>
        </div>
        <div class="col-xs-6 col-lg-6 text-right" style="text-align: right; margin-top: 20px;">
            <div class="timer-badge">
                Waktu: <span id="time" style="font-family: monospace; font-size: 18px;"></span>
            </div>
        </div>
    </div>

    <!-- START OF TEST INSTRUCTIONS (BOOTSTRAP 3) -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info"
                style="border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); margin-top: 15px; margin-bottom: 10px;">
                <div class="panel-heading"
                    style="background: #F59E0B !important; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                    <h3 class="panel-title" style="font-weight: 600; font-family: 'Inter', sans-serif; padding-top: 10px;"
                        id="instruction-title">
                        Petunjuk Pengerjaan – Subtes 2 
                    </h3>
                </div>
                <div class="panel-body" style="color: var(--text-dark); font-size: 15px;" id="instruction-body">
                    <ul style="margin-bottom: 0; padding-left: 20px; line-height: 1.6;">
                        <li>Pada setiap soal terdapat <strong>rangkaian gambar yang berurutan dan memiliki pola tertentu</strong>. Di bagian akhir rangkaian terdapat satu kotak kosong.</li>
                        <li>Pelajari perubahan dari satu gambar ke gambar berikutnya (bentuk, ukuran, arah, posisi, atau jumlah), lalu tentukan gambar yang <strong>paling tepat melanjutkan rangkaian</strong> tersebut.</li>
                        <li>Pilih <strong><span class="js-max-choices">2</span> jawaban (A, B, C, D, E, atau F)</strong> yang menurut Anda paling tepat. Jika Anda memilih jawaban baru saat batas sudah tercapai, <strong>pilihan yang paling lama akan otomatis diganti</strong>. Jika ragu, Anda boleh memilih satu jawaban saja. Klik pilihan yang sudah dipilih untuk membatalkannya (minimal satu jawaban tetap terpilih).</li>
                        <li>Gunakan <strong>Navigasi Soal</strong> di panel kanan untuk berpindah ke soal lain. Kotak berwarna hijau menandakan soal telah dijawab.</li>
                        <li>Jika belum yakin, tetap pilih jawaban yang menurut Anda paling mungkin, lalu lanjutkan ke soal berikutnya.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- END OF TEST INSTRUCTIONS -->

    <?php
    $id_ujian = $this->session->userdata('ses_cepat');
    $ujian = $this->db->query("SELECT * FROM tb_ujian WHERE id_ujian = 1");
    foreach ($ujian->result() as $key) {
        $end = $key->end_uji_sub2;
    }
    ?>

    <div class="col-sm-12 modern-card">
        <div class="row">

            <div class="col-md-8 col-sm-12 left-panel">

                <h3 class="question-number">Soal Nomor <span id="display-number">1</span></h3>
                <hr style="margin-top: 15px; margin-bottom: 25px; border-top: 2px solid #F1F5F9;">

                <div id="text-wrapper" style="margin-bottom: 20px;">

                </div>

                <form id="form-ujian" method="post">
                    <div style="width: 100%;">
                        <div class="question-text" id="display-pertanyaan">Memuat Soal...</div>
                    </div>

                    <div class="choice-hint">
                        Pilih <strong><span class="js-max-choices">2</span> jawaban</strong>. Memilih jawaban baru saat batas tercapai akan mengganti pilihan yang paling lama.
                        <br>
                        <span class="selected-summary">Terpilih: <span id="selected-summary-text">-</span></span>
                    </div>

                    <div class="options-container">
                        <div class="custom-radio-card">
                            <input type="checkbox" id="optionA" name="jawaban" value="A">
                            <label for="optionA" class="card-content">
                                <span class="choice-letter">a. </span>
                                <span class="choice-text" id="text-opsi-a"></span>
                            </label>
                        </div>
                        <div class="custom-radio-card">
                            <input type="checkbox" id="optionB" name="jawaban" value="B">
                            <label for="optionB" class="card-content">
                                <span class="choice-letter">b. </span>
                                <span class="choice-text" id="text-opsi-b"></span>
                            </label>
                        </div>
                        <div class="custom-radio-card">
                            <input type="checkbox" id="optionC" name="jawaban" value="C">
                            <label for="optionC" class="card-content">
                                <span class="choice-letter">c. </span>
                                <span class="choice-text" id="text-opsi-c"></span>
                            </label>
                        </div>
                        <div class="custom-radio-card">
                            <input type="checkbox" id="optionD" name="jawaban" value="D">
                            <label for="optionD" class="card-content">
                                <span class="choice-letter">d. </span>
                                <span class="choice-text" id="text-opsi-d"></span>
                            </label>
                        </div>
                        <div class="custom-radio-card">
                            <input type="checkbox" id="optionE" name="jawaban" value="E">
                            <label for="optionE" class="card-content">
                                <span class="choice-letter">e. </span>
                                <span class="choice-text" id="text-opsi-e"></span>
                            </label>
                        </div>
                      
                    </div>

                    <input type="hidden" name="id_ujian" id="id_ujian" value="<?php echo $id_ujian; ?>">
                    <input type="hidden" name="nomor_soal" id="nomor_soal" value="1">

                    <div class="row" style="margin-top: 20px;">
                        <div class="col-xs-6 text-left" style="text-align: left;">
                            <button type="button" class="btn-modern btn-modern-secondary" id="btn-prev"
                                style="display:none;">&laquo; Sebelumnya</button>
                        </div>
                        <div class="col-xs-6 text-right" style="text-align: right;">
                            <button type="button" class="btn-modern btn-modern-primary" id="btn-next">Selanjutnya
                                &raquo;</button>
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
        $(document).on('show.bs.collapse', '#question-text', function() {
            $('#btn-question-text').text('Sembunyikan teks Soal');
        });

        $(document).on('hide.bs.collapse', '#question-text', function() {
            $('#btn-question-text').text('Tampilkan teks Soal');
        });
        let id_ujian = $('#id_ujian').val();
        let currentSoal = 1;
        let totalSoal = 0;

        // ---------------------------------------------------------------
        // MULTIPLE CHOICE (FIFO)
        // ---------------------------------------------------------------
        // Maximum number of answers a user may keep selected at once.
        // The database stores two answer fields (jawaban, jawaban2), so this is 2.
        // If you raise it, add matching fields in save_answer / get_question.
        const MAX_CHOICES = 2;

        // Selection queue for the current question, ordered oldest -> newest.
        // When the queue exceeds MAX_CHOICES, the oldest entry is dropped (FIFO).
        let selectedAnswers = [];

        $('.js-max-choices').text(MAX_CHOICES);

        // Builds the ordered queue (oldest -> newest) from the saved fields.
        // Works with only jawaban, or with both jawaban and jawaban2.
        // Empty / null / invalid values are ignored.
        function parseAnswers(jawaban, jawaban2) {
            let arr = [jawaban, jawaban2];
            arr = arr
                .map(function(v) {
                    return String(v).trim().toUpperCase();
                })
                .filter(function(v) {
                    return /^[A-F]$/.test(v);
                });
            // Remove duplicates while keeping order
            arr = arr.filter(function(v, i) {
                return arr.indexOf(v) === i;
            });
            // If more than allowed, keep only the newest ones
            return arr.slice(-MAX_CHOICES);
        }

        // Sync the checkboxes + summary label with the selectedAnswers queue.
        function renderSelection() {
            $('input[name="jawaban"]').each(function() {
                $(this).prop('checked', selectedAnswers.indexOf($(this).val()) !== -1);
            });

            $('#selected-summary-text').text(
                selectedAnswers.length ?
                selectedAnswers.join(', ') + ' (' + selectedAnswers.length + '/' + MAX_CHOICES + ')' :
                '-'
            );
        }

        function updateGridItem(nomor, answered) {
            $('#grid-' + nomor).css({
                'background-color': answered ? 'var(--success-color)' : '#F1F5F9',
                'color': answered ? '#ffffff' : 'var(--text-dark)'
            });
        }

        // Sends the current selection to the server:
        //   jawaban  = oldest selected answer (the only one if a single answer is chosen)
        //   jawaban2 = newest selected answer ('' if only one answer is chosen)
        function saveAnswer() {
            const nomor = currentSoal; // capture, user may navigate before the response arrives
            const jawaban = selectedAnswers[0] || '';
            const jawaban2 = selectedAnswers[1] || '';
            const answered = selectedAnswers.length > 0;

            $.ajax({
                url: '<?php echo base_url("Pelamar/Daftar_ujian/Cfit/save_answer"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id_ujian: id_ujian,
                    nomor_soal: nomor,
                    jawaban: jawaban,
                    jawaban2: jawaban2,
                    subtes: 2
                },
                success: function(res) {
                    // Update the grid without reloading it
                    updateGridItem(nomor, answered);
                }
            });
        }

        $('input[name="jawaban"]').on('change', function() {
            const value = $(this).val();

            if (this.checked) {
                // New choice goes to the back of the queue
                selectedAnswers.push(value);

                // FIFO: if over the limit, drop the oldest selection(s)
                while (selectedAnswers.length > MAX_CHOICES) {
                    selectedAnswers.shift();
                }
            } else {
                // save_answer ignores an empty jawaban, so the last remaining
                // choice can't be cleared (same as the old single-answer behavior).
                if (selectedAnswers.length <= 1) {
                    renderSelection(); // re-check it, nothing to save
                    return;
                }

                // Unchecking removes only that choice
                selectedAnswers = selectedAnswers.filter(function(v) {
                    return v !== value;
                });
            }

            renderSelection();
            saveAnswer();
        });
        // ---------------------------------------------------------------


        loadGrid(function() {
            loadQuestion(1);
        });


        function loadGrid(callback = null) {
            $.ajax({
                url: '<?php echo base_url("Pelamar/Daftar_ujian/Cfit/get_grid"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id_ujian: id_ujian,
                    subtes: 2
                },
                success: function(res) {
                    totalSoal = parseInt(res.total);

                    let html = '';
                    for (let i = 1; i <= totalSoal; i++) {
                        let isAnswered = res.dijawab.includes(i.toString()) || res.dijawab.includes(i);
                        // Using modern colors directly in JS
                        let bgClass = isAnswered ? 'var(--success-color)' : '#F1F5F9';
                        let textClass = isAnswered ? '#ffffff' : 'var(--text-dark)';

                        html += `<div id="grid-${i}" class="grid-item" 
                                  style="background-color: ${bgClass}; color: ${textClass};"
                                  onclick="loadQuestion(${i})">
                                  ${i}
                             </div>`;
                    }
                    $('#question-grid').html(html);

                    if (callback) callback();
                }
            });
        }


        window.loadQuestion = function(nomor) {
            currentSoal = parseInt(nomor);
            const requestedSoal = currentSoal; // used to ignore stale responses
            $('#nomor_soal').val(currentSoal);
            $("#question-grid .selected").removeClass('selected');
            $("#question-grid #grid-" + currentSoal).addClass('selected');
            $('#display-number').html(currentSoal); // Updated purely number part
            $('#text-wrapper').empty()

            // --- SKELETON LOADING ---
            let skeletonSoal = `
                <div class="skeleton-box skel-q-line-1"></div>
                <div class="skeleton-box skel-q-line-2"></div>
                <div class="skeleton-box skel-q-line-3"></div>
            `;
            let skeletonOpsi = `<div class="skeleton-box skel-choice"></div>`;

            $('#display-pertanyaan').html(skeletonSoal);
            $('#text-opsi-a, #text-opsi-b, #text-opsi-c, #text-opsi-d, #text-opsi-e, #text-opsi-f').html(skeletonOpsi);
            // --- SKELETON LOADING ---

            // Reset selection (checkboxes + FIFO queue)
            selectedAnswers = [];
            renderSelection();

            // Update Button States based on current question
            if (currentSoal === 1) {
                $('#btn-prev').hide();
            } else {
                $('#btn-prev').show();
            }

            if (currentSoal === totalSoal) {
                // If it's the last question, change the Next button to a Finish button
                $('#btn-next').removeClass('btn-modern-primary').addClass('btn-modern-success').html('Selesai &#10003;');
            } else {
                // Otherwise, keep it as Next
                $('#btn-next').removeClass('btn-modern-success').addClass('btn-modern-primary').html('Selanjutnya &raquo;');
            }

            // Fetch Data via AJAX
            $.ajax({
                url: '<?php echo base_url("Pelamar/Daftar_ujian/Cfit/get_question"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id_ujian: id_ujian,
                    nomor_soal: currentSoal,
                    subtes: 2

                },
                success: function(res) {
                    // User already moved on to another question; ignore this response
                    if (requestedSoal !== currentSoal) return;

                    $('#display-pertanyaan').html(res.soal.includes(".png") ? `
                            <img src="<?= base_url('upload/bank_soal/cfit/'); ?>${res.soal}" alt="" style="height: 100px;">
                        ` : res.soal);
                    $('#text-opsi-a').html(res.opsi_a.includes(".png") ?
                        ` <img src="<?= base_url('upload/bank_soal/cfit/'); ?>/${res.opsi_a}" alt="" style="height: 70px; width: 70px;">
                    ` : res.opsi_a);
                    $('#text-opsi-b').html(res.opsi_b.includes(".png") ?
                        ` <img src="<?= base_url('upload/bank_soal/cfit/'); ?>/${res.opsi_b}" alt="" style="height: 70px; width: 70px;">
                    ` : res.opsi_b);
                    $('#text-opsi-c').html(res.opsi_c.includes(".png") ?
                        ` <img src="<?= base_url('upload/bank_soal/cfit/'); ?>/${res.opsi_c}" alt="" style="height: 70px; width: 70px;">
                    ` : res.opsi_c);
                    $('#text-opsi-d').html(res.opsi_d.includes(".png") ?
                        ` <img src="<?= base_url('upload/bank_soal/cfit/'); ?>/${res.opsi_d}" alt="" style="height: 70px; width: 70px;">
                    ` : res.opsi_d);
                    $('#text-opsi-e').html(res.opsi_e.includes(".png") ?
                        ` <img src="<?= base_url('upload/bank_soal/cfit/'); ?>/${res.opsi_e}" alt="" style="height: 70px; width: 70px;">
                    ` : res.opsi_e);
                    $('#text-opsi-f').html(res.opsi_f.includes(".png") ?
                        ` <img src="<?= base_url('upload/bank_soal/cfit/'); ?>/${res.opsi_f}" alt="" style="height: 70px; width: 70px;">
                    ` : res.opsi_f);


                    // Restore saved answers: jawaban = oldest, jawaban2 = newest (optional),
                    // so FIFO order survives a reload. Works with only jawaban too.
                    selectedAnswers = parseAnswers(res.jawaban, res.jawaban2);
                    renderSelection();

                    if (window.MathJax) {
                        MathJax.typesetPromise().then(() => {});
                    }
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
                // Move to next question
                loadQuestion(currentSoal + 1);
            } else if (currentSoal === totalSoal) {
                // Trigger Finish Exam if it's the last question
                let konfirmasi = confirm("Apakah Anda yakin ingin menyelesaikan ujian ini?");
                if (konfirmasi) {
                    window.location.href = '<?php echo base_url("Pelamar/Daftar_ujian/Cfit/latihan_subtes3"); ?>';
                }
            }
        });


        var countDownDate = new Date("<?php echo $end ?>").getTime();

        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = countDownDate - now;

            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Added monospace font style in HTML to prevent jittering numbers
            document.getElementById("time").innerHTML = minutes + " : " + (seconds < 10 ? "0" : "") + seconds;

            if (distance < 0) {
                clearInterval(x);
                alert('Waktu Ujian CFIT Telah Berakhir, Semua Jawaban Telah Terekam');
                window.location.href = '<?php echo base_url("Pelamar/Daftar_ujian/Cfit/latihan_subtes3"); ?>';
            }
        }, 1000);

    });
</script>