@extends('layouts.admin') {{-- Using the layout that worked for your dashboard --}}

@section('title', 'Academic Grades')

@section('content')
<div style="padding: 20px; background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <div style="margin-bottom: 24px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">Academic Transcripts</h2>
        <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0;">Projected Cumulative GPA Metric: <strong style="color: #4f46e5;">{{ $cgpa }}</strong></p>
    </div>

    @foreach($academicHistory as $semester => $courses)
        <div style="margin-bottom: 30px; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
            <div style="background: #fafafa; padding: 14px 20px; border-bottom: 1px solid #e2e8f0;">
                <h4 style="margin: 0; font-size: 14px; font-weight: 800; color: #1e293b;">{{ $semester }}</h4>
            </div>
            
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th style="padding: 12px 20px; font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 700;">Course</th>
                        <th style="padding: 12px 20px; font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 700; text-align: center;">Grade</th>
                        <th style="padding: 12px 20px; font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 700; text-align: right;">Grade Points</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $course)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 14px 20px;">
                                <div style="font-weight: 700; color: #1e293b; font-size: 13px;">{{ $course['code'] }}</div>
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">{{ $course['name'] }}</div>
                            </td>
                            <td style="padding: 14px 20px; text-align: center;">
                                <span style="background: #eff6ff; color: #2563eb; font-weight: 800; padding: 4px 10px; border-radius: 12px; font-size: 12px;">
                                    {{ $course['grade'] }}
                                </span>
                            </td>
                            <td style="padding: 14px 20px; text-align: right; font-weight: 600; color: #334155; font-size: 13px;">
                                {{ number_format($course['points'], 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</div>
@endsection