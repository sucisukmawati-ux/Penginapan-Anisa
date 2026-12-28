<x-layouts::app :title="__('Laporan Pendapatan')">
    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-4 pb-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-amber-700">
                    Keuangan
                </span>
                <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Laporan Pendapatan</h1>
                <p class="mt-1 text-sm text-slate-500">Rekap pembayaran lunas berdasarkan periode dan pengelompokan.</p>
            </div>
            <a
                href="{{ route('admin.revenue.export', ['from_date' => $fromDate, 'to_date' => $toDate, 'group_by' => $grouping]) }}"
                class="inline-flex min-h-10 items-center justify-center gap-2 self-start rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-800 shadow-sm transition hover:bg-emerald-100 sm:self-auto"
            >
                <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75v11.5m0 0 4-4m-4 4-4-4M4.5 16.5v2.25A1.5 1.5 0 0 0 6 20.25h12a1.5 1.5 0 0 0 1.5-1.5V16.5" />
                </svg>
                Unduh CSV
            </a>
        </header>

        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.revenue.index') }}" method="GET" class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm" aria-label="Filter laporan pendapatan">
            <div class="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">
                <label class="grid gap-1 text-[11px] font-medium text-slate-600">
                    Dari tanggal
                    <input type="date" name="from_date" value="{{ $fromDate }}" required class="min-h-9 rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                </label>
                <label class="grid gap-1 text-[11px] font-medium text-slate-600">
                    Sampai tanggal
                    <input type="date" name="to_date" value="{{ $toDate }}" required class="min-h-9 rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                </label>
                <label class="grid gap-1 text-[11px] font-medium text-slate-600">
                    Kelompokkan
                    <select name="group_by" class="min-h-9 rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                        <option value="day" @selected($grouping === 'day')>Per hari</option>
                        <option value="month" @selected($grouping === 'month')>Per bulan</option>
                    </select>
                </label>
                <div class="flex items-end gap-2">
                    <button type="submit" class="min-h-9 flex-1 rounded-lg bg-[#26332e] px-4 text-xs font-semibold text-white transition hover:bg-[#31584a] lg:flex-none">Tampilkan</button>
                    <a href="{{ route('admin.revenue.index') }}" class="inline-flex min-h-9 items-center justify-center rounded-lg border border-slate-200 px-3 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Reset</a>
                </div>
            </div>
            <p class="mt-2 text-[11px] text-slate-500">CSV dapat dibuka langsung menggunakan Microsoft Excel.</p>
        </form>

        <section class="grid gap-2.5 sm:grid-cols-3">
            <article class="rounded-xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-4 shadow-sm sm:col-span-2">
                <p class="text-[11px] font-medium text-emerald-900">Total pendapatan pada periode ini</p>
                <p class="mt-1.5 text-2xl font-extrabold tracking-tight text-emerald-950 sm:text-3xl">Rp {{ number_format((float) $total, 0, ',', '.') }}</p>
                <p class="mt-1 text-[10px] text-emerald-800/70">{{ $fromDate }} — {{ $toDate }}</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-[11px] font-medium text-slate-500">Pembayaran lunas</p>
                <p class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900">{{ $paymentCount }}</p>
                <p class="mt-1 text-[10px] text-slate-400">Transaksi pada periode ini</p>
            </article>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-4 py-3">
                <h2 class="text-sm font-bold text-slate-900">Rincian pendapatan</h2>
                <p class="text-[11px] text-slate-500">Dikelompokkan per {{ $grouping === 'day' ? 'hari' : 'bulan' }}.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 font-semibold">Periode</th>
                            <th scope="col" class="px-4 py-2.5 font-semibold">Pembayaran lunas</th>
                            <th scope="col" class="px-4 py-2.5 text-right font-semibold">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($rows as $row)
                            <tr class="transition hover:bg-slate-50/80">
                                <td class="whitespace-nowrap px-4 py-2.5 font-medium text-slate-900">
                                    {{ $row['period'] }}
                                    <span class="ml-1 text-[10px] font-normal text-slate-400">
                                        ({{ \Carbon\Carbon::parse($row['period'])->translatedFormat($grouping === 'month' ? 'F Y' : 'd M Y') }})
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-slate-600">{{ $row['payment_count'] }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-right font-semibold tabular-nums text-slate-900">Rp {{ number_format($row['total'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-10 text-center text-slate-500">Belum ada pembayaran lunas pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts::app>
