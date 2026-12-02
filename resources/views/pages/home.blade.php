@extends('layouts.app')

@section('title', 'Quietplan')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Quietplan</h1>
        <p>Quietplan is a single line for a date: what matters, what can wait, and a one-line reason.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Plan</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Simple Planner record.</li><li><strong>What matters</strong> — stored on each Simple Planner record.</li><li><strong>Can wait</strong> — stored on each Simple Planner record.</li><li><strong>Reason</strong> — stored on each Simple Planner record.</li></ul>
    </div>
</section>
@endsection
