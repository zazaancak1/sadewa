<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Ekskul Bahasa Jepang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-[#9fe7f5] via-[#c6f1e7] to-[#d6f5b8] flex justify-center">

<div class="w-full max-w-md p-4">

    <!-- SEARCH BAR -->
    <div class="flex items-center bg-white rounded-full px-4 py-2 shadow mb-4">
        <input
            id="searchInput"
            type="text"
            placeholder="CARI NAMA"
            class="flex-1 outline-none text-sm"
        >

        <a
            href="{{ route('sadewa.create') }}"
            class="bg-blue-500 text-white w-7 h-7 rounded-full flex items-center justify-center text-sm font-bold mr-2"
        >
            ✙
        </a>

        <button
            onclick="searchNama()"
            class="bg-blue-500 text-white w-7 h-7 rounded-full flex items-center justify-center text-sm"
        >
            🔍
        </button>
    </div>

    <!-- JUDUL -->
    <h1 class="text-center text-2xl font-extrabold mb-4">
        BAHASA JEPANG
    </h1>

 <!-- FORM TAMBAH -->
<div id="formTambah" class="hidden bg-white rounded-xl p-4 shadow mb-4">
    <form action="{{ route('sadewa.store') }}" method="POST" class="space-y-3">
        @csrf

        <!-- penanda ekskul -->
        <input type="hidden" name="ekskul" value="jepang">

        <input
            type="text"
            name="nama"
            placeholder="Nama"
            required
            class="w-full border rounded-lg px-3 py-2 text-sm"
        >

        <input
            type="text"
            name="kelas"
            placeholder="Kelas"
            required
            class="w-full border rounded-lg px-3 py-2 text-sm"
        >

        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-green-300 py-2 rounded-lg font-bold">
                SIMPAN
            </button>

            <button type="button" onclick="toggleForm()" class="flex-1 bg-gray-200 py-2 rounded-lg font-bold">
                BATAL
            </button>
        </div>
    </form>
</div>


<script>
function toggleForm() {
    document.getElementById('formTambah').classList.toggle('hidden');
}
</script>

    <!-- PEMBINA -->
    <span class="inline-block bg-yellow-200 text-xs font-bold px-3 py-1 rounded-full mb-2">
        PEMBINA
    </span>
    <div class="bg-white rounded-xl p-3 shadow mb-4">
        <p class="font-semibold">Nama: Robi Sensei, S.Pd</p>
        <p class="text-sm text-gray-600">Guru Bahasa Jepang</p>
    </div>

    <!-- ANGGOTA -->
    <div class="space-y-2">
        @foreach ($data as $i => $d)
        <div
            class="anggota bg-white rounded-xl px-4 py-3 shadow"
            data-nama="{{ strtolower($d->nama) }}"
        >
            <div class="flex items-center">
                <div class="bg-blue-500 text-white w-6 h-6 flex items-center justify-center rounded-full text-xs font-bold mr-3">
                    {{ $i + 1 }}
                </div>

                <div class="flex-1 text-sm font-semibold">
                    {{ $d->nama }}
                </div>

                <button
                    onclick="toggleDetail({{ $d->id }})"
                    class="bg-yellow-300 w-7 h-7 rounded-full flex items-center justify-center text-sm mr-2"
                >
                    ⌄
                </button>

                <button
                    onclick="toggleMenu({{ $d->id }})"
                    class="bg-blue-300 w-7 h-7 rounded-full flex items-center justify-center text-sm"
                >
                    ☰
                </button>
            </div>

            <!-- DETAIL -->
            <div
                id="detail-{{ $d->id }}"
                class="hidden mt-2 text-sm text-gray-600 pl-9"
            >
                📚 Kelas:
                <span class="font-semibold">{{ $d->kelas }}</span>
            </div>

            <!-- MENU -->
            <div
                id="menu-{{ $d->id }}"
                class="hidden mt-2 flex gap-2 pl-9"
            >
                <a
                    href="{{ route('sadewa.edit', $d->id) }}"
                    class="flex-1 py-2 bg-yellow-200 rounded-lg text-center"
                >
                    ✏️
                </a>

                <button
                    onclick="confirmHapus('{{ route('sadewa.destroy', $d->id) }}')"
                    class="flex-1 py-2 bg-red-200 rounded-lg text-center"
                >
                    🗑️
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- MODAL HAPUS -->
<div
    id="hapusModal"
    class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50"
>
    <div class="bg-yellow-100 rounded-3xl shadow-xl w-[90%] max-w-md p-8 text-center">
        <h2 class="text-2xl font-extrabold mb-6">
            HAPUS DATA?
        </h2>

        <div class="flex gap-4">
            <form id="hapusForm" method="POST" class="w-1/2">
                @csrf
                @method('DELETE')

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-pink-300 font-bold">
                    HAPUS
                </button>
            </form>

            <button onclick="tutupModal()"
                    class="w-1/2 py-3 rounded-xl bg-blue-300 font-bold">
                TIDAK
            </button>
        </div>
    </div>
</div>

<script>
function toggleDetail(id) {
    document.getElementById('detail-' + id).classList.toggle('hidden');
}

function toggleMenu(id) {
    document.querySelectorAll('[id^="menu-"]').forEach(el => {
        if (el.id !== 'menu-' + id) el.classList.add('hidden');
    });
    document.getElementById('menu-' + id).classList.toggle('hidden');
}

function confirmHapus(url) {
    document.getElementById('hapusForm').action = url;
    document.getElementById('hapusModal').classList.remove('hidden');
}

function tutupModal() {
    document.getElementById('hapusModal').classList.add('hidden');
}

function searchNama() {
    const keyword = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('.anggota').forEach(item => {
        item.style.display = item.dataset.nama.includes(keyword) ? 'block' : 'none';
    });
}
</script>

</body>
</html>
