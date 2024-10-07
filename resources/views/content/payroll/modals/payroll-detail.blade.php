<div class="modal fade" id="detailPayrollModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>Detail Payroll</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="card">
          <div class="card-header">
            <img src="{{ asset('assets/img/header.png') }}" alt="header-uiii">
          </div>
          <div class="card-body">
            <div class="text-center">
              <p class="fs-6 text-black mb-0">TABEL PENGHASILAN PEGAWAI</p>
              <span id="periodeDate"></span>
            </div>
            <div class="table-responsive mb-3">
              <table class="table table-borderless">
                <thead>
                  <tr>
                    <td class="px-0 pb-0">Nama</td>
                    <td class="px-0 pb-0">: <span id="employeeName"></span></td>
                  </tr>
                  <tr>
                    <td class="px-0 pb-0">NRP</td>
                    <td class="px-0 pb-0">: <span id="employeeNrp"></span></td>
                  </tr>
                  <tr>
                    <td class="px-0 pb-0">Jabatan</td>
                    <td class="px-0 pb-0">: <span id="employeePosition"></span></td>
                  </tr>
                  <tr>
                    <td class="px-0 pb-0">Golongan</td>
                    <td class="px-0 pb-0">: <span id="employeeInpassing"></span></td>
                  </tr>
                  <tr>
                    <td class="px-0 pb-0">NPWP</td>
                    <td class="px-0 pb-0">: <span id="employeeTax"></span></td>
                  </tr>
                </thead>
              </table>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th colspan="2">Pendapatan</th>
                  </tr>
                  <tbody id="pendapatanPayroll"></tbody>
                  <tr>
                    <th><b>Total Penghasilan</b></th>
                    <td><span id="totalPendapatan"></span></td>
                  </tr>
                  <tr>
                    <th colspan="2"></th>
                  </tr>
                  <tr>
                    <th colspan="2">Potongan</th>
                  </tr>
                  <tbody id="potonganPayroll"></tbody>
                </thead>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
