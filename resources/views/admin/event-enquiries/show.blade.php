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

                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.event-enquiries.index') }}">
                            Event Enquiries
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        View Enquiry
                    </li>

                </ol>

            </div>

            <div class="ml-auto">

                <a href="{{ route('admin.event-enquiries.index') }}"
                    class="btn btn-secondary">

                    <i class="fa fa-arrow-left"></i>
                    Back

                </a>

            </div>

        </div>

        <div class="content-wrapper pb-4">

            <div class="card">

                <div class="card-header">

                    <h4 class="mb-0">
                        Event Enquiry #{{ $enquiry->id }}
                    </h4>

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6 mb-4">
                            <label><strong>Event</strong></label>
                            <p>
                                {{ $enquiry->event->title ?? '-' }}
                            </p>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label><strong>Name</strong></label>
                            <p>
                                {{ $enquiry->name }}
                            </p>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label><strong>Email</strong></label>
                            <p>
                                {{ $enquiry->email }}
                            </p>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label><strong>Phone</strong></label>
                            <p>
                                {{ $enquiry->phone }}
                            </p>
                        </div>

                        <div class="col-md-4 mb-4">
                            <label><strong>Country</strong></label>
                            <p>
                                {{ $enquiry->country ?: '-' }}
                            </p>
                        </div>

                        <div class="col-md-4 mb-4">
                            <label><strong>State</strong></label>
                            <p>
                                {{ $enquiry->state ?: '-' }}
                            </p>
                        </div>

                        <div class="col-md-4 mb-4">
                            <label><strong>City</strong></label>
                            <p>
                                {{ $enquiry->city ?: '-' }}
                            </p>
                        </div>

                        <div class="col-md-12 mb-4">

                            <label>
                                <strong>Message</strong>
                            </label>

                            <div class="border rounded p-3 bg-light">

                                {!! nl2br(e($enquiry->message ?: 'No message provided.')) !!}

                            </div>

                        </div>

                        <div class="col-md-6">

                            <label>
                                <strong>Created At</strong>
                            </label>

                            <p>
                                {{ $enquiry->created_at->format('d M Y h:i A') }}
                            </p>

                        </div>

                        <div class="col-md-6">

                            <label>
                                <strong>Updated At</strong>
                            </label>

                            <p>
                                {{ $enquiry->updated_at->format('d M Y h:i A') }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@include('admin.footer')