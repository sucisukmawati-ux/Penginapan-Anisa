<x-layouts::app :title="$user->exists ? __('Edit Pengguna') : __('Tambah Pengguna')">
    @php
        $roleLabels = [
            \App\Enums\UserRole::ADMIN->value => 'Admin',
            \App\Enums\UserRole::STAFF->value => 'Staf',
            \App\Enums\UserRole::GUEST->value => 'Tamu',
        ];
    @endphp

    <div class="mx-auto flex w-full max-w-3xl flex-1 flex-col gap-4 pb-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-amber-700">
                    Kelola Pengguna
                </span>
                <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">{{ $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $user->exists ? 'Perbarui data akun, kontak, dan role pengguna.' : 'Buat akun baru untuk staf, admin, atau tamu.' }}</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="inline-flex min-h-9 items-center gap-1.5 self-start rounded-lg border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50 sm:self-auto">
                <svg aria-hidden="true" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
                </svg>
                Kembali
            </a>
        </header>

        <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div class="space-y-4 p-4 sm:p-5">
                <section class="space-y-3">
                    <h2 class="text-sm font-bold text-slate-900">Informasi akun</h2>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="name" class="mb-1 block text-xs font-semibold text-slate-700">Nama lengkap</label>
                            <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name" placeholder="Nama lengkap pengguna" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-3 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">
                            @error('name') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="mb-1 block text-xs font-semibold text-slate-700">Alamat email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email" placeholder="nama@email.com" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-3 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">
                            @error('email') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="mb-1 block text-xs font-semibold text-slate-700">Nomor WhatsApp (opsional)</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30" autocomplete="tel" placeholder="08xxxxxxxxxx" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-3 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">
                            @error('phone') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="role" class="mb-1 block text-xs font-semibold text-slate-700">Role</label>
                            <select id="role" name="role" required class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                                @foreach (\App\Enums\UserRole::cases() as $role)
                                    <option value="{{ $role->value }}" @selected(old('role', $user->role?->value ?? 'guest') === $role->value)>{{ $roleLabels[$role->value] ?? ucfirst($role->value) }}</option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-[11px] leading-4 text-slate-500">Tamu hasil registrasi otomatis memiliki role Tamu.</p>
                            @error('role') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                <div class="border-t border-slate-100"></div>

                <section class="space-y-3">
                    <h2 class="text-sm font-bold text-slate-900">Kata sandi</h2>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="password" class="mb-1 block text-xs font-semibold text-slate-700">{{ $user->exists ? 'Password baru (opsional)' : 'Password' }}</label>
                            <input id="password" type="password" name="password" @required(! $user->exists) minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-3 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">
                            @error('password') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="mb-1 block text-xs font-semibold text-slate-700">Konfirmasi password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" @required(! $user->exists) minlength="8" autocomplete="new-password" placeholder="Ulangi password" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-3 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">
                        </div>
                    </div>
                    @if ($user->exists)
                        <p class="text-[11px] text-slate-500">Biarkan kosong jika tidak ingin mengganti password.</p>
                    @endif
                </section>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 bg-slate-50/60 px-4 py-3 sm:px-5">
                <a href="{{ route('admin.users.index') }}" class="inline-flex min-h-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Batal</a>
                <button type="submit" class="inline-flex min-h-9 items-center justify-center rounded-lg bg-[#26332e] px-4 text-xs font-semibold text-white shadow-sm transition hover:bg-[#31584a]">Simpan pengguna</button>
            </div>
        </form>
    </div>
</x-layouts::app>
