<x-layout>
    <x-slot:title>Halaman {{ $title }}</x-slot:title>

    <div class="max-w-3xl bg-white border border-gray-200 rounded-lg p-6">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3 mb-5">
            <div>
                <h2 class="text-lg font-bold text-gray-800">{{ $title }}</h2>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $rapor->siswa->user->name }} ({{ $rapor->siswa->nisn }}) &bull;
                    Kelas {{ $rapor->kelas }} &bull;
                    Semester {{ $rapor->semester }} &bull;
                    {{ $rapor->tahun_ajaran }}
                </p>
            </div>
            <a href="{{ route('kelola_rapor.index') }}" class="text-sm text-blue-600 hover:underline">
                &laquo; Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('kelola_rapor.update_nilai', $rapor) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-3">
                @foreach ($rapor->daftarNilai() as $item)
                    <div class="grid grid-cols-1 sm:grid-cols-3 items-center gap-2">
                        <label for="nilai_{{ $item['kode'] }}" class="sm:col-span-2 text-sm text-gray-700">
                            {{ $loop->iteration }}. {{ $item['nama'] }}
                        </label>
                        <input id="nilai_{{ $item['kode'] }}"
                               name="nilai[{{ $item['kode'] }}]"
                               type="number"
                               step="0.01"
                               min="0"
                               max="100"
                               value="{{ old("nilai.{$item['kode']}", $item['nilai']) }}"
                               required
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    </div>
                @endforeach
            </div>

            <div class="flex items-center gap-3 pt-3 border-t border-gray-200">
                <button type="submit"
                        class="rounded-md bg-[#0057e7] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 cursor-pointer">
                    Simpan Nilai
                </button>
                <a href="{{ route('kelola_rapor.index') }}"
                   class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-layout>
