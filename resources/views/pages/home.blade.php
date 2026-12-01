@extends('layouts.app')

@section('title', 'Cloudhall Virtual University')
@section('meta_description', 'Cloudhall connects virtual admissions briefings, immersive metaverse campuses, avatar collaboration labs, synchronous studios, cloud registrar desks, and virtual commencement on one ERP — so presence logs, facilitator notes, and invoices stop living in separate worlds.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cloudhall<br>Virtual University</h1>
        <p>Cloudhall connects virtual admissions briefings, immersive metaverse campuses, avatar collaboration labs, synchronous studios, cloud registrar desks, and virtual commencement on one ERP — so presence logs, facilitator notes, and invoices stop living in separate worlds.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Tour a virtual admissions briefing</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore immersive campuses</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cloudhall offers virtual admissions briefings, immersive metaverse campuses, avatar collaboration labs, synchronous studios, cloud registrar services, and virtual commencement events across Seattle, Bellevue, Tacoma, Redmond & Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['virtual-admissions','Virtual Admissions','Immersive briefings with avatar onboarding.','https://images.unsplash.com/photo-1562774053-76a701b92552?auto=format&fit=crop&w=1600&q=80'],
                ['immersive-campuses','Immersive Campuses','Metaverse quads and world events.','https://images.unsplash.com/photo-1523240791311-760e063f6116?auto=format&fit=crop&w=1600&q=80'],
                ['avatar-collaboration-labs','Avatar Collaboration Labs','Team labs with presence logs.','https://images.unsplash.com/photo-1541337867411-e94e4f55b4b6?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Puget Sound learners choose Cloudhall</h2>
        <p class="lede">A virtual university that treats immersive briefings, metaverse campuses, avatar labs, sync studios, cloud registrar, and virtual events as one learner record — not six disconnected platforms.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Immersive briefings with ERP RSVPs</h3>
                <p>Virtual open houses log avatar check-ins registrars can reconcile.</p>
            </div>
            <div class="panel">
                <h3>Avatar labs share facilitation notes</h3>
                <p>Lab facilitators and cloud advisers read the same collaboration timeline.</p>
            </div>
            <div class="panel">
                <h3>Cloud registrar on one presence ledger</h3>
                <p>Studio attendance, lab hours, and commencement tickets merge on one dashboard.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cloudhall ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19,340</strong> Virtual learners</div>
                    <div class="metric"><strong>$44.8M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>620</strong> Avatar sessions today</div>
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
