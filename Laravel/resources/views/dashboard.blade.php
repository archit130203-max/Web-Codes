@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <section class="stats" id="stats" data-url="{{ route('students.api') }}" aria-live="polite">
        <article class="stat"><h2>Total students</h2><p id="total">...</p></article>
        <article class="stat"><h2>Average marks</h2><p id="average">...</p></article>
        <article class="stat"><h2>Topper</h2><p id="topper">...</p></article>
    </section>
@endsection
