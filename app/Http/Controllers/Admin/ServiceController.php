<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::orderBy('sort')->orderBy('id')->paginate(30),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service,
            'otherServices' => Service::published()->orderBy('title')->get(),
        ]);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $service = Service::create($this->serviceData($request));

        return redirect()->route('admin.services.edit', $service)->with('ok', 'Service created.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'otherServices' => Service::published()->whereKeyNot($service->getKey())->orderBy('title')->get(),
        ]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $service->update($this->serviceData($request, $service));

        return redirect()->route('admin.services.edit', $service)->with('ok', 'Service updated.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('ok', 'Service deleted.');
    }

    private function serviceData(ServiceRequest $request, ?Service $service = null): array
    {
        $values = $request->validated();
        unset($values['import_json']);

        $data = array_replace($service?->data ?? [], [
            'h1' => $values['h1'],
            'nav_title' => filled($values['nav_title'] ?? null) ? $values['nav_title'] : null,
            'seo_title' => $values['seo_title'],
            'meta_description' => $values['meta_description'],
            'problems' => array_values($values['problems'] ?? []),
            'solutions' => array_values($values['solutions'] ?? []),
            'caps' => array_map(
                fn (array $row) => [$row['title'], $row['text']],
                $values['capabilities'] ?? []
            ),
            'steps' => array_map(
                fn (array $row) => [$row['title'], $row['text']],
                $values['steps'] ?? []
            ),
            'faq' => array_map(
                fn (array $row) => [$row['question'], $row['answer']],
                $values['faq'] ?? []
            ),
            'sections' => array_map(
                fn (array $row) => [$row['heading'], $row['body']],
                $values['article_sections'] ?? []
            ),
            'related_services' => array_map('intval', $values['related_services'] ?? []),
            'pricing_text' => $values['pricing_text'],
        ]);

        return [
            'title' => $values['title'],
            'slug' => $values['slug'],
            'tagline' => $values['tagline'],
            'intro' => $values['intro'],
            'sort' => $values['sort'],
            'is_published' => $values['is_published'],
            'data' => $data,
        ];
    }
}
