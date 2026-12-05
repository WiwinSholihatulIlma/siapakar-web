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


/* =========================
   AMBIL DATA PENGAJUAN
========================= */

$query = mysqli_query(
    $koneksi,
    "SELECT 
        p.id_pengajuan,
        p.tanggal_pengajuan,
        p.status,
        p.catatan,
        l.nama_pelayanan,
        l.deskripsi
     FROM pengajuan p
     INNER JOIN pelayanan l 
        ON p.id_pelayanan = l.id_pelayanan
     WHERE p.id_pengguna = '$id_pengguna'
     ORDER BY p.id_pengajuan DESC"
);

if (!$query) {
    die("Gagal mengambil data pengajuan: " . mysqli_error($koneksi));
}


/* =========================
   HITUNG JUMLAH STATUS
========================= */

$total = 0;
$diajukan = 0;
$diproses = 0;
$selesai = 0;
$ditolak = 0;

$data_pengajuan = [];

while ($row = mysqli_fetch_assoc($query)) {

    $data_pengajuan[] = $row;

    $total++;

    $status = strtolower($row['status']);

    if ($status == 'diajukan') {
        $diajukan++;
    } elseif ($status == 'diproses') {
        $diproses++;
    } elseif (
        $status == 'selesai' ||
        $status == 'disetujui'
    ) {
        $selesai++;
    } elseif ($status == 'ditolak') {
        $ditolak++;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Status Pengajuan | SIPAKAR</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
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


            <!-- DASHBOARD -->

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


            <!-- LAYANAN -->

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


            <!-- PENGAJUAN -->

            <a
                href="pengajuan.php"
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
                        d="M12 5v14m-7-7h14"
                    />

                </svg>

                Buat Pengajuan

            </a>


            <!-- STATUS -->

            <a
                href="status.php"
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
                        Status Pengajuan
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

    <div class="px-5 lg:px-8 py-8 max-w-[1450px]">


        <!-- HEADER -->

        <section class="mb-7">

            <p class="text-xs uppercase tracking-[.16em] text-[#A09890] font-semibold">
                Monitoring Pelayanan
            </p>

            <h2 class="font-display text-3xl font-semibold mt-2">
                Pantau pengajuan Anda
            </h2>

            <p class="text-sm text-muted mt-2 max-w-2xl leading-6">

                Pantau perkembangan setiap pengajuan pelayanan
                yang telah Anda kirimkan kepada Desa Karangrejo.

            </p>

        </section>


        <!-- SUCCESS -->

        <?php if (isset($_GET['success'])): ?>

            <div class="mb-6 rounded-2xl bg-[#F2F7EF] border border-[#DCEAD5] p-4 flex items-start gap-3">

                <div class="w-9 h-9 rounded-xl bg-white flex items-center justify-center text-green-600 flex-shrink-0">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 13l4 4L19 7"
                        />

                    </svg>

                </div>

                <div>

                    <p class="text-sm font-semibold text-green-800">
                        Pengajuan berhasil dikirim
                    </p>

                    <p class="text-xs text-green-700 mt-1">
                        Pengajuan Anda telah masuk ke sistem dan akan diperiksa oleh perangkat desa.
                    </p>

                </div>

            </div>

        <?php endif; ?>


        <!-- STATISTICS -->

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">


            <!-- TOTAL -->

            <div class="bg-white/90 rounded-2xl border border-white shadow-soft p-5">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-xs text-muted">
                            Total Pengajuan
                        </p>

                        <p class="font-display text-3xl font-semibold mt-2">
                            <?php echo $total; ?>
                        </p>

                    </div>

                    <div class="w-11 h-11 rounded-xl bg-[#F8F5EF] text-[#B79A62] flex items-center justify-center">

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

                    </div>

                </div>

            </div>


            <!-- DIAJUKAN -->

            <div class="bg-white/90 rounded-2xl border border-white shadow-soft p-5">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-xs text-muted">
                            Diajukan
                        </p>

                        <p class="font-display text-3xl font-semibold mt-2">
                            <?php echo $diajukan; ?>
                        </p>

                    </div>

                    <div class="w-11 h-11 rounded-xl bg-[#FFF7E9] text-[#B79A62] flex items-center justify-center">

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
                                d="M12 6v6l4 2"
                            />

                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                            />

                        </svg>

                    </div>

                </div>

            </div>


            <!-- DIPROSES -->

            <div class="bg-white/90 rounded-2xl border border-white shadow-soft p-5">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-xs text-muted">
                            Diproses
                        </p>

                        <p class="font-display text-3xl font-semibold mt-2">
                            <?php echo $diproses; ?>
                        </p>

                    </div>

                    <div class="w-11 h-11 rounded-xl bg-[#F4F0E9] text-[#8B7145] flex items-center justify-center">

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
                                d="M12 6v6l3 2"
                            />

                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                            />

                        </svg>

                    </div>

                </div>

            </div>


            <!-- SELESAI -->

            <div class="bg-white/90 rounded-2xl border border-white shadow-soft p-5">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-xs text-muted">
                            Selesai
                        </p>

                        <p class="font-display text-3xl font-semibold mt-2">
                            <?php echo $selesai; ?>
                        </p>

                    </div>

                    <div class="w-11 h-11 rounded-xl bg-[#EFF7F0] text-green-600 flex items-center justify-center">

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
                                d="M5 13l4 4L19 7"
                            />

                        </svg>

                    </div>

                </div>

            </div>

        </div>


        <!-- LIST -->

        <section>

            <div class="flex items-end justify-between mb-5">

                <div>

                    <p class="text-xs uppercase tracking-[.16em] text-[#A09890] font-semibold">
                        Riwayat
                    </p>

                    <h3 class="font-display text-2xl font-semibold mt-1">
                        Pengajuan Anda
                    </h3>

                </div>


                <a
                    href="layanan.php"
                    class="hidden sm:flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#282522] text-white text-xs font-semibold hover:bg-[#51473E] transition"
                >

                    + Pengajuan Baru

                </a>

            </div>


            <?php if (count($data_pengajuan) > 0): ?>


                <div class="space-y-5">


                    <?php foreach ($data_pengajuan as $item): ?>


                        <?php

                        $status = strtolower(
                            trim($item['status'])
                        );

                        if ($status == 'diajukan') {

                            $status_class =
                                'bg-[#FFF7E9] text-[#9A7735]';

                            $status_label =
                                'Diajukan';

                            $status_icon =
                                'clock';

                        } elseif ($status == 'diproses') {

                            $status_class =
                                'bg-[#F4F0E9] text-[#75634B]';

                            $status_label =
                                'Diproses';

                            $status_icon =
                                'process';

                        } elseif (
                            $status == 'selesai' ||
                            $status == 'disetujui'
                        ) {

                            $status_class =
                                'bg-[#EFF7F0] text-green-700';

                            $status_label =
                                'Selesai';

                            $status_icon =
                                'check';

                        } elseif ($status == 'ditolak') {

                            $status_class =
                                'bg-red-50 text-red-600';

                            $status_label =
                                'Ditolak';

                            $status_icon =
                                'x';

                        } else {

                            $status_class =
                                'bg-gray-100 text-gray-600';

                            $status_label =
                                ucfirst($status);

                            $status_icon =
                                'clock';

                        }

                        ?>


                        <article class="bg-white/90 rounded-[24px] border border-white shadow-soft overflow-hidden">


                            <!-- CARD HEADER -->

                            <div class="p-6">

                                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">


                                    <div class="flex gap-4">

                                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[#F8F5EF] to-[#E9E0D2] flex items-center justify-center text-[#B79A62] flex-shrink-0">

                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-6 h-6"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="1.6"
                                            >

                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z"
                                                />

                                                <path
                                                    stroke-linecap="round"
                                                    d="M14 3v6h5"
                                                />

                                            </svg>

                                        </div>


                                        <div>

                                            <div class="flex flex-wrap items-center gap-2">

                                                <h4 class="font-display text-xl font-semibold">

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $item['nama_pelayanan']
                                                    );
                                                    ?>

                                                </h4>

                                                <span class="px-3 py-1 rounded-full text-[10px] font-semibold <?php echo $status_class; ?>">

                                                    <?php echo $status_label; ?>

                                                </span>

                                            </div>


                                            <p class="text-xs text-muted mt-2">

                                                Nomor pengajuan:
                                                <span class="font-semibold text-[#625B55]">
                                                    #<?php echo str_pad($item['id_pengajuan'], 4, '0', STR_PAD_LEFT); ?>
                                                </span>

                                            </p>

                                        </div>

                                    </div>


                                    <div class="lg:text-right">

                                        <p class="text-[10px] uppercase tracking-wider text-[#A09890]">
                                            Tanggal Pengajuan
                                        </p>

                                        <p class="text-sm font-semibold mt-1">

                                            <?php
                                            echo date(
                                                'd M Y',
                                                strtotime(
                                                    $item['tanggal_pengajuan']
                                                )
                                            );
                                            ?>

                                        </p>

                                    </div>

                                </div>


                                <!-- DESCRIPTION -->

                                <p class="text-sm text-muted leading-6 mt-5 max-w-3xl">

                                    <?php
                                    echo htmlspecialchars(
                                        $item['deskripsi']
                                    );
                                    ?>

                                </p>


                                <!-- CATATAN -->

                                <?php if (!empty($item['catatan'])): ?>

                                    <div class="mt-5 rounded-xl bg-[#F8F5EF] border border-[#EEE7DC] p-4">

                                        <p class="text-[10px] uppercase tracking-wider text-[#8B7145] font-semibold">
                                            Catatan Perangkat Desa
                                        </p>

                                        <p class="text-sm text-[#625B55] mt-1 leading-5">

                                            <?php
                                            echo htmlspecialchars(
                                                $item['catatan']
                                            );
                                            ?>

                                        </p>

                                    </div>

                                <?php endif; ?>


                            </div>


                            <!-- RIWAYAT -->

                            <div class="border-t border-[#EEE9E1] bg-[#FCFAF7] p-6">


                                <div class="flex items-center justify-between mb-5">

                                    <div>

                                        <p class="text-[10px] uppercase tracking-wider text-[#A09890] font-semibold">
                                            Perkembangan
                                        </p>

                                        <h5 class="text-sm font-semibold mt-1">
                                            Riwayat Status
                                        </h5>

                                    </div>


                                    <?php

                                    $id_pengajuan =
                                        $item['id_pengajuan'];

                                    $query_riwayat = mysqli_query(
                                        $koneksi,
                                        "SELECT *
                                         FROM riwayat
                                         WHERE id_pengajuan = '$id_pengajuan'
                                         ORDER BY tanggal ASC"
                                    );

                                    ?>

                                    <span class="text-[10px] text-muted">
                                        <?php echo mysqli_num_rows($query_riwayat); ?>
                                        aktivitas
                                    </span>

                                </div>


                                <?php if (mysqli_num_rows($query_riwayat) > 0): ?>


                                    <div class="relative ml-2">


                                        <!-- LINE -->

                                        <div class="absolute left-[9px] top-2 bottom-2 w-px bg-[#DED5C8]"></div>


                                        <div class="space-y-5">


                                            <?php

                                            $nomor = 0;

                                            while ($riwayat = mysqli_fetch_assoc($query_riwayat)):

                                                $nomor++;

                                                $status_riwayat =
                                                    strtolower(
                                                        trim(
                                                            $riwayat['status']
                                                        )
                                                    );

                                                $aktif =
                                                    ($nomor ==
                                                    mysqli_num_rows(
                                                        $query_riwayat
                                                    ));

                                            ?>


                                                <div class="relative flex gap-4">


                                                    <div class="relative z-10 w-[19px] h-[19px] rounded-full border-4 border-[#FCFAF7]
                                                        <?php
                                                        echo $aktif
                                                            ? 'bg-[#B79A62]'
                                                            : 'bg-[#CFC6BA]';
                                                        ?>">
                                                    </div>


                                                    <div class="flex-1 -mt-1">

                                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">

                                                            <p class="text-sm font-semibold">

                                                                <?php
                                                                echo htmlspecialchars(
                                                                    $riwayat['status']
                                                                );
                                                                ?>

                                                            </p>

                                                            <p class="text-[10px] text-muted">

                                                                <?php
                                                                echo date(
                                                                    'd M Y, H:i',
                                                                    strtotime(
                                                                        $riwayat['tanggal']
                                                                    )
                                                                );
                                                                ?>

                                                            </p>

                                                        </div>


                                                        <?php if (!empty($riwayat['catatan'])): ?>

                                                            <p class="text-xs text-muted mt-1 leading-5">

                                                                <?php
                                                                echo htmlspecialchars(
                                                                    $riwayat['catatan']
                                                                );
                                                                ?>

                                                            </p>

                                                        <?php endif; ?>

                                                    </div>

                                                </div>


                                            <?php endwhile; ?>


                                        </div>

                                    </div>


                                <?php else: ?>

                                    <p class="text-xs text-muted">
                                        Belum ada riwayat proses.
                                    </p>

                                <?php endif; ?>


                                <!-- DOCUMENT -->

                                <?php

                                $query_dokumen = mysqli_query(
                                    $koneksi,
                                    "SELECT *
                                     FROM dokumen
                                     WHERE id_pengajuan = '$id_pengajuan'
                                     ORDER BY id_dokumen DESC"
                                );

                                ?>


                                <?php if (mysqli_num_rows($query_dokumen) > 0): ?>


                                    <div class="mt-6 pt-5 border-t border-[#E8E1D7]">

                                        <p class="text-[10px] uppercase tracking-wider text-[#A09890] font-semibold mb-3">
                                            Dokumen Pengajuan
                                        </p>


                                        <div class="space-y-2">


                                            <?php while ($dokumen = mysqli_fetch_assoc($query_dokumen)): ?>


                                                <a
                                                    href="<?php echo htmlspecialchars($dokumen['file_path']); ?>"
                                                    target="_blank"
                                                    class="flex items-center justify-between gap-3 bg-white rounded-xl border border-[#EEE7DC] px-4 py-3 hover:border-[#B79A62] transition"
                                                >

                                                    <div class="flex items-center gap-3 min-w-0">

                                                        <div class="w-9 h-9 rounded-lg bg-[#F8F5EF] text-[#B79A62] flex items-center justify-center flex-shrink-0">

                                                            <svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                class="w-4 h-4"
                                                                fill="none"
                                                                viewBox="0 0 24 24"
                                                                stroke="currentColor"
                                                                stroke-width="1.7"
                                                            >

                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z"
                                                                />

                                                                <path
                                                                    stroke-linecap="round"
                                                                    d="M14 3v6h5"
                                                                />

                                                            </svg>

                                                        </div>


                                                        <div class="min-w-0">

                                                            <p class="text-xs font-semibold truncate">

                                                                <?php
                                                                echo htmlspecialchars(
                                                                    $dokumen['nama_file']
                                                                );
                                                                ?>

                                                            </p>

                                                            <p class="text-[10px] text-muted">
                                                                Dokumen persyaratan
                                                            </p>

                                                        </div>

                                                    </div>


                                                    <span class="text-[10px] font-semibold text-[#8B7145] flex-shrink-0">
                                                        Lihat
                                                    </span>

                                                </a>


                                            <?php endwhile; ?>


                                        </div>

                                    </div>

                                <?php endif; ?>


                            </div>

                        </article>


                    <?php endforeach; ?>


                </div>


            <?php else: ?>


                <!-- EMPTY -->

                <section class="bg-white/90 rounded-[28px] border border-white shadow-soft p-12 text-center">

                    <div class="w-20 h-20 mx-auto rounded-3xl bg-gradient-to-br from-[#F8F5EF] to-[#E9E0D2] text-[#B79A62] flex items-center justify-center mb-5">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-9 h-9"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.5"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m-7-8h8m3 12H7a2 2 0 01-2-2V6a2 2 0 012-2h7l5 5v9a2 2 0 01-2 2z"
                            />

                        </svg>

                    </div>


                    <h3 class="font-display text-2xl font-semibold">
                        Belum ada pengajuan
                    </h3>


                    <p class="text-sm text-muted mt-2 max-w-md mx-auto leading-6">

                        Anda belum mengajukan layanan administrasi.
                        Silakan pilih layanan yang tersedia untuk membuat
                        pengajuan pertama Anda.

                    </p>


                    <a
                        href="layanan.php"
                        class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-[#282522] text-white text-sm font-semibold hover:bg-[#51473E] transition"
                    >

                        Lihat Layanan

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

                    </a>

                </section>


            <?php endif; ?>


        </section>


    </div>


    <!-- FOOTER -->

    <footer class="px-5 lg:px-8 pb-6">

        <div class="max-w-[1450px] mx-auto text-center">

            <p class="text-xs text-muted">

                © <?php echo date("Y"); ?> SIPAKAR · Sistem Informasi
                Pelayanan Masyarakat Desa Karangrejo

            </p>

        </div>

    </footer>


</main>

</div>


<script>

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

</script>


</body>

</html>