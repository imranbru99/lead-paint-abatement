@extends('layouts.app')

@section('title', 'HelixSafe Lead Abatement')
@section('meta_description', 'Providence lead paint testing, EPA RRP-minded abatement, encapsulation, window rehab, soil remediation, and clearance for Southern New England homes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <div class="eyebrow" style="color:var(--signal);margin-bottom:.6rem;">Providence · Southern New England</div>
        <h1>HelixSafe Lead Abatement</h1>
        <p>Documented testing, contained removal, and clearance you can hand to landlords, buyers, and city inspectors — the lead-safe crew that treats dust control as non-negotiable.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request assessment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services we perform</h2>
        <p class="lede">From XRF surveys to full abatement and post-work clearance — every job is logged in our ERP with containment notes and inventory pulls.</p>
        <div class="grid-3">
            @foreach([
                ['lead-inspection','Lead Inspection & XRF','Room-by-room testing with documented readings for sales and renovations.','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80'],
                ['full-abatement','Full Paint Abatement','Contained removal with HEPA controls and disposal documentation.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80'],
                ['encapsulation','Encapsulation Systems','Durable encapsulant systems when removal is not the safest path.','https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=1200&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why HelixSafe</h2>
        <p class="lede">A Rhode Island team that treats testing, containment, and clearance as one workflow — not three vendors who leave you holding the dust.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Containment-first crews</h3>
                <p>Plastic barriers, negative air where required, and HEPA vacuums before we open a scrape — so lead dust stays out of living spaces.</p>
            </div>
            <div class="panel">
                <h3>Clearance-ready paperwork</h3>
                <p>Inspection summaries, work scopes, and clearance coordination that landlords and buyers in Providence County actually need.</p>
            </div>
            <div class="panel">
                <h3>ERP-run operations</h3>
                <p>Jobs, PPE inventory, appointments, and invoices live in one stack — fewer missed interim-control windows.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the HelixSafe ERP used to schedule assessments, track encapsulant SKUs, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Active jobs</div>
                    <div class="metric"><strong>$94k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Site visits</div>
                </div>
                <div class="bars">
                    <span style="height:40%"></span><span style="height:65%"></span><span style="height:50%"></span>
                    <span style="height:80%"></span><span style="height:55%"></span><span style="height:90%"></span>
                    <span style="height:70%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & contact inbox</li>
                    <li>Jobs / abatement projects</li>
                    <li>PPE & materials inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI Studio content tools</li>
                </ul>
                <a class="btn btn-primary" href="/admin" style="margin-top:1rem">Open admin login</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes on safer renovations in pre-1978 New England housing.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}" style="display:block;overflow:hidden;padding:0">
                    @if($post->cover_image)
                        <img src="{{ $post->cover_image }}" alt="" style="width:100%;height:160px;object-fit:cover">
                    @endif
                    <div style="padding:1.2rem">
                        <h3 style="margin:0 0 .4rem">{{ $post->title }}</h3>
                        <p style="margin:0;color:var(--slate)">{{ $post->excerpt }}</p>
                    </div>
                </a>
            @empty
                <div class="panel"><p>Journal posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap" style="text-align:center">
        <h2>Need a lead-safe scope?</h2>
        <p class="lede" style="margin-inline:auto">Tell us the address, year built, and whether this is a sale, rental, or renovation — we will propose testing or remediation steps.</p>
        <a class="btn btn-primary" href="{{ route('contact') }}">Contact HelixSafe</a>
    </div>
</section>
@endsection
