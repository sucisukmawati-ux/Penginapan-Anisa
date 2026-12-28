<x-layouts::app :title="__('Kelola Kamar')">
    @php
        $statusMeta = [
            'available' => ['label' => 'Tersedia', 'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'dot' => 'bg-emerald-500'],
            'unavailable' => ['label' => 'Tidak tersedia', 'badge' => 'bg-slate-100 text-slate-600 ring-slate-200', 'dot' => 'bg-slate-400'],
            'maintenance' => ['label' => 'Perawatan', 'badge' => 'bg-amber-50 text-amber-700 ring-amber-200', 'dot' => 'bg-amber-500'],
        ];
        $typeMeta = [
            \App\Models\Room::TYPE_AC => ['label' => 'AC', 'badge' => 'bg-sky-50 text-sky-700 ring-sky-200'],
            \App\Models\Room::TYPE_FAN => ['label' => 'Kipas angin', 'badge' => 'bg-slate-100 text-slate-600 ring-slate-200'],
        ];
        $sortOptions = [
            'latest' => 'Terbaru',
            'name' => 'Nama A-Z',
            'price_asc' => 'Tarif terendah',
            'price_desc' => 'Tarif tertinggi',
            'reservations' => 'Reservasi terbanyak',
        ];
        $statCards = [
            ['key' => '', 'label' => 'Total kamar', 'value' => $stats->total ?? 0, 'hint' => 'Terdaftar', 'tone' => 'bg-slate-900 text-white', 'accent' => 'text-slate-900'],
            ['key' => 'available', 'label' => 'Tersedia', 'value' => $stats->available ?? 0, 'hint' => 'Siap dipesan', 'tone' => 'bg-emerald-50 text-emerald-700', 'accent' => 'text-emerald-700'],
            ['key' => 'unavailable', 'label' => 'Tidak tersedia', 'value' => $stats->unavailable ?? 0, 'hint' => 'Nonaktif', 'tone' => 'bg-slate-100 text-slate-600', 'accent' => 'text-slate-700'],
            ['key' => 'maintenance', 'label' => 'Perawatan', 'value' => $stats->maintenance ?? 0, 'hint' => 'Sedang diperbaiki', 'tone' => 'bg-amber-50 text-amber-700', 'accent' => 'text-amber-700'],
        ];
    @endphp

    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-4 pb-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-amber-700">
                    Admin
                </span>
                <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Kelola Kamar</h1>
                <p class="mt-1 text-sm text-slate-500">Atur ketersediaan, tarif, dan informasi kamar dengan cepat.</p>
            </div>
            <a href="{{ route('admin.rooms.create') }}" class="inline-flex min-h-10 items-center justify-center gap-2 self-start rounded-xl bg-[#26332e] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#31584a] sm:self-auto">
                <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                Tambah kamar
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
        @if ($errors->has('room'))
            <div role="alert" class="rounded-xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first('room') }}</div>
        @endif

        <section aria-label="Ringkasan kamar" class="grid grid-cols-2 gap-2.5 lg:grid-cols-4">
            @foreach ($statCards as $card)
                @php
                    $statQuery = array_filter([
                        'q' => $filters['q'],
                        'type' => $filters['type'],
                        'status' => $card['key'],
                        'featured' => $filters['featured'],
                        'sort' => $filters['sort'] !== 'latest' ? $filters['sort'] : '',
                    ], fn ($value) => $value !== '');
                @endphp
                <a
                    href="{{ route('admin.rooms.index', $statQuery) }}"
                    @if ($card['key'] === '') aria-current="page" @endif
                    class="group flex items-center justify-between gap-3 rounded-xl border bg-white p-3.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md {{ $filters['status'] === $card['key'] && $card['key'] !== '' ? 'border-[#31584a] ring-1 ring-[#31584a]/20' : 'border-slate-200' }}"
                >
                    <div class="min-w-0">
                        <p class="truncate text-[11px] font-medium text-slate-500">{{ $card['label'] }}</p>
                        <p class="mt-1 text-2xl font-extrabold leading-none tracking-tight {{ $card['accent'] }}">{{ $card['value'] }}</p>
                        <p class="mt-1.5 truncate text-[10px] text-slate-400">{{ $card['hint'] }}</p>
                    </div>
                    <span aria-hidden="true" class="flex size-8 shrink-0 items-center justify-center rounded-lg {{ $card['tone'] }}">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            @if ($card['key'] === 'available')
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                            @elseif ($card['key'] === 'maintenance')
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a4 4 0 0 0-5.4 5.4L4 17v3h3l5.3-5.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.4-2.4 2.5-2.5Z" />
                            @elseif ($card['key'] === 'unavailable')
                                <circle cx="12" cy="12" r="8.25" /><path stroke-linecap="round" d="m6.5 6.5 11 11" />
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5V12m5 7.5V4.5m5 15v-10m5 10V7.5M3 20.25h18" />
                            @endif
                        </svg>
                    </span>
                </a>
            @endforeach
        </section>

        <form action="{{ route('admin.rooms.index') }}" method="GET" class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm" aria-label="Filter dan urutkan kamar">
            <div class="grid gap-2.5 lg:grid-cols-[minmax(0,1.6fr)_repeat(4,minmax(0,1fr))_auto]">
                <label class="relative block">
                    <span class="sr-only">Cari kamar</span>
                    <svg aria-hidden="true" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m16.5 16.5 4 4" />
                    </svg>
                    <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama atau slug kamar..." class="min-h-9 w-full rounded-lg border-slate-200 bg-white pl-9 pr-3 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">
                </label>
                <label>
                    <span class="sr-only">Tipe kamar</span>
                    <select name="type" onchange="this.form.submit()" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                        <option value="">Semua tipe</option>
                        <option value="{{ \App\Models\Room::TYPE_AC }}" @selected($filters['type'] === \App\Models\Room::TYPE_AC)>AC</option>
                        <option value="{{ \App\Models\Room::TYPE_FAN }}" @selected($filters['type'] === \App\Models\Room::TYPE_FAN)>Kipas angin</option>
                    </select>
                </label>
                <label>
                    <span class="sr-only">Status kamar</span>
                    <select name="status" onchange="this.form.submit()" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                        <option value="">Semua status</option>
                        @foreach ($statusMeta as $value => $meta)
                            <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span class="sr-only">Kamar unggulan</span>
                    <select name="featured" onchange="this.form.submit()" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                        <option value="">Semua kamar</option>
                        <option value="1" @selected($filters['featured'] === '1')>Unggulan</option>
                        <option value="0" @selected($filters['featured'] === '0')>Reguler</option>
                    </select>
                </label>
                <label>
                    <span class="sr-only">Urutkan</span>
                    <select name="sort" onchange="this.form.submit()" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                        @foreach ($sortOptions as $value => $label)
                            <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="flex items-center gap-1.5">
                    <button type="submit" class="min-h-9 flex-1 rounded-lg bg-[#26332e] px-3.5 text-xs font-semibold text-white transition hover:bg-[#31584a] lg:flex-none">Terapkan</button>
                    @if ($hasActiveFilters)
                        <a href="{{ route('admin.rooms.index', ['sort' => $filters['sort']]) }}" class="inline-flex min-h-9 items-center justify-center rounded-lg border border-slate-200 px-3 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="hidden lg:block">
                <table class="w-full table-fixed divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="w-[30%] px-3 py-2.5 font-semibold">Kamar</th>
                            <th scope="col" class="w-[12%] px-3 py-2.5 font-semibold">Tipe</th>
                            <th scope="col" class="w-[15%] px-3 py-2.5 font-semibold">Tarif / malam</th>
                            <th scope="col" class="w-[10%] px-3 py-2.5 font-semibold">Kapasitas</th>
                            <th scope="col" class="w-[15%] px-3 py-2.5 font-semibold">Status</th>
                            <th scope="col" class="w-[8%] px-3 py-2.5 text-center font-semibold">Reservasi</th>
                            <th scope="col" class="w-[10%] px-3 py-2.5 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($rooms as $room)
                            @php
                                $status = $statusMeta[$room->status] ?? ['label' => ucfirst($room->status), 'badge' => 'bg-slate-100 text-slate-600 ring-slate-200', 'dot' => 'bg-slate-400'];
                                $type = $typeMeta[$room->room_type] ?? ['label' => ucfirst((string) $room->room_type), 'badge' => 'bg-slate-100 text-slate-600 ring-slate-200'];
                                $imageUrl = $room->imageUrl();
                            @endphp
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-3 py-2.5">
                                    <div class="flex items-center gap-3">
                                        @if ($imageUrl)
                                            <img src="{{ $imageUrl }}" alt="Foto {{ $room->name }}" class="size-11 shrink-0 rounded-lg object-cover ring-1 ring-slate-200">
                                        @else
                                            <span aria-hidden="true" class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-400">
                                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 20.25h18M5.25 20.25V6.75A2.25 2.25 0 0 1 7.5 4.5h9a2.25 2.25 0 0 1 2.25 2.25v13.5" />
                                                </svg>
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="flex items-center gap-1.5 truncate font-semibold text-slate-900">
                                                <span class="truncate">{{ $room->name }}</span>
                                                @if ($room->is_featured)
                                                    <span class="inline-flex shrink-0 items-center rounded-full bg-amber-50 px-1.5 py-0.5 text-[9px] font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Unggulan</span>
                                                @endif
                                            </p>
                                            <p class="mt-0.5 truncate text-[11px] text-slate-500">/{{ $room->slug }}</p>
                                            @if ($room->facilities->isNotEmpty())
                                                <p class="mt-0.5 truncate text-[10px] text-slate-400">{{ $room->facilities->take(3)->pluck('name')->join(' · ') }}{{ $room->facilities->count() > 3 ? ' · +'.($room->facilities->count() - 3) : '' }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-2.5">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $type['badge'] }}">{{ $type['label'] }}</span>
                                    <p class="mt-1 text-[10px] font-medium text-slate-500">{{ $room->floorLabel() }}</p>
                                </td>
                                <td class="px-3 py-2.5">
                                    <p class="font-semibold tabular-nums text-slate-900">{{ $room->formattedPrice() }}</p>
                                    <p class="text-[10px] text-slate-400">Tarif menginap</p>
                                </td>
                                <td class="px-3 py-2.5 text-slate-600">{{ $room->capacity }} tamu</td>
                                <td class="px-3 py-2.5">
                                    <form action="{{ route('admin.rooms.update-status', $room) }}" method="POST" class="inline-flex">
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only" for="status-{{ $room->id }}">Status {{ $room->name }}</label>
                                        <select
                                            id="status-{{ $room->id }}"
                                            name="status"
                                            onchange="this.form.submit()"
                                            class="min-h-7 cursor-pointer rounded-full border-0 py-0.5 pl-2 pr-6 text-[10px] font-semibold ring-1 ring-inset focus:ring-2 focus:ring-[#31584a] {{ $status['badge'] }}"
                                        >
                                            @foreach ($statusMeta as $value => $meta)
                                                <option value="{{ $value }}" @selected($room->status === $value)>{{ $meta['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-3 py-2.5 text-center">
                                    <span class="inline-flex min-w-7 items-center justify-center rounded-full bg-slate-100 px-2 py-0.5 font-semibold tabular-nums text-slate-700">{{ $room->reservations_count }}</span>
                                </td>
                                <td class="px-3 py-2.5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.rooms.edit', $room) }}" class="inline-flex min-h-7 items-center rounded-lg border border-slate-200 px-2.5 text-[11px] font-semibold text-sky-700 transition hover:bg-sky-50">Edit</a>
                                        @if ($room->reservations_count === 0)
                                            <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Hapus kamar ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex min-h-7 items-center rounded-lg border border-rose-200 px-2.5 text-[11px] font-semibold text-rose-700 transition hover:bg-rose-50">Hapus</button>
                                            </form>
                                        @else
                                            <button
                                                type="button"
                                                class="inline-flex min-h-7 cursor-not-allowed items-center rounded-lg border border-slate-200 px-2.5 text-[11px] font-semibold text-slate-400"
                                                disabled
                                                title="Kamar memiliki riwayat reservasi dan tidak dapat dihapus."
                                                aria-label="Hapus kamar tidak tersedia karena memiliki riwayat reservasi"
                                            >Hapus</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-700">{{ $hasActiveFilters ? 'Tidak ada kamar yang cocok.' : 'Belum ada kamar.' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $hasActiveFilters ? 'Coba ubah kata kunci atau reset filter.' : 'Tambahkan kamar pertama untuk mulai mengelola ketersediaan.' }}</p>
                                    <div class="mt-3">
                                        @if ($hasActiveFilters)
                                            <a href="{{ route('admin.rooms.index') }}" class="inline-flex min-h-8 items-center rounded-lg border border-slate-200 px-3 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">Reset filter</a>
                                        @else
                                            <a href="{{ route('admin.rooms.create') }}" class="inline-flex min-h-8 items-center rounded-lg bg-[#26332e] px-3 text-xs font-semibold text-white transition hover:bg-[#31584a]">Tambah kamar</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 lg:hidden">
                @forelse ($rooms as $room)
                    @php
                        $status = $statusMeta[$room->status] ?? ['label' => ucfirst($room->status), 'badge' => 'bg-slate-100 text-slate-600 ring-slate-200'];
                        $type = $typeMeta[$room->room_type] ?? ['label' => ucfirst((string) $room->room_type), 'badge' => 'bg-slate-100 text-slate-600 ring-slate-200'];
                        $imageUrl = $room->imageUrl();
                    @endphp
                    <article class="flex gap-3 p-3.5">
                        @if ($imageUrl)
                            <img src="{{ $imageUrl }}" alt="Foto {{ $room->name }}" class="size-16 shrink-0 rounded-lg object-cover ring-1 ring-slate-200">
                        @else
                            <span aria-hidden="true" class="flex size-16 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-400">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 20.25h18M5.25 20.25V6.75A2.25 2.25 0 0 1 7.5 4.5h9a2.25 2.25 0 0 1 2.25 2.25v13.5" />
                                </svg>
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $room->name }}</p>
                                    <p class="truncate text-[11px] text-slate-500">/{{ $room->slug }}</p>
                                </div>
                                <p class="shrink-0 text-xs font-bold tabular-nums text-slate-900">{{ $room->formattedPrice() }}</p>
                            </div>
                            <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $type['badge'] }}">{{ $type['label'] }}</span>
                                <span class="inline-flex rounded-full bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">{{ $room->floorLabel() }}</span>
                                @if ($room->is_featured)
                                    <span class="inline-flex rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Unggulan</span>
                                @endif
                                <span class="text-[10px] text-slate-500">{{ $room->capacity }} tamu</span>
                                <span class="text-[10px] text-slate-400">· {{ $room->reservations_count }} reservasi</span>
                            </div>
                            <div class="mt-2.5 flex items-center justify-between gap-2">
                                <form action="{{ route('admin.rooms.update-status', $room) }}" method="POST" class="inline-flex">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="mobile-status-{{ $room->id }}">Status {{ $room->name }}</label>
                                    <select
                                        id="mobile-status-{{ $room->id }}"
                                        name="status"
                                        onchange="this.form.submit()"
                                        class="min-h-8 cursor-pointer rounded-full border-0 py-0.5 pl-2.5 pr-7 text-[11px] font-semibold ring-1 ring-inset focus:ring-2 focus:ring-[#31584a] {{ $status['badge'] }}"
                                    >
                                        @foreach ($statusMeta as $value => $meta)
                                            <option value="{{ $value }}" @selected($room->status === $value)>{{ $meta['label'] }}</option>
                                        @endforeach
                                    </select>
                                </form>
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.rooms.edit', $room) }}" class="inline-flex min-h-8 items-center rounded-lg border border-slate-200 px-2.5 text-[11px] font-semibold text-sky-700 transition hover:bg-sky-50">Edit</a>
                                    @if ($room->reservations_count === 0)
                                        <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Hapus kamar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex min-h-8 items-center rounded-lg border border-rose-200 px-2.5 text-[11px] font-semibold text-rose-700 transition hover:bg-rose-50">Hapus</button>
                                        </form>
                                    @else
                                        <button
                                            type="button"
                                            class="inline-flex min-h-8 cursor-not-allowed items-center rounded-lg border border-slate-200 px-2.5 text-[11px] font-semibold text-slate-400"
                                            disabled
                                            title="Kamar memiliki riwayat reservasi dan tidak dapat dihapus."
                                            aria-label="Hapus kamar tidak tersedia karena memiliki riwayat reservasi"
                                        >Hapus</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="px-4 py-12 text-center">
                        <p class="text-sm font-semibold text-slate-700">{{ $hasActiveFilters ? 'Tidak ada kamar yang cocok.' : 'Belum ada kamar.' }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $hasActiveFilters ? 'Coba ubah kata kunci atau reset filter.' : 'Tambahkan kamar pertama untuk mulai mengelola ketersediaan.' }}</p>
                        <div class="mt-3">
                            @if ($hasActiveFilters)
                                <a href="{{ route('admin.rooms.index') }}" class="inline-flex min-h-8 items-center rounded-lg border border-slate-200 px-3 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">Reset filter</a>
                            @else
                                <a href="{{ route('admin.rooms.create') }}" class="inline-flex min-h-8 items-center rounded-lg bg-[#26332e] px-3 text-xs font-semibold text-white transition hover:bg-[#31584a]">Tambah kamar</a>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($rooms->hasPages())
                <div class="border-t border-slate-100 px-4 py-3">
                    {{ $rooms->links() }}
                </div>
            @endif
        </section>
    </div>
</x-layouts::app>
