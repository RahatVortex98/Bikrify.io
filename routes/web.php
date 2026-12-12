<?php
use App\Http\Controllers\SiteController as S;
use App\Http\Controllers\BlogController as B;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\HomeBuildItemController as AdminHomeBuildItemController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\EnsureAdmin;

Route::get('/admin/login', [AuthController::class, 'create'])->middleware('guest')->name('login');
Route::post('/admin/login', [AuthController::class, 'store'])->middleware(['guest', 'throttle:5,1'])->name('admin.login.store');
Route::get('/admin/invitation/{token}', [App\Http\Controllers\Admin\InvitationController::class, 'show'])->middleware('throttle:20,1')->name('invitation.show');
Route::post('/admin/invitation/{token}', [App\Http\Controllers\Admin\InvitationController::class, 'accept'])->middleware('throttle:5,1')->name('invitation.accept');
Route::middleware(['auth', 'auth.session', EnsureAdmin::class])->prefix('admin')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', App\Http\Controllers\Admin\DashboardController::class)->name('admin.dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('admin.logout');
    Route::post('/invitations', [App\Http\Controllers\Admin\InvitationController::class, 'store'])->middleware('throttle:10,1')->name('admin.invitations.store');
    Route::post('/invitations/{invitation}/resend', [App\Http\Controllers\Admin\InvitationController::class, 'resend'])->middleware('throttle:10,1')->name('admin.invitations.resend');
    Route::delete('/invitations/{invitation}', [App\Http\Controllers\Admin\InvitationController::class, 'destroy'])->name('admin.invitations.destroy');
    Route::resource('users', UserController::class)->except(['show', 'destroy'])->names('admin.users');
});
Route::get('/',[S::class,'home'])->name('home');
// The homepage used to live here. "/" once redirected to it permanently, so browsers that cached that
// must drop it, or the two redirects would bounce back and forth.
Route::get('/e-commerce-software-company-bangladesh', fn () => redirect()->route('home', request()->query(), 301)->header('Clear-Site-Data', '"cache"'));
Route::redirect('/services/online-store-order-system','/services/order-management-system-for-facebook-sellers',301);
Route::redirect('/services/pos-inventory-system','/services/pos-software-bangladesh',301);
Route::redirect('/services/custom-erp-automation','/services/custom-erp-software-bangladesh',301);
Route::get('/services/{service:slug}',[S::class,'service'])->name('service');
Route::post('/demo',[S::class,'demo'])->middleware('throttle:5,1')->name('demo');
Route::get('/sitemap.xml',[S::class,'sitemap'])->name('sitemap');
Route::get('/blog',[B::class,'index'])->name('blog.index');
Route::get('/blog/category/{category:slug}',[B::class,'category'])->name('blog.category');
Route::get('/blog/tag/{tag:slug}',[B::class,'tag'])->name('blog.tag');
Route::get('/blog/{post:slug}',[B::class,'show'])->name('blog.show');
Route::view('/about','about')->name('about');
Route::view('/faq','faq')->name('faq');
Route::view('/contact','contact')->name('contact');
Route::get('/robots.txt',[S::class,'robots'])->name('robots');
Route::middleware(['auth', 'auth.session', EnsureAdmin::class])->prefix('admin')->group(function(){
    Route::get('/leads',[S::class,'leads'])->name('leads');
    Route::patch('/leads/{lead}',[S::class,'mark'])->name('leads.mark');
    Route::get('/blog/posts',[AdminPostController::class,'index'])->name('admin.blog.index');
    Route::get('/blog/posts/create',[AdminPostController::class,'create'])->name('admin.blog.create');
    Route::post('/blog/posts',[AdminPostController::class,'store'])->name('admin.blog.store');
    Route::get('/blog/posts/{post}/edit',[AdminPostController::class,'edit'])->name('admin.blog.edit');
    Route::put('/blog/posts/{post}',[AdminPostController::class,'update'])->name('admin.blog.update');
    Route::patch('/blog/posts/{post}/toggle',[AdminPostController::class,'toggle'])->name('admin.blog.toggle');
    Route::delete('/blog/posts/{post}',[AdminPostController::class,'destroy'])->name('admin.blog.destroy');
    Route::get('/services',[AdminServiceController::class,'index'])->name('admin.services.index');
    Route::get('/services/create',[AdminServiceController::class,'create'])->name('admin.services.create');
    Route::post('/services',[AdminServiceController::class,'store'])->name('admin.services.store');
    Route::get('/services/{service}/edit',[AdminServiceController::class,'edit'])->name('admin.services.edit');
    Route::put('/services/{service}',[AdminServiceController::class,'update'])->name('admin.services.update');
    Route::delete('/services/{service}',[AdminServiceController::class,'destroy'])->name('admin.services.destroy');
    Route::get('/homepage/what-we-build',[AdminHomeBuildItemController::class,'index'])->name('admin.home-build.index');
    Route::get('/homepage/what-we-build/create',[AdminHomeBuildItemController::class,'create'])->name('admin.home-build.create');
    Route::post('/homepage/what-we-build',[AdminHomeBuildItemController::class,'store'])->name('admin.home-build.store');
    Route::get('/homepage/what-we-build/{homeBuildItem}/edit',[AdminHomeBuildItemController::class,'edit'])->name('admin.home-build.edit');
    Route::put('/homepage/what-we-build/{homeBuildItem}',[AdminHomeBuildItemController::class,'update'])->name('admin.home-build.update');
    Route::delete('/homepage/what-we-build/{homeBuildItem}',[AdminHomeBuildItemController::class,'destroy'])->name('admin.home-build.destroy');
});
use App\Http\Controllers\CrmController as C;
Route::post('/subscribe',[C::class,'subscribe'])->middleware('throttle:5,1');
Route::get('/api/license/{key}',[C::class,'license'])->middleware('throttle:120,1');
Route::get('/security',fn()=>view('page',['t'=>'Security Center','b'=>'Sensitive customer data such as ID numbers is encrypted at rest. Admin access is password-protected, form submissions are rate-limited, and we recommend regular backups for every system we build.']));
Route::get('/case-studies',fn()=>view('page',['t'=>'Case Studies','b'=>'We are documenting our first projects. Check back soon, or message us to see a live demo.','noindex'=>true]));
Route::get('/status',function(){ try{ \Illuminate\Support\Facades\DB::select('select 1'); $ok=true; }catch(\Throwable $e){ $ok=false; } return view('page',['noindex'=>true,'t'=>'System Status','b'=>($ok?'Website and database: operational.':'Database check failed.').' Checked '.now()->format('d M Y, h:i A').'.']); });
Route::get('/policies', fn () => view('policies'));
Route::middleware(['auth', 'auth.session', EnsureAdmin::class])->prefix('admin')->group(function(){
    Route::get('/prospects',[C::class,'prospects']);
    Route::post('/prospects/import',[C::class,'import']);
    Route::patch('/prospects/{prospect}',[C::class,'stage']);
    Route::get('/customers',[C::class,'customers']);
    Route::get('/customers/new',[C::class,'create']);
    Route::post('/customers',[C::class,'store']);
    Route::post('/customers/{customer}/pay',[C::class,'pay']);
    Route::patch('/customers/{customer}/toggle',[C::class,'toggle']);
    Route::get('/customers/{customer}/photo',[C::class,'photo']);  
});

// Laravel picks resources/views/errors/{status} by itself. This only lets you look at them outside production.
if (! app()->isProduction()) {
    Route::get('/errors/{code}', fn (int $code) => abort($code))->whereIn('code', ['401', '402', '403', '404', '405', '419', '429', '500', '502', '503']);
}
