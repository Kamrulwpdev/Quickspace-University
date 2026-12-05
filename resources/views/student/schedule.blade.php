@extends('layouts.admin')

@section('title', 'Class Schedule')

@section('content')
<div style="padding: 20px; background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <div style="margin-bottom: 24px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">Weekly Class Schedule</h2>
        <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0;">Check your weekly lecture timings, locations, and assigned instructors.</p>
    </div>

    @php
        // Ordered days list to display them in sequence
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    @endphp

    @foreach($daysOfWeek as $day)
        @if(isset($schedule[$day]) || in_array($day, ['Monday', 'Wednesday', 'Friday'])) {{-- Always show active weekdays --}}
            <div style="margin-bottom: 24px; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                <div style="background: #f8fafc; padding: 12px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                    <h4 style="margin: 0; font-size: 14px; font-weight: 800; color: #1e293b;">{{ $day }}</h4>
                    <span style="font-size: 12px; color: #64748b; font-weight: 600;">
                        {{ isset($schedule[$day]) ? count($schedule[$day]) . ' Session(s)' : 'No classes scheduled' }}
                    </span>
                </div>

                @if(isset($schedule[$day]) && count($schedule[$day]) > 0)
                    <div style="padding: 10px 20px;">
                        @foreach($schedule[$day] as $class)
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px 0; border-bottom: 1px solid #f1f5f9; last-child: border-bottom-width: 0;">
                                <div style="display: flex; align-items: flex-start; gap: 16px;">
                                    <!-- Time block indicator -->
                                    <div style="background: #f0fdf4; border-left: 4px solid #16a34a; padding: 8px 12px; border-radius: 0 6px 6px 0; min-width: 150px;">
                                        <span style="font-size: 13px; font-weight: 700; color: #15803d; display: block;">{{ $class['time'] }}</span>
                                    </div>

                                    <div>
                                        <div style="font-weight: 800; color: #1e293b; font-size: 14px;">{{ $class['code'] }}: {{ $class['name'] }}</div>
                                        <div style="font-size: 12px; color: #64748b; margin-top: 4px; display: flex; gap: 12px;">
                                            <span>📍 {{ $class['room'] }}</span>
                                            <span>👤 {{ $class['teacher'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="padding: 20px; text-align: center; color: #94a3b8; font-size: 13px; background: #fafafa;">
                        No academic lectures scheduled for this day. Enjoy your study break!
                    </div>
                @endif
            </div>
        @endif
    @endforeach
</div>
@endsection