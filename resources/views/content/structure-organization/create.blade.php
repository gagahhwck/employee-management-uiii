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
    ajax_submit('#form-sotk', (response) => location.href = baseUrl + '/struktur-organisasi/create?form-id=2&id='+response.orgverid);

    // ===== START ADD STRUKTUR =====
    $(".add-structure").click(function() {
      $("#structureCategory").html('');
      $("#structureName").val('');
      $('#structureDesc').val('');
      $('#hasParentStructure').val('');
      $('#hasPreviousStructure').val('');
      $('#tierWorklocation').val('');
      $('#levelLowered').val('');
      $('#parentStructure').html('');
      $('#previousStructure').html('');
      $('#displayOrder').val('');
      $('#startDate').val('');
      $('#decreeDocument').html('');
      $('#letterNumber').val('');
      $('#letterTitle').val('');
      $('#letterDesc').html('');
      $('#decisionLetter').val('');
    });

    // POST NEW STRUKTUR
    $('#form-structure').submit(function(event){
          event.preventDefault();
          const form = $(this);
          const formData = new FormData();
          formData.append('letternumber', $("#letterNumber").val() ?? "");
          formData.append('name', $("#letterTitle").val() ?? "");
          formData.append('desc', $("#letterDescription").val() ?? "");
          formData.append('docid', $("#docId").val() ?? "")
          if ($("#decisionLetter")[0].files.length > 0) {
            formData.append('url', ($("#decisionLetter")[0].files[0]));
          }
          Swal.fire({
              title: 'Please Wait !',
              html: 'Processing...',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                  Swal.showLoading();
              },
          });
          // AJAX ADD DOCUMENT
          if ($('#decreeDocument').val() == null) {
            $.ajax({
              url: apiUrl + '/c5a27f890c837cbc63802ca3d6f06e40',
              type: 'POST',
              data: formData,
              processData: false,
              contentType: false,
              success: function(response){
                const formStuktur = new FormData();
                formStuktur.append('parentid', $("#parentStructure").val() ?? "");
                formStuktur.append('orgverid', $("#orgVerid").val() ?? "");
                formStuktur.append('docid', response.docid);
                formStuktur.append('name', $('#structureName').val() ?? "");
                formStuktur.append('tier', $('#tierWorklocation').val() ?? "");
                formStuktur.append('categoryid', $('#structureCategory').val() ?? "");
                formStuktur.append('activestatus', $('#activeStatus').val() ?? "");
                formStuktur.append('startdate', $('#startDate').val() ?? "");
                formStuktur.append('leveloffset', $('#levelLowered').val() ?? "");
                formStuktur.append('subtier', $('#displayOrder').val() ?? "");
                formStuktur.append('desc', $('#structureDesc').val() ?? "");
                // AJAX ADD STRUKTUR
                $.ajax({
                  url: apiUrl + '/1c3a4349e3efb3fcdf8c63ac62028039',
                  type: 'POST',
                  data: formStuktur,
                  processData: false,
                  contentType: false,
                  success: function(response){
                    Swal.close();
                    if (response.success || response.status == 'Success') {
                        toastr.success(response.message);
                        location.reload();
                    } else {
                      Swal.close();
                      toastr.error(response.message);
                    }
                  },
                error: function(res){
                  Swal.close();
                  toastr.error(JSON.parse(res.responseText).message);
                }
                });
              },
              error: function(res){
                Swal.close();
                toastr.error(JSON.parse(res.responseText).message);
              }
          });
          } else {
            const formStuktur = new FormData();
            formStuktur.append('parentid', $("#parentStructure").val() ?? "");
            formStuktur.append('orgverid', $("#orgVerid").val() ?? "");
            formStuktur.append('docid', $("#decreeDocument").val() ?? "");
            formStuktur.append('name', $('#structureName').val() ?? "");
            formStuktur.append('tier', $('#tierWorklocation').val() ?? "");
            formStuktur.append('categoryid', $('#structureCategory').val() ?? "");
            formStuktur.append('activestatus', $('#activeStatus').val() ?? "");
            formStuktur.append('startdate', $('#startDate').val() ?? "");
            formStuktur.append('leveloffset', $('#levelLowered').val() ?? "");
            formStuktur.append('subtier', $('#displayOrder').val() ?? "");
            formStuktur.append('desc', $('#structureDesc').val() ?? "");
            // AJAX ADD STRUKTUR
            $.ajax({
              url: apiUrl + '/1c3a4349e3efb3fcdf8c63ac62028039',
              type: 'POST',
              data: formStuktur,
              processData: false,
              contentType: false,
              success: function(response){
                Swal.close();
                if (response.success || response.status == 'Success') {
                    toastr.success(response.message);
                    location.reload();
                } else {
                  Swal.close();
                  toastr.error(response.message);
                }
              },
            error: function(res){
              Swal.close();
              toastr.error(JSON.parse(res.responseText).message);
            }
            });
          }
      });
      // END POST STRUKTUR

    // ===== END ADD STRUKTUR =====


    // ===== START EDIT STRUKTUR ====
    $(".edit-structure").click(function() {
      var dataId = $(this).data('id')
      var orgverId = $(this).data('orgverid')
      var categoryId = $(this).data('category_id')
      console.log(categoryId);
      Swal.fire({
          title: 'Please Wait !',
          html: 'Fetching Data...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
              Swal.showLoading();
          },
      })
      // GET CATEGORY STRUCTURE
      $.ajax({
        url: apiUrl + "/26b10f3993d0149eef8027533a0a8050/"+ categoryId,
        type: "GET",
        success: function(response) {
          Swal.close();
          $('#structureCatEdit').html(`<option value='${response.data[0].id}' selected>${response.data[0].name}</option>`)
        },
        error: function(res) {
          Swal.close();
          toastr.error(JSON.parse(res.responseText).message);
        },
      });
      // END CATEGORY STRUCTURE
      // GET WORK LOCATION
      $.ajax({
        url: apiUrl + "/64d4f7003b9cc79b015f2abad3be857d/"+ orgverId +"/0/"+dataId, // Replace this with your API endpoint
        type: "GET",
        success: function(response) {
          $('#docId').val(response.data[0].docid)
          $('#structureName').val(response.data[0].name)
          $('#structureDesc').html(response.data[0].desc)
          if (response.data[0].parentid != null) {
            $('#hasParentStructure').val('1')
            $("#parentStructureEdit").removeAttr("disabled")
          }
          if (response.data[0].worklocationprevid != null) {
            $('#hasParentStructure').val('1')
          }
          $('#tierWorklocation').val(response.data[0].tier)
          $('#levelLowered').val(response.data[0].leveloffset)
          $('#parentStructureEdit').html(`<option value='${response.data[0].parentid ?? ''}' selected>${response.data[0].parentname ?? ''}</option>`)
          $('#previousStructureEdit').html(`<option value='${response.data[0].worklocationprevid ?? ''}' selected>${response.data[0].worklocationsprevname ?? ''}</option>`)
          $('#displayOrder').val(response.data[0].subtier)
          $('#startDate').val(response.data[0].startdate)
          if (response.data[0].activestatus == 1) {
            $('#activeStatus').val('1')
          }
          $('#letterNumber').val(response.data[0].docletternumber)
          $('#letterTitle').val(response.data[0].docname)
          $('#letterDescription').html(response.data[0].docdesc)
          $('#docFile').attr('href', response.data[0].docurl)
          if (response.data[0].docurl) {
            $('#docFile').css('display', '');
          }
        },
        error: function(res) {
          Swal.close();
            toastr.error(JSON.parse(res.responseText).message);
        },
      });
      // END WORK LOCATION
    });
    // ===== END EDIT STRUKTUR =====

    $('#structureCatEdit').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#editStructure',
      url: apiUrl + '/26b10f3993d0149eef8027533a0a8050',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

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

    $('#parentStructure').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalStructure',
      url: apiUrl + '/64d4f7003b9cc79b015f2abad3be857d',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
            tier: item.tier
        }
      })
    }));

    $('#parentStructureEdit').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#editStructure',
      url: apiUrl + '/64d4f7003b9cc79b015f2abad3be857d',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
            tier: item.tier
        }
      })
    }));

    $("#parentStructure").change(function () {
      var selectedOption = $(this).select2("data")[0];
      var tier = selectedOption.tier;

      $("#tierWorklocation").val(tier);
    });

    $('#previousStructure').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalStructure',
      url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
        }
      })
    }));

    $('#previousStructureEdit').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#editStructure',
      url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
        }
      })
    }));

    $('#decreeDocument').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalStructure',
      url: apiUrl + `/539377bbba3b257766056fe60bc04c98/{{ request('id') }}`,
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.docid,
            text: item.docname,
        }
      })
    }));

    $('#decreeDocumentEdit').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#editStructure',
      url: apiUrl + `/539377bbba3b257766056fe60bc04c98/{{ request('id') }}`,
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.docid,
            text: item.docname,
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
        $("#decree").toggle();
        $("#decreeDocument").prop('disabled', function(i, v) {
            return !v;
        });
    }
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
    @include('content.structure-organization.step', ['id' => 'data-sotk', 'no' => '1', 'icon' => '<i class="fa-solid fa-1"></i>','title' => 'SOTK Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.structure-organization.step', ['id' => 'struktur-data', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Stucture Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.structure-organization.step', ['id' => 'position-data', 'no' => '3', 'icon' => '<i class="fa-solid fa-3"></i>','title' => 'Position Data'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
      <!-- employee -->
      <div id="data-sotk" class="content">
        <form id="form-sotk" action="{{ api_url('/578aeca6b8baf066974d9ffcaf2bf448') }}" method="post">
          @csrf
          <div class="mb-3">
            <label class="form-label">{{ lang('Name') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="text" placeholder="{{ lang('name Structure') }}" name="orgvername" oninput="this.value = this.value.toUpperCase()">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Previous SOTK') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="orgverprevid" id="previousId"></select>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Description') }}</label>
            <textarea class="form-control" name="orgverdesc" placeholder="{{ lang('Description') }}" oninput="this.value = this.value.toUpperCase()"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Active Status') }}</label>
            <select class="form-select" name="activestatus">
              <option value="0">{{ lang('No') }}</option>
              <option value="1">{{ lang('Yes') }}</option>
            </select>
          </div>
          <div class="text-center">
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('Back') }}</a>
            <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }} ></button>
          </div>
        </form>
      </div>

      <!-- contact & Address -->
      <div id="struktur-data" class="content">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
                <h5>
                    {{ lang('Structure List') }}
                </h5>
            </div>
            <div>
              <form>
                <div>
                  <button
                      type="button" class="btn btn-sm btn-primary add-structure"
                      data-bs-toggle="modal"
                      data-bs-target="#modalStructure">
                      <i class="fas fa-plus"></i> {{ lang('Add Structure') }}
                  </button>
                </div>
              </form>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover table-striped" id="table-struktur">
                <thead class="table-dark">
                  <tr>
                    <th>{{ lang('No') }}</th>
                    <th>{{ lang('Structure Name') }}</th>
                    <th>{{ lang('Structure Parent') }}</th>
                    <th>{{ lang('SK Number') }}</th>
                    <th>{{ lang('Active Status') }}</th>
                    <th>{{ lang('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($response as $item)
                  <tr>
                    <td>{{ no($response, $loop) }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->parentname ?? '-' }}</td>
                    <td>{{ $item->docletternumber }}</td>
                    <td class="text-center">{!! $item->activestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                    <td>
                      <button type="button" class="btn edit-structure"
                        data-bs-toggle="modal"
                        data-bs-target="#editStructure"
                        data-id="{{ $item->worklocationid }}"
                        data-orgverid="{{ request('id') }}"
                        data-category_id="{{ $item->categoryid }}"
                        >
                        <i class="text-warning fas fa-pen"></i>
                      </button>
                      {{-- <button class="btn" type="button"
                      data-bs-toggle="modal"
                      data-bs-target="#modalStructur"

                      >
                      </button> --}}
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
        @include('content.structure-organization.modals.edit-sotk-modal')
        @include('content.structure-organization.modals.add-sotk-modal')
      </div>

      <!-- education -->
      <div id="position-data" class="content">

      </div>
  </div>
</div>
<!--/ Checkout Wizard -->



@endsection
