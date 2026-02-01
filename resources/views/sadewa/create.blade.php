<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-[#9fe7f5] via-[#c6f1e7] to-[#d6f5b8] flex items-center justify-center p-4">

<div class="w-full max-w-md">

   
    <!-- CARD FORM -->
    <form action="{{ route('sadewa.store') }}" method="POST"
          class="bg-white rounded-3xl shadow-2xl p-8 space-y-6">
        @csrf

        <!-- HEADER -->
        <div class="text-center">
            <h2 class="text-2xl font-extrabold text-gray-800 mb-1">
                Tambah Data Siswa
            </h2>
            <p class="text-sm text-gray-500">Isi data dengan lengkap</p>
        </div>

        <!-- NAMA -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                Nama Siswa
            </label>
            <input type="text" name="nama" required
                   placeholder=""
                   class="w-full p-4 border-2 border-gray-200 rounded-2xl
                          focus:border-blue-400 focus:outline-none
                          transition shadow-sm">
        </div>

        <!-- KELAS -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                Kelas
            </label>
            <input type="text" name="kelas" required
                   placeholder=""
                   class="w-full p-4 border-2 border-gray-200 rounded-2xl
                          focus:border-blue-400 focus:outline-none
                          transition shadow-sm">
        </div>

        <!-- EKSKUL -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                Ekskul
            </label>
            <input type="text" name="ekskul" required
                   placeholder=""
                   class="w-full p-4 border-2 border-gray-200 rounded-2xl
                          focus:border-blue-400 focus:outline-none
                          transition shadow-sm">
        </div>

        <!-- BUTTON SIMPAN -->
        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-400 to-blue-500
                       text-white py-4 rounded-2xl font-bold shadow-lg
                       hover:from-blue-500 hover:to-blue-600
                       transform hover:scale-[1.02] transition">
            Simpan Data
        </button>

    </form>
</div>

</body>
</html>
