<?php

namespace App\Http\Requests\Admin;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $fields = [];
        $json = $this->input('import_json');

        if (is_string($json) && trim($json) !== '') {
            $decoded = json_decode($json, true);

            if (is_array($decoded) && ! array_is_list($decoded)) {
                $fields = $this->fieldsFromImport($decoded);
            }
        }

        $slug = $this->input('slug');
        if (! is_string($slug) || trim($slug) === '') {
            $slug = $this->input('title', $fields['title'] ?? '');
        }

        $this->merge(array_replace($fields, $this->all(), [
            'slug' => is_string($slug) ? Str::slug($slug) : '',
        ]));
    }

    public function rules(): array
    {
        $service = $this->route('service');
        $serviceId = $service instanceof Service ? $service->getKey() : null;

        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:180', Rule::unique('services', 'slug')->ignore($serviceId)],
            'tagline' => ['required', 'string', 'max:500'],
            'intro' => ['required', 'string', 'max:10000'],
            'h1' => ['required', 'string', 'max:160'],
            'nav_title' => ['nullable', 'string', 'max:120'],
            'seo_title' => ['required', 'string', 'max:60'],
            'meta_description' => ['required', 'string', 'max:155'],
            'problems' => ['nullable', 'array', 'max:100'],
            'problems.*' => ['required', 'string', 'max:1000'],
            'solutions' => ['nullable', 'array', 'max:100'],
            'solutions.*' => ['required', 'string', 'max:1000'],
            'capabilities' => ['nullable', 'array', 'max:100'],
            'capabilities.*.title' => ['required', 'string', 'max:180'],
            'capabilities.*.text' => ['required', 'string', 'max:2000'],
            'steps' => ['nullable', 'array', 'max:100'],
            'steps.*.title' => ['required', 'string', 'max:180'],
            'steps.*.text' => ['required', 'string', 'max:2000'],
            'faq' => ['nullable', 'array', 'max:100'],
            'faq.*.question' => ['required', 'string', 'max:500'],
            'faq.*.answer' => ['required', 'string', 'max:5000'],
            'article_sections' => ['nullable', 'array', 'max:100'],
            'article_sections.*.heading' => ['required', 'string', 'max:180'],
            'article_sections.*.body' => ['required', 'string', 'max:20000'],
            'related_services' => ['nullable', 'array', 'max:100'],
            'related_services.*' => [
                'integer',
                Rule::notIn(array_filter([$serviceId])),
                Rule::exists('services', 'id')->where(fn ($query) => $query->where('is_published', true)),
            ],
            'pricing_text' => ['required', 'string', 'max:2000'],
            'sort' => ['required', 'integer', 'min:0', 'max:255'],
            'is_published' => ['required', 'boolean'],
            'import_json' => ['nullable', 'string', 'max:250000', 'json'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $json = $this->input('import_json');
            if (is_string($json) && trim($json) !== '') {
                try {
                    $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
                } catch (\JsonException) {
                    return;
                }

                if (! is_array($decoded) || array_is_list($decoded)) {
                    $validator->errors()->add('import_json', 'The imported JSON must be an object containing service fields.');
                }
            }
        });
    }

    private function fieldsFromImport(array $import): array
    {
        $fields = is_array($import['data'] ?? null) ? $import['data'] : [];
        $fields = array_replace($fields, $import);

        $fields['seo_title'] = $fields['seo_title'] ?? $fields['meta_title'] ?? null;
        $fields['capabilities'] = $this->normalizeRows(
            $fields['capabilities'] ?? $fields['caps'] ?? [],
            ['title', 'text']
        );
        $fields['steps'] = $this->normalizeRows($fields['steps'] ?? [], ['title', 'text']);
        $fields['faq'] = $this->normalizeRows($fields['faq'] ?? [], ['question', 'answer']);
        $fields['article_sections'] = $this->normalizeRows(
            $fields['article_sections'] ?? $fields['sections'] ?? [],
            ['heading', 'body']
        );
        $fields['related_services'] = $fields['related_services'] ?? [];
        if (is_array($fields['related_services'])) {
            $slugs = array_values(array_filter(
                $fields['related_services'],
                fn ($value) => is_string($value) && ! ctype_digit($value)
            ));
            $resolvedSlugs = Service::published()->whereIn('slug', $slugs)->pluck('id', 'slug');
            $fields['related_services'] = array_map(
                fn ($value) => is_string($value) && isset($resolvedSlugs[$value]) ? $resolvedSlugs[$value] : $value,
                $fields['related_services']
            );
        }
        $fields['is_published'] = $fields['is_published'] ?? $fields['published'] ?? 1;
        $fields['nav_title'] = $fields['nav_title'] ?? '';
        $fields['pricing_text'] = $fields['pricing_text']
            ?? 'Pricing depends on modules, users, and branches. We give a fixed quote after a short discovery call.';

        return $fields;
    }

    private function normalizeRows(mixed $rows, array $keys): mixed
    {
        if (! is_array($rows)) {
            return $rows;
        }

        return array_map(function ($row) use ($keys) {
            if (! is_array($row) || ! array_is_list($row)) {
                return $row;
            }

            return array_combine($keys, array_slice(array_pad($row, count($keys), ''), 0, count($keys)));
        }, $rows);
    }
}
