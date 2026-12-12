@extends('layouts.app')
@section('title','Bikrify: Order Management & ERP Software, Bangladesh')
@section('desc','Stop losing orders. Bikrify builds online stores, order management, POS and ERP for Bangladeshi sellers and growing businesses. Get a free demo.')
@section('content')
<section class="bg-ink text-slate-300">
 <div class="wrap grid items-center gap-12 pb-14 pt-14 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:pt-20">
  <div class="hero-row">
   <h1 class="text-4xl font-semibold leading-tight tracking-tight text-white md:text-5xl">E-commerce Software Company Bangladesh</h1>
   <p class="mt-5 max-w-lg text-lg leading-8">Bikrify is an e-commerce software company in Bangladesh helping business owners organize online orders, shop sales, and everyday operations with practical software.</p>
   <div class="mt-8 flex flex-wrap gap-3">
    <a href="#demo" class="btn btn-primary">Get a free demo</a>
    <a href="#services" class="btn border border-white/30 text-white hover:bg-white/10">See services</a>
   </div>
  </div>

  {{-- A still picture of the product, with made-up figures that are labelled as such. --}}
  <figure class="hero-row min-w-0" style="--delay:150ms">
   <div role="img" aria-label="Sample order dashboard with daily totals, a weekly chart and recent orders" class="overflow-hidden rounded-xl bg-white text-slate-700 shadow-2xl shadow-black/40 ring-1 ring-white/10">
    <div aria-hidden="true">
     <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3">
      <span class="text-sm font-semibold text-ink">Order overview</span>
      <span class="rounded-md border border-slate-200 px-2.5 py-1 text-xs text-slate-500">Sample data</span>
     </div>
     <div class="grid grid-cols-3 divide-x divide-slate-200 border-b border-slate-200">
      @foreach([['Orders today','48'],['Out for delivery','19'],['Sales today','62,400']] as [$label,$value])
       <div class="px-4 py-4 sm:px-5"><span class="block text-xs text-slate-500">{{ $label }}</span><span class="mt-1 block text-lg font-semibold text-ink sm:text-2xl">{{ $value }}</span></div>
      @endforeach
     </div>
     <div class="px-5 pt-4">
      <span class="text-xs text-slate-500">Orders this week</span>
      <div class="mt-3 flex h-24 items-end gap-3 border-b border-slate-200">
       @foreach([48,62,55,74,68,88,80] as $height)
        <span class="hero-bar flex-1 rounded-t {{ $loop->last ? 'bg-spark' : 'bg-brand' }}" style="height:{{ $height }}%;--delay:{{ 300 + $loop->index * 70 }}ms"></span>
       @endforeach
      </div>
     </div>
     <div class="px-5 py-3 text-sm">
      @foreach([['#1042','Dhaka','Shipped','bg-blue-50 text-blue-800'],['#1041','Chattogram','Delivered','bg-green-50 text-green-800'],['#1040','Sylhet','Confirming','bg-orange-50 text-orange-800']] as [$id,$city,$state,$tone])
       <div class="grid grid-cols-3 items-center border-b border-slate-100 py-2.5 last:border-0"><span class="font-medium text-ink">Order {{ $id }}</span><span class="text-slate-500">{{ $city }}</span><span class="justify-self-end rounded-md px-2.5 py-1 text-xs font-medium {{ $tone }}">{{ $state }}</span></div>
      @endforeach
     </div>
    </div>
   </div>
  </figure>
 </div>

 <div class="border-t border-white/10">
  <div class="wrap py-10">
   <h2 class="text-lg font-medium text-white">How we work with you</h2>
   <ol class="mt-6 grid gap-x-4 gap-y-6 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-7">
    @foreach([
     ['Consult','We listen to how your business works.'],
     ['Analyse','We map your workflow and its gaps.'],
     ['Propose','We suggest the scope and cost.'],
     ['Confirm','You approve the plan.'],
     ['Process','We build and set it up.'],
     ['Revise','We adjust it from your feedback.'],
     ['Deliver','We hand it over to your team.'],
    ] as [$stage,$detail])
     <li class="relative pt-5">
      <span aria-hidden="true" class="absolute inset-x-0 top-0 h-0.5 bg-white/15"><span class="hero-line block h-full bg-spark" style="--delay:{{ 500 + $loop->index * 220 }}ms"></span></span>
      <h3 class="text-sm font-semibold text-white">{{ $loop->iteration }}. {{ $stage }}</h3>
      <p class="mt-1.5 text-sm leading-6 text-slate-300">{{ $detail }}</p>
     </li>
    @endforeach
   </ol>
  </div>
 </div>
