<aside class="sidebar">
    <!-- Sidebar Brand Header Layout -->
    <div class="sidebar-brand" style="display: flex; align-items: center; gap: 12px; padding: 20px;">
        @php 
            $sysLogo = \App\Models\SystemSetting::where('key', 'app_brand_logo')->value('value');
            $sysName = \App\Models\SystemSetting::where('key', 'app_brand_name')->value('value') ?? 'QuickpaceHub';
        @endphp

        @if($sysLogo && file_exists(public_path($sysLogo)))
            <!-- Dynamic Uploaded Graphical Logo Asset -->
            <img src="{{ asset($sysLogo) }}" alt="Logo" style="height: 32px; width: 32px; object-fit: contain;">
        @else
            <!-- Fallback Default App Icon Badge -->
            <div style="height: 32px; width: 32px; background: #4f46e5; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 700; border-radius: 8px;">
                {{ strtoupper(substr($sysName, 0, 1)) }}
            </div>
        @endif

        <!-- Dynamic System Text Title Name -->
        <span style="font-weight: 700; font-size: 18px; color: #ffffff;">{{ $sysName }}</span>
    </div>
        
    <!-- ==========================================================================
       ROLE 1: SUPERADMIN / GLOBAL MASTER MANAGEMENT
       ========================================================================== -->
    @if(Auth::user()->user_type === 'super_admin')
        <div class="menu-section">
            <p class="menu-title">Main Management</p>
            <a href="{{ route('superadmin.dashboard') }}" class="menu-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid Nav-icon fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('superadmin.schools.index') }}" class="menu-item {{ request()->routeIs('superadmin.schools.*') ? 'active-class-style' : '' }}">
                <i class="fa-solid fa-school"></i>
                <span>Institutions</span>
            </a>
            <a href="{{ route('superadmin.subscriptions') }}" class="menu-item {{ request()->routeIs('superadmin.subscriptions') ? 'active' : '' }}">
                 <i class="fa-solid fa-credit-card"></i>
                <span>Subscriptions</span>
            </a>
            <a href="{{ route('superadmin.finance') }}" class="menu-item {{ request()->routeIs('superadmin.finance') ? 'active' : '' }}">
                <i class="fa-solid fa-wallet"></i>
                <span>Global Finance</span>
            </a>
        </div>

        <div class="menu-section">
            <p class="menu-title">System Settings</p>
           <a href="{{ route('superadmin.profile') }}" class="menu-item {{ request()->routeIs('superadmin.profile') ? 'active' : '' }}">
                <i class="fa-solid fa-user-gear"></i>
                <span>Admin Profile</span>
            </a>
            <a href="{{ route('superadmin.configuration') }}" class="menu-item {{ request()->routeIs('superadmin.configuration') ? 'active' : '' }}">
                <i class="fa-solid fa-sliders"></i>
                <span>Configuration</span>
            </a>
            <a href="{{ route('superadmin.system_logs') }}" class="menu-item {{ request()->routeIs('superadmin.system_logs') ? 'active' : '' }}">
                <i class="fa-solid fa-fingerprint"></i>
                <span>System Logs</span>
            </a>
        </div>

    <!-- ==========================================================================
       ROLE 2: ADMIN MANAGEMENT
       ========================================================================== -->
    @elseif(in_array(Auth::user()->user_type, ['admin', 'school_admin']))
        <div class="menu-section">
            <p class="menu-title">Institution Management</p>
            
            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard Hub</span>
            </a>

            <a href="{{ route('admin.admissions.index') }}" class="menu-item {{ request()->routeIs('admin.admissions.*') ? 'active' : '' }}">
                <i class="fa-solid fa-folder-open"></i>
                <span>Admission Files</span>
            </a>

            <a href="{{ route('admin.students.index') }}" class="menu-item {{ request()->routeIs('admin.students.index') || request()->routeIs('admin.students.show') ? 'active' : '' }}">
                <i class="fa-solid fa-address-book"></i>
                <span>Student Registry</span>
            </a>
        </div>

        <!-- ACADEMIC OPERATIONS -->
        <div class="menu-section">
            <p class="menu-title">Academic Operations</p>

            <!-- Collapsible Dropdown: Programs & Tracks Parent Node -->
            <div class="menu-dropdown-wrapper">
                <a href="javascript:void(0)" onclick="toggleAcademicMenu(event)" class="menu-item {{ request()->routeIs('admin.academics.programs.*') || request()->routeIs('admin.faculty.assignments.*') || request()->routeIs('admin.academics.periods.*') ? 'active' : '' }}" style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>Programs & Tracks</span>
                    </div>
                    <i id="academicChevron" class="fa-solid fa-chevron-right" style="font-size: 11px; transition: transform 0.2s ease; {{ request()->routeIs('admin.academics.programs.*') || request()->routeIs('admin.faculty.assignments.*') || request()->routeIs('admin.academics.periods.*') ? 'transform: rotate(90deg);' : '' }}"></i>
                </a>

                <!-- Nested Dropdown Menu Matrix Container -->
                <div id="academicSubmenu" style="{{ request()->routeIs('admin.academics.programs.*') || request()->routeIs('admin.faculty.assignments.*') || request()->routeIs('admin.academics.periods.*') ? 'display: block;' : 'display: none;' }} padding-left: 20px; margin-top: 2px;">
                    
                    <!-- Submenu Link 1: Program Registry -->
                    <a href="{{ route('admin.academics.programs.index') }}" class="menu-item {{ request()->routeIs('admin.academics.programs.*') ? 'active' : '' }}" style="font-size: 13px; padding: 8px 16px; display: flex; align-items: center; gap: 8px;">
                        <span style="opacity: 0.7;">•</span>
                        <span>Program Registry</span>
                    </a>

                    <!-- Submenu Link 2: Course Assignments Mapping -->
                    <a href="{{ route('admin.faculty.assignments.index') }}" class="menu-item {{ request()->routeIs('admin.faculty.assignments.*') ? 'active' : '' }}" style="font-size: 13px; padding: 8px 16px; display: flex; align-items: center; gap: 8px;">
                        <span style="opacity: 0.7;">•</span>
                        <span>Course Assignments</span>
                    </a>

                    <!-- Submenu Link 3: Enrollment Terms -->
                    <a href="{{ route('admin.academics.periods.index') }}" class="menu-item {{ request()->routeIs('admin.academics.periods.*') ? 'active' : '' }}" style="font-size: 13px; padding: 8px 16px; display: flex; align-items: center; gap: 8px;">
                        <span style="opacity: 0.7;">•</span>
                        <span>Enrollment Terms</span>
                    </a>
                </div>
            </div>

