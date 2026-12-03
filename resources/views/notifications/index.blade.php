@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="page-head">
    <div>
        <h1>Notifications</h1>
        <p class="page-sub">{{ $unread > 0 ? $unread.' unread' : 'You are all caught up' }} — order updates, exam results and certificate issuances land here.</p>
    </div>
    @if($unread > 0)
        <form method="POST" action="{{ route('notifications.readAll') }}">
            @csrf
            <button class="btn btn-secondary"><svg class="icon"><use href="#i-check"/></svg> Mark all as read</button>
        </form>
    @endif
</div>

<div class="card">
    @if($notifications->isEmpty())
        <div style="padding:48px">
            <x-empty-state icon="bell" title="No notifications yet"
                text="Enrol in a course, apply to a job or finish an exam — activity updates will appear here."/>
        </div>
    @else
        <div class="notif-list">
            @foreach($notifications as $n)
                <div class="notif-item {{ $n->read ? '' : 'unread' }}">
                    <div class="flex-1" style="min-width:0">
                        <div class="ni-title">
                            {{ $n->title }}
                            @unless($n->read)<span class="badge badge-brand" style="margin-left:6px">New</span>@endunless
                        </div>
                        <div class="ni-msg">{{ $n->message }}</div>
                        <div class="ni-time">{{ $n->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="btn-group" style="align-items:center">
                        @if($n->url)
                            <form method="POST" action="{{ route('notifications.read', $n->id) }}">
                                @csrf
                                <input type="hidden" name="url" value="{{ $n->url }}">
                                <button class="btn btn-ghost btn-sm" type="submit">Open <svg class="icon icon-sm"><use href="#i-external"/></svg></button>
                            </form>
                        @elseif($unread > 0 && ! $n->read)
                            <form method="POST" action="{{ route('notifications.read', $n->id) }}">
                                @csrf
                                <button class="btn btn-ghost btn-sm" title="Mark as read"><svg class="icon icon-sm"><use href="#i-check"/></svg></button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="card-footer">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection