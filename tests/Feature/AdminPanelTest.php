<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Motor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_administrator_can_log_in(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@rental.com',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_dashboard_renders_fleet_and_booking_statistics(): void
    {
        $admin = User::factory()->create();
        $motor = Motor::factory()->create(['nama_motor' => 'Honda Vario 125']);
        Booking::factory()->create([
            'motor_id' => $motor->id,
            'nama_penyewa' => 'Rahmat Hidayat',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Honda Vario 125')
            ->assertSee('Rahmat Hidayat');
    }

    public function test_administrator_can_create_a_motorcycle(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.motors.store'), [
                'nama_motor' => 'Honda ADV 160',
                'merk' => 'Honda',
                'plat_nomor' => 'b 8888 adv',
                'transmisi' => 'Matic',
                'cc' => 160,
                'harga_per_hari' => 125000,
                'deskripsi' => 'Unit baru untuk perjalanan jauh.',
                'status' => Motor::STATUS_TERSEDIA,
            ])
            ->assertRedirect(route('admin.motors.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('motors', [
            'nama_motor' => 'Honda ADV 160',
            'plat_nomor' => 'B 8888 ADV',
        ]);
    }

    public function test_administrator_can_update_motorcycle_status(): void
    {
        $admin = User::factory()->create();
        $motor = Motor::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.motors.status', $motor), [
                'status' => Motor::STATUS_MAINTENANCE,
            ])
            ->assertSessionHas('success');

        $this->assertSame(Motor::STATUS_MAINTENANCE, $motor->refresh()->status);
    }

    public function test_administrator_can_view_and_approve_a_pending_booking(): void
    {
        $admin = User::factory()->create();
        $motor = Motor::factory()->create();
        $booking = Booking::factory()->create(['motor_id' => $motor->id]);

        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee($booking->kode_booking)
            ->assertSee('Manajemen Pesanan');

        $this->actingAs($admin)
            ->patch(route('admin.bookings.approve', $booking))
            ->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_DISETUJUI, $booking->refresh()->status_booking);
        $this->assertSame(Motor::STATUS_DISEWA, $motor->refresh()->status);
    }

    public function test_administrator_can_reject_a_pending_booking(): void
    {
        $admin = User::factory()->create();
        $booking = Booking::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.bookings.reject', $booking))
            ->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_DITOLAK, $booking->refresh()->status_booking);
    }

    public function test_administrator_can_start_an_approved_booking(): void
    {
        $admin = User::factory()->create();
        $motor = Motor::factory()->disewa()->create();
        $booking = Booking::factory()->disetujui()->create(['motor_id' => $motor->id]);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.start', $booking))
            ->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_BERJALAN, $booking->refresh()->status_booking);
        $this->assertSame(Motor::STATUS_DISEWA, $motor->refresh()->status);
    }

    public function test_administrator_can_complete_a_booking_and_record_a_late_fee(): void
    {
        $admin = User::factory()->create();
        $motor = Motor::factory()->disewa()->create();
        $booking = Booking::factory()->disetujui()->create([
            'motor_id' => $motor->id,
            'tanggal_selesai' => now()->subDay()->toDateString(),
            'total_harga' => 200000,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.complete', $booking), [
                'denda_keterlambatan' => 15000,
            ])
            ->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_SELESAI, $booking->refresh()->status_booking);
        $this->assertSame(15000, $booking->denda_keterlambatan);
        $this->assertSame(Motor::STATUS_TERSEDIA, $motor->refresh()->status);
    }

    public function test_booking_cannot_be_approved_twice(): void
    {
        $admin = User::factory()->create();
        $booking = Booking::factory()->disetujui()->create();

        $this->actingAs($admin)
            ->patch(route('admin.bookings.approve', $booking))
            ->assertSessionHas('error');
    }
}
