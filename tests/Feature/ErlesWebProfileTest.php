<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErlesWebProfileTest extends TestCase
{
    public function test_home_profile_page_renders_successfully(): void
    {
        $this->get(route('profile.home'))
            ->assertOk()
            ->assertSee('Freshly Baked')
            ->assertSee('Bu Erni Lestari');
    }

    public function test_about_profile_page_renders_successfully(): void
    {
        $this->get(route('profile.about'))
            ->assertOk()
            ->assertSee('Neighborhood Bakery')
            ->assertSee('04.00 WIB');
    }

    public function test_catalog_profile_page_renders_successfully(): void
    {
        $this->get(route('profile.catalog'))
            ->assertOk()
            ->assertSee('Roti Abon Sapi Spesial')
            ->assertSee('Donat Kentang Gula Halus')
            ->assertSee('Sourdough Country Boule');
    }

    public function test_story_detail_page_renders_and_unknown_slug_returns_404(): void
    {
        $this->get(route('profile.story', 'panggangan-musim-ini-dapur-malang'))
            ->assertOk()
            ->assertSee('Apa yang Sedang Kami Panggang Musim Ini di Dapur Malang');

        $this->get(route('profile.story', 'artikel-tidak-ada'))
            ->assertNotFound();
    }

    public function test_contact_profile_page_renders_successfully(): void
    {
        $this->get(route('profile.contact'))
            ->assertOk()
            ->assertSee('+62 821-4534-6270')
            ->assertSee('@erles_donut.mlg');
    }
}
