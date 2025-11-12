<script>
        $(document).ready(function() {
          // classification scripts
          $('.add-classification-detail').click(function() {
            $('#employeeClassificationModal').modal('show');
            $('#employeeClassificationModalLabel').text(`{{ lang('Add Employee Classification Details') }}`);
            $('.btn-classification').text(`{{ lang('Save') }}`);
            $('#endpoint-classification').val($(this).data('url'));
            $('#method-classification').val('POST');
            $('#id-classification').val('');
            $('#name-classification').val('');
            $('#desc-classification').val('');
            $('#employmentypeid-classification').val('');
            $('#activestatus-classification').val('');
          });

          $('.edit-classification-detail').click(function() {
            $('#employeeClassificationModal').modal('show');
            $('#employeeClassificationModalLabel').text(`{{ lang('Edit Employee Classification Details') }}`);
            $('.btn-classification').text(`{{ lang('Update') }}`);
            $('#endpoint-classification').val($(this).data('url'));
            $('#method-classification').val('POST');
            $('#id-classification').val($(this).data('id'));
            $('#name-classification').val($(this).data('name'));
            $('#desc-classification').val($(this).data('desc'));
            $('#employmentypeid-classification').val($(this).data('employeetypeid'));
            $('#activestatus-classification').val($(this).data('activestatus'));
          });

          $('#employeeClassificationForm').submit(function(e){
            e.preventDefault();
            const form = $(this);
            const formClassification = new FormData();
            formClassification.append('employmentstatusid', $('#id-classification').val() ?? '');
            formClassification.append('name', $('#name-classification').val());
            formClassification.append('desc', $('#desc-classification').val() ?? '');
            formClassification.append('employmentypeid', $('#employmentypeid-classification').val());
            formClassification.append('activestatus', $('#activestatus-classification').val());
            formClassification.append('_method', $('#method-classification').val());
            loading();
            $.ajax({
              url : "{{ config('api.ema') }}" + $('#endpoint-classification').val(),
              type: 'POST',
              data: formClassification,
              contentType: false,
              processData: false,
              success: function(response){
                $('#employeeClassificationModal').modal('hide');
                Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: response.message,
                });
                location.reload();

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
            });
          });

          // academic position scripts
          $('.add-position-academic').click(function() {
            $('#academicPositionModal').modal('show');
            $('#academicPositionModalLabel').text(`{{ lang('Add Academic Position') }}`);
            $('.btn-academic').text(`{{ lang('Save') }}`);
            $('#endpoint-academic').val($(this).data('url'));
            $('#method-academic').val('POST');
            $('#id-academic').val('');
            $('#name-academic').val('');
            $('#description-academic').val('');
            $('#level-academic').val('');
            $('#abbreviation-academic').val('');
            $('#employeeType-academic').val('');
            $('#activeStatus-academic').val('');
          });

          $('.edit-position-academic').click(function(){
            $('#academicPositionModal').modal('show');
            $('#academicPositionModalLabel').text(`{{ lang('Edit Academic Position') }}`);
            $('.btn-academic').text(`{{ lang('Update') }}`);
            $('#endpoint-academic').val($(this).data('url'));
            $('#method-academic').val('POST');
            $('#id-academic').val($(this).data('id'));
            $('#name-academic').val($(this).data('name'));
            $('#description-academic').val($(this).data('desc'));
            $('#level-academic').val($(this).data('tier'));
            $('#abbreviation-academic').val($(this).data('abbreviation'));
            $('#employeeType-academic').val($(this).data('employeetypeid'));
            $('#activeStatus-academic').val($(this).data('activestatus'));
          });

          $('#academicPositionForm').submit(function(e){
            e.preventDefault();
            const form = $(this);
            const formAcademicPosition = new FormData();
            formAcademicPosition.append('employmentfunctionid', $('#id-academic').val() ?? '');
            formAcademicPosition.append('name', $('#name-academic').val());
            formAcademicPosition.append('abbreviation', $('#abbreviation-academic').val() ?? '');
            formAcademicPosition.append('desc', $('#description-academic').val() ?? '');
            formAcademicPosition.append('tier', $('#level-academic').val());
            formAcademicPosition.append('employmentypeid', $('#employeeType-academic').val());
            formAcademicPosition.append('activestatus', $('#activeStatus-academic').val());
            formAcademicPosition.append('_method', $('#method-academic').val());
            loading();
            $.ajax({
              url : "{{ config('api.ema') }}" + $('#endpoint-academic').val(),
              type: 'POST',
              data: formAcademicPosition,
              contentType: false,
              processData: false,
              success: function(response){
                $('#academicPositionModal').modal('hide');
                Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: response.message,
                });
                location.reload();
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
            });
          });

          // promotion scripts
          $('.add-promotion').click(function() {
            $('#inpassingPromotionModal').modal('show');
            $('#inpassingPromotionModalLabel').text(`{{ lang('Add Inpassing') }}`);
            $('.btn-promotion').text(`{{ lang('Save') }}`);
            $('#endpoint-promotion').val($(this).data('url'));
            $('#method-promotion').val('POST');
            $('#id-promotion').val('');
            $('#rank-promotion').val('');
            $('#group-promotion').val('');
            $('#score-promotion').val('');
            $('#desc-promotion').html('');
            $('#academic-promotion').html('');
            $('#activeStatus-promotion').val('');
          });

          $('.edit-promotion').click(function(){
            $('#inpassingPromotionModal').modal('show');
            $('#inpassingPromotionModalLabel').text(`{{ lang('Edit Inpassing') }}`);
            $('.btn-promotion').text(`{{ lang('Update') }}`);
            $('#endpoint-promotion').val($(this).data('url'));
            $('#method-promotion').val('POST');
            $('#id-promotion').val($(this).data('id'));
            $('#rank-promotion').val($(this).data('rankname'));
            $('#group-promotion').val($(this).data('rankgroup'));
            $('#score-promotion').val($(this).data('score'));
            $('#desc-promotion').html($(this).data('rankdesc'));
            $('#academic-promotion').html(`<option value="${$(this).data('academic_id')}" selected>${$(this).data('academic_name')}</option>`);
            $('#activeStatus-promotion').val($(this).data('active'));
          });

          $('#academic-promotion').select2(data_select2({
            placeholder: 'Select',
            dropdownParent: $('#inpassingPromotionModal'),
            url: "{{ config('api.ema') }}" + '/79663a73db8d080be13ee387c057585d/0/0/1',
            callback: (response) => response.data.map(function(item) {
                return {
                    id: item.id,
                    text: item.name,
                }
            })
          }));

          $('#promotionForm').submit(function(e){
            e.preventDefault();
            const form = $(this);
            const formPromotion = new FormData();
            formPromotion.append('employmentrankid', $('#id-promotion').val() ?? '');
            formPromotion.append('name', $('#rank-promotion').val());
            formPromotion.append('group', $('#group-promotion').val() ?? '');
            formPromotion.append('desc', $('#desc-promotion').val() ?? '');
            formPromotion.append('creditscore', $('#score-promotion').val());
            formPromotion.append('employmenfunctionid', $('#academic-promotion').val());
            formPromotion.append('activestatus', $('#activeStatus-promotion').val());
            formPromotion.append('_method', $('#method-promotion').val());
            loading();
            $.ajax({
              url : "{{ config('api.ema') }}" + $('#endpoint-promotion').val(),
              type: 'POST',
              data: formPromotion,
              contentType: false,
              processData: false,
              success: function(response){
                $('#inpassingPromotionModal').modal('hide');
                Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: response.message,
                });
                location.reload();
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
            });
          });
        });
    </script>
