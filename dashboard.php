<?php
session_start();
include "koneksi.php";

/* Cek login */
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: login.php");
    exit;
}

/* Pastikan hanya masyarakat yang bisa masuk */
if ($_SESSION['role'] != 'masyarakat') {
    header("Location: admin/dashboard.php");
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];
$nama = $_SESSION['nama'];

/* Ambil jumlah layanan */
$query_layanan = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM pelayanan"
);

$data_layanan = mysqli_fetch_assoc($query_layanan);
$total_layanan = $data_layanan['total'];

/* Ambil jumlah pengajuan pengguna */
$query_pengajuan = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM pengajuan
     WHERE id_pengguna = '$id_pengguna'"
);

$data_pengajuan = mysqli_fetch_assoc($query_pengajuan);
$total_pengajuan = $data_pengajuan['total'];

/* Ambil jumlah pengajuan yang masih diproses */
$query_proses = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM pengajuan
     WHERE id_pengguna = '$id_pengguna'
     AND status IN ('Diajukan', 'Diproses')"
);

$data_proses = mysqli_fetch_assoc($query_proses);
$total_proses = $data_proses['total'];

/* Ambil 5 pengajuan terbaru */
$query_terbaru = mysqli_query(
    $koneksi,
    "SELECT
        pengajuan.*,
        pelayanan.nama_pelayanan
     FROM pengajuan
     INNER JOIN pelayanan
        ON pengajuan.id_pelayanan = pelayanan.id_pelayanan
     WHERE pengajuan.id_pengguna = '$id_pengguna'
     ORDER BY pengajuan.id_pengajuan DESC
     LIMIT 5"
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

    <title>Dashboard | SIPAKAR Desa Karangrejo</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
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

        .text-gradient {

            background:
                linear-gradient(
                    90deg,
                    #8f7443,
                    #c2a66d,
                    #6f5a39
                );

            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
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


<!-- Background -->

<div class="fixed inset-0 pointer-events-none overflow-hidden">

    <div
        class="absolute -top-40 -right-40 w-[500px] h-[500px] rounded-full bg-[#D8C59B]/15 blur-3xl"
    ></div>

    <div
        class="absolute bottom-0 -left-40 w-[450px] h-[450px] rounded-full bg-[#B79A62]/10 blur-3xl"
    ></div>

    <div class="absolute inset-0 hero-grid"></div>

</div>


<!-- MAIN WRAPPER -->

<div class="relative min-h-screen">


    <!-- SIDEBAR -->

    <aside
        id="sidebar"
        class="fixed z-50 left-0 top-0 h-screen w-[270px] bg-white/90 backdrop-blur-xl border-r border-[#E9E0D2] transform -translate-x-full lg:translate-x-0 transition-transform duration-300"
    >

        <div class="h-full flex flex-col p-5">


            <!-- Logo -->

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


            <!-- Menu -->

            <p class="text-[10px] uppercase tracking-[.18em] font-semibold text-[#A09890] px-3 mb-3">
                Menu Utama
            </p>


            <nav class="space-y-1">


                <!-- Dashboard -->

                <a
                    href="dashboard.php"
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
                            d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1v-10.5z"
                        />
                    </svg>

                    Dashboard

                </a>


                <!-- Layanan -->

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


                <!-- Pengajuan -->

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


                <!-- Status -->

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


            <!-- Spacer -->

            <div class="flex-1"></div>


            <!-- User -->

            <div class="border-t border-[#EEE9E1] pt-4">


                <div class="flex items-center gap-3 px-2 mb-3">

                    <div class="w-10 h-10 rounded-full bg-[#282522] text-white flex items-center justify-center font-semibold text-sm">

                        <?php echo strtoupper(substr($nama, 0, 1)); ?>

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


    <!-- Overlay Mobile -->

    <div
        id="overlay"
        onclick="toggleSidebar()"
        class="fixed inset-0 bg-black/30 z-40 hidden lg:hidden"
    ></div>


    <!-- CONTENT -->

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
                            Dashboard Masyarakat
                        </p>

                        <h1 class="font-display text-xl sm:text-2xl font-semibold">
                            Selamat datang, <?php echo htmlspecialchars($nama); ?>
                        </h1>

                    </div>

                </div>


                <div class="hidden sm:flex items-center gap-3">

                    <div class="text-right">

                        <p class="text-xs text-muted">
                            Desa Karangrejo
                        </p>

                        <p class="text-sm font-semibold">
                            Kecamatan Manyar
                        </p>

                    </div>

                    <div class="w-10 h-10 rounded-xl bg-[#282522] text-white flex items-center justify-center font-semibold">

                        <?php echo strtoupper(substr($nama, 0, 1)); ?>

                    </div>

                </div>

            </div>

        </header>


        <!-- DASHBOARD -->

        <div class="px-5 lg:px-8 py-8 max-w-[1500px]">


            <!-- HERO -->

            <section class="relative overflow-hidden rounded-[28px] bg-[#282522] text-white p-7 sm:p-9 mb-7 shadow-card">

                <div class="absolute -right-20 -top-32 w-80 h-80 rounded-full bg-[#B79A62]/20 blur-3xl"></div>

                <div class="absolute -left-20 -bottom-40 w-80 h-80 rounded-full bg-[#D8C59B]/10 blur-3xl"></div>


                <div class="relative max-w-2xl">

                    <div class="inline-flex items-center gap-2 text-xs text-[#D8C59B] mb-4">

                        <span class="w-2 h-2 rounded-full bg-[#B79A62]"></span>

                        SIPAKAR · Sistem Informasi Pelayanan Masyarakat

                    </div>


                    <h2 class="font-display text-3xl sm:text-4xl leading-tight font-semibold">

                        Urusan administrasi desa
                        <br>

                        <span class="text-[#D8C59B]">
                            lebih mudah dari sini.
                        </span>

                    </h2>


                    <p class="text-white/60 text-sm leading-6 mt-4 max-w-xl">

                        Ajukan layanan administrasi secara online,
                        unggah dokumen yang diperlukan, dan pantau
                        perkembangan pengajuan Anda melalui satu sistem.

                    </p>


                    <div class="flex flex-wrap gap-3 mt-6">

                        <a
                            href="pengajuan.php"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white text-[#282522] text-sm font-semibold hover:bg-[#F8F5EF] transition"
                        >

                            Buat Pengajuan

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


                        <a
                            href="layanan.php"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-white/15 text-white text-sm font-medium hover:bg-white/10 transition"
                        >

                            Lihat Layanan

                        </a>

                    </div>

                </div>

            </section>


            <!-- STATISTICS -->

            <section class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">


                <!-- Layanan -->

                <div class="bg-white/85 rounded-2xl p-5 border border-white shadow-soft">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-xs text-muted">
                                Layanan Tersedia
                            </p>

                            <p class="text-3xl font-semibold mt-2">
                                <?php echo $total_layanan; ?>
                            </p>

                            <p class="text-xs text-muted mt-1">
                                Jenis pelayanan desa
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


                <!-- Pengajuan -->

                <div class="bg-white/85 rounded-2xl p-5 border border-white shadow-soft">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-xs text-muted">
                                Total Pengajuan
                            </p>

                            <p class="text-3xl font-semibold mt-2">
                                <?php echo $total_pengajuan; ?>
                            </p>

                            <p class="text-xs text-muted mt-1">
                                Pengajuan Anda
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
                                    d="M12 5v14m-7-7h14"
                                />
                            </svg>

                        </div>

                    </div>

                </div>


                <!-- Proses -->

                <div class="bg-white/85 rounded-2xl p-5 border border-white shadow-soft">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="text-xs text-muted">
                                Sedang Diproses
                            </p>

                            <p class="text-3xl font-semibold mt-2">
                                <?php echo $total_proses; ?>
                            </p>

                            <p class="text-xs text-muted mt-1">
                                Menunggu pemeriksaan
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
                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                />

                                <path
                                    stroke-linecap="round"
                                    d="M12 7v5l3 2"
                                />

                            </svg>

                        </div>

                    </div>

                </div>

            </section>


            <!-- CONTENT GRID -->

            <section class="grid xl:grid-cols-3 gap-6">


                <!-- RECENT APPLICATION -->

                <div class="xl:col-span-2 bg-white/85 rounded-2xl border border-white shadow-soft overflow-hidden">

                    <div class="px-6 py-5 border-b border-[#EEE9E1] flex items-center justify-between">

                        <div>

                            <h3 class="font-semibold">
                                Pengajuan Terbaru
                            </h3>

                            <p class="text-xs text-muted mt-1">
                                Riwayat pengajuan layanan Anda
                            </p>

                        </div>

                        <a
                            href="status.php"
                            class="text-xs font-semibold text-[#8B7145] hover:text-[#282522]"
                        >
                            Lihat semua
                        </a>

                    </div>


                    <div class="overflow-x-auto">

                        <table class="w-full text-sm">

                            <thead>

                                <tr class="bg-[#FAF9F6] text-xs text-muted">

                                    <th class="text-left px-6 py-3 font-semibold">
                                        Layanan
                                    </th>

                                    <th class="text-left px-6 py-3 font-semibold">
                                        Tanggal
                                    </th>

                                    <th class="text-left px-6 py-3 font-semibold">
                                        Status
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-[#EEE9E1]">

                                <?php if (mysqli_num_rows($query_terbaru) > 0): ?>

                                    <?php while ($row = mysqli_fetch_assoc($query_terbaru)): ?>

                                        <?php

                                        $status = $row['status'];

                                        if ($status == 'Diajukan') {
                                            $status_class = 'bg-[#F8F5EF] text-[#8B7145]';
                                        } elseif ($status == 'Diproses') {
                                            $status_class = 'bg-blue-50 text-blue-600';
                                        } elseif ($status == 'Selesai') {
                                            $status_class = 'bg-green-50 text-green-600';
                                        } else {
                                            $status_class = 'bg-red-50 text-red-600';
                                        }

                                        ?>

                                        <tr class="hover:bg-[#FCFBF9] transition">

                                            <td class="px-6 py-4">

                                                <p class="font-medium">
                                                    <?php echo htmlspecialchars($row['nama_pelayanan']); ?>
                                                </p>

                                                <p class="text-[11px] text-muted mt-1">
                                                    Pengajuan #<?php echo $row['id_pengajuan']; ?>
                                                </p>

                                            </td>

                                            <td class="px-6 py-4 text-muted">

                                                <?php
                                                echo date(
                                                    'd M Y',
                                                    strtotime($row['tanggal_pengajuan'])
                                                );
                                                ?>

                                            </td>

                                            <td class="px-6 py-4">

                                                <span class="inline-flex px-3 py-1.5 rounded-full text-[11px] font-semibold <?php echo $status_class; ?>">

                                                    <?php echo htmlspecialchars($status); ?>

                                                </span>

                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>

                                        <td
                                            colspan="3"
                                            class="px-6 py-12 text-center"
                                        >

                                            <div class="w-12 h-12 mx-auto rounded-xl bg-[#F8F5EF] flex items-center justify-center text-[#B79A62] mb-3">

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

                                            <p class="font-medium text-sm">
                                                Belum ada pengajuan
                                            </p>

                                            <p class="text-xs text-muted mt-1">
                                                Anda belum melakukan pengajuan layanan.
                                            </p>

                                            <a
                                                href="pengajuan.php"
                                                class="inline-block mt-4 px-4 py-2.5 rounded-lg bg-[#282522] text-white text-xs font-semibold"
                                            >
                                                Buat Pengajuan
                                            </a>

                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>


                <!-- QUICK ACTION -->

                <div class="space-y-6">


                    <!-- Quick Menu -->

                    <div class="bg-white/85 rounded-2xl border border-white shadow-soft p-6">

                        <h3 class="font-semibold">
                            Akses Cepat
                        </h3>

                        <p class="text-xs text-muted mt-1 mb-5">
                            Menu yang sering digunakan
                        </p>


                        <div class="space-y-3">


                            <a
                                href="layanan.php"
                                class="flex items-center gap-4 p-3 rounded-xl bg-[#FAF9F6] hover:bg-[#F8F5EF] transition"
                            >

                                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-[#B79A62]">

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
                                            d="M9 12h6m-6 4h6m-7-8h8"
                                        />

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M7 4h7l5 5v9a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"
                                        />

                                    </svg>

                                </div>

                                <div>

                                    <p class="text-sm font-semibold">
                                        Layanan Desa
                                    </p>

                                    <p class="text-[11px] text-muted">
                                        Lihat layanan tersedia
                                    </p>

                                </div>

                            </a>


                            <a
                                href="pengajuan.php"
                                class="flex items-center gap-4 p-3 rounded-xl bg-[#FAF9F6] hover:bg-[#F8F5EF] transition"
                            >

                                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-[#B79A62]">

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

                                </div>

                                <div>

                                    <p class="text-sm font-semibold">
                                        Buat Pengajuan
                                    </p>

                                    <p class="text-[11px] text-muted">
                                        Ajukan layanan baru
                                    </p>

                                </div>

                            </a>


                            <a
                                href="status.php"
                                class="flex items-center gap-4 p-3 rounded-xl bg-[#FAF9F6] hover:bg-[#F8F5EF] transition"
                            >

                                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-[#B79A62]">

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

                                </div>

                                <div>

                                    <p class="text-sm font-semibold">
                                        Status Pengajuan
                                    </p>

                                    <p class="text-[11px] text-muted">
                                        Pantau pengajuan Anda
                                    </p>

                                </div>

                            </a>

                        </div>

                    </div>


                    <!-- Information -->

                    <div class="rounded-2xl bg-gradient-to-br from-[#E9E0D2] to-[#F8F5EF] border border-white p-6">

                        <div class="flex items-center gap-3 mb-4">

                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-[#B79A62]">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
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

                            <p class="font-semibold text-sm">
                                Informasi
                            </p>

                        </div>

                        <p class="text-xs text-[#6F665F] leading-5">

                            Pastikan dokumen persyaratan yang Anda unggah
                            sudah sesuai sebelum mengirimkan pengajuan.

                        </p>

                    </div>

                </div>

            </section>


        </div>


        <!-- FOOTER -->

        <footer class="px-5 lg:px-8 pb-6">

            <div class="max-w-[1500px] mx-auto text-center">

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

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');

}

</script>


</body>

</html>