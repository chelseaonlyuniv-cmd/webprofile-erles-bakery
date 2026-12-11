<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProfilePagesTest extends TestCase
{
    public function test_home_profile_page_renders_erles_bakery_identity(): void
    {
        $response = $this->get(route('profile.home'));

        $response->assertOk()
            ->assertSee('Freshly Baked')
            ->assertSee('Bu Erni Lestari')
            ->assertSee('Roti Abon Sapi Spesial');
    }

    public function test_about_page_renders_founder_story_and_pillars(): void
    {
        $response = $this->get(route('profile.about'));

        $response->assertOk()
            ->assertSee('Neighborhood Bakery With A Soft Spot')
            ->assertSee('Ragi Alami Sourdough');
    }

    public function test_catalog_page_renders_product_showcase_without_backend_cart(): void
    {
        $response = $this->get(route('profile.catalog'));

        $response->assertOk()
            ->assertSee('Koleksi Panggangan Harian Dapur Erles')
            ->assertSee('Donat Kentang Gula Halus')
            ->assertSee('Hampers Deluxe Kue & Roti');
    }

    public function test_story_detail_page_renders_article_and_returns_404_for_unknown_slug(): void
    {
        $this->get(route('profile.story', 'panggangan-musim-ini-dapur-malang'))
            ->assertOk()
            ->assertSee('Apa yang Sedang Kami Panggang Musim Ini di Dapur Malang');

        $this->get(route('profile.story', 'artikel-tidak-ada'))
            ->assertNotFound();
    }

    public function test_contact_page_renders_address_and_whatsapp_composer(): void
    {
        $response = $this->get(route('profile.contact'));

        $response->assertOk()
            ->assertSee('Jl. Ikan Gurami Gg. II No.7e')
            ->assertSee('+62 821-4534-6270');
    }
}
