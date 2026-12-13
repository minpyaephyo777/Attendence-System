<style>
    /* ===== PROFESSIONAL NAVIGATION BAR — ROSE GOLD + COOL ===== */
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

        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-pill: 9999px;

        --shadow-sm: 0 1px 2px rgba(0,0,0,0.3);
        --shadow-md: 0 4px 16px rgba(0,0,0,0.35);
        --shadow-lg: 0 16px 48px rgba(0,0,0,0.45);

        --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
        --duration-base: 300ms;

        --font-sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
        --font-serif: 'Fraunces', Georgia, serif;
    }

    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&display=swap');

    /* ===== NAV CONTAINER ===== */
    .sas-navbar {
        background: rgba(22,16,15,0.85);
        backdrop-filter: blur(24px) saturate(180%);
        -webkit-backdrop-filter: blur(24px) saturate(180%);
        border-bottom: 1px solid rgba(212,160,167,0.1);
        font-family: var(--font-sans);
        position: relative;
        z-index: 50;
    }
    .sas-navbar::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 100% at 20% 0%, rgba(212,160,167,0.06), transparent 70%),
            radial-gradient(ellipse 40% 100% at 80% 0%, rgba(138,165,184,0.04), transparent 70%);
        pointer-events: none;
    }

    /* ===== LOGO ===== */
    .sas-navbar-logo {
        display: flex;
        align-items: center;
        gap: var(--space-2);
        color: var(--text-primary);
        font-family: var(--font-serif);
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: -0.02em;
        text-decoration: none;
        transition: opacity var(--duration-base) var(--ease-out);
    }
    .sas-navbar-logo:hover { opacity: 0.85; color: var(--text-primary); }
    .sas-navbar-logo i {
        color: var(--rose-400);
        font-size: 1.4rem;
    }
    .sas-navbar-logo .logo-accent { color: var(--rose-500); }

    /* ===== NAV LINKS ===== */
    .sas-navbar-links {
        display: flex;
        align-items: center;
        gap: var(--space-1);
    }
    .sas-navbar-link {
        display: inline-flex;
        align-items: center;
        gap: var(--space-2);
        padding: var(--space-2) var(--space-4);
        border-radius: var(--radius-md);
        color: var(--text-secondary);
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: all var(--duration-base) var(--ease-out);
        border: 1px solid transparent;
        position: relative;
    }
    .sas-navbar-link:hover {
        background: rgba(212,160,167,0.08);
        color: var(--text-primary);
        border-color: rgba(212,160,167,0.12);
    }
    .sas-navbar-link.active {
        background: rgba(212,160,167,0.12);
        color: var(--rose-200);
        border-color: rgba(212,160,167,0.2);
        font-weight: 600;
    }
    .sas-navbar-link.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 20%;
        right: 20%;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--rose-500), transparent);
        border-radius: var(--radius-pill);
    }

    /* ===== USER DROPDOWN ===== */
    .sas-user-trigger {
        display: inline-flex;
        align-items: center;
        gap: var(--space-2);
        padding: var(--space-2) var(--space-3);
        border-radius: var(--radius-md);
        background: rgba(212,160,167,0.06);
        border: 1px solid rgba(212,160,167,0.15);
        color: var(--text-secondary);
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all var(--duration-base) var(--ease-out);
    }
    .sas-user-trigger:hover {
        background: rgba(212,160,167,0.12);
        border-color: rgba(212,160,167,0.25);
        color: var(--text-primary);
    }
    .sas-user-trigger .user-avatar-sm {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--rose-600), var(--rose-700));
        color: var(--bg-950);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--font-serif);
        font-size: 0.8rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .sas-user-trigger svg { color: var(--text-muted); }

    /* ===== DROPDOWN CONTENT ===== */
    .sas-dropdown-content {
        background: rgba(22,16,15,0.98);
        backdrop-filter: blur(24px);
        border: 1px solid rgba(212,160,167,0.15);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        padding: var(--space-2);
    }
    .sas-dropdown-content a,
    .sas-dropdown-content button {
        display: flex;
        align-items: center;
        gap: var(--space-2);
        width: 100%;
        padding: var(--space-2) var(--space-3);
        border-radius: var(--radius-sm);
        color: var(--text-secondary);
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        transition: all var(--duration-base) var(--ease-out);
        text-align: left;
        background: transparent;
        border: none;
        cursor: pointer;
    }
    .sas-dropdown-content a:hover,
    .sas-dropdown-content button:hover {
        background: rgba(212,160,167,0.1);
        color: var(--rose-200);
    }

    /* ===== HAMBURGER ===== */
    .sas-hamburger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: var(--space-2);
        border-radius: var(--radius-md);
        background: transparent;
        border: 1px solid rgba(212,160,167,0.15);
        color: var(--text-primary);
        cursor: pointer;
        transition: all var(--duration-base) var(--ease-out);
    }
    .sas-hamburger:hover {
        background: rgba(212,160,167,0.1);
        border-color: rgba(212,160,167,0.25);
    }

    /* ===== MOBILE MENU ===== */
    .sas-mobile-menu {
        background: rgba(22,16,15,0.98);
        backdrop-filter: blur(24px);
        border-bottom: 1px solid rgba(212,160,167,0.1);
    }
    .sas-mobile-link {
        display: flex;
        align-items: center;
        gap: var(--space-2);
        padding: var(--space-3) var(--space-4);
        color: var(--text-secondary);
        font-size: 0.9rem;
        font-weight: 500;
        text-decoration: none;
        border-radius: var(--radius-md);
        margin: 2px var(--space-2);
        transition: all var(--duration-base) var(--ease-out);
    }
    .sas-mobile-link:hover {
        background: rgba(212,160,167,0.08);
        color: var(--text-primary);
    }
    .sas-mobile-link.active {
        background: rgba(212,160,167,0.12);
        color: var(--rose-200);
        font-weight: 600;
    }

    .sas-mobile-user {
        padding: var(--space-4);
        border-top: 1px solid rgba(212,160,167,0.1);
    }
    .sas-mobile-user .user-name {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-primary);
    }
    .sas-mobile-user .user-email {
        font-size: 0.78rem;
        color: var(--text-muted);
        margin-top: 2px;
    }
    .sas-mobile-logout {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: var(--space-2);
        width: calc(100% - var(--space-4));
        margin: var(--space-3) var(--space-2) 0;
        padding: var(--space-3) var(--space-4);
        border-radius: var(--radius-md);
        border: 1px solid rgba(212,160,167,0.25);
        background: rgba(212,160,167,0.08);
        color: var(--text-secondary);
        font-family: var(--font-sans);
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all var(--duration-base) var(--ease-out);
        text-decoration: none;
    }
    .sas-mobile-logout:hover {
        background: rgba(212,160,167,0.16);
        border-color: var(--rose-500);
        color: var(--rose-200);
    }
