<x-layout>
    <x-slot:title>Halaman {{ $title }}</x-slot:title>

    <article class="py-8 max-w-screen-md border-b border-gray-500">
        <h2 class="mb-1 text-2xl">Tahun Ajaran : {{ $rapor['tahun_ajaran'] }}</h2>
        <div>
            <p class="my-4 font-light">Kelas : {{ $rapor['kelas'] }}</p>
            <p class="my-4 font-light">Siswa : {{ $rapor->siswa->user->name }} ({{ $rapor->siswa->nisn }})</p>
            <p class="my-4 font-light">Wali Kelas : {{ $rapor->wali->user->name }}</p>
            <p>Semester {{ $rapor['semester'] }}</p>
            <p>Nilai : {{ $rapor['nilai'] }}</p>

            @if (auth()->user()->isGuru())
                <a href="{{ route('kelola_rapor.index') }}" class="font-medium text-blue-500 hover:underline">Kembali ke kelola rapor &laquo;</a>
            @else
                <a href="{{ route('daftar_rapor') }}" class="font-medium text-blue-500 hover:underline">Kembali ke daftar rapor &laquo;</a>
            @endif
        </div>
    </article>
</x-layout>
