@extends('layouts.admin')

@section('content')
<div class="container" style="padding: 40px; font-family: system-ui, -apple-system, sans-serif; position: relative;">
    
    <!-- Header Grid Grid Mapping -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="font-weight: 700; margin: 0; color: #0f172a;">Course Assignments</h2>
            <p style="color: #64748b; margin: 5px 0 0 0;">Map faculty members to academic programs, operational terms, and class schedules</p>
        </div>
        <!-- Open Interaction Trigger -->
        <button onclick="openAssignmentModal()" style="background: #4f46e5; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; display: flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Assign Faculty
        </button>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Full-Width Data Roster Matrix -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); width: 100%;">
        <h3 style="font-size: 18px; margin-top: 0; margin-bottom: 20px; font-weight: 600; color: #1e293b;">Current Core Schedule Pipeline Matrix</h3>
        
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #f1f5f9; text-align: left; color: #64748b; font-size: 13px; font-weight: 600;">
                    <th style="padding: 14px 12px;">Faculty</th>
                    <th style="padding: 14px 12px;">Program</th>
                    <th style="padding: 14px 12px;">Term</th>
                    <th style="padding: 14px 12px;">Section/Schedule</th>
                    <th style="padding: 14px 12px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $assignment)
                    <tr style="border-bottom: 1px solid #f1f5f9; font-size: 14px;">
                        <td style="padding: 14px 12px;">
                            <strong style="color: #0f172a;">{{ $assignment->faculty->user->name ?? 'N/A' }}</strong>
                            <div style="font-size: 12px; color: #64748b;">{{ $assignment->faculty->designation ?? '' }}</div>
                        </td>
                        <td style="padding: 14px 12px; color: #475569;">{{ $assignment->program->name ?? 'N/A' }}</td>
                        <td style="padding: 14px 12px; color: #475569;">{{ $assignment->academicPeriod->name ?? 'N/A' }}</td>
                        <td style="padding: 14px 12px; color: #64748b; font-size: 13px;">
                            <span style="background: #f1f5f9; padding: 2px 8px; border-radius: 4px; font-weight: 600; color: #475569;">
                                {{ $assignment->section_name ?? 'N/A' }}
                            </span>
                            <div style="margin-top: 6px; font-size: 12px;">{{ $assignment->schedule_time ?? 'No Schedule Specified' }}</div>
                        </td>
                        <td style="padding: 14px 12px; text-align: right;">
                            <form action="{{ route('admin.faculty.assignments.destroy', $assignment->id) }}" method="POST" onsubmit="return confirm('Retract assignment metrics payload?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 14px; font-weight: 500;">
                                    Retract
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 60px; text-align: center; color: #64748b; font-size: 15px;">
                            No operational track assignments currently mapped to framework database nodes.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Backdrop Overlay Background Blur -->
    <div id="modalBackdrop" onclick="closeAssignmentModal()" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px); z-index: 9998;"></div>

    <!-- Assign Faculty Interaction Popup Console -->
    <div id="assignmentModal" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100%; max-width: 480px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 28px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); z-index: 9999;">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 18px; margin: 0; font-weight: 700; color: #1e293b;">Assign Faculty Tracking Track</h3>
            <button onclick="closeAssignmentModal()" style="background: none; border: none; color: #94a3b8; font-size: 20px; cursor: pointer; padding: 0; line-height: 1;">&times;</button>
        </div>
        
        <form action="{{ route('admin.faculty.assignments.store') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Faculty Member</label>
                <select name="faculty_id" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; background-color: #fff; outline: none; font-size: 14px;">
                    <option value="">Select Faculty</option>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}">{{ $faculty->user->name ?? 'Unknown' }} ({{ $faculty->department }})</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Academic Program Track</label>
                <select name="program_id" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; background-color: #fff; outline: none; font-size: 14px;">
                    <option value="">Select Program</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->id }}">{{ $program->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Academic Operational Term</label>
                <select name="academic_period_id" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; background-color: #fff; outline: none; font-size: 14px;">
                    <option value="">Select Period</option>
                    @foreach($periods as $period)
                        <option value="{{ $period->id }}">{{ $period->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Section Name (Optional)</label>
                <input type="text" name="section_name" placeholder="e.g., Section A" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; font-size: 14px;">
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px;">Schedule Slot (Optional)</label>
                <input type="text" name="schedule_time" placeholder="e.g., Mon/Wed 10:00 AM" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; font-size: 14px;">
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end;">
                <button type="button" onclick="closeAssignmentModal()" style="background: #f1f5f9; color: #475569; border: none; padding: 10px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px;">
                    Cancel
                </button>
                <button type="submit" style="background: #4f46e5; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px;">
                    Deploy Assignment
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Control Logic Matrix -->
<script>
    function openAssignmentModal() {
        document.getElementById('modalBackdrop').style.display = 'block';
        document.getElementById('assignmentModal').style.display = 'block';
    }

    function closeAssignmentModal() {
        document.getElementById('modalBackdrop').style.display = 'none';
        document.getElementById('assignmentModal').style.display = 'none';
    }
</script>
@endsection