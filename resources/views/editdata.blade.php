<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Eskul</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-[#9fe7f5] via-[#c6f1e7] to-[#d6f5b8]
             flex items-center justify-center p-4">

<div class="w-full max-w-md">

    <!-- CARD PUTIH -->
    <form action="{{ route('sadewa.update', $data->id) }}" method="POST"
          class="bg-white rounded-3xl shadow-2xl p-8 space-y-6">

        @csrf
        @method('PUT')

        <!-- HEADER -->
        <div class="text-center">
            <h2 class="text-2xl font-extrabold text-gray-800 mb-2">
                EDIT DATA ANGGOTA
            </h2>
            <p class="text-sm text-gray-500">Update data anggota eskul</p>
        </div>

        @php
        $kelas = [
            'X RPL 1','X RPL 2',
            'X TKJ 1','X TKJ 2',
            'X DKV 1','X DKV 2',
            'X PSPT 1','X PSPT 2'
        ];
        @endphp

        

        <!-- NAMA -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ $data->nama }}" required
                   class="w-full p-4 border-2 border-gray-200 rounded-2xl
                          focus:border-yellow-400 focus:outline-none
                          shadow-sm bg-gray-50">
        </div>

        <!-- KELAS -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Kelas</label>
            <select name="kelas" required
                    class="w-full p-4 border-2 border-gray-200 rounded-2xl
                           focus:border-yellow-400 focus:outline-none
                           shadow-sm bg-gray-50">
                <option value="">Pilih kelas...</option>
                @foreach($kelas as $k)
                    <option value="{{ $k }}" {{ $data->kelas == $k ? 'selected' : '' }}>
                        {{ $k }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- ESKUL -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Ekstrakurikuler</label>
            <select name="eskul" required
                    class="w-full p-4 border-2 border-gray-200 rounded-2xl
                           focus:border-yellow-400 focus:outline-none
                           shadow-sm bg-gray-50">
                <option value="">Pilih eskul...</option>
                <option value="Sepak Bola" {{ $data->eskul=='Sepak Bola'?'selected':'' }}>⚽ Sepak Bola</option>
                <option value="Bola Voli" {{ $data->eskul=='Bola Voli'?'selected':'' }}>🏐 Bola Voli</option>
                <option value="Tahfidz Quran" {{ $data->eskul=='Tahfidz Quran'?'selected':'' }}>📖 Tahfidz Quran</option>
                <option value="PMR" {{ $data->eskul=='PMR'?'selected':'' }}>🩺 PMR</option>
                <option value="Silat Tradisi" {{ $data->eskul=='Silat Tradisi'?'selected':'' }}>🥋 Silat Tradisi</option>
                <option value="Tari" {{ $data->eskul=='Tari'?'selected':'' }}>💃 Tari</option>
                <option value="Drumband" {{ $data->eskul=='Drumband'?'selected':'' }}>🥁 Drumband</option>
                <option value="Bahasa Jepang" {{ $data->eskul=='Bahasa Jepang'?'selected':'' }}>🇯🇵 Bahasa Jepang</option>
                <option value="Forum Annisa" {{ $data->eskul=='Forum Annisa'?'selected':'' }}>👩‍🦰 Forum Annisa</option>
                <option value="Pramuka" {{ $data->eskul=='Pramuka'?'selected':'' }}>🏕️ Pramuka</option>
            </select>
        </div>

        <!-- BUTTON -->
        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-400 to-blue-500
                       text-white py-4 rounded-2xl font-bold
                       shadow-lg hover:from-blue-500 hover:to-blue-600
                       transition">
            Update Data
        </button>

    </form>
</div>

</body>
</html>
