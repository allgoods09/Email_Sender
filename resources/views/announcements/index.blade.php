@extends('layouts.app')

@section('title', 'Announcements - Email Demo')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">📢 Send Announcement</h1>
    </div>

    <form method="POST" action="{{ route('announcement.send') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">📝 Title (Email Subject)</label>
            <input type="text" name="title" class="form-control" placeholder="Enter announcement title..." required>
        </div>

        <div class="form-group">
            <label class="form-label">💬 Message (Email Content)</label>
            <textarea name="message" class="form-control" placeholder="Enter your announcement message..." rows="5" required></textarea>
        </div>

        <button type="submit" class="btn btn-success" onclick="return confirm('Send this announcement to all users?');">
            📤 Send Announcement
        </button>
    </form>
</div>

@if(isset($announcements) && $announcements->count() > 0)
<div class="card" style="margin-top: 30px;">
    <div class="card-header">
        <h2 class="card-title">📜 Recent Announcements</h2>
    </div>

    <div style="display: grid; gap: 22px;">
        @foreach ($announcements as $announcement)
            <div style="background: linear-gradient(135deg, rgba(20, 184, 166, 0.15) 0%, rgba(34, 211, 238, 0.1) 100%); border-radius: 20px; padding: 30px; position: relative; overflow: hidden; border: 1px solid rgba(20, 184, 166, 0.2); transition: all 0.4s ease;">
                <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(20, 184, 166, 0.15) 0%, transparent 70%); border-radius: 50%;"></div>

                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; flex-wrap: wrap; gap: 15px; position: relative; z-index: 1;">
                    <h3 style="color: white; margin: 0; font-size: 22px; font-weight: 700; display: flex; align-items: center; gap: 12px;">
                        <span style="font-size: 26px;">📢</span>
                        {{ $announcement->title }}
                    </h3>
                    <span style="color: #64748b; font-size: 13px; background: rgba(15, 23, 42, 0.6); padding: 8px 16px; border-radius: 25px; border: 1px solid var(--border);">
                        {{ $announcement->created_at->format('M d, Y • H:i') }}
                    </span>
                </div>
                <p style="color: #94a3b8; margin: 0; line-height: 1.8; font-size: 16px; position: relative; z-index: 1;">{{ $announcement->message }}</p>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection

