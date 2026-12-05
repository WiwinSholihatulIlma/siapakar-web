<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIPAKAR | Sistem Informasi Pelayanan Masyarakat Desa Karangrejo</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {

                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },

                    colors: {
                        ink: '#282522',
                        brown: '#51473E',
                        cream: '#F8F5EF',
                        ivory: '#FFFDFC',
                        beige: '#E9E0D2',
                        gold: '#B79A62',
                        goldLight: '#D8C59B',
                        muted: '#827970',
                    },

                    boxShadow: {
                        soft: '0 20px 60px rgba(40,37,34,0.08)',
                        card: '0 15px 45px rgba(40,37,34,0.07)',
                    },

                    animation: {
                        float: 'float 6s ease-in-out infinite',
                        floatSlow: 'floatSlow 9s ease-in-out infinite',
                        pulseSoft: 'pulseSoft 4s ease-in-out infinite',
                    },

                    keyframes: {

                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-12px)'
                            }
                        },

                        floatSlow: {
                            '0%, 100%': {
                                transform: 'translate(0px, 0px)'
                            },
                            '50%': {
                                transform: 'translate(12px, -15px)'
                            }
                        },

                        pulseSoft: {
                            '0%, 100%': {
                                opacity: '0.45'
                            },
                            '50%': {
                                opacity: '0.8'
                            }
                        }

                    }
                }
            }
        }
    </script>

    <style>

        html {
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
        }

        ::selection {
            background: #D8C59B;
            color: #282522;
        }

        .glass {
            background: rgba(255, 253, 250, 0.72);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .text-gradient {
            background: linear-gradient(
                120deg,
                #282522 10%,
                #8D7651 90%
            );

            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .gold-gradient {
            background: linear-gradient(
                135deg,
                #B79A62,
                #D8C59B,
                #A88650
            );
        }

        .hero-grid {
            background-image:
                linear-gradient(rgba(183,154,98,0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(183,154,98,0.045) 1px, transparent 1px);
            background-size: 60px 60px;
        }

    </style>
</head>


<body class="bg-cream text-ink font-sans antialiased">


<!-- =========================================================
     NAVBAR
========================================================= -->

<header class="fixed top-0 left-0 right-0 z-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">

        <nav class="
            glass
            border border-white/70
            rounded-2xl
            shadow-[0_10px_40px_rgba(40,37,34,0.07)]
            px-5 lg:px-7
            py-3
        ">

            <div class="flex items-center justify-between">

                <!-- BRAND -->

                <a href="index.php" class="flex items-center gap-3">

                    <div class="
                        w-11 h-11
                        rounded-xl
                        bg-white
                        border border-beige
                        p-1
                        shadow-sm
                    ">

                        <img
                            src="assets/logo-desa.jpg"
                            alt="Logo Desa Karangrejo"
                            class="w-full h-full object-cover rounded-lg"
                        >

                    </div>


                    <div>

                        <p class="
                            font-bold
                            tracking-[0.08em]
                            text-sm
                            text-ink
                        ">
                            SIPAKAR
                        </p>

                        <p class="
                            text-[9px]
                            uppercase
                            tracking-[0.2em]
                            text-muted
                        ">
                            Desa Karangrejo
                        </p>

                    </div>

                </a>


                <!-- DESKTOP MENU -->

                <div class="hidden md:flex items-center gap-8">

                    <a
                        href="#beranda"
                        class="text-sm font-medium text-ink hover:text-gold transition"
                    >
                        Beranda
                    </a>

                    <a
                        href="#tentang"
                        class="text-sm text-muted hover:text-ink transition"
                    >
                        Tentang
                    </a>

                    <a
                        href="#layanan"
                        class="text-sm text-muted hover:text-ink transition"
                    >
                        Layanan
                    </a>

                    <a
                        href="#informasi"
                        class="text-sm text-muted hover:text-ink transition"
                    >
                        Informasi
                    </a>

                </div>


                <!-- LOGIN -->

                <a
                    href="login.php"
                    class="
                        hidden sm:inline-flex
                        items-center
                        gap-3
                        bg-ink
                        hover:bg-brown
                        text-white
                        px-5
                        py-2.5
                        rounded-xl
                        text-sm
                        font-semibold
                        transition
                        shadow-lg
                        shadow-black/10
                    "
                >

                    Masuk

                    <span class="text-goldLight text-lg">
                        →
                    </span>

                </a>


                <!-- MOBILE -->

                <button
                    class="
                        md:hidden
                        w-10 h-10
                        rounded-xl
                        border border-beige
                        bg-white/70
                        text-ink
                    "
                >
                    ☰
                </button>

            </div>

        </nav>

    </div>

</header>



<!-- =========================================================
     HERO
========================================================= -->

<section
    id="beranda"
    class="
        relative
        min-h-screen
        overflow-hidden
        bg-gradient-to-br
        from-[#F8F5EF]
        via-[#FFFDFC]
        to-[#EDE3D3]
    "
>


    <!-- GRID -->

    <div class="
        absolute
        inset-0
        hero-grid
        pointer-events-none
    "></div>


    <!-- TOP GOLD GLOW -->

    <div
        class="
            absolute
            -top-40
            -right-40
            w-[600px]
            h-[600px]
            rounded-full
            bg-[#D8C59B]/20
            blur-[120px]
            animate-pulseSoft
        "
    ></div>


    <!-- LEFT BEIGE GLOW -->

    <div
        class="
            absolute
            -bottom-48
            -left-40
            w-[600px]
            h-[600px]
            rounded-full
            bg-[#E4D7C3]/35
            blur-[130px]
            animate-floatSlow
        "
    ></div>


    <!-- CENTER WHITE GLOW -->

    <div
        class="
            absolute
            top-[30%]
            left-[38%]
            w-[450px]
            h-[450px]
            rounded-full
            bg-white/70
            blur-[130px]
        "
    ></div>


    <!-- DECORATIVE RINGS -->

    <div
        class="
            absolute
            -top-44
            -right-44
            w-[650px]
            h-[650px]
            rounded-full
            border
            border-[#B79A62]/10
        "
    ></div>

    <div
        class="
            absolute
            -top-24
            -right-24
            w-[450px]
            h-[450px]
            rounded-full
            border
            border-[#B79A62]/10
        "
    ></div>


    <!-- CONTENT -->

    <div
        class="
            relative
            max-w-7xl
            mx-auto
            px-5
            lg:px-8
            pt-40
            pb-24
        "
    >

        <div
            class="
                grid
                lg:grid-cols-[1.05fr_0.95fr]
                gap-16
                items-center
            "
        >


            <!-- LEFT CONTENT -->

            <div>

                <!-- LABEL -->

                <div class="
                    flex
                    items-center
                    gap-3
                    mb-7
                ">

                    <span class="w-10 h-px bg-gold"></span>

                    <span class="
                        text-[10px]
                        sm:text-[11px]
                        uppercase
                        tracking-[0.22em]
                        text-muted
                        font-semibold
                    ">
                        Sistem Informasi Pelayanan Masyarakat
                    </span>

                </div>


                <!-- HEADING -->

                <h1
                    class="
                        font-serif
                        text-[52px]
                        sm:text-[60px]
                        md:text-[68px]
                        lg:text-[76px]
                        leading-[0.99]
                        tracking-[-0.035em]
                        text-ink
                    "
                >

                    Pelayanan desa,

                    <span class="
                        block
                        italic
                        text-gradient
                    ">
                        lebih dekat.
                    </span>

                </h1>


                <!-- DESCRIPTION -->

                <p
                    class="
                        mt-7
                        max-w-xl
                        text-base
                        md:text-lg
                        leading-8
                        text-[#776E65]
                    "
                >

                    SIPAKAR membantu masyarakat Desa Karangrejo
                    mengakses informasi dan pelayanan administrasi
                    secara lebih mudah, cepat, dan transparan.

                </p>


                <!-- BUTTON -->

                <div class="mt-9 flex flex-wrap gap-3">

                    <a
                        href="login.php"
                        class="
                            group
                            inline-flex
                            items-center
                            gap-4
                            bg-ink
                            hover:bg-brown
                            text-white
                            px-6
                            py-3.5
                            rounded-xl
                            text-sm
                            font-semibold
                            transition
                            shadow-xl
                            shadow-black/10
                        "
                    >

                        Ajukan Pelayanan

                        <span
                            class="
                                text-goldLight
                                group-hover:translate-x-1
                                transition
                            "
                        >
                            →
                        </span>

                    </a>


                    <a
                        href="#layanan"
                        class="
                            inline-flex
                            items-center
                            gap-3
                            bg-white/60
                            hover:bg-white
                            border
                            border-[#D8CDBD]
                            text-ink
                            px-6
                            py-3.5
                            rounded-xl
                            text-sm
                            font-semibold
                            transition
                        "
                    >

                        Lihat Layanan

                    </a>

                </div>


                <!-- LOCATION -->

                <div class="mt-10 flex items-center gap-3">

                    <div
                        class="
                            w-9
                            h-9
                            rounded-full
                            gold-gradient
                            flex
                            items-center
                            justify-center
                            text-white
                            text-xs
                            shadow-md
                        "
                    >
                        ●
                    </div>

                    <div>

                        <p class="text-[11px] text-[#9A9188]">
                            Lokasi pelayanan
                        </p>

                        <p class="text-sm font-semibold text-ink">
                            Desa Karangrejo · Manyar · Gresik
                        </p>

                    </div>

                </div>

            </div>



            <!-- RIGHT VISUAL -->

            <div class="relative">


                <!-- MAIN DARK CARD -->

                <div
                    class="
                        relative
                        bg-gradient-to-br
                        from-[#302C28]
                        via-[#282522]
                        to-[#1F1D1A]
                        rounded-[2rem]
                        p-7
                        md:p-9
                        shadow-[0_35px_90px_rgba(40,37,34,0.22)]
                        overflow-hidden
                        animate-float
                    "
                >


                    <!-- CARD GLOW -->

                    <div
                        class="
                            absolute
                            -top-28
                            -right-28
                            w-80
                            h-80
                            rounded-full
                            bg-[#B79A62]/10
                            blur-[80px]
                        "
                    ></div>


                    <!-- RINGS -->

                    <div
                        class="
                            absolute
                            -top-28
                            -right-28
                            w-72
                            h-72
                            rounded-full
                            border
                            border-white/10
                        "
                    ></div>

                    <div
                        class="
                            absolute
                            -top-10
                            -right-10
                            w-48
                            h-48
                            rounded-full
                            border
                            border-[#B79A62]/20
                        "
                    ></div>


                    <div class="relative">


                        <!-- TOP -->

                        <div
                            class="
                                flex
                                items-center
                                justify-between
                                mb-14
                            "
                        >

                            <div
                                class="
                                    w-14
                                    h-14
                                    rounded-2xl
                                    bg-white
                                    p-1.5
                                    shadow-lg
                                "
                            >

                                <img
                                    src="assets/logo-desa.jpg"
                                    alt="Logo Desa Karangrejo"
                                    class="
                                        w-full
                                        h-full
                                        object-cover
                                        rounded-xl
                                    "
                                >

                            </div>


                            <div
                                class="
                                    flex
                                    items-center
                                    gap-2
                                    text-[10px]
                                    uppercase
                                    tracking-[0.18em]
                                    text-[#C6BEB4]
                                "
                            >

                                <span
                                    class="
                                        w-2
                                        h-2
                                        rounded-full
                                        bg-[#D8C59B]
                                        animate-pulse
                                    "
                                ></span>

                                Sistem Aktif

                            </div>

                        </div>


                        <!-- LABEL -->

                        <p
                            class="
                                text-[10px]
                                uppercase
                                tracking-[0.28em]
                                text-[#B79A62]
                            "
                        >
                            SIPAKAR
                        </p>


                        <!-- TITLE -->

                        <h2
                            class="
                                font-serif
                                text-3xl
                                md:text-4xl
                                text-white
                                leading-tight
                                mt-3
                            "
                        >

                            Satu sistem untuk

                            <span
                                class="
                                    block
                                    text-[#D8C59B]
                                    italic
                                "
                            >
                                berbagai kebutuhan.
                            </span>

                        </h2>


                        <!-- SERVICE LIST -->

                        <div class="mt-9 space-y-3">


                            <!-- ITEM 1 -->

                            <div
                                class="
                                    group
                                    flex
                                    items-center
                                    gap-4
                                    bg-white/[0.055]
                                    hover:bg-white/[0.09]
                                    border
                                    border-white/[0.08]
                                    rounded-2xl
                                    p-4
                                    transition
                                "
                            >

                                <div
                                    class="
                                        w-11
                                        h-11
                                        shrink-0
                                        rounded-xl
                                        bg-[#B79A62]/10
                                        border
                                        border-[#B79A62]/10
                                        text-[#D8C59B]
                                        flex
                                        items-center
                                        justify-center
                                        font-serif
                                    "
                                >
                                    01
                                </div>

                                <div>

                                    <p class="text-white text-sm font-semibold">
                                        Pengajuan Online
                                    </p>

                                    <p class="text-[#918A82] text-xs mt-1">
                                        Ajukan dokumen tanpa harus antre
                                    </p>

                                </div>

                            </div>


                            <!-- ITEM 2 -->

                            <div
                                class="
                                    group
                                    flex
                                    items-center
                                    gap-4
                                    bg-white/[0.055]
                                    hover:bg-white/[0.09]
                                    border
                                    border-white/[0.08]
                                    rounded-2xl
                                    p-4
                                    transition
                                "
                            >

                                <div
                                    class="
                                        w-11
                                        h-11
                                        shrink-0
                                        rounded-xl
                                        bg-[#B79A62]/10
                                        border
                                        border-[#B79A62]/10
                                        text-[#D8C59B]
                                        flex
                                        items-center
                                        justify-center
                                        font-serif
                                    "
                                >
                                    02
                                </div>

                                <div>

                                    <p class="text-white text-sm font-semibold">
                                        Pantau Status
                                    </p>

                                    <p class="text-[#918A82] text-xs mt-1">
                                        Ketahui perkembangan pengajuan
                                    </p>

                                </div>

                            </div>


                            <!-- ITEM 3 -->

                            <div
                                class="
                                    group
                                    flex
                                    items-center
                                    gap-4
                                    bg-white/[0.055]
                                    hover:bg-white/[0.09]
                                    border
                                    border-white/[0.08]
                                    rounded-2xl
                                    p-4
                                    transition
                                "
                            >

                                <div
                                    class="
                                        w-11
                                        h-11
                                        shrink-0
                                        rounded-xl
                                        bg-[#B79A62]/10
                                        border
                                        border-[#B79A62]/10
                                        text-[#D8C59B]
                                        flex
                                        items-center
                                        justify-center
                                        font-serif
                                    "
                                >
                                    03
                                </div>

                                <div>

                                    <p class="text-white text-sm font-semibold">
                                        Informasi Layanan
                                    </p>

                                    <p class="text-[#918A82] text-xs mt-1">
                                        Persyaratan tersedia secara online
                                    </p>

                                </div>

                            </div>

                        </div>


                        <!-- BOTTOM -->

                        <div
                            class="
                                mt-7
                                pt-6
                                border-t
                                border-white/10
                                flex
                                justify-between
                                items-center
                            "
                        >

                            <span class="text-xs text-[#817A73]">
                                Desa Karangrejo
                            </span>

                            <span class="text-xs text-[#D8C59B]">
                                Gresik, Jawa Timur
                            </span>

                        </div>

                    </div>

                </div>


                <!-- FLOATING CARD -->

                <div
                    class="
                        absolute
                        -bottom-6
                        -left-6
                        bg-white/95
                        backdrop-blur
                        border
                        border-[#E9E0D2]
                        rounded-2xl
                        p-4
                        shadow-card
                        hidden sm:block
                    "
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="
                                w-10
                                h-10
                                rounded-xl
                                bg-[#F3ECE1]
                                text-[#8D7651]
                                flex
                                items-center
                                justify-center
                                font-semibold
                            "
                        >
                            ✓
                        </div>

                        <div>

                            <p class="text-[11px] text-[#9A9188]">
                                Pelayanan digital
                            </p>

                            <p class="text-sm font-bold text-ink">
                                Mudah & Transparan
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     ABOUT
========================================================= -->

<section
    id="tentang"
    class="
        relative
        overflow-hidden
        bg-gradient-to-b
        from-[#FFFDFC]
        via-white
        to-[#F7F1E8]
        py-28
    "
>


    <!-- GLOW -->

    <div
        class="
            absolute
            -right-40
            top-20
            w-96
            h-96
            rounded-full
            bg-[#D8C59B]/10
            blur-[100px]
        "
    ></div>


    <div class="
        relative
        max-w-7xl
        mx-auto
        px-5
        lg:px-8
    ">

        <div
            class="
                grid
                lg:grid-cols-2
                gap-16
                items-start
            "
        >


            <!-- LEFT -->

            <div>

                <div class="flex items-center gap-3">

                    <span class="w-10 h-px bg-gold"></span>

                    <span
                        class="
                            text-[10px]
                            uppercase
                            tracking-[0.22em]
                            text-muted
                            font-semibold
                        "
                    >
                        Tentang SIPAKAR
                    </span>

                </div>


                <h2
                    class="
                        font-serif
                        text-4xl
                        md:text-5xl
                        text-ink
                        mt-5
                        leading-tight
                    "
                >

                    Pelayanan yang

                    <span class="block italic text-[#8D7651]">
                        sederhana.
                    </span>

                </h2>

            </div>


            <!-- RIGHT -->

            <div>

                <p
                    class="
                        text-[#756D65]
                        leading-8
                        text-base
                    "
                >

                    SIPAKAR merupakan Sistem Informasi Pelayanan
                    Masyarakat Desa Karangrejo yang dirancang untuk
                    mendukung proses pelayanan administrasi desa
                    secara digital.

                </p>


                <p
                    class="
                        text-[#756D65]
                        leading-8
                        text-base
                        mt-5
                    "
                >

                    Melalui sistem ini, masyarakat dapat memperoleh
                    informasi layanan, mengajukan permohonan,
                    mengunggah dokumen persyaratan, serta memantau
                    status pengajuan dalam satu sistem.

                </p>


                <div
                    class="
                        mt-8
                        flex
                        items-center
                        gap-3
                        text-sm
                        font-semibold
                        text-brown
                    "
                >

                    <span class="text-gold">
                        —
                    </span>

                    Desa Karangrejo

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     SERVICES
========================================================= -->

<section
    id="layanan"
    class="
        relative
        overflow-hidden
        bg-gradient-to-br
        from-[#F8F5EF]
        via-[#F2EBDD]
        to-[#FFFDFC]
        py-28
    "
>


    <!-- BACKGROUND GLOW -->

    <div
        class="
            absolute
            -top-32
            right-[-100px]
            w-[450px]
            h-[450px]
            rounded-full
            bg-[#D8C59B]/15
            blur-[110px]
        "
    ></div>


    <div
        class="
            absolute
            bottom-[-150px]
            left-[-100px]
            w-[400px]
            h-[400px]
            rounded-full
            bg-white/80
            blur-[100px]
        "
    ></div>


    <div class="
        relative
        max-w-7xl
        mx-auto
        px-5
        lg:px-8
    ">


        <!-- HEADER -->

        <div
            class="
                flex
                flex-col
                md:flex-row
                md:items-end
                justify-between
                gap-6
                mb-12
            "
        >

            <div>

                <div class="flex items-center gap-3">

                    <span class="w-10 h-px bg-gold"></span>

                    <span
                        class="
                            text-[10px]
                            uppercase
                            tracking-[0.22em]
                            text-muted
                            font-semibold
                        "
                    >
                        Pelayanan
                    </span>

                </div>


                <h2
                    class="
                        font-serif
                        text-4xl
                        md:text-5xl
                        text-ink
                        mt-5
                    "
                >
                    Layanan masyarakat
                </h2>

            </div>


            <p
                class="
                    text-sm
                    text-[#7B7269]
                    leading-7
                    max-w-md
                "
            >

                Pilih layanan yang Anda butuhkan dan
                lakukan pengajuan melalui SIPAKAR.

            </p>

        </div>



        <!-- SERVICE CARDS -->

        <div
            class="
                grid
                md:grid-cols-2
                lg:grid-cols-4
                gap-5
            "
        >


            <!-- CARD 01 -->

            <div
                class="
                    group
                    bg-white/80
                    backdrop-blur
                    border
                    border-white
                    rounded-2xl
                    p-6
                    shadow-card
                    hover:-translate-y-2
                    hover:shadow-soft
                    transition
                    duration-300
                "
            >

                <div class="flex justify-between items-start">

                    <span
                        class="
                            font-serif
                            text-3xl
                            text-gold
                        "
                    >
                        01
                    </span>

                    <span
                        class="
                            text-[#C8BCA9]
                            group-hover:text-gold
                            group-hover:translate-x-1
                            group-hover:-translate-y-1
                            transition
                        "
                    >
                        ↗
                    </span>

                </div>


                <div
                    class="
                        mt-12
                        w-10
                        h-px
                        bg-[#E6DDCF]
                    "
                ></div>


                <h3
                    class="
                        text-lg
                        font-semibold
                        text-ink
                        mt-5
                        leading-6
                    "
                >

                    Surat Keterangan
                    Domisili

                </h3>


                <p
                    class="
                        text-sm
                        text-[#918880]
                        leading-6
                        mt-3
                    "
                >

                    Pelayanan surat keterangan
                    domisili bagi masyarakat.

                </p>

            </div>



            <!-- CARD 02 -->

            <div
                class="
                    group
                    bg-white/80
                    backdrop-blur
                    border
                    border-white
                    rounded-2xl
                    p-6
                    shadow-card
                    hover:-translate-y-2
                    hover:shadow-soft
                    transition
                    duration-300
                "
            >

                <div class="flex justify-between items-start">

                    <span
                        class="
                            font-serif
                            text-3xl
                            text-gold
                        "
                    >
                        02
                    </span>

                    <span
                        class="
                            text-[#C8BCA9]
                            group-hover:text-gold
                            group-hover:translate-x-1
                            group-hover:-translate-y-1
                            transition
                        "
                    >
                        ↗
                    </span>

                </div>


                <div
                    class="
                        mt-12
                        w-10
                        h-px
                        bg-[#E6DDCF]
                    "
                ></div>


                <h3
                    class="
                        text-lg
                        font-semibold
                        text-ink
                        mt-5
                        leading-6
                    "
                >

                    Surat Keterangan
                    Usaha

                </h3>


                <p
                    class="
                        text-sm
                        text-[#918880]
                        leading-6
                        mt-3
                    "
                >

                    Pelayanan administrasi surat
                    keterangan usaha.

                </p>

            </div>



            <!-- CARD 03 -->

            <div
                class="
                    group
                    bg-white/80
                    backdrop-blur
                    border
                    border-white
                    rounded-2xl
                    p-6
                    shadow-card
                    hover:-translate-y-2
                    hover:shadow-soft
                    transition
                    duration-300
                "
            >

                <div class="flex justify-between items-start">

                    <span
                        class="
                            font-serif
                            text-3xl
                            text-gold
                        "
                    >
                        03
                    </span>

                    <span
                        class="
                            text-[#C8BCA9]
                            group-hover:text-gold
                            group-hover:translate-x-1
                            group-hover:-translate-y-1
                            transition
                        "
                    >
                        ↗
                    </span>

                </div>


                <div
                    class="
                        mt-12
                        w-10
                        h-px
                        bg-[#E6DDCF]
                    "
                ></div>


                <h3
                    class="
                        text-lg
                        font-semibold
                        text-ink
                        mt-5
                        leading-6
                    "
                >

                    Pengantar
                    SKCK

                </h3>


                <p
                    class="
                        text-sm
                        text-[#918880]
                        leading-6
                        mt-3
                    "
                >

                    Surat pengantar untuk
                    keperluan pembuatan SKCK.

                </p>

            </div>



            <!-- CARD 04 -->

            <div
                class="
                    group
                    bg-white/80
                    backdrop-blur
                    border
                    border-white
                    rounded-2xl
                    p-6
                    shadow-card
                    hover:-translate-y-2
                    hover:shadow-soft
                    transition
                    duration-300
                "
            >

                <div class="flex justify-between items-start">

                    <span
                        class="
                            font-serif
                            text-3xl
                            text-gold
                        "
                    >
                        04
                    </span>

                    <span
                        class="
                            text-[#C8BCA9]
                            group-hover:text-gold
                            group-hover:translate-x-1
                            group-hover:-translate-y-1
                            transition
                        "
                    >
                        ↗
                    </span>

                </div>


                <div
                    class="
                        mt-12
                        w-10
                        h-px
                        bg-[#E6DDCF]
                    "
                ></div>


                <h3
                    class="
                        text-lg
                        font-semibold
                        text-ink
                        mt-5
                        leading-6
                    "
                >

                    Surat Keterangan
                    Tidak Mampu

                </h3>


                <p
                    class="
                        text-sm
                        text-[#918880]
                        leading-6
                        mt-3
                    "
                >

                    Pelayanan surat keterangan
                    tidak mampu.

                </p>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     INFORMATION / STATISTICS
========================================================= -->

<section
    id="informasi"
    class="
        relative
        overflow-hidden
        bg-white
        py-24
    "
>


    <div
        class="
            absolute
            top-1/2
            left-1/2
            -translate-x-1/2
            -translate-y-1/2
            w-[500px]
            h-[300px]
            rounded-full
            bg-[#D8C59B]/10
            blur-[120px]
        "
    ></div>


    <div
        class="
            relative
            max-w-7xl
            mx-auto
            px-5
            lg:px-8
        "
    >

        <div
            class="
                border-y
                border-[#E9E0D2]
                py-14
                grid
                md:grid-cols-3
            "
        >


            <!-- STAT 1 -->

            <div
                class="
                    px-6
                    text-center
                    md:text-left
                    md:border-r
                    border-[#E9E0D2]
                "
            >

                <p
                    class="
                        font-serif
                        text-5xl
                        text-ink
                    "
                >
                    04
                </p>

                <p
                    class="
                        text-sm
                        text-[#8B8177]
                        mt-2
                    "
                >
                    Jenis pelayanan
                </p>

            </div>


            <!-- STAT 2 -->

            <div
                class="
                    px-6
                    mt-10
                    md:mt-0
                    text-center
                    md:text-left
                    md:border-r
                    border-[#E9E0D2]
                "
            >

                <p
                    class="
                        font-serif
                        text-5xl
                        text-ink
                    "
                >
                    24/7
                </p>

                <p
                    class="
                        text-sm
                        text-[#8B8177]
                        mt-2
                    "
                >
                    Akses informasi
                </p>

            </div>


            <!-- STAT 3 -->

            <div
                class="
                    px-6
                    mt-10
                    md:mt-0
                    text-center
                    md:text-left
                "
            >

                <p
                    class="
                        font-serif
                        text-5xl
                        text-ink
                    "
                >
                    01
                </p>

                <p
                    class="
                        text-sm
                        text-[#8B8177]
                        mt-2
                    "
                >
                    Sistem pelayanan
                </p>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     CTA
========================================================= -->

<section
    class="
        relative
        overflow-hidden
        bg-gradient-to-br
        from-[#F7F1E8]
        via-[#FFFDFC]
        to-[#E8DDCC]
        py-24
    "
>


    <!-- GLOW -->

    <div
        class="
            absolute
            top-0
            right-0
            w-[500px]
            h-[500px]
            rounded-full
            bg-[#D8C59B]/20
            blur-[120px]
        "
    ></div>


    <div class="
        relative
        max-w-5xl
        mx-auto
        px-5
        lg:px-8
    ">

        <div
            class="
                relative
                overflow-hidden
                rounded-[2rem]
                bg-gradient-to-br
                from-[#302C28]
                to-[#201E1B]
                px-7
                py-16
                md:px-16
                text-center
                shadow-[0_30px_80px_rgba(40,37,34,0.18)]
            "
        >


            <!-- DECORATIVE -->

            <div
                class="
                    absolute
                    -top-32
                    -right-32
                    w-80
                    h-80
                    rounded-full
                    border
                    border-white/10
                "
            ></div>

            <div
                class="
                    absolute
                    -bottom-32
                    -left-32
                    w-80
                    h-80
                    rounded-full
                    border
                    border-[#B79A62]/20
                "
            ></div>


            <div class="relative">

                <span
                    class="
                        text-[10px]
                        uppercase
                        tracking-[0.28em]
                        text-[#D8C59B]
                        font-semibold
                    "
                >
                    SIPAKAR
                </span>


                <h2
                    class="
                        font-serif
                        text-4xl
                        md:text-5xl
                        text-white
                        mt-5
                    "
                >
                    Butuh pelayanan desa?
                </h2>


                <p
                    class="
                        text-[#A8A099]
                        max-w-xl
                        mx-auto
                        mt-5
                        leading-7
                    "
                >

                    Akses SIPAKAR dan ajukan pelayanan
                    administrasi Desa Karangrejo dengan lebih mudah.

                </p>


                <a
                    href="login.php"
                    class="
                        inline-flex
                        items-center
                        gap-4
                        bg-[#D8C59B]
                        hover:bg-[#E2D1AA]
                        text-[#292622]
                        px-7
                        py-3.5
                        rounded-xl
                        mt-8
                        text-sm
                        font-bold
                        transition
                        shadow-lg
                    "
                >

                    Mulai Sekarang

                    <span>
                        →
                    </span>

                </a>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     FOOTER
========================================================= -->

<footer class="bg-[#292622] text-white">

    <div class="max-w-7xl mx-auto px-5 lg:px-8 py-14">

        <div
            class="
                grid
                md:grid-cols-2
                lg:grid-cols-3
                gap-12
            "
        >


            <!-- BRAND -->

            <div>

                <div class="flex items-center gap-3">

                    <div
                        class="
                            w-11
                            h-11
                            rounded-xl
                            bg-white
                            p-1
                        "
                    >

                        <img
                            src="assets/logo-desa.jpg"
                            alt="Logo Desa Karangrejo"
                            class="
                                w-full
                                h-full
                                object-cover
                                rounded-lg
                            "
                        >

                    </div>


                    <div>

                        <p class="font-bold tracking-wide">
                            SIPAKAR
                        </p>

                        <p
                            class="
                                text-[9px]
                                uppercase
                                tracking-[0.2em]
                                text-[#B79A62]
                            "
                        >
                            Desa Karangrejo
                        </p>

                    </div>

                </div>


                <p
                    class="
                        text-sm
                        text-[#9E968E]
                        leading-7
                        mt-5
                        max-w-sm
                    "
                >

                    Sistem Informasi Pelayanan Masyarakat
                    Desa Karangrejo untuk mendukung pelayanan
                    administrasi yang lebih mudah dan transparan.

                </p>

            </div>



            <!-- INFORMATION -->

            <div>

                <p
                    class="
                        text-sm
                        font-semibold
                        mb-5
                    "
                >
                    Informasi Desa
                </p>


                <p
                    class="
                        text-sm
                        text-[#9E968E]
                        leading-7
                    "
                >

                    Desa Karangrejo<br>
                    Kecamatan Manyar<br>
                    Kabupaten Gresik<br>
                    Jawa Timur

                </p>

            </div>



            <!-- NAVIGATION -->

            <div>

                <p
                    class="
                        text-sm
                        font-semibold
                        mb-5
                    "
                >
                    Navigasi
                </p>


                <div
                    class="
                        space-y-3
                        text-sm
                        text-[#9E968E]
                    "
                >

                    <a
                        href="#beranda"
                        class="block hover:text-white transition"
                    >
                        Beranda
                    </a>

                    <a
                        href="#tentang"
                        class="block hover:text-white transition"
                    >
                        Tentang SIPAKAR
                    </a>

                    <a
                        href="#layanan"
                        class="block hover:text-white transition"
                    >
                        Layanan
                    </a>

                    <a
                        href="login.php"
                        class="block hover:text-white transition"
                    >
                        Masuk
                    </a>

                </div>

            </div>

        </div>


        <!-- COPYRIGHT -->

        <div
            class="
                border-t
                border-white/10
                mt-12
                pt-6
                flex
                flex-col
                sm:flex-row
                justify-between
                gap-3
                text-xs
                text-[#746D66]
            "
        >

            <p>
                © 2026 SIPAKAR — Desa Karangrejo
            </p>

            <p>
                Sistem Informasi Pelayanan Masyarakat
            </p>

        </div>

    </div>

</footer>


</body>
</html>