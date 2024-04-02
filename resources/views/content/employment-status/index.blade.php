@extends('layouts/layoutMaster')
@section('title', lang('Employee Personal Data'))

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/jszip/jszip.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/pdfmake/pdfmake.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.html5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.print.js') }}"></script>
@endsection

@section('page-style')
    <style>
        .pdf-body {
            background-image: url('/assets/img/loading.gif');
            background-repeat: no-repeat;
            background-position: center;
        }

        .invalid-feedback {
            color: red;
            font-size: 0.875rem;
            /* sesuaikan ukuran font sesuai kebutuhan */
        }

        .number-input {
            position: relative;
        }

        .number-input .input-group {
            position: relative;
        }

        .number-input input[type=number]::-webkit-inner-spin-button,
        .number-input input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .number-input input[type=number] {
            -moz-appearance: textfield;
        }

        .number-input button {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 30px;
            /* Adjust as needed */
            z-index: 1;
        }
    </style>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTables untuk setiap tabel di dalam tab pane
            let tableLineCardActive = $('#table-line-card-active').DataTable({
                lengthMenu: [
                    [25, 50, 100, -1],
                    [25, 50, 100, "All"]
                ],
                order: [
                    [0, 'asc']
                ],
                dom: 'Bfrtip',
                responsive: true
            });

            let tableFunctionalPositionAcademic = $('#table-functional-position-academic').DataTable({
                lengthMenu: [
                    [25, 50, 100, -1],
                    [25, 50, 100, "All"]
                ],
                order: [
                    [0, 'asc']
                ],
                dom: 'Bfrtip',
                responsive: true
            });

            let tableFunctionalPositionInpassing = $('#table-functional-position-inpassing').DataTable({
                lengthMenu: [
                    [25, 50, 100, -1],
                    [25, 50, 100, "All"]
                ],
                order: [
                    [0, 'asc']
                ],
                dom: 'Bfrtip',
                responsive: true
            });

            // Memanggil fungsi pencarian saat tab diubah
            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                let targetTab = $(e.target).attr("href"); // mendapatkan id tab yang sedang aktif
                let table;

                if (targetTab === "#navs-tabs-line-card-active") {
                    table = tableLineCardActive;
                } else if (targetTab === "#navs-tabs-functional-position-academic") {
                    table = tableFunctionalPositionAcademic;
                } else if (targetTab === "#navs-tabs-functional-position-inpassing") {
                    table = tableFunctionalPositionInpassing;
                }

                let searchInput = $(targetTab).find('.search-input').val()
                    .trim(); // mendapatkan nilai input pencarian

                // Melakukan pencarian
                table.search(searchInput).draw();
            });
        });

        function openModalEmployeeClassification() {
            $('#employeeClassificationModal').modal('show')
        }

        function openModalAcademicPosition() {
            $('#academicPositionModal').modal('show');
        }

        function openModalInpassingPromotion() {
            $('#inpassingPromotionModal').modal('show');
        }

        function saveEmployeeClassification() {
            var name = $('#name').val();
            var description = $('#description').val();
            var employeeType = $('#employeeType').val();
            var activeStatus = $('#activeStatus').val();

            $.ajax({
                url: '{{ route('data-status.store') }}',
                type: 'POST',
                data: {
                    name: name,
                    description: description,
                    employeetypename: employeeType,
                    activestatus: activeStatus
                },
                success: function(response) {
                    $('#employeeClassificationModal').modal('hide');
                    alert('Employee classification details saved successfully!');
                    // Tambahkan kode lain sesuai kebutuhan, misalnya: refresh tabel data atau tindakan lainnya
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    alert('An error occurred while saving employee classification details.');
                }
            });
        }

        function increaseValueLevel() {
            var value = parseInt(document.getElementById('level').value, 10);
            value = isNaN(value) ? 0 : value;
            value++;
            document.getElementById('level').value = value;
        }

        function increaseValueCreditScore() {
            var valueCreditScore = parseInt(document.getElementById('creditScore').value, 10);
            valueCreditScore = isNaN(valueCreditScore) ? 0 : valueCreditScore;
            valueCreditScore++;
            document.getElementById('creditScore').value = valueCreditScore;
        }


        function decreaseValueLevel() {
            var value = parseInt(document.getElementById('level').value, 10);
            value = isNaN(value) ? 0 : value;
            if (value > 0) {
                value--;
                document.getElementById('level').value = value;
            }
        }

        function decreaseValueCreditScore() {
            var valueCreditScore = parseInt(document.getElementById('creditScore').value, 10);
            valueCreditScore = isNaN(valueCreditScore) ? 0 : valueCreditScore;
            if (valueCreditScore > 0) {
                valueCreditScore--;
                document.getElementById('creditScore').value = valueCreditScore;
            }
        }
    </script>
