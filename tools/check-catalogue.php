<?php
if (PHP_SAPI !== 'cli') exit;
require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
config(['session.driver'=>'array','cache.default'=>'array']);
function checkPage($path,$code=200) {
    global $kernel;
    $res = $kernel->handle(Illuminate\Http\Request::create($path));
    if ($res->status() !== $code) throw new Exception("$path ".$res->status().' '.$res->exception?->getMessage());
    return $res;
}
function verifySite($ok,$hint) {
    if (!$ok) throw new Exception($hint);
}
$map = simplexml_load_string(checkPage('/sitemap.xml')->getContent());
foreach ($map->url as $row) {
    $path = parse_url((string)$row->loc,PHP_URL_PATH);
    $html = checkPage($path)->getContent();
    verifySite(str_contains($html,'rel="canonical" href="'.$row->loc.'"'),"canonical $path");
    verifySite(substr_count($html,'<h1') === 1,"H1 $path");
    preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s',$html,$matches);
    foreach ($matches[1] as $json) json_decode($json,true,512,JSON_THROW_ON_ERROR);
    if ($path == '/') verifySite(substr_count($html,'Votre Destination')===1,'Formulaire');
    if ($path == '/voyage-organise-malaisie') verifySite(!str_contains($html,'Canada Tour') && !str_contains($html,'Kuala Lampur') && str_contains($html,'Prochaines dates bientôt'),'Malaisie');
}
echo count($map->url)." pages 200\n";
$count = 0;
foreach (App\Catalogue::voyages()->get() as $s) {
    foreach ([$s->id,rawurlencode($s->titre_url)] as $old) {
        if ('/tour/'.$old === $s->chemin()) continue;
        $url = checkPage('/tour/'.$old,301)->headers->get('location');
        verifySite(parse_url($url,PHP_URL_PATH)===$s->chemin(),"redirect $old");
        $count++;
    }
}
echo "$count redirections 301\n";
checkPage('/tour/838',404);
checkPage('/gestion/guides',302);
foreach (['http://olevoyages.ma','https://olevoyages.ma','http://www.olevoyages.ma','https://mail.olevoyages.ma'] as $host) {
    verifySite(checkPage($host.'/tour/498',301)->headers->get('location')==='https://www.olevoyages.ma/voyage-organise-costa-del-sol','domaine');
}
echo "Domaines OK\n";

// Isolate the migration from the project database.
config(['database.connections.guide_test'=>['driver'=>'sqlite','database'=>':memory:','prefix'=>'']]);
DB::setDefaultConnection('guide_test');
$schema=DB::connection('guide_test')->getSchemaBuilder();
Illuminate\Support\Facades\Schema::clearResolvedInstance('db.schema');
verifySite(DB::connection()->getDatabaseName()===':memory:' && Schema::getConnection()->getDatabaseName()===':memory:','SQLite');
DB::statement('create table sejours (id integer primary key, statut text, is_delete integer)');
DB::statement('create table villes (id integer primary key, nom text)');
DB::statement('create table pays (id integer primary key)');
DB::statement('create table categories (id integer primary key)');
$migration = require database_path('migrations/2026_12_16_120000_catalogue_guides.php');
$migration->up();
verifySite(Schema::hasColumn('sejours','acompte'),'acompte');
$user = new App\Models\User();
$user->role='editeur';
Auth::setUser($user);
$controller = new App\Http\Controllers\GuideController();
$data = ['titre'=>'Scandinavie','slug'=>'guide-oslo','contenu'=>"## Oslo\n\n**Guide** <script>alert(0)</script>",'categorie'=>'Destinations','auteur'=>'Test','destination'=>'scandinavie','offres'=>[],'seo'=>'Oslo','description'=>'Visite','alt'=>'Oslo','resume'=>'Visite'];
$guide=App\Guide::create($data+['photo'=>'/images/test.webp']);
verifySite(!App\Guide::publies()->exists(),'brouillon');
verifySite(str_contains($controller->edit($guide->id)->render(),'Brouillon'),'editeur');
$data['slug']='nouveau-guide';
$controller->save(Illuminate\Http\Request::create('/','POST',$data+['action'=>'publier']),$guide->id);
verifySite($controller->show('guide-oslo')->status()===301,'alias');
$page=$controller->show('nouveau-guide')->render();
verifySite(str_contains($page,'<h2>Oslo</h2>') && !str_contains($page,'<script>alert'),'contenu');
$migration->down();
echo "Migration, brouillon, édition, publication, ancien slug et HTML OK\n";
