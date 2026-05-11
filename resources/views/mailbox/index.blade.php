@extends('layouts.app', ['title' => 'Mailbox'])

@section('content')
<main class="app-layout">
    @include('partials.sidebar', ['active' => 'mailbox'])

    <section class="workspace mailbox-workspace">
        <header class="page-header">
            <div>
                <p class="eyebrow">Secure mailbox</p>
                <h1>{{ $box === 'sent' ? 'Sent Mail' : 'Inbox' }}</h1>
                <p class="muted">{{ $user['email'] }}</p>
            </div>
            <button class="btn primary compact" type="button" data-open-compose>Compose</button>
        </header>

        <div class="mail-tabs">
            <a class="{{ $box === 'inbox' ? 'active' : '' }}" href="{{ route('mailbox') }}">Inbox <span>{{ $inboxCount }}</span></a>
            <a class="{{ $box === 'sent' ? 'active' : '' }}" href="{{ route('mailbox', ['box' => 'sent']) }}">Sent <span>{{ $sentCount }}</span></a>
        </div>

        <input class="search-input" type="search" placeholder="Search mail..." data-mail-search>

        <section class="mail-grid">
            <div class="mail-list">
                @forelse ($messages as $index => $message)
                    <button
                        class="mail-item {{ $index === 0 ? 'active' : '' }}"
                        type="button"
                        data-title="{{ $message['title'] }}"
                        data-meta="{{ ($box === 'sent' ? 'To: '.$message['to'] : 'From: '.$message['from']).' - '.$message['date'] }}"
                        data-body="{{ $message['body'] }}"
                    >
                        <strong>{{ $message['title'] }}</strong>
                        <span>{{ $box === 'sent' ? 'To: '.$message['to'] : 'From: '.$message['from'] }}</span>
                        <small>{{ $message['date'] }}</small>
                    </button>
                @empty
                    <div class="empty-state">No messages in this folder yet.</div>
                @endforelse
            </div>

            <article class="mail-preview">
                @if (count($messages))
                    <h2 id="previewTitle">{{ $messages[0]['title'] }}</h2>
                    <p id="previewMeta" class="muted">{{ $box === 'sent' ? 'To: '.$messages[0]['to'] : 'From: '.$messages[0]['from'] }} - {{ $messages[0]['date'] }}</p>
                    <p id="previewBody">{{ $messages[0]['body'] }}</p>
                @else
                    <h2 id="previewTitle">No message selected</h2>
                    <p id="previewMeta" class="muted"></p>
                    <p id="previewBody">Compose a message or open your inbox to view mail details.</p>
                @endif
            </article>
        </section>
    </section>
</main>

<div class="modal" data-compose-modal>
    <form class="modal-card" method="POST" action="{{ route('mailbox.send') }}">
        @csrf
        <button class="close" type="button" data-close-compose aria-label="Close compose form">x</button>
        <h2>Compose message</h2>

        <label for="to">To</label>
        <input id="to" type="email" name="to" value="{{ old('to') }}" placeholder="recipient@example.com" required>
        @error('to') <p class="field-error">{{ $message }}</p> @enderror

        <label for="subject">Subject</label>
        <input id="subject" name="subject" value="{{ old('subject') }}" placeholder="Message subject" required>
        @error('subject') <p class="field-error">{{ $message }}</p> @enderror

        <label for="body">Message</label>
        <textarea id="body" name="body" placeholder="Write your message..." required>{{ old('body') }}</textarea>
        @error('body') <p class="field-error">{{ $message }}</p> @enderror

        <button class="btn primary" type="submit">Send Email</button>
    </form>
</div>
@endsection
