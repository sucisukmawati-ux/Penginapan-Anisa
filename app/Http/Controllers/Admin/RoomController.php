<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        $rooms = Room::query()
            ->with('facilities')
            ->withCount('reservations')
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $query->where(function ($query) use ($filters) {
                    $query->where('name', 'like', '%'.$filters['q'].'%')
                        ->orWhere('slug', 'like', '%'.$filters['q'].'%');
                });
            })
            ->when($filters['type'] !== '', fn ($query) => $query->where('room_type', $filters['type']))
            ->when($filters['status'] !== '', fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['featured'] !== '', fn ($query) => $query->where('is_featured', $filters['featured'] === '1'))
            ->when($filters['sort'] === 'name', fn ($query) => $query->orderBy('name'))
            ->when($filters['sort'] === 'price_asc', fn ($query) => $query->orderBy('price_per_night'))
            ->when($filters['sort'] === 'price_desc', fn ($query) => $query->orderByDesc('price_per_night'))
            ->when($filters['sort'] === 'reservations', fn ($query) => $query->orderByDesc('reservations_count'))
            ->when($filters['sort'] === 'latest', fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        $stats = Room::query()
            ->selectRaw('count(*) as total')
            ->selectRaw("sum(case when status = 'available' then 1 else 0 end) as available")
            ->selectRaw("sum(case when status = 'unavailable' then 1 else 0 end) as unavailable")
            ->selectRaw("sum(case when status = 'maintenance' then 1 else 0 end) as maintenance")
            ->selectRaw('sum(case when is_featured = 1 then 1 else 0 end) as featured')
            ->first();

        $hasActiveFilters = $filters['q'] !== ''
            || $filters['type'] !== ''
            || $filters['status'] !== ''
            || $filters['featured'] !== '';

        return view('admin.rooms.index', compact('rooms', 'filters', 'stats', 'hasActiveFilters'));
    }

    public function updateStatus(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['available', 'unavailable', 'maintenance'])],
        ]);

        $room->update(['status' => $validated['status']]);

        return back()->with('success', 'Status kamar "'.$room->name.'" berhasil diperbarui.');
    }

    public function create(): View
    {
        $room = new Room;

        return view('admin.rooms.form', compact('room'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $facilityIds = $validated['facility_ids'] ?? [];
        unset($validated['facility_ids'], $validated['image']);
        $validated['image_url'] = $this->storeRoomImage($request);

        $room = Room::create($validated);
        $room->facilities()->sync($facilityIds);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.form', compact('room'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $this->validatedData($request, $room);
        $facilityIds = $validated['facility_ids'] ?? null;
        unset($validated['facility_ids'], $validated['image']);
        $newImagePath = $this->storeRoomImage($request);
        $oldImagePath = $room->image_url;

        if ($newImagePath !== null) {
            $validated['image_url'] = $newImagePath;
        }

        $room->update($validated);

        if ($facilityIds !== null) {
            $room->facilities()->sync($facilityIds);
        }

        if ($newImagePath !== null) {
            $this->deleteStoredRoomImage($oldImagePath);
        }

        return redirect()->route('admin.rooms.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->reservations()->exists()) {
            return redirect()->route('admin.rooms.index')
                ->withErrors(['room' => 'Kamar memiliki riwayat reservasi sehingga tidak dapat dihapus. Ubah statusnya menjadi tidak tersedia.']);
        }

        $imagePath = $room->image_url;
        $room->delete();
        $this->deleteStoredRoomImage($imagePath);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }

    /**
     * @return array{name: string, slug: string, description: string, room_type: string, price_per_night: int, capacity: int, floor?: string, status: string, image?: UploadedFile, is_featured: bool, facility_ids: array<int, int>}
     */
    private function validatedData(Request $request, ?Room $room = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('rooms', 'slug')->ignore($room)],
            'description' => ['required', 'string', 'max:5000'],
            'room_type' => ['required', Rule::in(Room::ROOM_TYPES)],
            'capacity' => ['required', 'integer', 'min:1', 'max:255'],
            'floor' => ['nullable', Rule::in(array_keys(Room::FLOORS))],
            'status' => ['required', Rule::in(['available', 'unavailable', 'maintenance'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_featured' => ['sometimes', 'boolean'],
            'facility_ids' => ['sometimes', 'array'],
            'facility_ids.*' => ['integer', 'distinct', 'exists:facilities,id'],
        ], [
            'slug.unique' => 'Slug URL sudah digunakan. Silakan gunakan slug lain.',
        ]) + [
            'price_per_night' => Room::RATES[$request->input('room_type')]['overnight'],
            'is_featured' => $request->boolean('is_featured'),
        ];

        if (! isset($validated['floor'])) {
            unset($validated['floor']);
        }

        return $validated;
    }

    private function storeRoomImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->store('rooms', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Gambar kamar gagal disimpan.');
        }

        return $path;
    }

    /**
     * @return array{q: string, type: string, status: string, featured: string, sort: string}
     */
    private function filters(Request $request): array
    {
        $q = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');
        $featured = (string) $request->query('featured', '');
        $sort = (string) $request->query('sort', 'latest');

        return [
            'q' => mb_substr($q, 0, 100),
            'type' => in_array($type, Room::ROOM_TYPES, true) ? $type : '',
            'status' => in_array($status, ['available', 'unavailable', 'maintenance'], true) ? $status : '',
            'featured' => in_array($featured, ['0', '1'], true) ? $featured : '',
            'sort' => in_array($sort, ['latest', 'name', 'price_asc', 'price_desc', 'reservations'], true) ? $sort : 'latest',
        ];
    }

    private function deleteStoredRoomImage(?string $path): void
    {
        if (! is_string($path) || ! str_starts_with($path, 'rooms/')) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('Gambar kamar lama gagal dihapus.');
        }
    }
}
