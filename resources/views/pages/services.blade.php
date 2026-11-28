@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pulpwell provides root canal therapy, retreatments, apicoectomy, cracked-tooth diagnosis, trauma triage, and restorative handoff notes across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['root-canal-therapy','Root Canal Therapy','https://images.unsplash.com/photo-1609840114154-6bbfa726f2a5?auto=format&fit=crop&w=1600&q=80'],
                ['endo-retreatment','Endodontic Retreatment','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['apicoectomy','Apicoectomy','https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80'],
                ['cracked-tooth-eval','Cracked Tooth Evaluation','https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80'],
                ['trauma-triage','Dental Trauma Triage','https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&w=1600&q=80'],
                ['restorative-handoff','Restorative Handoff Notes','https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80'],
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
