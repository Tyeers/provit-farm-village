<?php

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('promo landing page displays poster carousel with WhatsApp links', function () {
    $this->get('/promo')
        ->assertOk()
        ->assertSee('data-promo-carousel', false)
        ->assertSee('images/promo-special-50.png')
        ->assertSee('images/promo-diskon-kunjungan.png')
        ->assertSee('https://wa.me/6285189992121?text=');
});

test('announcement promo link opens WhatsApp', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('https://wa.me/6285189992121?text=');
});

test('homepage displays the promo carousel before its main hero', function () {
    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder([
            'data-promo-carousel',
            'id="beranda"',
        ]);
});
