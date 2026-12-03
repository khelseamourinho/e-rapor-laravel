@props(['raporSiswa'])

@php
    $siswa = $raporSiswa->first()?->siswa;
@endphp

<div class="border border-gray-200 rounded-lg bg-white p-4">
    <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-3">
        <div>
            <h4 class="font-semibold text-gray-800">{{ $siswa->user->name }}</h4>
            <p class="text-xs text-gray-500">NISN: {{ $siswa->nisn }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        @foreach ($raporSiswa as $rapor)
            <div class="rounded-md border border-gray-200 bg-gray-50 p-3 flex flex-col justify-between gap-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-gray-800">Semester {{ $rapor->semester }}</span>
                    @if ($rapor->is_validated)
                        <span class="px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">
                            Tervalidasi
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-700">
                            Belum Divalidasi
                        </span>
                    @endif
                </div>

                @if ($rapor->is_validated)
                    <div class="text-sm text-gray-700">
                        Nilai: <span class="font-bold text-gray-900">{{ $rapor->nilai }}</span>
                    </div>
                    <div class="flex items-center justify-end pt-1">
                        <a href="{{ route('rapor.show', $rapor->slug) }}" class="text-xs font-medium text-blue-600 hover:underline">
                            Detail Rapor
                        </a>
                    </div>
                @else
                    <form method="POST" action="{{ route('kelola_rapor.update_nilai', $rapor) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PUT')
                        <label for="nilai-{{ $rapor->id }}" class="text-xs text-gray-600">Nilai:</label>
                        <input id="nilai-{{ $rapor->id }}"
                               name="nilai"
                               type="number"
                               step="0.01"
                               min="0"
                               max="100"
                               value="{{ $rapor->nilai }}"
                               required
                               class="w-24 rounded border border-gray-300 bg-white px-2 py-1 text-sm">
                        <button type="submit"
                                class="rounded bg-[#0057e7] px-2.5 py-1 text-xs font-semibold text-white hover:bg-blue-700 cursor-pointer">
                            Simpan Nilai
                        </button>
                    </form>

                    <div class="flex items-center justify-between pt-1 border-t border-gray-200">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('rapor.show', $rapor->slug) }}" class="text-xs font-medium text-blue-600 hover:underline">
                                Detail
                            </a>
                            <form method="POST" action="{{ route('kelola_rapor.destroy', $rapor) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>

                        <form method="POST" action="{{ route('kelola_rapor.validasi', $rapor) }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="rounded bg-[#008744] px-2.5 py-1 text-xs font-semibold text-white hover:bg-green-700 cursor-pointer">
                                Validasi
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
