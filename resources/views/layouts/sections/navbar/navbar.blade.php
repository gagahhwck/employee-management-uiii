@php
    $containerNav = $containerNav ?? 'container-fluid';

    $searchMenuItems = [];
    $permissionNames = session('user')->permission_names ?? [];

    $appendSearchMenu = function ($menus, $parent = '') use (&$appendSearchMenu, &$searchMenuItems, $permissionNames) {
        if (!is_iterable($menus)) {
            return;
        }

        foreach ($menus as $menu) {
            $hasPermission = isset($menu->permission)
                ? (is_array($menu->permission)
                    ? count(array_intersect($menu->permission, $permissionNames)) > 0
                    : in_array($menu->permission, $permissionNames))
                : true;

            if (!$hasPermission) {
                continue;
            }

            $name = isset($menu->name) ? lang($menu->name) : '';
            $label = trim(($parent ? $parent . ' / ' : '') . $name);

            if (isset($menu->url) && !empty($menu->url) && $menu->url !== 'javascript:void(0);') {
                $url = preg_match('/^https?:\/\//i', $menu->url) ? $menu->url : url($menu->url);
                $searchMenuItems[] = [
                    'label' => $label,
                    'name' => $name,
                    'url' => $url,
                ];
            }

            if (!empty($menu->submenu) && is_iterable($menu->submenu)) {
                $appendSearchMenu($menu->submenu, $label);
            }
        }
    };

    $menuSource = session('menu');

    if (is_object($menuSource) && isset($menuSource->menu)) {
        $menuSource = $menuSource->menu;
    }

    if (empty($menuSource)) {
        if (isset($menuData[0]->menu) && is_iterable($menuData[0]->menu)) {
            $menuSource = $menuData[0]->menu;
        } elseif (isset($menuData[1]->menu) && is_iterable($menuData[1]->menu)) {
            $menuSource = $menuData[1]->menu;
        }
    }

    $appendSearchMenu($menuSource ?? []);
@endphp

