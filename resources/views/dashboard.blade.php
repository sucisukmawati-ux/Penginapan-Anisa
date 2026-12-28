<x-layouts::app :title="__('Dashboard')">
    @php
        $roomTypes = [
            \App\Models\Room::TYPE_FAN => [
                'label' => 'Kamar Kipas Angin',
                'tone' => 'bg-amber-50 text-amber-700 ring-amber-100',
                'bar' => 'bg-amber-500',
            ],
            \App\Models\Room::TYPE_AC => [
                'label' => 'Kamar AC',
                'tone' => 'bg-sky-50 text-sky-700 ring-sky-100',
                'bar' => 'bg-sky-500',
            ],
        ];
        $reservationStatusLabels = [
            'pending' => 'Menunggu',
            'confirmed' => 'Dikonfirmasi',
            'checked_in' => 'Check-in',
            'checked_out' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        $reservationStatusClasses = [
            'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'confirmed' => 'bg-sky-50 text-sky-700 ring-sky-200',
            'checked_in' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'checked_out' => 'bg-slate-100 text-slate-700 ring-slate-200',
            'cancelled' => 'bg-rose-50 text-rose-700 ring-rose-200',
        ];
        $reservationStatusDots = [
            'pending' => 'bg-amber-500',
            'confirmed' => 'bg-sky-500',
            'checked_in' => 'bg-emerald-500',
            'checked_out' => 'bg-slate-400',
            'cancelled' => 'bg-rose-500',
        ];
        $occupancyPercent = $totalRoomCount > 0
            ? (int) round(($totalRoomCount - $availableRoomCount) / $totalRoomCount * 100)
            : 0;
    @endphp

    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-4 pb-6">
        <header class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1f2b26] via-[#26332e] to-[#31584a] px-5 py-4 text-white shadow-xl shadow-emerald-950/10 sm:px-6 sm:py-5">
            <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-24 size-72 rounded-full bg-emerald-400/15 blur-3xl"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 left-1/3 size-64 rounded-full bg-amber-300/10 blur-3xl"></div>

            <div class="relative flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-white/85">
                            <span class="size-1.5 rounded-full bg-emerald-400"></span>
                            Panel {{ auth()->user()->isAdmin() ? 'Admin' : 'Staff' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 px-3 py-1 text-[11px] font-medium text-white/70">
                            <svg aria-hidden="true" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v3m9-3v3M4.5 9h15M6.75 5.25h10.5A2.25 2.25 0 0 1 19.5 7.5v10.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V7.5a2.25 2.25 0 0 1 2.25-2.25Z" />
                            </svg>
                            {{ now()->translatedFormat('l, d F Y') }}
                        </span>
                    </div>

                    <h1 class="mt-2 text-xl font-bold leading-tight tracking-tight sm:text-2xl">Dashboard</h1>
                    <p class="mt-1 text-xs text-white/70 sm:text-[13px]">
                        Selamat datang kembali, {{ auth()->user()->name }}. Berikut ringkasan operasional penginapan hari ini.
                    </p>
                </div>

                <div class="flex flex-col gap-2 self-start lg:items-end lg:self-center">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.revenue.index') }}" class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white backdrop-blur transition hover:bg-white/20">
                            <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5h15M6.75 16.5v-4.5m5.25 4.5V6m5.25 10.5V9" />
                            </svg>
                            Laporan pendapatan
                        </a>
                        <a href="{{ route('admin.reservations') }}" class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-xl bg-white px-3.5 py-1.5 text-xs font-semibold text-[#26332e] shadow-sm transition hover:bg-emerald-50">
                            Kelola reservasi
                            <svg aria-hidden="true" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                    <p class="text-[11px] text-white/60">
                        Tingkat keterisian kamar
                        <span class="ml-1 font-semibold text-white">{{ $occupancyPercent }}%</span>
                    </p>
                </div>
            </div>
        </header>

        <section aria-label="Ringkasan utama" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
            <article class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 via-white to-white p-3.5 shadow-sm shadow-emerald-900/5 transition duration-200 hover:-translate-y-0.5 hover:shadow-md sm:p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-500">Pembayaran lunas bulan ini</p>
                        <p class="mt-1.5 truncate text-xl font-extrabold tracking-tight text-slate-900">Rp {{ number_format((float) $revenueThisMonth, 0, ',', '.') }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">{{ $paidReservationCountThisMonth }} reservasi telah dibayar</p>
                    </div>
                    <span aria-hidden="true" class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm shadow-emerald-600/25">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5h18M5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 17.25V6.75A2.25 2.25 0 0 1 5.25 4.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 15h3" />
                        </svg>
                    </span>
                </div>
            </article>

            <article class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-sm shadow-slate-200/60 transition duration-200 hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md sm:p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-500">Kamar tersedia</p>
                        <p class="mt-1.5 text-xl font-extrabold tracking-tight text-slate-900">{{ $availableRoomCount }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">Dari {{ $totalRoomCount }} kamar terdaftar</p>
                    </div>
                    <span aria-hidden="true" class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-100">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 20.25h18M5.25 20.25V6.75A2.25 2.25 0 0 1 7.5 4.5h9a2.25 2.25 0 0 1 2.25 2.25v13.5M9 8.25h.75m5.25 0h.75M9 12h.75m5.25 0h.75M10.5 20.25v-4.5h3v4.5" />
                        </svg>
                    </span>
                </div>
            </article>

            <article class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-sm shadow-slate-200/60 transition duration-200 hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-md sm:p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-500">Check-in hari ini</p>
                        <p class="mt-1.5 text-xl font-extrabold tracking-tight text-slate-900">{{ $checkInsToday }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">Jadwal kedatangan hari ini</p>
                    </div>
                    <span aria-hidden="true" class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-700 ring-1 ring-inset ring-violet-100">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v3m9-3v3M4.5 9h15M6.75 5.25h10.5A2.25 2.25 0 0 1 19.5 7.5v10.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V7.5a2.25 2.25 0 0 1 2.25-2.25Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 14 2 2 4-4" />
                        </svg>
                    </span>
                </div>
            </article>

            <article class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-sm shadow-slate-200/60 transition duration-200 hover:-translate-y-0.5 hover:border-amber-200 hover:shadow-md sm:p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-500">Reservasi menunggu</p>
                        <p class="mt-1.5 text-xl font-extrabold tracking-tight text-slate-900">{{ $pendingReservationCount }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">Perlu ditindaklanjuti</p>
                    </div>
                    <span aria-hidden="true" class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-100">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="8.25" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5v5l3 1.5" />
                        </svg>
                    </span>
                </div>
            </article>
        </section>

        <div class="grid gap-3 xl:grid-cols-[minmax(0,1.55fr)_minmax(0,0.85fr)]">
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/60">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Reservasi terbaru</h2>
                        <p class="mt-0.5 text-[11px] text-slate-500">Lima reservasi yang terakhir dibuat</p>
                    </div>
                    <a href="{{ route('admin.reservations') }}" class="inline-flex shrink-0 items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-emerald-800 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50">
                        Lihat semua
                        <svg aria-hidden="true" class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-xs">
                        <thead class="bg-slate-50/80 text-[10px] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th scope="col" class="px-4 py-2 font-semibold">Tamu</th>
                                <th scope="col" class="px-3 py-2 font-semibold">Kamar</th>
                                <th scope="col" class="px-3 py-2 font-semibold">Jadwal</th>
                                <th scope="col" class="px-4 py-2 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($latestReservations as $reservation)
                                @php
                                    $status = $reservation->status;
                                    $guestName = trim((string) $reservation->guest_display_name);
                                    $initials = collect(preg_split('/\s+/', $guestName) ?: [])
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                        ->implode('');
                                @endphp
                                <tr class="group transition hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <div class="flex items-center gap-2.5">
                                            <span aria-hidden="true" class="flex size-7 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-100 to-emerald-50 text-[10px] font-bold text-emerald-800 ring-1 ring-inset ring-emerald-100">
                                                {{ $initials ?: '?' }}
                                            </span>
                                            <span class="font-semibold text-slate-900">{{ $reservation->guest_display_name }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2.5 text-slate-600">
                                        <span class="inline-flex items-center gap-1.5">
                                            <span aria-hidden="true" class="size-1.5 rounded-full bg-slate-300"></span>
                                            {{ $reservation->room->name }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2.5 text-slate-600">
                                        <div class="space-y-0.5 text-[11px] leading-4">
                                            <p><span class="mr-1.5 text-[9px] font-semibold uppercase tracking-wide text-slate-400">Masuk</span>{{ $reservation->start_at?->format('d M Y H:i') ?? $reservation->check_in->format('d M Y') }}</p>
                                            <p><span class="mr-1.5 text-[9px] font-semibold uppercase tracking-wide text-slate-400">Keluar</span>{{ $reservation->end_at?->format('d M Y H:i') ?? $reservation->check_out->format('d M Y') }}</p>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-semibold ring-1 ring-inset {{ $reservationStatusClasses[$status] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                            <span aria-hidden="true" class="size-1.5 rounded-full {{ $reservationStatusDots[$status] ?? 'bg-slate-400' }}"></span>
                                            {{ $reservationStatusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-10 text-center">
                                        <div class="mx-auto flex max-w-xs flex-col items-center gap-2">
                                            <span aria-hidden="true" class="flex size-11 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-inset ring-slate-100">
                                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v3m9-3v3M4.5 9h15M6.75 5.25h10.5A2.25 2.25 0 0 1 19.5 7.5v10.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V7.5a2.25 2.25 0 0 1 2.25-2.25Z" />
                                                </svg>
                                            </span>
                                            <p class="text-slate-600">Belum ada reservasi</p>
                                            <p class="text-[11px] text-slate-400">Reservasi baru akan tampil di sini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="flex flex-col gap-4">
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/60">
                    <div class="border-b border-slate-100 px-4 py-3">
                        <h2 class="text-sm font-bold text-slate-900">Ketersediaan kamar</h2>
                        <p class="mt-0.5 text-[11px] text-slate-500">Berdasarkan jenis kamar &amp; lantai</p>
                    </div>

                    <div class="space-y-3.5 px-4 py-4">
                        @foreach ($roomTypes as $type => $meta)
                            @php
                                $roomStats = $roomAvailabilityByType->get($type);
                                $roomTotal = (int) ($roomStats->total ?? 0);
                                $roomAvailable = (int) ($roomStats->available ?? 0);
                                $availabilityPercent = $roomTotal > 0 ? (int) round($roomAvailable / $roomTotal * 100) : 0;
                            @endphp
                            <div>
                                <div class="mb-1.5 flex items-center justify-between gap-3">
                                    <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                                        <span aria-hidden="true" class="flex size-6 items-center justify-center rounded-lg ring-1 ring-inset {{ $meta['tone'] }}">
                                            @if ($type === \App\Models\Room::TYPE_AC)
                                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18-2.5 2.5M12 3l2.5 2.5M4.2 7.5l15.6 9m-15.6 0 15.6-9M7.5 5.2 6.9 8.2m9.6 7.6-.6 3M16.5 5.2l.6 3M6.9 15.8l.6-3" />
                                                </svg>
                                            @else
                                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12c0-3 1.5-5.25 4.5-6.75M12 12c0-3-1.5-5.25-4.5-6.75M12 12c2.25 2.25 4.5 3.75 7.5 3.75M12 12c-2.25 2.25-4.5 3.75-7.5 3.75M12 12v8.25m0-8.25V3.75" />
                                                </svg>
                                            @endif
                                        </span>
                                        {{ $meta['label'] }}
                                    </span>
                                    <span class="text-[11px] font-semibold text-slate-900">{{ $roomAvailable }} / {{ $roomTotal }} tersedia</span>
                                </div>
                                <div
                                    class="h-2 w-full overflow-hidden rounded-full bg-slate-100"
                                    role="progressbar"
                                    aria-label="Ketersediaan {{ $meta['label'] }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    aria-valuenow="{{ $availabilityPercent }}"
                                >
                                    <div class="h-full rounded-full transition-all duration-500 {{ $meta['bar'] }}" style="width: {{ $availabilityPercent }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @isset($floorAvailability)
                        <div class="space-y-2.5 border-t border-slate-100 px-4 py-3.5">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Per lantai</p>
                            @foreach (\App\Models\Room::FLOORS as $floorKey => $floorLabel)
                                @php
                                    $floorRows = $floorAvailability->get($floorKey, collect());
                                    $floorTotal = (int) $floorRows->sum(fn ($row) => (int) $row->total);
                                    $floorAvailable = (int) $floorRows->sum(fn ($row) => (int) $row->available);
                                    $acTotal = (int) ($floorRows->firstWhere('room_type', \App\Models\Room::TYPE_AC)->total ?? 0);
                                    $fanTotal = (int) ($floorRows->firstWhere('room_type', \App\Models\Room::TYPE_FAN)->total ?? 0);
                                @endphp
                                <div class="flex items-center justify-between gap-3 text-[11px]">
                                    <div>
                                        <p class="font-medium text-slate-700">{{ $floorLabel }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $acTotal }} AC · {{ $fanTotal }} kipas</p>
                                    </div>
                                    <p class="shrink-0 text-right font-semibold text-slate-900">{{ $floorAvailable }}/{{ $floorTotal }} tersedia</p>
                                </div>
                            @endforeach
                        </div>
                    @endisset
                </section>

                <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#26332e] to-[#31584a] p-4 text-white shadow-sm shadow-emerald-950/10">
                    <div aria-hidden="true" class="pointer-events-none absolute -right-10 -top-12 size-36 rounded-full bg-emerald-400/15 blur-2xl"></div>
                    <div class="relative flex items-center justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-medium text-white/65">Reservasi dibuat bulan ini</p>
                            <p class="mt-1 text-2xl font-extrabold leading-none tracking-tight">{{ $reservationCountThisMonth }}</p>
                            <p class="mt-2 text-[11px] text-white/55">Total reservasi baru periode ini</p>
                        </div>
                        <span aria-hidden="true" class="flex size-10 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-white ring-1 ring-inset ring-white/15">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v3m9-3v3M4.5 9h15M6.75 5.25h10.5A2.25 2.25 0 0 1 19.5 7.5v10.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V7.5a2.25 2.25 0 0 1 2.25-2.25Z" />
                            </svg>
                        </span>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-layouts::app>
