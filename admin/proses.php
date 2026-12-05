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

// Cek ID pengajuan
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: pengajuan.php");
    exit;
}

$id_pengajuan = intval($_GET['id']);


// ======================================================
// PROSES PERUBAHAN STATUS
// ======================================================

if (isset($_POST['ubah_status'])) {

    $status_baru = mysqli_real_escape_string(
        $koneksi,
        $_POST['status']
    );

    $catatan = mysqli_real_escape_string(
        $koneksi,
        $_POST['catatan']
    );

    // Update pengajuan
    $update = mysqli_query($koneksi, "
        UPDATE pengajuan
        SET 
            status = '$status_baru',
            catatan = '$catatan'
        WHERE id_pengajuan = '$id_pengajuan'
    ");

    if ($update) {

        // Simpan perubahan ke riwayat
        mysqli_query($koneksi, "
            INSERT INTO riwayat
            (
                id_pengajuan,
                status,
                tanggal,
                catatan
            )
            VALUES
            (
                '$id_pengajuan',
                '$status_baru',
                NOW(),
                '$catatan'
            )
        ");

        header(
            "Location: proses.php?id=" .
            $id_pengajuan .
            "&success=1"
        );

        exit;
    }
}


// ======================================================
// AMBIL DATA PENGAJUAN
// ======================================================

$query = mysqli_query($koneksi, "
    SELECT
        pengajuan.*,
        pengguna.nama,
        pengguna.NIK,
        pengguna.email,
        pelayanan.nama_pelayanan,
        pelayanan.deskripsi,
        pelayanan.persyaratan
    FROM pengajuan

    JOIN pengguna
        ON pengajuan.id_pengguna =
           pengguna.id_pengguna

    JOIN pelayanan
        ON pengajuan.id_pelayanan =
           pelayanan.id_pelayanan

    WHERE pengajuan.id_pengajuan =
          '$id_pengajuan'
");


if (mysqli_num_rows($query) == 0) {
    header("Location: pengajuan.php");
    exit;
}

$data = mysqli_fetch_assoc($query);


// ======================================================
// AMBIL DOKUMEN
// ======================================================

$query_dokumen = mysqli_query($koneksi, "
    SELECT *
    FROM dokumen
    WHERE id_pengajuan =
          '$id_pengajuan'
    ORDER BY id_dokumen ASC
");


// ======================================================
// AMBIL RIWAYAT
// ======================================================

$query_riwayat = mysqli_query($koneksi, "
    SELECT *
    FROM riwayat
    WHERE id_pengajuan =
          '$id_pengajuan'
    ORDER BY tanggal DESC
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Proses Pengajuan | SIPAKAR
    </title>


    <!-- Tailwind -->

    <script src="https://cdn.tailwindcss.com"></script>


    <!-- Font -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet"
    >


    <style>

        body {

            font-family:
                'DM Sans',
                sans-serif;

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

            font-family:
                'Playfair Display',
                serif;

        }


        .glass {

            background:
                rgba(255,255,255,.72);

            backdrop-filter:
                blur(18px);

            -webkit-backdrop-filter:
                blur(18px);

            border:
                1px solid
                rgba(255,255,255,.7);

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

            background:
                rgba(216,197,155,.16);

            border:
                1px solid
                rgba(216,197,155,.20);

        }


        .status {

            display:
                inline-flex;

            align-items:
                center;

            padding:
                6px 12px;

            border-radius:
                999px;

            font-size:
                12px;

            font-weight:
                700;

        }


        .status-diajukan {

            background:
                #F5EAD7;

            color:
                #8B6A35;

        }


        .status-diproses {

            background:
                #E9EEF4;

            color:
                #526579;

        }


        .status-selesai {

            background:
                #E6F0E8;

            color:
                #55725C;

        }


        .status-ditolak {

            background:
                #F5E5E3;

            color:
                #965C55;

        }


        .detail-card {

            transition:
                all .25s ease;

        }


        .detail-card:hover {

            transform:
                translateY(-2px);

        }

    </style>

</head>


<body class="min-h-screen">


<div class="flex min-h-screen">


    <!-- ================================================= -->
    <!-- SIDEBAR -->
    <!-- ================================================= -->

    <aside
        class="sidebar fixed left-0 top-0 z-50 h-screen w-72 text-white"
    >

        <div class="flex h-full flex-col">


            <!-- LOGO -->

            <div
                class="flex items-center gap-3 border-b border-white/10 px-7 py-7"
            >

                <div
                    class="h-12 w-12 overflow-hidden rounded-2xl bg-white p-1 shadow-lg"
                >

                    <img
                        src="../assets/logo-desa.jpg"
                        alt="Logo Desa Karangrejo"
                        class="h-full w-full rounded-xl object-cover"
                    >

                </div>


                <div>

                    <p
                        class="font-display text-lg font-semibold"
                    >
                        SIPAKAR
                    </p>

                    <p
                        class="text-xs text-white/55"
                    >
                        Desa Karangrejo
                    </p>

                </div>

            </div>


            <!-- MENU -->

            <nav
                class="flex-1 space-y-2 px-4 py-6"
            >

                <p
                    class="px-4 pb-3 text-[10px] font-bold uppercase tracking-[.22em] text-white/35"
                >
                    Menu Utama
                </p>


                <a
                    href="dashboard.php"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-medium text-white/65 transition hover:bg-white/10 hover:text-white"
                >

                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5"
                    >
                        ⌂
                    </span>

                    Dashboard

                </a>


                <a
                    href="pengajuan.php"
                    class="menu-active flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-semibold"
                >

                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10"
                    >
                        ▣
                    </span>

                    Data Pengajuan

                </a>


                <div class="pt-6">

                    <p
                        class="px-4 pb-3 text-[10px] font-bold uppercase tracking-[.22em] text-white/35"
                    >
                        Sistem
                    </p>


                    <a
                        href="../index.php"
                        class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-medium text-white/65 transition hover:bg-white/10 hover:text-white"
                    >

                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5"
                        >
                            ◇
                        </span>

                        Lihat Website

                    </a>


                    <a
                        href="../logout.php"
                        class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-medium text-white/65 transition hover:bg-red-500/10 hover:text-red-200"
                    >

                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5"
                        >
                            ↪
                        </span>

                        Keluar

                    </a>

                </div>

            </nav>


            <!-- PROFILE -->

            <div
                class="border-t border-white/10 p-5"
            >

                <div
                    class="rounded-2xl bg-white/5 p-4"
                >

                    <p
                        class="text-[10px] uppercase tracking-[.18em] text-white/35"
                    >
                        Login sebagai
                    </p>

                    <p
                        class="mt-1 truncate text-sm font-semibold"
                    >
                        <?= htmlspecialchars($_SESSION['nama']); ?>
                    </p>

                    <p
                        class="mt-1 text-xs text-white/45"
                    >
                        Perangkat Desa
                    </p>

                </div>

            </div>

        </div>

    </aside>



    <!-- ================================================= -->
    <!-- MAIN -->
    <!-- ================================================= -->

    <main
        class="ml-72 min-h-screen flex-1"
    >


        <!-- TOPBAR -->

        <header
            class="sticky top-0 z-40 border-b border-black/5 bg-[#F8F5EF]/80 backdrop-blur-xl"
        >

            <div
                class="flex items-center justify-between px-8 py-5"
            >

                <div>

                    <p
                        class="text-xs font-semibold uppercase tracking-[.18em] text-[#B79A62]"
                    >
                        Panel Perangkat Desa
                    </p>

                    <h1
                        class="font-display mt-1 text-2xl font-semibold"
                    >
                        Detail Pengajuan
                    </h1>

                </div>


                <div
                    class="flex items-center gap-3"
                >

                    <div
                        class="hidden rounded-2xl border border-black/5 bg-white/70 px-4 py-2.5 text-right sm:block"
                    >

                        <p
                            class="text-xs text-[#827970]"
                        >
                            Login sebagai
                        </p>

                        <p
                            class="text-sm font-semibold"
                        >
                            <?= htmlspecialchars($_SESSION['nama']); ?>
                        </p>

                    </div>


                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#B79A62] font-display font-bold text-white shadow-lg"
                    >

                        <?= strtoupper(
                            substr(
                                $_SESSION['nama'],
                                0,
                                1
                            )
                        ); ?>

                    </div>

                </div>

            </div>

        </header>



        <!-- ================================================= -->
        <!-- CONTENT -->
        <!-- ================================================= -->

        <div
            class="px-8 py-8"
        >


            <!-- BREADCRUMB -->

            <div
                class="mb-6 flex items-center gap-2 text-sm"
            >

                <a
                    href="pengajuan.php"
                    class="text-[#9B7D46] hover:text-[#282522]"
                >
                    Data Pengajuan
                </a>

                <span class="text-[#B8AEA3]">
                    /
                </span>

                <span class="text-[#827970]">
                    Detail Pengajuan
                </span>

            </div>



            <!-- SUCCESS -->

            <?php if (isset($_GET['success'])): ?>

                <div
                    class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700"
                >

                    <div class="flex items-center gap-3">

                        <span
                            class="flex h-8 w-8 items-center justify-center rounded-xl bg-green-100"
                        >
                            ✓
                        </span>

                        <div>

                            <p class="font-semibold">
                                Status berhasil diperbarui.
                            </p>

                            <p class="mt-1 text-xs text-green-600">
                                Perubahan telah disimpan ke sistem.
                            </p>

                        </div>

                    </div>

                </div>

            <?php endif; ?>



            <!-- ================================================= -->
            <!-- HEADER PENGAJUAN -->
            <!-- ================================================= -->

            <section
                class="mb-7 overflow-hidden rounded-[2rem] bg-[#282522] p-8 text-white shadow-2xl"
            >

                <div
                    class="relative flex flex-col justify-between gap-6 md:flex-row md:items-center"
                >

                    <div>

                        <p
                            class="text-xs font-semibold uppercase tracking-[.22em] text-[#D8C59B]"
                        >
                            Pengajuan #<?= $data['id_pengajuan']; ?>
                        </p>

                        <h2
                            class="font-display mt-3 text-3xl font-semibold"
                        >
                            <?= htmlspecialchars(
                                $data['nama_pelayanan']
                            ); ?>
                        </h2>

                        <p
                            class="mt-3 text-sm text-white/55"
                        >
                            Diajukan pada
                            <?= date(
                                'd F Y',
                                strtotime(
                                    $data['tanggal_pengajuan']
                                )
                            ); ?>
                        </p>

                    </div>


                    <div>

                        <?php

                        $status_class =
                            'status-diajukan';

                        if (
                            $data['status']
                            == 'Diproses'
                        ) {
                            $status_class =
                                'status-diproses';
                        }

                        if (
                            $data['status']
                            == 'Selesai'
                        ) {
                            $status_class =
                                'status-selesai';
                        }

                        if (
                            $data['status']
                            == 'Ditolak'
                        ) {
                            $status_class =
                                'status-ditolak';
                        }

                        ?>

                        <span
                            class="status <?= $status_class; ?>"
                        >
                            <?= htmlspecialchars(
                                $data['status']
                            ); ?>
                        </span>

                    </div>

                </div>

            </section>



            <!-- ================================================= -->
            <!-- GRID -->
            <!-- ================================================= -->

            <div
                class="grid gap-6 xl:grid-cols-3"
            >


                <!-- ============================================= -->
                <!-- KOLOM KIRI -->
                <!-- ============================================= -->

                <div
                    class="space-y-6 xl:col-span-2"
                >


                    <!-- DATA PEMOHON -->

                    <section
                        class="detail-card glass rounded-[1.7rem] p-7 shadow-sm"
                    >

                        <div
                            class="mb-6 flex items-center gap-3"
                        >

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#F1EBDD] text-[#9B7D46]"
                            >
                                ◉
                            </div>

                            <div>

                                <p
                                    class="text-xs font-semibold uppercase tracking-[.18em] text-[#B79A62]"
                                >
                                    Informasi
                                </p>

                                <h3
                                    class="font-display text-xl font-semibold"
                                >
                                    Data Pemohon
                                </h3>

                            </div>

                        </div>


                        <div
                            class="grid gap-5 sm:grid-cols-2"
                        >

                            <div>

                                <p
                                    class="text-xs text-[#827970]"
                                >
                                    Nama Lengkap
                                </p>

                                <p
                                    class="mt-1 font-semibold"
                                >
                                    <?= htmlspecialchars(
                                        $data['nama']
                                    ); ?>
                                </p>

                            </div>


                            <div>

                                <p
                                    class="text-xs text-[#827970]"
                                >
                                    NIK
                                </p>

                                <p
                                    class="mt-1 font-semibold"
                                >
                                    <?= $data['NIK']
                                        ? htmlspecialchars(
                                            $data['NIK']
                                        )
                                        : '-'; ?>
                                </p>

                            </div>


                            <div>

                                <p
                                    class="text-xs text-[#827970]"
                                >
                                    Email
                                </p>

                                <p
                                    class="mt-1 break-all font-semibold"
                                >
                                    <?= htmlspecialchars(
                                        $data['email']
                                    ); ?>
                                </p>

                            </div>


                            <div>

                                <p
                                    class="text-xs text-[#827970]"
                                >
                                    Tanggal Pengajuan
                                </p>

                                <p
                                    class="mt-1 font-semibold"
                                >
                                    <?= date(
                                        'd F Y',
                                        strtotime(
                                            $data['tanggal_pengajuan']
                                        )
                                    ); ?>
                                </p>

                            </div>

                        </div>

                    </section>



                    <!-- DETAIL PELAYANAN -->

                    <section
                        class="detail-card glass rounded-[1.7rem] p-7 shadow-sm"
                    >

                        <div
                            class="mb-6 flex items-center gap-3"
                        >

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#F1EBDD] text-[#9B7D46]"
                            >
                                ▤
                            </div>

                            <div>

                                <p
                                    class="text-xs font-semibold uppercase tracking-[.18em] text-[#B79A62]"
                                >
                                    Detail
                                </p>

                                <h3
                                    class="font-display text-xl font-semibold"
                                >
                                    Informasi Pelayanan
                                </h3>

                            </div>

                        </div>


                        <div class="space-y-5">

                            <div>

                                <p
                                    class="text-xs text-[#827970]"
                                >
                                    Jenis Pelayanan
                                </p>

                                <p
                                    class="mt-1 font-semibold"
                                >
                                    <?= htmlspecialchars(
                                        $data['nama_pelayanan']
                                    ); ?>
                                </p>

                            </div>


                            <div>

                                <p
                                    class="text-xs text-[#827970]"
                                >
                                    Deskripsi
                                </p>

                                <p
                                    class="mt-2 text-sm leading-7 text-[#51473E]"
                                >
                                    <?= htmlspecialchars(
                                        $data['deskripsi']
                                    ); ?>
                                </p>

                            </div>


                            <div>

                                <p
                                    class="text-xs text-[#827970]"
                                >
                                    Persyaratan
                                </p>

                                <div
                                    class="mt-3 rounded-2xl bg-[#F8F5EF] p-4 text-sm leading-7 text-[#51473E]"
                                >
                                    <?= nl2br(
                                        htmlspecialchars(
                                            $data['persyaratan']
                                        )
                                    ); ?>
                                </div>

                            </div>

                        </div>

                    </section>



                    <!-- DOKUMEN -->

                    <section
                        class="detail-card glass rounded-[1.7rem] p-7 shadow-sm"
                    >

                        <div
                            class="mb-6 flex items-center gap-3"
                        >

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#F1EBDD] text-[#9B7D46]"
                            >
                                ▧
                            </div>

                            <div>

                                <p
                                    class="text-xs font-semibold uppercase tracking-[.18em] text-[#B79A62]"
                                >
                                    Berkas
                                </p>

                                <h3
                                    class="font-display text-xl font-semibold"
                                >
                                    Dokumen Pengajuan
                                </h3>

                            </div>

                        </div>


                        <?php if (
                            mysqli_num_rows(
                                $query_dokumen
                            ) > 0
                        ): ?>


                            <div class="space-y-3">

                                <?php while (
                                    $dokumen =
                                    mysqli_fetch_assoc(
                                        $query_dokumen
                                    )
                                ): ?>

                                    <div
                                        class="flex flex-col justify-between gap-4 rounded-2xl border border-black/5 bg-white/60 p-4 sm:flex-row sm:items-center"
                                    >

                                        <div
                                            class="flex items-center gap-3"
                                        >

                                            <div
                                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#F1EBDD] text-[#9B7D46]"
                                            >
                                                📄
                                            </div>

                                            <div>

                                                <p
                                                    class="break-all text-sm font-semibold"
                                                >
                                                    <?= htmlspecialchars(
                                                        $dokumen['nama_file']
                                                    ); ?>
                                                </p>

                                                <?php if (
                                                    !empty(
                                                        $dokumen['keterangan']
                                                    )
                                                ): ?>

                                                    <p
                                                        class="mt-1 text-xs text-[#827970]"
                                                    >
                                                        <?= htmlspecialchars(
                                                            $dokumen['keterangan']
                                                        ); ?>
                                                    </p>

                                                <?php endif; ?>

                                            </div>

                                        </div>


                                        <a
                                            href="../<?= htmlspecialchars(
                                                $dokumen['file_path']
                                            ); ?>"
                                            target="_blank"
                                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#282522] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#51473E]"
                                        >

                                            Lihat Dokumen
                                            <span>↗</span>

                                        </a>

                                    </div>

                                <?php endwhile; ?>

                            </div>


                        <?php else: ?>


                            <div
                                class="rounded-2xl bg-[#F8F5EF] px-5 py-8 text-center"
                            >

                                <p
                                    class="text-sm font-medium"
                                >
                                    Belum ada dokumen
                                </p>

                                <p
                                    class="mt-1 text-xs text-[#827970]"
                                >
                                    Tidak terdapat dokumen yang diunggah
                                    pada pengajuan ini.
                                </p>

                            </div>


                        <?php endif; ?>

                    </section>



                    <!-- RIWAYAT -->

                    <section
                        class="detail-card glass rounded-[1.7rem] p-7 shadow-sm"
                    >

                        <div
                            class="mb-6 flex items-center gap-3"
                        >

                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#F1EBDD] text-[#9B7D46]"
                            >
                                ◷
                            </div>

                            <div>

                                <p
                                    class="text-xs font-semibold uppercase tracking-[.18em] text-[#B79A62]"
                                >
                                    Aktivitas
                                </p>

                                <h3
                                    class="font-display text-xl font-semibold"
                                >
                                    Riwayat Pengajuan
                                </h3>

                            </div>

                        </div>


                        <?php if (
                            mysqli_num_rows(
                                $query_riwayat
                            ) > 0
                        ): ?>

                            <div class="space-y-4">

                                <?php while (
                                    $riwayat =
                                    mysqli_fetch_assoc(
                                        $query_riwayat
                                    )
                                ): ?>

                                    <div
                                        class="relative pl-8"
                                    >

                                        <div
                                            class="absolute left-0 top-1 flex h-5 w-5 items-center justify-center rounded-full bg-[#B79A62] text-[9px] text-white"
                                        >
                                            ✓
                                        </div>


                                        <div
                                            class="rounded-2xl bg-[#F8F5EF] p-4"
                                        >

                                            <div
                                                class="flex flex-col justify-between gap-2 sm:flex-row"
                                            >

                                                <p
                                                    class="text-sm font-semibold"
                                                >
                                                    <?= htmlspecialchars(
                                                        $riwayat['status']
                                                    ); ?>
                                                </p>

                                                <p
                                                    class="text-xs text-[#827970]"
                                                >
                                                    <?= date(
                                                        'd M Y, H:i',
                                                        strtotime(
                                                            $riwayat['tanggal']
                                                        )
                                                    ); ?>
                                                </p>

                                            </div>


                                            <?php if (
                                                !empty(
                                                    $riwayat['catatan']
                                                )
                                            ): ?>

                                                <p
                                                    class="mt-2 text-xs leading-6 text-[#827970]"
                                                >
                                                    <?= nl2br(
                                                        htmlspecialchars(
                                                            $riwayat['catatan']
                                                        )
                                                    ); ?>
                                                </p>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                <?php endwhile; ?>

                            </div>

                        <?php else: ?>

                            <p
                                class="rounded-2xl bg-[#F8F5EF] p-5 text-center text-sm text-[#827970]"
                            >
                                Belum ada riwayat perubahan status.
                            </p>

                        <?php endif; ?>

                    </section>

                </div>



                <!-- ============================================= -->
                <!-- KOLOM KANAN -->
                <!-- ============================================= -->

                <div
                    class="space-y-6"
                >


                    <!-- UPDATE STATUS -->

                    <section
                        class="glass rounded-[1.7rem] p-7 shadow-sm"
                    >

                        <div
                            class="mb-6"
                        >

                            <p
                                class="text-xs font-semibold uppercase tracking-[.18em] text-[#B79A62]"
                            >
                                Tindakan
                            </p>

                            <h3
                                class="font-display mt-1 text-2xl font-semibold"
                            >
                                Proses Pengajuan
                            </h3>

                            <p
                                class="mt-2 text-sm leading-6 text-[#827970]"
                            >
                                Perbarui status setelah memeriksa
                                data dan dokumen pemohon.
                            </p>

                        </div>


                        <form
                            method="POST"
                            action=""
                            class="space-y-5"
                        >


                            <!-- STATUS -->

                            <div>

                                <label
                                    for="status"
                                    class="mb-2 block text-sm font-semibold"
                                >
                                    Status Pengajuan
                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    required
                                    class="w-full rounded-2xl border border-black/10 bg-white/80 px-4 py-3.5 text-sm outline-none transition focus:border-[#B79A62] focus:ring-4 focus:ring-[#B79A62]/10"
                                >

                                    <option
                                        value="Diajukan"
                                        <?= $data['status'] == 'Diajukan'
                                            ? 'selected'
                                            : ''; ?>
                                    >
                                        Diajukan
                                    </option>

                                    <option
                                        value="Diproses"
                                        <?= $data['status'] == 'Diproses'
                                            ? 'selected'
                                            : ''; ?>
                                    >
                                        Diproses
                                    </option>

                                    <option
                                        value="Selesai"
                                        <?= $data['status'] == 'Selesai'
                                            ? 'selected'
                                            : ''; ?>
                                    >
                                        Selesai
                                    </option>

                                    <option
                                        value="Ditolak"
                                        <?= $data['status'] == 'Ditolak'
                                            ? 'selected'
                                            : ''; ?>
                                    >
                                        Ditolak
                                    </option>

                                </select>

                            </div>



                            <!-- CATATAN -->

                            <div>

                                <label
                                    for="catatan"
                                    class="mb-2 block text-sm font-semibold"
                                >
                                    Catatan
                                </label>

                                <textarea
                                    name="catatan"
                                    id="catatan"
                                    rows="5"
                                    placeholder="Tambahkan catatan untuk pemohon..."
                                    class="w-full resize-none rounded-2xl border border-black/10 bg-white/80 px-4 py-3.5 text-sm outline-none transition placeholder:text-[#A49A90] focus:border-[#B79A62] focus:ring-4 focus:ring-[#B79A62]/10"
                                ><?= htmlspecialchars(
                                    $data['catatan'] ?? ''
                                ); ?></textarea>

                                <p
                                    class="mt-2 text-xs leading-5 text-[#827970]"
                                >
                                    Catatan dapat digunakan untuk
                                    memberikan informasi atau alasan
                                    perubahan status.
                                </p>

                            </div>



                            <!-- BUTTON -->

                            <button
                                type="submit"
                                name="ubah_status"
                                class="w-full rounded-2xl bg-[#282522] px-5 py-4 text-sm font-semibold text-white shadow-lg transition hover:bg-[#51473E] hover:shadow-xl"
                            >

                                Simpan Perubahan

                            </button>


                        </form>

                    </section>



                    <!-- INFORMASI STATUS -->

                    <section
                        class="rounded-[1.7rem] bg-[#282522] p-7 text-white shadow-xl"
                    >

                        <p
                            class="text-xs font-semibold uppercase tracking-[.18em] text-[#D8C59B]"
                        >
                            Alur Pelayanan
                        </p>


                        <div class="mt-5 space-y-4">


                            <div class="flex gap-3">

                                <div
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#B79A62]/20 text-xs text-[#D8C59B]"
                                >
                                    1
                                </div>

                                <div>

                                    <p class="text-sm font-semibold">
                                        Pengajuan
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-white/45">
                                        Masyarakat mengirimkan permohonan.
                                    </p>

                                </div>

                            </div>


                            <div class="flex gap-3">

                                <div
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#B79A62]/20 text-xs text-[#D8C59B]"
                                >
                                    2
                                </div>

                                <div>

                                    <p class="text-sm font-semibold">
                                        Pemeriksaan
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-white/45">
                                        Perangkat desa memeriksa data dan dokumen.
                                    </p>

                                </div>

                            </div>


                            <div class="flex gap-3">

                                <div
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#B79A62]/20 text-xs text-[#D8C59B]"
                                >
                                    3
                                </div>

                                <div>

                                    <p class="text-sm font-semibold">
                                        Proses
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-white/45">
                                        Pengajuan diproses sesuai pelayanan.
                                    </p>

                                </div>

                            </div>


                            <div class="flex gap-3">

                                <div
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#B79A62]/20 text-xs text-[#D8C59B]"
                                >
                                    4
                                </div>

                                <div>

                                    <p class="text-sm font-semibold">
                                        Selesai
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-white/45">
                                        Masyarakat dapat melihat status terbaru.
                                    </p>

                                </div>

                            </div>


                        </div>

                    </section>

                </div>

            </div>



            <!-- FOOTER -->

            <footer
                class="mt-10 border-t border-black/5 py-6"
            >

                <div
                    class="flex flex-col justify-between gap-2 text-xs text-[#827970] sm:flex-row"
                >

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