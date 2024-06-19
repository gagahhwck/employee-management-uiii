@extends('layouts/layoutMaster')

@section('title', 'Management Payroll')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  function getEmployeeSalary(index, resPeriodId)
  {
    idCard = $('#employeeLists').val()[index];
    if (index >= $('#employeeLists').val().length || idCard == undefined) {
      $('#loadingModal').modal('hide');
      // toastr.success('Payroll successfully Generated');
      // setTimeout(() => {
      //   location.reload();
      // }, 1000);
      Swal.fire({
        position: "center",
        icon: "success",
        title: "Payroll successfully Generated",
        text: "Run Payroll instead?",
        showConfirmButton: true,
        confirmButtonText: "Run Payroll",
        showCancelButton: true,
        cancelButtonText: "Cancel",
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
      }).then((result) => {
        if (result.isConfirmed) {
          location.href = baseUrl + '/jalankan-penggajian?form-id=2&periode_penggajian_id=' + resPeriodId;
        } else {
          location.reload();
        }
      });
      return;
    }
    $.ajax({
      url: apiUrl + '/employees/'+idCard+'?include=mapping_employee_user.user,position_history.position.position_category,bank_account.bank,employment_status_history,employment_rank_function_history.employment_rank,families',
      type: 'GET',
      success: function(response){
        responseEmployee = response.data;
        const formDataEmployees = new FormData();
        formDataEmployees.append('periode_penggajian_id', resPeriodId);
        formDataEmployees.append('user_id', response.data.mapping_employee_user ? response.data.mapping_employee_user.user_id : '');
        formDataEmployees.append('nama', response.data.fullname);
        formDataEmployees.append('nrp', response.data.employment_status_history ? response.data.employment_status_history.employee_identify_number : '');
        formDataEmployees.append('golongan', response.data.employment_rank_function_history ? (response.data.employment_rank_function_history.employment_rank ? response.data.employment_rank_function_history.employment_rank.group.replace('Gol. ','') : '') : '');
        formDataEmployees.append('jabatan', response.data.position_history ? response.data.position_history.position.detail_name : '');
        formDataEmployees.append('no_rekening', response.data.bank_account ? (response.data.bank_account.account_number ? response.data.bank_account.account_number : '') : '');
        formDataEmployees.append('bank', response.data.bank_account ? (response.data.bank_account.bank ? response.data.bank_account.bank.detail_name : '') : '');
        formDataEmployees.append('riwayat_ptkp_id', response.data.mapping_employee_user ? (response.data.mapping_employee_user.user ? (response.data.mapping_employee_user.user.ptkp ? response.data.mapping_employee_user.user.ptkp.ptkp_id :'') : '') : '');
        formDataEmployees.append('status', 0);
        let employeeRankId = response.data.employment_rank_function_history ? response.data.employment_rank_function_history.employment_rank_id : '';
        let employmentCategoryId = response.data.employment_status_history ? response.data.employment_status_history.employment_category_id : '';
        let basicSalary = 0;
        if (employeeRankId == '' || employeeRankId == null) {
          toastr.error('Employee rank for '+ responseEmployee.fullname +' is not set yet');
          $('#progress').css('width', (index + 1) * 100 / $('#employeeLists').val().length + '%');
          getEmployeeSalary(index + 1, resPeriodId);
        } else {
          $.ajax({
            url: apiUrl + '/penggajian',
            type: 'POST',
            data: formDataEmployees,
            contentType: false,
            processData: false,
            success: function(response){
              let penggajianId = response.data.id;
              if (responseEmployee.mapping_employee_user != null) {
                const workStartDate = moment(response.data.work_start_date);
                const currentDate = moment();
                const duration = moment.duration(currentDate.diff(workStartDate));
                const yearsOfWork = duration.years();
                if (employmentCategoryId == 2) {
                  $.ajax({
                    url: apiUrl + '/pendapatan?filters[employment_rank_id]='+employeeRankId+'&filters[lama_kerja]='+yearsOfWork+'&filters[tipe_pendapatan_id]=1',
                    type: 'GET',
                    success: function(response){
                      if (response.data.length == 0) {
                        toastr.error('Salary for '+ responseEmployee.fullname +' not found salary references');
                        $('#progress').css('width', (index + 1) * 100 / $('#employeeLists').val().length + '%');
                        getEmployeeSalary(index + 1, resPeriodId);
                      } else {
                        $.each(response.data, function(i, salary){
                          if (i == 0) {
                            basicSalary = salary;
                            bebanGaji(penggajianId, index, basicSalary, resPeriodId, employeeRankId, yearsOfWork, responseEmployee);
                          }
                        });
                      }
                    }
                  });
                } else {
                  basicSalary = {"nominal": 0};
                  bebanGaji(penggajianId, index, basicSalary, resPeriodId, employeeRankId, yearsOfWork, responseEmployee);
                }
              }
            },
            error: function(xhr, status, error){
              toastr.error('Error processing generate payroll');
              $('#periodeModal').modal('show');
              return;
            }
          });
        }
      }
    });
  }

  function bebanGaji(penggajianId, index, basicSalary, resPeriodId, employeeRankId, yearsOfWork, responseEmployee)
  {
    // GET KOMPONEN GAJI
    $.ajax({
      url: apiUrl + '/komponen-gaji?include=tipe_gaji',
      type: 'GET',
      success: function(response){
        let gajiPokokId = null;
        komponenGaji = response.data;
        komponenGaji.forEach(function(item, key) {
          const formDataEmployeeGaji = new FormData();
          // GAJI
          formDataEmployeeGaji.append('penggajian_id', penggajianId);
          formDataEmployeeGaji.append('nama', item.nama);
          formDataEmployeeGaji.append('tipe_gaji_id', item.tipe_gaji_id);
          formDataEmployeeGaji.append('persentase_gaji', item.persentase);
          formDataEmployeeGaji.append('keterangan', item.keterangan);

          // GAPOK
          if (item.nama == 'Gaji Pokok') {
            formDataEmployeeGaji.append('nominal', basicSalary.nominal);
          }
          // TUNJANGAN
          else if (item.persentase == 100 ) {
            $.ajax({
              url: apiUrl + '/pendapatan?filters[employment_rank_id]='+employeeRankId+'&filters[lama_kerja]='+yearsOfWork+'&filters[tipe_pendapatan_id]=2&filters[nama]='+item.nama,
              type: 'GET',
              async: false,
              success: function(response){
                if (response.data.length > 0) {
                  $.each(response.data, function(i, salary){
                    if (i == 0) {
                      if (salary.nama == "Tunjangan Beras") {
                        if (responseEmployee.families.length > 0) {
                          if ( item.keterangan == 'Tunjangan Beras Suami/Istri') {
                            let count = 0;
                            responseEmployee.families.forEach(function(family){
                              if (((family.family_relationship_id == 1 || family.family_relationship_id == 2) && family.active_status == 1)) {
                                count++;
                              }
                            });
                            if (count > 0) {
                              formDataEmployeeGaji.append('nominal', salary.nominal);
                            } else {
                              formDataEmployeeGaji.append('nominal', 0);
                            }
                          } else if (item.keterangan == 'Tunjangan Beras Anak Pertama') {
                            let count = 0;
                            responseEmployee.families.forEach(function(family){
                              if (family.family_relationship_id == 3 && family.active_status == 1) {
                                count++;
                              }
                            });
                            if (count > 0) {
                              formDataEmployeeGaji.append('nominal', salary.nominal);
                            } else {
                              formDataEmployeeGaji.append('nominal', 0);
                            }
                          } else if (item.keterangan == 'Tunjangan Beras Anak Kedua') {
                            let count = 0;
                            responseEmployee.families.forEach(function(family){
                              if (family.family_relationship_id == 3 && family.active_status == 1) {
                                count++;
                              }
                            });
                            if (count > 1) {
                              formDataEmployeeGaji.append('nominal', salary.nominal);
                            } else {
                              formDataEmployeeGaji.append('nominal', 0);
                            }
                          } else {
                            formDataEmployeeGaji.append('nominal', salary.nominal);
                          }
                        } else {
                          if (item.keterangan == 'Tunjangan Beras Suami/Istri' || item.keterangan == 'Tunjangan Beras Anak Pertama' || item.keterangan == 'Tunjangan Beras Anak Kedua') {
                            formDataEmployeeGaji.append('nominal', 0);
                          } else {
                            formDataEmployeeGaji.append('nominal', salary.nominal);
                          }
                        }
                      } else {
                        formDataEmployeeGaji.append('nominal', salary.nominal);
                      }
                    }
                  });
                } else {
                  formDataEmployeeGaji.append('nominal', 0);
                }
              }
            });
          // Tunjangan Keluarga
          } else {
            $.ajax({
              url: apiUrl + '/penggajian/'+penggajianId+'?include=gaji',
              type: 'GET',
              async: false,
              success: function(response){
                $.each(response.data.gaji, function(k, gaji){
                  if (gaji.nama == 'Gaji Pokok') {
                    formDataEmployeeGaji.append('persentase_gaji_id', gaji.id);
                    if (responseEmployee.families.length > 0) {
                      if (item.nama == 'Tunjangan Suami/Istri') {
                        let count = 0;
                        responseEmployee.families.forEach(function(family){
                          if ((family.family_relationship_id == 1 || family.family_relationship_id == 2) && family.active_status == 1) {
                            count++;
                          }
                        });
                        if (count > 0) {
                          formDataEmployeeGaji.append('nominal', item.persentase * basicSalary.nominal / 100);
                        } else {
                          formDataEmployeeGaji.append('nominal', 0);
                        }
                      } else if (item.nama == 'Tunjangan Anak Pertama') {
                        let count = 0;
                        responseEmployee.families.forEach(function(family){
                          if (family.family_relationship_id == 3 && family.active_status == 1) {
                            count++;
                          }
                        });
                        if (count > 0) {
                          formDataEmployeeGaji.append('nominal', item.persentase * basicSalary.nominal / 100);
                        } else {
                          formDataEmployeeGaji.append('nominal', 0);
                        }
                      } else if (item.nama == 'Tunjangan Anak Kedua') {
                        let count = 0;
                        responseEmployee.families.forEach(function(family){
                          if (family.family_relationship_id == 3 && family.active_status == 1) {
                            count++;
                          }
                        });
                        if (count > 1) {
                          formDataEmployeeGaji.append('nominal', item.persentase * basicSalary.nominal / 100);
                        } else {
                          formDataEmployeeGaji.append('nominal', 0);
                        }
                      }
                    } else {
                      formDataEmployeeGaji.append('nominal', 0);
                    }
                  }
                });
              }
            });
          }
          $.ajax({
            url: apiUrl + '/gaji',
            type: 'POST',
            data: formDataEmployeeGaji,
            contentType: false,
            processData: false,
            async: false,
            success: function(response){
              if (komponenGaji.length == key + 1) {
                $('#progress').css('width', (index + 1) * 100 / $('#employeeLists').val().length + '%');
                getEmployeeSalary(index + 1, resPeriodId);
              }
            },
            error: function(xhr, status, error){
              toastr.error('Error processing generate payroll');
              $('#periodeModal').modal('show');
              $("#loadingModal").modal('hide');
              return;
            }
          })
        });
      }
    });
  }
