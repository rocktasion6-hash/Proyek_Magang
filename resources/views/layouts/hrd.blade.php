<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @yield('title', 'HRD')
    </title>

    {{-- TAILWIND CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- ALPINE JS --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('styles')

</head>

<body class="
    m-0 box-border overflow-x-hidden
    bg-[#fdfdfc] text-[#111827]
    [font-family:Arial,sans-serif]

    [&_[x-cloak]]:!hidden

    [&_:where(.card)]:mb-5
    [&_:where(.card)]:rounded-xl
    [&_:where(.card)]:border
    [&_:where(.card)]:border-[#e5e7eb]
    [&_:where(.card)]:bg-white
    [&_:where(.card)]:p-5

    [&_:where(.alert)]:mb-5
    [&_:where(.alert)]:rounded-lg
    [&_:where(.alert)]:px-4
    [&_:where(.alert)]:py-3
    [&_:where(.alert)]:text-[14px]
    [&_:where(.alert)]:font-medium

    [&_:where(.alert-success)]:border
    [&_:where(.alert-success)]:border-[#4a7c59]
    [&_:where(.alert-success)]:bg-[#f4f6f4]
    [&_:where(.alert-success)]:text-[#2c4a3e]

    [&_:where(.alert-error)]:border
    [&_:where(.alert-error)]:border-[#fecaca]
    [&_:where(.alert-error)]:bg-[#fef2f2]
    [&_:where(.alert-error)]:text-[#991b1b]
">

@php

    /*
    |--------------------------------------------------------------------------
    | CLASS TAILWIND MENU SIDEBAR
    |--------------------------------------------------------------------------
    */

    $menuTitleClass = '
        menu-title
        px-5 pt-4 pb-1.5
        text-[11px] font-bold uppercase
        tracking-[0.06em]
        text-[#e3b535]
    ';

    $menuContainerClass = '
        menu px-3 pb-2
    ';

    $menuLinkClass = '
        block mb-[3px]
        rounded-lg px-3 py-2.5
        text-[14px] font-medium
        no-underline text-[#f4f6f4]
        hover:bg-[#4a7c59]
        hover:text-[#fdfdfc]
    ';

    $menuActiveClass = '
        active
        !bg-[#4a7c59]
        !text-[#fdfdfc]
        !font-bold
        border-l-[3px]
        border-[#e3b535]
    ';

@endphp

<div id="hrd-app"
     class="app group flex min-h-screen w-full">

    {{-- ==========================================
         SIDEBAR
    ========================================== --}}

    <aside
        id="hrd-sidebar"

        class="
            sidebar
            fixed bottom-0 left-0 top-0
            z-[1000]

            w-[230px]
            min-[701px]:w-[260px]

            -translate-x-full
            [&.is-open]:translate-x-0

            overflow-y-auto

            border-r
            border-[#fdfdfc]/[0.14]

            bg-[#2c4a3e]
            text-[#fdfdfc]

            transition-transform
            duration-[220ms]
            ease-[ease]
        "
    >

        {{-- ==========================================
             BRAND SIDEBAR
        ========================================== --}}

        <div class="
            brand
            flex items-center justify-between
            gap-3 border-b
            border-[#fdfdfc]/[0.14]
            p-5
        ">

            <div>

                <h2 class="
                    m-0 text-[18px]
                    font-bold text-[#fdfdfc]
                ">

                    SIM Penilaian

                </h2>

                <p class="
                    m-0 mt-1
                    text-[12px]
                    text-[#f4f6f4]
                    opacity-[0.85]
                ">

                    Panel HRD

                </p>

            </div>

            {{-- TOMBOL TUTUP SIDEBAR --}}

            <button
                type="button"

                onclick="toggleSidebar(false)"

                aria-label="Tutup menu"

                class="
                    close-sidebar-btn
                    inline-flex h-8 w-8
                    shrink-0 cursor-pointer
                    items-center justify-center

                    rounded-lg border-0

                    bg-[#4a7c59]
                    text-[16px] font-bold
                    leading-none text-[#fdfdfc]

                    hover:bg-[#e3b535]
                    hover:text-[#111827]
                "
            >

                &times;

            </button>

        </div>

        {{-- ==========================================
             MENU UTAMA
        ========================================== --}}

        <div class="{{ $menuTitleClass }}">

            Utama

        </div>

        <div class="{{ $menuContainerClass }}">

            {{-- DASHBOARD --}}

            <a
                href="{{ route('hrd.dashboard') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.dashboard')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Dashboard

            </a>

        </div>

        {{-- ==========================================
             DATA MASTER
        ========================================== --}}

        <div class="{{ $menuTitleClass }}">

            Data Master

        </div>

        <div class="{{ $menuContainerClass }}">

            {{-- MANAJEMEN KARYAWAN --}}

            <a
                href="{{ route('hrd.karyawan.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.karyawan.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Manajemen Karyawan

            </a>

            {{-- MANAJEMEN DEPARTEMEN --}}

            <a
                href="{{ route('hrd.departemen.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.departemen.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Manajemen Departemen

            </a>

            {{-- MANAJEMEN JABATAN --}}

            <a
                href="{{ route('hrd.jabatan.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.jabatan.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Manajemen Jabatan

            </a>

            {{-- MANAJEMEN SKILL --}}

            <a
                href="{{ route('hrd.skill.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.skill.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Manajemen Skill

            </a>

        </div>

        {{-- ==========================================
             PENILAIAN
        ========================================== --}}

        <div class="{{ $menuTitleClass }}">

            Penilaian

        </div>

        <div class="{{ $menuContainerClass }}">

            {{-- BANK SOAL --}}

            <a
                href="{{ route('hrd.soal.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.soal.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Bank Soal

            </a>

            {{-- ASSESSMENT --}}

            <a
                href="{{ route('hrd.assessment.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.assessment.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Assessment

            </a>

            {{-- HASIL PENILAIAN --}}

            <a
                href="{{ route('hrd.hasil-assessment.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.hasil-assessment.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Hasil Penilaian

            </a>

        </div>

        {{-- ==========================================
             PENGEMBANGAN
        ========================================== --}}

        <div class="{{ $menuTitleClass }}">

            Pengembangan

        </div>

        <div class="{{ $menuContainerClass }}">

            {{-- KENAIKAN JABATAN --}}

            <a
                href="{{ route('hrd.kenaikan-jabatan.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.kenaikan-jabatan.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Kenaikan Jabatan

            </a>

            {{-- PEMINDAHAN JABATAN --}}

            <a
                href="{{ route('hrd.pemindahan-jabatan.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.pemindahan-jabatan.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Pemindahan Jabatan

            </a>

            {{-- PENINGKATAN SKILL --}}

            <a
                href="{{ route('hrd.peningkatan-skill.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.peningkatan-skill.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Peningkatan Skill

            </a>

        </div>

        {{-- ==========================================
             RIWAYAT DAN LAPORAN
        ========================================== --}}

        <div class="{{ $menuTitleClass }}">

            Riwayat &amp; Laporan

        </div>

        <div class="{{ $menuContainerClass }}">

            {{-- RIWAYAT --}}

            <a
                href="{{ route('hrd.riwayat.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.riwayat.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Riwayat

            </a>

            {{-- LAPORAN DAN ANALITIK --}}

            <a
                href="{{ route('hrd.laporan.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.laporan.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Laporan &amp; Analitik

            </a>

            {{-- BLOCKCHAIN EXPLORER --}}

            <a
                href="{{ route('hrd.blockchain.index') }}"

                class="
                    {{ $menuLinkClass }}

                    {{ request()->routeIs('hrd.blockchain.*')
                        ? $menuActiveClass
                        : '' }}
                "
            >

                Blockchain Explorer

            </a>

        </div>

        {{-- ==========================================
             LOGOUT SIDEBAR
        ========================================== --}}

        <div class="
            logout-section
            mt-4 border-t
            border-[#fdfdfc]/[0.14]
            px-3 pt-3.5 pb-5
        ">

            <form
                method="POST"
                action="{{ route('logout') }}"
            >

                @csrf

                <button
                    type="submit"

                    class="
                        logout-button
                        w-full cursor-pointer
                        rounded-lg border-0
                        bg-[#991b1b]
                        px-3 py-2.5

                        text-[14px]
                        font-semibold
                        text-[#fdfdfc]

                        hover:bg-[#7f1d1d]
                    "
                >

                    Keluar

                </button>

            </form>

        </div>

    </aside>

    {{-- ==========================================
         MAIN CONTENT

         Lebar konten mengikuti kondisi sidebar.
         Sidebar tertutup : 100%
         Sidebar terbuka  : 100% - lebar sidebar
    ========================================== --}}

    <main class="
        main
        ml-0 min-h-screen
        w-full
        bg-[#fdfdfc]

        transition-[margin-left,width]
        duration-[220ms]
        ease-[ease]

        group-[.sidebar-open]:ml-[230px]
        group-[.sidebar-open]:w-[calc(100%_-_230px)]

        min-[701px]:group-[.sidebar-open]:ml-[260px]
        min-[701px]:group-[.sidebar-open]:w-[calc(100%_-_260px)]
    ">

        {{-- ==========================================
             NAVBAR / TOPBAR
        ========================================== --}}

        <header class="
            topbar
            sticky top-0 z-[900]

            flex h-[68px]
            items-center justify-between
            gap-3

            border-b
            border-[#e5e7eb]

            bg-white
            px-5
        ">

            {{-- ==========================================
                 NAVBAR BAGIAN KIRI
            ========================================== --}}

            <div class="
                topbar-left
                flex items-center gap-3
            ">

                {{-- TOMBOL HAMBURGER --}}

                <button
                    type="button"

                    onclick="toggleSidebar()"

                    aria-label="Buka menu navigasi"

                    class="
                        hamburger-btn

                        inline-flex
                        h-10 w-10
                        shrink-0
                        cursor-pointer

                        flex-col
                        items-center
                        justify-center
                        gap-1

                        rounded-lg
                        border
                        border-[#e2e8e4]

                        bg-[#f4f6f4]
                        text-[#2c4a3e]

                        hover:border-[#2c4a3e]
                        hover:bg-[#2c4a3e]
                        hover:text-[#fdfdfc]
                    "
                >

                    <span class="
                        hamburger-line
                        block h-0.5 w-4
                        bg-current
                    "></span>

                    <span class="
                        hamburger-line
                        block h-0.5 w-4
                        bg-current
                    "></span>

                    <span class="
                        hamburger-line
                        block h-0.5 w-4
                        bg-current
                    "></span>

                </button>

                {{-- ==========================================
                     JUDUL DAN DESKRIPSI HALAMAN
                ========================================== --}}

                <div class="
                    flex min-w-0 flex-col
                    justify-center gap-1
                ">

                    {{-- JUDUL HALAMAN --}}

                    <div class="
                        page-title
                        text-[18px]
                        font-bold
                        leading-tight
                        text-[#2c4a3e]
                    ">

                        @yield('page_title', 'Dashboard HRD')

                    </div>

                    {{-- DESKRIPSI HALAMAN --}}

                    @hasSection('page_description')

                        <p class="
                            m-0
                            text-xs
                            font-normal
                            leading-relaxed
                            text-gray-500
                        ">

                            @yield('page_description')

                        </p>

                    @endif

                </div>

            </div>

            {{-- ==========================================
                 NAVBAR BAGIAN KANAN
                 DROPDOWN AKUN HRD
            ========================================== --}}

            <div
                x-data="{ open: false }"

                @keydown.escape.window="open = false"

                class="
                    hrd-account-wrap
                    relative inline-block
                "
            >

                {{-- TOMBOL AKUN --}}

                <button
                    type="button"

                    @click="open = !open"

                    :aria-expanded="open.toString()"

                    class="
                        hrd-account-trigger

                        inline-flex
                        cursor-pointer
                        items-center
                        justify-between
                        gap-4

                        rounded-xl
                        border
                        border-[#233c32]

                        bg-white
                        px-4 py-2

                        text-left
                        text-[#111827]

                        transition-[background-color]
                        duration-150
                        ease-[ease]

                        hover:bg-[#f9fafb]
                    "
                >

                    {{-- INFORMASI AKUN --}}

                    <span class="
                        hrd-account-info
                        flex flex-col items-end
                    ">

                        {{-- NAMA AKUN --}}

                        <span class="
                            hrd-account-name
                            block
                            text-[14.5px]
                            font-bold
                            leading-[1.2]
                            text-[#111827]
                        ">

                            {{ auth()->user()->name }}

                        </span>

                        {{-- ROLE AKUN --}}

                        <span class="
                            hrd-account-role
                            mt-0.5 block
                            text-[12.5px]
                            font-normal
                            leading-[1.2]
                            text-[#4b5563]
                        ">

                            HRD

                        </span>

                    </span>

                    {{-- ICON DROPDOWN --}}

                    <span
                        aria-hidden="true"

                        class="
                            hrd-caret
                            mt-[3px]
                            text-[9px]
                            leading-none
                            text-[#111827]
                        "
                    >

                        &#9662;

                    </span>

                </button>

                {{-- ==========================================
                     DROPDOWN LOGOUT
                ========================================== --}}

                <div
                    :class="{ 'hidden': !open }"

                    @click.outside="open = false"

                    class="
                        hrd-dropdown-menu
                        hidden
                        absolute
                        left-0 right-0
                        top-[calc(100%_+_6px)]

                        z-50
                        w-full

                        rounded-[14px]
                        border
                        border-[#d1d5db]

                        bg-white
                        p-2

                        shadow-[0_6px_16px_rgba(0,0,0,0.1)]
                    "

                    role="menu"
                >

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >

                        @csrf

                        <button
                            type="submit"

                            class="
                                hrd-btn-logout

                                flex w-full
                                cursor-pointer
                                items-center
                                justify-center

                                whitespace-nowrap
                                rounded-[10px]
                                border
                                border-[#8f1919]

                                bg-[#fffafa]
                                px-3.5 py-[9px]

                                text-[14.5px]
                                font-bold
                                leading-[1.25]
                                text-[#8f1919]

                                transition-[background-color,color,border-color]
                                duration-[120ms]
                                ease-[ease]

                                hover:border-[#8f1919]
                                hover:bg-[#8f1919]
                                hover:text-white

                                active:border-[#8f1919]
                                active:bg-[#8f1919]
                                active:text-white
                            "
                        >

                            Logout

                        </button>

                    </form>

                </div>

            </div>

        </header>

        {{-- ==========================================
             ISI HALAMAN
        ========================================== --}}

        <section class="content p-6">

            {{-- ==========================================
                 NOTIFIKASI BERHASIL
            ========================================== --}}

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            {{-- ==========================================
                 NOTIFIKASI ERROR
            ========================================== --}}

            @if(session('error'))

                <div class="alert alert-error">

                    {{ session('error') }}

                </div>

            @endif

            {{-- KONTEN SETIAP HALAMAN --}}

            @yield('content')

        </section>

    </main>

</div>

{{-- ==========================================
     JAVASCRIPT SIDEBAR
========================================== --}}

<script>

    function toggleSidebar(forceState = null) {

        const app = document.getElementById('hrd-app');

        const sidebar = document.getElementById('hrd-sidebar');

        const isOpen = sidebar.classList.contains('is-open');

        const shouldOpen = forceState !== null
            ? forceState
            : !isOpen;

        if (shouldOpen) {

            sidebar.classList.add('is-open');

            app.classList.add('sidebar-open');

        } else {

            sidebar.classList.remove('is-open');

            app.classList.remove('sidebar-open');

        }

    }

    /*
     * Menutup sidebar ketika tombol Escape ditekan.
     */

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            toggleSidebar(false);

        }

    });

</script>

@stack('scripts')

</body>

</html>