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
                        Manage Services
                    </li>

                </ol>
            </div>

            <div class="ml-auto mr-2">
                <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Add Service
                </a>
            </div>

        </div>

        <div class="content-wrapper pb-4">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">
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

                                    <th width="120">Image</th>

                                    <th>Title</th>

                                    <th width="120">Home</th>

                                    <th width="120">Status</th>

                                    <th width="120">Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($services as $service)

                                    <tr id="row{{ $service->id }}">

                                        <td>
                                            {{ $service->id }}
                                        </td>

                                        <td>

                                            @if($service->image)

                                                <img src="{{ asset('storage/' . $service->image) }}"
                                                     width="70"
                                                     class="img-thumbnail">

                                            @else

                                                <span class="text-muted">
                                                    No Image
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            <strong>
                                                {{ $service->title }}
                                            </strong>

                                            @if($service->slug)
                                                <br>
                                                <small class="text-muted">
                                                    {{ $service->slug }}
                                                </small>
                                            @endif

                                        </td>

                                        <td>

                                            @if($service->show_home)

                                                <span class="badge badge-success">
                                                    Yes
                                                </span>

                                            @else

                                                <span class="badge badge-secondary">
                                                    No
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            @if($service->status)

                                                <span class="badge badge-primary">
                                                    Active
                                                </span>

                                            @else

                                                <span class="badge badge-danger">
                                                    Inactive
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            <a href="{{ route('admin.services.edit', $service->id) }}"
                                               class="btn btn-sm btn-outline-dark">

                                                <i class="fa fa-pencil"></i>

                                            </a>

                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="deleteService({{ $service->id }})">

                                                <i class="fa fa-trash"></i>

                                            </button>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="6"
                                            class="text-center text-muted py-4">

                                            No Services Found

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

    function deleteService(id)
    {
        Swal.fire({
            title: 'Delete Service?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete'
        })
        .then((result) => {

            if (result.isConfirmed) {

                $.ajax({

                    url: "{{ url('admin/services') }}/" + id,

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

                        $("#row" + id).fadeOut(400, function () {
                            $(this).remove();
                        });
                    },

                    error: function()
                    {
                        Swal.fire(
                            'Error',
                            'Something went wrong.',
                            'error'
                        );
                    }

                });

            }

        });
    }

</script>