<x-layouts::app :title="__('Kelola Fasilitas')">
    @php
        $statCards = [
            ['label' => 'Total fasilitas', 'value' => $totalFacilities, 'hint' => 'Terdaftar di sistem', 'tone' => 'bg-slate-900 text-white'],
            ['label' => 'Dipakai kamar', 'value' => $usedFacilities, 'hint' => 'Melekat pada kamar', 'tone' => 'bg-emerald-50 text-emerald-700'],
            ['label' => 'Belum dipakai', 'value' => $unusedFacilities, 'hint' => 'Tidak terhubung kamar', 'tone' => 'bg-amber-50 text-amber-700'],
        ];
    @endphp

    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-4 pb-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-amber-700">
                    Admin
                </span>
                <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Kelola Fasilitas</h1>
                <p class="mt-1 text-sm text-slate-500">Atur fasilitas kamar yang ditampilkan di halaman tamu dan detail kamar.</p>
            </div>
            <a href="{{ route('admin.facilities.create') }}" class="inline-flex min-h-10 items-center justify-center gap-2 self-start rounded-xl bg-[#26332e] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#31584a] sm:self-auto">
                <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                Tambah fasilitas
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

        <section aria-label="Ringkasan fasilitas" class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
            @foreach ($statCards as $card)
                <article class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-3.5 shadow-sm">
                    <div class="min-w-0">
                        <p class="truncate text-[11px] font-medium text-slate-500">{{ $card['label'] }}</p>
                        <p class="mt-1 text-2xl font-extrabold leading-none tracking-tight text-slate-900">{{ $card['value'] }}</p>
                        <p class="mt-1.5 truncate text-[10px] text-slate-400">{{ $card['hint'] }}</p>
                    </div>
                    <span aria-hidden="true" class="flex size-8 shrink-0 items-center justify-center rounded-lg {{ $card['tone'] }}">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.9 5.4L19.5 10l-5.6 1.6L12 17l-1.9-5.4L4.5 10l5.6-1.6L12 3Z" />
                        </svg>
                    </span>
                </article>
            @endforeach
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Daftar fasilitas</h2>
                    <p class="text-[11px] text-slate-500">{{ $facilities->total() }} fasilitas tersedia</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 font-semibold">Fasilitas</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">Deskripsi</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">Digunakan kamar</th>
                            <th scope="col" class="px-4 py-2.5 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($facilities as $facility)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-4 py-2.5">
                                    <div class="flex items-center gap-2.5">
                                        <span aria-hidden="true" class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-100">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.9 5.4L19.5 10l-5.6 1.6L12 17l-1.9-5.4L4.5 10l5.6-1.6L12 3Z" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-900">{{ $facility->name }}</p>
                                            @if (filled($facility->icon))
                                                <p class="mt-0.5 truncate text-[10px] text-slate-400">Ikon: {{ $facility->icon }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-2.5 text-slate-600">
                                    <p class="line-clamp-2 max-w-xl leading-5">{{ $facility->description ?: '-' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-3 py-2.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-semibold ring-1 ring-inset {{ $facility->rooms_count > 0 ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                                        <span aria-hidden="true" class="size-1.5 rounded-full {{ $facility->rooms_count > 0 ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $facility->rooms_count }} kamar
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-2.5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-flex min-h-7 items-center rounded-lg border border-slate-200 px-2.5 text-[11px] font-semibold text-sky-700 transition hover:bg-sky-50">Edit</a>
                                        <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini dari semua kamar?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex min-h-7 items-center rounded-lg border border-rose-200 px-2.5 text-[11px] font-semibold text-rose-700 transition hover:bg-rose-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center">
                                    <p class="text-sm font-semibold text-slate-700">Belum ada fasilitas.</p>
                                    <p class="mt-1 text-xs text-slate-500">Tambahkan fasilitas pertama untuk mulai melengkapinya ke kamar.</p>
                                    <a href="{{ route('admin.facilities.create') }}" class="mt-3 inline-flex min-h-8 items-center rounded-lg bg-[#26332e] px-3 text-xs font-semibold text-white transition hover:bg-[#31584a]">Tambah fasilitas</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{ $facilities->links() }}
    </div>
</x-layouts::app>
