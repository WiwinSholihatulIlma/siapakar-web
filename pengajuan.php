<?php
session_start();
include "koneksi.php";

/* =========================
   CEK LOGIN
========================= */

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] != 'masyarakat') {
    header("Location: admin/dashboard.php");
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];
$nama = $_SESSION['nama'];

$error = "";
$success = "";


/* =========================
   AMBIL ID LAYANAN
========================= */

$id_pelayanan = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;


/* =========================
   PROSES FORM
========================= */

if (isset($_POST['ajukan'])) {

    $id_pelayanan = (int) $_POST['id_pelayanan'];
    $tanggal_pengajuan = date('Y-m-d');

    /* Ambil data layanan */
    $stmt_layanan = mysqli_prepare(
        $koneksi,
        "SELECT * FROM pelayanan WHERE id_pelayanan = ?"
    );

    mysqli_stmt_bind_param(
        $stmt_layanan,
        "i",
        $id_pelayanan
    );

    mysqli_stmt_execute($stmt_layanan);

    $hasil_layanan = mysqli_stmt_get_result($stmt_layanan);
    $layanan = mysqli_fetch_assoc($hasil_layanan);


    if (!$layanan) {

        $error = "Layanan yang dipilih tidak ditemukan.";

    } elseif (!isset($_FILES['dokumen']) || $_FILES['dokumen']['error'] != 0) {

        $error = "Silakan pilih dokumen persyaratan.";

    } else {

        /* =========================
           VALIDASI FILE
        ========================= */

        $file = $_FILES['dokumen'];

        $nama_file_asli = $file['name'];
        $ukuran_file = $file['size'];
        $tmp_file = $file['tmp_name'];

        $ekstensi = strtolower(
            pathinfo($nama_file_asli, PATHINFO_EXTENSION)
        );

        $ekstensi_diperbolehkan = [
            'pdf',
            'jpg',
            'jpeg',
            'png'
        ];

        $ukuran_maksimal = 2 * 1024 * 1024;


        if (!in_array($ekstensi, $ekstensi_diperbolehkan)) {

            $error = "Format file harus PDF, JPG, JPEG, atau PNG.";

        } elseif ($ukuran_file > $ukuran_maksimal) {

            $error = "Ukuran file maksimal 2 MB.";

        } else {

            /* =========================
               FOLDER UPLOAD
            ========================= */

            $folder_upload = "uploads/";

            if (!is_dir($folder_upload)) {
                mkdir($folder_upload, 0777, true);
            }


            /* Nama file dibuat unik */

            $nama_file_baru =
                time() . "_" .
                $id_pengguna . "_" .
                preg_replace(
                    '/[^A-Za-z0-9._-]/',
                    '_',
                    $nama_file_asli
                );

            $path_file =
                $folder_upload . $nama_file_baru;


            /* =========================
               SIMPAN FILE
            ========================= */

            if (move_uploaded_file($tmp_file, $path_file)) {

                /* =========================
                   SIMPAN PENGAJUAN
                ========================= */

                $stmt_pengajuan = mysqli_prepare(
                    $koneksi,
                    "INSERT INTO pengajuan
                    (
                        id_pengguna,
                        id_pelayanan,
                        tanggal_pengajuan,
                        status,
                        catatan
                    )
                    VALUES (?, ?, ?, 'Diajukan', NULL)"
                );

                mysqli_stmt_bind_param(
                    $stmt_pengajuan,
                    "iis",
                    $id_pengguna,
                    $id_pelayanan,
                    $tanggal_pengajuan
                );


                if (mysqli_stmt_execute($stmt_pengajuan)) {

                    $id_pengajuan =
                        mysqli_insert_id($koneksi);


                    /* =========================
                       SIMPAN DOKUMEN
                    ========================= */

                    $stmt_dokumen = mysqli_prepare(
                        $koneksi,
                        "INSERT INTO dokumen
                        (
                            id_pengajuan,
                            nama_file,
                            file_path,
                            keterangan
                        )
                        VALUES (?, ?, ?, ?)"
                    );

                    $keterangan =
                        "Dokumen persyaratan pengajuan";

                    mysqli_stmt_bind_param(
                        $stmt_dokumen,
                        "isss",
                        $id_pengajuan,
                        $nama_file_asli,
                        $path_file,
                        $keterangan
                    );

                    mysqli_stmt_execute($stmt_dokumen);


                    /* =========================
                       SIMPAN RIWAYAT
                    ========================= */

                    $stmt_riwayat = mysqli_prepare(
                        $koneksi,
                        "INSERT INTO riwayat
                        (
                            id_pengajuan,
                            status,
                            tanggal,
                            catatan
                        )
                        VALUES (?, 'Diajukan', NOW(), 'Pengajuan berhasil dikirim')"
                    );

                    mysqli_stmt_bind_param(
                        $stmt_riwayat,
                        "i",
                        $id_pengajuan
                    );

                    mysqli_stmt_execute($stmt_riwayat);


                    /* =========================
                       REDIRECT
                    ========================= */

                    header(
                        "Location: status.php?success=1"
                    );

                    exit;

                } else {

                    /* Hapus file jika database gagal */

                    if (file_exists($path_file)) {
                        unlink($path_file);
                    }

                    $error =
                        "Pengajuan gagal disimpan ke database.";
                }

            } else {

                $error =
                    "Dokumen gagal diunggah. Silakan coba lagi.";
            }
        }
    }
}


