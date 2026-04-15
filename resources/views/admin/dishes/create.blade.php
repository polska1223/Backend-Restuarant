@extends('layouts.app')

@section('content')
<section class="section-spacing">
    <div class="container narrow-container">
        <div class="panel">
            <span class="eyebrow">Admin</span>
            <h1>Add a new dish</h1>
            @include('admin.dishes.partials.form', ['action' => route('admin.dishes.store'), 'method' => 'POST', 'dish' => null])
        </div>
    </div>
</section>
@endsection
