@extends('layouts.app')

@section('title', 'Ridgeos Oral Surgery')
@section('meta_description', 'Oral & facial surgery for Front Range patients — wisdom teeth, implants, and biopsies with consult clarity and ERP-tracked OR blocks from intake to recovery call.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ridgeos<br>Oral Surgery</h1>
        <p>Oral & facial surgery for Front Range patients — wisdom teeth, implants, and biopsies with consult clarity and ERP-tracked OR blocks from intake to recovery call.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View surgical services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgeos provides wisdom tooth removal, dental implants, bone grafting, biopsies, IV sedation, and post-op recovery coordination across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['wisdom-teeth','Wisdom Teeth','Imaging-reviewed third-molar plans.','https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80'],
                ['dental-implant','Dental Implants','Placement with restorative coordination.','https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80'],
                ['iv-sedation','IV Sedation','Med notes that travel to the OR.','https://images.unsplash.com/photo-1581595220892-b0739db3b8c5?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Denver refers choose Ridgeos</h2>
        <p class="lede">Surgeons and coordinators who treat imaging, sedation notes, and recovery check-ins as one record — not a fax pile.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Consult-first clarity</h3>
                <p>Risks, imaging, and anesthesia options explained before the OR block is booked.</p>
            </div>
            <div class="panel">
                <h3>Sedation notes that travel</h3>
                <p>Med lists and NPO status live on the surgical job for every handoff.</p>
            </div>
            <div class="panel">
                <h3>ERP-run OR days</h3>
                <p>Implants, kits, and recovery calls stay visible to the whole team.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ridgeos ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>74</strong> Cases queued</div>
                    <div class="metric"><strong>$210k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> OR blocks</div>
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
