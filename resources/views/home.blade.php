<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/hapus1.png') }}">
    <title>Ekskul</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

@php
$ekskuls = [
    [
        'nama' => 'Bahasa Jepang',
        'foto' => 'japan.jpg',
        'link' => route('jepang')
    ],
    [
         'nama' => 'Drumband',
         'foto' => 'drumm.jpg',
         'link' => route('drumband')
    ],
    [
        'nama' => 'Forum Annisa',
        'foto' => 'fornis.png',
        'link' => route('fornis')
    ],
    [
        'nama' => 'Palang Merah Remaja',
        'foto' => 'pmr.jpg',
        'link' => route('pmr')
    ],
    [
        'nama' => 'Bola Voli',
        'foto' => 'voli.png',
        'link' => route('voli')
    ],
    [
        'nama' => 'Sepak Bola',
        'foto' => 'bolabos.png',
        'link' => route('bola')
    ],
    [
        'nama' => 'Tahfidz',
        'foto' => 'quran.png',
        'link' => route('tahfidz')
    ],
    [
        'nama' => 'Tari',
        'foto' => 'tari.png',
        'link' => route('tari')
    ],
    [
        'nama' => 'Pramuka',
        'foto' => 'pramukanihbos.jpg',
        'link' => route('pramuka')
    ],
];
@endphp


<body class="min-h-screen bg-gradient-to-br from-[#9fe7f5] via-[#c6f1e7] to-[#d6f5b8] p-4">

<!-- SEARCH BAR -->
    <div class="flex items-center bg-white rounded-full px-4 py-2 shadow mb-6 max-w-md mx-auto">
        <input
            type="text"
            id="searchInput"
            placeholder="CARI EKSKUL"
            class="flex-1 outline-none text-sm"
        >
        <button
            type="button"
            onclick="searchEkskul()"
            class="bg-blue-500 text-white w-8 h-8 rounded-full flex items-center justify-center"
        >
            🔍
        </button>
    </div>
    
    <!-- EKSKUL LIST -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

@foreach ($ekskuls as $ekskul)
<div
    onclick="window.location='{{ $ekskul['link'] }}'"
    class="cursor-pointer flex flex-col items-start gap-2"
>

    <!-- LABEL -->
    <span class="bg-blue-500 text-white text-xs px-3 py-1 rounded-full">
        {{ strtoupper($ekskul['nama']) }}
    </span>

    <!-- CARD -->
    <div
        class="bg-white relative rounded-[24px] w-full max-w-[440px] h-[260px]
               shadow-lg overflow-hidden hover:shadow-xl hover:-translate-y-1 transition">

        <!-- FOTO -->
        <img
            src="{{ asset('images/' . $ekskul['foto']) }}"
            alt="Foto {{ $ekskul['nama'] }}"
            class="w-full h-full object-contain p-6 pointer-events-none"
        >

        <!-- ROLE -->
        <div class="absolute bottom-4 left-4 right-4 flex justify-between pointer-events-none">
            <span class="bg-yellow-300 text-xs px-4 py-1 rounded-full shadow">
                PEMBINA
            </span>
            <span class="bg-yellow-300 text-xs px-4 py-1 rounded-full shadow">
                KETUA
            </span>
        </div>

    </div>
</div>
@endforeach


    </div>

</body>
</html>
