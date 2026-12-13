<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - {{ config('app.name') }}</title>
    @include('partials.tailwind')
</head>
<body>
@php $bg = \App\Models\Pengaturan::url('bg_login'); @endphp

<div class="bg-gambar flex min-h-screen items-center justify-center p-4" @if($bg) style="--bg: url('{{ $bg }}')" @endif>
    <div class="w-full max-w-sm rounded-2xl bg-white p-8 shadow-2xl">
        <div class="mb-6 text-center">
            <div class="text-4xl text-laut-500"><i class="bi bi-water"></i></div>
            <h1 class="text-xl font-extrabold text-laut-900">Login Admin</h1>
            <div class="meta">{{ config('app.name') }}</div>
        </div>

        <form method="POST" action="{{ route('admin.login.process') }}" novalidate class="space-y-4">
            @csrf
            <div>
                <label for="email" class="label">Email</label>
                <input type="email" id="email" name="email" autofocus autocomplete="email"
                    placeholder="email@contoh.com"
                    value="{{ old('email') }}"
                    class="input @error('email') invalid @enderror">
                @error('email') <p class="pesan-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="label">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password"
                    class="input @error('password') invalid @enderror">
                @error('password') <p class="pesan-error">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" class="size-4 accent-laut-700"> Ingat saya
            </label>
            <button class="btn btn-primary w-full">Masuk</button>
        </form>
    </div>
</div>
</body>
</html>