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

                <div class="space-y-1 text-xs text-gray-700">
                    @foreach ($rapor->daftarNilai() as $item)
                        <div class="flex items-center justify-between border-b border-gray-200/70 pb-1">
                            <span>{{ $loop->iteration }}. {{ $item['nama'] }}</span>
                            <span class="font-semibold text-gray-900">{{ $item['nilai'] }}</span>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between pt-1 font-semibold text-gray-800">
                        <span>Rata-rata</span>
                        <span>{{ $rapor->rataRataNilai() }}</span>
                    </div>
                </div>

                @if ($rapor->is_validated)
                    <div class="flex items-center justify-end pt-1">
                        <a href="{{ route('rapor.show', $rapor->slug) }}" class="text-xs font-medium text-blue-600 hover:underline">
                            Detail Rapor
                        </a>
                    </div>
                @else
                    <div class="flex items-center justify-between pt-2 border-t border-gray-200">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('kelola_rapor.edit_nilai', $rapor) }}"
                               class="rounded bg-[#0057e7] px-2.5 py-1 text-xs font-semibold text-white hover:bg-blue-700">
                                Edit Nilai
                            </a>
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
