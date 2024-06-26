<script>
  function getEmployeeSalary(index, resPeriodId, errorHtml)
  {
    idCard = $('#employeeLists').val()[index];
    if (index >= $('#employeeLists').val().length || idCard == undefined) {
      $('#loadingModal').modal('hide');
      Swal.fire({
        position: "center",
        icon: "success",
        title: "Payroll successfully Generated",
        text: "Run Payroll instead?",
        html: `Error Log: <br><ul>${errorHtml}</ul>`,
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
    } else {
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
            errorHtml += '<li>Employment Rank for '+ responseEmployee.fullname +' is not set yet</li>';
            $('#progress').css('width', (index + 1) * 100 / $('#employeeLists').val().length + '%');
            getEmployeeSalary(index + 1, resPeriodId, errorHtml);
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
                          basicSalary = {"nominal": 0};
                          bebanGaji(penggajianId, index, basicSalary, resPeriodId, employeeRankId, yearsOfWork, responseEmployee, errorHtml);
                        } else {
                          $.each(response.data, function(i, salary){
                            if (i == 0) {
                              basicSalary = salary;
                              bebanGaji(penggajianId, index, basicSalary, resPeriodId, employeeRankId, yearsOfWork, responseEmployee, errorHtml);
                            }
                          });
                        }
                      }
                    });
                  } else {
                    basicSalary = {"nominal": 0};
                    bebanGaji(penggajianId, index, basicSalary, resPeriodId, employeeRankId, yearsOfWork, responseEmployee, errorHtml);
                  }
                }
              },
              error: function(response) {
                errors = JSON.parse(response.responseText).errors;
                $.each(errors, function(i, error){
                  errorHtml += '<li>'+error+'</li>';
                });
                $('#progress').css('width', (index + 1) * 100 / $('#employeeLists').val().length + '%');
                getEmployeeSalary(index + 1, resPeriodId, errorHtml);
              }
            });
          }
        }
      });
    }
  }

  function bebanGaji(penggajianId, index, basicSalary, resPeriodId, employeeRankId, yearsOfWork, responseEmployee, errorHtml)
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
              url: apiUrl + '/pendapatan?filters[employment_rank_id]='+employeeRankId+'&filters[lama_kerja]='+yearsOfWork+'&filters[tipe_pendapatan_id]=2&filters[nama]='+item.nama+'&filters[position_id]='+(responseEmployee.position_history ? responseEmployee.position_history.position_id : '')+'&filters[status_kepegawaian_id]='+(responseEmployee.employment_status_history ? responseEmployee.employment_status_history.employment_status_id : ''),
              type: 'GET',
              async: false,
              success: function(response){
                if (response.data.length > 0) {
                  return console.log(response.data);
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
                      } else if (salary.nama == "Tunjangan Kinerja") {
                        $.ajax({
                          url: apiUrl + '/2200e114e171737b3588a912a77db23d/0/'+responseEmployee.identity_card_number+'/1/0',
                          type: 'GET',
                          async: false,
                          success: function(response){
                            let nominal = salary.nominal;
                            if (response.data.length > 0) {
                              $.each(response.data, function(i, data){
                                $.ajax({
                                  url: apiUrl + '/pendapatan?filters[employment_rank_id]='+employeeRankId+'&filters[lama_kerja]='+yearsOfWork+'&filters[tipe_pendapatan_id]=2&filters[nama]='+item.nama+'&filters[position_id]='+(response.position_id)+'&filters[status_kepegawaian_id]='+(responseEmployee.employment_status_history ? responseEmployee.employment_status_history.employment_status_id : ''),
                                  type: 'GET',
                                  async: false,
                                  success: function(response){
                                    if (response.data.length > 0) {
                                      $.each(response.data, function(i, salary){
                                        if (salary.nama == "Tunjangan Kinerja") {
                                          nominal += salary.nominal;
                                        }
                                      });
                                    }
                                  }
                                })
                              });
                            }
                            formDataEmployeeGaji.append('nominal', nominal);
                          }
                        })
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
                getEmployeeSalary(index + 1, resPeriodId, errorHtml);
              }
            },
            error: function(xhr, status, error){
              errors = JSON.parse(xhr.responseText).errors;
              $.each(errors, function(i, error){
                errorHtml += '<li>'+error+'</li>';
              });
              $('#progress').css('width', (index + 1) * 100 / $('#employeeLists').val().length + '%');
              getEmployeeSalary(index + 1, resPeriodId, errorHtml);
            }
          })
        });
      }
    });
  }
</script>
