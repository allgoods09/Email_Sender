@extends('layouts.app')

@section('title', 'Events - Email Demo')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">📅 Events Management</h1>
    </div>

    @if($events->count() === 0)
        <div style="text-align: center; padding: 80px 40px; color: #64748b;">
            <div style="font-size: 100px; margin-bottom: 25px; animation: pulse 2s ease-in-out infinite;">📭</div>
            <p style="font-size: 20px; margin-bottom: 15px; color: #94a3b8;">No events found.</p>
            <p style="margin-top: 20px; font-size: 14px; color: #64748b;">
                Run <code style="background: rgba(99, 102, 241, 0.2); padding: 6px 12px; border-radius: 6px; font-family: monospace; color: var(--primary-light);">php artisan db:seed</code> to seed sample data.
            </p>
        </div>
    @else
        <div style="display: grid; gap: 25px;">
            @foreach ($events as $event)
                <div style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(236, 72, 153, 0.1) 100%); border-radius: 20px; padding: 30px; position: relative; overflow: hidden; border: 1px solid rgba(99, 102, 241, 0.2); transition: all 0.4s ease;">
                    <div style="position: absolute; top: -60px; right: -60px; width: 180px; height: 180px; background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%); border-radius: 50%;"></div>
                    <div style="position: absolute; bottom: -40px; left: -40px; width: 120px; height: 120px; background: radial-gradient(circle, rgba(236, 72, 153, 0.1) 0%, transparent 70%); border-radius: 50%;"></div>

                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 25px; position: relative; z-index: 1;">
                        <div style="flex: 1; min-width: 280px;">
                            <h3 style="color: white; margin-bottom: 15px; font-size: 24px; font-weight: 700;">{{ $event->title }}</h3>
                            <div style="display: flex; gap: 30px; margin-bottom: 18px; flex-wrap: wrap;">
                                <span style="display: flex; align-items: center; gap: 10px; color: #94a3b8; font-size: 15px;">
                                    <span style="font-size: 20px;">📆</span>
                                    <span style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.3), rgba(236, 72, 153, 0.2)); padding: 6px 16px; border-radius: 25px; font-size: 14px; color: var(--primary-light);">{{ $event->event_date->format('F d, Y') }}</span>
                                </span>
                            </div>
                            <p style="color: #94a3b8; line-height: 1.8; font-size: 16px;">{{ $event->description }}</p>
                        </div>
                        <div style="flex-shrink: 0;">
                            <form method="POST" action="{{ route('events.notify') }}">
                                @csrf
                                <input type="hidden" name="event_id" value="{{ $event->id }}">
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Send notification for this event to all users?');">
                                    🔔 Notify Users
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.8; }
}
</style>
@endsection

