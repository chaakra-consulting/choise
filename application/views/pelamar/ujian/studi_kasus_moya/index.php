<?php $this->load->view('layout3/header2') ?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    :root {
        --primary-color: #F59E0B;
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
        padding-right: 30px;
    }

    .right-panel {
        padding-left: 30px;
    }

    @media (max-width: 991px) {
        .left-panel {
            border-right: none;
            border-bottom: 1px solid var(--border-color);
            padding-right: 15px;
            margin-bottom: 30px;
            padding-bottom: 20px;
        }

        .right-panel {
            padding-left: 15px;
        }
    }

    .section-title {
        font-weight: 700;
        font-size: 18px;
        color: var(--text-dark);
        margin: 0;
    }

    .section-divider {
        margin-top: 15px;
        margin-bottom: 20px;
        border-top: 2px solid #F1F5F9;
    }

    /* ===== Case study (rich text) ===== */
    .case-study {
        color: var(--text-dark);
        font-size: 15px;
        line-height: 1.75;
    }

    .case-study p {
        text-align: justify;
        margin-bottom: 14px;
    }

    .case-study ol {
        padding-left: 22px;
    }

    .case-study>ol>li {
        margin-bottom: 14px;
    }

    .case-study ol ol {
        margin-top: 6px;
        list-style-type: lower-alpha;
    }

    .case-study ol ol li {
        margin-bottom: 4px;
    }

    @media (min-width: 992px) {
        .case-study {
            max-height: 75vh;
            overflow-y: auto;
            padding-right: 15px;
        }
    }

    /* ===== Questions & answers ===== */
    .question-block {
        margin-bottom: 28px;
    }

    .question-label {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
        line-height: 1.5;
        margin-bottom: 10px;
    }

    .answer-box {
        width: 100%;
        min-height: 220px;
        padding: 12px 14px;
        border: 2px solid var(--border-color);
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        line-height: 1.6;
        color: var(--text-dark);
        resize: vertical;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .answer-box:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px var(--primary-light);
    }

    .answer-meta {
        font-size: 12px;
        color: var(--text-muted);
        text-align: right;
        margin-top: 4px;
    }

    #save-status {
        font-size: 13px;
        color: var(--text-muted);
        margin-right: 12px;
    }

    .btn-modern {
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.2s ease;
        border: none;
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

    .btn-modern-success:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }
</style>

<?php $this->load->view('layout3/navbar') ?>

<?php
$id_ujian = $this->session->userdata('ses_cepat');
$ujian = $this->db->query("SELECT * FROM tb_ujian_studi_kasus_moya WHERE id_ujian_studi_kasus_moya  = 1");
foreach ($ujian->result() as $key) {
    $end = $key->waktu_akhir;
}

// Jawaban yang sudah tersimpan (dikirim dari controller)
$jawaban_1 = isset($jawaban[1]) ? $jawaban[1] : '';
$jawaban_2 = isset($jawaban[2]) ? $jawaban[2] : '';
?>

