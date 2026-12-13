<style>
    /* ===== PROFESSIONAL DESIGN SYSTEM — SIDEBAR ===== */
    :root {
        --bg-950: #0f0b0c;
        --bg-900: #16100f;
        --bg-800: #1e1615;
        --bg-700: #271d1c;

        --rose-300: #f0b3ba;
        --rose-400: #e58e97;
        --rose-500: #d4a0a7;
        --rose-600: #b76e79;
        --rose-700: #9a5560;

        --text-primary:   #f7eef0;
        --text-secondary: #d4c0c2;
        --text-muted:     #a88f91;
        --text-dim:       #7a6062;

        --space-1: 0.25rem;
        --space-2: 0.5rem;
        --space-3: 0.75rem;
        --space-4: 1rem;
        --space-5: 1.5rem;
        --space-6: 2rem;

        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-pill: 9999px;

        --shadow-sm: 0 1px 2px rgba(0,0,0,0.3);
        --shadow-md: 0 4px 16px rgba(0,0,0,0.35);

        --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
        --duration-base: 300ms;

        --font-sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
        --font-serif: 'Fraunces', Georgia, serif;
    }

    /* ===== SIDEBAR CONTAINER ===== */
    .sas-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 270px;
        padding: var(--space-5) var(--space-4);
        background: rgba(22,16,15,0.95);
        backdrop-filter: blur(24px) saturate(180%);
        -webkit-backdrop-filter: blur(24px) saturate(180%);
        border-right: 1px solid rgba(212,160,167,0.1);
        display: flex;
        flex-direction: column;
        z-index: 1000;
        overflow-y: auto;
        font-family: var(--font-sans);
    }
    .sas-sidebar::-webkit-scrollbar { width: 6px; }
    .sas-sidebar::-webkit-scrollbar-track { background: transparent; }
    .sas-sidebar::-webkit-scrollbar-thumb {
        background: rgba(212,160,167,0.2);
        border-radius: var(--radius-pill);
    }

    .sas-sidebar::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 80% 40% at 20% 0%, rgba(212,160,167,0.08), transparent 60%),
            radial-gradient(ellipse 60% 30% at 80% 100%, rgba(138,165,184,0.05), transparent 60%);
        pointer-events: none;
        z-index: -1;
    }

    /* ===== LOGO ===== */
    .sas-logo-box {
        padding: var(--space-3) var(--space-3) var(--space-5);
        margin-bottom: var(--space-5);
        border-bottom: 1px solid rgba(212,160,167,0.1);
    }
    .sas-logo-link {
        display: flex;
        flex-direction: column;
        gap: var(--space-1);
        text-decoration: none;
        transition: all var(--duration-base) var(--ease-out);
    }
    .sas-logo-link:hover { opacity: 0.85; }
    .sas-logo-big {
        font-family: var(--font-serif);
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        letter-spacing: -0.02em;
        line-height: 1;
    }
    .sas-logo-big::after {
        content: '.';
        color: var(--rose-500);
        margin-left: 2px;
    }
    .sas-logo-text {
        font-size: 0.68rem;
        font-weight: 600;
        color: var(--text-muted);
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    /* ===== NAVIGATION ===== */
    .sas-nav {
        display: flex;
        flex-direction: column;
        gap: var(--space-1);
        flex: 1;
        margin-bottom: var(--space-5);
    }
    .sas-nav-link {
        display: flex;
        align-items: center;
        gap: var(--space-3);
        padding: var(--space-3) var(--space-4);
        border-radius: var(--radius-md);
        color: var(--text-secondary);
        font-size: 0.9rem;
        font-weight: 500;
        text-decoration: none;
        transition: all var(--duration-base) var(--ease-out);
        border: 1px solid transparent;
        position: relative;
    }
    .sas-nav-link i {
        font-size: 1.05rem;
        color: var(--text-muted);
        transition: color var(--duration-base) var(--ease-out);
        width: 20px;
        display: inline-flex;
        justify-content: center;
    }
    .sas-nav-link:hover {
        background: rgba(212,160,167,0.06);
        color: var(--text-primary);
        border-color: rgba(212,160,167,0.1);
    }
    .sas-nav-link:hover i { color: var(--rose-400); }

    .sas-nav-link.active {
        background: linear-gradient(135deg, rgba(212,160,167,0.18), rgba(183,110,121,0.12));
        color: var(--rose-300);
        font-weight: 600;
        border-color: rgba(212,160,167,0.2);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.05), 0 2px 8px rgba(0,0,0,0.15);
    }
    .sas-nav-link.active i { color: var(--rose-300); }
    .sas-nav-link.active::before {
        content: '';
        position: absolute;
        left: -1px;
        top: 20%;
        bottom: 20%;
        width: 2px;
        background: linear-gradient(180deg, var(--rose-400), var(--rose-600));
        border-radius: var(--radius-pill);
        box-shadow: 0 0 8px rgba(212,160,167,0.6);
    }

    /* ===== USER BOX ===== */
    .sas-user-box {
        padding-top: var(--space-4);
        border-top: 1px solid rgba(212,160,167,0.1);
        margin-top: auto;
    }
    .sas-user-info {
        display: flex;
        align-items: center;
        gap: var(--space-3);
        padding: var(--space-3);
        margin-bottom: var(--space-3);
        background: rgba(212,160,167,0.05);
        border-radius: var(--radius-md);
        border: 1px solid rgba(212,160,167,0.1);
        transition: all var(--duration-base) var(--ease-out);
    }
    .sas-user-info:hover {
        background: rgba(212,160,167,0.08);
        border-color: rgba(212,160,167,0.18);
    }
    .sas-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--rose-600), var(--rose-700));
        color: var(--bg-950);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--font-serif);
        font-size: 1rem;
        font-weight: 700;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(183,110,121,0.3);
    }
    .sas-user-name {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-primary);
        line-height: 1.2;
        margin-bottom: 2px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .sas-user-email {
        font-size: 0.7rem;
        color: var(--text-muted);
        line-height: 1.2;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* ===== LOGOUT BUTTON ===== */
    .sas-logout-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: var(--space-2);
        width: 100%;
        padding: var(--space-3) var(--space-4);
        border-radius: var(--radius-md);
        border: 1px solid rgba(212,160,167,0.25);
        background: rgba(212,160,167,0.08);
        backdrop-filter: blur(16px) saturate(180%);
        color: var(--text-secondary);
        font-family: var(--font-sans);
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all var(--duration-base) var(--ease-out);
        text-decoration: none;
    }
    .sas-logout-btn:hover {
        background: rgba(212,160,167,0.16);
        border-color: var(--rose-500);
        color: var(--rose-200);
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    /* ===== MOBILE RESPONSIVE (Offcanvas) ===== */
    @media (max-width: 991px) {
        /* When inside the mobile offcanvas, reset the fixed positioning */
        .offcanvas-body .sas-sidebar {
            position: static;
            width: 100%;
            height: 100%;
            padding: var(--space-4) var(--space-3);
            border-right: none;
            background: transparent;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
            overflow-y: visible;
        }
        .offcanvas-body .sas-sidebar::before {
            display: none; /* Remove double glow on mobile */
        }
    }
</style>

<aside class="sas-sidebar" id="sasSidebar">

    {{-- Logo --}}
    <div class="sas-logo-box">
        <a href="{{ route('dashboard') }}" class="sas-logo-link">
            <span class="sas-logo-big">SAS</span>
            <span class="sas-logo-text">Student Attendance</span>
        </a>
    </div>

    {{-- Navigation (Only show to logged-in users) --}}
    <nav class="sas-nav">
        @auth
            <a href="{{ route('dashboard') }}" class="sas-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('class-rooms.index') }}" class="sas-nav-link {{ request()->routeIs('class-rooms.*') ? 'active' : '' }}">
                <i class="bi bi-door-open"></i> Classes
            </a>
            <a href="{{ route('students.index') }}" class="sas-nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Students
            </a>
            <a href="{{ route('attendances.index') }}" class="sas-nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Attendance
            </a>
            <a href="{{ route('reports.index') }}" class="sas-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i> Reports
            </a>
        @endauth
    </nav>

    {{-- User Info + Logout --}}
    <div class="sas-user-box mt-auto">
        @auth
            {{-- Logged In User Section --}}
            <div class="sas-user-info">
                <div class="sas-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div style="min-width: 0; flex: 1;">
                    <div class="sas-user-name">{{ Auth::user()->name }}</div>
                    <div class="sas-user-email">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sas-logout-btn">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        @else
            {{-- Guest Section --}}
            <div style="background: rgba(212,160,167,0.05); border-radius: var(--radius-md); border: 1px solid rgba(212,160,167,0.1); padding: var(--space-4);">
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: var(--space-3); text-align: center;">
                    Log in to access the dashboard.
                </p>
                <a href="{{ route('login') }}" class="sas-logout-btn" style="background: linear-gradient(135deg, var(--rose-600), var(--rose-700)); color: var(--bg-950); border: none; margin-bottom: var(--space-2);">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
                <a href="{{ url('/') }}" class="sas-logout-btn">
                    <i class="bi bi-house-door"></i> Back to Home
                </a>
            </div>
        @endauth
    </div>

</aside>