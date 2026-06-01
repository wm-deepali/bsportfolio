@include('admin.top-header')

<div class="main-section">

    @include('admin.header')

    <div class="app-content content container-fluid">

        <div class="breadcrumbs-top d-flex align-items-center bg-light mb-3">

            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb bg-transparent mb-0">

                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Event Enquiries
                    </li>

                </ol>
            </div>

        </div>

        <div class="content-wrapper pb-4">

            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <h5 class="mb-0">
                        Manage Event Enquiries
                    </h5>

                    <a href="{{ route('admin.event-enquiries.export') }}"
                        class="btn btn-success">
                        <i class="fa fa-file-excel-o"></i>
                        Export Excel
                    </a>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>

                                <tr>
                                    <th>#</th>
                                    <th>Event</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Location</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th width="120">Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($enquiries as $enquiry)

                                    <tr id="row{{ $enquiry->id }}">

                                        <td>{{ $enquiry->id }}</td>

                                        <td>
                                            {{ $enquiry->event->title ?? '-' }}
                                        </td>

                                        <td>{{ $enquiry->name }}</td>

                                        <td>{{ $enquiry->email }}</td>

                                        <td>{{ $enquiry->phone }}</td>

                                        <td>
                                            <small>
                                                {{ $enquiry->country ?: '-' }}
                                                <br>
                                                {{ $enquiry->state ?: '-' }}
                                                <br>
                                                {{ $enquiry->city ?: '-' }}
                                            </small>
                                        </td>

                                        <td style="max-width:250px;">
                                            {{ \Illuminate\Support\Str::limit($enquiry->message, 60) }}
                                        </td>

                                        <td>
                                            {{ $enquiry->created_at->format('d M Y') }}
                                            <br>
                                            <small>
                                                {{ $enquiry->created_at->format('h:i A') }}
                                            </small>
                                        </td>

                                        <td>

                                            <div class="btn-group">

                                                <a href="{{ route('admin.event-enquiries.show', $enquiry->id) }}"
                                                    class="btn btn-info btn-sm">
                                                    <i class="fa fa-eye"></i>
                                                </a>

                                                <button type="button"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="deleteEnquiry({{ $enquiry->id }})">

                                                    <i class="fa fa-trash"></i>

                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            No Event Enquiries Found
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
function deleteEnquiry(id)
{
    Swal.fire({
        title: 'Delete Enquiry?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, Delete'
    }).then((result) => {

        if(result.isConfirmed){

            $.ajax({

                url: "{{ url('admin/event-enquiries') }}/" + id,

                type: "DELETE",

                data: {
                    _token: "{{ csrf_token() }}"
                },

                success: function(response){

                    Swal.fire(
                        'Deleted!',
                        response.message,
                        'success'
                    );

                    $("#row"+id).remove();

                }

            });

        }

    });
}
</script>s