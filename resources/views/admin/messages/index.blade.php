@extends('layouts.app')

@section('content')
<section class="section-spacing">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Admin</span>
                <h1>Customer messages</h1>
            </div>
            <a class="button-secondary" href="{{ route('dashboard') }}">Back to Dashboard</a>
        </div>

        <div class="panel table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $message)
                        <tr>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ $message->subject }}</td>
                            <td>{{ $message->message }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No customer messages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
