<?php

/*
 * Export the portfolio as a static site for GitHub Pages.
 *
 *   php scripts/export-static.php
 *
 * Renders every page through Laravel, rewrites links to relative .html files,
 * and copies only the public/ assets the pages reference into docs/.
 * Set FORMSPREE_ENDPOINT in .env (for example https://formspree.io/f/abcdwxyz)
 * so the contact form works online; without it the form falls back to mailto:.
 */

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

$root = dirname(__DIR__);
$out = $root.'/docs';
$public = $root.'/public';

require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$host = 'http://static.export';
$app->instance('request', Request::create($host));
$kernel->bootstrap();

config([
    'app.url' => $host,
    'session.driver' => 'array',
    'portfolio.static' => true,
    'portfolio.formspree' => env('FORMSPREE_ENDPOINT'),
]);

$pages = [
    '/' => 'index.html',
    '/about' => 'about.html',
    '/projects' => 'projects.html',
    '/certificates' => 'certificates.html',
    '/contact' => 'contact.html',
];

// Absolute URLs become relative paths, so the site works under /portfolio/ on GitHub Pages.
$rewrite = function (string $html) use ($host, $pages): string {
    foreach ([$host => '/', str_replace('/', '\/', $host) => '\/'] as $base => $slash) {
        foreach ($pages as $uri => $file) {
            if ($uri === '/') continue;
            $html = preg_replace('#'.preg_quote($base.$uri, '#').'(?=["\'\#?<\s\\\\]|$)#', $file, $html);
        }
        $html = str_replace($base.$slash, '', $html);
        $html = preg_replace('#'.preg_quote($base, '#').'(?=["\'\#?<\s\\\\]|$)#', 'index.html', $html);
    }
    return $html;
};

$deleteDir = function (string $dir) use (&$deleteDir): void {
    if (!is_dir($dir)) return;
    foreach (array_diff(scandir($dir), ['.', '..']) as $item) {
        $path = "$dir/$item";
        is_dir($path) ? $deleteDir($path) : unlink($path);
    }
    rmdir($dir);
};
$deleteDir($out);
mkdir($out, 0777, true);

$allHtml = '';
foreach ($pages as $uri => $file) {
    $response = $kernel->handle(Request::create($host.$uri, 'GET'));
    if ($response->getStatusCode() !== 200) {
        fwrite(STDERR, "Failed to render $uri (HTTP {$response->getStatusCode()})\n");
        exit(1);
    }
    $html = $rewrite($response->getContent());
    if (str_contains($html, 'static.export')) {
        fwrite(STDERR, "Warning: $file still contains an absolute URL.\n");
    }
    file_put_contents("$out/$file", $html);
    $allHtml .= $html;
    echo "Rendered $uri -> docs/$file\n";
}

// Copy referenced assets only. GitHub rejects files over 100 MB.
$maxBytes = 95 * 1024 * 1024;
$alwaysCopy = ['favicon.ico', 'jumpy-game.html', 'robots.txt'];
$skipped = [];
$copied = 0;
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($public, FilesystemIterator::SKIP_DOTS));
foreach ($files as $info) {
    $rel = str_replace('\\', '/', substr($info->getPathname(), strlen($public) + 1));
    if (str_ends_with($rel, '.php') || str_starts_with($rel, 'build/') || $rel === '.htaccess') continue;

    $encoded = implode('/', array_map('rawurlencode', explode('/', $rel)));
    $used = in_array($rel, $alwaysCopy, true)
        || str_contains($allHtml, $rel)
        || str_contains($allHtml, $encoded)
        || str_contains($allHtml, str_replace('/', '\/', $rel));
    if (!$used) continue;

    if ($info->getSize() > $maxBytes) {
        $skipped[] = sprintf('%s (%d MB)', $rel, $info->getSize() / 1048576);
        continue;
    }
    @mkdir(dirname("$out/$rel"), 0777, true);
    copy($info->getPathname(), "$out/$rel");
    $copied++;
}
touch("$out/.nojekyll");

echo "Copied $copied assets.\n";
if (!config('portfolio.formspree')) {
    echo "Note: FORMSPREE_ENDPOINT is not set, so the contact form opens the visitor's email app.\n";
}
foreach ($skipped as $s) {
    echo "Skipped (over GitHub's 100 MB limit): $s\n";
}
