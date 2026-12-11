<?php

namespace App\Http\Controllers;

use App\Support\ErlesProfileData;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman utama Web Profile Erles Bakery.
     */
    public function home(): View
    {
        return view('profile.home', [
            'site' => ErlesProfileData::siteInfo(),
            'featuredProducts' => ErlesProfileData::featuredProducts(),
            'whyPillars' => ErlesProfileData::whyPillars(),
            'stats' => ErlesProfileData::stats(),
            'testimonials' => ErlesProfileData::testimonials(),
            'stories' => array_values(ErlesProfileData::stories()),
            'faqs' => ErlesProfileData::faqs(),
        ]);
    }

    /**
     * Tampilkan halaman Tentang & Cerita Dapur Erles Bakery.
     */
    public function about(): View
    {
        return view('profile.about', [
            'site' => ErlesProfileData::siteInfo(),
            'stats' => ErlesProfileData::stats(),
            'artisanPillars' => ErlesProfileData::artisanPillars(),
            'whyPillars' => ErlesProfileData::whyPillars(),
        ]);
    }

    /**
     * Tampilkan halaman Katalog Produk (Showcase Profil Tanpa Transaksi Backend).
     */
    public function catalog(): View
    {
        return view('profile.catalog', [
            'site' => ErlesProfileData::siteInfo(),
            'categories' => ErlesProfileData::categories(),
            'products' => ErlesProfileData::catalogProducts(),
        ]);
    }

    /**
     * Tampilkan halaman baca artikel Catatan Dapur Bu Erni Lestari.
     */
    public function story(string $slug): View
    {
        $story = ErlesProfileData::findStory($slug);

        if ($story === null) {
            abort(404);
        }

        return view('profile.story', [
            'site' => ErlesProfileData::siteInfo(),
            'story' => $story,
            'otherStories' => array_values(array_filter(
                ErlesProfileData::stories(),
                fn (array $item): bool => $item['slug'] !== $slug
            )),
        ]);
    }

    /**
     * Tampilkan halaman Kontak, Jam Operasional & Lokasi Dapur Erles Bakery.
     */
    public function contact(): View
    {
        return view('profile.contact', [
            'site' => ErlesProfileData::siteInfo(),
            'faqs' => ErlesProfileData::faqs(),
        ]);
    }
}