/* =========================
   AMBIL DATA LAYANAN
========================= */

$layanan = null;

if ($id_pelayanan > 0) {

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT * FROM pelayanan WHERE id_pelayanan = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $id_pelayanan
    );

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    $layanan = mysqli_fetch_assoc($hasil);
}


/* =========================
   AMBIL SEMUA LAYANAN
========================= */

$query_semua_layanan = mysqli_query(
    $koneksi,
    "SELECT * FROM pelayanan ORDER BY id_pelayanan ASC"
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Pengajuan Layanan | SIPAKAR</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet"
    >

    <script>

        tailwind.config = {

            theme: {

                extend: {

                    colors: {
                        ink: '#282522',
                        brown: '#51473E',
                        cream: '#F8F5EF',
                        ivory: '#FFFDFC',
                        beige: '#E9E0D2',
                        gold: '#B79A62',
                        goldLight: '#D8C59B',
                        muted: '#827970'
                    },

                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        display: ['Playfair Display', 'serif']
                    },

                    boxShadow: {
                        soft: '0 20px 60px rgba(40,37,34,.08)',
                        card: '0 25px 80px rgba(40,37,34,.10)'
                    }

                }

            }

        }

    </script>

    <style>

        body {
            font-family: 'DM Sans', sans-serif;
        }

        .font-display {
            font-family: 'Playfair Display', serif;
        }

        .glass {
            background: rgba(255, 253, 250, .78);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,.75);
        }

        .hero-grid {

            background-image:
                linear-gradient(
                    rgba(183,154,98,.055) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    rgba(183,154,98,.055) 1px,
                    transparent 1px
                );

            background-size: 45px 45px;
        }

        .sidebar-active {
            background: #282522;
            color: white;
            box-shadow: 0 10px 25px rgba(40,37,34,.15);
        }

        .sidebar-link {
            transition: all .25s ease;
        }

        .sidebar-link:hover {
            background: #F8F5EF;
            color: #282522;
        }

        .input-focus:focus {
            outline: none;
            border-color: #B79A62;
            box-shadow: 0 0 0 4px rgba(183,154,98,.10);
        }

    </style>

</head>


<body class="min-h-screen bg-gradient-to-br from-[#F8F5EF] via-[#FFFDFC] to-[#E9E0D2] text-ink">


<!-- BACKGROUND -->

<div class="fixed inset-0 pointer-events-none overflow-hidden">

    <div
        class="absolute -top-40 -right-40 w-[500px] h-[500px] rounded-full bg-[#D8C59B]/15 blur-3xl"
    ></div>

    <div
        class="absolute bottom-0 -left-40 w-[450px] h-[450px] rounded-full bg-[#B79A62]/10 blur-3xl"
    ></div>

    <div class="absolute inset-0 hero-grid"></div>

</div>


<div class="relative min-h-screen">


<!-- SIDEBAR -->

<aside
    id="sidebar"
    class="fixed z-50 left-0 top-0 h-screen w-[270px] bg-white/90 backdrop-blur-xl border-r border-[#E9E0D2] transform -translate-x-full lg:translate-x-0 transition-transform duration-300"
