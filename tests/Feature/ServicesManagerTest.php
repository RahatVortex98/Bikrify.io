<?php

use App\Models\HomeBuildItem;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['is_admin' => true]);
    $this->actingAs($this->admin);
    $this->servicePayload = [
        'title' => 'Order workflow service',
        'slug' => 'order-workflow-service',
        'tagline' => 'A practical order workflow.',
        'intro' => 'A service introduction.',
        'h1' => 'Plan an order workflow',
        'nav_title' => 'Order workflow',
        'seo_title' => 'Order Workflow | Bikrify',
        'meta_description' => 'Plan an order workflow with clear records and useful steps.',
        'problems' => ['Scattered orders'],
        'solutions' => ['Clear shared records'],
        'capabilities' => [['title' => 'Order records', 'text' => 'Keep order details together.']],
        'steps' => [['title' => 'Discover', 'text' => 'Review the current process.']],
        'faq' => [['question' => 'What does it do?', 'answer' => 'It organizes work.']],
        'article_sections' => [['heading' => 'A section', 'body' => 'A **Markdown** section.']],
        'related_services' => [],
        'pricing_text' => 'Contact us for a fixed quote.',
        'sort' => 3,
        'is_published' => 1,
    ];
});

it('creates a service with all page fields', function () {
    $this->get(route('admin.services.create'))
        ->assertOk()
        ->assertSee('Import from JSON')
        ->assertSee('Long article sections')
        ->assertSee('Meta description (max 155)');

    $this->post(route('admin.services.store'), $this->servicePayload)
        ->assertRedirect(route('admin.services.edit', Service::first()));

    $service = Service::firstOrFail();
    $this->get(route('admin.services.index'))->assertOk()->assertSee($service->slug);
    $this->get(route('admin.services.edit', $service))->assertOk()->assertSee('A **Markdown** section.');

    expect($service->data['h1'])->toBe('Plan an order workflow')
        ->and($service->data['problems'])->toBe(['Scattered orders'])
        ->and($service->data['caps'])->toBe([['Order records', 'Keep order details together.']])
        ->and($service->data['sections'])->toBe([['A section', 'A **Markdown** section.']])
        ->and($service->data['pricing_text'])->toBe('Contact us for a fixed quote.');
});

it('edits a service and preserves unrelated existing data', function () {
    $service = Service::create([
        'title' => 'Old service',
        'slug' => 'old-service',
        'tagline' => 'Old tagline',
        'intro' => 'Old introduction',
        'sort' => 1,
        'is_published' => true,
        'data' => ['custom_legacy_field' => 'keep this'],
    ]);

    $this->put(route('admin.services.update', $service), array_replace($this->servicePayload, [
        'title' => 'Updated order workflow',
        'slug' => 'updated-order-workflow',
    ]))->assertRedirect(route('admin.services.edit', $service));

    expect($service->fresh()->title)->toBe('Updated order workflow')
        ->and($service->fresh()->data['custom_legacy_field'])->toBe('keep this');
});

it('unpublishes services and removes them from public listings', function () {
    $service = Service::create([
        'title' => 'Order Management System for Facebook Sellers',
        'slug' => 'order-management-system-for-facebook-sellers',
        'tagline' => 'Draft tagline',
        'intro' => 'Draft introduction',
        'sort' => 1,
        'is_published' => true,
        'data' => ['nav_title' => 'Orders for Facebook Sellers', 'related_services' => []],
    ]);
    HomeBuildItem::create([
        'title' => 'Order Management System for Facebook Sellers',
        'description' => 'Draft card',
        'url' => '/services/order-management-system-for-facebook-sellers',
        'sort' => 0,
    ]);

    $this->put(route('admin.services.update', $service), array_replace($this->servicePayload, [
        'title' => $service->title,
        'slug' => $service->slug,
        'is_published' => 0,
    ]))->assertRedirect(route('admin.services.edit', $service));

    $this->get(route('home'))
        ->assertDontSee($service->title)
        ->assertDontSee('/services/'.$service->slug);
    $this->get(route('sitemap'))->assertDontSee('/services/'.$service->slug);
});

it('imports and validates a complete JSON service object', function () {
    $related = Service::create([
        'title' => 'Related workflow',
        'slug' => 'related-workflow',
        'tagline' => 'Related tagline',
        'intro' => 'Related intro',
        'sort' => 1,
        'is_published' => true,
        'data' => [],
    ]);
    $import = array_replace($this->servicePayload, [
        'title' => 'Imported workflow',
        'slug' => 'imported-workflow',
        'related_services' => [$related->slug],
        'caps' => [['Imported capability', 'Imported capability text']],
        'sections' => [['Imported section', 'Imported **Markdown**.']],
    ]);
    unset($import['capabilities'], $import['article_sections']);

    $this->post(route('admin.services.store'), ['import_json' => json_encode($import)])
        ->assertRedirect();

    $service = Service::where('slug', 'imported-workflow')->firstOrFail();
    expect($service->data['caps'])->toBe([['Imported capability', 'Imported capability text']])
        ->and($service->data['sections'])->toBe([['Imported section', 'Imported **Markdown**.']])
        ->and($service->data['related_services'])->toBe([$related->id]);
});

it('rejects invalid service JSON imports', function () {
    $this->post(route('admin.services.store'), ['import_json' => '{not json'])
        ->assertSessionHasErrors(['import_json']);

    expect(Service::count())->toBe(0);
});

it('returns 404 for unpublished service pages', function () {
    $this->post(route('admin.services.store'), array_replace($this->servicePayload, [
        'is_published' => 0,
    ]))->assertRedirect();

    $service = Service::where('slug', $this->servicePayload['slug'])->firstOrFail();
    $this->get(route('service', $service))->assertNotFound();
});

it('escapes ordinary service fields and sanitizes Markdown article output', function () {
    $service = Service::create([
        'title' => '<script>alert(1)</script>',
        'slug' => 'escaped-service',
        'tagline' => 'Safe tagline',
        'intro' => 'Safe introduction',
        'sort' => 1,
        'is_published' => true,
        'data' => [
            'h1' => '<script>alert(1)</script>',
            'seo_title' => 'Escaped service | Bikrify',
            'meta_description' => 'An escaped service description.',
            'related_services' => [],
            'sections' => [['Safe section', '**safe text**']],
        ],
    ]);

    $this->get(route('service', $service))
        ->assertOk()
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('<script>', false)
        ->assertSee('<strong>safe text</strong>', false);
});

it('preserves existing service content when seeding is run again', function () {
    $this->seed(DatabaseSeeder::class);

    $service = Service::firstOrFail();
    $data = $service->data;
    $data['h1'] = 'Admin-maintained heading';
    $data['custom_legacy_field'] = 'Keep this value';
    $service->update([
        'title' => 'Admin-maintained service',
        'data' => $data,
    ]);

    $this->seed(DatabaseSeeder::class);

    expect($service->fresh()->title)->toBe('Admin-maintained service')
        ->and($service->fresh()->data['h1'])->toBe('Admin-maintained heading')
        ->and($service->fresh()->data['custom_legacy_field'])->toBe('Keep this value')
        ->and($service->fresh()->data['related_services'])->toHaveCount(2);
});