$('document').ready(function(){
  ajax_remove('.remove', response => location.reload());

  $('.add-periode').click(function(){
    $('#title-periode').html("{{ lang('Add Periode') }}");
    $('#periodePayroll').val('');
    $('#schedulePayroll').val('');
    $('#descPayroll').val('');
    $('#employeeLists').html("");
    $('.btn-periode').html("{{ lang('Save') }}");
    $('.btn-periode').addClass('btn-primary');
  });

  $('.edit-periode').click(function(){
    $('#title-periode').html(`{{ lang('Edit Periode') }}`);
    $('#periodePayroll').val($(this).data('periode'));
    $('#schedulePayroll').val($(this).data('schedule'));
    $('#descPayroll').val($(this).data('desc'));
    Swal.fire({
      title: 'Please Wait !',
      html: 'Get data...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
        Swal.showLoading();
      },
    });
    $.ajax({
      url: apiUrl + '/periode-penggajian',
      method: 'GET',
      success: function(response){
        response.data.forEach(element => {
          if (element.mapping_employee_user != null) {
            $('#employeeLists').append(`<option value="${element.identity_card_number}" selected>${element.fullname}</option>`);
          }
        });
        Swal.close();
      },
    })
    $('.btn-periode').html(`{{ lang('Update') }}`);
    $('.btn-periode').addClass('btn-primary');
  });

  $('#schedulePayroll').blur(function() {
    var trimmedSchedule = $(this).val().replace(/-/g, '').slice(0, 6);
    $('#periodePayroll').val(trimmedSchedule);
  });

  $('#employeeLists').select2(data_select2({
    placeholder: 'Select',
    dropdownParent: $('#periodeModal'),
    url: apiUrl + '/employees?include=mapping_employee_user.user',
    callback: (response) => response.data.map(function(item) {
        return {
            id: item.identity_card_number,
            text: item.fullname,
        }
    })
  }));

  $('#allEmployees').click(function() {
    Swal.fire({
        title: 'Please Wait !',
        html: 'Get data...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
    });
    $.ajax({
      url: apiUrl + '/employees?include=mapping_employee_user.user&get_all=true',
      method: 'GET',
      success: function(response) {
        Swal.close();
        response.data.forEach(element => {
          if (element.mapping_employee_user != null) {
            $('#employeeLists').append(`<option value="${element.identity_card_number}" selected>${element.fullname}</option>`);
          }
          var total = response.data.length;
          $('#allEmployees').html(`All Employees (${total})`);
        });
        Swal.fire({
          position: "center",
          icon: "success",
          title: "Getting all employees data success",
          showConfirmButton: false,
          timer: 1500
        });
      },
      error: function(error) {
        console.log(error);
      }
    });
  });

  $('#formPeriode').submit(function(e){
    e.preventDefault();
    if($('#employeeLists').val().length == 0 || $('#schedulePayroll').val() == '') {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Please fill all required fields",
        showConfirmButton: false,
        timer: 1500
      });
    } else {
      const form = $(this);
      const formDataPeriode = new FormData();
      formDataPeriode.append('periode', $('#periodePayroll').val());
      var schedule = $('#schedulePayroll').val();
      var scheduleVarchar = schedule.toString();
      formDataPeriode.append('jadwal_pembayaran', scheduleVarchar);
      formDataPeriode.append('keterangan', $('#descPayroll').val() ?? "");
      formDataPeriode.append('is_rutin', 1);
      formDataPeriode.append('_method', 'POST');
      $('#loadingModal').modal('show');
      $('#periodeModal').modal('hide');
      $.ajax({
        url: apiUrl + '/periode-penggajian',
        type: 'POST',
        data: formDataPeriode,
        contentType: false,
        processData: false,
        success: function(response){
          let resPeriodId = response.data.id;
          getEmployeeSalary(0, resPeriodId);
          // location.reload();
        },
        error: function(res){
          Swal.close();
          $.each((JSON.parse(res.responseText).data), function(i, e) {
            toastr.error(e);
            if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
              $(form).find("[name='" + i + "']").addClass('is-invalid');
              $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
              if ($(form).find("[name='" + i + "']").is(':radio')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if (focus) {
                  $(form).find("[name='" + i + "']").focus();
                  focus = false;
              }
            }
          });
        }
      })
    }
  });

  $('#deleteAllPeriode').click(function(){
    if ($(this).is(':checked')) {
      $('.deleteEachPeriode').prop('checked', true);
      $('.deleteAll').removeClass('d-none');
    } else {
      $('.deleteEachPeriode').prop('checked', false);
      $('.deleteAll').addClass('d-none');
    }
  });

  $('.deleteAll').click(function(){
    let periodeId = [];
    $.each($('.deleteEachPeriode'), function(index, value){
      if ($(this).is(':checked')) {
        periodeId.push($(this).val());
      }
    });
    Swal.fire({
      title: 'Are you sure?',
      text: "You want to delete this data?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: 'Please Wait !',
          html: 'Deleting data...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
            Swal.showLoading();
          },
        });
        periodeId.forEach(function(item){
          $.ajax({
            url: apiUrl + '/periode-penggajian/' + item,
            type: 'DELETE',
            success: function(response){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "success",
                title: 'All data has been deleted',
                showConfirmButton: false,
                timer: 1500
              });
              location.reload();
            },
            error: function(error){
              Swal.fire({
                position: "center",
                icon: "error",
                title: error.responseJSON.message,
                showConfirmButton: false,
                timer: 1500
              });
            }
          });
        });
      }
    });
  });

  Swal.fire({
    title: 'Please Wait !',
    html: 'Get data...',
    allowOutsideClick: false,
    allowEscapeKey: false,
    didOpen: () => {
      Swal.showLoading();
    },
  });
  $.ajax({
    url: apiUrl + '/employees?include=mapping_employee_user.user,position_history.position.position_category,bank_account.bank,employment_status_history,employment_rank_function_history.employment_rank&get_all=true',
    type: 'GET',
    success: function(response){
      ResEmployees = response.data;
      let emailNull = 0;
      let nrpNull = 0;
      let rankNull = 0;
      let workStartDateNull = 0;
      let positionNull = 0;
      let bankNull = 0;
      let bankNumberNull = 0;
      $.each(ResEmployees, function(index, value){
        if (value.mapping_employee_user == null) {
          $('#importantModal').modal('show');
          $('.email-employees').removeClass('d-none');
          emailNull++;
        }
        if (value.work_start_date== null) {
          $('#importantModal').modal('show');
          $('.work-start-employees').removeClass('d-none');
          workStartDateNull++;
        }
        if (value.employment_status_history == null) {
          $('#importantModal').modal('show');
          $('.identity-employees').removeClass('d-none');
          nrpNull++;
        }
        if (value.employment_rank_function_history == null) {
          $('#importantModal').modal('show');
          $('.rank-employees').removeClass('d-none');
          rankNull++;
        }
        if (value.position_history == null) {
          $('#importantModal').modal('show');
          $('.position-employees').removeClass('d-none');
          positionNull++;
        }
        if (value.bank_account ? value.bank_account.bank == null : value.bank_account) {
          $('#importantModal').modal('show');
          $('.bank-number-employees').removeClass('d-none');
          bankNumberNull++;
        }
        if (value.bank_account == null) {
          $('#importantModal').modal('show');
          $('.bank-employees').removeClass('d-none');
          bankNull++;
        }
      });
      $('.total-email').html(emailNull);
      $('.total-nrp').html(nrpNull);
      $('.total-rank').html(rankNull);
      $('.total-work-date').html(workStartDateNull);
      $('.total-position').html(positionNull);
      $('.total-bank-account').html(bankNull);
      $('.total-bank-number').html(bankNumberNull);
      if (emailNull == 0 && nrpNull == 0 && rankNull == 0 && workStartDateNull == 0 && positionNull == 0 && bankNull == 0 && bankNumberNull == 0) {
        Swal.close();
        Swal.fire({
          position: "center",
          icon: "success",
          title: "All employee data is complete",
          showConfirmButton: false,
          timer: 1500
        });
      } else {
        Swal.close();
        $('#importantModal').modal('show');
      }
    },
  });

  $('.btn-force-proceed').click(function(){
    $('#importantModal').modal('hide');
    Swal.fire({
      position: "center",
      icon: "warning",
      title: "Are you sure want to proceed?",
      text: "If you proceed, the payroll will be generated and employee does not have complete datas will be skipped",
      showConfirmButton: true,
      showCancelButton: true,
      confirmButtonText: "Yes, Proceed",
      cancelButtonText: "No, Cancel",
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
    }).then((result) => {
      if (result.isConfirmed) {
        $('#importantModal').modal('hide');
      } else {
        $('#importantModal').modal('show');
      }
    });
  });

  $('.btn-return-home').click(function(){
    Swal.fire({
      position: "center",
      icon: "success",
      title: "You will be redirected to the home page",
      showConfirmButton: false,
      timer: 1500
    });
    setInterval(function() {
      location.href = baseUrl + '/';
    }, 2000);
  });

});
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Payroll') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Setup Payroll') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <div>
      <h4 class="card-title">{{ lang('Setup Payroll') }}</h4>
    </div>
    <div>
      <button class="btn btn-sm btn-primary add-periode" data-bs-toggle="modal" data-bs-target="#periodeModal"><i class="fa-solid fa-plus"></i> {{ lang('Add Data') }}</button>
      <button class="btn btn-sm btn-danger deleteAll d-none">{{ lang('Delete All') }}</button>
    </div>
  </div>
  <div class="card-datatable">
    <div class="table-responsive">
      <table class="table table-sm table-hover table-striped" id="table-payroll">
        <thead class="table-dark text-center">
          <tr>
            <th><input type="checkbox" id="deleteAllPeriode"></th>
            <th>{{ lang('No') }}</th>
            <th>{{ lang('Periode') }}</th>
            <th>{{ lang('Employees generate') }}</th>
            <th width=50%>{{ lang('Description') }}</th>
            <th width=20%>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($response->data as $item)
            <tr>
              <td class="text-center"><input type="checkbox" class="deleteEachPeriode" value="{{ $item->id }}"></td>
              <td class="text-center">{{ no($response,$loop) }}</td>
              <td class="text-center">{{ $item->periode }}</td>
              <td class="text-center">{{ count($item->penggajian) }}</td>
              <td>{!! $item->keterangan ?? '-' !!}</td>
              <td class="p-0 text-center">
                <a class="btn" href="{{ route('payroll.detail-payroll', $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('detail periode') }}"><i class="text-info fa-solid fa-circle-info"></i></a>
                <button class="btn px-1 edit-periode"
                data-bs-target="#periodeModal"
                data-bs-toggle="modal"
                data-bs-toggle="tooltip"
                data-periode_id="{{ $item->id }}"
                title="{{ lang('Edit Periode') }}"><i class="text-warning fa-solid fa-pen-to-square"></i></button>
                <button class="btn remove" data-bs-toggle="tooltip" title="{{ lang('Delete Periode') }}" data-url="{{ api_url('/periode-penggajian/' . $item->id) }}"><i class="text-danger fa-solid fa-trash"></i></button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center">{{ lang('Data not found') }}</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer">
    @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>