<!-- Tuition & Finances Dropdown Wrapper Node -->
            <div class="menu-dropdown-wrapper" style="margin-top: 2px;">
                <!-- Parent Option: Tuition & Fees Ledger -->
                <a href="{{ route('admin.students.financials') }}" class="menu-item {{ request()->routeIs('admin.students.financials') ? 'active' : '' }}" style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span>Tuition & Fees Ledger</span>
                    </div>
                </a>
                
                <!-- Child Submenu Block: Online Payments Navigation Link -->
                <div style="padding-left: 20px; margin-top: 2px;">
                    <a href="{{ route('admin.students.online_payments') }}" class="menu-item {{ request()->routeIs('admin.students.online_payments') ? 'active' : '' }}" style="font-size: 13px; padding: 8px 16px; display: flex; align-items: center; gap: 8px;">
                        <span style="opacity: 0.7;">•</span>
                        <span>Online Payment</span>
                    </a>
                </div>
            </div>

            <!-- Core Admin Faculty Roster Node -->
            <a href="{{ route('admin.faculty.index') }}" class="menu-item {{ request()->routeIs('admin.faculty.*') && !request()->routeIs('admin.faculty.assignments.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chalkboard-user"></i>
                <span>Faculty Roster</span>
            </a>
        </div>
        
    <!-- ==========================================================================
       ROLE 3: ADMISSION APPLICANT MANAGEMENT
       ========================================================================== -->
    @elseif(Auth::user()->user_type === 'applicant')
        <div class="menu-section">
            <p class="menu-title">Admission Portal</p>
            
            <a href="{{ route('admissions.portal.dashboard') }}" class="menu-item {{ request()->routeIs('admissions.portal.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i>
                <span>Workspace Hub</span>
            </a>

           @if(!Auth::user()->application || Auth::user()->application->status === 'draft')
                <a href="{{ route('admissions.portal.apply') }}" class="menu-item {{ request()->routeIs('admissions.portal.apply') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-signature"></i>
                    <span>Intake Application</span>
                </a>
            @else
                <a href="{{ route('admissions.portal.status') }}" class="menu-item {{ request()->routeIs('admissions.portal.status') ? 'active' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Track Progress</span>
                </a>
                
                <a href="{{ route('admissions.portal.apply.edit') }}" class="menu-item {{ request()->routeIs('admissions.portal.apply.edit') ? 'active' : '' }}">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Edit Application</span>
                </a>
            @endif

            <a href="{{ route('admissions.portal.profile') }}" class="menu-item {{ request()->routeIs('admissions.portal.profile') ? 'active' : '' }}">
                <i class="fa-solid fa-user-gear"></i>
                <span>Profile Settings</span>
            </a>
        </div>

    <!-- ==========================================================================
       ROLE 4: ENROLLED STUDENT MANAGEMENT
       ========================================================================== -->
    @elseif(Auth::user()->user_type === 'student')
        <div class="menu-section">
            <p class="menu-title">Student Hub</p>
            
            <a href="{{ route('student.dashboard') }}" class="menu-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Dashboard Hub</span>
            </a>
            
            <a href="{{ route('student.grades.index') }}" class="menu-item {{ request()->routeIs('student.grades.index') ? 'active' : '' }}">
                <i class="fa-solid fa-star"></i>
                <span>Academic Grades</span>
            </a>
            
            <a href="{{ route('student.schedule') }}" class="menu-item">
                <i class="fa-solid fa-calendar-days"></i>
                <span>Class Schedule</span>
            </a>

            <a href="{{ route('student.registration.index') }}" class="menu-item {{ request()->routeIs('student.registration.index') ? 'active' : '' }}">
                <i class="fa-solid fa-book-bookmark"></i>
                <span>Course Registration</span>
            </a>

            <a href="{{ route('student.ledger.index') }}" class="menu-item {{ request()->routeIs('student.ledger.*') ? 'active' : '' }}">
                <i class="fa-solid fa-credit-card"></i>
                <span>Tuition & Ledger</span>
            </a>
        </div>
    @endif

    <!-- Universal Logout Button Component -->
    <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
        @csrf
    </form>
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="menu-item logout-btn" style="margin-top: auto;">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Log out</span>
    </a>
</aside>

<!-- Interaction Dropdown Trigger Engine Matrix -->
<script>
    function toggleAcademicMenu(event) {
        if (event) event.preventDefault();
        const submenu = document.getElementById('academicSubmenu');
        const chevron = document.getElementById('academicChevron');
        
        if (submenu.style.display === 'none' || submenu.style.display === '') {
            submenu.style.display = 'block';
            chevron.style.transform = 'rotate(90deg)';
        } else {
            submenu.style.display = 'none';
            chevron.style.transform = 'rotate(0deg)';
        }
    }
</script>