<?php

use App\Models\Branch;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // UserSeeder names the accounts after the branch ids 1 and 2
    Branch::factory()->create(['id' => 1, 'name' => 'Main Branch']);
    Branch::factory()->create(['id' => 2, 'name' => 'Second Branch']);

    $this->seed(UserSeeder::class);
});

describe('Demo accounts on the login page', function () {

    it('lists super admin and one account per branch when enabled', function () {
        config(['app.demo_login' => true]);

        $this->get('/login')
            ->assertOk()
            ->assertSeeInOrder([
                'Demo Accounts',
                'Super Admin', 'super_admin@tijaraterp.com',
                'Main Branch', 'admin@tijaraterp.com',
                'Second Branch', 'admin2@tijaraterp.com',
            ])
            ->assertDontSee('accountant');
    });

    it('shows no account and no password when disabled', function () {
        config(['app.demo_login' => false]);

        $this->get('/login')
            ->assertOk()
            ->assertDontSee('Demo Accounts')
            ->assertDontSee('@tijaraterp.com')
            ->assertDontSee('12345678');
    });

    it('can log in with every listed account', function (string $email, ?int $branchId) {
        $this->post('/login', ['email' => $email, 'password' => '12345678'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticated();

        expect(auth()->user()->email)->toBe($email)
            ->and(auth()->user()->currentBranchId())->toBe($branchId);
    })->with([
        ['super_admin@tijaraterp.com', null],
        ['admin@tijaraterp.com', 1],
        ['admin2@tijaraterp.com', 2],
    ]);
});
