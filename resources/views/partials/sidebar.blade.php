<aside class="sidebar">
    <div class="brand-row inverted">
        <span class="brand-mark">AH</span>
        <span>App Hub</span>
    </div>

    <nav class="nav-list" aria-label="Main navigation">
        <a class="{{ $active === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="{{ $active === 'mailbox' ? 'active' : '' }}" href="{{ route('mailbox') }}">Mailbox</a>
        <a class="{{ $active === 'chatbot' ? 'active' : '' }}" href="{{ route('chatbot') }}">AI Chatbot</a>
    </nav>
</aside>
