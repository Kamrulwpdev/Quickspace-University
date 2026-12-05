@extends('layouts.admin') {{-- Extends your working layout master shell --}}

@section('content')
<div style="padding: 24px; max-width: 1400px; margin: 0 auto; font-family: 'Inter', system-ui, -apple-system, sans-serif;">
    
    <!-- Title Area -->
    <div style="margin-bottom: 28px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0; letter-spacing: -0.5px;">Course Advising & Registration</h2>
        <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0; font-weight: 500;">Select open sections and manage your weekly routine footprint without timing conflicts.</p>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
        
        <!-- Left Pane: Course Offerings Explorer -->
        <div>
            @foreach($availableAssignments as $assignment)
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.01);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">
                        <div>
                            <span style="background: #e0e7ff; color: #4338ca; font-size: 12px; font-weight: 700; padding: 4px 8px; border-radius: 6px; font-family: monospace;">{{ $assignment->program->code ?? 'N/A' }}</span>
                            <strong style="font-size: 16px; color: #1e293b; margin-left: 8px;">{{ $assignment->program->name ?? 'Unnamed Course' }}</strong>
                        </div>
                        {{-- UPDATED: Added Price indicator right alongside Credits line item --}}
                        <div style="text-align: right;">
                            <span style="font-size: 13px; color: #64748b; font-weight: 600; display: block;">{{ $assignment->program->total_credits ?? '0' }} Credits</span>
                            <span style="font-size: 13px; color: #10b981; font-weight: 700;">৳{{ number_format($assignment->program->price ?? 0, 2) }}</span>
                        </div>
                    </div>

                    <!-- Available Sections Grid Matrix -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 12px;">
                        <div class="section-card" 
                             data-id="{{ $assignment->id }}"
                             data-code="{{ $assignment->program->code ?? '' }}"
                             data-schedule="{{ $assignment->schedule_time }}"
                             style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; position: relative; transition: all 0.2s; background: #fff;">
                            
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                               <span style="font-size: 14px; font-weight: 700; color: #1e293b;">
                                 {{ str_contains(strtolower($assignment->section_name), 'section') ? $assignment->section_name : 'Section ' . $assignment->section_name }}
                               </span>
                                <span style="font-size: 11px; color: #94a3b8; font-weight: 500;">Active Matrix Slot</span>
                            </div>
                            
                            <p style="margin: 2px 0; font-size: 12px; color: #475569; font-weight: 500;">
                                ⏰ Scheduled: {{ $assignment->schedule_time }} ({{ $assignment->academicPeriod->name ?? 'Current Term' }})
                            </p>
                            <p style="margin: 2px 0; font-size: 12px; color: #64748b;">👤 Prof. {{ $assignment->faculty->name ?? 'Assigned Instructor' }}</p>
                            
                            @php
                                $isAlreadyInDraft = $currentDraft->contains('course_assignment_id', $assignment->id);
                            @endphp

                            @if($isAlreadyInDraft)
                                <button disabled style="margin-top: 10px; width: 100%; background: #cbd5e1; color: #64748b; border: none; padding: 8px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: not-allowed;">
                                    Already Added
                                </button>
                            @else
                                <button onclick="trySelectSection(this)" style="margin-top: 10px; width: 100%; background: #4f46e5; color: white; border: none; padding: 8px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; transition: background 0.2s;">
                                    Add Section
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Right Pane: Live Saved Dynamic Draft Schedule Routine Grid View -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; position: sticky; top: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
            <h3 style="margin: 0 0 4px 0; font-size: 16px; font-weight: 800; color: #1e293b;">Draft Schedule View</h3>
            <p style="margin: 0 0 16px 0; font-size: 12px; color: #64748b; font-weight: 500;">Live conflicts evaluation window parameters.</p>

            @php $totalDraftPrice = 0; @endphp

            <div id="draftContainer" style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 16px;">
                @forelse($currentDraft as $draftItem)
                    @php 
                        $itemPrice = $draftItem->courseAssignment->program->price ?? 0;
                        $totalDraftPrice += $itemPrice;
                    @endphp
                    <div class="draft-item" 
                         data-schedule="{{ $draftItem->courseAssignment->schedule_time ?? '' }}"
                         style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center;">
                        <div style="max-width: 70%;">
                            <strong style="font-size: 13px; color: #1e293b; display: block;">
                                {{ $draftItem->courseAssignment->program->code ?? '' }} - {{ $draftItem->courseAssignment->program->name ?? '' }} (Section {{ $draftItem->courseAssignment->section_name ?? 'A' }})
                            </strong>
                            <span style="font-size: 11px; color: #64748b;">{{ $draftItem->courseAssignment->schedule_time ?? '' }}</span>
                        </div>
                        {{-- UPDATED: Added individual item row price display tracking --}}
                        <div style="text-align: right;">
                            <span style="font-size: 13px; color: #10b981; font-weight: 700; display: block;">৳{{ number_format($itemPrice, 2) }}</span>
                        </div>
                    </div>
                @empty
                    <p id="emptyDraftMsg" style="font-size: 13px; color: #94a3b8; text-align: center; padding: 20px 0;">No sections added to your draft workspace yet.</p>
                @endforelse
            </div>

            {{-- UPDATED: Dynamic calculation block checking running totals inside active layout panel --}}
          {{-- Under the total tuition estimation panel --}}
            @if($currentDraft->isNotEmpty())
                <div style="border-top: 2px dashed #e2e8f0; padding-top: 14px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <span style="font-size: 14px; font-weight: 700; color: #475569;">Total Tuition Estimate:</span>
                    <strong style="font-size: 18px; color: #10b981; font-weight: 800;">৳{{ number_format($totalDraftPrice, 2) }}</strong>
                </div>

                <button onclick="submitFinalRegistration(this)" style="width: 100%; background: #10b981; color: white; border: none; padding: 12px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; transition: background 0.2s;">
                    🔒 Confirm Advising Registration
                </button>
            @endif
        </div>
    </div>
</div>

<script>
   function trySelectSection(buttonElement) {
    const card = buttonElement.closest('.section-card');
    const assignmentId = card.getAttribute('data-id');

    buttonElement.innerText = "Processing...";
    buttonElement.disabled = true;

    fetch("{{ route('student.registration.add') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ course_assignment_id: assignmentId })
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'Validation error encountered.');
        
        alert('🎉 ' + data.message);
        location.reload(); 
    })
    .catch(error => {
        alert('Error: ' + error.message);
        buttonElement.innerText = "Add Section";
        buttonElement.disabled = false;
    });
}

function submitFinalRegistration(buttonElement) {
    if(!confirm("Are you sure you want to lock in these sections? This will generate your academic invoice layout billing entries.")) return;

    buttonElement.innerText = "Locking Routine Slots...";
    buttonElement.disabled = true;

    fetch("{{ route('student.registration.checkout') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        }
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw new Error(data.message);
        
        alert('🚀 ' + data.message);
        window.location.href = "{{ route('student.ledger.index') }}";
    })
    .catch(error => {
        alert('Error: ' + error.message);
        buttonElement.innerText = "🔒 Confirm Advising Registration";
        buttonElement.disabled = false;
    });
}
</script>
@endsection