<?php
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if(env('APP_ENV')!=='testing'||env('DB_DATABASE')!=='azzura_audit')throw new RuntimeException('Isolated test only');
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
function check($ok,$label){if(!$ok)throw new RuntimeException($label);}
check(AzzuraGoogleSeo::validProperty('sc-domain:azzuratour.com'),'domain');
check(AzzuraGoogleSeo::validProperty('https://azzuratour.com/'),'prefix');
check(!AzzuraGoogleSeo::validProperty('javascript:bad'),'bad property');
check(!AzzuraAdminRoles::allows('admin','admin/seo-integrations'),'admin denied');
check(!AzzuraAdminRoles::allows('editor','admin/seo-integrations/callback'),'editor denied');
check(AzzuraAdminRoles::allows('superadmin','admin/seo-integrations'),'superadmin allowed');
$session=$app['session']->driver();$session->start();$session->put('azzura_admin',true);
$session->put('azzura_admin_fingerprint',hash('sha256', (string)env('AZZURA_ADMIN_EMAIL').'|'.(string)env('AZZURA_ADMIN_PASSWORD')));
echo "PASS property validation, role gates\n";
