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


    .floating-button {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #E3A130;
        color: white;
        border: none;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        z-index: 99;
    }
</style>
<!-- Vendor Styles -->
@yield('vendor-style')


<!-- Page Styles -->
@yield('page-style')
