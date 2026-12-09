<?php $this->load->view('layout3/header2') ?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    :root {
        --primary-color: #c27c03; /* Modern Amber */
        --primary-light: #FEF3C7;
        --success-color: #10B981; /* Modern Emerald Green */
        --danger-color: #DC2626;
        --danger-light: #FEF2F2;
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

    /* Instruction box */
    .disc-instruction {
        background-color: var(--danger-light);
        border: 1px solid #FECACA;
        border-left: 5px solid var(--danger-color);
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 18px;
    }

    .disc-instruction-title {
        margin: 0 0 8px 0;
        font-size: 16px;
        font-weight: 700;
        color: #991B1B;
    }

    .disc-instruction ul {
        margin: 0;
        padding-left: 20px;
        color: var(--text-dark);
        font-size: 14.5px;
        line-height: 1.6;
        font-weight: 500;
    }

    .disc-warning {
        color: var(--danger-color);
        font-weight: 600;
        font-size: 14px;
        line-height: 1.5;
        margin-bottom: 14px;
    }

    /* Inline notice shown when M/L get adjusted automatically */
    .disc-notice {
        display: none;
        background-color: var(--primary-light);
        color: #92400E;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 14px;
    }

    /* M / L answer table */
    .disc-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border: 2px solid var(--border-color);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .disc-table th {
        background-color: #F8FAFC;
        color: var(--text-dark);
        font-weight: 700;
        font-size: 14px;
        padding: 12px 14px;
        border-bottom: 2px solid var(--border-color);
        text-align: left;
    }

    .disc-table td {
        padding: 14px;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
        color: var(--text-dark);
        font-size: 15.5px;
        font-weight: 500;
        line-height: 1.5;
        transition: background-color 0.2s;
    }

    .disc-table tr:last-child td {
        border-bottom: none;
    }

    .disc-table .col-ml {
        width: 64px;
        text-align: center;
        border-right: 1px solid var(--border-color);
    }

    .disc-table th.col-ml {
        text-align: center;
    }

    .disc-table input[type="radio"] {
        width: 20px;
        height: 20px;
        margin: 0;
        cursor: pointer;
        accent-color: var(--primary-color);
    }

    .disc-table input[type="radio"]:disabled {
        cursor: not-allowed;
        opacity: 0.5;
    }

    /* Highlight the rows picked as M (most) and L (least) */
    .disc-table tr.is-m td { background-color: var(--primary-light); }
    .disc-table tr.is-l td { background-color: #F1F5F9; }

    .disc-table tr.is-m .stmt-text { color: #B45309; font-weight: 600; }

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
        grid-template-columns: repeat(6, 1fr);
        gap: 10px;
        max-height: 500px;
        overflow-y: auto;
        /* Room for the hover scale (1.05) and the selected ring, so nothing overflows and triggers a scrollbar */
        padding: 4px 8px 4px 4px;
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
        width: 70%;
        height: 16px;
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

    @media (prefers-reduced-motion: reduce) {
        .skeleton-box::after { animation: none; }
        .disc-table td, .grid-item { transition: none; }
    }
</style>

<?php $this->load->view('layout3/navbar') ?>

<div class="col-sm-12 main">
    <div class="row" style="margin-bottom: 10px; z-index: 1; display: flex; align-items: center;">
        <div class="col-xs-6 col-lg-6">
            <h3 class="exam-header-title">Tes Tipe Kepribadian</h3>
        </div>
        <div class="col-xs-6 col-lg-6 text-right" style="text-align: right; margin-top: 20px;">
            <div class="timer-badge">
                Waktu: <span id="time" style="font-family: monospace; font-size: 18px;"></span>
            </div>
        </div>
    </div>

    <?php
    $id_ujian   = 1;
    $waktu_akhir = null;
    // NOTE: confirm the table and WHERE column name for the DISC exam (tb_ujian_disc / id_ujian_disc)
    $ujian = $this->db->query("SELECT * FROM tb_ujian_disc WHERE id_ujian_disc = 1");
    foreach ($ujian->result() as $key) {
        $waktu_akhir = $key->waktu_akhir;
    }
    ?>

    <div class="col-sm-12 modern-card">
        <div class="row">

            <div class="col-md-8 col-sm-12 left-panel">
                <h3 class="question-number">Soal Nomor <span id="display-number">1</span></h3>
                <hr style="margin-top: 15px; margin-bottom: 25px; border-top: 2px solid #F1F5F9;">

                <div class="disc-instruction">
                    <h4 class="disc-instruction-title">Instruksi Tes</h4>
                    <ul>
                        <li>Pilihlah 1 pernyataan yang <u><em>paling sesuai</em></u> dengan diri Anda saat ini (<strong>M</strong>).</li>
                        <li>Pilihlah 1 pernyataan yang <u><em>paling tidak sesuai</em></u> dengan diri Anda saat ini (<strong>L</strong>).</li>
                        <li>Dalam 1 nomor akan ada 2 jawaban (1 jawaban kolom M dan 1 jawaban kolom L).</li>
                        <li>Dalam satu nomor soal, jawaban M dan L tidak boleh berada pada pernyataan yang sama.</li>
                    </ul>
                </div>

                <div class="disc-warning">
                    *Pastikan jawaban kolom M dan L berada pada pernyataan yang berbeda. Kedua jawaban wajib diisi agar tersimpan.
                </div>

                <div class="disc-notice" id="disc-notice" role="status"></div>

                <form id="form-ujian" method="post" onsubmit="return false;">
                    <table class="disc-table">
                        <thead>
                            <tr>
                                <th class="col-ml">M</th>
                                <th class="col-ml">L</th>
                                <th>Pernyataan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                <tr id="row-<?php echo $i; ?>">
                                    <td class="col-ml">
                                        <input type="radio" name="jawaban_m" id="m<?php echo $i; ?>" value="<?php echo $i; ?>" aria-label="Paling sesuai: pernyataan <?php echo $i; ?>">
                                    </td>
                                    <td class="col-ml">
                                        <input type="radio" name="jawaban_l" id="l<?php echo $i; ?>" value="<?php echo $i; ?>" aria-label="Paling tidak sesuai: pernyataan <?php echo $i; ?>">
                                    </td>
                                    <td><span class="stmt-text" id="text-pernyataan-<?php echo $i; ?>"></span></td>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>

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

            <div class="col-md-4 col-sm-12" style="padding-left: 20px;">
                <div class="grid-title">Navigasi Soal</div>
                <div id="question-grid" class="grid-container"></div>
            </div>

        </div>
    </div>
</div>

<?php $this->load->view('layout3/footer') ?>

<script type="text/javascript">
    $(document).ready(function() {

        const URL_GRID     = '<?php echo base_url("Pelamar/Daftar_ujian/disc/get_grid"); ?>';
        const URL_QUESTION = '<?php echo base_url("Pelamar/Daftar_ujian/disc/get_question"); ?>';
        const URL_SAVE     = '<?php echo base_url("Pelamar/Daftar_ujian/disc/save_answer"); ?>';
        const URL_FINISH   = '<?php echo base_url("Pelamar/Pelamar/testulispsikotes/"); ?>';

        const JML_PERNYATAAN = 4;

        let id_ujian = $('#id_ujian').val();
        let currentSoal = 1;
        let totalSoal = 0;
        let answered = new Set();

        // Current selection for the question on screen: 1..4 (statement number) or null
        let pilihan = { m: null, l: null };

        const colorDone = {
            'background-color': 'var(--success-color)',
            'color': '#ffffff'
        };

        loadGrid(function() {
            loadQuestion(1);
        });

        // ---------- Helpers ----------

        function showNotice(text) {
            if (!text) {
                $('#disc-notice').hide().text('');
                return;
            }
            $('#disc-notice').text(text).show();
        }

        // Paint radios + row highlights from the `pilihan` state
        function renderPilihan() {
            $('input[name="jawaban_m"]').prop('checked', false);
            $('input[name="jawaban_l"]').prop('checked', false);
            $('.disc-table tbody tr').removeClass('is-m is-l');

            if (pilihan.m !== null) {
                $('#m' + pilihan.m).prop('checked', true);
                $('#row-' + pilihan.m).addClass('is-m');
            }
            if (pilihan.l !== null) {
                $('#l' + pilihan.l).prop('checked', true);
                $('#row-' + pilihan.l).addClass('is-l');
            }
        }

        function setRadiosDisabled(state) {
            $('input[name="jawaban_m"], input[name="jawaban_l"]').prop('disabled', state);
        }

        function pilihanLengkap() {
            return pilihan.m !== null && pilihan.l !== null;
        }

        // Exactly one of M / L picked = answer is incomplete and was not saved
        function pilihanSetengah() {
            return (pilihan.m === null) !== (pilihan.l === null);
        }

        function bolehPindah() {
            if (!pilihanSetengah()) return true;
            return confirm('Jawaban nomor ' + currentSoal + ' belum lengkap (kolom M dan L harus sama-sama diisi) dan belum tersimpan. Lanjutkan tanpa menyimpan?');
        }

        // ---------- Grid ----------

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

        // ---------- Load a question ----------

        window.loadQuestion = function(nomor) {
            const target = parseInt(nomor);

            // Warn before leaving a half-filled question (not needed on first load / same number)
            if (target !== currentSoal && !bolehPindah()) return;

            currentSoal = target;
            $('#nomor_soal').val(target);
            $("#question-grid .selected").removeClass('selected');
            $("#question-grid #grid-" + target).addClass('selected');
            $('#display-number').text(target);
            showNotice('');

            // --- SKELETON LOADING (all statements) ---
            const skeleton = '<span class="skeleton-box"></span>';
            for (let i = 1; i <= JML_PERNYATAAN; i++) {
                $('#text-pernyataan-' + i).html(skeleton);
            }

            // Reset selection and lock the radios until the question has loaded
            pilihan = { m: null, l: null };
            renderPilihan();
            setRadiosDisabled(true);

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
                        $('#text-pernyataan-1').text(res.message || 'Soal tidak ditemukan.');
                        for (let i = 2; i <= JML_PERNYATAAN; i++) {
                            $('#text-pernyataan-' + i).text('');
                        }
                        return;
                    }

                    for (let i = 1; i <= JML_PERNYATAAN; i++) {
                        $('#text-pernyataan-' + i).text(res.pernyataan[i - 1] || '');
                    }

                    // Restore the saved answer, if any
                    if (res.jawaban_m && res.jawaban_l) {
                        pilihan = { m: parseInt(res.jawaban_m), l: parseInt(res.jawaban_l) };
                        renderPilihan();
                    }

                    setRadiosDisabled(false);
                },
                error: function() {
                    if (target !== currentSoal) return;
                    $('#text-pernyataan-1').text('Gagal memuat soal. Klik nomor soal ini lagi untuk mencoba kembali.');
                    for (let i = 2; i <= JML_PERNYATAAN; i++) {
                        $('#text-pernyataan-' + i).text('');
                    }
                }
            });
        };

        // ---------- Navigation buttons ----------

        $('#btn-prev').click(function() {
            if (currentSoal > 1) {
                loadQuestion(currentSoal - 1);
            }
        });

        $('#btn-next').click(function() {
            if (currentSoal < totalSoal) {
                loadQuestion(currentSoal + 1);
            } else if (currentSoal === totalSoal) {
                if (!bolehPindah()) return;

                const belum = totalSoal - answered.size;
                const pesan = belum > 0 ?
                    "Masih ada " + belum + " soal yang belum dijawab. Yakin ingin menyelesaikan tes ini?" :
                    "Apakah Anda yakin ingin menyelesaikan tes ini?";

                if (confirm(pesan)) {
                    window.location.href = URL_FINISH;
                }
            }
        });

        // ---------- Answering ----------

        $('input[name="jawaban_m"], input[name="jawaban_l"]').on('change', function() {
            const kolom = (this.name === 'jawaban_m') ? 'm' : 'l';
            const lain  = (kolom === 'm') ? 'l' : 'm';
            const nilai = parseInt($(this).val());
            const sebelumnya = pilihan[kolom];

            showNotice('');

            // M and L can't sit on the same statement
            if (pilihan[lain] === nilai) {
                if (sebelumnya !== null) {
                    // Both columns were filled: swap, so the answer stays complete
                    pilihan[lain] = sebelumnya;
                    showNotice('M dan L tidak boleh pada pernyataan yang sama, jadi pilihan M dan L ditukar.');
                } else {
                    // The other column had a pick, this one was empty: drop the conflicting pick
                    pilihan[lain] = null;
                    showNotice('M dan L tidak boleh pada pernyataan yang sama. Pilih ulang kolom ' + lain.toUpperCase() + '.');
                }
            }

            pilihan[kolom] = nilai;
            renderPilihan();

            if (pilihanLengkap()) {
                simpanJawaban();
            }
        });

        function simpanJawaban() {
            const soalDijawab = currentSoal;

            $.ajax({
                url: URL_SAVE,
                type: 'POST',
                dataType: 'json',
                data: {
                    id_ujian: id_ujian,
                    nomor_soal: soalDijawab,
                    jawaban_m: pilihan.m,
                    jawaban_l: pilihan.l
                },
                success: function(res) {
                    if (!res.status) {
                        alert(res.message || 'Jawaban belum tersimpan. Silakan pilih ulang.');
                        return;
                    }
                    answered.add(soalDijawab);
                    $('#grid-' + soalDijawab).css(colorDone);
                },
                error: function() {
                    alert('Jawaban belum tersimpan. Periksa koneksi Anda lalu pilih ulang.');
                }
            });
        }

        // ---- Timer ----
        var countDownDate = new Date("<?php echo $waktu_akhir ?>").getTime();

        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = countDownDate - now;

            if (isNaN(distance)) {
                clearInterval(x);
                document.getElementById("time").innerHTML = "-";
                return;
            }

            var minutes = Math.floor(distance / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Added monospace font style in HTML to prevent jittering numbers
            document.getElementById("time").innerHTML = minutes + " : " + (seconds < 10 ? "0" : "") + seconds;

            if (distance < 0) {
                clearInterval(x);
                alert('Waktu Tes DISC Telah Berakhir, Semua Jawaban Telah Terekam');
                window.location.href = '<?php echo base_url("Pelamar/Pelamar/testulispsikotes/" . $id_ujian); ?>';
            }
        }, 1000);
    });
</script>