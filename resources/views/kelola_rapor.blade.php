<x-layout>
    <x-slot:title>Halaman {{ $title }}</x-slot:title>

    @if (session('success'))
        <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Header ringkas guru dan tombol buat tahun ajaran baru --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-5 gap-3">
        <div class="text-sm text-gray-600">
            Wali Kelas: <strong class="text-gray-800">{{ auth()->user()->name }}</strong>
            @if ($kelas_default !== '')
                <span class="ml-2 rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-700">Kelas {{ $kelas_default }}</span>
            @endif
        </div>

        <a href="{{ route('kelola_rapor.create', ['mode' => 'baru']) }}"
           class="self-start sm:self-auto rounded-md bg-[#008744] px-3.5 py-2 text-xs font-semibold text-white hover:bg-green-700">
            + Tambah Tahun Ajaran Baru
        </a>
    </div>

    {{-- Card bertingkat: Tahun Ajaran -> Kelas -> Siswa --}}
    <div class="space-y-6">
        @forelse ($rapor_per_tahun as $tahunAjaran => $perKelas)
            <section class="bg-white border border-gray-200 rounded-lg p-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-gray-200 pb-3 mb-4 gap-2">
                    <h2 class="text-lg font-bold text-gray-800">
                        Tahun Ajaran: {{ $tahunAjaran }}
                    </h2>

                    <a href="{{ route('kelola_rapor.create', ['tahun_ajaran' => $tahunAjaran]) }}"
                       class="self-start sm:self-auto rounded-md bg-[#0057e7] px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                        + Tambah Rapor
                    </a>
                </div>

                <div class="space-y-5">
                    @foreach ($perKelas as $kelas => $perSiswa)
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            <h3 class="text-base font-semibold text-gray-700 mb-3">
                                Kelas {{ $kelas }}
                            </h3>

                            <div class="space-y-3">
                                @foreach ($perSiswa as $raporSiswa)
                                    <x-kelola-rapor-siswa-card :rapor-siswa="$raporSiswa" />
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="bg-white border border-gray-200 rounded-lg p-6 text-center text-sm text-gray-500">
                Belum ada data rapor untuk kelas perwalian Anda. Klik <strong>+ Tambah Tahun Ajaran Baru</strong> untuk mulai menambahkan siswa ke kelas Anda.
            </div>
        @endforelse
    </div>
</x-layout>
