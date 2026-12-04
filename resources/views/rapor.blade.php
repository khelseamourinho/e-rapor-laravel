<x-layout>
    <x-slot:title>Halaman {{ $title }}</x-slot:title>

    <article class="py-8 max-w-screen-md border-b border-gray-500">
        <h2 class="mb-1 text-2xl">Tahun Ajaran : {{ $rapor['tahun_ajaran'] }}</h2>
        <div>
            <p class="my-4 font-light">Kelas : {{ $rapor['kelas'] }}</p>
            <p class="my-4 font-light">Siswa : {{ $rapor->siswa->user->name }} ({{ $rapor->siswa->nisn }})</p>
            <p class="my-4 font-light">Wali Kelas : {{ $rapor->wali->user->name }}</p>
            <p class="my-4 font-light">Semester : {{ $rapor['semester'] }}</p>

            <div class="my-6 overflow-x-auto rounded-lg border border-gray-200 bg-white">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-medium text-gray-600 w-12">No</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-600">Mata Pelajaran</th>
                            <th class="px-4 py-2 text-right font-medium text-gray-600 w-28">Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($rapor->daftarNilai() as $item)
                            <tr>
                                <td class="px-4 py-2 text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 text-gray-800">{{ $item['nama'] }}</td>
                                <td class="px-4 py-2 text-right font-semibold text-gray-900">{{ $item['nilai'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="2" class="px-4 py-2 font-semibold text-gray-700">Rata-rata</td>
                            <td class="px-4 py-2 text-right font-bold text-gray-900">{{ $rapor->rataRataNilai() }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if (auth()->user()->isGuru())
                <a href="{{ route('kelola_rapor.index') }}" class="font-medium text-blue-500 hover:underline">Kembali ke kelola rapor &laquo;</a>
            @else
                <a href="{{ route('daftar_rapor') }}" class="font-medium text-blue-500 hover:underline">Kembali ke daftar rapor &laquo;</a>
            @endif
        </div>
    </article>
</x-layout>
