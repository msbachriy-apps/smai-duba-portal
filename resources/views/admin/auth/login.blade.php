<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $loginMeta = \Illuminate\Support\Facades\Cache::remember('public.profile.identitas', 3600, function () {
            return \App\Models\SchoolProfile::where('key', 'identitas')->first()?->meta ?? [];
        });
        $loginMeta = is_array($loginMeta) ? $loginMeta : [];
        $loginLogoUrl = !empty($loginMeta['logo_path']) ? asset('storage/' . $loginMeta['logo_path']) : asset('images/logo-smai.png');
    @endphp
    <title>Masuk SIMS Admin | SMA Al-Itsbatiyah DUBA</title>
    <link rel="icon" type="image/png" href="{{ $loginLogoUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-[#102E13] font-sans antialiased flex flex-col items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-sm">
        <div class="rounded-xl bg-white border border-gray-200 shadow-lg overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-[#1B5E20] via-[#C9A227] to-[#1B5E20]"></div>

            <div class="px-6 pt-6 pb-5 text-center border-b border-gray-100">
                <img src="{{ $loginLogoUrl }}" alt="Logo SMA Al-Itsbatiyah" class="w-14 h-14 mx-auto object-contain mb-3">
                <h1 class="text-lg font-bold text-gray-900 tracking-tight">SIMS SMA Al-Itsbatiyah</h1>
                <p class="text-xs text-gray-500 mt-1">Darul Ulum Banyuanyar &bull; Portal Admin</p>
            </div>

            <form method="POST" action="{{ route('admin.login.attempt') }}" class="p-6 space-y-4" x-data="{ showPass: false }">
                @csrf

                @if ($errors->any())
                    <div class="rounded-lg bg-red-50 border border-red-200 px-3.5 py-2.5 text-xs text-red-700 font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-semibold text-gray-700">Email Operator</label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="email"
                           placeholder="admin@smai.sch.id"
                           class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-semibold text-gray-700">Kata Sandi</label>
                    <div class="relative">
                        <input id="password"
                               name="password"
                               :type="showPass ? 'text' : 'password'"
                               required
                               autocomplete="current-password"
                               class="w-full rounded-lg border border-gray-300 bg-white ps-3.5 pe-16 py-2 text-sm text-gray-900 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                        <button type="button"
                                @click="showPass = !showPass"
                                class="absolute inset-y-0 end-0 px-3 text-xs font-semibold text-gray-500 hover:text-primary cursor-pointer"
                                x-text="showPass ? 'Sembunyi' : 'Lihat'">Lihat</button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="inline-flex items-center gap-2 text-xs text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-primary focus:ring-primary">
                        <span>Ingat sesi</span>
                    </label>
                    <a href="{{ route('home', ['locale' => 'id']) }}" class="text-xs font-medium text-primary hover:underline">
                        &larr; Website Publik
                    </a>
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-primary hover:bg-[#144718] text-white font-semibold text-sm py-2.5 transition-colors cursor-pointer">
                    Masuk ke Panel Admin
                </button>
            </form>
        </div>
    </div>
</body>
</html>
