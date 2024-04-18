@extends('layouts/layoutMaster')

@section('title', 'Add SOTK')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/rateyo/rateyo.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
<script src="{{asset('assets/vendor/libs/rateyo/rateyo.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/wizard-ex-checkout.css')}}" />
<style>

  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .custom-file-input {
    display: none;
  }
  .custom-file-label {
    cursor: pointer;
  }
  .circle {
    width: 80px; /* adjust as needed */
    height: 80px; /* adjust as needed */
    border-radius: 50%;
    background-color: #003B5C;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
  }
</style>
@endsection

@section('page-script')
<script src="{{asset('assets/js/wizard-employee-data.js')}}"></script>
<script>
  $('document').ready(function(){
    ajax_submit('#form-sotk', (response) => location.href = baseUrl + '/struktur-organisasi/data-sotk/kelola-data-sotk?form-id=2&id='+response.orgverid);

    $(".add-structure").click(function() {
      $("#title-structure").html('Add Structure');
      $('#btn-structure').addClass('btn btn-primary');
      $('#btn-structure').html('Submit');
    });

    $('#structureCategory').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalStructure',
      url: apiUrl + '/26b10f3993d0149eef8027533a0a8050',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#hasParentStructure').change(function(){
      if ($(this).val() == "1") {
        $("#parentStructure").removeAttr("disabled");
      } else {
        $("#parentStructure").attr("disabled", "disabled");
      }
    });

    $('#hasPreviousStructure').change(function(){
      if ($(this).val() == "1") {
        $("#previousStructure").removeAttr("disabled");
      } else {
        $("#previousStructure").attr("disabled", "disabled");
      }
    });

    $('#previousId').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/4c76e10c981326a6fa92231afd15d068',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.orgverid,
              text: item.orgvername,
          }
        })
    }));

    $('#table-struktur').DataTable({
          lengthMenu: [
              [10, 25, 50, 100, -1],
              [10, 25, 50, 100, "All"]
          ],
          order: [[0, 'asc']],
          dom: 'Bfrtip',
          // buttons: [
              // {
              //     text: "{{ lang('Add') }}",
              //     className: "btn btn-primary",
              //     action: function (e, dt, node, config) {
              //         window.location.href = baseUrl + "/data-pegawai/create";
              //     }
              // },
              // {
              //     text: "{{ lang('Edit') }}",
              //     className: "btn btn-warning",
              //     action: function (e, dt, node, config) {
              //         window.location.href = baseUrl + "/data-pegawai/" + $response.employee_identity_number + '/edit';
              //     }
              // },
              // {
              //     extend: 'collection',
              //     text: "{{ lang('Export') }}",
              //     className: "btn btn-secondary",
                  // buttons: [
                  //     'copy',
                  //     'excel',
                  //     'csv',
                  //     'print'
                  // ]
              // },
          // ],
          responsive: true,
          language: {
              searchPlaceholder: "{{ lang('Search') }}",
              search: "",
              lengthMenu: "MENU",
              paginate: {
                  previous: "<i class='fa-solid fa-less-than'></i>",
                  next: "<i class='fa-solid fa-greater-than'></i>"
              }
          },
      });

      setTimeout(() => {
          $(".dt-button").removeClass('dt-button');
          $(".buttons-html5").addClass('btn');
          $(".buttons-html5").addClass('btn-secondary');
          $(".buttons-print").addClass('btn');
          $(".buttons-print").addClass('btn-secondary');
      }, 100);

  });

  function clickHere() {
        // Toggle visibility of div with ID "decree"
        $("#decree").toggle();

        // Disable select element with ID "decreeDocument"
        $("#decreeDocument").prop('disabled', function(i, v) {
            return !v;
        });
    }

    // Attach click event handler to the button
    $(".toggle-button").click(clickHere);
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('SOTK Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Create') }}</li>
  </ol>
</nav>
<!-- Checkout Wizard -->
<div id="wizard-checkout" class="bs-stepper wizard-icons wizard-icons-example mt-2">
  <div class="bs-stepper-header m-auto border-0">
    @include('content.struktur.sotk.step', ['id' => 'data-sotk', 'no' => '1', 'icon' => '<i class="fa-solid fa-1"></i>','title' => 'SOTK Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.struktur.sotk.step', ['id' => 'struktur-data', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Stucture Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.struktur.sotk.step', ['id' => 'position-data', 'no' => '3', 'icon' => '<i class="fa-solid fa-3"></i>','title' => 'Position Data'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
      <!-- employee -->
      <div id="data-sotk" class="content">
        @include('content.struktur.sotk.steps.sotk-data')
      </div>

      <!-- contact & Address -->
      <div id="struktur-data" class="content">
        @include('content.struktur.sotk.steps.structure-data')
      </div>

      <!-- education -->
      <div id="position-data" class="content">

      </div>
  </div>
</div>
<!--/ Checkout Wizard -->



@endsection