<div class="modal fade" id="periodeModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-periode"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formPeriode">
        @csrf
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">{{ lang('Periode') }}</label>
            <input class="form-control" type="text" name="periode" id="periodePayroll" placeholder="{{ lang('Periode') }}" readonly>
          </div>
            <div class="mb-2">
            <label class="form-label"></label>{{ lang('Schedule') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="date" name="periode" id="schedulePayroll" placeholder="{{ lang('Periode') }}">
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Description') }}</label>
            <textarea class="form-control" name="keterangan" id="descPayroll"></textarea>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employees') }} <span class="text-danger">*</span></label>
            <select class="form-control" name="user_id" id="employeeLists" multiple></select>
          </div>
          <button class="btn btn-sm btn-primary" id="allEmployees" type="button">{{ lang('All Employees') }}</button>
          <div class="text-center">
            <button class="btn btn-sm btn-periode" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="importantModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCenterTitle">{{ lang('Payroll Checklist') }}</h5>
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
      </div>
      <div class="modal-body">
        <ul class="list-group">
          <li class="list-group-item d-flex align-items-center justify-content-between d-none email-employees">
            <div>
              <i class="fa-regular fa-envelope me-2"></i>
              {{ lang('Checking employee email not yet set need action!') }}
            </div>
            <div>
              <span class="badge bg-label-danger rounded total-email"></span>
            </div>
          </li>
          <li class="list-group-item d-flex align-items-center justify-content-between d-none identity-employees">
            <div>
              <i class="fa-regular fa-address-card me-2"></i>
              {{ lang('Checking employee not yet have NRP need action!') }}
            </div>
            <div>
              <span class="badge bg-label-danger rounded total-nrp"></span>
            </div>
          </li>
          <li class="list-group-item d-flex align-items-center justify-content-between d-none rank-employees">
            <div>
              <i class="fa-solid fa-ranking-star me-2"></i>
              {{ lang('Checking employee not set rank need to action!') }}
            </div>
            <div>
              <span class="badge bg-label-danger rounded total-rank"></span>
            </div>
          </li>
          <li class="list-group-item d-flex align-items-center justify-content-between d-none work-start-employees">
            <div>
              <i class="fa-solid fa-calendar-days me-2"></i>
              {{ lang('Employee not set work start date need to action!') }}
            </div>
            <div>
              <span class="badge bg-label-danger rounded total-work-date"></span>
            </div>
          </li>
          <li class="list-group-item d-flex align-items-center justify-content-between d-none position-employees">
            <div>
              <i class="fa-solid fa-users-between-lines me-2"></i>
              {{ lang('Employee not set position need to action!') }}
            </div>
            <div>
              <span class="badge bg-label-danger rounded total-position"></span>
            </div>
          </li>
          <li class="list-group-item d-flex align-items-center justify-content-between d-none bank-employees">
            <div>
              <i class="fa-solid fa-building-columns me-2"></i>
              {{ lang('Employee not set Bank Account please add first!') }}
            </div>
            <div>
              <span class="badge bg-label-danger rounded total-bank-account"></span>
            </div>
          </li>
          <li class="list-group-item d-flex align-items-center justify-content-between d-none bank-number-employees">
            <div>
              <i class="fa-solid fa-money-check-dollar me-2"></i>
              {{ lang('Employee Bank Number not set yet please add first!') }}
            </div>
            <div>
              <span class="badge bg-label-danger rounded total-bank-number"></span>
            </div>
          </li>
          <li class="list-group-item d-flex align-items-center justify-content-between d-none ptkp-employees">
            <div>
              <i class="fa-solid fa-people-roof me-2"></i>
              {{ lang('PTKP employee not set yet please add first!') }}
            </div>
            <div>
              <span class="badge bg-label-danger rounded total-ptkp"></span>
            </div>
          </li>
        </ul>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-sm btn-danger btn-force-proceed" data-bs-dismiss="modal">{{ lang('Proceed Anyway') }}</button>
        <button type="button" class="btn btn-sm btn-secondary btn-return-home">{{ lang('Return to Home') }}</button>
      </div>
    </div>
  </div>
</div>
{{-- modal loading with progress bar --}}
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="text-center mb-2">
                    <i class="fas fa-info-circle fa-5x text-info mb-3"></i>
                    <h3>Process Generate Payroll</h3>
                </div>
                <div class="progress">
                    <div id="progress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

