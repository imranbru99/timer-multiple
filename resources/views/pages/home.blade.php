@extends('layouts.app')

@section('title', 'Multitimer')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Nairobi</p>
        <h1>Multitimer</h1>
        <p>Multitimer is a named countdown: the minutes, what it is for, and whether it repeats.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Timers</a>
        </div>
        <ul><li><strong>Name</strong> — stored on each Timer Multiple record.</li><li><strong>Minutes</strong> — stored on each Timer Multiple record.</li><li><strong>For</strong> — stored on each Timer Multiple record.</li><li><strong>Repeats</strong> — stored on each Timer Multiple record.</li></ul>
    </div>
</section>
@endsection
