<x-layouts::app :title="__('Kelola Reservasi')">
    @php
        $statusLabels = [
            'pending' => 'Menunggu',
            'confirmed' => 'Dikonfirmasi',
            'checked_in' => 'Check-in',
            'checked_out' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        $statusClasses = [
            'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'confirmed' => 'bg-sky-50 text-sky-700 ring-sky-200',
            'checked_in' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'checked_out' => 'bg-slate-100 text-slate-700 ring-slate-200',
            'cancelled' => 'bg-rose-50 text-rose-700 ring-rose-200',
        ];
        $paymentStatusLabels = [
            'pending' => 'Menunggu',
            'paid' => 'Lunas',
            'cancelled' => 'Dibatalkan',
            'refunded' => 'Dikembalikan',
            'failed' => 'Gagal',
            'expired' => 'Kedaluwarsa',
        ];
        $paymentStatusClasses = [
            'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'paid' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'cancelled' => 'bg-slate-100 text-slate-600 ring-slate-200',
            'refunded' => 'bg-violet-50 text-violet-700 ring-violet-200',
            'failed' => 'bg-rose-50 text-rose-700 ring-rose-200',
            'expired' => 'bg-slate-100 text-slate-600 ring-slate-200',
        ];
    @endphp

    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-3 pb-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-amber-700">
                    Operasional
                </span>
                <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Kelola Reservasi</h1>
                <p class="mt-1 text-sm text-slate-500">Tinjau detail dan perbarui status reservasi tamu.</p>
            </div>
            <span class="inline-flex items-center self-start rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-600 shadow-sm sm:self-auto">
                {{ $reservations->total() }} reservasi
            </span>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="hidden xl:block">
                <table class="w-full table-fixed divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="w-[22%] px-2.5 py-2.5 font-semibold">Tamu &amp; kamar</th>
                            <th scope="col" class="w-[24%] px-2.5 py-2.5 font-semibold">Jadwal</th>
                            <th scope="col" class="w-[11%] px-2 py-2 text-right font-semibold">Total</th>
                            <th scope="col" class="w-[12%] px-2.5 py-2.5 font-semibold">Status</th>
                            <th scope="col" class="w-[12%] px-2.5 py-2.5 font-semibold">Pembayaran</th>
                            <th scope="col" class="w-[19%] px-2.5 py-2.5 font-semibold">Ubah status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($reservations as $reservation)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="break-words px-2.5 py-2.5">
                                    <p class="text-xs font-semibold text-slate-900">{{ $reservation->guest_display_name }}</p>
                                    <p class="mt-0.5 text-xs leading-4 text-slate-500">{{ $reservation->room->name }}</p>
                                </td>
                                <td class="px-2.5 py-2.5 text-xs text-slate-600">
                                    <div class="space-y-1">
                                        <p><span class="mr-1 text-[9px] font-semibold uppercase tracking-wide text-slate-400">Masuk</span>{{ $reservation->start_at?->format('d M Y H:i') ?? $reservation->check_in->format('d M Y') }}</p>
                                        <p><span class="mr-1 text-[9px] font-semibold uppercase tracking-wide text-slate-400">Keluar</span>{{ $reservation->end_at?->format('d M Y H:i') ?? $reservation->check_out->format('d M Y') }}</p>
                                    </div>
                                </td>
                                <td class="px-2 py-2.5 text-right text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
                                <td class="px-2.5 py-2.5">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $statusClasses[$reservation->status] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                        {{ $statusLabels[$reservation->status] ?? ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                    </span>
                                </td>
                                <td class="px-2.5 py-2.5">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $paymentStatusClasses[$reservation->payment_status] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                        {{ $paymentStatusLabels[$reservation->payment_status] ?? ucfirst(str_replace('_', ' ', $reservation->payment_status)) }}
                                    </span>
                                </td>
                                <td class="px-2.5 py-2.5">
                                    <form action="{{ route('admin.reservations.update-status', $reservation) }}" method="POST" class="grid grid-cols-[minmax(0,1fr)_2.75rem] gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" aria-label="Status reservasi {{ $reservation->id }}" class="min-h-8 w-full min-w-0 rounded-lg border-slate-200 bg-white px-2 py-1 text-[11px] text-slate-700 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                            @foreach (['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'] as $status)
                                                <option value="{{ $status }}" @selected($reservation->status === $status)>{{ $statusLabels[$status] }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="min-h-8 rounded-lg bg-[#26332e] px-1 text-[10px] font-semibold text-white transition hover:bg-[#31584a]">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada reservasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="divide-y divide-slate-100 xl:hidden">
                @forelse ($reservations as $reservation)
                    <article class="space-y-3 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="break-words text-sm font-semibold text-slate-900">{{ $reservation->guest_display_name }}</p>
                                <p class="mt-0.5 break-words text-xs text-slate-500">{{ $reservation->room->name }}</p>
                            </div>
                            <p class="shrink-0 text-sm font-bold tabular-nums text-slate-900">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-x-3 gap-y-2 text-xs">
                            <div class="col-span-2">
                                <p class="mb-1 font-medium text-slate-500">Jadwal</p>
                                <div class="space-y-0.5 text-slate-700">
                                    <p><span class="mr-1 text-[10px] font-semibold uppercase text-slate-400">Masuk</span>{{ $reservation->start_at?->format('d M Y H:i') ?? $reservation->check_in->format('d M Y') }}</p>
                                    <p><span class="mr-1 text-[10px] font-semibold uppercase text-slate-400">Keluar</span>{{ $reservation->end_at?->format('d M Y H:i') ?? $reservation->check_out->format('d M Y') }}</p>
                                </div>
                            </div>
                            <div>
                                <p class="mb-1 font-medium text-slate-500">Status</p>
                                <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $statusClasses[$reservation->status] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                    {{ $statusLabels[$reservation->status] ?? ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                </span>
                            </div>
                            <div>
                                <p class="mb-1 font-medium text-slate-500">Pembayaran</p>
                                <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $paymentStatusClasses[$reservation->payment_status] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                    {{ $paymentStatusLabels[$reservation->payment_status] ?? ucfirst(str_replace('_', ' ', $reservation->payment_status)) }}
                                </span>
                            </div>
                        </div>

                        <form action="{{ route('admin.reservations.update-status', $reservation) }}" method="POST" class="grid grid-cols-[minmax(0,1fr)_auto] gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" aria-label="Status reservasi {{ $reservation->id }}" class="min-h-9 min-w-0 rounded-lg border-slate-200 bg-white px-2 py-1 text-xs text-slate-700 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                @foreach (['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'] as $status)
                                    <option value="{{ $status }}" @selected($reservation->status === $status)>{{ $statusLabels[$status] }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="min-h-9 rounded-lg bg-[#26332e] px-3 text-xs font-semibold text-white transition hover:bg-[#31584a]">Simpan</button>
                        </form>
                    </article>
                @empty
                    <p class="px-4 py-8 text-center text-sm text-slate-500">Belum ada reservasi.</p>
                @endforelse
            </div>
            @if ($reservations->hasPages())
                <div class="border-t border-slate-100 bg-white px-4 py-3 sm:px-6">
                    {{ $reservations->links() }}
                </div>
            @endif
        </section>
    </div>
</x-layouts::app>