>

    <div class="h-full flex flex-col p-5">


        <!-- LOGO -->

        <div class="flex items-center gap-3 px-2 py-3 mb-8">

            <div class="w-11 h-11 rounded-xl bg-[#F8F5EF] p-1.5 border border-[#E9E0D2]">

                <img
                    src="assets/logo-desa.jpg"
                    alt="Logo Desa Karangrejo"
                    class="w-full h-full object-contain rounded-lg"
                >

            </div>

            <div>

                <p class="font-semibold text-sm">
                    SIPAKAR
                </p>

                <p class="text-[10px] text-muted">
                    Desa Karangrejo
                </p>

            </div>

        </div>


        <p class="text-[10px] uppercase tracking-[.18em] font-semibold text-[#A09890] px-3 mb-3">
            Menu Utama
        </p>


        <nav class="space-y-1">


            <a
                href="dashboard.php"
                class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-muted"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.7"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1v-10.5z"
                    />
                </svg>

                Dashboard

            </a>


            <a
                href="layanan.php"
                class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-muted"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.7"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 12h6m-6 4h6m-7-8h8m3 12H7a2 2 0 01-2-2V6a2 2 0 012-2h7l5 5v9a2 2 0 01-2 2z"
                    />
                </svg>

                Layanan Desa

            </a>


            <a
                href="pengajuan.php"
                class="sidebar-active flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.7"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 5v14m-7-7h14"
                    />
                </svg>

                Buat Pengajuan

            </a>


            <a
                href="status.php"
                class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-muted"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.7"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 12l2 2 4-4"
                    />

                    <circle
                        cx="12"
                        cy="12"
                        r="9"
                    />
                </svg>

                Status Pengajuan

            </a>

        </nav>


        <div class="flex-1"></div>


        <!-- USER -->

        <div class="border-t border-[#EEE9E1] pt-4">

            <div class="flex items-center gap-3 px-2 mb-3">

                <div class="w-10 h-10 rounded-full bg-[#282522] text-white flex items-center justify-center font-semibold text-sm">

                    <?php
                    echo strtoupper(
                        substr($nama, 0, 1)
                    );
                    ?>

                </div>

                <div class="min-w-0">

                    <p class="font-semibold text-sm truncate">
                        <?php echo htmlspecialchars($nama); ?>
                    </p>

                    <p class="text-[11px] text-muted">
                        Masyarakat
                    </p>

                </div>

            </div>


            <a
                href="logout.php"
                class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-muted"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.7"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M10 17l5-5-5-5m5 5H3"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M14 4h5a2 2 0 012 2v12a2 2 0 01-2 2h-5"
                    />
                </svg>

                Keluar

            </a>

        </div>

    </div>

</aside>


<!-- OVERLAY -->

<div
    id="overlay"
    onclick="toggleSidebar()"
    class="fixed inset-0 bg-black/30 z-40 hidden lg:hidden"
></div>


<!-- MAIN -->

