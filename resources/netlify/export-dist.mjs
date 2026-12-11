import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const rootDir = path.resolve(__dirname, '../..');
const publicDir = path.join(rootDir, 'public');
const distDir = path.join(rootDir, 'dist');
const pagesJsonPath = path.join(__dirname, 'pages.json');
const manifestPath = path.join(publicDir, 'build', 'manifest.json');

// 1. Refresh pages.json from Laravel automatically whenever PHP + vendor exist locally
if (fs.existsSync(path.join(rootDir, 'vendor', 'autoload.php'))) {
    try {
        execFileSync('php', ['artisan', 'profile:export-pages'], {
            cwd: rootDir,
            stdio: 'inherit',
        });
    } catch {
        console.log('[netlify-export] PHP runtime unavailable; using committed pages.json snapshot.');
    }
}

if (!fs.existsSync(pagesJsonPath)) {
    throw new Error('Missing resources/netlify/pages.json snapshot.');
}

if (!fs.existsSync(manifestPath)) {
    throw new Error('Missing public/build/manifest.json. Run vite build first.');
}

const pages = JSON.parse(fs.readFileSync(pagesJsonPath, 'utf8'));
const manifest = JSON.parse(fs.readFileSync(manifestPath, 'utf8'));

const appCss = manifest['resources/css/app.css']?.file
    ? `/build/${manifest['resources/css/app.css'].file}`
    : '';
const appJs = manifest['resources/js/app.js']?.file
    ? `/build/${manifest['resources/js/app.js'].file}`
    : '';

let fontsCss = '';
for (const [key, entry] of Object.entries(manifest)) {
    if (key.startsWith('_fonts') && entry?.file) {
        fontsCss = `/build/${entry.file}`;
        break;
    }
}

// 2. Clean and recreate dist/
fs.rmSync(distDir, { recursive: true, force: true });
fs.mkdirSync(distDir, { recursive: true });

// 3. Copy static public assets & Vite build output
fs.cpSync(path.join(publicDir, 'build'), path.join(distDir, 'build'), { recursive: true });

for (const assetName of ['logo.jpg', 'favicon.svg', 'favicon.ico', 'robots.txt']) {
    const src = path.join(publicDir, assetName);
    if (fs.existsSync(src)) {
        fs.copyFileSync(src, path.join(distDir, assetName));
    }
}

// 4. Write static HTML pages with freshly compiled Vite asset hashes
for (const [routeUri, templateHtml] of Object.entries(pages)) {
    const finalHtml = templateHtml
        .replaceAll('__VITE_APP_CSS__', appCss)
        .replaceAll('__VITE_APP_JS__', appJs)
        .replaceAll('__VITE_FONTS_CSS__', fontsCss);

    const relativeDir = routeUri === '/' ? '' : routeUri.replace(/^\/+/, '');
    const outDir = path.join(distDir, relativeDir);
    fs.mkdirSync(outDir, { recursive: true });
    fs.writeFileSync(path.join(outDir, 'index.html'), finalHtml, 'utf8');
}

console.log(`[netlify-export] Static site exported to dist/ (${Object.keys(pages).length} pages).`);
