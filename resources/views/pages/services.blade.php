@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cloudhall offers virtual admissions briefings, immersive metaverse campuses, avatar collaboration labs, synchronous studios, cloud registrar services, and virtual commencement events across Seattle, Bellevue, Tacoma, Redmond & Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['virtual-admissions','Virtual Admissions','https://images.unsplash.com/photo-1562774053-76a701b92552?auto=format&fit=crop&w=1600&q=80'],
                ['immersive-campuses','Immersive Campuses','https://images.unsplash.com/photo-1523240791311-760e063f6116?auto=format&fit=crop&w=1600&q=80'],
                ['avatar-collaboration-labs','Avatar Collaboration Labs','https://images.unsplash.com/photo-1541337867411-e94e4f55b4b6?auto=format&fit=crop&w=1600&q=80'],
                ['synchronous-studios','Synchronous Studios','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['cloud-registrar','Cloud Registrar','https://images.unsplash.com/photo-1498243693201-029b51116855?auto=format&fit=crop&w=1600&q=80'],
                ['virtual-commencement','Virtual Commencement','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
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
