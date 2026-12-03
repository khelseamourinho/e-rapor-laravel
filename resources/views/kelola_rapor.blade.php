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

    {{-- Card bertingkat: Tahun Ajaran -> Kelas -> Siswa --}}
    <div class="space-y-6">
        @forelse ($rapor_per_tahun as $tahunAjaran => $perKelas)
            @php
                $kelasPerwalian = $perwalian_per_tahun->get($tahunAjaran, collect());
                $bukaForm = $errors->any() && old('tahun_ajaran') === $tahunAjaran;
                $formId = 'form-tambah-rapor-' . $loop->index;
            @endphp

            <section class="bg-white border border-gray-200 rounded-lg p-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-gray-200 pb-3 mb-4 gap-2">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">
                            Tahun Ajaran: {{ $tahunAjaran }}
                        </h2>
                        <span class="text-xs text-gray-500">Wali Kelas: <strong>{{ auth()->user()->name }}</strong></span>
                    </div>

                    <button type="button"
                            onclick="document.getElementById('{{ $formId }}').classList.toggle('hidden')"
                            class="self-start sm:self-auto rounded-md bg-[#0057e7] px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700 cursor-pointer">
                        + Tambah Rapor
                    </button>
                </div>

                {{-- Form tambah rapor khusus siswa perwalian di tahun ajaran ini --}}
                <div id="{{ $formId }}" class="{{ $bukaForm ? '' : 'hidden' }} mb-5 rounded-lg border border-blue-200 bg-blue-50/40 p-4">
                    <h3 class="text-sm font-semibold text-gray-800 mb-3">
                        Tambah Rapor Tahun Ajaran {{ $tahunAjaran }}
                    </h3>

                    <form method="POST" action="{{ route('kelola_rapor.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        @csrf
                        <input type="hidden" name="tahun_ajaran" value="{{ $tahunAjaran }}">

                        @if ($kelasPerwalian->count() === 1)
                            @php
                                $kelasTunggal = (string) $kelasPerwalian->keys()->first();
                                $siswaPerwalian = $kelasPerwalian->get($kelasTunggal, collect());
                            @endphp
                            <input type="hidden" name="kelas" value="{{ $kelasTunggal }}">

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Kelas</label>
                                <input type="text" value="Kelas {{ $kelasTunggal }}" disabled
                                       class="w-full rounded-md border border-gray-200 bg-gray-100 px-3 py-2 text-sm text-gray-700">
                            </div>

                            <div>
                                <label for="id_siswa_{{ $loop->index }}" class="block text-xs font-medium text-gray-700 mb-1">Siswa Perwalian</label>
                                <select id="id_siswa_{{ $loop->index }}" name="id_siswa" required
                                        class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach ($siswaPerwalian as $siswa)
                                        <option value="{{ $siswa->id_siswa }}"
                                                @selected($bukaForm && old('id_siswa') == $siswa->id_siswa)>
                                            {{ $siswa->user->name }} ({{ $siswa->nisn }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div>
                                <label for="kelas_{{ $loop->index }}" class="block text-xs font-medium text-gray-700 mb-1">Kelas Perwalian</label>
                                <select id="kelas_{{ $loop->index }}"
                                        name="kelas"
                                        required
                                        onchange="filterSiswaPerKelas({{ $loop->index }}, this.value)"
                                        class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm">
                                    @foreach ($kelasPerwalian->keys() as $kelasOpsi)
                                        <option value="{{ $kelasOpsi }}"
                                                @selected($bukaForm && old('kelas') == $kelasOpsi)>
                                            Kelas {{ $kelasOpsi }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="id_siswa_{{ $loop->index }}" class="block text-xs font-medium text-gray-700 mb-1">Siswa Perwalian</label>
                                <select id="id_siswa_{{ $loop->index }}" name="id_siswa" required
                                        class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach ($kelasPerwalian as $kelasOpsi => $daftarSiswaKelas)
                                        @foreach ($daftarSiswaKelas as $siswa)
                                            <option value="{{ $siswa->id_siswa }}"
                                                    data-kelas="{{ $kelasOpsi }}"
                                                    @selected($bukaForm && old('id_siswa') == $siswa->id_siswa)>
                                                {{ $siswa->user->name }} ({{ $siswa->nisn }}) - Kelas {{ $kelasOpsi }}
                                            </option>
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label for="semester_{{ $loop->index }}" class="block text-xs font-medium text-gray-700 mb-1">Semester</label>
                            <select id="semester_{{ $loop->index }}" name="semester" required
                                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm">
                                <option value="Ganjil" @selected($bukaForm && old('semester') === 'Ganjil')>Ganjil</option>
                                <option value="Genap" @selected($bukaForm && old('semester') === 'Genap')>Genap</option>
                            </select>
                        </div>

                        <div>
                            <label for="nilai_{{ $loop->index }}" class="block text-xs font-medium text-gray-700 mb-1">Nilai</label>
                            <input id="nilai_{{ $loop->index }}"
                                   name="nilai"
                                   type="number"
                                   step="0.01"
                                   min="0"
                                   max="100"
                                   value="{{ $bukaForm ? old('nilai') : '' }}"
                                   required
                                   class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm">
                        </div>

                        <div class="md:col-span-4 flex items-center gap-2">
                            <button type="submit"
                                    class="rounded-md bg-[#0057e7] px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700 cursor-pointer">
                                Simpan Rapor
                            </button>
                            <button type="button"
                                    onclick="document.getElementById('{{ $formId }}').classList.add('hidden')"
                                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">
                                Batal
                            </button>
                        </div>
                    </form>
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
                Belum ada data rapor untuk kelas perwalian Anda. Hubungi admin untuk penempatan kelas perwalian.
            </div>
        @endforelse
    </div>

    <script>
        function filterSiswaPerKelas(index, kelasTerpilih) {
            const selectSiswa = document.getElementById('id_siswa_' + index);
            if (!selectSiswa) {
                return;
            }

            let masihValid = false;
            Array.from(selectSiswa.options).forEach((option) => {
                if (!option.dataset.kelas) {
                    return;
                }

                const cocok = option.dataset.kelas === kelasTerpilih;
                option.hidden = !cocok;
                option.disabled = !cocok;
                if (cocok && option.selected) {
                    masihValid = true;
                }
            });

            if (!masihValid) {
                selectSiswa.value = '';
            }
        }

        document.querySelectorAll('select[id^="kelas_"]').forEach((selectKelas) => {
            const index = selectKelas.id.replace('kelas_', '');
            filterSiswaPerKelas(index, selectKelas.value);
        });
    </script>
</x-layout>
