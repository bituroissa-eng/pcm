@extends('layouts.pcm')

@section('title', 'Help Desk')
@section('page_title', 'Help Desk')
@section('page_subtitle', 'Support tickets and replies')

@section('content')
<div class="card">
    <div class="card-title">Support Tickets</div>
    <div class="card-subtitle">Messages submitted by team members needing assistance</div>
    <div style="display:flex;flex-direction:column;gap:12px;">
    @forelse($helpDeskTickets as $ticket)
        <div style="background:rgba(255,255,255,.03);border:1px solid var(--border);border-left:4px solid {{ $ticket->status === 'open' ? 'var(--warning)' : 'var(--success)' }};border-radius:12px;padding:16px;">
            <div class="flex-between mb-4">
                <div>
                    <strong>{{ $ticket->subject }}</strong>
                    <span style="margin-left:10px;font-size:11px;color:var(--text-muted);">by {{ $ticket->user->name }} ({{ $ticket->user->role }}) · {{ $ticket->created_at->diffForHumans() }}</span>
                </div>
                <span class="badge {{ $ticket->status === 'open' ? 'badge-warning' : 'badge-success' }}">{{ $ticket->status }}</span>
            </div>
            <p style="font-size:13px;color:var(--text-secondary);margin-bottom:12px;">{{ $ticket->message }}</p>
            @if($ticket->status === 'open')
                <form action="{{ route('admin.helpdesk.reply', $ticket->id) }}" method="POST" style="display:flex;gap:10px;">
                    @csrf
                    <input type="text" name="reply_message" class="form-control" placeholder="Type your reply..." required style="flex:1;">
                    <button type="submit" class="btn btn-primary btn-sm">Reply</button>
                </form>
            @else
                <div style="background:rgba(34,197,94,.06);border:1px solid rgba(34,197,94,.15);border-radius:8px;padding:10px;font-size:13px;color:#86efac;">
                    <strong>Reply:</strong> {{ $ticket->reply_message }}
                </div>
            @endif
        </div>
    @empty
        <p style="color:var(--text-muted);text-align:center;padding:20px;">No tickets submitted yet.</p>
    @endforelse
    </div>
</div>
@endsection
