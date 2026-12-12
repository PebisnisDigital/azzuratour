<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
class AzzuraResponseHeaders {
 public function handle(\Illuminate\Http\Request $request,\Closure $next) {
  $response=$next($request);
  $response->headers->set('X-Content-Type-Options','nosniff');
  if(!$response->headers->has('Referrer-Policy'))$response->headers->set('Referrer-Policy','strict-origin-when-cross-origin');
  $response->headers->set('X-Frame-Options','SAMEORIGIN');
  // Public HTML can contain a personalized Duta WhatsApp destination. Never share-cache it.
  if(str_contains(strtolower((string)$response->headers->get('Content-Type')),'text/html'))$response->headers->set('Cache-Control','no-store, private');
  if($request->is('admin','admin/*','duta','duta/*')){$response->headers->set('Cache-Control','no-store, private');$response->headers->set('Referrer-Policy','no-referrer');}
  if(!filter_var(env('AZZURA_INDEX_PUBLIC',false),FILTER_VALIDATE_BOOLEAN)||$request->is('admin','admin/*','duta','duta/*','r/*','konsultasi'))$response->headers->set('X-Robots-Tag','noindex, nofollow');
  return $response;
 }
}
return Application::configure(basePath: dirname(__DIR__))
 ->withRouting(web: __DIR__.'/../routes/web.php', health: '/up')
 ->withMiddleware(function (Middleware $middleware): void {
    $middleware->append(AzzuraResponseHeaders::class);
 })
 ->withExceptions(function (Exceptions $exceptions): void {})
 ->create();
