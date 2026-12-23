<?php $this->load->view('layout3/header') ?>

<?php $this->load->view('layout3/navbar') ?>
<?php $this->load->view('layout3/sidebar') ?>

<?php
date_default_timezone_set("Asia/Jakarta");

$db          = $this->db;
$id_pelamar  = $this->session->userdata('ses_id');
$id_lowongan = $this->session->userdata('sesIdLowongan');
$tb_apply    = $db->query("SELECT * FROM tb_apply WHERE id_pelamar=$id_pelamar AND id_lowongan=$id_lowongan")->result();
$tb_lowongan = $db->query("SELECT * FROM tb_lowongan WHERE id_lowongan=$id_lowongan")->result();

// Syarat umum agar daftar ujian tampil (sama seperti kondisi di setiap blok sebelumnya)
$boleh_ujian = !empty($tb_lowongan) && !empty($tb_apply)
    && $tb_lowongan[0]->status == "tersedia"
    && $tb_apply[0]->status_lamaran == 'Diterima'
    && $tb_apply[0]->status_ujian == 'aktif';

/* ------------------------------------------------------------------
 * 1. KUMPULKAN SEMUA UJIAN KE DALAM SATU ARRAY $rows
 * ------------------------------------------------------------------ */
$rows = array();

/**
 * $list    : array hasil query / dari controller
 * $f_mulai : nama kolom waktu buka   (waktu_mulai / waktu_dimulai)
 * $f_akhir : nama kolom waktu tutup  (waktu_akhir / waktu_berakhir)
 * $path    : path controller
 * $kolom   : nama kolom id ujian untuk URL -> base_url($path/$id_pelamar/$id)
 *            kalau null, URL dipakai apa adanya: base_url($path)
 */
$tambah = function ($list, $f_mulai, $f_akhir, $path, $kolom = null) use (&$rows, $boleh_ujian, $id_pelamar) {
    if (!$boleh_ujian || empty($list)) {
        return;
    }
    foreach ($list as $item) {
        if ($item['status'] != "aktif") {
            continue;
        }
        $rows[] = array(
            'idx'   => count($rows), // urutan asli, dipakai sebagai tie-breaker
            'nama'  => $item['nama_ujian'],
            'mulai' => strtotime($item[$f_mulai]),
            'akhir' => strtotime($item[$f_akhir]),
            'url'   => ($kolom === null)
                ? base_url($path)
                : base_url($path . '/' . $id_pelamar . '/' . $item[$kolom]),
        );
    }
};

$tabel = function ($nama_tabel) use ($db) {
    return $db->query("SELECT * FROM $nama_tabel")->result_array();
};

// --- CFIT
// $tambah($array, 'waktu_dimulai', 'waktu_berakhir', 'Pelamar/Pelamar/cfit', 'id_ujian');
$tambah($array, 'waktu_dimulai', 'waktu_berakhir', 'Pelamar/Daftar_ujian/Cfit');
$tambah($tabel('tb_ujian_cfit_2a'), 'waktu_dimulai', 'waktu_berakhir', 'Pelamar/Pelamar/cfit_2a', 'id_ujian');

// --- IST (ada mode "khusus" yang memakai jadwal dari tabel tb_ujian_ist)
$cek_khusus = $db->query("SELECT * FROM tb_ujian_ist")->result();
$ist_khusus = !empty($cek_khusus) && $cek_khusus[0]->khusus == 'aktif';
if ($boleh_ujian) {
    foreach ($ist as $key_ist) {
        if ($key_ist['status'] != "aktif") {
            continue;
        }
        $rows[] = array(
            'idx'       => count($rows),
            'nama'      => $key_ist['nama_ujian'],
            'mulai'     => strtotime($ist_khusus ? $cek_khusus[0]->start_lat_sub5 : $key_ist['waktu_dimulai']),
            'akhir'     => strtotime($ist_khusus ? $cek_khusus[0]->end_uji_sub6   : $key_ist['waktu_berakhir']),
            'url'       => $ist_khusus
                ? base_url('Pelamar/Ujian/latihan_ist5_2/')
                : base_url('Pelamar/Pelamar/ist/' . $id_pelamar . '/' . $key_ist['id_ujian']),
            'ses_ujian' => $ist_khusus ? $key_ist['id_ujian'] : null,
        );
    }
}

