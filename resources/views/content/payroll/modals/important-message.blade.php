<div class="modal fade" id="importantModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCenterTitle">{{ lang('Payroll Checklist') }}</h5>
      </div>
      <div class="modal-body">
        <p>{{ lang('We Recomended to make sure this data is fullfill') }}</p>
        <div class="accordion" id="accordionStyle1">
          {{-- email employees --}}
          <div class="accordion-item card d-none email-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingEmail">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-regular fa-envelope"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-email"></span>
                </div>
                {{ lang('Checking employee email not yet set need action!') }}
              </button>
            </h2>
            <div id="accordingEmail" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-email-list"></div>
              </div>
            </div>
          </div>
          {{-- identity employees --}}
          <div class="accordion-item card d-none identity-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingIdentity">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-regular fa-address-card"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-nrp"></span>
                </div>
                {{ lang('Checking employee not yet have NRP need action!') }}
              </button>
            </h2>
            <div id="accordingIdentity" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-identity-list"></div>
              </div>
            </div>
          </div>
          {{-- rank employees --}}
          <div class="accordion-item card d-none rank-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingRank">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-solid fa-ranking-star"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-rank"></span>
                </div>
                {{ lang('Checking employee not set rank need to action!') }}
              </button>
            </h2>
            <div id="accordingRank" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-rank-list"></div>
              </div>
            </div>
          </div>
          {{-- work start date employees --}}
          <div class="accordion-item card d-none work-start-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingWorkDate">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-solid fa-calendar-days"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-work-date"></span>
                </div>
                {{ lang('Employee not set work start date need to action!') }}
              </button>
            </h2>
            <div id="accordingWorkDate" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-work-start-list"></div>
              </div>
            </div>
          </div>
          {{-- position employees --}}
          <div class="accordion-item card d-none position-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingPosition">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-solid fa-users-between-lines"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-position"></span>
                </div>
                {{ lang('Employee not set position need to action!') }}
              </button>
            </h2>
            <div id="accordingPosition" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-position-list"></div>
              </div>
            </div>
          </div>
          {{-- bank employees --}}
          <div class="accordion-item card d-none bank-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingBank">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-solid fa-building-columns"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-bank-account"></span>
                </div>
                {{ lang('Employee not set Bank Account please add first!') }}
              </button>
            </h2>
            <div id="accordingBank" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-bank-list"></div>
              </div>
            </div>
          </div>
          {{-- bank number employees --}}
          <div class="accordion-item card d-none bank-number-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingBankNumber">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-solid fa-money-check-dollar"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-bank-number"></span>
                </div>
                {{ lang('Employee Bank Number not set yet please add first!') }}
              </button>
            </h2>
            <div id="accordingBankNumber" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-bank-number-list"></div>
              </div>
            </div>
          </div>
          {{-- ptkp employees --}}
          <div class="accordion-item card d-none ptkp-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingFamily">
                <i class="fa-solid fa-people-roof"></i>
                {{ lang('PTKP employee not set yet please add first!') }}
              </button>
            </h2>
            <div id="accordingFamily" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-family-list"></div>
              </div>
            </div>
          </div>
        </div>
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
