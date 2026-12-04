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

    {{-- Form tambah penempatan rapor khusus admin --}}
    <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Tambah Penempatan Rapor</h2>

        <form method="POST" action="{{ route('kelola_penempatan.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf

            <div>
                <label for="id_siswa" class="block text-sm font-medium text-gray-700 mb-1">Siswa</label>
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
                <label for="wali_id" class="block text-sm font-medium text-gray-700 mb-1">Wali Kelas</label>
                <select id="wali_id" name="wali_id" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Wali Kelas --</option>
                    @foreach ($daftar_guru as $guru)
                        <option value="{{ $guru->id_guru }}" @selected(old('wali_id') == $guru->id_guru)>
                            {{ $guru->user->name }} ({{ $guru->nip }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tahun_ajaran" class="block text-sm font-medium text-gray-700 mb-1">Tahun Ajaran</label>
                <input id="tahun_ajaran" name="tahun_ajaran" type="text" value="{{ old('tahun_ajaran', '2026/2027') }}" required
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="kelas" class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                <input id="kelas" name="kelas" type="text" value="{{ old('kelas') }}" placeholder="Contoh: 4" required
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="semester" class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
                <select id="semester" name="semester" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    <option value="Ganjil" @selected(old('semester') === 'Ganjil')>Ganjil</option>
                    <option value="Genap" @selected(old('semester') === 'Genap')>Genap</option>
                </select>
            </div>

            <div class="md:col-span-3 flex items-center">
                <input id="ganti_wali" name="ganti_wali" type="checkbox" value="1" @checked(old('ganti_wali'))
                       class="h-4 w-4 rounded border-gray-300 text-blue-600">
                <label for="ganti_wali" class="ml-2 text-sm text-gray-700">
                    Ganti wali kelas untuk seluruh rapor pada tahun ajaran dan kelas yang sama
                </label>
            </div>

            <div class="md:col-span-3">
                <button type="submit"
                        class="rounded-md bg-[#0057e7] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 cursor-pointer">
                    Simpan Penempatan
                </button>
            </div>
        </form>
    </div>

    {{-- Filter sederhana daftar penempatan --}}
    <div class="bg-white border border-gray-200 rounded-lg p-4 mb-4">
        <form method="GET" action="{{ route('kelola_penempatan.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="filter_tahun" class="block text-xs font-medium text-gray-600 mb-1">Tahun Ajaran</label>
                <select id="filter_tahun" name="tahun_ajaran" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                    <option value="">Semua Tahun</option>
                    @foreach ($daftar_tahun_ajaran as $tahun)
                        <option value="{{ $tahun }}" @selected($filter_tahun_ajaran === $tahun)>{{ $tahun }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter_kelas" class="block text-xs font-medium text-gray-600 mb-1">Kelas</label>
                <input id="filter_kelas" name="kelas" type="text" value="{{ $filter_kelas }}" placeholder="Contoh: 6"
                       class="w-28 rounded-md border border-gray-300 px-3 py-1.5 text-sm">
            </div>

            <button type="submit" class="rounded-md bg-gray-800 px-3.5 py-1.5 text-sm font-medium text-white hover:bg-gray-700 cursor-pointer">
                Filter
            </button>

            @if ($filter_tahun_ajaran !== '' || $filter_kelas !== '')
                <a href="{{ route('kelola_penempatan.index') }}" class="text-sm text-blue-600 hover:underline py-1.5">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel daftar penempatan rapor yang ringan dengan paginasi --}}
    <div class="bg-white border border-gray-200 rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Siswa</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Kelas / Semester</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Tahun Ajaran</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Wali Kelas</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($daftar_rapor as $rapor)
                    <tr>
                        <td class="px-4 py-3">
                            {{ $rapor->siswa->user->name }}
                            <span class="text-xs text-gray-500">({{ $rapor->siswa->nisn }})</span>
                        </td>
                        <td class="px-4 py-3">Kelas {{ $rapor->kelas }} - {{ $rapor->semester }}</td>
                        <td class="px-4 py-3">{{ $rapor->tahun_ajaran }}</td>
                        <td class="px-4 py-3">{{ $rapor->wali->user->name }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-xs {{ $rapor->is_validated ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $rapor->is_validated ? 'Tervalidasi' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button type="button"
                                    onclick="bukaModalPenempatan(this)"
                                    data-action="{{ route('kelola_penempatan.update', $rapor) }}"
                                    data-siswa="{{ $rapor->id_siswa }}"
                                    data-tahun="{{ $rapor->tahun_ajaran }}"
                                    data-kelas="{{ $rapor->kelas }}"
                                    data-semester="{{ $rapor->semester }}"
                                    data-wali="{{ $rapor->wali_id }}"
                                    class="rounded bg-gray-800 px-3 py-1 text-xs font-medium text-white hover:bg-gray-700 cursor-pointer">
                                Ubah
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data penempatan rapor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($daftar_rapor->hasPages())
        <div class="mt-4">
            {{ $daftar_rapor->links() }}
        </div>
    @endif

    {{-- Satu modal bersama untuk mengubah penempatan agar DOM tetap ringan --}}
    <div id="modal-ubah-penempatan" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-lg rounded-lg bg-white p-6 shadow-lg">
            <div class="flex items-center justify-between border-b border-gray-200 pb-3 mb-4">
                <h3 class="text-base font-semibold text-gray-800">Ubah Penempatan Rapor</h3>
                <button type="button" onclick="tutupModalPenempatan()" class="text-sm text-gray-500 hover:text-gray-800 cursor-pointer">
                    Tutup
                </button>
            </div>

            <form id="form-ubah-penempatan" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_id_siswa" class="block text-sm font-medium text-gray-700 mb-1">Siswa</label>
                    <select id="edit_id_siswa" name="id_siswa" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                        @foreach ($daftar_siswa as $siswa)
                            <option value="{{ $siswa->id_siswa }}">
                                {{ $siswa->user->name }} ({{ $siswa->nisn }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="edit_tahun_ajaran" class="block text-sm font-medium text-gray-700 mb-1">Tahun Ajaran</label>
                        <input id="edit_tahun_ajaran" name="tahun_ajaran" type="text" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="edit_kelas" class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                        <input id="edit_kelas" name="kelas" type="text" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="edit_semester" class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
                        <select id="edit_semester" name="semester" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="edit_wali_id" class="block text-sm font-medium text-gray-700 mb-1">Wali Kelas</label>
                    <select id="edit_wali_id" name="wali_id" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                        @foreach ($daftar_guru as $guru)
                            <option value="{{ $guru->id_guru }}">
                                {{ $guru->user->name }} ({{ $guru->nip }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="tutupModalPenempatan()" class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="rounded-md bg-[#0057e7] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModalPenempatan(button) {
            document.getElementById('form-ubah-penempatan').action = button.dataset.action;
            document.getElementById('edit_id_siswa').value = button.dataset.siswa;
            document.getElementById('edit_tahun_ajaran').value = button.dataset.tahun;
            document.getElementById('edit_kelas').value = button.dataset.kelas;
            document.getElementById('edit_semester').value = button.dataset.semester;
            document.getElementById('edit_wali_id').value = button.dataset.wali;
            document.getElementById('modal-ubah-penempatan').classList.remove('hidden');
        }

        function tutupModalPenempatan() {
            document.getElementById('modal-ubah-penempatan').classList.add('hidden');
        }
    </script>
</x-layout>
