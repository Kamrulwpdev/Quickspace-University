@extends('layouts.admin')

@section('title', 'Academic Admission Intake Form')

@push('styles')
<style>
    .form-container-card { background: var(--card-bg); border-radius: 20px; padding: 32px; border: 1px solid var(--border-smooth); box-shadow: var(--shadow-sm); width: 100%; max-width: 850px; margin: 0 auto; }
    .form-section-header { border-bottom: 1px solid var(--border-smooth); padding-bottom: 16px; margin-bottom: 24px; }
    
    .form-grid-layout { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 24px; }
    .full-width-field { grid-column: span 2; }
    
    .field-group-wrapper { display: flex; flex-direction: column; gap: 6px; }
    .field-label { font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
    
    .input-element { padding: 12px 16px; border: 1px solid var(--border-smooth); border-radius: 10px; font-size: 14px; color: var(--text-main); outline: none; background: #ffffff; transition: all 0.2s; }
    .input-element:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15); }
    
    .doc-vault-uploader { border: 2px dashed #cbd5e1; border-radius: 12px; padding: 20px; text-align: center; background: #f8fafc; cursor: pointer; transition: all 0.2s; position: relative; }
    .doc-vault-uploader:hover { border-color: #4f46e5; background: #f5f3ff; }
    .doc-vault-uploader.uploaded { border-color: #10b981; background: #f0fdf4; }
    
    .btn-action-save { background: #f1f5f9; color: #475569; border: 1px solid var(--border-smooth); padding: 12px 24px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s; text-decoration: none; }
    .btn-action-submit { background: #4f46e5; color: #ffffff; border: none; padding: 12px 28px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; transition: all 0.2s; }
    .btn-action-submit:hover { background: #4338ca; }
</style>
@endpush

@section('content')
    <div style="margin-bottom: 32px; text-align: center;">
        <h2 style="font-size: 26px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px;">University Admission Pipeline</h2>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">Complete your academic parameter profiles and credential uploads accurately</p>
    </div>

    <div class="form-container-card">
        <form action="{{ route('admissions.portal.apply.store') }}" method="POST" id="admission-application-form">
            @csrf

            <!-- Section 1: Academic Intent -->
            <div class="form-section-header">
                <h3 style="font-size: 16px; font-weight: 700; color: #1e293b;">1. Target Academic Alignment</h3>
            </div>
            
            <div class="form-grid-layout">
                <div class="field-group-wrapper">
                    <label class="field-label">Intended Academic Program</label>
                    <select name="intended_program" class="input-element" required>
                        <option value="">Select Target Course</option>
                        @if(isset($programs) && $programs->count() > 0)
                            @foreach($programs as $program)
                                <option value="{{ $program->name }}" {{ old('intended_program', $application->intended_program ?? '') == $program->name ? 'selected' : '' }}>
                                    {{ $program->name }}
                                </option>
                            @endforeach
                        @else
                            <!-- Fallback default programs in case database variable is missing or empty -->
                            <option value="B.Sc. in Computer Science" {{ old('intended_program', $application->intended_program ?? '') == 'B.Sc. in Computer Science' ? 'selected' : '' }}>B.Sc. in Computer Science & Engineering</option>
                            <option value="Bachelor of Business Administration" {{ old('intended_program', $application->intended_program ?? '') == 'Bachelor of Business Administration' ? 'selected' : '' }}>Bachelor of Business Administration (BBA)</option>
                            <option value="B.Sc. in Electrical Engineering" {{ old('intended_program', $application->intended_program ?? '') == 'B.Sc. in Electrical Engineering' ? 'selected' : '' }}>B.Sc. in Electrical Engineering</option>
                        @endif
                    </select>
                </div>
                
                <div class="field-group-wrapper">
                    <label class="field-label">Target Admission Semester</label>
                    <select name="academic_semester" class="input-element" required>
                        <option value="Fall 2026" {{ old('academic_semester', $application->academic_semester ?? '') == 'Fall 2026' ? 'selected' : '' }}>Fall Intake 2026</option>
                        <option value="Spring 2027" {{ old('academic_semester', $application->academic_semester ?? '') == 'Spring 2027' ? 'selected' : '' }}>Spring Intake 2027</option>
                    </select>
                </div>
            </div>

            <!-- Section 2: Personal Particulars -->
            <div class="form-section-header">
                <h3 style="font-size: 16px; font-weight: 700; color: #1e293b;">2. Applicant Identity Metrics</h3>
            </div>

            <div class="form-grid-layout">
                <div class="field-group-wrapper">
                    <label class="field-label">Full Legal Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $application->full_name ?? $user->name) }}" class="input-element" placeholder="John Doe" required>
                </div>

                <div class="field-group-wrapper">
                    <label class="field-label">Contact Phone Number</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $application->phone_number ?? '') }}" class="input-element" placeholder="+8801xxxxxxxxx" required>
                </div>

                <div class="field-group-wrapper">
                    <label class="field-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $application->date_of_birth ?? '') }}" class="input-element" required>
                </div>

                <div class="field-group-wrapper full-width-field">
                    <label class="field-label">Permanent Residential Address</label>
                    <textarea name="permanent_address" class="input-element" style="height: 80px; resize: none;" placeholder="Provide street address details completely..." required>{{ old('permanent_address', $application->permanent_address ?? '') }}</textarea>
                </div>
            </div>

            <!-- Section 3: Document Vault Management Placeholder -->
            <div class="form-section-header">
                <h3 style="font-size: 16px; font-weight: 700; color: #1e293b;">3. Verification Credential Vault</h3>
                <p style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">Upload required documents (PDF, JPG, PNG up to 5MB) before submission.</p>
            </div>

            <div class="form-grid-layout" style="margin-bottom: 32px;">
                <div class="field-group-wrapper">
                    <label class="field-label">Academic Transcripts</label>
                    <div id="box-transcript" class="doc-vault-uploader {{ !empty($application->academic_transcript_path) ? 'uploaded' : '' }}" onclick="triggerUpload('transcript')">
                        <i id="icon-transcript" class="fa-solid {{ !empty($application->academic_transcript_path) ? 'fa-circle-check' : 'fa-file-pdf' }}" style="font-size: 20px; color: {{ !empty($application->academic_transcript_path) ? '#10b981' : '#94a3b8' }}; margin-bottom: 4px; display:block;"></i>
                        <span id="text-transcript" style="font-size: 12px; font-weight: 600; color: {{ !empty($application->academic_transcript_path) ? '#065f46' : '#64748b' }};">
                            {{ !empty($application->academic_transcript_path) ? '✓ Transcript Uploaded' : 'Upload Transcripts' }}
                        </span>
                    </div>
                </div>

                <div class="field-group-wrapper">
                    <label class="field-label">Identity Proof (Passport/NID)</label>
                    <div id="box-identity" class="doc-vault-uploader {{ !empty($application->identity_proof_path) ? 'uploaded' : '' }}" onclick="triggerUpload('identity')">
                        <i id="icon-identity" class="fa-solid {{ !empty($application->identity_proof_path) ? 'fa-circle-check' : 'fa-id-card' }}" style="font-size: 20px; color: {{ !empty($application->identity_proof_path) ? '#10b981' : '#94a3b8' }}; margin-bottom: 4px; display:block;"></i>
                        <span id="text-identity" style="font-size: 12px; font-weight: 600; color: {{ !empty($application->identity_proof_path) ? '#065f46' : '#64748b' }};">
                            {{ !empty($application->identity_proof_path) ? '✓ Identity Docs Uploaded' : 'Upload Identity Docs' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Interaction Form Submissions Footer -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-smooth); padding-top: 24px;">
                <button type="submit" name="save_draft" class="btn-action-save">Save Progress Draft</button>
                <button type="submit" name="submit_final" class="btn-action-submit">Lock & Submit Application</button>
            </div>
        </form>
    </div>

    <!-- Hidden native inputs for asynchronous media parsing -->
    <input type="file" id="async-transcript-input" style="display: none;" onchange="executeVaultUpload('transcript')">
    <input type="file" id="async-identity-input" style="display: none;" onchange="executeVaultUpload('identity')">

    <script>
        function triggerUpload(type) {
            document.getElementById(`async-${type}-input`).click();
        }

        function executeVaultUpload(type) {
            const fileInput = document.getElementById(`async-${type}-input`);
            if(!fileInput.files.length) return;

            const formData = new FormData();
            formData.append('file', fileInput.files[0]);
            formData.append('document_type', type);
            formData.append('_token', '{{ csrf_token() }}');

            // Visual feedback indicator update to running
            const textElement = document.getElementById(`text-${type}`);
            const iconElement = document.getElementById(`icon-${type}`);
            const boxElement = document.getElementById(`box-${type}`);
            
            textElement.innerText = "Uploading data...";
            textElement.style.color = "#64748b";
            iconElement.className = "fa-solid fa-spinner fa-spin";
            iconElement.style.color = "#4f46e5";

            fetch("{{ route('admissions.portal.documents.upload') }}", {
                method: "POST",
                body: formData
            })
            .then(async res => {
                const contentType = res.headers.get("content-type");
                
                // If response is HTML, read it as text and throw an explicit error
                if (contentType && contentType.includes("text/html")) {
                    const htmlError = await res.text();
                    throw new Error("HTML_RESPONSE: " + htmlError);
                }
                
                if (!res.ok) {
                    const errText = await res.text();
                    throw new Error(errText || 'Server Error');
                }
                
                return res.json();
            })
            .then(data => {
                if(data.success) {
                    boxElement.classList.add('uploaded');
                    iconElement.className = "fa-solid fa-circle-check";
                    iconElement.style.color = "#10b981";
                    textElement.innerText = type === 'transcript' ? '✓ Transcript Uploaded' : '✓ Identity Docs Uploaded';
                    textElement.style.color = "#065f46";
                } else {
                    alert(data.error || 'Upload error encountered.');
                    resetUploaderBox(type);
                }
            })
            .catch((error) => {
                console.error(error);
                
                // If it's a raw HTML error page, extract a clean snippet or show it clearly
                if (error.message.includes("HTML_RESPONSE: ")) {
                    const cleanMsg = error.message.replace("HTML_RESPONSE: ", "");
                    // Extracts the clean exception title from Laravel Ignition if available
                    const match = cleanMsg.match(/<title>([\s\S]*?)<\/title>/);
                    const title = match ? match[1] : "Laravel Framework Exception Encountered";
                    alert('Upload Failed (Server Error):\n' + title.trim());
                } else {
                    alert('Upload failed: ' + error.message.substring(0, 300));
                }
                
                resetUploaderBox(type);
            });
        }

        function resetUploaderBox(type) {
            const textElement = document.getElementById(`text-${type}`);
            const iconElement = document.getElementById(`icon-${type}`);
            const boxElement = document.getElementById(`box-${type}`);
            
            boxElement.classList.remove('uploaded');
            iconElement.style.color = "#94a3b8";
            if(type === 'transcript') {
                iconElement.className = "fa-solid fa-file-pdf";
                textElement.innerText = "Upload Transcripts";
            } else {
                iconElement.className = "fa-solid fa-id-card";
                textElement.innerText = "Upload Identity Docs";
            }
            textElement.style.color = "#64748b";
        }
    </script>
@endsection