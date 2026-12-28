<x-layouts::app :title="__('Kelola Pengguna')">
    @php
        $roleMeta = [
            \App\Enums\UserRole::ADMIN->value => ['label' => 'Admin', 'badge' => 'bg-amber-50 text-amber-700 ring-amber-200', 'dot' => 'bg-amber-500'],
            \App\Enums\UserRole::STAFF->value => ['label' => 'Staf', 'badge' => 'bg-sky-50 text-sky-700 ring-sky-200', 'dot' => 'bg-sky-500'],
            \App\Enums\UserRole::GUEST->value => ['label' => 'Tamu', 'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'dot' => 'bg-emerald-500'],
        ];
        $statCards = [
            ['label' => 'Total pengguna', 'value' => $totalUsers, 'hint' => 'Semua akun terdaftar', 'tone' => 'bg-slate-900 text-white'],
            ['label' => 'Tamu', 'value' => $guestCount, 'hint' => 'Hasil registrasi tamu', 'tone' => 'bg-emerald-50 text-emerald-700'],
            ['label' => 'Staf', 'value' => $staffCount, 'hint' => 'Operator resepsionis', 'tone' => 'bg-sky-50 text-sky-700'],
            ['label' => 'Admin', 'value' => $adminCount, 'hint' => 'Pengelola sistem', 'tone' => 'bg-amber-50 text-amber-700'],
        ];
    @endphp

    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-4 pb-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-amber-700">
                    Admin
                </span>
                <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Kelola Pengguna</h1>
                <p class="mt-1 text-sm text-slate-500">Akun tamu hasil registrasi dan akun staf penginapan dalam satu tempat.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex min-h-10 items-center justify-center gap-2 self-start rounded-xl bg-[#26332e] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#31584a] sm:self-auto">
                <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                Tambah pengguna
            </a>
        </header>

        @if (session('success'))
            <div role="status" class="flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <svg aria-hidden="true" class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->has('user'))
            <div role="alert" class="rounded-xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first('user') }}</div>
        @endif

        <section aria-label="Ringkasan pengguna" class="grid grid-cols-2 gap-2.5 lg:grid-cols-4">
            @foreach ($statCards as $card)
                <article class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-3.5 shadow-sm">
                    <div class="min-w-0">
                        <p class="truncate text-[11px] font-medium text-slate-500">{{ $card['label'] }}</p>
                        <p class="mt-1 text-2xl font-extrabold leading-none tracking-tight text-slate-900">{{ $card['value'] }}</p>
                        <p class="mt-1.5 truncate text-[10px] text-slate-400">{{ $card['hint'] }}</p>
                    </div>
                    <span aria-hidden="true" class="flex size-8 shrink-0 items-center justify-center rounded-lg {{ $card['tone'] }}">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 19.5a7.5 7.5 0 0 1 15 0" />
                        </svg>
                    </span>
                </article>
            @endforeach
        </section>

        <form action="{{ route('admin.users.index') }}" method="GET" class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm" aria-label="Cari dan filter pengguna">
            <div class="grid gap-2.5 sm:grid-cols-[minmax(0,1fr)_12rem_auto]">
                <label class="relative block">
                    <span class="sr-only">Cari pengguna</span>
                    <svg aria-hidden="true" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m16.5 16.5 4 4" />
                    </svg>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, email, atau nomor WhatsApp..." class="min-h-9 w-full rounded-lg border-slate-200 bg-white pl-9 pr-3 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">
                </label>
                <label>
                    <span class="sr-only">Filter role</span>
                    <select name="role" onchange="this.form.submit()" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                        <option value="">Semua role</option>
                        @foreach ($roleMeta as $value => $meta)
                            <option value="{{ $value }}" @selected($role === $value)>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="flex items-center gap-2">
                    <button type="submit" class="min-h-9 flex-1 rounded-lg bg-[#26332e] px-4 text-xs font-semibold text-white transition hover:bg-[#31584a] sm:flex-none">Cari</button>
                    @if ($search !== '' || $role !== '')
                        <a href="{{ route('admin.users.index') }}" class="inline-flex min-h-9 items-center justify-center rounded-lg border border-slate-200 px-3 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Daftar pengguna</h2>
                    <p class="text-[11px] text-slate-500">{{ $users->total() }} akun ditemukan</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 font-semibold">Pengguna</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">WhatsApp</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">Role</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">Terdaftar</th>
                            <th scope="col" class="px-3 py-2.5 text-center font-semibold">Reservasi</th>
                            <th scope="col" class="px-4 py-2.5 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($users as $user)
                            @php
                                $roleKey = $user->role?->value ?? \App\Enums\UserRole::GUEST->value;
                                $meta = $roleMeta[$roleKey] ?? ['label' => ucfirst($roleKey), 'badge' => 'bg-slate-100 text-slate-600 ring-slate-200', 'dot' => 'bg-slate-400'];
                            @endphp
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-4 py-2.5">
                                    <div class="flex items-center gap-2.5">
                                        <span aria-hidden="true" class="flex size-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-100 to-emerald-50 text-[10px] font-bold text-emerald-800 ring-1 ring-inset ring-emerald-100">{{ $user->initials() }}</span>
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-900">{{ $user->name }}</p>
                                            <p class="truncate text-[11px] text-slate-500">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-3 py-2.5 text-slate-600">
                                    @if (filled($user->phone))
                                        <span class="tabular-nums">{{ $user->phone }}</span>
                                    @else
                                        <span class="text-slate-400">Belum diisi</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-2.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-semibold ring-1 ring-inset {{ $meta['badge'] }}">
                                        <span aria-hidden="true" class="size-1.5 rounded-full {{ $meta['dot'] }}"></span>
                                        {{ $meta['label'] }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-3 py-2.5 text-slate-600">
                                    <p class="tabular-nums">{{ $user->created_at?->format('d M Y') }}</p>
                                    @if ($user->email_verified_at)
                                        <p class="mt-0.5 inline-flex items-center gap-1 text-[10px] text-emerald-700">
                                            <span aria-hidden="true" class="size-1 rounded-full bg-emerald-500"></span>
                                            Email terverifikasi
                                        </p>
                                    @else
                                        <p class="mt-0.5 text-[10px] text-amber-700">Belum terverifikasi</p>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 text-center">
                                    <span class="inline-flex min-w-7 items-center justify-center rounded-full bg-slate-100 px-2 py-0.5 font-semibold tabular-nums text-slate-700">{{ $user->reservations_count }}</span>
                                </td>
                                <td class="px-4 py-2.5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex min-h-7 items-center rounded-lg border border-slate-200 px-2.5 text-[11px] font-semibold text-sky-700 transition hover:bg-sky-50">Edit</a>
                                        @if (! $user->is(auth()->user()) && $user->reservations_count === 0)
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex min-h-7 items-center rounded-lg border border-rose-200 px-2.5 text-[11px] font-semibold text-rose-700 transition hover:bg-rose-50">Hapus</button>
                                            </form>
                                        @else
                                            <button
                                                type="button"
                                                class="inline-flex min-h-7 cursor-not-allowed items-center rounded-lg border border-slate-200 px-2.5 text-[11px] font-semibold text-slate-400"
                                                disabled
                                                title="{{ $user->is(auth()->user()) ? 'Akun yang sedang digunakan tidak dapat dihapus.' : 'Pengguna memiliki riwayat reservasi dan tidak dapat dihapus.' }}"
                                                aria-label="Hapus pengguna tidak tersedia"
                                            >Hapus</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center">
                                    <p class="text-sm font-semibold text-slate-700">{{ $search !== '' || $role !== '' ? 'Tidak ada pengguna yang cocok.' : 'Belum ada pengguna.' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $search !== '' || $role !== '' ? 'Coba ubah kata kunci atau reset filter.' : 'Akun tamu hasil registrasi akan tampil di sini.' }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{ $users->links() }}
    </div>
</x-layouts::app>
