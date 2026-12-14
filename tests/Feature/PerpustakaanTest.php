<?php

namespace Tests\Feature;

use App\Exceptions\StockEmptyException;
use App\Models\Category;
use App\Models\Item;
use App\Models\Member;
use App\Models\User;
use App\Services\LoanService;
use App\Services\ReservationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerpustakaanTest extends TestCase
{
    use RefreshDatabase;

    private function item(int $stock = 1): Item
    {
        $category = Category::create(['name' => 'Teknologi']);

        return Item::create([
            'category_id' => $category->id, 'type' => 'book', 'title' => 'Belajar PBO',
            'author' => 'Penulis', 'year' => 2024, 'stock' => $stock,
        ]);
    }

    private function member(string $code = 'A001'): Member
    {
        return Member::create(['member_code' => $code, 'name' => 'Anggota ' . $code]);
    }

    public function test_user_biasa_tidak_bisa_membuka_halaman_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/members')->assertForbidden();
    }

    public function test_peminjaman_mengurangi_stok(): void
    {
        $item = $this->item(2);

        app(LoanService::class)->borrow($this->member(), $item);

        $this->assertSame(1, $item->fresh()->stock);
    }

    public function test_stok_habis_melempar_exception(): void
    {
        $item = $this->item(0);
        $this->expectException(StockEmptyException::class);

        app(LoanService::class)->borrow($this->member(), $item);
    }

    public function test_buku_terlambat_dua_hari_kena_denda(): void
    {
        $service = app(LoanService::class);
        $loan = $service->borrow($this->member(), $this->item());
        $loan->update(['due_at' => today()->subDays(2)]);

        $service->giveBack($loan);

        $this->assertDatabaseHas('fines', ['loan_id' => $loan->id, 'amount' => 2000]);
    }

    public function test_hanya_pinjaman_selesai_yang_bisa_dihapus(): void
    {
        $service = app(LoanService::class);
        $loan = $service->borrow($this->member(), $this->item());
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->delete("/loans/{$loan->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('loans', ['id' => $loan->id]);

        $service->giveBack($loan);
        $this->actingAs($admin)->delete("/loans/{$loan->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('loans', ['id' => $loan->id]);
    }

    public function test_antrean_menjadi_siap_setelah_pengembalian(): void
    {
        $service = app(LoanService::class);
        $item = $this->item();
        $loan = $service->borrow($this->member('A001'), $item);
        $reservation = app(ReservationService::class)->reserve($this->member('A002'), $item->fresh());

        $service->giveBack($loan);

        $this->assertSame('ready', $reservation->fresh()->status);
    }
}
