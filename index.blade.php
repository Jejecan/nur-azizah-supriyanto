<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemeriksaan Kesehatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-700">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r px-6 py-8">
        <div class="flex items-center gap-2 mb-10">
            <div class="w-8 h-8 bg-blue-600 rounded-md flex items-center justify-center text-white font-bold">
                S
            </div>
            <span class="font-bold text-lg">SIMPEL</span>
        </div>

        <ul class="space-y-5 text-sm">
            <li>Dashboard</li>
            <li class="text-blue-600 font-semibold">Pemeriksaan</li>
            <li>Data Lansia</li>
            <li>Rekam Medis</li>
            <li>Laporan Bulanan</li>
            <li>Pengaturan</li>
        </ul>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 px-10 py-8">

        <!-- HEADER -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Pemeriksaan Kesehatan</h1>
            <p class="text-sm text-gray-500">Sistem Informasi Peduli Lansia (SIMPEL)</p>
        </div>

        @if ($lansias->isEmpty())
            <div class="bg-yellow-100 text-yellow-700 px-4 py-3 rounded-lg mb-6 text-sm">
                ⚠️ Belum ada data lansia. Silakan tambahkan data lansia terlebih dahulu.
            </div>
        @endif

        <!-- PILIH LANSIA -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">

            <div class="mb-4">
                <h2 class="font-semibold text-gray-800">Pilih Lansia</h2>
                <p class="text-xs text-gray-400 mt-1">
                    Lansia dengan label
                    <span class="text-yellow-600 font-semibold">Rekomendasi</span>
                    disarankan untuk dipilih terlebih dahulu
                </p>
            </div>

            <div class="flex justify-end mb-3">
                <span class="text-xs bg-blue-100 text-blue-600 px-3 py-1 rounded-full">
                    {{ $lansias->count() }} Lansia Terdaftar
                </span>
            </div>

            <table class="w-full text-sm">
                <thead class="text-gray-400 border-b">
                    <tr>
                        <th class="py-3 text-left">ID</th>
                        <th class="text-left">NAMA</th>
                        <th class="text-left">USIA</th>
                        <th class="text-left">GENDER</th>
                        <th class="text-left">KUNJUNGAN TERAKHIR</th>
                        <th class="text-left">AKSI</th>
                    </tr>
                </thead>

                <tbody>
                @foreach ($lansias as $l)
                    <tr class="border-b last:border-0">
                        <td class="py-3 text-gray-400">
                            #{{ str_pad($l->id, 3, '0', STR_PAD_LEFT) }}
                        </td>

                        <td class="font-semibold">
                            {{ $l->nama }}
                            @if (is_null($l->kunjungan_terakhir))
                                <span class="ml-2 px-2 py-0.5 text-[10px] rounded-full bg-yellow-100 text-yellow-700">
                                    Rekomendasi
                                </span>
                            @endif
                        </td>

                        <td>{{ $l->usia }} Thn</td>

                        <td>
                            <span class="px-3 py-1 rounded-full text-xs
                                {{ $l->gender === 'Perempuan'
                                    ? 'bg-pink-100 text-pink-600'
                                    : 'bg-blue-100 text-blue-600' }}">
                                {{ $l->gender }}
                            </span>
                        </td>

                        <td class="text-gray-500">
                            {{ $l->kunjungan_terakhir ?? '-' }}
                        </td>

                        <!-- AKSI -->
                        <td class="space-x-2">
                            {{-- PILIH --}}
                            @if ($lansiaTerpilih && (int)$l->id === (int)$lansiaTerpilih->id)
                                <span class="px-3 py-1 text-xs rounded border border-blue-600 text-blue-600">
                                    Terpilih
                                </span>
                            @else
                                <a href="{{ url('/pemeriksaan/' . $l->id) }}"
                                   class="bg-blue-600 text-white px-3 py-1 rounded text-xs">
                                    Pilih
                                </a>
                            @endif

                            {{-- UPDATE KUNJUNGAN (QUERY BUILDER) --}}
                            <a href="{{ url('/kunjungan-qb/' . $l->id) }}"
                               class="bg-green-600 text-white px-3 py-1 rounded text-xs">
                                Update
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- HASIL PEMERIKSAAN -->
        <div class="mb-4">
            <h2 class="font-semibold text-gray-800">Hasil Pemeriksaan</h2>
            <p class="text-sm text-gray-500">
                Input data kesehatan untuk:
                <span class="font-semibold text-gray-700">
                    {{ $lansiaTerpilih->nama ?? '-' }}
                </span>
            </p>
        </div>

        <!-- FORM -->
        <form action="{{ url('/pemeriksaan') }}" method="POST">
            @csrf
            <input type="hidden" name="lansia_id" value="{{ $lansiaTerpilih->id ?? '' }}">

            <div class="grid grid-cols-3 gap-6">

                <!-- TANDA VITAL -->
                <div class="col-span-2 bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-semibold mb-5">Tanda Vital & Fisik</h3>

                    <div class="grid grid-cols-2 gap-4">
                        <input class="border rounded-lg px-4 py-2 text-sm"
                               name="berat_badan" placeholder="Berat Badan (kg)"
                               {{ $lansiaTerpilih ? 'required' : 'disabled' }}>
                        <input class="border rounded-lg px-4 py-2 text-sm"
                               name="tinggi_badan" placeholder="Tinggi Badan (cm)"
                               {{ $lansiaTerpilih ? 'required' : 'disabled' }}>
                        <input class="border rounded-lg px-4 py-2 text-sm"
                               name="tekanan_darah" placeholder="Tekanan Darah (mmHg)"
                               {{ $lansiaTerpilih ? 'required' : 'disabled' }}>
                        <input class="border rounded-lg px-4 py-2 text-sm"
                               name="gula_darah" placeholder="Gula Darah (mg/dL)"
                               {{ $lansiaTerpilih ? 'required' : 'disabled' }}>
                    </div>

                    <div class="mt-6">
                        <textarea name="keluhan"
                                  class="border rounded-lg p-3 w-full text-sm"
                                  {{ $lansiaTerpilih ? '' : 'disabled' }}
                                  placeholder="Deskripsikan keluhan lansia..."></textarea>
                    </div>
                </div>

                <!-- SARAN -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-semibold mb-4">Saran / Rekomendasi</h3>

                    <select class="border rounded-lg px-3 py-2 w-full text-sm mb-3"
                            {{ $lansiaTerpilih ? '' : 'disabled' }}>
                        <option>Pilih rekomendasi standar</option>
                        <option>Pola makan seimbang</option>
                        <option>Kontrol tekanan darah rutin</option>
                        <option>Kurangi gula & garam</option>
                        <option>Aktivitas fisik ringan</option>
                        <option>Rujukan ke puskesmas</option>
                    </select>

                    <textarea name="saran"
                              class="border rounded-lg p-3 w-full text-sm"
                              {{ $lansiaTerpilih ? '' : 'disabled' }}
                              placeholder="Instruksi tambahan..."></textarea>
                </div>
            </div>

            <div class="flex justify-end mt-8">
                <button type="submit"
                        {{ $lansiaTerpilih ? '' : 'disabled' }}
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm
                               {{ $lansiaTerpilih ? '' : 'opacity-50 cursor-not-allowed' }}">
                    Simpan Pemeriksaan
                </button>
            </div>
        </form>

    </main>
</div>

</body>
</html>