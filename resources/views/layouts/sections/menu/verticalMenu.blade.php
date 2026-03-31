@php
    $configData = appClasses();
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme shadow-lg" style="background-color: #FFF !important;">

    <!-- ! Hide app brand if navbar-full -->
    @if (!isset($navbarFull))
        <div class="app-brand demo" style="background-color: #003B5C !important; height: 62px;">
            <a href="{{ url('/') }}" class="app-brand-link" data-bs-toggle="tooltip" title="refresh new session">
                <span class="demo">
                    <img src="{{ asset('assets/img/logo/Employee-Management.png') }}" alt="Logo" class="logo-full" style="height: 45px">
                    <img src="{{ asset('assets/img/logo/uiii-logo.png') }}" alt="Logo" class="logo-mini" style="height: 35px; display: none;">
                </span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto" style="color: #fff;">
                <i class="bx menu-toggle-icon d-none d-xl-block fs-4 align-middle"></i>
                <i class="bx bx-x d-block d-xl-none bx-sm align-middle"></i>
            </a>
        </div>
    @endif

    <!-- ! Hide menu divider if navbar-full -->
    @if (!isset($navbarFull))
        <div class="menu-divider mt-0 ">
        </div>
    @endif

    <div class="menu-inner-shadow"></div>

    <div class="container-fluid profile-container text-center mt-3 pb-1">
            @php
                $fullname = session('user')->mapping_employee_user->employee->fullname ?? '-';
                $initial = $fullname && $fullname !== '-' ? collect(explode(' ', $fullname))->map(fn($w) => mb_substr($w,0,1))->join('') : '?';
                $colors = ['#0d3559','#1e88e5','#43a047','#fbc02d','#e53935','#8e24aa','#00897b','#6d4c41'];
                $color = $colors[crc32($initial)%count($colors)];
            @endphp
            <div class="position-relative d-inline-block profile-avatar-wrapper" style="width:80px;height:80px;">
            <img src="{{ session('user')->mapping_employee_user ? minio_url(session('user')->mapping_employee_user->employee->photo_url) : '' }}" alt="Profile Picture" class="profile-img" style="width: 80px; height: 80px; object-fit: cover; object-position: top; @if(!session('user')->mapping_employee_user->employee->photo_url) display:none; @endif" onerror="this.style.display='none';this.parentNode.querySelector('.avatar-fallback').style.display='flex';">
                <span class="avatar-fallback position-absolute top-0 start-0 w-100 h-100 align-items-center justify-content-center rounded-circle" style="display:none;background:{{ $color }};color:#fff;font-weight:bold;font-size:1.5em;user-select:none;">{{ mb_strtoupper(mb_substr($initial,0,2)) }}</span>
            </div>
      <p class="mb-0 profile-text">{{ session('user')->mapping_employee_user->employment_status_history->employee_identify_number ?? 'Nrp Not Available' }}</p>
      <p class="profile-text">{{ session('user')->mapping_employee_user ? session('user')->mapping_employee_user->employee->fullname : 'No Name' }}</p>
    </div>
    <ul class="menu-inner py-1">
        @foreach ($menuData[0]->menu as $menu)
            {{-- adding active and open class if child is active --}}

            {{-- menu headers --}}
            @if (isset($menu->menuHeader))
                <li class="menu-header small text-uppercase">
                    <span class="menu-header-text">{{ $menu->menuHeader }}</span>
                </li>
            @else
                {{-- active menu method --}}
                @php
                    $activeClass = null;
                    $currentRouteName = Route::currentRouteName();

                    if ($currentRouteName === $menu->slug) {
                        $activeClass = 'active';
                    } elseif (isset($menu->submenu)) {
                        if (gettype($menu->slug) === 'array') {
                            foreach ($menu->slug as $slug) {
                                if (str_contains($currentRouteName, $slug) and strpos($currentRouteName, $slug) === 0) {
                                    $activeClass = 'active open';
                                }
                            }
                        } else {
                            if (str_contains($currentRouteName, $menu->slug) and strpos($currentRouteName, $menu->slug) === 0) {
                                $activeClass = 'active open';
                            }
                        }
                    }
                    // dd(lang($menu->name));
                @endphp

                {{-- main menu --}}
                @if (isset($menu->permission)
                    ? (is_array($menu->permission)
                        ? count(array_intersect($menu->permission, session('user')->permission_names)) > 0
                        : in_array($menu->permission, session('user')->permission_names))
                    : true)
                    <li class="menu-item {{ $activeClass }}">
                        <a href="{{ isset($menu->url) ? url($menu->url) : 'javascript:void(0);' }}"
                            class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}"
                            @if (isset($menu->target) and !empty($menu->target)) target="_blank" @endif>
                            @isset($menu->icon)
                                <i class="{{ $menu->icon }}"></i>
                            @endisset
                            <div>{{ isset($menu->name) ? lang($menu->name) : '' }}</div>
                        </a>

                        {{-- submenu --}}
                        @isset($menu->submenu)
                            @include('layouts.sections.menu.submenu', ['menu' => $menu->submenu])
                        @endisset
                    </li>
                @endif
            @endif
        @endforeach
    </ul>

</aside>
