<x-layout>
    <x-slot:title>Halaman {{ $title }}</x-slot:title>

    @forelse ($daftar_rapor as $rapor)
        <article class="py-8 max-w-screen-md border-b border-gray-500">
            <h2 class="mb-1 text-2xl">Tahun Ajaran : {{ $rapor['tahun_ajaran'] }}</h2>
            <div>
                <p class="my-4 font-light">Kelas : {{ $rapor['kelas'] }}</p>
                <p class="my-4 font-light">Siswa : {{ $rapor->siswa->user->name }} ({{ $rapor->siswa->nisn }})</p>
                <p class="my-4 font-light">Wali Kelas : {{ $rapor->wali->user->name }}</p>
                <p>Semester {{ $rapor['semester'] }} | {{ $rapor->created_at->format('j F Y') }}</p>
                <a href="{{ route('rapor.show', $rapor['slug']) }}" class="font-medium text-blue-500 hover:underline">Detail rapor &raquo;</a>
            </div>
        </article>
    @empty
        <p class="text-gray-600">Belum ada data rapor untuk akun Anda.</p>
    @endforelse
</x-layout>