<!-- Navbar -->
<nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar" style="background-color:#003B5C !important;">
    <div class="{{ $containerNav }}">

        <!--  Brand demo (display only for navbar-full and hide on below xl) -->
        @if (isset($navbarFull))
            <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4">
                <a href="{{ url('/') }}" class="app-brand-link gap-2">
                    <img src="{{ asset('assets/img/logo/logo-uiii.png') }}" alt="" class="app-brand-img w-px-200">
                    <img src="{{ asset('assets/img/logo/72x72.png') }}" alt=""
                        class="app-brand-img-collapsed w-px-30">
                </a>
                @if (isset($menuHorizontal))
                    <!-- Display menu close icon only for horizontal-menu with navbar-full -->
                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none">
                        <i class="bx bx-x bx-sm align-middle"></i>
                    </a>
                @endif
            </div>
        @endif

        <!-- ! Not required for layout-without-menu -->
        @if (!isset($navbarHideToggle))
            <div
                class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0{{ isset($menuHorizontal) ? ' d-xl-none ' : '' }}">
                <a class="nav-item nav-link px-0 me-xl-4 text-white" href="javascript:void(0)">
                    <i class="bx bx-menu bx-sm"></i>
                </a>
            </div>
        @endif
        <div class="position-relative me-2" style="width:500px;">
            <input type="text" class="form-control" id="search-input" placeholder="{{ lang('Search Menu') }}..." aria-label="Search..." autocomplete="off" />
            <div id="search-result-box" class="list-group shadow" style="display:none; position:absolute; top:38px; left:0; width:100%; max-height:320px; overflow:auto; z-index:1100; background:#fff; border:1px solid #d9dee3; border-radius:.375rem;"></div>
        </div>
        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Search always visible, see above -->
                <!-- Language -->
                <li class="nav-item dropdown me-2 me-xl-0">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                        <img height="30px" class="fs-3 me-1" src="{{ asset('image/flag/'. (session('locale') ?? 'en') .'.png') }}" alt="">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item lang-switch" href="javascript:void(0);" data-language="en">
                                <img height="30px" class="fs-3 me-1" src="{{ asset('image/flag/en.png') }}" alt="">
                                <span class="align-middle">{{ lang('English') }}</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item lang-switch" href="javascript:void(0);" data-language="id">
                                <img height="30px" class="fs-3 me-1" src="{{ asset('image/flag/id.png') }}" alt="">
                                <span class="align-middle">{{ lang('Indonesian') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <!--/ Language -->

                <!-- Notification -->
                <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-2">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                        data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <i class="bx bx-bell bx-sm text-white"></i>
                        <span class="badge bg-danger rounded-pill badge-notifications notification-count hide">0</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end py-0">
                        <li class="dropdown-menu-header border-bottom">
                            <div class="dropdown-header d-flex align-items-center py-3">
                                <h5 class="text-body mb-0 me-auto">{{ lang('Notification') }}</h5>
                                <a href="{{ url()->current() }}" class="dropdown-notifications-all text-body mark-as-read" data-bs-toggle="tooltip" data-bs-placement="top" title="Mark all as read">
                                    <i class="bx fs-4 bx-envelope-open"></i>
                                </a>
                            </div>
                        </li>
                        <li class="dropdown-notifications-list scrollable-container">
                            <ul id="list-notification" class="list-group list-group-flush">
                            </ul>
                        </li>
                    </ul>
                </li>
                <!--/ Notification -->

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                        data-bs-toggle="dropdown">
                        <div class="avatar avatar-online position-relative">
                            @php
                                $fullname = session('user')->mapping_employee_user->employee->fullname ?? '-';
                                $initial = $fullname && $fullname !== '-' ? collect(explode(' ', $fullname))->map(fn($w) => mb_substr($w,0,1))->join('') : '?';
                                $colors = ['#0d3559','#1e88e5','#43a047','#fbc02d','#e53935','#8e24aa','#00897b','#6d4c41'];
                                $color = $colors[crc32($initial)%count($colors)];
                            @endphp
                            <img src="{{ session('user')->mapping_employee_user ? minio_url(session('user')->mapping_employee_user->employee->photo_url) : '' }}" class="rounded-circle avatar-img" style="@if(!session('user')->mapping_employee_user) display:none; @endif" onerror="this.style.display='none';this.parentNode.querySelector('.avatar-fallback').style.display='flex';">
                            <span class="avatar-fallback position-absolute top-0 start-0 w-100 h-100 align-items-center justify-content-center rounded-circle" style="display:none;background:{{ $color }};color:#fff;font-weight:bold;font-size:1.1em;user-select:none;">{{ mb_strtoupper(mb_substr($initial,0,2)) }}</span>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('employee-data.profile') }}">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online position-relative">
                                            <img src="{{ session('user')->mapping_employee_user ? minio_url(session('user')->mapping_employee_user->employee->photo_url) : '' }}" class="rounded-circle avatar-img" style="@if(!session('user')->mapping_employee_user) display:none; @endif" onerror="this.style.display='none';this.parentNode.querySelector('.avatar-fallback').style.display='flex';">
                                            <span class="avatar-fallback position-absolute top-0 start-0 w-100 h-100 align-items-center justify-content-center rounded-circle" style="display:none;background:{{ $color }};color:#fff;font-weight:bold;font-size:1.1em;user-select:none;">{{ mb_strtoupper(mb_substr($initial,0,2)) }}</span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="fw-semibold d-block">
                                            {{ session('user')->mapping_employee_user->employee->fullname ?? '-' }}
                                        </span>
                                        <small class="text-muted">
                                            {{ session('user')->mapping_employee_user->employee->position_structural_history->position->detail_name ?? session('user')->mapping_employee_user->employee->position_history->position->detail_name }}
                                        </small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                        </li>
                        @if (session('token'))
                            <li>
                                <a class="dropdown-item" href="{{ config('app_link.sso') }}" target="_blank">
                                    <i class='bx bx-user me-2'></i>
                                    <span class="align-middle">{{ lang('SSO') }}</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ config('app_link.inbox') }}" target="_blank">
                                    <i class='bx bxs-inbox me-2'></i>
                                    <span class="align-middle">{{ lang('My Inbox') }}</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class='bx bx-power-off me-2'></i>
                                    <span class="align-middle">{{ lang('Logout') }}</span>
                                </a>
                            </li>
                            <form method="POST" id="logout-form" action="{{ route('logout') }}">
                                @csrf
                            </form>
                        @else
                            <li>
                                <a class="dropdown-item"
                                    href="{{ Route::has('login') ? route('login') : 'javascript:void(0)' }}">
                                    <i class='bx bx-log-in me-2'></i>
                                    <span class="align-middle">{{ lang('Login') }}</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                <!--/ User -->
            </ul>
        </div>

    </div>
