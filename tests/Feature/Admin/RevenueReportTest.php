<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RevenueReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_download_daily_revenue_with_only_paid_payments_in_range(): void
    {
        $staff = User::factory()->create(['role' => UserRole::STAFF]);
        $guest = User::factory()->create(['role' => UserRole::GUEST]);
        $room = $this->makeRoom();

        $this->makePayment($guest, $room, '2026-11-01 10:00:00', 300000);
        $this->makePayment($guest, $room, '2026-11-02 10:00:00', 150000);
        $this->makePayment($guest, $room, '2026-11-01 11:00:00', 100000, 'pending');
        $this->makePayment($guest, $room, '2026-11-03 10:00:00', 900000);

        $response = $this->actingAs($staff)->get(route('admin.revenue.export', [
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-02',
            'group_by' => 'day',
        ]));

        $response->assertOk()->assertDownload('laporan-pendapatan-harian-2026-11-01-sampai-2026-11-02.csv');

        $csv = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('2026-11-01;1;300000,00', $csv);
        $this->assertStringContainsString('2026-11-02;1;150000,00', $csv);
        $this->assertStringNotContainsString('100000,00', $csv);
        $this->assertStringNotContainsString('900000,00', $csv);
    }

    public function test_revenue_can_be_grouped_by_month(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $guest = User::factory()->create(['role' => UserRole::GUEST]);
        $room = $this->makeRoom();

        $this->makePayment($guest, $room, '2026-11-01 10:00:00', 300000);
        $this->makePayment($guest, $room, '2026-11-02 10:00:00', 200000);
        $this->makePayment($guest, $room, '2026-12-01 10:00:00', 400000);

        $response = $this->actingAs($admin)->get(route('admin.revenue.export', [
            'from_date' => '2026-11-01',
            'to_date' => '2026-12-31',
            'group_by' => 'month',
        ]));

        $response->assertOk()->assertDownload('laporan-pendapatan-bulanan-2026-11-01-sampai-2026-12-31.csv');

        $csv = $response->streamedContent();

        $this->assertStringContainsString('2026-11;2;500000,00', $csv);
        $this->assertStringContainsString('2026-12;1;400000,00', $csv);
    }

    public function test_revenue_report_page_displays_revenue_for_the_selected_period(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $guest = User::factory()->create(['role' => UserRole::GUEST]);
        $room = $this->makeRoom();

        $this->makePayment($guest, $room, '2026-11-01 10:00:00', 300000);

        $this->actingAs($admin)
            ->get(route('admin.revenue.index', [
                'from_date' => '2026-11-01',
                'to_date' => '2026-11-01',
                'group_by' => 'day',
            ]))
            ->assertOk()
            ->assertSee('Laporan Pendapatan')
            ->assertSee('2026-11-01')
            ->assertSee('Rp 300.000')
            ->assertSee('Unduh CSV');
    }

    public function test_dashboard_does_not_embed_revenue_report(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pembayaran lunas bulan ini')
            ->assertDontSee('Total pendapatan pada periode ini')
            ->assertDontSee('Unduh CSV');
    }

    public function test_guests_cannot_open_revenue_report_page(): void
    {
        $guest = User::factory()->create(['role' => UserRole::GUEST]);

        $this->actingAs($guest)
            ->get(route('admin.revenue.index'))
            ->assertForbidden();
    }

    public function test_guests_cannot_download_revenue_reports(): void
    {
        $guest = User::factory()->create(['role' => UserRole::GUEST]);

        $this->actingAs($guest)
            ->get(route('admin.revenue.export', [
                'from_date' => '2026-11-01',
                'to_date' => '2026-11-30',
                'group_by' => 'day',
            ]))
            ->assertForbidden();
    }

    private function makeRoom(): Room
    {
        return Room::create([
            'name' => 'Kamar Laporan Pendapatan',
            'slug' => 'kamar-laporan-pendapatan',
            'description' => 'Kamar untuk pengujian laporan pendapatan.',
            'room_type' => Room::TYPE_FAN,
            'price_per_night' => 300000,
            'capacity' => 2,
            'status' => 'available',
        ]);
    }

    private function makePayment(User $guest, Room $room, string $updatedAt, int $amount, string $status = 'paid'): Payment
    {
        $reservation = Reservation::create([
            'user_id' => $guest->id,
            'room_id' => $room->id,
            'check_in' => substr($updatedAt, 0, 10),
            'check_out' => substr($updatedAt, 0, 10),
            'nights' => 1,
            'total_amount' => $amount,
            'status' => 'confirmed',
            'payment_status' => $status,
        ]);
        $payment = Payment::create([
            'reservation_id' => $reservation->id,
            'user_id' => $guest->id,
            'amount' => $amount,
            'status' => $status,
        ]);

        DB::table('payments')->where('id', $payment->id)->update(['updated_at' => $updatedAt]);

        return $payment;
    }
}
