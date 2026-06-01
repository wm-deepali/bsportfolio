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
                        Manage Events
                    </li>

                </ol>
            </div>

            <div class="ml-auto mr-2">
                <a href="{{ route('admin.events.create') }}"
                   class="btn btn-primary">

                    <i class="fa fa-plus"></i>
                    Add Event

                </a>
            </div>

        </div>

        <div class="content-wrapper pb-4">

            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show">

                    {{ session('success') }}

                    <button type="button"
                            class="close"
                            data-dismiss="alert">

                        <span>&times;</span>

                    </button>

                </div>

            @endif

            <div class="card">

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-striped table-hover">

                            <thead class="thead-light">

                                <tr>

                                    <th width="60">ID</th>

                                    <th>Event Name</th>

                                    <th width="120">Type</th>

                                    <th width="120">Date</th>

                                    <th width="120">Start</th>

                                    <th width="120">End</th>

                                    <th>Organiser</th>

                                    <th width="120">Status</th>

                                    <th width="120">Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($events as $event)

                                    <tr id="row{{ $event->id }}">

                                        <td>
                                            {{ $event->id }}
                                        </td>

                                        <td>

                                            <strong>
                                                {{ $event->title }}
                                            </strong>

                                            @if($event->venue)

                                                <br>

                                                <small class="text-muted">
                                                    Venue:
                                                    {{ $event->venue }}
                                                </small>

                                            @endif

                                        </td>

                                        <td>

                                            @if($event->event_type == 'offline')

                                                <span class="badge badge-info">
                                                    Offline
                                                </span>

                                            @else

                                                <span class="badge badge-primary">
                                                    Webinar
                                                </span>

                                            @endif

                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}
                                        </td>

                                        <td>
                                            {{ $event->organiser_name }}
                                        </td>

                                        <td>

                                            @if($event->status)

                                                <span class="badge badge-success">
                                                    Active
                                                </span>

                                            @else

                                                <span class="badge badge-danger">
                                                    Inactive
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            <a href="{{ route('admin.events.edit', $event->id) }}"
                                               class="btn btn-sm btn-outline-dark">

                                                <i class="fa fa-pencil"></i>

                                            </a>

                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="deleteEvent({{ $event->id }})">

                                                <i class="fa fa-trash"></i>

                                            </button>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="9"
                                            class="text-center text-muted py-4">

                                            No Events Found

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

    function deleteEvent(id)
    {
        Swal.fire({
            title: 'Delete Event?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete'
        })
        .then((result) => {

            if (result.isConfirmed) {

                $.ajax({

                    url: "{{ url('admin/events') }}/" + id,

                    type: "DELETE",

                    data: {
                        _token: "{{ csrf_token() }}"
                    },

                    success: function(res)
                    {
                        Swal.fire(
                            'Deleted!',
                            res.message,
                            'success'
                        );

                        $("#row" + id)
                            .fadeOut(400, function () {
                                $(this).remove();
                            });
                    }

                });

            }

        });
    }

</script>