</style>

<nav x-data="{ open: false }" class="sas-navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- LEFT: Logo + Desktop Links --}}
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="sas-navbar-logo">
                        <i class="bi bi-calendar-check"></i>
                        <span>SAS<span class="logo-accent">.</span></span>
                    </a>
                </div>

                <div class="hidden sm:flex sas-navbar-links ms-8">
                    <a href="{{ route('dashboard') }}" class="sas-navbar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="{{ route('class-rooms.index') }}" class="sas-navbar-link {{ request()->routeIs('class-rooms.*') ? 'active' : '' }}">
                        <i class="bi bi-door-open"></i> Classes
                    </a>
                    <a href="{{ route('students.index') }}" class="sas-navbar-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Students
                    </a>
                    <a href="{{ route('attendances.index') }}" class="sas-navbar-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i> Attendance
                    </a>
                    <a href="{{ route('reports.index') }}" class="sas-navbar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart"></i> Reports
                    </a>
                </div>
            </div>

            {{-- RIGHT: User Dropdown + Hamburger --}}
            <div class="flex items-center gap-2">
                <div class="hidden sm:flex items-center">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="sas-user-trigger">
                                <span class="user-avatar-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="sas-dropdown-content">
                                <a href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person-circle"></i> Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit">
                                        <i class="bi bi-box-arrow-right"></i> Log Out
                                    </button>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                </div>

                {{-- Hamburger --}}
                <div class="flex sm:hidden">
                    <button @click="open = !open" class="sas-hamburger">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden sas-mobile-menu">
        <div class="pt-2 pb-3">
            <a href="{{ route('dashboard') }}" class="sas-mobile-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('class-rooms.index') }}" class="sas-mobile-link {{ request()->routeIs('class-rooms.*') ? 'active' : '' }}">
                <i class="bi bi-door-open"></i> Classes
            </a>
            <a href="{{ route('students.index') }}" class="sas-mobile-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Students
            </a>
            <a href="{{ route('attendances.index') }}" class="sas-mobile-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Attendance
            </a>
            <a href="{{ route('reports.index') }}" class="sas-mobile-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i> Reports
            </a>
        </div>

        {{-- Mobile User Section --}}
        <div class="sas-mobile-user">
            <div class="d-flex align-items-center gap-2 mb-1">
                <div class="user-avatar-sm" style="width:32px;height:32px;font-size:0.85rem;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-email">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}" class="sas-mobile-link mt-2">
                <i class="bi bi-person-circle"></i> Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sas-mobile-logout">
                    <i class="bi bi-box-arrow-right"></i> Log Out
                </button>
            </form>
        </div>
    </div>
</nav>