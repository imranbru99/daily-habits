@extends('layouts.app')

@section('title', 'Dailymark')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Dailymark</h1>
        <p>Dailymark ticks a habit for a date and notes the time of day you did it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Daily</a>
        </div>
        <ul><li><strong>Habit</strong> — stored on each Daily Habits record.</li><li><strong>Date</strong> — stored on each Daily Habits record.</li><li><strong>Done</strong> — stored on each Daily Habits record.</li><li><strong>When</strong> — stored on each Daily Habits record.</li></ul>
    </div>
</section>
@endsection
