<?php
if (PHP_SAPI !== 'cli') exit;
// php -d extension=gd tools/catalogue-images.php
require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!function_exists('imagewebp')) exit("Activez GD avec WebP.\n");
$dir = public_path('images/catalogue');
if (!is_dir($dir)) mkdir($dir,0755,true);
function variants($source,$slug,$sizes) {
    global $dir;
    if (!is_file($source)) {
        echo "Absent : $slug\n";
        return;
    }
    $image = imagecreatefromstring(file_get_contents($source));
    if (!$image) return;
    foreach ($sizes as $width) {
        $out = imagescale($image, min($width,imagesx($image)));
        imagewebp($out,"$dir/$slug-$width.webp",82);
    }
}
variants(public_path('assets/images/banners/7.png'),'voyages-europe',[960,1600]);
variants(public_path('assets/images/banners/mobil7.png'),'europe-mobile',[640]);
foreach (App\Catalogue::voyages()->get() as $s) {
    if ($slug = config('voyages.urls.'.$s->id)) {
        variants(public_path('images/'.$s->bannerimage),$slug,[480,960]);
    }
}
