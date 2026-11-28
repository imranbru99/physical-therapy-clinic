@extends('layouts.app')

@section('title', 'Motionpath Physical Therapy')
@section('meta_description', 'Minneapolis outpatient PT with thorough evaluations, progressive loading, and home programs that live on your therapy record.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Motionpath<br>Physical Therapy</h1>
        <p>Minneapolis outpatient PT with thorough evaluations, progressive loading, and home programs that live on your therapy record.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a PT evaluation</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View PT services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Motionpath covers ortho evaluations, post-op rehab, sports PT, vestibular basics, workplace injury return-to-work, and discharge planning across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['pt-evaluation','PT Evaluation','Objective tests with a loading plan.','https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80'],
                ['post-op-rehab','Post-Op Rehab','Protocol-aware recovery phases.','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['sports-pt','Sports PT','Return-to-sport capacity work.','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Twin Cities patients choose Motionpath</h2>
        <p class="lede">We coach movement with measurable goals — not endless passive modalities and mystery discharge dates.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Evaluation-first care</h3>
                <p>Plans start from objective tests so loading matches your tissue capacity.</p>
            </div>
            <div class="panel">
                <h3>Home programs that stick</h3>
                <p>Exercises are written into the visit record you can reopen between sessions.</p>
            </div>
            <div class="panel">
                <h3>ERP-run caseload</h3>
                <p>Scheduling, band stock, and invoices share one Filament board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Motionpath ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>34</strong> Active cases</div>
                    <div class="metric"><strong>$88k</strong> Pipeline</div>
                    <div class="metric"><strong>120</strong> Band kits</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
