@include('admin.top-header')

<div class="main-section">

    @include('admin.header')

    <div class="app-content content container-fluid">

        <div class="breadcrumbs-top d-flex align-items-center bg-light mb-3">

            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb bg-transparent mb-0">

                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>

                    <li class="breadcrumb-item active">
                        Callback Enquiries
                    </li>

                </ol>
            </div>

        </div>

        <div class="content-wrapper pb-4">

            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <h5 class="mb-0">
                        Manage Callback Enquiries
                    </h5>

                    <a href="{{ route('admin.callback-enquiries.export') }}" class="btn btn-success">
                        <i class="fa fa-file-excel-o"></i> Export Excel
                    </a>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>

                                <tr>
                                    <th width="60">#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Location</th>
                                    <th>Form Type</th>
                                    <th>Message</th>
                                    <th>Submitted On</th>
                                    <th width="100">Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($enquiries as $enquiry)

                                    <tr id="row{{ $enquiry->id }}">

                                        <td>{{ $enquiry->id }}</td>

                                        <td>{{ $enquiry->name }}</td>

                                        <td>{{ $enquiry->email }}</td>

                                        <td>{{ $enquiry->phone }}</td>

                                        <td>
                                            {{ $enquiry->country ?? '-' }}
                                            <br>
                                            {{ $enquiry->state ?? '-' }}
                                            <br>
                                            {{ $enquiry->city ?? '-' }}
                                        </td>

                                        <td>
                                            @if($enquiry->form_type == 'popup')
                                                <span class="badge badge-primary">
                                                    Popup
                                                </span>
                                            @else
                                                <span class="badge badge-success">
                                                    {{ ucfirst($enquiry->form_type) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td style="max-width:300px;">
                                            {{ $enquiry->message ?: '-' }}
                                        </td>

                                        <td>
                                            {{ $enquiry->created_at->format('d M Y') }}
                                            <br>
                                            <small>
                                                {{ $enquiry->created_at->format('h:i A') }}
                                            </small>
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.callback-enquiries.show', $enquiry->id) }}"
                                                class="btn btn-info btn-sm">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm"
                                                onclick="deleteEnquiry({{ $enquiry->id }})">

                                                <i class="fa fa-trash"></i>

                                            </button>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9" class="text-center">
                                            No Callback Enquiries Found
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@include('admin.footer')

<script>

    function deleteEnquiry(id) {
        Swal.fire({
            title: 'Delete Enquiry?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            confirmButtonColor: '#d33'
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({

                    url: "{{ url('admin/callback-enquiries') }}/" + id,

                    type: "DELETE",

                    data: {
                        _token: "{{ csrf_token() }}"
                    },

                    success: function (response) {

                        Swal.fire(
                            'Deleted!',
                            response.message,
                            'success'
                        );

                        $("#row" + id).fadeOut(300, function () {
                            $(this).remove();
                        });
                    },

                    error: function () {

                        Swal.fire(
                            'Error!',
                            'Something went wrong.',
                            'error'
                        );

                    }

                });

            }

        });
    }

</script>