</section>
<section id="services" class="wrap section">
 <h2 class="h-section">What we build</h2>
 <p class="mt-2 max-w-2xl text-slate-600">Practical software shaped around the way your business works today, with room to grow as your needs change.</p>
 <div class="mt-8 grid gap-6 md:grid-cols-3">
  @foreach($homeBuildItems as $item)
   <a href="{{ $item->url }}" class="card card-link group" data-reveal>
    <h3 class="text-xl font-medium text-brand">{{ $item->title }}</h3>
    <p class="mt-3 text-sm">{{ $item->description }}</p>
    <p class="mt-5 text-sm font-medium text-action group-hover:underline">Read more</p>
   </a>
  @endforeach
 </div>
</section>
@include('partials.pricing')
<section class="section bg-mist"><div class="wrap">
 <h2 class="h-section">Workflows to plan</h2>
 <ol class="relative mt-10">
  {{-- The line the steps hang on: left edge on phones, centre on wider screens. --}}
  <span aria-hidden="true" class="absolute bottom-2 left-5 top-2 w-0.5 -translate-x-1/2 bg-brand/20 md:left-1/2"></span>
  @foreach([
   ['Order details','Decide which product, customer, and delivery details your team needs to record.'],
   ['Customer confirmation','Agree what staff should check with a customer before preparing an order.'],
   ['Courier handoff','Set a consistent process for preparing delivery details and following up.'],
   ['Stock changes','Record sales, returns, supplier deliveries, and adjustments clearly.'],
   ['Counter sales','Map how staff enter items, apply prices, and record payments.'],
   ['Team approvals','Make it clear who reviews a request and what happens after a decision.'],
  ] as [$heading,$copy])
   <li class="relative pb-6 pl-16 last:pb-0 md:w-1/2 {{ $loop->odd ? 'md:pl-0 md:pr-12 md:text-right' : 'md:ml-auto md:pl-12' }}" data-reveal>
    <span aria-hidden="true" class="absolute left-0 top-4 flex h-10 w-10 items-center justify-center rounded-full border-4 border-mist text-sm font-semibold text-white {{ $loop->first ? 'bg-action' : 'bg-brand' }} {{ $loop->odd ? 'md:left-auto md:-right-5' : 'md:-left-5' }}">{{ $loop->iteration }}</span>
    <div class="card"><h3 class="font-medium text-brand">{{ $heading }}</h3><p class="mt-2 text-sm">{{ $copy }}</p></div>
   </li>
  @endforeach
 </ol>
</div></section>
<section class="wrap section" aria-labelledby="latest-posts-heading" data-blog-carousel>
 <div class="flex flex-wrap items-end justify-between gap-4">
  <div>
   <h2 id="latest-posts-heading" class="h-section">Practical business guides and ideas</h2>
   <p class="mt-2 max-w-2xl text-slate-600">Clear advice on online orders, stock, and everyday operations for Bangladeshi business owners.</p>
  </div>
  <div class="flex items-center gap-3">
   <a href="{{ route('blog.index') }}" class="text-sm font-medium text-brand underline">All articles</a>
   <button type="button" data-carousel-prev aria-label="Scroll to previous articles" aria-controls="latest-posts-track" class="btn btn-outline !px-4 !py-2">&larr;</button>
   <button type="button" data-carousel-next aria-label="Scroll to more articles" aria-controls="latest-posts-track" class="btn btn-outline !px-4 !py-2">&rarr;</button>
  </div>
 </div>
 @if($latestPosts->isNotEmpty())
  <div id="latest-posts-track" data-carousel-track tabindex="0" aria-label="Latest published blog articles" class="-mx-3 mt-4 flex snap-x snap-mandatory scroll-px-3 gap-5 overflow-x-auto scroll-smooth px-3 pt-3 pb-6 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
   @foreach($latestPosts as $post)
    <x-post-card :post="$post" level="h3" class="w-[min(80vw,22rem)] shrink-0 snap-start sm:w-[calc((100%-1.25rem)/2)] lg:w-[calc((100%-2.5rem)/3)]"/>
   @endforeach
  </div>
 @else
  <p class="mt-7 rounded-2xl bg-mist p-6">New articles are being prepared. Visit the <a href="{{ route('blog.index') }}" class="font-medium text-brand underline">blog</a> to see published posts.</p>
 @endif