<div class="col-sm-12 main">
    <div class="row" style="margin-bottom: 10px; z-index: 1; display: flex; align-items: center;">
        <div class="col-xs-6 col-lg-6">
            <h3 class="exam-header-title">Tes PAPs UGM</h3>
        </div>
        <div class="col-xs-6 col-lg-6 text-right" style="text-align: right; margin-top: 20px;">
            <div class="timer-badge">
                Waktu: <span id="time" style="font-family: monospace; font-size: 18px;"></span>
            </div>
        </div>
    </div>

    <!-- INSTRUCTIONS -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info"
                style="border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); margin-top: 15px; margin-bottom: 10px;">
                <div class="panel-heading"
                    style="background: #F59E0B !important; border-top-left-radius: 8px; border-top-right-radius: 8px; ">
                    <h3 class="panel-title" style="font-weight: 600; font-family: 'Inter', sans-serif; margin-top: 10px;">
                        Petunjuk Pengerjaan
                    </h3>
                </div>
                <div class="panel-body" style="color: var(--text-dark); font-size: 15px;">
                    <ul style="margin-bottom: 0; padding-left: 20px; line-height: 1.6;">
                        <li>Baca studi kasus pada panel kiri dengan seksama.</li>
                        <li>Jawab <strong>kedua pertanyaan</strong> pada kolom jawaban di sebelah kanan.</li>
                        <li>Jawaban tersimpan otomatis setiap 1 menit. Klik <strong>Kumpulkan Jawaban</strong> setelah selesai.</li>
                        <li>Saat waktu habis, jawaban yang sudah Anda tulis akan terekam secara otomatis.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-12 modern-card">
        <div class="row">

            <!-- CASE STUDY -->
            <div class="col-md-7 col-sm-12 left-panel">
                <h3 class="section-title">Studi Kasus: PT Mesi</h3>
                <hr class="section-divider">

                <div class="case-study">
                    <p>
                        PT Mesi adalah sebuah perusahaan yang bergerak di bidang industri
                        <em>Food and Beverage</em> yang mengandalkan bahan baku air. Komposisi pemegang
                        sahamnya terdiri dari 99% dimiliki Induk Perusahaan dan 1% yang dimiliki Koperasi
                        Karyawan. Umur perusahaan tersebut relatif panjang, lebih dari 100 tahun (&gt;1 abad).
                        Usia perusahaan yang relatif panjang tentu diikuti dengan pengalaman yang lebih banyak
                        dibandingkan dengan perusahaan pesaing. Namun demikian, ternyata keunggulan tersebut
                        berbanding terbalik dengan kinerja perusahaan yang rendah dilihat dari aspek keuangan,
                        aspek operasional bisnis serta aspek administrasi dan sumber daya manusia. Hal tersebut
                        ditunjukkan dengan beberapa indikator sebagai berikut:
                    </p>

                    <ol>
                        <li>
                            <strong>Aspek Keuangan</strong>
                            <ol>
                                <li>Tingkat pertumbuhan laba relatif kecil (<em>side ways</em>)</li>
                                <li><em>Cash Ratio</em> kecil</li>
                                <li>Modal kerja terbatas</li>
                                <li>Pengendalian arus kas masih rendah</li>
                                <li>Pembayaran pesangon ex-karyawan belum terselesaikan</li>
                                <li>Pencatatan transaksi keuangan belum dilakukan sesuai standar akuntansi keuangan yang benar</li>
                                <li>Pengendalian keuangan antara unit usaha dan pusat bisnis belum terintegrasi</li>
                            </ol>
                        </li>
                        <li>
                            <strong>Aspek Operasional Bisnis</strong>
                            <ol>
                                <li>Tingkat pertumbuhan omset penjualan masih rendah (<em>side ways</em>)</li>
                                <li>Kinerja tim penjualan dan pemasaran belum optimal</li>
                                <li>Segmen <em>captive market</em> belum tergarap secara optimal dan <em>free market</em> masih kalah bersaing</li>
                                <li>Inovasi produk yang rendah</li>
                                <li>Pengendalian persediaan masih belum optimal, ketersediaan stok barang sering kosong, mis. sering terjadi botol dan tutup botol air mineral</li>
                                <li>Jumlah vendor terbatas, sistem pembayaran vendor belum fleksibel</li>
                                <li>Banyak keluhan pelanggan karena pengiriman pesanan terlambat dan produk tidak tersedia</li>
                                <li>Kapasitas produksi belum mampu memenuhi jumlah pesanan pelanggan</li>
                                <li>Beberapa unit usaha perusahaan berhenti operasional dan unit usaha lainnya produktivitasnya relatif rendah</li>
                            </ol>
                        </li>
                        <li>
                            <strong>Aspek Administrasi dan Sumber Daya Manusia</strong>
                            <ol>
                                <li>Struktur organisasi belum mengakomodir beberapa jabatan yang ada di dalam Perusahaan</li>
                                <li>Penempatan karyawan belum berbasis pada kompetensi yang dimiliki</li>
                                <li>Banyak karyawan yang berstatus sebagai karyawan tetap</li>
                                <li>Beberapa karyawan memakai fasilitas Perusahaan untuk kepentingan pribadi</li>
                                <li>Mekanisme pemberhentian karyawan belum sesuai mekanisme yang standar</li>
                                <li>Pemberian upah beberapa karyawan masih di bawah standar UMR/UMK</li>
                                <li>Beberapa produk perusahaan memiliki izin yang kadaluwarsa</li>
                            </ol>
                        </li>
                    </ol>
                </div>
            </div>

            <!-- QUESTIONS -->
            <div class="col-md-5 col-sm-12 right-panel">
                <h3 class="section-title">Pertanyaan</h3>
                <hr class="section-divider">

                <form id="form-ujian" method="post" novalidate>
                    <input type="hidden" id="csrf-token"
                        name="<?php echo $this->security->get_csrf_token_name(); ?>"
                        value="<?php echo $this->security->get_csrf_hash(); ?>">

                    <div class="question-block">
                        <div class="question-label">
                            1. Jika Saudara sebagai Direktur PT Mesi, rencana aksi apa yang dilakukan
                            menghadapi permasalahan tersebut?
                            (<strong>Rencana Aksi harus terukur</strong>)
                        </div>
                        <textarea class="answer-box" id="jawaban_1" name="jawaban_1" maxlength="10000"
                            placeholder="Tulis jawaban Anda di sini..."><?php echo html_escape($jawaban_1); ?></textarea>
                        <div class="answer-meta"><span id="count-1">0</span> / 10.000 karakter</div>
                    </div>

                    <div class="question-block">
                        <div class="question-label">
                            2. Apa langkah-langkah antisipatif untuk memitigasi risiko agar masalah tersebut
                            tidak terulang lagi di masa yang akan datang?
                        </div>
                        <textarea class="answer-box" id="jawaban_2" name="jawaban_2" maxlength="10000"
                            placeholder="Tulis jawaban Anda di sini..."><?php echo html_escape($jawaban_2); ?></textarea>
                        <div class="answer-meta"><span id="count-2">0</span> / 10.000 karakter</div>
                    </div>

                    <div style="text-align: right;">
                        <span id="save-status"></span>
                        <button type="submit" class="btn-modern btn-modern-success" id="btn-submit">Kumpulkan Jawaban</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<?php $this->load->view('layout3/footer') ?>

