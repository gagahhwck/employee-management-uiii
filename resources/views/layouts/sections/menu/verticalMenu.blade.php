@php
    $configData = appClasses();
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme shadow-lg" style="background-color: #FFF !important;">

    <!-- ! Hide app brand if navbar-full -->
    @if (!isset($navbarFull))
        <div class="app-brand demo" style="background-color: #003B5C !important; height: 62px;">
            <a href="{{ url('/') }}" class="app-brand-link" data-bs-toggle="tooltip" title="refresh new session">
                <span class="demo">
                    <img src="{{ asset('assets/img/logo/Employee-Management.png') }}" alt="Logo" style="height: 45px">
                </span>
            </a>
        </div>
    @endif

    <!-- ! Hide menu divider if navbar-full -->
    @if (!isset($navbarFull))
        <div class="menu-divider mt-0 ">
        </div>
    @endif

    <div class="menu-inner-shadow"></div>

    <div class="container-fluid profile-container text-center mt-3">
      <img src="{{ session('user')->avatar ? minio_url(session('user')->avatar) : asset(Storage::url('noavatar.png')) }}" alt="Profile Picture" class="profile-img" style="width: 80px; height: 80px; object-fit: cover; object-position: top;">
      <p class="mb-0">{{ session('user')->mapping_employee_user->employment_status_history->employee_identify_number ?? 'Nrp Not Available' }}</p>
      <p>{{ session('user')->mapping_employee_user ? session('user')->mapping_employee_user->employee->fullname : 'No Name' }}</p>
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
