<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-xs p-6 mt-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-1">Masuk ke E-Rapor</h2>
        <p class="text-sm text-gray-500 mb-6">
            Gunakan NISN (Siswa), NIP (Guru), atau username Admin.
        </p>

        @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.proses') }}" class="space-y-4">
            @csrf

            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username / NISN / NIP</label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none"
                >
            </div>

            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600">
                <label for="remember" class="ml-2 text-sm text-gray-600">Ingat saya</label>
            </div>

            <button
                type="submit"
                class="w-full rounded-md bg-[#0057e7] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition-colors cursor-pointer"
            >
                Login
            </button>
        </form>
    </div>
</x-layout>
