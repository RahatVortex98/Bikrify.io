<?php
namespace App\Providers;
use App\Models\Service;
use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Support\Facades\{Schema,View};
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
class AppServiceProvider extends ServiceProvider {
 public function register(): void {}
 public function boot(): void {
  // One canonical origin in production, whatever host the request arrived on.
  if ($this->app->isProduction()) {
   URL::forceRootUrl(config('app.url'));
   URL::forceScheme(parse_url(config('app.url'), PHP_URL_SCHEME) ?: 'https');
  }
  // `artisan serve` strips env vars; Flock/Herd-style PHP needs these to load extensions such as mbstring.
  ServeCommand::$passthroughVariables[] = 'PHP_INI_SCAN_DIR';
  View::composer(['home','layouts.app','partials.form','about','faq'],function($v){
   $v->with('services',once(fn()=>Schema::hasTable('services')?Service::published()->orderBy('sort')->get():collect()));
  });
 }
}
