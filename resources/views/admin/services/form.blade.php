@extends('layouts.admin')
@php
 $data = $service->data ?? [];
 $problems = old('problems', $data['problems'] ?? []);
 $solutions = old('solutions', $data['solutions'] ?? []);
 $capabilities = old('capabilities', array_map(fn ($row) => ['title' => $row[0] ?? '', 'text' => $row[1] ?? ''], $data['caps'] ?? []));
 $steps = old('steps', array_map(fn ($row) => ['title' => $row[0] ?? '', 'text' => $row[1] ?? ''], $data['steps'] ?? []));
 $faq = old('faq', array_map(fn ($row) => ['question' => $row[0] ?? '', 'answer' => $row[1] ?? ''], $data['faq'] ?? []));
 $articleSections = old('article_sections', array_map(fn ($row) => ['heading' => $row[0] ?? '', 'body' => $row[1] ?? ''], $data['sections'] ?? []));
 $selectedRelated = old('related_services', $data['related_services'] ?? []);
@endphp
@section('title',$service->exists ? 'Edit service' : 'Create service')
@section('content')
<div class="mx-auto max-w-4xl px-5 py-10">
 <a href="{{ route('admin.services.index') }}" class="text-sm text-brand underline">Back to services</a>
 <h1 class="mt-4 text-3xl font-semibold text-brand">{{ $service->exists ? 'Edit service' : 'Create service' }}</h1>
 @if(session('ok'))<p role="status" class="mt-4 rounded-xl bg-green-50 p-3 text-sm text-green-800">{{ session('ok') }}</p>@endif
 @if($errors->any())<div role="alert" class="mt-4 rounded-xl bg-red-50 p-4 text-sm text-red-800"><p class="font-medium">Please correct the following:</p><ul class="mt-2 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

 @unless($service->exists)
  <section class="mt-6 rounded-2xl border border-slate-200 p-5" aria-labelledby="json-import-heading">
   <h2 id="json-import-heading" class="text-lg font-medium text-brand">Import from JSON</h2>
   <p class="mt-1 text-sm">Paste a service object. Both the flat fields and the existing <code>data</code> object format are supported.</p>
   <textarea id="import-json" name="import_json" form="service-form" rows="8" class="mt-3 w-full rounded-xl border border-slate-300 px-4 py-3 font-mono text-sm text-ink" placeholder='{"title":"Service title","slug":"service-title","tagline":"Short tagline","intro":"Introduction","h1":"Page heading","nav_title":"Navigation label","seo_title":"Meta title","meta_description":"Meta description","problems":["Problem"],"solutions":["Solution"],"capabilities":[{"title":"Capability","text":"Description"}],"steps":[{"title":"Step","text":"Description"}],"faq":[{"question":"Question?","answer":"Answer"}],"article_sections":[{"heading":"Section","body":"Markdown body"}],"pricing_text":"Pricing details","sort":0,"is_published":true,"related_services":[]}' >{{ old('import_json') }}</textarea>
   <div class="mt-3 flex flex-wrap items-center gap-3">
    <button id="import-service" type="button" class="rounded-full border border-brand px-5 py-2 text-sm font-medium text-brand">Validate and fill form</button>
    <p id="import-feedback" aria-live="polite" class="text-sm"></p>
   </div>
  </section>
 @endunless

 <form id="service-form" method="post" action="{{ $service->exists ? route('admin.services.update',$service) : route('admin.services.store') }}" class="mt-6 grid gap-6">
  @csrf
  @if($service->exists) @method('PUT') @endif
  <section class="grid gap-5 rounded-2xl border border-slate-200 p-5">
   <h2 class="text-lg font-medium text-brand">Page details</h2>
   <label class="grid gap-1 text-sm font-medium text-brand">Title
    <input id="service-title" name="title" value="{{ old('title',$service->title) }}" required maxlength="160" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">
   </label>
   <label class="grid gap-1 text-sm font-medium text-brand">Slug
    <input id="service-slug" name="slug" value="{{ old('slug',$service->slug) }}" required maxlength="180" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">
   </label>
   <label class="grid gap-1 text-sm font-medium text-brand">Navigation title
    <input name="nav_title" value="{{ old('nav_title',$data['nav_title'] ?? '') }}" maxlength="120" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">
   </label>
   <label class="grid gap-1 text-sm font-medium text-brand">Page H1
    <input name="h1" value="{{ old('h1',$data['h1'] ?? $service->title) }}" required maxlength="160" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">
   </label>
   <label class="grid gap-1 text-sm font-medium text-brand">Tagline
    <input name="tagline" value="{{ old('tagline',$service->tagline) }}" required maxlength="500" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">
   </label>
   <label class="grid gap-1 text-sm font-medium text-brand">Introduction
    <textarea name="intro" required maxlength="10000" rows="5" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">{{ old('intro',$service->intro) }}</textarea>
   </label>
   <label class="grid gap-1 text-sm font-medium text-brand">Meta title (max 60)
    <input name="seo_title" data-counter="seo-title-count" value="{{ old('seo_title',$data['seo_title'] ?? '') }}" required maxlength="60" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">
    <span class="font-normal text-slate-600"><span id="seo-title-count">0</span>/60</span>
   </label>
   <label class="grid gap-1 text-sm font-medium text-brand">Meta description (max 155)
    <textarea name="meta_description" data-counter="meta-description-count" required maxlength="155" rows="3" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">{{ old('meta_description',$data['meta_description'] ?? '') }}</textarea>
    <span class="font-normal text-slate-600"><span id="meta-description-count">0</span>/155</span>
   </label>
   <label class="grid gap-1 text-sm font-medium text-brand">Sort order
    <input type="number" name="sort" min="0" max="255" value="{{ old('sort',$service->sort ?? 0) }}" required class="w-40 rounded-xl border border-slate-300 px-4 py-3 text-ink">
   </label>
   <label class="flex items-center gap-3 text-sm font-medium text-brand">
    <input type="hidden" name="is_published" value="0">
    <input type="checkbox" name="is_published" value="1" @checked((bool) old('is_published',$service->exists ? $service->is_published : true)) class="h-4 w-4 rounded border-slate-300 text-brand">
    Published (draft services are not publicly visible)
   </label>
  </section>

  <section class="grid gap-4 rounded-2xl border border-slate-200 p-5">
   <div><h2 class="text-lg font-medium text-brand">Problems</h2><p class="text-sm">Items shown under “Problems we remove”.</p></div>
   <div data-list="problems" class="grid gap-3">
    @foreach($problems as $i => $problem)
     <div data-row class="flex gap-2"><input name="problems[{{ $i }}]" value="{{ $problem }}" maxlength="1000" class="min-w-0 flex-1 rounded-xl border border-slate-300 px-4 py-3 text-ink"><button type="button" data-remove class="rounded-full border border-slate-300 px-4 text-sm">Remove</button></div>
    @endforeach
   </div>
   <button type="button" data-add="problems" class="w-fit rounded-full border border-brand px-4 py-2 text-sm text-brand">Add problem</button>
   <template data-template="problems"><div data-row class="flex gap-2"><input name="problems[__INDEX__]" maxlength="1000" class="min-w-0 flex-1 rounded-xl border border-slate-300 px-4 py-3 text-ink"><button type="button" data-remove class="rounded-full border border-slate-300 px-4 text-sm">Remove</button></div></template>
  </section>

  <section class="grid gap-4 rounded-2xl border border-slate-200 p-5">
   <div><h2 class="text-lg font-medium text-brand">Solutions</h2><p class="text-sm">Items shown under “What you get instead”.</p></div>
   <div data-list="solutions" class="grid gap-3">
    @foreach($solutions as $i => $solution)
     <div data-row class="flex gap-2"><input name="solutions[{{ $i }}]" value="{{ $solution }}" maxlength="1000" class="min-w-0 flex-1 rounded-xl border border-slate-300 px-4 py-3 text-ink"><button type="button" data-remove class="rounded-full border border-slate-300 px-4 text-sm">Remove</button></div>
    @endforeach
   </div>
   <button type="button" data-add="solutions" class="w-fit rounded-full border border-brand px-4 py-2 text-sm text-brand">Add solution</button>
   <template data-template="solutions"><div data-row class="flex gap-2"><input name="solutions[__INDEX__]" maxlength="1000" class="min-w-0 flex-1 rounded-xl border border-slate-300 px-4 py-3 text-ink"><button type="button" data-remove class="rounded-full border border-slate-300 px-4 text-sm">Remove</button></div></template>
  </section>

  <section class="grid gap-4 rounded-2xl border border-slate-200 p-5">
   <div><h2 class="text-lg font-medium text-brand">Capabilities</h2></div>
   <div data-list="capabilities" class="grid gap-4">
    @foreach($capabilities as $i => $row)
     <div data-row class="grid gap-3 rounded-xl bg-mist p-4">
      <input name="capabilities[{{ $i }}][title]" value="{{ $row['title'] ?? '' }}" placeholder="Title" maxlength="180" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">
      <textarea name="capabilities[{{ $i }}][text]" placeholder="Description" maxlength="2000" rows="2" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">{{ $row['text'] ?? '' }}</textarea>
      <button type="button" data-remove class="w-fit rounded-full border border-slate-300 px-4 py-2 text-sm">Remove capability</button>
     </div>
    @endforeach
   </div>
   <button type="button" data-add="capabilities" class="w-fit rounded-full border border-brand px-4 py-2 text-sm text-brand">Add capability</button>
   <template data-template="capabilities"><div data-row class="grid gap-3 rounded-xl bg-mist p-4"><input name="capabilities[__INDEX__][title]" placeholder="Title" maxlength="180" class="rounded-xl border border-slate-300 px-4 py-3 text-ink"><textarea name="capabilities[__INDEX__][text]" placeholder="Description" maxlength="2000" rows="2" class="rounded-xl border border-slate-300 px-4 py-3 text-ink"></textarea><button type="button" data-remove class="w-fit rounded-full border border-slate-300 px-4 py-2 text-sm">Remove capability</button></div></template>
  </section>

  <section class="grid gap-4 rounded-2xl border border-slate-200 p-5">
   <div><h2 class="text-lg font-medium text-brand">Rollout steps</h2></div>
   <div data-list="steps" class="grid gap-4">
    @foreach($steps as $i => $row)
     <div data-row class="grid gap-3 rounded-xl bg-mist p-4">
      <input name="steps[{{ $i }}][title]" value="{{ $row['title'] ?? '' }}" placeholder="Title" maxlength="180" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">
      <textarea name="steps[{{ $i }}][text]" placeholder="Description" maxlength="2000" rows="2" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">{{ $row['text'] ?? '' }}</textarea>
      <button type="button" data-remove class="w-fit rounded-full border border-slate-300 px-4 py-2 text-sm">Remove step</button>
     </div>
    @endforeach
   </div>
   <button type="button" data-add="steps" class="w-fit rounded-full border border-brand px-4 py-2 text-sm text-brand">Add step</button>
   <template data-template="steps"><div data-row class="grid gap-3 rounded-xl bg-mist p-4"><input name="steps[__INDEX__][title]" placeholder="Title" maxlength="180" class="rounded-xl border border-slate-300 px-4 py-3 text-ink"><textarea name="steps[__INDEX__][text]" placeholder="Description" maxlength="2000" rows="2" class="rounded-xl border border-slate-300 px-4 py-3 text-ink"></textarea><button type="button" data-remove class="w-fit rounded-full border border-slate-300 px-4 py-2 text-sm">Remove step</button></div></template>
  </section>

  <section class="grid gap-4 rounded-2xl border border-slate-200 p-5">
   <div><h2 class="text-lg font-medium text-brand">FAQ</h2></div>
   <div data-list="faq" class="grid gap-4">
    @foreach($faq as $i => $row)
     <div data-row class="grid gap-3 rounded-xl bg-mist p-4">
      <input name="faq[{{ $i }}][question]" value="{{ $row['question'] ?? '' }}" placeholder="Question" maxlength="500" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">
      <textarea name="faq[{{ $i }}][answer]" placeholder="Answer" maxlength="5000" rows="3" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">{{ $row['answer'] ?? '' }}</textarea>
      <button type="button" data-remove class="w-fit rounded-full border border-slate-300 px-4 py-2 text-sm">Remove question</button>
     </div>
    @endforeach
   </div>
   <button type="button" data-add="faq" class="w-fit rounded-full border border-brand px-4 py-2 text-sm text-brand">Add FAQ</button>
   <template data-template="faq"><div data-row class="grid gap-3 rounded-xl bg-mist p-4"><input name="faq[__INDEX__][question]" placeholder="Question" maxlength="500" class="rounded-xl border border-slate-300 px-4 py-3 text-ink"><textarea name="faq[__INDEX__][answer]" placeholder="Answer" maxlength="5000" rows="3" class="rounded-xl border border-slate-300 px-4 py-3 text-ink"></textarea><button type="button" data-remove class="w-fit rounded-full border border-slate-300 px-4 py-2 text-sm">Remove question</button></div></template>
  </section>

  <section class="grid gap-4 rounded-2xl border border-slate-200 p-5">
   <div><h2 class="text-lg font-medium text-brand">Long article sections</h2><p class="text-sm">Section bodies support Markdown.</p></div>
   <div data-list="article_sections" class="grid gap-4">
    @foreach($articleSections as $i => $row)
     <div data-row class="grid gap-3 rounded-xl bg-mist p-4">
      <input name="article_sections[{{ $i }}][heading]" value="{{ $row['heading'] ?? '' }}" placeholder="Heading" maxlength="180" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">
      <textarea name="article_sections[{{ $i }}][body]" placeholder="Markdown body" maxlength="20000" rows="8" class="rounded-xl border border-slate-300 px-4 py-3 font-mono text-sm text-ink">{{ $row['body'] ?? '' }}</textarea>
      <button type="button" data-remove class="w-fit rounded-full border border-slate-300 px-4 py-2 text-sm">Remove section</button>
     </div>
    @endforeach
   </div>
   <button type="button" data-add="article_sections" class="w-fit rounded-full border border-brand px-4 py-2 text-sm text-brand">Add article section</button>
   <template data-template="article_sections"><div data-row class="grid gap-3 rounded-xl bg-mist p-4"><input name="article_sections[__INDEX__][heading]" placeholder="Heading" maxlength="180" class="rounded-xl border border-slate-300 px-4 py-3 text-ink"><textarea name="article_sections[__INDEX__][body]" placeholder="Markdown body" maxlength="20000" rows="8" class="rounded-xl border border-slate-300 px-4 py-3 font-mono text-sm text-ink"></textarea><button type="button" data-remove class="w-fit rounded-full border border-slate-300 px-4 py-2 text-sm">Remove section</button></div></template>
  </section>

  <section class="grid gap-5 rounded-2xl border border-slate-200 p-5">
   <h2 class="text-lg font-medium text-brand">Related services and pricing</h2>
   <label class="grid gap-1 text-sm font-medium text-brand">Related services
    <select name="related_services[]" multiple size="6" class="rounded-xl border border-slate-300 px-4 py-3 font-normal text-ink">
     @foreach($otherServices as $other)
      <option value="{{ $other->id }}" data-slug="{{ $other->slug }}" @selected(in_array($other->id, array_map('intval',(array) $selectedRelated), true))>{{ $other->title }}</option>
     @endforeach
    </select>
    <span class="font-normal text-slate-600">Use Ctrl or Command to select multiple services. Draft services are not shown publicly.</span>
   </label>
   <label class="grid gap-1 text-sm font-medium text-brand">Pricing text
    <textarea name="pricing_text" required maxlength="2000" rows="3" class="rounded-xl border border-slate-300 px-4 py-3 text-ink">{{ old('pricing_text',$data['pricing_text'] ?? 'Pricing depends on modules, users, and branches. We give a fixed quote after a short discovery call.') }}</textarea>
   </label>
  </section>

  <div class="flex flex-wrap gap-3">
   <button class="rounded-full bg-spark px-6 py-3 font-medium text-white">{{ $service->exists ? 'Save changes' : 'Create service' }}</button>
   <a href="{{ route('admin.services.index') }}" class="rounded-full border border-slate-300 px-6 py-3 font-medium text-brand">Cancel</a>
  </div>
 </form>
