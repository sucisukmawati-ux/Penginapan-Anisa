<x-layouts::app :title="$facility->exists ? __('Edit Fasilitas') : __('Tambah Fasilitas')">
    <div class="mx-auto flex w-full max-w-2xl flex-1 flex-col gap-4 pb-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-amber-700">
                    Kelola Fasilitas
                </span>
                <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">{{ $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas' }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $facility->exists ? 'Perbarui informasi fasilitas kamar.' : 'Lengkapi data fasilitas baru untuk kamar.' }}</p>
            </div>
            <a href="{{ route('admin.facilities.index') }}" class="inline-flex min-h-9 items-center gap-1.5 self-start rounded-lg border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50 sm:self-auto">
                <svg aria-hidden="true" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
                </svg>
                Kembali
            </a>
        </header>

        <form action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" method="POST" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            @csrf
            @if ($facility->exists)
                @method('PUT')
            @endif

            <div class="space-y-4 p-4 sm:p-5">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1 block text-xs font-semibold text-slate-700">Nama fasilitas</label>
                        <input id="name" name="name" value="{{ old('name', $facility->name) }}" required maxlength="255" placeholder="Contoh: AC, Kipas angin, Wi-Fi" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-3 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">
                        @error('name') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="icon" class="mb-1 block text-xs font-semibold text-slate-700">Nama ikon (opsional)</label>
                        <input id="icon" name="icon" value="{{ old('icon', $facility->icon) }}" maxlength="100" placeholder="Contoh: wind, fan, wifi" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-3 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">
                        @error('icon') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="description" class="mb-1 block text-xs font-semibold text-slate-700">Deskripsi (opsional)</label>
                        <textarea id="description" name="description" rows="3" maxlength="1000" placeholder="Jelaskan fasilitas yang didapat tamu..." class="w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">{{ old('description', $facility->description) }}</textarea>
                        @error('description') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 bg-slate-50/60 px-4 py-3 sm:px-5">
                <a href="{{ route('admin.facilities.index') }}" class="inline-flex min-h-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Batal</a>
                <button type="submit" class="inline-flex min-h-9 items-center justify-center rounded-lg bg-[#26332e] px-4 text-xs font-semibold text-white shadow-sm transition hover:bg-[#31584a]">Simpan fasilitas</button>
            </div>
        </form>
    </div>
</x-layouts::app>
