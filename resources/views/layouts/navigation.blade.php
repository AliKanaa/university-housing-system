{{-- <nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('sakan aljami') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav> --}}


<nav x-data="{ open: false }" style="
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 1000;
    background: rgba(15,12,41,0.82);
    backdrop-filter: blur(20px) saturate(160%);
    -webkit-backdrop-filter: blur(20px) saturate(160%);
    border-bottom: 1px solid rgba(99,102,241,0.2);
    font-family: 'Tajawal', sans-serif;
    direction: rtl;
">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;700;800&display=swap');

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Brand */
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .nav-brand-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 3px 14px rgba(99,102,241,0.45);
            flex-shrink: 0;
        }
        .nav-brand-icon svg {
            width: 19px; height: 19px;
            stroke: #fff; fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }
        .nav-brand-text {
            font-size: .95rem;
            font-weight: 800;
            color: #c7d2fe;
            letter-spacing: .01em;
        }

        /* Nav link */
        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: .85rem;
            font-weight: 600;
            color: rgba(180,170,240,.75);
            text-decoration: none;
            transition: background .2s, color .2s;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(99,102,241,.15);
            color: #a5b4fc;
        }
        .nav-link svg {
            width: 15px; height: 15px;
            stroke: currentColor; fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        /* Right side */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* User dropdown trigger */
        .nav-user-btn {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 6px 14px 6px 10px;
            background: rgba(99,102,241,.1);
            border: 1px solid rgba(99,102,241,.22);
            border-radius: 30px;
            cursor: pointer;
            transition: background .22s, border-color .22s;
            color: #c7d2fe;
            font-family: 'Tajawal', sans-serif;
            font-size: .85rem;
            font-weight: 600;
        }
        .nav-user-btn:hover {
            background: rgba(99,102,241,.2);
            border-color: rgba(99,102,241,.4);
        }
        .nav-avatar {
            width: 28px; height: 28px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .72rem;
            font-weight: 800;
            color: #fff;
            flex-shrink: 0;
        }
        .nav-user-btn .chevron {
            width: 14px; height: 14px;
            stroke: rgba(165,160,220,.6); fill: none;
            stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;
            transition: transform .22s;
        }
        .nav-user-btn[aria-expanded="true"] .chevron {
            transform: rotate(180deg);
        }

        /* Dropdown panel */
        .nav-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            left: 20px;
            min-width: 200px;
            background: rgba(20,17,50,.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(99,102,241,.2);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 16px 48px rgba(0,0,0,.5);
            animation: dd-in .2s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes dd-in {
            from { opacity:0; transform:translateY(-8px) scale(.97) }
            to   { opacity:1; transform:translateY(0) scale(1) }
        }

        .nav-dd-user {
            padding: 14px 16px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }
        .nav-dd-user .name {
            font-size: .85rem;
            font-weight: 700;
            color: #fff;
        }
        .nav-dd-user .email {
            font-size: .72rem;
            color: rgba(165,160,220,.55);
            margin-top: 2px;
        }

        .nav-dd-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 16px;
            font-size: .85rem;
            font-weight: 600;
            color: rgba(180,170,240,.8);
            text-decoration: none;
            transition: background .18s, color .18s;
            cursor: pointer;
            width: 100%;
            background: none;
            border: none;
            font-family: 'Tajawal', sans-serif;
            direction: rtl;
        }
        .nav-dd-item:hover {
            background: rgba(99,102,241,.12);
            color: #a5b4fc;
        }
        .nav-dd-item svg {
            width: 15px; height: 15px;
            stroke: currentColor; fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
            flex-shrink: 0;
        }
        .nav-dd-item.logout {
            color: rgba(248,113,113,.8);
            border-top: 1px solid rgba(255,255,255,.06);
        }
        .nav-dd-item.logout:hover {
            background: rgba(248,113,113,.1);
            color: #fca5a5;
        }

        /* Hamburger (mobile) */
        .nav-hamburger {
            display: none;
            align-items: center;
            justify-content: center;
            width: 38px; height: 38px;
            background: rgba(99,102,241,.1);
            border: 1px solid rgba(99,102,241,.2);
            border-radius: 10px;
            cursor: pointer;
        }
        .nav-hamburger svg {
            width: 20px; height: 20px;
            stroke: #a5b4fc; fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        /* Mobile drawer */
        .nav-mobile {
            border-top: 1px solid rgba(99,102,241,.15);
            padding: 12px 20px 16px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .nav-mobile-user {
            padding: 10px 12px 14px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            margin-bottom: 6px;
        }
        .nav-mobile-user .name { font-size:.88rem;font-weight:700;color:#fff }
        .nav-mobile-user .email { font-size:.73rem;color:rgba(165,160,220,.5);margin-top:2px }

        @media (max-width: 640px) {
            .nav-desktop { display: none !important; }
            .nav-hamburger { display: flex; }
        }
        @media (min-width: 641px) {
            .nav-mobile-section { display: none !important; }
        }
    </style>

    <div class="nav-inner">
        {{-- Brand --}}
        <a href="{{ route('dashboard') }}" class="nav-brand">
            <div class="nav-brand-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2m-2 0h-2M9 7h1m-1 4h1m4-4h1m-1 4h1M9 15h6"/>
                </svg>
            </div>
            <span class="nav-brand-text">السكن الجامعي</span>
        </a>

        {{-- Desktop nav --}}
        <div class="nav-right nav-desktop" style="position:relative">

            {{-- Dashboard link --}}
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                لوحة التحكم
            </a>

            {{-- User dropdown --}}
            <div style="position:relative" x-data="{ ddOpen: false }">
                <button class="nav-user-btn" @click="ddOpen = !ddOpen" :aria-expanded="ddOpen">
                    <div class="nav-avatar">{{ mb_substr(Auth::user()->name, 0, 1) }}</div>
                    {{ Auth::user()->name }}
                    <svg class="chevron" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                <div class="nav-dropdown" x-show="ddOpen" @click.outside="ddOpen = false" x-cloak>
                    <div class="nav-dd-user">
                        <div class="name">{{ Auth::user()->name }}</div>
                        <div class="email">{{ Auth::user()->email }}</div>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="nav-dd-item">
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        الملف الشخصي
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-dd-item logout">
                            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            تسجيل الخروج
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Hamburger (mobile) --}}
        <button class="nav-hamburger" @click="open = !open">
            <svg viewBox="0 0 24 24">
                <path :class="{'hidden': open}" d="M4 6h16M4 12h16M4 18h16"/>
                <path :class="{'hidden': !open}" class="hidden" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Mobile drawer --}}
    <div class="nav-mobile-section nav-mobile" :class="{'hidden': !open}">
        <div class="nav-mobile-user">
            <div class="name">{{ Auth::user()->name }}</div>
            <div class="email">{{ Auth::user()->email }}</div>
        </div>

        <a href="{{ route('dashboard') }}" class="nav-dd-item">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            لوحة التحكم
        </a>

        <a href="{{ route('profile.edit') }}" class="nav-dd-item">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            الملف الشخصي
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-dd-item logout">
                <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                تسجيل الخروج
            </button>
        </form>
    </div>

</nav>
