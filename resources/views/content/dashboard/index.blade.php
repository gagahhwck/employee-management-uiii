@extends('layouts/layoutMaster')
@section('title', 'Dashboard')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-profile.css') }}" />
@endsection

@section('vendor-script')
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="user-profile-header-banner">
                    <img src="{{ asset('assets/img/logo/DSC07712-2.jpg') }}" alt="Banner image"
                        class="rounded-top mw-100" />
                </div>
                <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                    <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
                        <img src="{{ session('user')->avatar ?? asset(Storage::url('noavatar.png')) }}" alt="user image"
                            class="d-block h-auto ms-0 ms-sm-4 rounded-3 user-profile-img mw-100" />
                    </div>
                    <div class="flex-grow-1 mt-3 mt-sm-5">
                        <div
                            class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                            <div class="user-profile-info">
                                <h4>{{ session('user')->name }}</h4>
                                <ul
                                    class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                                    <li class="list-inline-item fw-semibold"><i class="bx bx-pen"></i>
                                        @if (session('user')->employee)
                                            {{ session('user')->employee->position->name }}
                                        @endif
                                        @if (session('user')->student)
                                            {{ session('user')->student->program_study->faculty->name }}
                                        @endif
                                    </li>
                                    @if (session('user')->address)
                                        <li class="list-inline-item fw-semibold"><i
                                                class="bx bx-map"></i>{{ session('user')->address }}</li>
                                    @endif
                                    @if (session('user')->created_at)
                                        <li class="list-inline-item fw-semibold">
                                            <i class="bx bx-calendar-alt"></i>
                                            {{ \Carbon\Carbon::parse(session('user')->created_at)->diffForHumans() }}
                                        </li>
                                    @endif
                                </ul>
                            </div>
                            <a href="{{ route('profile.account') }}" class="btn btn-primary text-nowrap">
                                <i class="bx bx-user-check"></i> Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Header -->

    <!-- Navbar pills -->
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-pills flex-column flex-sm-row mb-4">
                <li class="nav-item">
                    <a class="nav-link active" href="javascript:void(0);"><i class="bx bx-user"></i> Profile</a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link" href="pages-profile-teams.html"><i class="bx bx-group"></i>Jurnals</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pages-profile-projects.html"><i class="bx bx-grid-alt"></i>Projects</a>
                </li> --}}
            </ul>
        </div>
    </div>
    <!--/ Navbar pills -->

    <!-- User Profile Content -->
    <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-5">
            <!-- About User -->
            <div class="card mb-4">
                <div class="card-body">
                    <small class="text-muted text-uppercase">About</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-user"></i><span class="fw-semibold mx-2">Full Name:</span>
                            <span>{{ session('user')->name }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-id-card"></i><span class="fw-semibold mx-2">NRP/NIM:</span>
                            <span>{{ session('user')->username }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-check"></i><span class="fw-semibold mx-2">Status:</span>
                            <span>{{ session('user')->status == 1 ? 'Active' : 'Non Active' }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-star"></i><span class="fw-semibold mx-2">Role:</span>
                            <span>{{ implode(',', session('user')->role_names) }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-flag"></i><span class="fw-semibold mx-2">Country:</span> <span>{{ session('user')->country }}</span>
                        </li>
                    </ul>
                    <small class="text-muted text-uppercase">Contacts</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        @if (session('user')->phone_number)
                            <li class="d-flex align-items-center mb-3">
                                <i class="bx bx-phone"></i><span class="fw-semibold mx-2">Contact:</span>
                                <span>;{{ session('user')->phone_number }}</span>
                            </li>
                        @endif
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-envelope"></i><span class="fw-semibold mx-2">Email:</span>
                            <span>{{ session('user')->email }}</span>
                        </li>
                    </ul>
                </div>
            </div>
            <!--/ About User -->
        </div>

        <div class="col-xl-8 col-lg-7 col-md-7">
            <!-- Activity Timeline -->
            <div class="card card-action mb-4">
                <div class="card-header align-items-center">
                    <h5 class="card-action-title mb-0"><i class="bx bx-list-ul bx-sm me-2"></i>Activity Timeline</h5>
                </div>
                <div class="card-body">
                    {{-- <ul class="timeline ms-2">
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-warning"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Client Meeting</h6>
                                    <small class="text-muted">Today</small>
                                </div>
                                <p class="mb-2">Project meeting with john @10:15am</p>
                                <div class="d-flex flex-wrap">
                                    <div class="avatar me-3">
                                        <img src="assets/img/avatars/3.png" alt="Avatar" class="rounded-circle" />
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Lester McCarthy (Client)</h6>
                                        <span>CEO of Infibeam</span>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-info"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Create a new project for client</h6>
                                    <small class="text-muted">2 Day Ago</small>
                                </div>
                                <p class="mb-0">Add files to new design folder</p>
                            </div>
                        </li>
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-primary"></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Shared 2 New Project Files</h6>
                                    <small class="text-muted">6 Day Ago</small>
                                </div>
                                <p class="mb-2">
                                    Sent by Mollie Dixon
                                    <img src="assets/img/avatars/4.png" class="rounded-circle ms-3" alt="avatar"
                                        height="20" width="20" />
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a class="me-3">
                                        <img src="assets/img/icons/misc/pdf.png" alt="Document image" width="20"
                                            class="me-2" />
                                        <span class="h6">App Guidelines</span>
                                    </a>
                                    <a href="javascript:void(0)">
                                        <img src="assets/img/icons/misc/doc.png" alt="Excel image" width="20"
                                            class="me-2" />
                                        <span class="h6">Testing Results</span>
                                    </a>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-success"></span>
                            <div class="timeline-event pb-0">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Project status updated</h6>
                                    <small class="text-muted">10 Day Ago</small>
                                </div>
                                <p class="mb-0">Woocommerce iOS App Completed</p>
                            </div>
                        </li>
                        <li class="timeline-end-indicator">
                            <i class="bx bx-check-circle"></i>
                        </li>
                    </ul> --}}
                </div>
            </div>
            <!--/ Activity Timeline -->
        </div>
        <div class="col-12 mb-3">
            <div class="card mb-3">
                <div class="card-header align-items-center">
                    <a href="" class="text-decoration-none" target="_blank" rel="noopener noreferrer">
                        <h5 class="card-action-title mb-0"><i class="bx bx-wifi bx-sm me-2"></i>
                            Information Accessing UIII Internet Network
                        </h5>
                    </a>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header align-items-center">
                    <h5 class="card-action-title mb-0"><i class="bx bx-news bx-sm me-2"></i>UIII NEWSLETTER</h5>
                </div>
                <div class="card-body">
                    <div class="row justify-content-center">
                        @foreach ($response as $item)
                            <div class="col-md-4 mb-4">
                                <a href="{{ str_replace('https://192.168.74.20', 'https://uiii.ac.id', $item->newsLink ?? '') }}" target="_blank" rel="noopener noreferrer">
                                    <img class="img-fluid" src="{{ $item->newsImage }}" alt="{{ $item->newsTitle }}">
                                    <span class="text-muted">{{ $item->newsDateCreate ?? 'No Data Available' }}</span>
                                    <h6 class="mt-2">{{ $item->newsTitle ?? '' }}</h6>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Application & Services -->
        <h3 class="pb-1 my-4 text-center">Application & Services</h3>

        <div class="card mb-3">
            <div class="card-header">
                <h4>Academic</h4>
            </div>
            <div class="card-body">
                <div class="d-flex row">
                    <div class="mb-3" style="width: 185px">
                        @permission('uais-list')
                            <a href="{{ sso(config('app_link.uais') .'/auth/signin') }}" target="_blank" class="card">
                        @else
                            <a class="card shadow-none">
                        @endpermission
                            <div class="card-body pb-0">
                              <img class="img-fluid" src="{{ asset('logo/lecture.png') }}">
                              <h5 class="text-center mt-3"><b>UAIS</b></h5>
                            </div>
                        </a>
                    </div>
                    <div class="mb-3" style="width: 185px">
                        @permission('lms-list')
                            <a href="{{ sso(config('app_link.lms') . '/login') }}"  target="_blank" class="card">
                        @else
                            <a class="card shadow-none">
                        @endpermission
                            <div class="card-body pb-0">
                              <img class="img-fluid" src="{{ asset('logo/online-learning.png') }}">
                              <h5 class="text-center mt-3"><b>LMS</b></h5>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h4>Library</h4>
            </div>
            <div class="card-body">
                <div class="d-flex row">
                    <div class="mb-3" style="width: 185px">
                        <a href="{{ sso(config('app_link.library') . '/login') }}" target="_blank" class="card">
                            <div class="card-body pb-0">
                              <img class="img-fluid" src="{{ asset('logo/library.jpg') }}">
                              <h5 class="text-center mt-3"><b>{{ __('dashboard.UIII electronic Resource') }}</b></h5>
                            </div>
                        </a>
                    </div>
                    <div class="mb-3" style="width: 185px">
                        <a href="{{ sso(config('app_link.d_collection') . '/login') }}"  target="_blank" class="card">
                            <div class="card-body pb-0">
                              <img class="img-fluid" src="{{ asset('logo/e-book.png') }}">
                              <h5 class="text-center mt-3"><b>{{ __('dashboard.UIII Digital Collection') }}</b></h5>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h4>Employee Self Services</h4>
            </div>
            <div class="card-body">
                <div class="d-flex row">
                    <div class="mb-3" style="width: 185px">
                        @permission('asset-management')
                            <a href="{{ sso(config('app_link.ga') . '/login') }}" target="_blank" class="card">
                        @else
                            <a class="card shadow-none">
                        @endpermission
                            <div class="card-body pb-0">
                              <img class="img-fluid" src="{{ asset('logo/help.png') }}">
                              <h5 class="text-center mt-3"><b>SIASET</b></h5>
                            </div>
                        </a>
                    </div>
                    <div class="mb-3" style="width: 185px">
                        @permission('purchase-request-list')
                            <a href="{{ sso(config('app_link.e_proc') . '/login') }}" target="_blank" class="card">
                        @else
                            <a class="card shadow-none">
                        @endpermission
                            <div class="card-body pb-0">
                              <img class="img-fluid" src="{{ asset('logo/order.png') }}">
                              <h5 class="text-center mt-3"><b>SIPROC</b></h5>
                            </div>
                        </a>
                    </div>
                    <div class="mb-3" style="width: 185px">
                        @permission('letter-list')
                            <a href="{{ sso(config('app_link.e_office') . '/login') }}"  target="_blank" class="card">
                        @else
                            <a class="card shadow-none">
                        @endpermission
                            <div class="card-body pb-0">
                              <img class="img-fluid" src="{{ asset('logo/inbox.png') }}">
                              <h5 class="text-center mt-3"><b>E-Office</b></h5>
                            </div>
                        </a>
                    </div>
                    <div class="mb-3" style="width: 185px">
                        <a href="{{ config('app_link.portal') }}"  target="_blank" class="card">
                            <div class="card-body pb-0">
                              <img class="img-fluid" src="{{ asset('logo/logo_bulet.png') }}">
                              <h5 class="text-center mt-3"><b>{{ __('dashboard.card-title Portal UIII') }}</b></h5>
                            </div>
                        </a>
                    </div>
                    <div class="mb-3" style="width: 185px">
                        @permission('ema-list')
                            <a href=""  target="_blank" class="card">
                        @else
                            <a class="card shadow-none">
                        @endpermission
                            <div class="card-body pb-0">
                                <img class="img-fluid" src="{{ asset('logo/users.png') }}">
                                <h5 class="text-center mt-3"><b>EMA</b></h5>
                            </div>
                        </a>
                    </div>
                    <div class="mb-3" style="width: 185px">
                        @permission('attendance-list')
                            <a href="{{ sso(config('app_link.sipres') . '/login') }}"  target="_blank" class="card">
                        @else
                            <a class="card shadow-none">
                        @endpermission
                            <div class="card-body pb-0">
                                <img class="img-fluid" src="{{ asset('logo/immigration.png') }}">
                                <h5 class="text-center mt-3"><b>SIPRES</b></h5>
                            </div>
                        </a>
                    </div>
                    <div class="mb-3" style="width: 185px">
                        @permission('attendance-list')
                            <a href="{{ sso(config('app_link.it') . '/login') }}"  target="_blank" class="card">
                        @else
                            <a class="card shadow-none">
                        @endpermission
                            <div class="card-body pb-0">
                                <img class="img-fluid" src="{{ asset('logo/technology.png') }}">
                                <h5 class="text-center mt-3"><b>ICT</b></h5>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div><!--/ Application & Services -->
    </div><!--/ User Profile Content -->
@endsection


@section('page-script')
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>
@endsection
