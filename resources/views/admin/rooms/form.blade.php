<x-layouts::app :title="$room->exists ? __('Edit Kamar') : __('Tambah Kamar')">
    @php
        $imageUrl = $room->imageUrl();
        $selectedType = old('room_type', $room->room_type ?: \App\Models\Room::TYPE_FAN);
        $selectedStatus = old('status', $room->status ?: 'available');
        $selectedFloor = old('floor', $room->floor ?: \App\Models\Room::FLOOR_UP);
        $rates = \App\Models\Room::RATES;
        $statusLabels = ['available' => 'Tersedia', 'unavailable' => 'Tidak tersedia', 'maintenance' => 'Perawatan'];
    @endphp

    <div class="mx-auto flex w-full max-w-4xl flex-1 flex-col gap-4 pb-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-amber-600">Kelola Kamar</p>
                <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">{{ $room->exists ? 'Edit Kamar' : 'Tambah Kamar' }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $room->exists ? 'Perbarui informasi, tarif, dan ketersediaan kamar.' : 'Lengkapi data kamar baru. Tarif mengikuti tipe kamar.' }}</p>
            </div>
            <a href="{{ route('admin.rooms.index') }}" class="inline-flex min-h-9 items-center gap-1.5 self-start rounded-lg border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50 sm:self-auto">
                <svg aria-hidden="true" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
                </svg>
                Kembali
            </a>
        </header>

        <form action="{{ $room->exists ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            @csrf
            @if ($room->exists)
                @method('PUT')
            @endif

            <div class="grid gap-0 lg:grid-cols-[minmax(0,1fr)_300px]">
                <div class="space-y-5 p-4 sm:p-5">
                    <section class="space-y-3">
                        <div class="flex items-center gap-2">
                            <span aria-hidden="true" class="flex size-7 items-center justify-center rounded-lg bg-[#26332e] text-white">
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5V12m5 7.5V4.5m5 15v-10m5 10V7.5M3 20.25h18" />
                                </svg>
                            </span>
                            <h2 class="text-sm font-bold text-slate-900">Informasi dasar</h2>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="sm:col-span-3">
                                <label for="name" class="mb-1 block text-xs font-semibold text-slate-700">Nama kamar</label>
                                <input id="name" name="name" value="{{ old('name', $room->name) }}" required maxlength="255" placeholder="Contoh: Kamar AC 01" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-3 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">
                                <p class="mt-1 text-[11px] leading-4 text-slate-500">Contoh: Kamar Kipas Angin 01 atau Kamar AC 01.</p>
                                @error('name') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="slug" class="mb-1 block text-xs font-semibold text-slate-700">Slug URL</label>
                                <input id="slug" name="slug" value="{{ old('slug', $room->slug) }}" required maxlength="255" pattern="[A-Za-z0-9_-]+" placeholder="kamar-ac-01" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-3 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">
                                <p class="mt-1 text-[11px] leading-4 text-slate-500">Dibuat otomatis dari nama, bisa diubah manual.</p>
                                @error('slug') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="capacity" class="mb-1 block text-xs font-semibold text-slate-700">Kapasitas tamu</label>
                                <input id="capacity" type="number" name="capacity" value="{{ old('capacity', $room->capacity ?: 2) }}" required min="1" max="255" class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-3 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                                @error('capacity') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="floor" class="mb-1 block text-xs font-semibold text-slate-700">Lantai</label>
                                <select id="floor" name="floor" required class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                                    @foreach (\App\Models\Room::FLOORS as $value => $label)
                                        <option value="{{ $value }}" @selected($selectedFloor === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('floor') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-3">
                                <label for="description" class="mb-1 block text-xs font-semibold text-slate-700">Deskripsi</label>
                                <textarea id="description" name="description" rows="3" required maxlength="5000" placeholder="Jelaskan keunggulan dan suasana kamar..." class="w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#31584a] focus:ring-[#31584a]">{{ old('description', $room->description) }}</textarea>
                                @error('description') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </section>

                    <div class="border-t border-slate-100"></div>

                    <section class="space-y-3">
                        <div class="flex items-center gap-2">
                            <span aria-hidden="true" class="flex size-7 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M8.25 7.5h5.25a2.25 2.25 0 0 1 0 4.5h-3a2.25 2.25 0 0 0 0 4.5h5.25" />
                                </svg>
                            </span>
                            <h2 class="text-sm font-bold text-slate-900">Tipe, tarif &amp; status</h2>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div>
                                <label for="room_type" class="mb-1 block text-xs font-semibold text-slate-700">Fasilitas kamar</label>
                                <select id="room_type" name="room_type" required class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                                    @foreach (['fan' => 'Kipas angin', 'ac' => 'AC'] as $value => $label)
                                        <option value="{{ $value }}" @selected($selectedType === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('room_type') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="status" class="mb-1 block text-xs font-semibold text-slate-700">Status</label>
                                <select id="status" name="status" required class="min-h-9 w-full rounded-lg border-slate-200 bg-white px-2.5 text-xs text-slate-700 shadow-sm focus:border-[#31584a] focus:ring-[#31584a]">
                                    @foreach ($statusLabels as $value => $label)
                                        <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('status') <p class="mt-1 text-[11px] text-rose-700">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <p class="mb-1 block text-xs font-semibold text-slate-700">Tarif menginap</p>
                                <div class="grid gap-1 rounded-lg border border-slate-200 bg-slate-50 p-2 text-[11px] text-slate-600">
                                    @foreach (['three_hours' => '3 jam', 'half_day' => 'Setengah hari', 'overnight' => 'Menginap'] as $duration => $label)
                                        <div class="flex items-center justify-between gap-2">
                                            <span>{{ $label }}</span>
                                            <span class="font-semibold tabular-nums text-slate-900" data-rate="{{ $duration }}">Rp {{ number_format($rates[$selectedType][$duration] ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-500">Tarif mengikuti jenis kamar. Perubahan tipe akan memperbarui tarif menginap.</p>
                    </section>
                </div>

                <aside class="space-y-4 border-t border-slate-100 bg-slate-50/60 p-4 sm:p-5 lg:border-l lg:border-t-0">
                    <section class="space-y-2">
                        <h2 class="text-xs font-semibold text-slate-700">Foto kamar</h2>
                        <div class="relative">
                            <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Pilih foto kamar" class="peer absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0">
                            <div class="flex min-h-40 flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-slate-300 bg-white p-3 text-center transition peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-sky-600 hover:border-[#31584a]">
                                <img
                                    id="image-preview"
                                    src="{{ $imageUrl ?? '' }}"
                                    alt="Pratinjau foto {{ $room->name }}"
                                    @if (! $imageUrl) hidden @endif
                                    class="h-32 w-full rounded-lg object-cover"
                                >
                                <p id="image-preview-placeholder" @if ($imageUrl) hidden @endif class="text-xs text-slate-500">Klik untuk memilih foto kamar.</p>
                                <p id="image-preview-hint" @if (! $imageUrl) hidden @endif class="text-[11px] font-medium text-[#31584a]">Klik untuk mengganti foto.</p>
                            </div>
                        </div>
                        <p class="text-[11px] leading-4 text-slate-500">JPG, PNG, atau WEBP, maksimal 5 MB.</p>
                        @error('image') <p class="text-[11px] text-rose-700">{{ $message }}</p> @enderror
                    </section>

                    <div class="border-t border-slate-200"></div>

                    <label class="flex cursor-pointer items-start gap-2.5 rounded-lg border border-slate-200 bg-white p-3 shadow-sm transition hover:border-amber-300">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $room->is_featured)) class="mt-0.5 size-4 rounded border-slate-300 text-[#31584a] focus:ring-[#31584a]">
                        <span>
                            <span class="block text-xs font-semibold text-slate-800">Kamar unggulan</span>
                            <span class="mt-0.5 block text-[11px] leading-4 text-slate-500">Ditampilkan sebagai rekomendasi di halaman tamu.</span>
                        </span>
                    </label>

                    <div class="flex flex-col gap-2">
                        <button type="submit" class="inline-flex min-h-10 w-full items-center justify-center rounded-lg bg-[#26332e] px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#31584a]">
                            {{ $room->exists ? 'Simpan perubahan' : 'Simpan kamar' }}
                        </button>
                        <a href="{{ route('admin.rooms.index') }}" class="inline-flex min-h-9 w-full items-center justify-center rounded-lg border border-slate-200 bg-white px-5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Batal</a>
                    </div>
                </aside>
            </div>
        </form>
    </div>

    <script>
        const roomImageInput = document.getElementById('image');
        const roomImagePreview = document.getElementById('image-preview');
        const imagePreviewPlaceholder = document.getElementById('image-preview-placeholder');
        const imagePreviewHint = document.getElementById('image-preview-hint');
        const roomNameInput = document.getElementById('name');
        const roomSlugInput = document.getElementById('slug');
        const roomTypeSelect = document.getElementById('room_type');
        const rates = @json($rates);
        let previewUrl;
        let slugTouched = {{ $room->exists || old('slug') ? 'true' : 'false' }};

        const slugify = (value) => value
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');

        roomNameInput.addEventListener('input', () => {
            if (!slugTouched) {
                roomSlugInput.value = slugify(roomNameInput.value);
            }
        });

        roomSlugInput.addEventListener('input', () => {
            slugTouched = roomSlugInput.value.trim() !== '';
        });

        roomTypeSelect.addEventListener('change', () => {
            const selectedRates = rates[roomTypeSelect.value] || {};

            document.querySelectorAll('[data-rate]').forEach((element) => {
                const rate = selectedRates[element.dataset.rate] ?? 0;
                element.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(rate);
            });
        });

        roomImageInput.addEventListener('change', () => {
            const imageFile = roomImageInput.files[0];

            if (!imageFile || !imageFile.type.startsWith('image/')) {
                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(imageFile);
            roomImagePreview.src = previewUrl;
            roomImagePreview.hidden = false;
            roomImagePreview.classList.remove('hidden');
            imagePreviewPlaceholder.hidden = true;
            if (imagePreviewHint) {
                imagePreviewHint.hidden = false;
            }
        });

        window.addEventListener('pagehide', () => {
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }
        });
    </script>
</x-layouts::app>
