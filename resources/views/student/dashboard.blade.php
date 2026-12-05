@extends('layouts.admin')
{{-- @section('title', 'Academic Dashboard') --}}

@push('styles')
<style>
    .welcome-header { margin-bottom: 24px; }
    
    /* Academic Metrics Grid */
    .metrics-grid { display: grid; grid-template-columns: repeat(1, minmax(0, 1fr)); gap: 20px; margin-bottom: 24px; }
    @media (min-width: 768px) { .metrics-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .metric-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
    .metric-label { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin: 0; }
    .metric-val { font-size: 20px; font-weight: 800; color: #1e293b; margin: 4px 0 0 0; }
    .metric-icon { width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; }

    /* Dashboard Layout Splitscreen */
    .portal-split { display: grid; grid-template-columns: 1fr; gap: 24px; }
    @media (min-width: 1024px) { .portal-split { grid-template-columns: 1.6fr 1.4fr; } }

    /* Cards */
    .portal-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .card-header { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #fafafa; }
    .card-title { font-size: 14px; font-weight: 800; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 8px; }
    .card-body { padding: 20px; }

    /* Class Schedule UI */
    .schedule-list { display: flex; flex-direction: column; gap: 12px; }
    .schedule-item { display: flex; align-items: center; gap: 14px; padding: 12px; border-radius: 10px; border-left: 4px solid #4f46e5; background: #f8fafc; transition: all 0.2s; }
    .schedule-item:hover { transform: translateX(2px); background: #f1f5f9; }
    .schedule-time { font-size: 12px; font-weight: 700; color: #4f46e5; min-width: 75px; text-align: right; }
    .schedule-details { flex-grow: 1; }
    .course-title { font-size: 13px; font-weight: 700; color: #1e293b; margin: 0; }
    .course-meta { font-size: 11px; color: #64748b; display: flex; gap: 8px; margin-top: 2px; }

    /* Grades Table UI */
    .grades-table { width: 100%; border-collapse: collapse; text-align: left; }
    .grades-table th { padding: 12px 16px; font-size: 10px; color: #64748b; font-weight: 700; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; }
    .grades-table td { padding: 12px 16px; font-size: 13px; border-bottom: 1px solid #e2e8f0; color: #334155; }
    .grade-badge { display: inline-flex; align-items: center; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 12px; }
    .grade-badge.a { background: #ecfdf5; color: #10b981; }
    .grade-badge.b { background: #eff6ff; color: #3b82f6; }
    .grade-badge.c { background: #fffbeb; color: #d97706; }
</style>
@endpush

@section('content')
    <div class="welcome-header">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">Welcome Back, {{ $user->name }}!</h2>
        <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0;">Check your current academic standings, class schedule, and progress for the current semester.</p>
    </div>

    <!-- QUICK ACADEMIC METRICS -->
    <div class="metrics-grid">
        <div class="metric-card">
            <div>
                <p class="metric-label">Cumulative GPA</p>
                <h3 class="metric-val">3.85 / 4.00</h3>
            </div>
            <div class="metric-icon" style="background: #e0f2fe; color: #0284c7;">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
        </div>
        <div class="metric-card">
            <div>
                <p class="metric-label">Credits Earned</p>
                <h3 class="metric-val">42 Credits</h3>
            </div>
            <div class="metric-icon" style="background: #ecfdf5; color: #059669;">
                <i class="fa-solid fa-star"></i>
            </div>
        </div>
        <div class="metric-card">
            <div>
                <p class="metric-label">Current Term Courses</p>
                <h3 class="metric-val">4 Enrolled</h3>
            </div>
            <div class="metric-icon" style="background: #eff6ff; color: #2563eb;">
                <i class="fa-solid fa-book-open"></i>
            </div>
        </div>
        <div class="metric-card">
            <div>
                <p class="metric-label">Financial Status</p>
                <h3 class="metric-val" style="color: #10b981;">Cleared</h3>
            </div>
            <div class="metric-icon" style="background: #f0fdf4; color: #16a34a;">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
    </div>

    <!-- SPLITSCREEN LAYOUT -->
    <div class="portal-split">
        <!-- LEFT COLUMN: Active Class Schedule (Today/This Week) -->
        <div class="portal-card">
            <div class="card-header">
                <h4 class="card-title"><i class="fa-solid fa-calendar-day" style="color: #4f46e5;"></i> Active Schedule (Today)</h4>
                <span style="font-size: 11px; font-weight: 700; color: #4f46e5; text-transform: uppercase;">{{ date('l, M d') }}</span>
            </div>
            <div class="card-body">
                <div class="schedule-list">
                    <div class="schedule-item" style="border-left-color: #4f46e5;">
                        <div class="schedule-time">09:00 AM</div>
                        <div class="schedule-details">
                            <h5 class="course-title">CSE 302: Database Management Systems</h5>
                            <div class="course-meta">
                                <span><i class="fa-solid fa-door-open"></i> Lab Room 402</span>
                                <span>•</span>
                                <span><i class="fa-solid fa-user-tie"></i> Dr. Masud Rahman</span>
                            </div>
                        </div>
                    </div>

                    <div class="schedule-item" style="border-left-color: #10b981;">
                        <div class="schedule-time">11:30 AM</div>
                        <div class="schedule-details">
                            <h5 class="course-title">CSE 310: Web Engineering & Application Design</h5>
                            <div class="course-meta">
                                <span><i class="fa-solid fa-door-open"></i> Theory Room 201</span>
                                <span>•</span>
                                <span><i class="fa-solid fa-user-tie"></i> Prof. Sarah Islam</span>
                            </div>
                        </div>
                    </div>

                    <div class="schedule-item" style="border-left-color: #f59e0b;">
                        <div class="schedule-time">02:00 PM</div>
                        <div class="schedule-details">
                            <h5 class="course-title">MAT 205: Linear Algebra & Differential Equations</h5>
                            <div class="course-meta">
                                <span><i class="fa-solid fa-door-open"></i> Annex Hall B</span>
                                <span>•</span>
                                <span><i class="fa-solid fa-user-tie"></i> Engr. Kabir Ahmed</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Current Term Gradebook -->
        <div class="portal-card">
            <div class="card-header">
                <h4 class="card-title"><i class="fa-solid fa-chart-line" style="color: #10b981;"></i> Term Grades Index</h4>
                <span style="font-size: 11px; font-weight: 700; color: #64748b;">Current Semester</span>
            </div>
            <div class="card-body" style="padding: 0;">
                <table class="grades-table">
                    <thead>
                        <tr>
                            <th>Course Code & Title</th>
                            <th style="text-align: center;">Credits</th>
                            <th style="text-align: center;">Marks</th>
                            <th style="text-align: right;">Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: #1e293b;">CSE 302</div>
                                <div style="font-size: 11px; color: #64748b;">Database Systems</div>
                            </td>
                            <td style="text-align: center; font-weight: 600;">3.0</td>
                            <td style="text-align: center; font-weight: 600; color: #10b981;">88%</td>
                            <td style="text-align: right;"><span class="grade-badge a">A+</span></td>
                        </tr>
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: #1e293b;">CSE 310</div>
                                <div style="font-size: 11px; color: #64748b;">Web Engineering</div>
                            </td>
                            <td style="text-align: center; font-weight: 600;">3.0</td>
                            <td style="text-align: center; font-weight: 600; color: #10b981;">84%</td>
                            <td style="text-align: right;"><span class="grade-badge a">A</span></td>
                        </tr>
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: #1e293b;">MAT 205</div>
                                <div style="font-size: 11px; color: #64748b;">Linear Algebra</div>
                            </td>
                            <td style="text-align: center; font-weight: 600;">3.0</td>
                            <td style="text-align: center; font-weight: 600; color: #3b82f6;">76%</td>
                            <td style="text-align: right;"><span class="grade-badge b">B+</span></td>
                        </tr>
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: #1e293b;">ENG 103</div>
                                <div style="font-size: 11px; color: #64748b;">Technical Communication</div>
                            </td>
                            <td style="text-align: center; font-weight: 600;">2.0</td>
                            <td style="text-align: center; font-weight: 600; color: #10b981;">92%</td>
                            <td style="text-align: right;"><span class="grade-badge a">A+</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection