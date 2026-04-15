@extends('layouts.app')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Contact Us</h1>
            <p>Send us your question or message.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="form-wrapper">
                @if(session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf

                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" required>

                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>

                    <label for="subject">Subject</label>
                    <input type="text" name="subject" id="subject" required>

                    <label for="message">Message</label>
                    <textarea name="message" id="message" required></textarea>

                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>
        </div>
    </section>
@endsection
