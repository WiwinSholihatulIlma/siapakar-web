<?php
session_start();
include "koneksi.php";

/* Cek login */
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: login.php");
    exit;
}

/* Pastikan hanya masyarakat yang bisa mengakses */
if ($_SESSION['role'] != 'masyarakat') {
    header("Location: admin/dashboard.php");
    exit;
}

$nama = $_SESSION['nama'];

/* Ambil semua layanan */
$query_layanan = mysqli_query(
    $koneksi,
    "SELECT * FROM pelayanan ORDER BY id_pelayanan ASC"
);

if (!$query_layanan) {
    die("Gagal mengambil data layanan: " . mysqli_error($koneksi));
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

    <title>Layanan Desa | SIPAKAR</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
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

        .service-card {
            transition: all .3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 60px rgba(40,37,34,.12);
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


<!-- MAIN -->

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


            <!-- MENU -->

            <p class="text-[10px] uppercase tracking-[.18em] font-semibold text-[#A09890] px-3 mb-3">
                Menu Utama
            </p>


            <nav class="space-y-1">


                <!-- Dashboard -->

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


                <!-- Layanan -->

                <a
                    href="layanan.php"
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


            <div class="flex-1"></div>


            <!-- USER -->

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


    <!-- OVERLAY MOBILE -->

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
                            Pelayanan Masyarakat
                        </p>

                        <h1 class="font-display text-xl sm:text-2xl font-semibold">
                            Layanan Desa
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

                        <?php echo strtoupper(substr($nama, 0, 1)); ?>

                    </div>

                </div>

            </div>

        </header>


        <!-- PAGE CONTENT -->

        <div class="px-5 lg:px-8 py-8 max-w-[1500px]">


            <!-- INTRO -->

            <section class="relative overflow-hidden rounded-[28px] bg-[#282522] text-white p-7 sm:p-9 mb-8 shadow-card">

                <div class="absolute -right-24 -top-32 w-96 h-96 rounded-full bg-[#B79A62]/20 blur-3xl"></div>

                <div class="absolute -left-20 -bottom-40 w-80 h-80 rounded-full bg-[#D8C59B]/10 blur-3xl"></div>


                <div class="relative max-w-3xl">

                    <div class="inline-flex items-center gap-2 text-xs text-[#D8C59B] mb-4">

                        <span class="w-2 h-2 rounded-full bg-[#B79A62]"></span>

                        Pelayanan Desa Karangrejo

                    </div>


                    <h2 class="font-display text-3xl sm:text-4xl leading-tight font-semibold">

                        Pilih layanan yang
                        <br>

                        <span class="text-[#D8C59B]">
                            Anda butuhkan.
                        </span>

                    </h2>


                    <p class="text-white/60 text-sm leading-6 mt-4 max-w-2xl">

                        Temukan layanan administrasi desa yang tersedia.
                        Sebelum membuat pengajuan, pastikan Anda telah
                        menyiapkan seluruh dokumen persyaratan.

                    </p>

                </div>

            </section>


            <!-- TITLE -->

            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">

                <div>

                    <p class="text-xs uppercase tracking-[.16em] text-[#A09890] font-semibold">
                        Daftar Pelayanan
                    </p>

                    <h2 class="font-display text-2xl font-semibold mt-1">
                        Layanan yang tersedia
                    </h2>

                </div>


                <div class="text-sm text-muted">

                    <?php echo mysqli_num_rows($query_layanan); ?>
                    layanan tersedia

                </div>

            </div>


            <!-- SERVICE CARDS -->

            <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">


                <?php if (mysqli_num_rows($query_layanan) > 0): ?>


                    <?php while ($layanan = mysqli_fetch_assoc($query_layanan)): ?>


                        <article
                            class="service-card group bg-white/90 rounded-[24px] border border-white shadow-soft overflow-hidden"
                        >

                            <div class="p-6">


                                <!-- Icon -->

                                <div class="flex items-start justify-between mb-6">

                                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#F8F5EF] to-[#E9E0D2] flex items-center justify-center text-[#B79A62]">

                                        <?php

                                        $icon = $layanan['id_pelayanan'] % 4;

                                        if ($icon == 1):

                                        ?>

                                            <!-- Home -->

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
                                                    d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1v-10.5z"
                                                />

                                            </svg>


                                        <?php elseif ($icon == 2): ?>


                                            <!-- Briefcase -->

                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-6 h-6"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="1.6"
                                            >

                                                <rect
                                                    x="3"
                                                    y="7"
                                                    width="18"
                                                    height="13"
                                                    rx="2"
                                                />

                                                <path
                                                    stroke-linecap="round"
                                                    d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"
                                                />

                                                <path
                                                    stroke-linecap="round"
                                                    d="M3 12h18"
                                                />

                                            </svg>


                                        <?php elseif ($icon == 3): ?>


                                            <!-- Document -->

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

                                                <path
                                                    stroke-linecap="round"
                                                    d="M9 14h6M9 18h5"
                                                />

                                            </svg>


                                        <?php else: ?>


                                            <!-- Certificate -->

                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-6 h-6"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="1.6"
                                            >

                                                <circle
                                                    cx="12"
                                                    cy="8"
                                                    r="5"
                                                />

                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M9 12l-2 8 5-3 5 3-2-8"
                                                />

                                            </svg>


                                        <?php endif; ?>


                                    </div>


                                    <span class="text-[10px] font-semibold uppercase tracking-wider text-[#A09890]">

                                        Layanan
                                        <?php echo str_pad($layanan['id_pelayanan'], 2, '0', STR_PAD_LEFT); ?>

                                    </span>

                                </div>


                                <!-- Name -->

                                <h3 class="font-display text-xl font-semibold leading-snug">

                                    <?php
                                    echo htmlspecialchars(
                                        $layanan['nama_pelayanan']
                                    );
                                    ?>

                                </h3>


                                <!-- Description -->

                                <p class="text-sm text-muted leading-6 mt-3 min-h-[72px]">

                                    <?php
                                    echo htmlspecialchars(
                                        $layanan['deskripsi']
                                    );
                                    ?>

                                </p>


                                <!-- Requirement -->

                                <div class="mt-5 pt-5 border-t border-[#EEE9E1]">

                                    <p class="text-[10px] uppercase tracking-[.14em] text-[#A09890] font-semibold mb-2">
                                        Persyaratan
                                    </p>

                                    <div class="flex items-start gap-2">

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4 text-[#B79A62] mt-0.5 flex-shrink-0"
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

                                        <p class="text-xs text-[#625B55] leading-5">

                                            <?php
                                            echo htmlspecialchars(
                                                $layanan['persyaratan']
                                            );
                                            ?>

                                        </p>

                                    </div>

                                </div>


                                <!-- Button -->

                                <a
                                    href="pengajuan.php?id=<?php echo $layanan['id_pelayanan']; ?>"
                                    class="mt-6 w-full flex items-center justify-center gap-2 py-3 rounded-xl bg-[#282522] text-white text-sm font-semibold hover:bg-[#51473E] transition"
                                >

                                    Ajukan Layanan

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

                            </div>

                        </article>


                    <?php endwhile; ?>


                <?php else: ?>


                    <!-- EMPTY -->

                    <div class="md:col-span-2 xl:col-span-3 bg-white/90 rounded-2xl border border-white shadow-soft p-12 text-center">

                        <div class="w-16 h-16 mx-auto rounded-2xl bg-[#F8F5EF] flex items-center justify-center text-[#B79A62] mb-4">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-7 h-7"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.6"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m-7-8h8m3 12H7a2 2 0 01-2-2V6a2 2 0 012-2h7l5 5v9a2 2 0 01-2 2z"
                                />

                            </svg>

                        </div>


                        <h3 class="font-display text-xl font-semibold">
                            Belum ada layanan
                        </h3>

                        <p class="text-sm text-muted mt-2">
                            Data layanan belum tersedia di sistem.
                        </p>

                    </div>


                <?php endif; ?>

            </div>


            <!-- BOTTOM INFO -->

            <section class="mt-8 bg-gradient-to-r from-[#E9E0D2] to-[#F8F5EF] rounded-2xl border border-white p-6">

                <div class="flex flex-col sm:flex-row sm:items-center gap-4">

                    <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-[#B79A62] flex-shrink-0">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6"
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

                        <h3 class="font-semibold text-sm">
                            Sebelum melakukan pengajuan
                        </h3>

                        <p class="text-xs text-[#6F665F] mt-1 leading-5">

                            Pastikan data diri dan dokumen persyaratan
                            telah disiapkan sesuai dengan layanan yang dipilih.
                            Anda dapat memantau status pengajuan melalui menu
                            <span class="font-semibold">
                                Status Pengajuan
                            </span>.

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