</section>
<section class="section border-t border-slate-200"><div class="wrap max-w-3xl">
 <h2 class="h-section">Planning software for your business</h2>
 <p class="lede">What to think about before you choose. Open any topic.</p>
 <div class="accordion mt-8">
  <details name="planning" open>
   <summary><h3>Software should fit the way your business works</h3></summary>
   <p class="accordion-body">Running a business often means keeping track of customer conversations, orders, stock, payments, and delivery arrangements at the same time. When the details live in separate notebooks, spreadsheets, and chat threads, it can take effort just to understand what needs attention. Bikrify helps business owners map these everyday tasks and consider software that keeps the right information together. The aim is not to add technology for its own sake. It is to make routine work easier to follow and give the people doing it a clearer record.</p>
  </details>
  <details name="planning">
   <summary><h3>Order workflows for online sellers</h3></summary>
   <p class="accordion-body">For a seller taking orders through social media or a website, each request needs accurate product, customer, and delivery details. A consistent order workflow can help a team review new requests, confirm details, prepare parcels, and record delivery outcomes. Staff can see the next step without relying on one person’s chat history. Planning should account for the channels your customers already use, the information your team genuinely needs, and how changes to an order are communicated.
   @if($services->contains('slug','order-management-system-for-facebook-sellers'))
    Explore our <a class="text-brand underline" href="{{ route('service','order-management-system-for-facebook-sellers') }}">order management system for Facebook sellers</a> to learn about this workflow.
   @endif</p>
  </details>
  <details name="planning">
   <summary><h3>Point-of-sale and stock records</h3></summary>
   <p class="accordion-body">A shop needs a useful record of what was sold, how it was paid for, and how the transaction affected available stock. Returns, damaged items, supplier deliveries, and stock counts also need clear handling. A point-of-sale setup can bring checkout and stock routines closer together, while staff practices remain important for accurate information. Before selecting a POS tool, list your payment methods, the products you sell, any branch differences, and the equipment you already use.
   @if($services->contains('slug','pos-software-bangladesh'))
    Our <a class="text-brand underline" href="{{ route('service','pos-software-bangladesh') }}">POS software for Bangladesh businesses</a> page explains considerations for planning a shop workflow.
   @endif</p>
  </details>
  <details name="planning">
   <summary><h3>Connected systems for growing teams</h3></summary>
   <p class="accordion-body">As a company grows, different teams may maintain their own copies of customer, supplier, purchase, or finance information. Connecting selected workflows can reduce repeated entry, but only when people agree on how shared records are named, updated, and reviewed. A custom business system should be planned around real tasks and defined responsibilities. It should also account for data migration, access permissions, staff training, backups, and ongoing support.
   @if($services->contains('slug','custom-erp-software-bangladesh'))
    Our <a class="text-brand underline" href="{{ route('service','custom-erp-software-bangladesh') }}">custom ERP software in Bangladesh</a> page outlines a practical way to scope that work.
   @endif</p>
  </details>
  <details name="planning">
   <summary><h3>Start with a clear business need</h3></summary>
   <p class="accordion-body">A useful first step is to describe a task that is difficult today. Note who is involved, what information they need, where delays happen, and what a good result would look like. Then compare possible approaches, including improving the current process or adopting a focused tool. Ask how the software handles everyday cases and exceptions, what information it stores, who can access that information, and what support is included. A clear scope helps a business avoid paying for features it will not use and gives the team a sensible way to evaluate a proposed solution.</p>
  </details>
  <details name="planning">
   <summary><h3>Implementation is a shared process</h3></summary>
   <p class="accordion-body">Introducing software involves more than installing an application. The business and its implementation partner need to agree on the workflow, review real examples, prepare any records that will be moved, and give staff time to practise. Begin with a manageable scope and collect feedback from the people using it. Decide how problems will be reported and who is responsible for updates and backups. These conversations help make expectations clear before launch and support a smoother transition for customers and staff.</p>
  </details>
  <details name="planning">
   <summary><h3>Questions to ask before choosing software</h3></summary>
   <p class="accordion-body">Ask whether the system supports the way your team works now, which changes it requires, and how those changes will be introduced. Confirm how user access is managed, how information can be exported, what happens if a device or internet connection is unavailable, and whether your existing tools can be connected. Request a written outline of scope, costs, delivery stages, and support arrangements. The answers should be specific to your business rather than based on broad promises. Bikrify discusses your requirements before recommending a direction, so the proposed work can be understood by the people who will use it.</p>
  </details>
  <details name="planning">
   <summary><h3>Talk through your workflow</h3></summary>
   <p class="accordion-body">Every shop and service business has its own customers, working hours, products, and way of handling requests. A short conversation can help clarify whether the main need is order tracking, counter sales, stock records, or coordination between teams. Share the steps you follow today and the changes you want to make; there is no need to have a technical specification ready. Use the demo form below to tell us how your business works, and we can discuss a suitable next step without assuming that one system fits every business.</p>
  </details>
 </div>
 <p class="mt-8 text-sm">More answers are on our <a class="text-link" href="{{ route('faq') }}">frequently asked questions</a> page.</p>
</div></section>
@include('partials.form')
@endsection
