
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login - Sistem Penilaian Jabatan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="relative flex min-h-screen items-center justify-center overflow-x-hidden bg-[#214B38] p-4 text-[#111827] sm:p-6">

    {{-- ========================================
         BACKGROUND LOGIN
    ======================================== --}}
    <img
        src="{{ asset('image/Baground.webp') }}"
        alt=""
        aria-hidden="true"
        class="fixed inset-0 z-0 h-full w-full object-cover"
    >

    {{-- Overlay hijau tua --}}
    <div
        class="fixed inset-0 z-0 bg-[#214B38]/50"
        aria-hidden="true"
    ></div>

    {{-- ========================================
         CARD LOGIN
    ======================================== --}}
    <div class="relative z-10 w-full max-w-md rounded-2xl border border-[#DDE5DC]/80 bg-[#F5F6EF]/95 px-6 pb-8 pt-5 shadow-xl sm:px-8 sm:pt-6">

        {{-- LOGO --}}
        <div class="mb-3 flex justify-center">
            <img
                src="{{ asset('image/images.jpg') }}"
                alt="Logo Perusahaan"
                class="h-14 w-auto rounded-xl object-contain sm:h-16"
            >
        </div>

        {{-- JUDUL --}}
        <div class="mb-6 text-center">

            <h1 class="text-[22px] font-bold leading-tight text-[#214B38] sm:text-2xl">
                Sistem Penilaian Jabatan
            </h1>

            <p class="mt-2 text-sm text-[#6B756D]">
                Silakan login untuk melanjutkan
            </p>

        </div>

        {{-- ========================================
             PESAN ERROR
        ======================================== --}}
        @if ($errors->any())

            <div
                role="alert"
                class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
            >
                {{ $errors->first() }}
            </div>

        @endif

        {{-- ========================================
             FORM LOGIN
        ======================================== --}}
        <form
            method="POST"
            action="{{ route('login.process') }}"
            class="space-y-5"
        >
            @csrf

            {{-- USERNAME --}}
            <div>

                <label
                    for="username"
                    class="mb-2 block text-sm font-semibold text-[#214B38]"
                >
                    Username
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan username"
                    class="w-full rounded-lg border border-[#CBD5CC] bg-white px-4 py-3 text-sm text-[#26352C] outline-none transition-colors duration-200 placeholder:text-gray-400 focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/15"
                >

                @error('username')
                    <p class="mt-1.5 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- PASSWORD --}}
            <div>

                <label
                    for="password"
                    class="mb-2 block text-sm font-semibold text-[#214B38]"
                >
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="w-full rounded-lg border border-[#CBD5CC] bg-white px-4 py-3 text-sm text-[#26352C] outline-none transition-colors duration-200 placeholder:text-gray-400 focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/15"
                >

                @error('password')
                    <p class="mt-1.5 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- ========================================
                 TOMBOL LOGIN
            ======================================== --}}
            <div class="pt-1">

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-lg border border-[#438452] bg-[#438452] px-4 py-3 text-sm font-bold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42] focus:outline-none focus:ring-2 focus:ring-[#438452]/30 focus:ring-offset-2"
                >
                    Login
                </button>

            </div>

        </form>

    </div>

</body>
</html>
