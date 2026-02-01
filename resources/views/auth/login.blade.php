<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Sadewa</title>
    <link rel="icon" type="image/x-icon" href="/images/hapus1.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-b from-[#b8f3f0] to-[#eaff8f] flex justify-center items-center">

<div class="w-full max-w-sm px-6">

    <!-- LOGO -->
    <div class="flex justify-center mb-6">
        <img src="{{ asset('images/hapus1.png') }}"
             alt="Logo Sadewa"
             class="w-48">
    </div>

    <!-- CARD LOGIN -->
    <div class="bg-gradient-to-b from-[#9fe7f5] to-[#c6f1e7] rounded-3xl p-6 shadow-xl">

        <h2 class="text-center text-xl font-bold mb-5">
            SIGN IN
        </h2>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <!-- INPUT EMAIL -->
            <div class="mb-4">
                <div class="flex items-center bg-white rounded-xl px-4 py-3 shadow">
                    <input type="email"
                           name="email"
                           placeholder="MASUKKAN EMAIL"
                           class="w-full outline-none text-sm"
                           required>
                </div>
            </div>

            <!-- INPUT PASSWORD -->
            <div class="mb-6">
                <div class="flex items-center bg-white rounded-xl px-4 py-3 shadow">
                    <input type="password"
                           name="password"
                           placeholder="MASUKKAN PASSWORD"
                           class="w-full outline-none text-sm"
                           required>
                </div>
            </div>

            <!-- BUTTON -->
            <div class="flex justify-center">
                <button type="submit"
                        class="bg-blue-300 hover:bg-blue-400 text-black
                               font-semibold px-10 py-2 rounded-xl shadow transition">
                    MASUK
                </button>
            </div>

        </form>
    </div>

    <!-- FOOTER -->
    <p class="text-center text-xs mt-6 text-black font-semibold">
        SATUAN DATA EKSKUL SISWA
    </p>

</div>

<!-- MODAL ERROR LOGIN -->
@if (session('error'))
<div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-red-100 rounded-3xl p-6 shadow-2xl w-[90%] max-w-sm text-center">
        <h2 class="text-xl font-bold mb-3 text-red-700">
            LOGIN GAGAL
        </h2>

        <p class="mb-5 text-sm">
            {{ session('error') }}
        </p>

        <button onclick="this.closest('.fixed').remove()"
                class="w-full py-2 rounded-xl bg-red-400 font-semibold text-white">
            OK
        </button>
    </div>
</div>
@endif

</body>
</html>
