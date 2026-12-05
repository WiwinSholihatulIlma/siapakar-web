<?php
session_start();
include "../koneksi.php";

// Cek login
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../login.php");
    exit;
}

// Hanya perangkat desa
if ($_SESSION['role'] != 'perangkat_desa') {
    header("Location: ../dashboard.php");
    exit;
}

// Ambil statistik
$query_total = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM pengajuan
");
$total = mysqli_fetch_assoc($query_total)['total'];

$query_diajukan = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM pengajuan 
    WHERE status = 'Diajukan'
");
$diajukan = mysqli_fetch_assoc($query_diajukan)['total'];

$query_diproses = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM pengajuan 
    WHERE status = 'Diproses'
");
$diproses = mysqli_fetch_assoc($query_diproses)['total'];

$query_selesai = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM pengajuan 
    WHERE status = 'Selesai'
");
$selesai = mysqli_fetch_assoc($query_selesai)['total'];

// Pengajuan terbaru
$query_terbaru = mysqli_query($koneksi, "
    SELECT 
        pengajuan.*,
        pengguna.nama,
        pelayanan.nama_pelayanan
    FROM pengajuan
    JOIN pengguna 
        ON pengajuan.id_pengguna = pengguna.id_pengguna
    JOIN pelayanan 
        ON pengajuan.id_pelayanan = pelayanan.id_pelayanan
    ORDER BY pengajuan.id_pengajuan DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Perangkat Desa | SIPAKAR</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>

        body {
            font-family: 'DM Sans', sans-serif;
            background:
                radial-gradient(circle at 10% 10%, rgba(183,154,98,.10), transparent 30%),
                radial-gradient(circle at 90% 20%, rgba(216,197,155,.15), transparent 28%),
                linear-gradient(135deg, #F8F5EF 0%, #FFFDFC 45%, #EDE3D3 100%);
            color: #282522;
        }

        .font-display {
            font-family: 'Playfair Display', serif;
        }

        .glass {
            background: rgba(255,255,255,.72);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255,255,255,.7);
        }

        .sidebar {
            background: linear-gradient(
                160deg,
                #282522 0%,
                #3b332c 55%,
                #51473E 100%
            );
        }

        .gold-gradient {
            background: linear-gradient(
                135deg,
                #B79A62,
                #D8C59B
            );
        }

        .stat-card {
            transition: all .3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(40,37,34,.10);
        }

        .menu-active {
            background: rgba(216,197,155,.16);
            border: 1px solid rgba(216,197,155,.20);
        }

        .status {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-diajukan {
            background: #F5EAD7;
            color: #8B6A35;
        }

        .status-diproses {
            background: #E9EEF4;
            color: #526579;
        }

        .status-selesai {
            background: #E6F0E8;
            color: #55725C;
        }

        .status-ditolak {
            background: #F5E5E3;
            color: #965C55;
        }

    </style>
</head>

<body class="min-h-screen">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="sidebar fixed left-0 top-0 z-50 h-screen w-72 text-white">

        <div class="flex h-full flex-col">

            <!-- LOGO -->
            <div class="flex items-center gap-3 px-7 py-7 border-b border-white/10">

                <div class="h-12 w-12 overflow-hidden rounded-2xl bg-white p-1 shadow-lg">
                    <img
                        src="../assets/logo-desa.jpg"
                        alt="Logo Desa Karangrejo"
                        class="h-full w-full object-cover rounded-xl"
                    >
                </div>

                <div>
                    <p class="font-display text-lg font-semibold">
                        SIPAKAR
                    </p>

                    <p class="text-xs text-white/55">
                        Desa Karangrejo
                    </p>
                </div>

            </div>


            <!-- MENU -->
            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="px-4 pb-3 text-[10px] font-bold uppercase tracking-[.22em] text-white/35">
                    Menu Utama
                </p>

                <a
                    href="dashboard.php"
                    class="menu-active flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-semibold"
                >
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10">
                        ⌂
                    </span>

                    Dashboard
                </a>

                <a
                    href="pengajuan.php"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-medium text-white/65 transition hover:bg-white/10 hover:text-white"
                >
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5">
                        ▣
                    </span>

                    Data Pengajuan
                </a>

                <div class="pt-6">
                    <p class="px-4 pb-3 text-[10px] font-bold uppercase tracking-[.22em] text-white/35">
                        Sistem
                    </p>

                    <a
                        href="../index.php"
                        class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-medium text-white/65 transition hover:bg-white/10 hover:text-white"
                    >
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5">
                            ◇
                        </span>

                        Lihat Website
                    </a>

                    <a
                        href="../logout.php"
                        class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-medium text-white/65 transition hover:bg-red-500/10 hover:text-red-200"
                    >
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5">
                            ↪
                        </span>

                        Keluar
                    </a>
                </div>

            </nav>


            <!-- PROFILE -->
            <div class="border-t border-white/10 p-5">

                <div class="rounded-2xl bg-white/5 p-4">

                    <p class="text-[10px] uppercase tracking-[.18em] text-white/35">
                        Login sebagai
                    </p>

                    <p class="mt-1 truncate text-sm font-semibold">
                        <?= htmlspecialchars($_SESSION['nama']); ?>
                    </p>

                    <p class="mt-1 text-xs text-white/45">
                        Perangkat Desa
                    </p>

                </div>

            </div>

        </div>

    </aside>


    <!-- MAIN -->
    <main class="ml-72 min-h-screen flex-1">

        <!-- TOPBAR -->
        <header class="sticky top-0 z-40 border-b border-black/5 bg-[#F8F5EF]/80 backdrop-blur-xl">

            <div class="flex items-center justify-between px-8 py-5">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-[.18em] text-[#B79A62]">
                        Panel Perangkat Desa
                    </p>

                    <h1 class="font-display mt-1 text-2xl font-semibold text-[#282522]">
                        Dashboard
                    </h1>
                </div>


                <div class="flex items-center gap-3">

                    <div class="hidden rounded-2xl border border-black/5 bg-white/70 px-4 py-2.5 text-right sm:block">

                        <p class="text-xs text-[#827970]">
                            Selamat datang
                        </p>

                        <p class="text-sm font-semibold text-[#282522]">
                            <?= htmlspecialchars($_SESSION['nama']); ?>
                        </p>

                    </div>

                    <div class="gold-gradient flex h-11 w-11 items-center justify-center rounded-2xl font-display font-bold text-white shadow-lg">
                        <?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                    </div>

                </div>

            </div>

        </header>


        <div class="px-8 py-8">


            <!-- WELCOME -->
            <section class="relative overflow-hidden rounded-[2rem] bg-[#282522] p-8 text-white shadow-2xl">

                <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-[#B79A62]/20 blur-3xl"></div>

                <div class="absolute -bottom-28 left-1/3 h-72 w-72 rounded-full bg-[#D8C59B]/10 blur-3xl"></div>

                <div class="relative">

                    <p class="text-xs font-semibold uppercase tracking-[.22em] text-[#D8C59B]">
                        SIPAKAR
                    </p>

                    <h2 class="font-display mt-3 max-w-2xl text-3xl font-semibold leading-tight">
                        Kelola pelayanan masyarakat
                        <span class="text-[#D8C59B]">
                            dengan lebih mudah.
                        </span>
                    </h2>

                    <p class="mt-4 max-w-xl text-sm leading-7 text-white/60">
                        Pantau pengajuan masyarakat, periksa dokumen,
                        dan perbarui status pelayanan melalui satu sistem
                        yang terintegrasi.
                    </p>

                </div>

            </section>


            <!-- STATISTIK -->
            <section class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

                <!-- TOTAL -->
                <div class="stat-card glass rounded-[1.5rem] p-6 shadow-sm">

                    <div class="flex items-start justify-between">

                        <div>
                            <p class="text-sm text-[#827970]">
                                Total Pengajuan
                            </p>

                            <p class="mt-3 font-display text-4xl font-semibold">
                                <?= $total; ?>
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F1EBDD] text-[#9B7D46]">
                            ▣
                        </div>

                    </div>

                    <p class="mt-5 text-xs text-[#827970]">
                        Seluruh pengajuan masyarakat
                    </p>

                </div>


                <!-- DIAJUKAN -->
                <div class="stat-card glass rounded-[1.5rem] p-6 shadow-sm">

                    <div class="flex items-start justify-between">

                        <div>
                            <p class="text-sm text-[#827970]">
                                Menunggu
                            </p>

                            <p class="mt-3 font-display text-4xl font-semibold">
                                <?= $diajukan; ?>
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F5EAD7] text-[#8B6A35]">
                            !
                        </div>

                    </div>

                    <p class="mt-5 text-xs text-[#827970]">
                        Perlu diperiksa
                    </p>

                </div>


                <!-- DIPROSES -->
                <div class="stat-card glass rounded-[1.5rem] p-6 shadow-sm">

                    <div class="flex items-start justify-between">

                        <div>
                            <p class="text-sm text-[#827970]">
                                Diproses
                            </p>

                            <p class="mt-3 font-display text-4xl font-semibold">
                                <?= $diproses; ?>
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#E9EEF4] text-[#526579]">
                            ◷
                        </div>

                    </div>

                    <p class="mt-5 text-xs text-[#827970]">
                        Sedang ditangani
                    </p>

                </div>


                <!-- SELESAI -->
                <div class="stat-card glass rounded-[1.5rem] p-6 shadow-sm">

                    <div class="flex items-start justify-between">

                        <div>
                            <p class="text-sm text-[#827970]">
                                Selesai
                            </p>

                            <p class="mt-3 font-display text-4xl font-semibold">
                                <?= $selesai; ?>
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#E6F0E8] text-[#55725C]">
                            ✓
                        </div>

                    </div>

                    <p class="mt-5 text-xs text-[#827970]">
                        Pengajuan telah selesai
                    </p>

                </div>

            </section>


            <!-- PENGAJUAN TERBARU -->
            <section class="mt-8">

                <div class="mb-5 flex items-end justify-between">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[.18em] text-[#B79A62]">
                            Aktivitas
                        </p>

                        <h2 class="font-display mt-1 text-2xl font-semibold">
                            Pengajuan Terbaru
                        </h2>
                    </div>

                    <a
                        href="pengajuan.php"
                        class="text-sm font-semibold text-[#9B7D46] hover:text-[#282522]"
                    >
                        Lihat semua →
                    </a>

                </div>


                <div class="glass overflow-hidden rounded-[1.5rem] shadow-sm">

                    <?php if (mysqli_num_rows($query_terbaru) > 0): ?>

                        <div class="overflow-x-auto">

                            <table class="w-full min-w-[700px]">

                                <thead class="border-b border-black/5 bg-white/40">

                                    <tr>

                                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#827970]">
                                            Masyarakat
                                        </th>

                                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#827970]">
                                            Pelayanan
                                        </th>

                                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#827970]">
                                            Tanggal
                                        </th>

                                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#827970]">
                                            Status
                                        </th>

                                    </tr>

                                </thead>


                                <tbody class="divide-y divide-black/5">

                                    <?php while ($data = mysqli_fetch_assoc($query_terbaru)): ?>

                                        <?php

                                        $status = $data['status'];

                                        $status_class = 'status-diajukan';

                                        if ($status == 'Diproses') {
                                            $status_class = 'status-diproses';
                                        }

                                        if ($status == 'Selesai') {
                                            $status_class = 'status-selesai';
                                        }

                                        if ($status == 'Ditolak') {
                                            $status_class = 'status-ditolak';
                                        }

                                        ?>

                                        <tr class="transition hover:bg-white/60">

                                            <td class="px-6 py-5">

                                                <p class="font-semibold text-[#282522]">
                                                    <?= htmlspecialchars($data['nama']); ?>
                                                </p>

                                            </td>


                                            <td class="px-6 py-5">

                                                <p class="text-sm text-[#51473E]">
                                                    <?= htmlspecialchars($data['nama_pelayanan']); ?>
                                                </p>

                                            </td>


                                            <td class="px-6 py-5">

                                                <p class="text-sm text-[#827970]">
                                                    <?= date('d M Y', strtotime($data['tanggal_pengajuan'])); ?>
                                                </p>

                                            </td>


                                            <td class="px-6 py-5">

                                                <span class="status <?= $status_class; ?>">
                                                    <?= htmlspecialchars($status); ?>
                                                </span>

                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php else: ?>

                        <div class="px-6 py-16 text-center">

                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#F1EBDD] text-2xl text-[#9B7D46]">
                                ▣
                            </div>

                            <h3 class="mt-5 font-display text-xl font-semibold">
                                Belum ada pengajuan
                            </h3>

                            <p class="mt-2 text-sm text-[#827970]">
                                Pengajuan masyarakat akan muncul di halaman ini.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </section>


            <!-- FOOTER -->
            <footer class="mt-10 border-t border-black/5 py-6">

                <div class="flex flex-col justify-between gap-2 text-xs text-[#827970] sm:flex-row">

                    <p>
                        © <?= date('Y'); ?> SIPAKAR — Desa Karangrejo
                    </p>

                    <p>
                        Sistem Informasi Pelayanan Masyarakat
                    </p>

                </div>

            </footer>

        </div>

    </main>

</div>

</body>
</html>