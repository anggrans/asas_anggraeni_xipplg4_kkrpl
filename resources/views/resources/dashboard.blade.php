<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - PPLG SMKN 4 Tasikmalaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-100 min-h-screen flex justify-center">

    <div class="w-full max-w-[430px] min-h-screen bg-[#F8FAFC] shadow-xl flex flex-col justify-between">
        <div>
            <!-- Header Biru Langit -->
            <header
                class="bg-gradient-to-b from-[#89C6FA] to-[#A7D5FB] pt-7 pb-6 px-5 rounded-b-[28px] text-center shadow-sm">
                <h1 class="text-white text-lg font-bold tracking-wide">PPLG</h1>
                <p class="text-white/90 text-[11px] font-medium tracking-wider">SMKN 4 TASIKMALAYA • DATA GURU</p>
            </header>

            <main class="p-4 space-y-4">
                <!-- Ringkasan Jumlah Guru -->
                <div
                    class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400">Total Guru Terdaftar</p>
                        <p class="text-2xl font-bold text-slate-800">{{ $totalGuru }}</p>
                    </div>
                    <button type="button" onclick="document.getElementById('formTambah').classList.toggle('hidden')"
                        class="px-3.5 py-2 rounded-xl bg-[#60B2F7] hover:bg-[#49A3F0] text-white text-xs font-semibold transition">
                        + Tambah Guru
                    </button>
                </div>

                <!-- Notifikasi Sukses / Error -->
                @if (session('success'))
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Form Tambah Guru -->
                <form id="formTambah" action="{{ route('guru.store') }}" method="POST"
                    class="hidden bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
                    @csrf
                    <p class="text-xs font-bold text-slate-700">Tambah Data Guru Baru</p>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap & gelar" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#89C6FA]">
                    <input type="text" name="nip" value="{{ old('nip') }}" placeholder="NIP" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#89C6FA]">
                    <input type="text" name="bidang" value="{{ old('bidang') }}"
                        placeholder="Bidang (mis. Pemrograman Web)" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#89C6FA]">
                    <button type="submit"
                        class="w-full py-2.5 rounded-xl bg-[#1D70B8] hover:bg-[#165891] text-white text-xs font-semibold transition">
                        Simpan Data Guru
                    </button>
                </form>

                <!-- Kolom Pencarian Guru -->
                <form action="{{ route('guru.dashboard') }}" method="GET" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama, NIP, atau bidang..."
                        class="flex-1 px-4 py-2.5 rounded-2xl bg-white border border-slate-200 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#89C6FA]">
                    @if (request('search'))
                        <a href="{{ route('guru.dashboard') }}"
                            class="px-3 py-2.5 rounded-2xl bg-slate-200 text-slate-700 text-xs font-medium flex items-center">
                            Reset
                        </a>
                    @endif
                    <button type="submit" class="px-4 py-2.5 rounded-2xl bg-[#60B2F7] text-white text-xs font-semibold">
                        Cari
                    </button>
                </form>

                <!-- Daftar Kartu Guru -->
                <div class="space-y-3">
                    @forelse ($gurus as $guru)
                        <div
                            class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-12 h-12 rounded-full bg-[#E6F3FF] text-[#1D70B8] font-bold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($guru->nama, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <h2 class="text-xs font-bold text-slate-800 truncate">{{ $guru->nama }}</h2>
                                    <p class="text-[11px] text-slate-500 truncate">NIP. {{ $guru->nip }}</p>
                                    <span
                                        class="inline-block mt-1 px-2.5 py-0.5 rounded-full bg-[#E6F3FF] text-[#1D70B8] text-[10px] font-semibold">
                                        {{ $guru->bidang }}
                                    </span>
                                </div>
                            </div>

                            <form action="{{ route('guru.destroy', $guru->id) }}" method="POST"
                                onsubmit="return confirm('Hapus data guru ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] text-red-500 hover:underline px-2 py-1">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="bg-white rounded-2xl p-6 text-center text-xs text-slate-400 border border-slate-100">
                            Belum ada data guru yang ditemukan.
                        </div>
                    @endforelse
                </div>
            </main>
        </div>

        <footer class="py-4 text-center text-[11px] text-slate-400">
            PPLG SMKN 4 Tasikmalaya
        </footer>
    </div>

</body>

</html>