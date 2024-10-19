$('#send-slip').click(function(){
      let periode_id = $(this).data('periode_id');
      let periode = '';
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes"
      }).then((result) => {
        if (result.isConfirmed) {
          $.when(
            $.getJSON(apiUrl + '/periode-penggajian/' + periode_id)
            ).done(function(response){
              periode = response.data.periode;
            });
            const form = $(this);
            Swal.fire({
              icon: 'warning',
              title: 'Please enter passphrase KTU.WR.PKPU',
              html: `
                  <div class="mb-3">
                      <label for="passphrase">Passphrase</label>
                      <div class="input-group">
                          <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                              <a href="#" class="input-group-text" id="btn-passphrase-eye"><i class="fas fa-eye"></i></a>
                      </div>
                  </div>
                  <div class="mb-3">
                      <label for="notes">Notes</label>
                      <textarea class="form-control" id="notes" placeholder="Enter Notes"></textarea>
                  </div>
              `,
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              preConfirm: () => {
                  const formData = new FormData();
                  formData.append('id', periode_id);
                  formData.append('periode', periode);
                  formData.append('passphrase', $("#passphrase").val());
                  formData.append('notes', $("#notes").val() ?? "Dokumen telah disetujui dan ditandatanngani oleh KTU.WR.PKPU");
                  formData.append('status', 6);

                  return fetch($(form).data('url'), {
                          method: 'POST',
                          headers: {
                              Authorization: 'Bearer ' + authorization
                          },
                          body: formData
                      })
                      .then(response => response.json())
                      .then(response => {
                          if (!response.success) {
                              throw new Error(response.message);
                          }
                          return response;
                      })
                      .catch(error => {
                          Swal.showValidationMessage(
                              `${error.message}`
                          );
                      });
              },
              allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: result.value.success ? 'success' : 'error',
                        title: result.value.success ? 'Success' : 'Failed',
                        text: result.value.message
                    });
                    location.href = baseUrl + '/jalankan-penggajian';
                }
            });
        }
      });
    });
