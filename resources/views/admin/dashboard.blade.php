@extends('layouts.app')

@section('content')
<section class="section-spacing">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Admin dashboard</span>
                <h1>Restaurant overview</h1>
            </div>
            <div class="dashboard-links">
                <a class="button-secondary" href="{{ route('admin.dishes.index') }}">Manage Dishes</a>
                <a class="button-primary" href="{{ route('admin.messages.index') }}">View Messages</a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="panel stat-card">
                <span>Total dishes</span>
                <strong>{{ $dishCount }}</strong>
            </div>
            <div class="panel stat-card">
                <span>Total messages</span>
                <strong>{{ $messageCount }}</strong>
            </div>
        </div>

        <div class="panel">
            <h2>Latest customer messages</h2>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestMessages as $message)
                            <tr>
                                <td>{{ $message->name }}</td>
                                <td>{{ $message->email }}</td>
                                <td>{{ $message->subject }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">No messages yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
