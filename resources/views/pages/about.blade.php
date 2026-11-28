@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="page-hero">
    <div class="wrap">
        <div class="eyebrow">About</div>
        <h1 style="font-family:var(--font-display);font-size:clamp(2rem,4vw,3.2rem);margin:.4rem 0 .75rem">Built for New England lead risk</h1>
        <p class="lede" style="margin:0">HelixSafe Lead Abatement is a Providence inspection and remediation team specializing in testing, contained removal, encapsulation, window rehab, soil work, and clearance for pre-1978 homes and rentals.</p>
    </div>
</section>
<section class="section">
    <div class="wrap grid-2" style="align-items:center">
        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80" alt="Renovated home exterior" style="border-radius:1.25rem;width:100%">
        <div>
            <h2>Our approach</h2>
            <p class="lede">We start with how the property is used — owner-occupied, multi-family rental, or mid-renovation — then map painted components, friction surfaces, and dust pathways. Historic Providence housing hides lead under decades of coatings; we document findings before proposing removal versus encapsulation.</p>
            <p class="lede">Technicians are employed, not gig-matched. That means consistent containment setups, PPE discipline, and a photo-backed scope before we leave the driveway.</p>
        </div>
    </div>
</section>
@endsection