@endsection



@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-style1">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}">{{ lang('Home') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="javascript:void(0);">{{ lang('Employee Status') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ lang('Employee Status Data') }}</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
                <h5>
                    {{ lang('Status Data') }}
                </h5>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div>
                    <ul class="nav nav-tabs tabs-line" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                                data-bs-target="#navs-tabs-line-card-active">{{ lang('Employee Classification Details') }}</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                data-bs-target="#navs-tabs-functional-position-academic">{{ lang('Academic Position') }}</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                data-bs-target="#navs-tabs-functional-position-inpassing">{{ lang('Inpassing and Promotion') }}</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="navs-tabs-line-card-active" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                <div>
                                    <span>{{ lang('Employee Classification Detailed Master Data') }}</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <form class="me-2">
                                        <div class="input-group">
                                            <!-- Tempatkan input filter di sini jika ada -->
                                        </div>
                                    </form>

                                    <div class="input-group">
                                        <button type="button" class="btn btn-primary ms-2"
                                            onclick="openModalEmployeeClassification()">
                                            <i class="fas fa-plus"></i> {{ lang('Add Employee Classification Details') }}
                                        </button>
                                    </div>

                                    <!-- Modal -->
                                    <div class="modal fade" id="employeeClassificationModal" tabindex="-1"
                                        aria-labelledby="employeeClassificationModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="employeeClassificationModalLabel">Add
                                                        Employee Classification Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="employeeClassificationForm">
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Name<span
                                                                    class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="name"
                                                                name="name">
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="description" class="form-label">Description</label>
                                                            <textarea class="form-control" id="description" name="description"></textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="employeeType" class="form-label">Employee
                                                                Classification<span class="text-danger">*</span></label>
                                                            <select class="form-select" id="employeeType"
                                                                name="employeeType">
                                                                <option value="">Choose</option> <!-- Opsi default -->
                                                                @php
                                                                    $uniqueTypes = array_unique(
                                                                        array_column(
                                                                            $employment_status,
                                                                            'employeetypename',
                                                                        ),
                                                                    );
                                                                @endphp
                                                                @foreach ($uniqueTypes as $type)
                                                                    <option value="{{ $type }}">
                                                                        {{ $type }}</option>
                                                                @endforeach
                                                            </select>
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="activeStatus" class="form-label">Active
                                                                Status<span class="text-danger">*</span></label>
                                                            <select class="form-select" id="activeStatus"
                                                                name="activeStatus">
                                                                <option value="">Choose</option>
                                                                <!-- Opsi default -->
                                                                <option value="1">Active</option>
                                                                <option value="0">Non-Active</option>
                                                            </select>
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary"
                                                        onclick="saveEmployeeClassification()">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <table id="table-line-card-active" class="table table-responsive table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No.</th>
                                        <th>{{ lang('Name') }}</th>
                                        <th>{{ lang('Description') }}</th>
                                        <th>{{ lang('Employee Classification') }}</th>
                                        <th>{{ lang('Active Status') }}</th>
                                        <th>{{ lang('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($employment_status as $item)
                                        <tr>
                                            <td>{{ no($employment_status, $loop) }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->desc }}</td>
                                            <td>{{ $item->employeetypename }}</td>
                                            <td class="text-center">{!! $item->activestatus == '1'
                                                ? '<span class="badge bg-success">Active</span>'
                                                : '<span class="badge bg-danger">Non-Active</span>' !!}</td>
                                            <td>
                                                <a class="btn"
                                                    href="{{ route('data-status-pegawai.show', $item->activestatus) }}"
                                                    data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
                                                    <i class="text-warning fas fa-pen"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">{{ lang('No Data Available') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="navs-tabs-functional-position-academic" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                <div>
                                    <span>{{ lang('Academic Position Master Data') }}</span>
                                </div>
                                <form>
                                    <div class="input-group">
                                        <button type="button" class="btn btn-primary ms-2"
                                            onclick="openModalAcademicPosition()">
                                            <i class="fas fa-plus"></i> {{ lang('Add Academic Position') }}
                                        </button>
                                    </div>

                                    <!-- Modal -->
                                    <div class="modal fade" id="academicPositionModal" tabindex="-1"
                                        aria-labelledby="academicPositionModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="academicPositionModalLabel">
                                                        Add Academic Position</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="academicPositionForm">
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Name<span
                                                                    class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="name"
                                                                name="name" placeholder="Example : Expert Assistant">
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="employeeType" class="form-label">Employee
                                                                Classification<span class="text-danger">*</span></label>
                                                            <select class="form-select" id="employeeType"
                                                                name="employeeType">
                                                                <option value="">Choose</option>
                                                                <!-- Opsi default -->
                                                                @php
                                                                    $uniqueTypes = array_unique(
                                                                        array_column(
                                                                            $employment_status,
                                                                            'employeetypename',
                                                                        ),
                                                                    );
                                                                @endphp
                                                                @foreach ($uniqueTypes as $type)
                                                                    <option value="{{ $type }}">
                                                                        {{ $type }}</option>
                                                                @endforeach
                                                            </select>
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>


                                                        <div class="mb-3">
                                                            <label for="abbreviation" class="form-label">Abbreviation<span
                                                                    class="text-danger">*</span></label>
                                                            <textarea class="form-control" id="abbreviation" name="abbreviation" placeholder="Example : AA"></textarea>
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="description" class="form-label">Description<span
                                                                    class="text-danger">*</span></label>
                                                            <textarea class="form-control" id="description" name="description" placeholder="Example : Description"></textarea>
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>

                                                        <div class="mb-3 number-input">
                                                            <label for="level" class="form-label">Level<span
                                                                    class="text-danger">*</span></label>
                                                            <div class="input-group">
                                                                <input type="number" class="form-control" id="level"
                                                                    name="level">
                                                                <button type="button" class="btn btn-outline-secondary"
                                                                    onclick="increaseValueLevel()">+</button>
                                                                <button type="button" class="btn btn-outline-secondary"
                                                                    onclick="decreaseValueLevel()">-</button>
                                                            </div>
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>


                                                        <div class="mb-3">
                                                            <label for="activeStatus" class="form-label">Active
                                                                Status<span class="text-danger">*</span></label>
                                                            <select class="form-select" id="activeStatus"
                                                                name="activeStatus">
                                                                <option value="">Choose</option>
                                                                <!-- Opsi default -->
                                                                <option value="1">Active</option>
                                                                <option value="0">Non-Active</option>
                                                            </select>
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary"
                                                        onclick="saveEmployeeClassification()">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </form>
                            </div>
                            <table class="table table-responsive table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No.</th>
                                        <th>{{ lang('Name') }}</th>
                                        <th>{{ lang('Employee Classification') }}</th>
                                        <th>{{ lang('Active Status') }}</th>
                                        <th>{{ lang('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($academic_position as $item)
                                        <tr>
                                            <td>{{ no($academic_position, $loop) }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->employeetypename }}</td>
                                            <td class="text-center">{!! $item->activestatus == '1'
                                                ? '<span class="badge bg-success">Active</span>'
                                                : '<span class="badge bg-danger">Non-Active</span>' !!}</td>
                                            <td>
                                                <a class="btn"
                                                    href="{{ route('data-status-pegawai.show', $item->activestatus) }}"
                                                    data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
                                                    <i class="text-warning fas fa-pen"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">{{ lang('No Data Available') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="navs-tabs-functional-position-inpassing" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                <div>
                                    <span>{{ lang('Data Master Inpassing and Promotion') }}</span>
                                </div>
                                <form>
                                    <div class="input-group">
                                        <button type="button" class="btn btn-primary ms-2"
                                            onclick="openModalInpassingPromotion()">
                                            <i class="fas fa-plus"></i> {{ lang('Add Inpassing') }}
                                        </button>
                                    </div>

                                    <!-- Modal -->
                                    <div class="modal fade" id="inpassingPromotionModal" tabindex="-1"
                                        aria-labelledby="inpassingPromotionModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="inpassingPromotionModalLabel">Add
                                                        Inpassing</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="academicPositionForm">
                                                        <div class="mb-3">
                                                            <label for="rank" class="form-label">Rank<span
                                                                    class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="rank"
                                                                name="rank" placeholder="Example : Coach">
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="group" class="form-label">Group<span
                                                                    class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="group"
                                                                name="group" placeholder="Example : Gol. IV/a">
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="academicPosition" class="form-label">Academic
                                                                Position<span class="text-danger">*</span></label>
                                                            <select class="form-select" id="academicPosition"
                                                                name="academicPosition">
                                                                <option value="">Choose</option>
                                                                <!-- Opsi default -->
                                                                @php
                                                                    $uniqueTypes = array_unique(
                                                                        array_column($academic_position, 'name'),
                                                                    );
                                                                @endphp
                                                                @foreach ($uniqueTypes as $type)
                                                                    <option value="{{ $type }}">
                                                                        {{ $type }}</option>
                                                                @endforeach
                                                            </select>
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>

                                                        <div class="mb-3 number-input">
                                                            <label for="creditScore" class="form-label">Credit Score<span
                                                                    class="text-danger">*</span></label>
                                                            <div class="input-group">
                                                                <input type="number" class="form-control"
                                                                    id="creditScore" name="creditScore"
                                                                    placeholder="Example: 100">
                                                                <button type="button" class="btn btn-outline-secondary"
                                                                    onclick="increaseValueCreditScore()">+</button>
                                                                <button type="button" class="btn btn-outline-secondary"
                                                                    onclick="decreaseValueCreditScore()">-</button>
                                                            </div>
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="description" class="form-label">Description<span
                                                                    class="text-danger">*</span></label>
                                                            <textarea class="form-control" id="description" name="description" placeholder="Example : Description"></textarea>
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="activeStatus" class="form-label">Active
                                                                Status<span class="text-danger">*</span></label>
                                                            <select class="form-select" id="activeStatus"
                                                                name="activeStatus">
                                                                <option value="">Choose</option>
                                                                <!-- Opsi default -->
                                                                <option value="1">Active</option>
                                                                <option value="0">Non-Active</option>
                                                            </select>
                                                            <div class="invalid-feedback">This field should be required.
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary"
                                                        onclick="saveEmployeeClassification()">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <table class="table table-responsive table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No.</th>
                                        <th>{{ lang('Rank') }}</th>
                                        <th>{{ lang('Group') }}</th>
                                        <th>{{ lang('Academic Position') }}</th>
                                        <th>{{ lang('Active Status') }}</th>
                                        <th>{{ lang('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($inpassing as $item)
                                        <tr>
                                            <td>{{ no($inpassing, $loop) }}</td>
                                            <td>{{ $item->rankname }}</td>
                                            <td>{{ $item->rankgroup }}</td>
                                            <td>{{ $item->employmentfunctionname }}</td>
                                            <td class="text-center">{!! $item->rankactivestatus == '1'
                                                ? '<span class="badge bg-success">Active</span>'
                                                : '<span class="badge bg-danger">Non-Active</span>' !!}</td>
                                            <td>
                                                <a class="btn"
                                                    href="{{ route('data-status-pegawai.edit', $item->rankactivestatus) }}"
                                                    data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
                                                    <i class="text-warning fas fa-pen"></i>
                                                </a>
                                                @if ($item->rankactivestatus == 0)
                                                    <a class="btn"
                                                        href="{{ route('data-status-pegawai.edit', $item->rankactivestatus) }}"
                                                        data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
                                                        <i class="text-warning fas fa-pen"></i>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">{{ lang('No Data Available') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