// --- Tes lain dari controller
$tambah($tiki_d, 'waktu_mulai', 'waktu_akhir', 'Pelamar/Daftar_ujian/Tiki_d/');
$tambah($papi,   'waktu_mulai', 'waktu_akhir', 'Pelamar/Daftar_ujian/Papikostik/latihan');
$tambah($holland, 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/ujian_holland', 'id_ujian_holland');

// --- CEPAT, TRAY
$tambah($tabel('tb_ujian_cepat'), 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_cepat', 'id_ujian_cepat');
$tambah($tabel('tb_ujian_tray'),  'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_tray',  'id_ujian_tray');

// --- DISC, Essay, Hitung
// $tambah($disc,   'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/start_ujian_disc', 'id_ujian_disc');
$tambah($disc,   'waktu_mulai', 'waktu_akhir', 'Pelamar/Daftar_ujian/Disc');
$tambah($essay,  'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/ujian_essay',      'id_ujian_essay');
$tambah($hitung, 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/ujian_hitung',     'id_ujian_hitung');

// --- Studi kasus
// CATATAN: studi_manajerial & studi_ldg di kode lama memakai $key_studi (baris terakhir dari
// loop $studi), bukan baris miliknya sendiri. Perilaku itu dipertahankan di sini.
$studi_terakhir = !empty($studi) ? $studi[count($studi) - 1] : array();
$id_studi_terakhir     = isset($studi_terakhir['id_ujian_studi'])     ? $studi_terakhir['id_ujian_studi']     : '';
$id_studi_ldg_terakhir = isset($studi_terakhir['id_ujian_studi_ldg']) ? $studi_terakhir['id_ujian_studi_ldg'] : '';

$tambah($studi,  'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/ujian_studi',  'id_ujian_studi');
$tambah($studi2, 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/ujian_studi2', 'id_ujian_studi2');
$tambah($studi_manajerial, 'waktu_mulai', 'waktu_akhir',
    'Pelamar/Ujian/ujian_studi_manajerial/' . $id_pelamar . '/' . $id_studi_terakhir);
$tambah($studi_ldg, 'waktu_mulai', 'waktu_akhir',
    'Pelamar/Ujian/ujian_studi_ldg/' . $id_pelamar . '/' . $id_studi_ldg_terakhir);

// --- Leadership, MSDT
$tambah($leader, 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/start_ujian_leadership', 'id_ujian_leadership');
$tambah($msdt,   'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_msdt',           'id_ujian_msdt');

// --- RMIB (pria / wanita)
$jk = $db->query("SELECT * FROM tb_data_diri where id_pelamar=$id_pelamar")->result();
if (!empty($jk) && $jk[0]->jenis_kelamin == "L") {
    $tambah($rmib_pria, 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/ujian_rmib_pria', 'id_ujian_rmib_pria');
} else {
    $tambah($rmib_wanita, 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/ujian_rmib_wanita', 'id_ujian_rmib_wanita');
}

// --- Studi kasus bank, Talent
$tambah($studibank, 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/ujian_studibank', 'id_ujian_studibank');
$tambah($talent,    'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/ujian_talent',    'id_ujian_talent');

// --- Bahasa Inggris, TKP
$tambah($tabel('tb_ujian_inggris'), 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_inggris', 'id_ujian_inggris');
$tambah($tabel('tb_ujian_tkp'),     'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_tkp',     'id_ujian_tkp');

// --- TKB
$tambah($tabel('tb_ujian_tkb_accountingstaff'),           'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/start_ujian_tkb_accounting',            'id_ujian');
$tambah($tabel('tb_ujian_tkb_bussinessdevelopmentstaff'), 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/start_ujian_tkb_bussinessdevelopment', 'id_ujian');
$tambah($tabel('tb_ujian_tkb_trainingoperationstaff'),    'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/start_ujian_tkb_trainingoperation',     'id_ujian');
$tambah($tabel('tb_ujian_tkb_projectadministrationstaff'), 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/start_ujian_tkb_projectadministration', 'id_ujian');
$tambah($tabel('tb_ujian_tkb_frontlinerstaff'),           'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/start_ujian_tkb_frontliner',            'id_ujian');

// --- Army Alpha
$tambah($tabel('tb_ujian_army'), 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_army', 'id_ujian_army');

// --- TPA
$tambah($tabel('tb_ujian_tpa_verbal'),       'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_tpa1',   'id_ujian');
$tambah($tabel('tb_ujian_tpa_kuantitatif'),  'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_tpa2',   'id_ujian');
$tambah($tabel('tb_ujian_tpa_penalaran'),    'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_tpa3',   'id_ujian');
$tambah($tabel('tb_ujian_tpa_verbal2'),      'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_tpa2_1', 'id_ujian');
$tambah($tabel('tb_ujian_tpa_kuantitatif2'), 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_tpa2_2', 'id_ujian');
$tambah($tabel('tb_ujian_tpa_penalaran2'),   'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_tpa2_3', 'id_ujian');
$tambah($tabel('tb_ujian_tpa_pascasarjana'), 'waktu_mulai', 'waktu_akhir', 'Pelamar/Daftar_ujian/Tpa_pascasarjana/');
$tambah($tabel('tb_ujian_paps_ugm'),         'waktu_mulai', 'waktu_akhir', 'Pelamar/Daftar_ujian/Tes_paps_ugm/');

// --- 16PF, Studi Kasus Moya, Kontrak Psikologis
$tambah($tabel('tb_ujian_16pf'),               'waktu_mulai', 'waktu_akhir', 'Pelamar/Daftar_ujian/Tes_16pf/');
$tambah($tabel('tb_ujian_studi_kasus_moya'),   'waktu_mulai', 'waktu_akhir', 'Pelamar/Daftar_ujian/studi_kasus_moya/');
$tambah($tabel('tb_ujian_kontrak_psikologis'), 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/ujian_kontrak_psikologis', 'id_ujian_kontrak_psikologis');

// --- Belbin, Grafis 1 & 2, SKD
$tambah($tabel('tb_ujian_belbin'), 'waktu_dimulai', 'waktu_berakhir', 'Pelamar/Pelamar/belbin', 'id_ujian_belbin');
$tambah($tabel('tb_ujian_grafis'), 'waktu_dimulai', 'waktu_berakhir', 'Pelamar/Pelamar/grafis', 'id_ujian_grafis');
$tambah($grafis2,                  'waktu_dimulai', 'waktu_berakhir', 'Pelamar/Pelamar/grafis2', 'id_ujian_grafis');
$tambah($tabel('tb_ujian_skd'),    'waktu_dimulai', 'waktu_berakhir', 'Pelamar/Pelamar/skd', 'id_ujian_skd');

// --- EPPS (kategori tergantung jenjang pendidikan)
$data_pendidikan = $db->query("SELECT * FROM tb_data_pendidikan where id_pelamar='$id_pelamar'")->result();
$jenjang         = !empty($data_pendidikan) ? $data_pendidikan[0]->jenjang_pendidikan : '';
$kategori_epps   = in_array($jenjang, array("D3", "D4/S1", "S2", "S3")) ? 1 : 2;
$tambah(
    $db->query("SELECT * FROM tb_ujian_epps where kategori=$kategori_epps")->result_array(),
    'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/panduan_epps', 'id_ujian_epps'
);

// --- Studi kasus mekanik
// CATATAN: blok "mesin" di kode lama juga membaca tabel tb_ujian_sk_mekanik_pendingin
// (kemungkinan salah copy-paste). Perilaku itu dipertahankan; blok "pendingin" yang
// tertulis dua kali identik di kode lama, di sini cukup satu.
$tambah($tabel('tb_ujian_sk_mekanik_pendingin'), 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/start_ujian_sk_mekanik_mesin',     'id_ujian_sk_mekanik_m');
$tambah($tabel('tb_ujian_sk_mekanik_pendingin'), 'waktu_mulai', 'waktu_akhir', 'Pelamar/Ujian/start_ujian_sk_mekanik_pendingin', 'id_ujian_sk_mekanik_p');

// --- Learning Agility, Tarnus, Bappenas
$tambah($tabel('tb_ujian_learning_agility'), 'waktu_mulai', 'waktu_akhir',
    'Pelamar/Ujian/start_ujian_learning_agility/' . $id_pelamar . '/1');
$tambah($tabel('tb_ujian_tarnus'),    'waktu_mulai', 'waktu_akhir', 'Pelamar/Daftar_ujian/Tarnus/');
$tambah($tabel('tb_ujian_bappenas'),  'waktu_mulai', 'waktu_akhir', 'Pelamar/Daftar_ujian/Bappenas/');

/* ------------------------------------------------------------------
 * 2. URUTKAN: FIFO berdasarkan Tanggal Dibuka (paling awal di atas).
 *    Jika waktu buka sama, urutan asli dipertahankan.
 * ------------------------------------------------------------------ */
usort($rows, function ($a, $b) {
    if ($a['mulai'] == $b['mulai']) {
        return $a['idx'] - $b['idx'];
    }
    return ($a['mulai'] < $b['mulai']) ? -1 : 1;
});

$sekarang = time();
$no = 1;
?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
  <div class="row">
    <ol class="breadcrumb">
      <li><a href="#">
          <em class="fa fa-envelope color-amber"></em>
        </a></li>
      <li class="active">Tes Tulis dan Tes Psikotes</li>
    </ol>
  </div>
  <!--/.row-->
  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header">Tes Tulis dan Tes Psikotes</h1>
    </div>
  </div>
  <!--/.row-->

  <div class="col-sm-12" style="background-color: #fff; padding-top: 10px; padding-bottom: 20px; padding-right: 10px; padding-left: 10px; margin-bottom: 20px;">
    <div class="col-sm-12">
      <h3><b>Daftar Ujian</b></h3>
      <h4 style="color:red;">Kerjakan semua ujian kecuali yang dikhususkan!</h4>
      <hr color="black">
    </div>
    <div class="col-sm-12" style="margin-bottom: 5px;">
      <table class="table table-bordered">
        <tbody>
          <tr>
            <td><b>No</b></td>
            <td><b>Jenis Tes</b></td>
            <td><b>Tanggal Dibuka</b></td>
            <td><b>Tanggal Ditutup</b></td>
            <td><b>Aksi</b></td>
          </tr>

          <?php if (empty($rows)) { ?>
            <tr>
              <td colspan="5" class="text-center">Belum ada ujian yang tersedia.</td>
            </tr>
          <?php } ?>

          <?php foreach ($rows as $row) { ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $row['nama']; ?></td>
              <td><?php echo date('d F Y H:i:s', $row['mulai']) ?> WIB</td>
              <td><?php echo date('d F Y H:i:s', $row['akhir']) ?> WIB</td>
              <td>
                <?php
                if ($sekarang < $row['mulai']) {
                  echo "belum dimulai";
                } elseif ($sekarang <= $row['akhir']) {
                  if (!empty($row['ses_ujian'])) {
                    $this->session->set_userdata('ses_ujian', $row['ses_ujian']);
                  }
                ?>
                  <a href="<?php echo $row['url'] ?>" class="btn btn-primary">Kerjakan Sekarang</a>
                <?php
                } else {
                  echo "Ujian sudah berakhir";
                }
                ?>
              </td>
            </tr>
          <?php } ?>

        </tbody>
      </table>
    </div>
  </div>

</div>
<!--/.main-->


<?php $this->load->view('layout3/footer') ?>

<script>
    (function() {
        var currentMinute = new Date().getMinutes();
        var intervalId = setInterval(function() {
            if (new Date().getMinutes() !== currentMinute) {
                clearInterval(intervalId);
                window.location.reload();
            }
        }, 1000);
    })();
</script>