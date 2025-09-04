
@extends('super_admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        @if (Session::has('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                <strong>Success!</strong> {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (Session::has('error'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                <strong>Error!</strong> {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">
            <div class="row">
                <div class="card-header border-bottom col-md-6 col-sm-6">
                    <h5 class="card-title mb-0">Super Admin Activity Log</h5>
                </div>
            </div>
            <div class="card-body">

                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Activity</th>
                                <th>Section</th>
                                <th>ID</th>
                                <th>Causer</th>
                                <th>IP Address</th>
                                <th>Properties</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom_css')
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet"
        href="{{ asset('backend/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
@endsection

@section('custom_js')
    <script src="{{ asset('backend/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

    <script src="{{ asset('backend/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

    <script src="{{asset('backend/assets/js/json_format.js')}}"></script>
    <script type="text/javascript">
        $(function () {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ordering: false,
                ajax: "{{ route('activityLog') }}",
                columns: [
                    {data: 'id', render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }},
                    {data: 'description', name: 'description'},
                    {data: 'subject_type', name: 'subject_type'},
                    {data: 'subject_id', name: 'subject_id'},
                    {data: 'causer_id', name: 'causer_id'},
                    {data: 'ip_address', name: 'ip_address'},
                    {data: 'properties', name: 'email'},
                    {data: 'created_at', name: 'created_at'}
                ],
                rowCallback: function (row, data) {
                    let obj = $('td:eq(6)', row);
                    obj.html(jsontohtml(JSON.parse(obj.html())));
                }
            });
        });

        jQuery(document).on("click", "button.admin_delete_alert", function () {
            if (confirm("Are you sure, want to delete?"))
                jQuery(this).parent().submit();
        });
        </script>

@endsection
unnecessary






