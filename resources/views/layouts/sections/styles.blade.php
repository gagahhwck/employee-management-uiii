<!-- BEGIN: Theme CSS-->
<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
    rel="stylesheet">

<link rel="stylesheet" href="{{ asset(mix('assets/vendor/fonts/boxicons.css')) }}" />
<link rel="stylesheet" href="{{ asset(mix('assets/vendor/fonts/fontawesome.css')) }}" />
<link rel="stylesheet" href="{{ asset(mix('assets/vendor/fonts/flag-icons.css')) }}" />

<!-- Core CSS -->
<link rel="stylesheet"
    href="{{ asset(mix('assets/vendor/css' . $configData['rtlSupport'] . '/core' . ($configData['style'] !== 'light' ? '-' . $configData['style'] : '') . '.css')) }}"
    class="{{ $configData['hasCustomizer'] ? 'template-customizer-core-css' : '' }}" />
<link rel="stylesheet"
    href="{{ asset(mix('assets/vendor/css' . $configData['rtlSupport'] . '/' . $configData['theme'] . ($configData['style'] !== 'light' ? '-' . $configData['style'] : '') . '.css')) }}"
    class="{{ $configData['hasCustomizer'] ? 'template-customizer-theme-css' : '' }}" />
<link rel="stylesheet" href="{{ asset(mix('assets/css/demo.css')) }}" />


<link rel="stylesheet" href="{{ asset(mix('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')) }}" />
<link rel="stylesheet" href="{{ asset(mix('assets/vendor/libs/typeahead-js/typeahead.css')) }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/toastr/toastr.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/spinkit/spinkit.css') }}" />

<!-- flag-icon-css -->
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/flag-icon-css/css/flag-icon.min.css') }}">

<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
<!-- range picker -->
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.css')}}">
<style>
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }

    @font-face {
        font-family: "Halyard Text";
        src: url("/assets/vendor/fonts/halyard/HalyardText-It 2.otf") format("opentype");
        font-style: italic, oblique;
    }

    @font-face {
        font-family: "Halyard Text";
        src: url("/assets/vendor/fonts/halyard/HalyardText-It 2.otf") format("opentype");
        font-weight: bold;
        font-style: italic, oblique;
    }

    @font-face {
        font-family: "Halyard Text";
        src: url("/assets/vendor/fonts/halyard/HalyardText-Bd 2.otf") format("opentype");
        font-weight: bold;
    }

    @font-face {
        font-family: "Halyard Text";
        src: url("/assets/vendor/fonts/halyard/HalyardText-Reg 2.otf") format("opentype");
    }

    body {
        font-family: "Halyard Text";
        padding-right: 0 !important;
    }

    .profile-img {
        width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #fff;
    }

    .th-link {
        color: white;
    }

    .th-link:hover {
        color: #E3A130;
    }

    .btn-dark-primary {
        background-color: #004c68;
        color: white;
    }

    .btn-dark-primary:hover {
        background-color: #E3A130;
        color: white;
    }

    .btn-dark-primary.active {
        background-color: #E3A130;
        color: white;
    }

    .btn-dark-success {
        background-color: #199356;
        color: white;
    }

    .btn-dark-success:hover {
        background-color: #E3A130;
        color: white;
    }

    .btn-dark-danger {
        background-color: #c94a4a;
        color: white;
    }

    .btn-dark-danger:hover {
        background-color: #E3A130;
        color: white;
    }

    .btn-dark-info {
        background-color: #00778B;
        color: white;
    }

    .btn-dark-info:hover {
        background-color: rgb(49, 38, 29);
        color: white;
    }

    .bg-maritime {
        background-color: #003B5C;
        color: white;
    }

    .table-maritime {
      width: 100%;
      border-collapse: collapse;
      background-color: #003B5C; /* background utama */
      color: #ffffff;            /* warna teks putih */
      font-size: 0.95rem;
    }

    .table-maritime,
    .table-maritime th,
    .table-maritime td {
      color: #ffffff !important;
    }

    .table-maritime thead th {
      background-color: #003B5C !important; /* atau #004a74 kalau mau lebih gelap */
      color: #ffffff !important;
    }

    .table-maritime.table-hover tbody tr:hover {
      background-color: #E3A130 !important;
      color: #003B5C !important;
    }

    .table-maritime.table-hover tbody tr:hover td {
      color: #003B5C !important; /* pastikan isi cell ikut berubah */
    }

    /* Maritime Button */
    .btn-maritime {
      display: inline-block;
      font-weight: 500;
      color: #fff;
      background-color: #003B5C;
      border: 1px solid #003B5C;
      padding: 0.475rem 0.95rem;
      font-size: 0.9rem;
      line-height: 1.5;
      border-radius: 0.375rem;
      transition: all 0.2s ease-in-out;
      text-align: center;
      cursor: pointer;
    }

    .btn-maritime:hover {
      background-color: #E3A130;
      border-color: #E3A130;
      color: #003B5C;
    }

    .btn-maritime:focus,
    .btn-maritime:active {
      outline: none;
      box-shadow: 0 0 0 0.25rem rgba(227, 161, 48, 0.4);
      background-color: #cf8f28;
      border-color: #cf8f28;
      color: #fff;
    }

    .btn-maritime:disabled {
      opacity: 0.65;
      cursor: not-allowed;
      background-color: #0a4c72;
      border-color: #0a4c72;
      color: #d6d6d6;
    }

    .bg-maritime {
      background-color: #003B5C !important;
      color: #fff !important;
    }

    .text-maritime {
      color: #003B5C !important;
    }

    /* Sidebar collapse/expand transitions */
    .layout-menu {
      transition: width 0.3s ease, transform 0.3s ease;
    }

    .profile-container {
      transition: all 0.3s ease;
      overflow: hidden;
    }

    .profile-avatar-wrapper {
      transition: width 0.3s ease, height 0.3s ease;
    }

    .profile-text {
      transition: opacity 0.2s ease, max-height 0.3s ease;
      overflow: hidden;
    }

    /* Collapsed state: hide profile text, shrink avatar */
    .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-expanded) .profile-container {
      padding: 0 !important;
      margin-top: 0.5rem !important;
    }

    .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-expanded) .profile-avatar-wrapper {
      width: 32px !important;
      height: 32px !important;
    }

    .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-expanded) .profile-avatar-wrapper .profile-img {
      width: 32px !important;
      height: 32px !important;
    }

    .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-expanded) .profile-avatar-wrapper .avatar-fallback {
      font-size: 0.75em !important;
    }

    .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-expanded) .profile-text {
      opacity: 0;
      max-height: 0;
      margin: 0 !important;
      padding: 0 !important;
      font-size: 0;
    }

    /* Toggle icon visibility on dark bg */
    .layout-menu-toggle {
      color: #fff !important;
    }

    .layout-menu-toggle .menu-toggle-icon {
      color: #fff !important;
    }

    /* Logo switch on collapse */
    .logo-full {
      display: inline-block !important;
    }
    .logo-mini {
      display: none !important;
    }

    .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-expanded) .logo-full {
      display: none !important;
    }
    .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-expanded) .logo-mini {
      display: inline-block !important;
    }
</style>
<!-- Vendor Styles -->
@yield('vendor-style')


<!-- Page Styles -->
@yield('page-style')
