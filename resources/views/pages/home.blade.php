@extends('layouts.app')

@section('title', 'Pulpwell Endodontics')
@section('meta_description', 'Microscopic root canal therapy for Central Texas — diagnosis, retreatment, and trauma triage with ERP-tracked files and same-week referral slots.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pulpwell<br>Endodontics</h1>
        <p>Microscopic root canal therapy for Central Texas — diagnosis, retreatment, and trauma triage with ERP-tracked files and same-week referral slots.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Refer or book triage</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View endo services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pulpwell provides root canal therapy, retreatments, apicoectomy, cracked-tooth diagnosis, trauma triage, and restorative handoff notes across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['root-canal-therapy','Root Canal Therapy','Microscope-assisted canals with clear notes.','https://images.unsplash.com/photo-1609840114154-6bbfa726f2a5?auto=format&fit=crop&w=1600&q=80'],
                ['endo-retreatment','Retreatment','CBCT-aware redo cases.','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['trauma-triage','Trauma Triage','Same-week emergency slots.','https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin dentists refer to Pulpwell</h2>
        <p class="lede">Endodontists who treat CBCT notes, file inventory, and restorative handoffs as one case — not a black-hole referral.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Microscope-first care</h3>
                <p>Canal anatomy visualized before obturation decisions.</p>
            </div>
            <div class="panel">
                <h3>Same-week triage</h3>
                <p>Hot teeth get real slots, not voicemail loops.</p>
            </div>
            <div class="panel">
                <h3>ERP-run case files</h3>
                <p>Retreatment notes and file lots stay on the record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pulpwell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>58</strong> Active cases</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Triage slots</div>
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
