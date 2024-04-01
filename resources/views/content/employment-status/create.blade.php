@extends('layouts/layoutMaster')

@section('title', 'Manage Employees')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/tagify/tagify.css') }}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
@endsection

@section('page-style')
    <style>
        .profile-pic {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }

        .custom-file-input {
            display: none;
        }

        .custom-file-label {
            cursor: pointer;
        }

        .circle {
            width: 80px;
            height: 80px;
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
    <script>
        $(document).ready(function() {
            $('#gender').select2({
                placeholder: 'Select'
            });
            $('#religion').select2({
                placeholder: 'Select'
            });
            $('#bloodType').select2({
                placeholder: 'Select'
            });
            $('#rhesusType').select2({
                placeholder: 'Select'
            });
        });

        function previewFile() {
            var preview = document.getElementById('previewImage');
            var file = document.querySelector('input[type=file]').files[0];
            var reader = new FileReader();

            reader.onloadend = function() {
                preview.src = reader.result;
            }

            if (file) {
                reader.readAsDataURL(file);
            } else {
                preview.src = "{{ asset(Storage::url('noavatar.png')) }}";
            }
        }

        function submitForm() {
            $.ajax({
                url: $('#form-employee-data').attr('action'),
                method: 'POST',
                data: $('#form-employee-data').serialize(),
                success: function(response) {
                    $('#employeeModal').modal('hide');
                    window.location.href = baseUrl + '/data-pegawai/' + response.identity_card_number +
                        '/edit?form-id=2';
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        }
    </script>
@endsection

@section('content')
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#employeeModal">
        Launch Employee Modal
    </button>

    <div class="modal fade" id="employeeModal" tabindex="-1" aria-labelledby="employeeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employeeModalLabel">Manage Employees</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form-employee-data" action="{{ api_url('96b9ee5518d176d29048e326de47cc76') }}" method="post">
                        @csrf
                        <div class="text-center">
                            <img id="previewImage" src="{{ asset(Storage::url('noavatar.png')) }}"
                                alt="{{ asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
                            <div class="form-group">
                                <label for="imageUpload" class="custom-file-label">Choose Image</label>
                                <input class="custom-file-input" type="file" id="imageUpload" name="photourl"
                                    accept="image/*" onchange="previewFile()">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Identity Card or Passport <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="identitycardnumber"
                                placeholder="Identity Card Number" autofocus autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="fullname" placeholder="Full Name"
                                autocomplete="off">
                        </div>
                        <!-- Add other form fields here -->
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="submitForm()">Save changes</button>
                </div>
            </div>
        </div>
    </div>
@endsection
