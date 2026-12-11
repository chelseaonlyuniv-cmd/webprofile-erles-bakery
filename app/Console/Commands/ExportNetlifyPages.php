<?php

namespace App\Console\Commands;

use App\Support\ErlesProfileData;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ExportNetlifyPages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'profile:export-pages';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export static HTML templates of all Erles Bakery profile pages for Netlify builds';

    /**
     * Execute the console command.
     */
    public function handle(Kernel $kernel): int
    {
        $routes = [
            '/',
            '/tentang',
            '/katalog',
            '/kontak',
        ];

        foreach (array_keys(ErlesProfileData::stories()) as $slug) {
            $routes[] = '/cerita/'.$slug;
        }

        $manifestPath = public_path('build/manifest.json');
        if (! File::exists($manifestPath)) {
            $this->error('Vite manifest not found at public/build/manifest.json. Run vite build first.');

            return self::FAILURE;
        }

        /** @var array<string, array{file?: string}> $manifest */
        $manifest = json_decode(File::get($manifestPath), true) ?? [];
        $cssFile = $manifest['resources/css/app.css']['file'] ?? null;
        $jsFile = $manifest['resources/js/app.js']['file'] ?? null;
        $fontsFile = null;

        foreach ($manifest as $key => $entry) {
            if (str_starts_with($key, '_fonts') && isset($entry['file'])) {
                $fontsFile = $entry['file'];
                break;
            }
        }

        $pages = [];

        foreach ($routes as $uri) {
            $request = Request::create($uri, 'GET');
            $response = $kernel->handle($request);

            if ($response->getStatusCode() !== 200) {
                $this->error("Failed to render {$uri} (HTTP {$response->getStatusCode()})");

                return self::FAILURE;
            }

            $html = (string) $response->getContent();
            $kernel->terminate($request, $response);

            $origins = array_unique(array_filter([
                rtrim((string) config('app.url'), '/'),
                $request->getSchemeAndHttpHost(),
                'http://localhost:8000',
                'http://localhost',
                'http://webprofileerles.test',
            ]));

            foreach ($origins as $origin) {
                $html = str_replace($origin.'/', '/', $html);
                $html = str_replace('"'.$origin.'"', '"/"', $html);
                $html = str_replace("'".$origin."'", "'/'", $html);
            }

            if ($cssFile !== null) {
                $html = str_replace('/build/'.$cssFile, '__VITE_APP_CSS__', $html);
            }

            if ($jsFile !== null) {
                $html = str_replace('/build/'.$jsFile, '__VITE_APP_JS__', $html);
            }

            if ($fontsFile !== null) {
                $html = str_replace('/build/'.$fontsFile, '__VITE_FONTS_CSS__', $html);
            }

            $pages[$uri] = $html;
        }

        $targetDir = resource_path('netlify');
        File::ensureDirectoryExists($targetDir);
        File::put(
            $targetDir.'/pages.json',
            json_encode($pages, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );

        $this->info('Exported '.count($pages).' profile pages to resources/netlify/pages.json');

        return self::SUCCESS;
    }
}
