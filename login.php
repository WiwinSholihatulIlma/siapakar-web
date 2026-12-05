<?php
session_start();
include "koneksi.php";

$error = "";

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM pengguna 
         WHERE email='$email' 
         AND password='$password'"
    );

    if (mysqli_num_rows($query) > 0) {

        $user = mysqli_fetch_assoc($query);

        $_SESSION['id_pengguna'] = $user['id_pengguna'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'masyarakat') {
            header("Location: dashboard.php");
            exit;
        }

        if ($user['role'] == 'perangkat_desa') {
            header("Location: admin/dashboard.php");
            exit;
        }

    } else {
        $error = "Email atau password yang Anda masukkan salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SIPAKAR Desa Karangrejo</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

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
                        card: '0 25px 80px rgba(40,37,34,.12)'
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
            background: rgba(255, 253, 250, .72);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,.65);
        }

        .hero-grid {
            background-image:
                linear-gradient(rgba(183,154,98,.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(183,154,98,.07) 1px, transparent 1px);
            background-size: 45px 45px;
        }

        .text-gradient {
            background: linear-gradient(
                90deg,
                #8f7443,
                #c2a66d,
                #6f5a39
            );
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .input-focus:focus {
            border-color: #B79A62;
            box-shadow: 0 0 0 4px rgba(183,154,98,.10);
            outline: none;
        }

        .btn-login {
            background: linear-gradient(
                135deg,
                #282522,
                #51473E
            );
            transition: all .3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(40,37,34,.22);
        }

        .floating {
            animation: floating 6s ease-in-out infinite;
        }

        @keyframes floating {
            0%,100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-12px);
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-[#F8F5EF] via-[#FFFDFC] to-[#E9E0D2] text-ink">

    <!-- Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">

        <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-[#D8C59B]/20 blur-3xl"></div>

        <div class="absolute -bottom-40 -right-32 w-[500px] h-[500px] rounded-full bg-[#B79A62]/10 blur-3xl"></div>

        <div class="absolute inset-0 hero-grid opacity-60"></div>

    </div>


    <!-- Navbar -->
    <header class="relative z-10 px-5 pt-5">

        <nav class="max-w-7xl mx-auto">

            <div class="glass rounded-2xl px-5 py-4 flex items-center justify-between shadow-soft">

                <!-- Logo -->
                <a href="index.php" class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-xl bg-white p-1.5 shadow-sm border border-[#E9E0D2]">

                        <img
                            src="assets/logo-desa.jpg"
                            alt="Logo Desa Karangrejo"
                            class="w-full h-full object-contain rounded-lg"
                        >

                    </div>

                    <div>
                        <p class="font-semibold text-sm leading-tight">
                            Desa Karangrejo
                        </p>

                        <p class="text-[11px] text-muted">
                            Kecamatan Manyar · Kabupaten Gresik
                        </p>
                    </div>

                </a>


                <!-- Back -->
                <a
                    href="index.php"
                    class="hidden sm:flex items-center gap-2 text-sm font-medium text-muted hover:text-ink transition"
                >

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
                            d="M15 19l-7-7 7-7"
                        />
                    </svg>

                    Kembali ke Beranda

                </a>

            </div>

        </nav>

    </header>


    <!-- Main -->
    <main class="relative z-10 min-h-[calc(100vh-100px)] flex items-center px-5 py-12">

        <div class="max-w-6xl w-full mx-auto">

            <div class="grid lg:grid-cols-2 gap-10 lg:gap-20 items-center">


                <!-- LEFT CONTENT -->
                <section class="hidden lg:block">

                    <div class="max-w-xl">

                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/70 border border-[#E9E0D2] text-xs font-semibold text-[#806b45] mb-7">

                            <span class="w-2 h-2 rounded-full bg-[#B79A62]"></span>

                            Layanan Digital Desa Karangrejo

                        </div>


                        <h1 class="font-display text-5xl xl:text-6xl leading-[1.08] font-semibold mb-6">

                            Pelayanan desa,
                            <br>

                            <span class="text-gradient">
                                lebih mudah.
                            </span>

                        </h1>


                        <p class="text-[#827970] text-base leading-7 max-w-lg">

                            Masuk ke SIPAKAR untuk mengakses layanan administrasi
                            Desa Karangrejo secara lebih mudah, cepat, dan terstruktur.

                        </p>


                        <!-- Feature -->
                        <div class="mt-10 space-y-4">

                            <div class="flex items-center gap-4">

                                <div class="w-11 h-11 rounded-xl bg-white shadow-sm flex items-center justify-center text-[#B79A62]">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.7"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-11V7a4 4 0 00-8 0v1h8z"
                                        />
                                    </svg>

                                </div>

                                <div>
                                    <p class="font-semibold text-sm">
                                        Akses Terlindungi
                                    </p>

                                    <p class="text-xs text-muted mt-1">
                                        Data pengguna dikelola melalui sistem terintegrasi.
                                    </p>
                                </div>

                            </div>


                            <div class="flex items-center gap-4">

                                <div class="w-11 h-11 rounded-xl bg-white shadow-sm flex items-center justify-center text-[#B79A62]">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.7"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-1.042-.133-2.052-.382-3.016z"
                                        />
                                    </svg>

                                </div>

                                <div>
                                    <p class="font-semibold text-sm">
                                        Layanan Terintegrasi
                                    </p>

                                    <p class="text-xs text-muted mt-1">
                                        Pengajuan dan status pelayanan dapat dipantau.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <!-- Decorative card -->
                        <div class="mt-10 floating">

                            <div class="inline-flex items-center gap-4 bg-[#282522] rounded-2xl px-5 py-4 shadow-card">

                                <div class="w-10 h-10 rounded-xl bg-[#B79A62]/20 flex items-center justify-center">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5 text-[#D8C59B]"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.6"
                                            d="M12 6v6l4 2"
                                        />
                                        <circle
                                            cx="12"
                                            cy="12"
                                            r="9"
                                            stroke-width="1.6"
                                        />
                                    </svg>

                                </div>

                                <div>
                                    <p class="text-white text-sm font-semibold">
                                        Layanan lebih efisien
                                    </p>

                                    <p class="text-white/50 text-xs mt-1">
                                        Akses kapan saja melalui sistem digital.
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                </section>


                <!-- LOGIN CARD -->
                <section>

                    <div class="max-w-md mx-auto">

                        <div class="bg-white/90 backdrop-blur-xl rounded-[28px] p-7 sm:p-9 shadow-card border border-white/80">

                            <!-- Card Header -->
                            <div class="text-center mb-8">

                                <div class="mx-auto w-16 h-16 rounded-2xl bg-[#F8F5EF] border border-[#E9E0D2] p-2 mb-5">

                                    <img
                                        src="assets/logo-desa.jpg"
                                        alt="Logo Desa Karangrejo"
                                        class="w-full h-full object-contain rounded-xl"
                                    >

                                </div>

                                <h2 class="font-display text-3xl font-semibold text-ink">
                                    Selamat Datang
                                </h2>

                                <p class="text-sm text-muted mt-2">
                                    Masuk untuk mengakses layanan desa
                                </p>

                            </div>


                            <!-- Error -->
                            <?php if ($error != ""): ?>

                                <div class="mb-5 px-4 py-3 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm flex gap-3 items-start">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5 flex-shrink-0"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.7"
                                            d="M12 9v4m0 4h.01M10.29 3.86l-7.82 14a2 2 0 001.74 2.98h15.58a2 2 0 001.74-2.98l-7.82-14a2 2 0 00-3.42 0z"
                                        />
                                    </svg>

                                    <span>
                                        <?php echo $error; ?>
                                    </span>

                                </div>

                            <?php endif; ?>


                            <!-- Form -->
                            <form method="POST" class="space-y-5">

                                <!-- Email -->
                                <div>

                                    <label
                                        for="email"
                                        class="block text-sm font-semibold text-ink mb-2"
                                    >
                                        Email
                                    </label>

                                    <div class="relative">

                                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-muted">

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
                                                    d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                                />
                                            </svg>

                                        </div>

                                        <input
                                            type="email"
                                            name="email"
                                            id="email"
                                            required
                                            autocomplete="email"
                                            placeholder="Masukkan email Anda"
                                            class="input-focus w-full pl-12 pr-4 py-3.5 rounded-xl bg-[#FAF9F6] border border-[#E8E2D8] text-sm text-ink placeholder:text-[#AAA198] transition"
                                        >

                                    </div>

                                </div>


                                <!-- Password -->
                                <div>

                                    <div class="flex items-center justify-between mb-2">

                                        <label
                                            for="password"
                                            class="block text-sm font-semibold text-ink"
                                        >
                                            Password
                                        </label>

                                    </div>

                                    <div class="relative">

                                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-muted">

                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-5 h-5"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="1.7"
                                            >
                                                <rect
                                                    x="4"
                                                    y="10"
                                                    width="16"
                                                    height="11"
                                                    rx="2"
                                                />
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M8 10V7a4 4 0 018 0v3"
                                                />
                                            </svg>

                                        </div>


                                        <input
                                            type="password"
                                            name="password"
                                            id="password"
                                            required
                                            autocomplete="current-password"
                                            placeholder="Masukkan password Anda"
                                            class="input-focus w-full pl-12 pr-12 py-3.5 rounded-xl bg-[#FAF9F6] border border-[#E8E2D8] text-sm text-ink placeholder:text-[#AAA198] transition"
                                        >


                                        <button
                                            type="button"
                                            onclick="togglePassword()"
                                            class="absolute right-4 top-1/2 -translate-y-1/2 text-muted hover:text-ink transition"
                                            aria-label="Tampilkan password"
                                        >

                                            <svg
                                                id="eyeIcon"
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
                                                    d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"
                                                />
                                                <circle
                                                    cx="12"
                                                    cy="12"
                                                    r="2.5"
                                                />
                                            </svg>

                                        </button>

                                    </div>

                                </div>


                                <!-- Login -->
                                <button
                                    type="submit"
                                    name="login"
                                    class="btn-login w-full py-3.5 rounded-xl text-white font-semibold text-sm flex items-center justify-center gap-2 mt-2"
                                >

                                    Masuk ke Sistem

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

                            </form>


                            <!-- Info -->
                            <div class="mt-7 pt-6 border-t border-[#EEE9E1]">

                                <div class="flex items-start gap-3">

                                    <div class="w-8 h-8 rounded-lg bg-[#F8F5EF] flex items-center justify-center flex-shrink-0">

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4 text-[#B79A62]"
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

                                    <p class="text-xs text-muted leading-5">
                                        Gunakan akun yang telah terdaftar untuk
                                        mengakses layanan SIPAKAR.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <!-- Footer -->
                        <p class="text-center text-xs text-muted mt-6">
                            © <?php echo date("Y"); ?> SIPAKAR · Desa Karangrejo
                        </p>

                    </div>

                </section>

            </div>

        </div>

    </main>


    <script>

        function togglePassword() {

            const password = document.getElementById("password");
            const icon = document.getElementById("eyeIcon");

            if (password.type === "password") {

                password.type = "text";

                icon.innerHTML = `
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 3l18 18"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M10.58 10.58a2 2 0 002.84 2.84"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9.88 4.24A10.9 10.9 0 0112 4c6 0 9.5 6 9.5 6a18.7 18.7 0 01-3.17 3.93M6.61 6.61C4.15 8.2 2.5 12 2.5 12s3.5 6 9.5 6a10.9 10.9 0 004.24-.88"
                    />
                `;

            } else {

                password.type = "password";

                icon.innerHTML = `
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"
                    />

                    <circle
                        cx="12"
                        cy="12"
                        r="2.5"
                    />
                `;
            }
        }

    </script>

</body>
</html>