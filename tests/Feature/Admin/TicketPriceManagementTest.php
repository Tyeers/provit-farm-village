<?php

use App\Models\TicketPrice;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('redirects guests away from ticket price management', function () {
    $this->get(route('admin.ticket-prices.index'))
        ->assertRedirect(route('admin.login'));
});

it('denies ticket price management to non-admin users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.ticket-prices.index'))
        ->assertRedirect(route('admin.login'));
});

it('allows an admin to update ticket prices and uses them for new orders', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $ticketPrice = TicketPrice::query()
        ->where('package_name', 'Tiket Reguler (Sapera)')
        ->firstOrFail();

    $this->actingAs($admin)
        ->get(route('admin.ticket-prices.index'))
        ->assertOk()
        ->assertSee('Harga Tiket')
        ->assertSee('Tiket Reguler (Sapera)');

    $this->patch(route('admin.ticket-prices.update', $ticketPrice), [
        'weekday_price' => 23000,
        'weekend_price' => 28000,
    ])->assertRedirect(route('admin.ticket-prices.index'));

    $this->assertDatabaseHas('ticket_prices', [
        'id' => $ticketPrice->id,
        'weekday_price' => 23000,
        'weekend_price' => 28000,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Rp23.000')
        ->assertSee('Rp28.000');

    $this->post(route('tickets.payment.store'), [
        'ticket_package' => 'Tiket Reguler (Sapera)',
        'day_type' => 'weekday',
        'quantity' => 2,
    ])->assertOk()
        ->assertSessionHas('pending_ticket_draft', fn (array $draft): bool => $draft['total_amount'] === 46000);

    $this->post(route('tickets.payment.store'), [
        'ticket_package' => 'Tiket Reguler (Sapera)',
        'day_type' => 'weekend',
        'quantity' => 3,
    ])->assertOk()
        ->assertSessionHas('pending_ticket_draft', fn (array $draft): bool => $draft['total_amount'] === 84000);
});

it('rejects invalid weekday ticket prices', function ($weekdayPrice) {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $ticketPrice = TicketPrice::query()->firstOrFail();

    $this->actingAs($admin)
        ->from(route('admin.ticket-prices.index'))
        ->patch(route('admin.ticket-prices.update', $ticketPrice), [
            'weekday_price' => $weekdayPrice,
            'weekend_price' => 28000,
        ])
        ->assertRedirect(route('admin.ticket-prices.index'))
        ->assertSessionHasErrors('weekday_price');

    $this->assertDatabaseHas('ticket_prices', [
        'id' => $ticketPrice->id,
        'weekday_price' => $ticketPrice->weekday_price,
    ]);
})->with([
    'missing price' => [null],
    'non-integer price' => ['twenty thousand'],
    'negative price' => [-1],
    'price above maximum' => [10000001],
]);

it('rejects ticket orders with an unknown package', function () {
    $this->from(route('home'))
        ->post(route('tickets.payment.store'), [
            'ticket_package' => 'Tiket tidak terdaftar',
            'day_type' => 'weekday',
            'quantity' => 1,
        ])
        ->assertRedirect(route('home'))
        ->assertSessionHasErrors('ticket_package');
});
