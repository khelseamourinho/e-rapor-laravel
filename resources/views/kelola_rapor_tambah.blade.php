<x-layout>
    <x-slot:title>Halaman {{ $title }}</x-slot:title>

    <div class="max-w-3xl bg-white border border-gray-200 rounded-lg p-6">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3 mb-5">
            <h2 class="text-lg font-bold text-gray-800">{{ $title }}</h2>
            <a href="{{ route('kelola_rapor.index') }}" class="text-sm text-blue-600 hover:underline">
                &laquo; Kembali ke Kelola Rapor
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('kelola_rapor.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tahun_ajaran" class="block text-sm font-medium text-gray-700 mb-1">Tahun Ajaran</label>
                    @if ($mode_baru)
                        <input id="tahun_ajaran"
                               name="tahun_ajaran"
                               type="text"
                               value="{{ old('tahun_ajaran') }}"
                               placeholder="Contoh: 2027/2028"
                               required
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    @else
                        <input type="hidden" name="tahun_ajaran" value="{{ $tahun_ajaran }}">
                        <input id="tahun_ajaran"
                               type="text"
                               value="{{ $tahun_ajaran }}"
                               disabled
                               class="w-full rounded-md border border-gray-200 bg-gray-100 px-3 py-2 text-sm text-gray-700">
                    @endif
                </div>

                <div>
                    <label for="kelas" class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    @if ($mode_baru && $kelas_default !== '')
                        <input type="hidden" name="kelas" value="{{ $kelas_default }}">
                        <input id="kelas"
                               type="text"
                               value="Kelas {{ $kelas_default }}"
                               disabled
                               class="w-full rounded-md border border-gray-200 bg-gray-100 px-3 py-2 text-sm text-gray-700">
                    @elseif (! $mode_baru && $kelas_perwalian->count() === 1)
                        @php
                            $kelasTunggal = (string) $kelas_perwalian->first();
                        @endphp
                        <input type="hidden" name="kelas" value="{{ $kelasTunggal }}">
                        <input id="kelas"
                               type="text"
                               value="Kelas {{ $kelasTunggal }}"
                               disabled
                               class="w-full rounded-md border border-gray-200 bg-gray-100 px-3 py-2 text-sm text-gray-700">
                    @elseif (! $mode_baru && $kelas_perwalian->count() > 1)
                        <select id="kelas" name="kelas" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                            @foreach ($kelas_perwalian as $kelasOpsi)
                                <option value="{{ $kelasOpsi }}" @selected(old('kelas') == $kelasOpsi)>
                                    Kelas {{ $kelasOpsi }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input id="kelas"
                               name="kelas"
                               type="text"
                               value="{{ old('kelas', $kelas_default) }}"
                               placeholder="Contoh: 1"
                               required
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    @endif
                </div>

                <div>
                    <label for="id_siswa" class="block text-sm font-medium text-gray-700 mb-1">Siswa Aktif</label>
                    <select id="id_siswa" name="id_siswa" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($daftar_siswa as $siswa)
                            <option value="{{ $siswa->id_siswa }}" @selected(old('id_siswa') == $siswa->id_siswa)>
                                {{ $siswa->user->name }} ({{ $siswa->nisn }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="semester" class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
                    <select id="semester" name="semester" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                        <option value="Ganjil" @selected(old('semester') === 'Ganjil')>Ganjil</option>
                        <option value="Genap" @selected(old('semester') === 'Genap')>Genap</option>
                    </select>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-4">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Nilai Mata Pelajaran</h3>

                <div class="space-y-3">
                    @foreach ($daftar_mapel as $kode => $namaMapel)
                        <div class="grid grid-cols-1 sm:grid-cols-3 items-center gap-2">
                            <label for="nilai_{{ $kode }}" class="sm:col-span-2 text-sm text-gray-700">
                                {{ $loop->iteration }}. {{ $namaMapel }}
                            </label>
                            <input id="nilai_{{ $kode }}"
                                   name="nilai[{{ $kode }}]"
                                   type="number"
                                   step="0.01"
                                   min="0"
                                   max="100"
                                   value="{{ old("nilai.{$kode}") }}"
                                   required
                                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="rounded-md bg-[#008744] px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 cursor-pointer">
                    Simpan Rapor
                </button>
                <a href="{{ route('kelola_rapor.index') }}"
                   class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-layout>
