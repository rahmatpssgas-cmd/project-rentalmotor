<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Motor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicRentalTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_lists_the_motorcycle_fleet(): void
    {
        $motor = Motor::factory()->create(['nama_motor' => 'Honda Vario 125']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Rental motor terpercaya')
            ->assertSee($motor->nama_motor);
    }

    public function test_booking_form_is_shown_for_an_available_motorcycle(): void
    {
        $motor = Motor::factory()->create();

        $this->get(route('bookings.create', $motor))
            ->assertOk()
            ->assertSee($motor->nama_motor)
            ->assertSee('Formulir Pemesanan');
    }

    public function test_booking_form_redirects_when_the_motorcycle_is_not_available(): void
    {
        $motor = Motor::factory()->disewa()->create();

        $this->get(route('bookings.create', $motor))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error');
    }

    public function test_customer_can_create_a_booking_with_an_inclusive_duration(): void
    {
        Storage::fake('public');

        $motor = Motor::factory()->create(['harga_per_hari' => 75000]);
        $gambar = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAFgwJ/lK3Q6wAAAABJRU5ErkJggg==', true);

        $response = $this->post(route('bookings.store', $motor), [
            'nama_penyewa' => 'Rahmat Hidayat',
            'no_wa' => '081234567890',
            'alamat' => 'Jl. Raya Pahlawan No. 88, Surabaya',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addDays(2)->toDateString(),
            'opsi_antar' => '1',
            'metode_pembayaran' => 'Transfer',
            'foto_ktp' => UploadedFile::fake()->createWithContent('ktp.png', $gambar),
            'foto_sim' => UploadedFile::fake()->createWithContent('sim.png', $gambar),
        ]);

        $booking = Booking::query()->firstOrFail();

        $response->assertRedirect(route('bookings.show', $booking));
        $this->assertSame(3, $booking->durasi_hari);
        $this->assertSame(25000, $booking->biaya_antar);
        $this->assertSame(250000, $booking->total_harga);
        $this->assertSame(Booking::STATUS_PENDING, $booking->status_booking);
        Storage::disk('public')->assertExists($booking->foto_ktp);
        Storage::disk('public')->assertExists($booking->foto_sim);
    }

    public function test_booking_requires_valid_dates_and_documents(): void
    {
        Storage::fake('public');

        $motor = Motor::factory()->create();

        $this->from(route('bookings.create', $motor))
            ->post(route('bookings.store', $motor), [
                'nama_penyewa' => 'Rahmat Hidayat',
                'no_wa' => '12345',
                'alamat' => 'Jl. Raya Pahlawan No. 88, Surabaya',
                'tanggal_mulai' => now()->addDays(3)->toDateString(),
                'tanggal_selesai' => now()->toDateString(),
                'metode_pembayaran' => 'Transfer',
            ])
            ->assertRedirect(route('bookings.create', $motor))
            ->assertSessionHasErrors(['no_wa', 'tanggal_selesai', 'foto_ktp', 'foto_sim']);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_invoice_page_displays_the_booking_summary(): void
    {
        $booking = Booking::factory()->create([
            'nama_penyewa' => 'Rahmat Hidayat',
            'total_harga' => 250000,
        ]);

        $this->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Rahmat Hidayat')
            ->assertSee($booking->kode_booking)
            ->assertSee('Rp 250.000');
    }

    public function test_customer_can_find_a_booking_by_its_code(): void
    {
        $booking = Booking::factory()->create();

        $this->get(route('bookings.check', ['kode_booking' => strtolower($booking->kode_booking)]))
            ->assertRedirect(route('bookings.show', $booking));
    }

    public function test_unknown_booking_code_returns_an_error(): void
    {
        $this->from(route('bookings.check'))
            ->get(route('bookings.check', ['kode_booking' => 'BK-TIDAK-ADA']))
            ->assertRedirect(route('bookings.check'))
            ->assertSessionHasErrors('kode_booking');
    }
}