<main class="lg:ml-[270px] min-h-screen">


    <!-- TOPBAR -->

    <header class="px-5 lg:px-8 pt-5">

        <div class="glass rounded-2xl px-5 py-4 flex items-center justify-between shadow-soft">

            <div class="flex items-center gap-4">

                <button
                    onclick="toggleSidebar()"
                    class="lg:hidden w-10 h-10 rounded-xl bg-[#F8F5EF] flex items-center justify-center"
                >

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.7"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M4 6h16M4 12h16M4 18h16"
                        />

                    </svg>

                </button>


                <div>

                    <p class="text-xs text-muted">
                        Pelayanan Masyarakat
                    </p>

                    <h1 class="font-display text-xl sm:text-2xl font-semibold">
                        Buat Pengajuan
                    </h1>

                </div>

            </div>


            <div class="hidden sm:flex items-center gap-3">

                <div class="text-right">

                    <p class="text-xs text-muted">
                        Selamat datang
                    </p>

                    <p class="text-sm font-semibold">
                        <?php echo htmlspecialchars($nama); ?>
                    </p>

                </div>


                <div class="w-10 h-10 rounded-xl bg-[#282522] text-white flex items-center justify-center font-semibold">

                    <?php
                    echo strtoupper(
                        substr($nama, 0, 1)
                    );
                    ?>

                </div>

            </div>

        </div>

    </header>


    <!-- CONTENT -->

    <div class="px-5 lg:px-8 py-8 max-w-[1200px]">


        <!-- HEADER -->

        <section class="mb-7">

            <p class="text-xs uppercase tracking-[.16em] text-[#A09890] font-semibold">
                Pengajuan Layanan
            </p>

            <h2 class="font-display text-3xl font-semibold mt-2">
                Ajukan pelayanan desa
            </h2>

            <p class="text-sm text-muted mt-2 max-w-2xl leading-6">

                Lengkapi formulir berikut dan unggah dokumen
                persyaratan untuk mengajukan pelayanan administrasi
                Desa Karangrejo.

            </p>

        </section>


        <!-- ERROR -->

        <?php if ($error != ""): ?>

            <div class="mb-6 rounded-2xl bg-red-50 border border-red-100 p-4 flex gap-3 items-start">

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 text-red-500 flex-shrink-0"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.7"
                >

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 9v4m0 4h.01M10.29 3.86l-7.82 14a2 2 0 001.74 2.98h15.58a2 2 0 001.74-2.98l-7.82-14a2 2 0 00-3.42 0z"
                    />

                </svg>

                <p class="text-sm text-red-600">
                    <?php echo htmlspecialchars($error); ?>
                </p>

            </div>

        <?php endif; ?>


        <!-- FORM -->

        <form
            method="POST"
            enctype="multipart/form-data"
            class="grid lg:grid-cols-3 gap-6"
        >


            <!-- LEFT -->

            <div class="lg:col-span-2 space-y-6">


                <!-- DATA PENGAJU -->

                <section class="bg-white/90 rounded-[24px] border border-white shadow-soft p-6">

                    <div class="flex items-center gap-3 mb-6">

                        <div class="w-10 h-10 rounded-xl bg-[#F8F5EF] text-[#B79A62] flex items-center justify-center font-semibold">
                            01
                        </div>

                        <div>

                            <h3 class="font-semibold">
                                Data Pengaju
                            </h3>

                            <p class="text-xs text-muted mt-1">
                                Data pengguna yang sedang login
                            </p>

                        </div>

                    </div>


                    <div class="grid sm:grid-cols-2 gap-5">


                        <div>

                            <label class="block text-sm font-semibold mb-2">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                value="<?php echo htmlspecialchars($nama); ?>"
                                readonly
                                class="w-full px-4 py-3.5 rounded-xl bg-[#F8F5EF] border border-[#E8E2D8] text-sm text-[#625B55]"
                            >

                        </div>


                        <div>

                            <label class="block text-sm font-semibold mb-2">
                                Tanggal Pengajuan
                            </label>

                            <input
                                type="text"
                                value="<?php echo date('d-m-Y'); ?>"
                                readonly
                                class="w-full px-4 py-3.5 rounded-xl bg-[#F8F5EF] border border-[#E8E2D8] text-sm text-[#625B55]"
                            >

                        </div>

                    </div>

                </section>


                <!-- PILIH LAYANAN -->

                <section class="bg-white/90 rounded-[24px] border border-white shadow-soft p-6">

                    <div class="flex items-center gap-3 mb-6">

                        <div class="w-10 h-10 rounded-xl bg-[#F8F5EF] text-[#B79A62] flex items-center justify-center font-semibold">
                            02
                        </div>

                        <div>

                            <h3 class="font-semibold">
                                Pilih Pelayanan
                            </h3>

                            <p class="text-xs text-muted mt-1">
                                Pilih jenis layanan yang ingin diajukan
                            </p>

                        </div>

                    </div>


                    <label
                        for="id_pelayanan"
                        class="block text-sm font-semibold mb-2"
                    >
                        Jenis Pelayanan
                    </label>


                    <select
                        name="id_pelayanan"
                        id="id_pelayanan"
                        required
                        onchange="ubahLayanan(this)"
                        class="input-focus w-full px-4 py-3.5 rounded-xl bg-white border border-[#E8E2D8] text-sm transition"
                    >

                        <option value="">
                            -- Pilih Jenis Pelayanan --
                        </option>


                        <?php while ($item = mysqli_fetch_assoc($query_semua_layanan)): ?>

                            <option
                                value="<?php echo $item['id_pelayanan']; ?>"
                                data-deskripsi="<?php echo htmlspecialchars($item['deskripsi']); ?>"
                                data-persyaratan="<?php echo htmlspecialchars($item['persyaratan']); ?>"
                                <?php
                                echo (
                                    $id_pelayanan == $item['id_pelayanan']
                                )
                                    ? 'selected'
                                    : '';
                                ?>
                            >

                                <?php
                                echo htmlspecialchars(
                                    $item['nama_pelayanan']
                                );
                                ?>

                            </option>

                        <?php endwhile; ?>

                    </select>


                    <!-- SERVICE INFO -->

                    <div
                        id="serviceInfo"
                        class="<?php echo $layanan ? '' : 'hidden'; ?> mt-5 rounded-2xl bg-gradient-to-br from-[#F8F5EF] to-[#E9E0D2] p-5"
                    >

                        <div class="flex gap-4">

                            <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center text-[#B79A62] flex-shrink-0">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                >

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M13 16h-1v-4h-1m1-4h.01"
                                    />

                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="9"
                                    />

                                </svg>

                            </div>


                            <div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-[#8B7145]">
                                    Informasi Layanan
                                </p>


                                <h4
                                    id="serviceName"
                                    class="font-display text-lg font-semibold mt-1"
                                >

                                    <?php
                                    echo $layanan
                                        ? htmlspecialchars($layanan['nama_pelayanan'])
                                        : '';
                                    ?>

                                </h4>


                                <p
                                    id="serviceDescription"
                                    class="text-xs text-[#6F665F] mt-2 leading-5"
                                >

                                    <?php
                                    echo $layanan
                                        ? htmlspecialchars($layanan['deskripsi'])
                                        : '';
                                    ?>

                                </p>

                            </div>

                        </div>


                        <div class="mt-4 pt-4 border-t border-[#D9CEBC]">

                            <p class="text-[10px] uppercase tracking-wider font-semibold text-[#8B7145] mb-1">
                                Persyaratan
                            </p>

                            <p
                                id="serviceRequirement"
                                class="text-xs text-[#625B55]"
                            >

                                <?php
                                echo $layanan
                                    ? htmlspecialchars($layanan['persyaratan'])
                                    : '';
                                ?>

                            </p>

                        </div>

                    </div>

                </section>


                <!-- DOKUMEN -->

                <section class="bg-white/90 rounded-[24px] border border-white shadow-soft p-6">

                    <div class="flex items-center gap-3 mb-6">

                        <div class="w-10 h-10 rounded-xl bg-[#F8F5EF] text-[#B79A62] flex items-center justify-center font-semibold">
                            03
                        </div>

                        <div>

                            <h3 class="font-semibold">
                                Dokumen Persyaratan
                            </h3>

                            <p class="text-xs text-muted mt-1">
                                Unggah dokumen pendukung pengajuan
                            </p>

                        </div>

                    </div>


                    <label
                        for="dokumen"
                        class="block cursor-pointer"
                    >

                        <div
                            class="border-2 border-dashed border-[#DCD3C7] rounded-2xl p-8 text-center hover:border-[#B79A62] hover:bg-[#FCFAF6] transition"
                        >

                            <div class="w-14 h-14 mx-auto rounded-2xl bg-[#F8F5EF] flex items-center justify-center text-[#B79A62] mb-4">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-7 h-7"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                >

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 16V4m0 0L8 8m4-4l4 4"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M4 15v4a1 1 0 001 1h14a1 1 0 001-1v-4"
                                    />

                                </svg>

                            </div>


                            <p class="font-semibold text-sm">
                                Pilih dokumen untuk diunggah
                            </p>

                            <p class="text-xs text-muted mt-2">
                                PDF, JPG, JPEG, atau PNG
                            </p>

                            <p class="text-xs text-muted mt-1">
                                Ukuran maksimal 2 MB
                            </p>


                            <p
                                id="fileName"
                                class="text-xs font-semibold text-[#8B7145] mt-4"
                            >
                                Belum ada file dipilih
                            </p>

                        </div>


                        <input
                            type="file"
                            name="dokumen"
                            id="dokumen"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required
                            class="hidden"
                            onchange="tampilkanNamaFile(this)"
                        >

                    </label>

                </section>


            </div>


            <!-- RIGHT -->

            <div class="space-y-6">


                <!-- SUMMARY -->

                <section class="bg-[#282522] text-white rounded-[24px] p-6 shadow-card sticky top-6">

                    <p class="text-xs text-[#D8C59B] uppercase tracking-wider font-semibold">
                        Ringkasan
                    </p>


                    <h3 class="font-display text-2xl font-semibold mt-2">
                        Kirim Pengajuan
                    </h3>


                    <p class="text-xs text-white/50 mt-2 leading-5">
                        Pastikan data dan dokumen yang Anda masukkan
                        sudah benar sebelum mengirim pengajuan.
                    </p>


                    <div class="mt-6 pt-5 border-t border-white/10 space-y-4">


                        <div>

                            <p class="text-[10px] uppercase tracking-wider text-white/40">
                                Pemohon
                            </p>

                            <p class="text-sm font-medium mt-1">
                                <?php echo htmlspecialchars($nama); ?>
                            </p>

                        </div>


                        <div>

                            <p class="text-[10px] uppercase tracking-wider text-white/40">
                                Status Awal
                            </p>

                            <span class="inline-flex mt-2 px-3 py-1.5 rounded-full bg-[#B79A62]/15 text-[#D8C59B] text-[11px] font-semibold">
                                Diajukan
                            </span>

                        </div>


                    </div>


                    <button
                        type="submit"
                        name="ajukan"
                        class="w-full mt-7 py-3.5 rounded-xl bg-white text-[#282522] font-semibold text-sm hover:bg-[#F8F5EF] transition flex items-center justify-center gap-2"
                    >

                        Kirim Pengajuan

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 12h14M13 6l6 6-6 6"
                            />

                        </svg>

                    </button>


                    <a
                        href="layanan.php"
                        class="w-full mt-3 py-3 rounded-xl border border-white/10 text-white/70 font-medium text-xs hover:bg-white/5 transition flex items-center justify-center"
                    >
                        Kembali ke Layanan
                    </a>

                </section>


                <!-- INFO -->

                <section class="bg-white/85 rounded-2xl border border-white shadow-soft p-5">

                    <div class="flex gap-3">

                        <div class="w-9 h-9 rounded-lg bg-[#F8F5EF] text-[#B79A62] flex items-center justify-center flex-shrink-0">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.7"
                            >

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                />

                                <path
                                    stroke-linecap="round"
                                    d="M12 11v5"
                                />

                                <path
                                    stroke-linecap="round"
                                    d="M12 8h.01"
                                />

                            </svg>

                        </div>


                        <div>

                            <p class="text-sm font-semibold">
                                Catatan
                            </p>

                            <p class="text-xs text-muted mt-1 leading-5">

                                Dokumen akan diperiksa oleh perangkat
                                desa setelah pengajuan berhasil dikirim.

                            </p>

                        </div>

                    </div>

                </section>

            </div>

        </form>


    </div>


    <!-- FOOTER -->

    <footer class="px-5 lg:px-8 pb-6">

        <div class="max-w-[1200px] mx-auto text-center">

            <p class="text-xs text-muted">

                © <?php echo date("Y"); ?> SIPAKAR · Sistem Informasi
                Pelayanan Masyarakat Desa Karangrejo

            </p>

        </div>

    </footer>


</main>

</div>


<script>

/* =========================
   SIDEBAR MOBILE
========================= */

function toggleSidebar() {

    const sidebar =
        document.getElementById('sidebar');

    const overlay =
        document.getElementById('overlay');

    sidebar.classList.toggle(
        '-translate-x-full'
    );

    overlay.classList.toggle(
        'hidden'
    );

}


/* =========================
   NAMA FILE
========================= */

function tampilkanNamaFile(input) {

    const fileName =
        document.getElementById('fileName');

    if (input.files.length > 0) {

        const file =
            input.files[0];

        fileName.textContent =
            file.name;

    } else {

        fileName.textContent =
            'Belum ada file dipilih';

    }

}


/* =========================
   UBAH LAYANAN
========================= */

function ubahLayanan(select) {

    const option =
        select.options[select.selectedIndex];

    const serviceInfo =
        document.getElementById('serviceInfo');

    const serviceName =
        document.getElementById('serviceName');

    const serviceDescription =
        document.getElementById('serviceDescription');

    const serviceRequirement =
        document.getElementById('serviceRequirement');


    if (select.value !== '') {

        serviceInfo.classList.remove(
            'hidden'
        );

        serviceName.textContent =
            option.text;

        serviceDescription.textContent =
            option.dataset.deskripsi;

        serviceRequirement.textContent =
            option.dataset.persyaratan;

    } else {

        serviceInfo.classList.add(
            'hidden'
        );

        serviceName.textContent = '';

        serviceDescription.textContent = '';

        serviceRequirement.textContent = '';

    }

}

</script>


</body>

</html>