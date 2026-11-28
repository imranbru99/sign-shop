@extends('layouts.app')

@section('title', 'Brightspan Sign Works')
@section('meta_description', 'Nashville custom signs with art proofs, substrate notes, and ERP-scheduled installs — so storefronts get permitted boards, not weekend DIY vinyl.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Brightspan<br>Sign Works</h1>
        <p>Nashville custom signs with art proofs, substrate notes, and ERP-scheduled installs — so storefronts get permitted boards, not weekend DIY vinyl.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a sign quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse sign services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brightspan offers channel letters, vehicle wraps, banners, wayfinding, ADA plaques, and permitted installs across Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['channel-letters','Channel Letters','Illuminated with mount maps.','https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=1600&q=80'],
                ['vehicle-wrap','Vehicle Wrap','Panel maps on the ticket.','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['permitted-install','Permitted Install','Lift windows reserved.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Nashville chooses Brightspan</h2>
        <p class="lede">A sign shop that treats proofs, permits, and lift windows as one job file — not sketches on a shop wall.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Proof-locked art</h3>
                <p>Vector proofs close before panels cut.</p>
            </div>
            <div class="panel">
                <h3>Install windows</h3>
                <p>Lift slots and site notes stay on the ticket.</p>
            </div>
            <div class="panel">
                <h3>ERP-run fab</h3>
                <p>Estimates, vinyl rolls, and invoices share one record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Brightspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open jobs</div>
                    <div class="metric"><strong>$54k</strong> Pipeline</div>
                    <div class="metric"><strong>65</strong> Vinyl lots</div>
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