<script type="text/javascript">
    $(document).ready(function() {

        var saveUrl = '<?php echo site_url("Pelamar/Daftar_ujian/Studi_kasus_moya/save_answer"); ?>';
        var redirectUrl = '<?php echo base_url("Pelamar/Pelamar/testulispsikotes/" . $id_ujian); ?>';
        var dirty = false;
        var saving = false;

        function updateCount() {
            $('.answer-box').each(function() {
                $('#count-' + this.id.split('_')[1]).text(this.value.length);
            });
        }
        updateCount();

        $('.answer-box').on('input', function() {
            dirty = true;
            updateCount();
        });

        var errMsg = 'Gagal menyimpan jawaban. Periksa koneksi internet Anda.';

        // Kirim jawaban ke save_answer: satu request per soal (insert / update di server)
        function simpan() {
            saving = true;
            var reqs = [];

            $.each([1, 2], function(i, no) {
                var val = $.trim($('#jawaban_' + no).val());
                if (val === '') return; // save_answer mengabaikan jawaban kosong

                reqs.push(
                    $.ajax({
                        url: saveUrl,
                        type: 'POST',
                        dataType: 'json',
                        data: $('#csrf-token').serialize() + '&' + $.param({
                            nomor_soal: no,
                            jawaban: val
                        })
                    }).then(function(res) {
                        return (res && res.status) ? res : $.Deferred().reject();
                    })
                );
            });

            return $.when.apply($, reqs)
                .done(function() {
                    dirty = false;
                    $('#save-status').text('Tersimpan pukul ' + new Date().toLocaleTimeString('id-ID'));
                })
                .fail(function() {
                    $('#save-status').text(errMsg);
                })
                .always(function() {
                    saving = false;
                });
        }

        // Simpan otomatis setiap 1 menit bila ada perubahan
        var autosave = setInterval(function() {
            if (dirty && !saving) simpan();
        }, 60000);

        // Tombol kumpulkan
        $('#form-ujian').on('submit', function(e) {
            e.preventDefault();

            if ($.trim($('#jawaban_1').val()) === '' || $.trim($('#jawaban_2').val()) === '') {
                alert('Mohon isi jawaban untuk kedua pertanyaan terlebih dahulu.');
                return;
            }
            if (!confirm('Yakin ingin mengumpulkan jawaban sekarang?')) return;

            var $btn = $('#btn-submit').prop('disabled', true).text('Menyimpan...');
            simpan()
                .done(function() {
                    window.location.href = redirectUrl;
                })
                .fail(function() {
                    alert(errMsg);
                    $btn.prop('disabled', false).text('Kumpulkan Jawaban');
                });
        });

        // Timer
        var countDownDate = new Date("<?php echo $end ?>").getTime();

        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = countDownDate - now;

            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("time").innerHTML = minutes + " : " + (seconds < 10 ? "0" : "") + seconds;

            if (distance < 0) {
                clearInterval(x);
                clearInterval(autosave);
                // Rekam jawaban terakhir sebelum pindah halaman
                simpan().always(function() {
                    alert('Waktu Ujian Studi Kasus Telah Berakhir, Semua Jawaban Telah Terekam');
                    window.location.href = redirectUrl;
                });
            }
        }, 1000);

    });
</script>