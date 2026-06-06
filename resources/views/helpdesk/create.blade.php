@extends('layouts.pcm')

@section('title', 'Help Desk Support')
@section('page_title', 'Help Desk Support')
@section('page_subtitle', 'Submit queries, report issues, and view support ticket replies from the Super Admin')

@section('content')
<div class="grid-2">
    {{-- NEW TICKET FORM --}}
    <div class="card">
        <div class="card-title">Submit Support Ticket</div>
        <div class="card-subtitle">Create a new request for the administrator to assist you with.</div>

        <form action="{{ route('helpdesk.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Subject / Issue Summary</label>
                <input type="text" name="subject" class="form-control" placeholder="e.g. Printer not connecting, Stock discrepancy" required>
            </div>

            <div class="form-group">
                <label class="form-label">Detailed Description of the Issue</label>
                <textarea name="message" class="form-control" rows="8" placeholder="Provide as much details as possible so the Super Admin can assist you..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 42px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                Submit Support Ticket
            </button>
        </form>
    </div>

    {{-- TICKET HISTORY --}}
    <div class="card">
        <div class="card-title">My Support Tickets</div>
        <div class="card-subtitle">Track the status of your queries and view replies</div>

        <div style="display: flex; flex-direction: column; gap: 14px; max-height: 500px; overflow-y: auto; padding-right: 4px;">
            @forelse($tickets as $ticket)
            <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-left: 4px solid {{ $ticket->status === 'open' ? 'var(--warning)' : 'var(--success)' }}; border-radius: var(--radius); padding: 16px;">
                <div class="flex-between" style="margin-bottom: 6px;">
                    <strong style="font-size: 14px; color: var(--text-primary);">{{ $ticket->subject }}</strong>
                    <span class="badge {{ $ticket->status === 'open' ? 'badge-warning' : 'badge-success' }}">{{ ucfirst($ticket->status) }}</span>
                </div>
                <div style="font-size: 11px; color: var(--text-muted); margin-bottom: 10px;">
                    Submitted {{ $ticket->created_at->diffForHumans() }}
                </div>
                <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.5; margin-bottom: 12px;">
                    {{ $ticket->message }}
                </p>

                @if($ticket->status === 'replied')
                    <div style="background: rgba(34,197,94,0.07); border: 1px solid rgba(34,197,94,0.15); border-radius: 8px; padding: 12px; font-size: 13px; color: #86efac; line-height: 1.4;">
                        <strong>Super Admin Reply:</strong><br>
                        {{ $ticket->reply_message }}
                    </div>
                @else
                    <div style="font-size: 11px; color: var(--text-muted); font-style: italic;">
                        Waiting for Administrator's review and response...
                    </div>
                @endif
            </div>
            @empty
            <div style="text-align: center; color: var(--text-muted); padding: 40px 20px;">
                You haven't submitted any support tickets yet.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
