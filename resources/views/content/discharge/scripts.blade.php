<script>
  $('document').ready(function(){
    $('.info-employee').click(function(){
      let id = $(this).data('id');
      loading();
      $.ajax({
        url: apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/' + id,
        type: 'GET',
        success: function(res){
          let data = res.Data[0];
          $('#fullname').val(data.name);
          $('#position').val(data.positionname);
          $('#nrp').val(data.employee_identity_number);
          $.ajax({
            url: apiUrl + '/797a13a2e4c1d77b274d532f6b14a14c/' + data.employee_identity_number,
            type: 'GET',
            success: function(res){
              console.log(res);
            }
          });
          $.ajax({
            url: apiUrl + '/a83c483e597e174800a6ed4d4d4d4504/0/' + data.employee_identity_number,
            type: 'GET',
            success: function(response){
              Swal.close();
              let document = response ? response.data[0] : null;
              console.log(document);
              $('#employeeDischarge').modal('show');
            },
          });
        }
      });

    });
  });
</script>
