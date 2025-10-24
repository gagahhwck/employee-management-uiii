<script>
  $('document').ready(function(){
    $('.info-employee').click(function(){
      let id = $(this).data('id');
      $('#discharge-category').val(this).data('category');
      loading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + id,
        type: 'GET',
        success: function(res){
          let data = res.Data[0];
          $('#fullname').val(data.name);
          $('#position').val(data.positionname);
          $('#nrp').val(data.employee_identity_number);
          $('#date-of-birth').val(data.birthdate ? new Date(data.birthdate).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '-');
          $('#start-date').val(data.work_start_date ? new Date(data.work_start_date).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '-');
          $('#WorkEndDate').val(data.work_end_date ? new Date(data.work_end_date).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '-');
          $.ajax({
            url: "{{ config('api.ema') }}" + '/a83c483e597e174800a6ed4d4d4d4504/0/' + data.employee_identity_number,
            type: 'GET',
            success: function(response){
              Swal.close();
              let document = response ? response.data[0] : null;
              if (document) {
                $('#evidenceNumber').val(document.docnumber);
                $('#evidenceTitle').val(document.docname);
                $('#evidenceDate').val(new Date(document.docstartdate).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }));
                $('#description').html(document.docdesc);
                $('#evidence').attr('href', document.docurl);
                $('#evidence').html(`<i class="fa-solid fa-file"></i>`);
                $('#employeeDischarge').modal('show');
              } else {
                $('#employeeDischarge').modal('show');
              }
            }
          });
        }
      });

    });
  });
</script>
