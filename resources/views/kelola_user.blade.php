<x-layout>
    <x-slot:title>Halaman {{ $title }}</x-slot:title>

    @if (session('success'))
        <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Form tambah user baru oleh admin --}}
    <div class="bg-white border border-gray-200 rounded-lg p-6 mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Tambah User Baru</h2>

        <form method="POST" action="{{ route('kelola_user.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf

            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username (NIP / NISN)</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select id="role" name="role" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    <option value="siswa" @selected(old('role') === 'siswa')>Siswa</option>
                    <option value="guru" @selected(old('role') === 'guru')>Guru</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
            </div>

            <div class="flex items-center pt-6">
                <input id="status" name="status" type="checkbox" value="1" checked class="h-4 w-4 rounded border-gray-300 text-blue-600">
                <label for="status" class="ml-2 text-sm text-gray-700">Akun Aktif (Guru / Siswa)</label>
            </div>

            <div class="md:col-span-3">
                <button type="submit"
                        class="rounded-md bg-[#0057e7] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 cursor-pointer">
                    Tambah User
                </button>
            </div>
        </form>
    </div>

    {{-- Tabel daftar user --}}
    <div class="bg-white border border-gray-200 rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Username</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Nama</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Role</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Ubah Data</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Hapus</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($daftar_user as $item)
                    @php
                        $statusAktif = true;
                        if ($item->isGuru() && $item->guru) {
                            $statusAktif = $item->guru->status;
                        } elseif ($item->isSiswa() && $item->siswa) {
                            $statusAktif = $item->siswa->status;
                        }
                    @endphp
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $item->username }}</td>
                        <td class="px-4 py-3">{{ $item->name }}</td>
                        <td class="px-4 py-3 uppercase text-xs font-semibold">{{ $item->role }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-xs {{ $statusAktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $statusAktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('kelola_user.update', $item) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input name="username" type="text" value="{{ $item->username }}" required class="w-28 rounded border border-gray-300 px-2 py-1 text-xs">
                                <input name="name" type="text" value="{{ $item->name }}" required class="w-36 rounded border border-gray-300 px-2 py-1 text-xs">
                                <input name="password" type="password" placeholder="Password baru" class="w-28 rounded border border-gray-300 px-2 py-1 text-xs">
                                @if ($item->isGuru() || $item->isSiswa())
                                    <label class="inline-flex items-center text-xs text-gray-600">
                                        <input name="status" type="checkbox" value="1" @checked($statusAktif) class="mr-1">
                                        Aktif
                                    </label>
                                @endif
                                <button type="submit" class="rounded bg-gray-800 px-2.5 py-1 text-xs text-white hover:bg-gray-700 cursor-pointer">
                                    Simpan
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if ($item->id !== auth()->id())
                                <form method="POST" action="{{ route('kelola_user.destroy', $item) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400">Sedang login</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>