</nav>
<!-- / Navbar -->
<script>
let menuSearchItems = @json($searchMenuItems);

function escapeHtml(text) {
    return String(text || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function highlightKeyword(text, keyword) {
    let escapedText = escapeHtml(text);
    if (!keyword) return escapedText;

    let escapedKeyword = keyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    let regex = new RegExp('(' + escapedKeyword + ')', 'ig');
    return escapedText.replace(regex, '<mark class="px-0">$1</mark>');
}

function renderSearchResults(keyword) {
    let resultBox = document.getElementById('search-result-box');
    if (!resultBox) return;

    if (!keyword) {
        resultBox.style.display = 'none';
        resultBox.innerHTML = '';
        return;
    }

    let normalizedKeyword = keyword.toLowerCase();
    let matches = menuSearchItems
        .filter(function (item) {
            let label = (item.label || '').toLowerCase();
            let name = (item.name || '').toLowerCase();
            let url = (item.url || '').toLowerCase();

            return label.indexOf(normalizedKeyword) !== -1 ||
                name.indexOf(normalizedKeyword) !== -1 ||
                url.indexOf(normalizedKeyword) !== -1;
        })
        .sort(function (a, b) {
            let aLabel = (a.label || '').toLowerCase();
            let bLabel = (b.label || '').toLowerCase();
            let aStarts = aLabel.indexOf(normalizedKeyword) === 0 ? 0 : 1;
            let bStarts = bLabel.indexOf(normalizedKeyword) === 0 ? 0 : 1;

            if (aStarts !== bStarts) {
                return aStarts - bStarts;
            }

            return aLabel.length - bLabel.length;
        })
        .slice(0, 8);

    if (!matches.length) {
        resultBox.innerHTML = '<div class="list-group-item text-muted small" style="background:#fff;">No menu found</div>';
        resultBox.style.display = 'block';
        return;
    }

    let resultHtml = matches.map(function (item) {
        let nameHtml = highlightKeyword(item.name || '', keyword);
        let labelHtml = highlightKeyword(item.label || '', keyword);

        return '<a href="' + item.url + '" class="list-group-item list-group-item-action" style="background:#fff;">' +
            '<div class="fw-semibold small">' + nameHtml + '</div>' +
            '<div class="text-muted" style="font-size:11px;">' + labelHtml + '</div>' +
        '</a>';
    }).join('');

    resultBox.innerHTML = resultHtml;
    resultBox.style.display = 'block';
}


document.addEventListener('DOMContentLoaded', function () {
    let searchInput = document.getElementById('search-input');
    if (!searchInput) return;

    searchInput.addEventListener('input', function (e) {
        renderSearchResults(e.target.value.trim());
    });

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            searchInput.value = '';
            renderSearchResults('');
        }
    });
});


document.addEventListener('click', function (e) {
    let searchInput = document.getElementById('search-input');
    let searchResultBox = document.getElementById('search-result-box');
    if (!searchInput || !searchResultBox) return;

    if (searchInput.contains(e.target) || searchResultBox.contains(e.target)) {
        return;
    }

    searchResultBox.style.display = 'none';
    searchResultBox.innerHTML = '';
});

document.addEventListener('click', function (e) {
    let el = e.target.closest('.lang-switch');
    if (!el) return;
    e.preventDefault();
    let locale = el.dataset.language;
    let baseUrl = (document.querySelector('meta[name="base-url"]') || {}).content || '';
    fetch(baseUrl + '/lang/' + locale, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(function () {
        location.reload();
    });
});
</script>
