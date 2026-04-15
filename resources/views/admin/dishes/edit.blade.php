@extends('layouts.app')

@section('content')
<section class="section-spacing">
    <div class="container narrow-container">
        <div class="panel">
            <span class="eyebrow">Admin</span>
            <h1>Edit dish</h1>
            @include('admin.dishes.partials.form', ['action' => route('admin.dishes.update', $dish), 'method' => 'PUT', 'dish' => $dish])
        </div>
    </div>
</section>
@endsection
