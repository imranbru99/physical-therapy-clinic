@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Motionpath covers ortho evaluations, post-op rehab, sports PT, vestibular basics, workplace injury return-to-work, and discharge planning across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['pt-evaluation','PT Evaluation','https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80'],
                ['ortho-followup','Ortho Follow-up Session','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['post-op-rehab','Post-Op Rehab','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['sports-pt','Sports Physical Therapy','https://images.unsplash.com/photo-1594737625785-a6cbdabd333c?auto=format&fit=crop&w=1600&q=80'],
                ['vestibular-session','Vestibular Session','https://images.unsplash.com/photo-1517836359111-3d1c1ccfbdf4?auto=format&fit=crop&w=1600&q=80'],
                ['discharge-hep','Discharge / HEP Review','https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
