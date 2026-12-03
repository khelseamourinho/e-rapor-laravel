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
    <div class="bg-white border border-gray-200 rounded-lg p-6 mb-8">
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

            <div>
                <label for="nilai" class="block text-sm font-medium text-gray-700 mb-1">Nilai Awal (Opsional)</label>
                <input id="nilai" name="nilai" type="number" step="0.01" min="0" max="100" value="{{ old('nilai', 0) }}"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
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

    {{-- Tabel daftar seluruh penempatan rapor --}}
    <div class="bg-white border border-gray-200 rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Siswa</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Kelas / Semester</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Tahun Ajaran</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Wali Kelas</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Ubah Penempatan</th>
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
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('kelola_penempatan.update', $rapor) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PUT')
                                <select name="id_siswa" required class="rounded border border-gray-300 px-2 py-1 text-xs">
                                    @foreach ($daftar_siswa as $siswa)
                                        <option value="{{ $siswa->id_siswa }}" @selected($rapor->id_siswa === $siswa->id_siswa)>
                                            {{ $siswa->user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <input name="tahun_ajaran" type="text" value="{{ $rapor->tahun_ajaran }}" required class="w-24 rounded border border-gray-300 px-2 py-1 text-xs">
                                <input name="kelas" type="text" value="{{ $rapor->kelas }}" required class="w-14 rounded border border-gray-300 px-2 py-1 text-xs">
                                <select name="semester" required class="rounded border border-gray-300 px-2 py-1 text-xs">
                                    <option value="Ganjil" @selected($rapor->semester === 'Ganjil')>Ganjil</option>
                                    <option value="Genap" @selected($rapor->semester === 'Genap')>Genap</option>
                                </select>
                                <select name="wali_id" required class="rounded border border-gray-300 px-2 py-1 text-xs">
                                    @foreach ($daftar_guru as $guru)
                                        <option value="{{ $guru->id_guru }}" @selected($rapor->wali_id === $guru->id_guru)>
                                            {{ $guru->user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded bg-gray-800 px-2.5 py-1 text-xs text-white hover:bg-gray-700 cursor-pointer">
                                    Simpan
                                </button>
                            </form>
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
</x-layout>
