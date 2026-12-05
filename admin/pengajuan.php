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

// Ambil seluruh pengajuan
$query = mysqli_query($koneksi, "
    SELECT 
        pengajuan.*,
        pengguna.nama,
        pengguna.NIK,
        pengguna.email,
        pelayanan.nama_pelayanan
    FROM pengajuan
    JOIN pengguna 
        ON pengajuan.id_pengguna = pengguna.id_pengguna
    JOIN pelayanan 
        ON pengajuan.id_pelayanan = pelayanan.id_pelayanan
    ORDER BY pengajuan.id_pengajuan DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pengajuan | SIPAKAR</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>

        body {
            font-family: 'DM Sans', sans-serif;

            background:
                radial-gradient(
                    circle at 10% 10%,
                    rgba(183,154,98,.10),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 90% 20%,
                    rgba(216,197,155,.15),
                    transparent 28%
                ),
                linear-gradient(
                    135deg,
                    #F8F5EF 0%,
                    #FFFDFC 45%,
                    #EDE3D3 100%
                );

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
            background:
                linear-gradient(
                    160deg,
                    #282522 0%,
                    #3b332c 55%,
                    #51473E 100%
                );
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
            white-space: nowrap;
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

        .table-row {
            transition: all .2s ease;
        }

        .table-row:hover {
            background: rgba(255,255,255,.65);
        }

    </style>

</head>


<body class="min-h-screen">


<div class="flex min-h-screen">


    <!-- SIDEBAR -->

    <aside class="sidebar fixed left-0 top-0 z-50 h-screen w-72 text-white">

        <div class="flex h-full flex-col">


            <!-- LOGO -->

            <div class="flex items-center gap-3 border-b border-white/10 px-7 py-7">

                <div class="h-12 w-12 overflow-hidden rounded-2xl bg-white p-1 shadow-lg">

                    <img
                        src="../assets/logo-desa.jpg"
                        alt="Logo Desa Karangrejo"
                        class="h-full w-full rounded-xl object-cover"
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

            <nav class="flex-1 space-y-2 px-4 py-6">

                <p class="px-4 pb-3 text-[10px] font-bold uppercase tracking-[.22em] text-white/35">
                    Menu Utama
                </p>


                <a
                    href="dashboard.php"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-medium text-white/65 transition hover:bg-white/10 hover:text-white"
                >

                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5">
                        ⌂
                    </span>

                    Dashboard

                </a>


                <a
                    href="pengajuan.php"
                    class="menu-active flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-semibold"
                >

                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10">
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

                    <h1 class="font-display mt-1 text-2xl font-semibold">
                        Data Pengajuan
                    </h1>

                </div>


                <div class="flex items-center gap-3">

                    <div class="hidden rounded-2xl border border-black/5 bg-white/70 px-4 py-2.5 text-right sm:block">

                        <p class="text-xs text-[#827970]">
                            Selamat datang
                        </p>

                        <p class="text-sm font-semibold">
                            <?= htmlspecialchars($_SESSION['nama']); ?>
                        </p>

                    </div>


                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#B79A62] font-display font-bold text-white shadow-lg">

                        <?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?>

                    </div>

                </div>

            </div>

        </header>



        <!-- CONTENT -->

        <div class="px-8 py-8">


            <!-- HEADER -->

            <section class="mb-7">

                <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-[.18em] text-[#B79A62]">
                            Manajemen Pelayanan
                        </p>

                        <h2 class="font-display mt-2 text-3xl font-semibold">
                            Pengajuan Masyarakat
                        </h2>

                        <p class="mt-2 max-w-2xl text-sm leading-6 text-[#827970]">
                            Kelola dan periksa pengajuan pelayanan yang
                            dikirim oleh masyarakat Desa Karangrejo.
                        </p>

                    </div>


                    <div class="rounded-2xl border border-black/5 bg-white/70 px-5 py-3">

                        <p class="text-xs text-[#827970]">
                            Total pengajuan
                        </p>

                        <p class="mt-1 font-display text-2xl font-semibold">
                            <?= mysqli_num_rows($query); ?>
                        </p>

                    </div>

                </div>

            </section>



            <!-- TABLE -->

            <section class="glass overflow-hidden rounded-[1.7rem] shadow-sm">


                <?php if (mysqli_num_rows($query) > 0): ?>


                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[950px]">


                            <!-- HEADER TABLE -->

                            <thead class="border-b border-black/5 bg-white/45">

                                <tr>

                                    <th class="px-6 py-5 text-left text-xs font-bold uppercase tracking-wider text-[#827970]">
                                        Pemohon
                                    </th>

                                    <th class="px-6 py-5 text-left text-xs font-bold uppercase tracking-wider text-[#827970]">
                                        Pelayanan
                                    </th>

                                    <th class="px-6 py-5 text-left text-xs font-bold uppercase tracking-wider text-[#827970]">
                                        Tanggal
                                    </th>

                                    <th class="px-6 py-5 text-left text-xs font-bold uppercase tracking-wider text-[#827970]">
                                        Status
                                    </th>

                                    <th class="px-6 py-5 text-center text-xs font-bold uppercase tracking-wider text-[#827970]">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>



                            <!-- BODY -->

                            <tbody class="divide-y divide-black/5">


                                <?php while ($data = mysqli_fetch_assoc($query)): ?>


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


                                    <tr class="table-row">


                                        <!-- PEMOHON -->

                                        <td class="px-6 py-5">

                                            <div class="flex items-center gap-3">

                                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#F1EBDD] font-display font-bold text-[#9B7D46]">

                                                    <?= strtoupper(substr($data['nama'], 0, 1)); ?>

                                                </div>


                                                <div>

                                                    <p class="font-semibold">
                                                        <?= htmlspecialchars($data['nama']); ?>
                                                    </p>

                                                    <p class="mt-1 text-xs text-[#827970]">
                                                        <?= htmlspecialchars($data['email']); ?>
                                                    </p>

                                                </div>

                                            </div>

                                        </td>



                                        <!-- PELAYANAN -->

                                        <td class="px-6 py-5">

                                            <p class="max-w-[220px] text-sm font-medium text-[#51473E]">

                                                <?= htmlspecialchars($data['nama_pelayanan']); ?>

                                            </p>

                                        </td>



                                        <!-- TANGGAL -->

                                        <td class="px-6 py-5">

                                            <p class="text-sm text-[#827970]">

                                                <?= date(
                                                    'd M Y',
                                                    strtotime($data['tanggal_pengajuan'])
                                                ); ?>

                                            </p>

                                        </td>



                                        <!-- STATUS -->

                                        <td class="px-6 py-5">

                                            <span class="status <?= $status_class; ?>">

                                                <?= htmlspecialchars($status); ?>

                                            </span>

                                        </td>



                                        <!-- AKSI -->

                                        <td class="px-6 py-5 text-center">

                                            <a
                                                href="proses.php?id=<?= $data['id_pengajuan']; ?>"
                                                class="inline-flex items-center gap-2 rounded-xl bg-[#282522] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#51473E]"
                                            >

                                                Lihat Detail
                                                <span>→</span>

                                            </a>

                                        </td>


                                    </tr>


                                <?php endwhile; ?>


                            </tbody>

                        </table>

                    </div>


                <?php else: ?>


                    <!-- EMPTY -->

                    <div class="px-6 py-20 text-center">

                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-[1.5rem] bg-[#F1EBDD] text-3xl text-[#9B7D46]">

                            ▣

                        </div>


                        <h3 class="font-display mt-6 text-2xl font-semibold">

                            Belum Ada Pengajuan

                        </h3>


                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#827970]">

                            Saat masyarakat mengirimkan pengajuan pelayanan,
                            data tersebut akan muncul di halaman ini.

                        </p>

                    </div>


                <?php endif; ?>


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