</div>
<script>
(() => {
 const form = document.getElementById('service-form');
 const slug = document.getElementById('service-slug');
 const title = document.getElementById('service-title');
 let slugManuallyEdited = Boolean(slug.value);

 const slugify = value => value.toLowerCase().trim().normalize('NFKD')
  .replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
 title.addEventListener('input', () => {
  if (!slugManuallyEdited) slug.value = slugify(title.value);
 });
 slug.addEventListener('input', () => { slugManuallyEdited = slug.value.length > 0; });

 const updateCounters = () => document.querySelectorAll('[data-counter]').forEach(input => {
  document.getElementById(input.dataset.counter).textContent = input.value.length;
 });
 document.querySelectorAll('[data-counter]').forEach(input => input.addEventListener('input', updateCounters));
 updateCounters();

 const addRow = (name, values = {}) => {
  const list = form.querySelector(`[data-list="${name}"]`);
  const template = form.querySelector(`template[data-template="${name}"]`);
  const index = list.children.length ? Math.max(...Array.from(list.querySelectorAll('[data-row]')).map(row => {
   const match = row.querySelector('[name]')?.name.match(/\[(\d+)\]/);
   return match ? Number(match[1]) : -1;
  })) + 1 : 0;
  const row = template.content.cloneNode(true);
  row.querySelectorAll('[name]').forEach(input => {
   input.name = input.name.replaceAll('__INDEX__', String(index));
   const key = input.name.match(/\]\[(\w+)\]$/)?.[1];
   if (key && Object.hasOwn(values, key)) input.value = values[key];
   if (!key && Object.hasOwn(values, 'value')) input.value = values.value;
  });
  list.append(row);
 };

 document.querySelectorAll('[data-add]').forEach(button => button.addEventListener('click', () => addRow(button.dataset.add)));
 form.addEventListener('click', event => {
  if (event.target.closest('[data-remove]')) event.target.closest('[data-row]').remove();
 });

 const importButton = document.getElementById('import-service');
 if (importButton) {
  const feedback = document.getElementById('import-feedback');
  const importField = document.getElementById('import-json');
  const isObject = value => value !== null && typeof value === 'object' && !Array.isArray(value);
  const normalizeRows = (rows, keys) => {
   if (!Array.isArray(rows)) throw new Error(`${keys[0]} must be a JSON array.`);
   return rows.map(row => {
    if (Array.isArray(row)) return Object.fromEntries(keys.map((key, index) => [key, row[index] ?? '']));
    if (isObject(row)) return row;
    throw new Error(`Each ${keys[0]} row must be an object or array.`);
   });
  };
  importButton.addEventListener('click', () => {
   try {
    const root = JSON.parse(importField.value);
    if (!isObject(root)) throw new Error('The JSON must be a service object.');
    const source = isObject(root.data) ? { ...root.data, ...root } : root;
    const required = ['title', 'tagline', 'intro', 'meta_description'];
    for (const key of required) {
     if (typeof source[key] !== 'string' || source[key].trim() === '') throw new Error(`"${key}" must be a non-empty string.`);
    }
    const seoTitle = source.seo_title ?? source.meta_title;
    if (typeof seoTitle !== 'string' || seoTitle.trim() === '' || seoTitle.length > 60) throw new Error('"seo_title" must be non-empty text of at most 60 characters.');
    if (source.meta_description.length > 155) throw new Error('"meta_description" must be at most 155 characters.');
    for (const key of ['slug', 'h1', 'nav_title', 'pricing_text']) {
     if (source[key] != null && typeof source[key] !== 'string') throw new Error(`"${key}" must be a string.`);
    }
    const fields = {
     title: source.title,
     slug: source.slug ?? slugify(source.title),
     tagline: source.tagline,
     intro: source.intro,
     h1: source.h1 ?? source.title,
     nav_title: source.nav_title ?? '',
     seo_title: seoTitle,
     meta_description: source.meta_description,
     pricing_text: source.pricing_text ?? 'Pricing depends on modules, users, and branches. We give a fixed quote after a short discovery call.',
     sort: source.sort ?? 0
    };
    const rows = {
     problems: source.problems ?? [],
     solutions: source.solutions ?? [],
     capabilities: source.capabilities ?? source.caps ?? [],
     steps: source.steps ?? [],
     faq: source.faq ?? [],
     article_sections: source.article_sections ?? source.sections ?? []
    };
    const relatedServices = source.related_services ?? [];
    if (!Array.isArray(relatedServices) || relatedServices.some(value => typeof value !== 'string' && typeof value !== 'number')) {
     throw new Error('"related_services" must be an array of service IDs or slugs.');
    }
    if (source.sort != null && (typeof source.sort !== 'number' || !Number.isInteger(source.sort) || source.sort < 0 || source.sort > 255)) {
     throw new Error('"sort" must be an integer from 0 to 255.');
    }
    const publishedValue = source.is_published ?? source.published;
    if (publishedValue != null && ![true, false, 0, 1].includes(publishedValue)) {
     throw new Error('"is_published" must be a boolean.');
    }
    rows.capabilities = normalizeRows(rows.capabilities, ['title', 'text']);
    rows.steps = normalizeRows(rows.steps, ['title', 'text']);
    rows.faq = normalizeRows(rows.faq, ['question', 'answer']);
    rows.article_sections = normalizeRows(rows.article_sections, ['heading', 'body']);
    for (const key of ['problems', 'solutions']) {
     if (!Array.isArray(rows[key]) || rows[key].some(item => typeof item !== 'string' || item.trim() === '')) throw new Error(`"${key}" must be an array of non-empty strings.`);
    }
    for (const [name, keys] of Object.entries({
     capabilities: ['title', 'text'],
     steps: ['title', 'text'],
     faq: ['question', 'answer'],
     article_sections: ['heading', 'body']
    })) {
     if (rows[name].some(row => keys.some(key => typeof row[key] !== 'string' || row[key].trim() === ''))) {
      throw new Error(`Each ${name.replace('_', ' ')} row needs all its text fields.`);
     }
    }

    Object.entries(fields).forEach(([key, value]) => {
     const input = form.elements.namedItem(key);
     if (input) input.value = value;
    });
    const published = form.querySelector('[name="is_published"][type="checkbox"]');
    published.checked = publishedValue ?? true;
    for (const name of Object.keys(rows)) {
     form.querySelector(`[data-list="${name}"]`).replaceChildren();
     rows[name].forEach(value => addRow(name, Array.isArray(value) ? { value } : value));
    }
    const related = new Set(relatedServices.map(String));
    form.querySelectorAll('[name="related_services[]"] option').forEach(option => {
     option.selected = related.has(option.value) || related.has(option.dataset.slug);
    });
    slugManuallyEdited = Boolean(source.slug);
    updateCounters();
    feedback.textContent = 'JSON validated and form filled. Review the fields before saving.';
    feedback.className = 'text-sm text-green-700';
   } catch (error) {
    feedback.textContent = error.message;
    feedback.className = 'text-sm text-red-700';
   }
  });
 }
})();
</script>
@endsection
