<?php

namespace Tests\Feature;

use App\Seeders\PortfolioDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioDemoTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));
    }

    public function test_demo_sign_in_and_main_pages(): void
    {
        $this->seed(PortfolioDemoSeeder::class);
        $this->seed(PortfolioDemoSeeder::class);
        $this->withoutExceptionHandling();
        $this->get('/login')->assertOk();
        $this->post('/login', [
            'email' => 'admin@example.test', 'password' => 'demo-test-only',
        ])->assertRedirect('/');
        $this->assertAuthenticated();
        $this->get('/')->assertOk();
        $this->get('/products')->assertOk()->assertSee('Pensil mekanik');
        $this->get('/categories')->assertOk()->assertSee('Alat Tulis');
        $this->get('/suppliers')->assertOk()->assertSee('Studio Kertas');
        $this->get('/customers')->assertOk()->assertSee('Kelas Seni');
        $this->post('/suppliers', ['nama' => 'Pemasok Baru', 'alamat' => 'Jalan Demo', 'telepon' => '000'])
            ->assertRedirect('/suppliers');
        $this->assertDatabaseHas('suppliers', ['nama_supplier' => 'Pemasok Baru']);
    }

    public function test_registration_cannot_create_an_administrator(): void
    {
        $this->post('/register', [
            'name' => 'Demo', 'email' => 'guest@example.test', 'roles' => 'admin',
            'password' => 'demo-test-only', 'password_confirmation' => 'demo-test-only',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['email' => 'guest@example.test', 'role' => 'kasir']);
    }
}
