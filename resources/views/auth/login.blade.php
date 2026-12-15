<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login - Sistem Penilaian Jabatan</title>

    {{-- LOGO TAB BROWSER --}}
    <link
        rel="icon"
        type="image/webp"
        href="{{ asset('logo.png') }}?v=2"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="m-0 min-h-dvh bg-white text-[#26352C] antialiased">

    <main class="grid min-h-dvh w-full lg:grid-cols-2">

        {{-- ========================================
             PANEL KIRI
        ======================================== --}}
        <section class="relative isolate flex min-h-[320px] flex-col overflow-hidden bg-[#2C4A3E] px-7 py-7 sm:px-10 lg:min-h-dvh lg:px-12 lg:py-10">

            {{-- BACKGROUND PERUSAHAAN --}}
            <img
                src="{{ asset('image/Baground.webp') }}"
                alt=""
                aria-hidden="true"
                class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
            >

            {{-- OVERLAY HIJAU --}}
            <div class="absolute inset-0 -z-10 bg-linear-to-b from-[#2C4A3E]/80 via-[#214B38]/85 to-[#183B2C]/95"></div>

            {{-- DEKORASI BACKGROUND --}}
            <div class="pointer-events-none absolute -right-36 -top-36 h-[420px] w-[420px] rounded-full border border-white/10"></div>

            <div class="pointer-events-none absolute -right-28 -top-28 h-[340px] w-[340px] rounded-full border border-white/10"></div>

            <div class="pointer-events-none absolute -bottom-52 -left-52 h-[550px] w-[550px] rounded-full border border-white/10"></div>

            <div class="pointer-events-none absolute -bottom-40 -left-40 h-[450px] w-[450px] rounded-full border border-white/10"></div>

            {{-- ========================================
                 IDENTITAS PERUSAHAAN
            ======================================== --}}
            <div class="relative flex items-center gap-4">

                <div class="flex h-13 w-[50px] shrink-0 items-center justify-center overflow-hidden rounded-lg bg-white p-2">

                    <img
                        src="{{ asset('image/images.webp') }}"
                        alt="Logo Perusahaan"
                        class="h-full w-full object-contain"
                    >

                </div>

                <div>

                    <p class="text-sm font-bold tracking-wide text-white">
                        SISTEM PENILAIAN
                    </p>

                    <p class="mt-1 text-xs text-white/75">
                        Human Resources Development
                    </p>

                </div>

            </div>

            {{-- ========================================
                 KONTEN UTAMA PANEL KIRI
            ======================================== --}}
            <div class="relative flex flex-1 flex-col items-center justify-center py-12 text-center lg:py-20">

                <p class="mb-5 text-sm font-medium tracking-wide text-white/80 sm:text-base">
                    Selamat datang kembali
                </p>

                <h1 class="text-[30px] font-bold leading-[1.2] tracking-tight text-white sm:text-[40px] lg:text-[44px] xl:text-[52px]">

                    Sistem Manajemen

                    <span class="block">
                        Penilaian Jabatan
                    </span>

                </h1>

                <div class="my-7 h-1 w-20 rounded-full bg-[#E3B535]"></div>

                <p class="max-w-[400px] text-sm leading-relaxed text-white/80 sm:text-base sm:leading-7">

                    Pengelolaan penilaian jabatan dan
                    pengembangan kompetensi karyawan
                    secara terintegrasi.

                </p>

            </div>

            {{-- FOOTER PANEL KIRI --}}
            <div class="relative hidden border-t border-white/15 pt-6 text-center lg:block">

                <p class="text-[13px] tracking-wide text-white/70">
                    Tsingshan Group Indonesia
                </p>

            </div>

        </section>

        {{-- ========================================
             PANEL KANAN - FORM LOGIN
        ======================================== --}}
        <section class="relative flex min-h-[500px] flex-col items-center justify-center bg-white px-6 py-12 sm:px-12 lg:min-h-dvh lg:px-12 xl:px-20">

            {{-- LEBAR FORM DIPERBESAR --}}
            <div class="w-full max-w-[550px]">

                {{-- ========================================
                     JUDUL LOGIN
                ======================================== --}}
                <div class="mb-10">

                    <h2 class="text-[32px] font-bold leading-tight tracking-tight text-[#2C4A3E] sm:text-[38px] xl:text-[42px]">

                        Masuk ke Akun

                    </h2>

                    <p class="mt-4 text-base leading-relaxed text-[#778079] xl:text-[17px]">

                        Silakan masuk menggunakan akun Anda
                        untuk melanjutkan.

                    </p>

                </div>

                {{-- ========================================
                     PESAN ERROR
                ======================================== --}}
                @if ($errors->any())

                    <div
                        role="alert"
                        class="mb-7 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-base text-red-700"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="mt-0.5 h-5 w-5 shrink-0"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="12" r="9"/>

                            <path
                                stroke-linecap="round"
                                d="M12 8v4m0 4h.01"
                            />
                        </svg>

                        <span>
                            {{ $errors->first() }}
                        </span>

                    </div>

                @endif

                {{-- ========================================
                     FORM LOGIN
                ======================================== --}}
                <form
                    method="POST"
                    action="{{ route('login.process') }}"
                    class="space-y-7"
                >

                    @csrf

                    {{-- ========================================
                         USERNAME
                    ======================================== --}}
                    <div>

                        <label
                            for="username"
                            class="mb-3 block text-base font-semibold text-[#2C4A3E]"
                        >

                            Username

                        </label>

                        <div class="relative">

                            {{-- ICON USER --}}
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-5 text-[#839086]">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-6 w-6"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    aria-hidden="true"
                                >

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"
                                    />

                                    <circle cx="12" cy="7" r="4"/>

                                </svg>

                            </div>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Masukkan username"
                                aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                                class="h-[62px] w-full rounded-lg border border-[#D4DED6] bg-[#F8FAF8] pl-14 pr-5 text-base text-[#26352C] outline-none transition-all duration-200 placeholder:text-[#9AA39C] focus:border-[#4A7C59] focus:bg-white focus:ring-2 focus:ring-[#4A7C59]/15"
                            >

                        </div>

                    </div>

                    {{-- ========================================
                         PASSWORD
                    ======================================== --}}
                    <div>

                        <label
                            for="password"
                            class="mb-3 block text-base font-semibold text-[#2C4A3E]"
                        >

                            Password

                        </label>

                        <div class="relative">

                            {{-- ICON LOCK --}}
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-5 text-[#839086]">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-6 w-6"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    aria-hidden="true"
                                >

                                    <rect
                                        x="4"
                                        y="11"
                                        width="16"
                                        height="10"
                                        rx="2"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M8 11V7a4 4 0 018 0v4"
                                    />

                                </svg>

                            </div>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                class="h-[62px] w-full rounded-lg border border-[#D4DED6] bg-[#F8FAF8] pl-14 pr-5 text-base text-[#26352C] outline-none transition-all duration-200 placeholder:text-[#9AA39C] focus:border-[#4A7C59] focus:bg-white focus:ring-2 focus:ring-[#4A7C59]/15"
                            >

                        </div>

                    </div>

                    {{-- ========================================
                         TOMBOL MASUK
                    ======================================== --}}
                    <div class="pt-3">

                        <button
                            type="submit"
                            class="flex h-[62px] w-full cursor-pointer items-center justify-center gap-3 rounded-lg border border-[#3B6649] bg-[#3B6649] px-6 text-[17px] font-semibold text-white transition-all duration-200 hover:border-[#2C4A3E] hover:bg-[#2C4A3E] focus:outline-none focus:ring-2 focus:ring-[#4A7C59]/30 focus:ring-offset-2 active:scale-[0.99]"
                        >

                            <span>Masuk</span>

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                                aria-hidden="true"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 12h14m-7-7l7 7-7 7"
                                />

                            </svg>

                        </button>

                    </div>

                </form>

                {{-- ========================================
                     FOOTER LOGIN
                ======================================== --}}
                <div class="mt-12 border-t border-[#E7EBE7] pt-7 text-center">

                    <p class="text-sm leading-relaxed text-[#929B94]">

                        Sistem Informasi Penilaian Jabatan

                    </p>

                    <p class="mt-2 text-[13px] text-[#929B94]">

                        &copy; {{ date('Y') }}
                        Human Resources Development

                    </p>

                </div>

            </div>

        </section>

    </main>

</body>

</html>
