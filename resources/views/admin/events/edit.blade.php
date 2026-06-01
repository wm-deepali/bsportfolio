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

                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.events.index') }}">
                            Manage Events
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Edit Event
                    </li>
                </ol>
            </div>
        </div>

        <div class="content-wrapper pb-4">

            <div class="card shadow-sm">

                <div class="card-header">
                    <strong>Edit Event</strong>
                </div>

                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="eventForm"
                          method="POST"
                         action="{{ route('admin.events.update', $event->id) }}">

                        @csrf
@method('PUT')

                        <div class="form-group">
                            <label>Event Name *</label>

                            <input type="text"
                                   name="title"
                                   id="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $event->title) }}"
                                   required>

                            @error('title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label>Slug</label>

                            <input type="text"
                                   name="slug"
                                   id="slug"
                                   class="form-control @error('slug') is-invalid @enderror"
                                  value="{{ old('slug', $event->slug) }}">

                            @error('slug')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label>Event Type *</label>

                            <select name="event_type"
                                    id="event_type"
                                    class="form-control @error('event_type') is-invalid @enderror">

                                <option value="">
                                    Select Event Type
                                </option>

                                <option value="offline"
    {{ old('event_type', $event->event_type) == 'offline' ? 'selected' : '' }}>
    Offline
</option>

<option value="webinar"
    {{ old('event_type', $event->event_type) == 'webinar' ? 'selected' : '' }}>
    Webinar
</option>

                            </select>

                            @error('event_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                       <div class="form-group mt-3"
     id="venueDiv"
     style="{{ old('event_type', $event->event_type) == 'offline' ? '' : 'display:none;' }}">

                            <label>Venue *</label>

                            <input type="text"
                                   name="venue"
                                   class="form-control @error('venue') is-invalid @enderror"
                                  value="{{ old('venue', $event->venue) }}">

                            @error('venue')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="form-group mt-3">
                            <label>Event Date *</label>

                            <input type="date"
                                   name="event_date"
                                   class="form-control @error('event_date') is-invalid @enderror"
                                   value="{{ old('event_date', $event->event_date) }}">

                            @error('event_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label>Start Time *</label>

                            <input type="time"
                                   name="start_time"
                                   class="form-control @error('start_time') is-invalid @enderror"
                                   value="{{ old('start_time', $event->start_time) }}">

                            @error('start_time')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label>End Time *</label>

                            <input type="time"
                                   name="end_time"
                                   class="form-control @error('end_time') is-invalid @enderror"
                                   value="{{ old('end_time', $event->end_time) }}">

                            @error('end_time')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label>Organiser Name *</label>

                            <input type="text"
                                   name="organiser_name"
                                   class="form-control @error('organiser_name') is-invalid @enderror"
                                   value="{{ old('organiser_name', $event->organiser_name) }}">

                            @error('organiser_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label>Short Description</label>

                            <textarea name="short_description"
                                      rows="4"
                                      class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $event->short_description) }}</textarea>

                            @error('short_description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <hr>

                        <h5 class="mb-3">SEO Settings</h5>

                        <div class="form-group">
                            <label>Meta Title</label>

                            <input type="text"
                                   name="meta_title"
                                   id="meta_title"
                                   class="form-control"
                                   value="{{ old('meta_title', $event->meta_title) }}">
                        </div>

                        <div class="form-group mt-3">
                            <label>Meta Description</label>

                            <textarea name="meta_description"
                                      id="meta_description"
                                      rows="3"
                                      class="form-control">{{ old('meta_description', $event->meta_description) }}</textarea>
                        </div>

                        <div class="form-group mt-3">

                            <div class="custom-control custom-checkbox">

                                <input type="checkbox"
                                       name="status"
                                       id="status"
                                       class="custom-control-input"
                                       {{ old('status', $event->status) ? 'checked' : '' }}>

                                <label class="custom-control-label"
                                       for="status">
                                    Active
                                </label>

                            </div>

                        </div>

                        <div class="mt-4">

                            <button type="submit"
                                    id="saveBtn"
                                    class="btn btn-success">

                                <i class="fa-solid fa-save"></i>
                                Update Event

                            </button>

                            <a href="{{ route('admin.events.index') }}"
                               class="btn btn-secondary">

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@include('admin.footer')

<script>

    // ✅ Auto slug
    document.getElementById('title').addEventListener('keyup', function () {
        let slug = this.value
            .toLowerCase()
            .replace(/ /g, '-')
            .replace(/[^\w-]+/g, '');

        document.getElementById('slug').value = slug;

        // ✅ Auto meta title if empty
        if (!document.getElementById('meta_title').value) {
            document.getElementById('meta_title').value = this.value;
        }
    });


    // ✅ Prevent double submit
    document.getElementById('eventForm').addEventListener('submit', function () {
        let btn = document.getElementById('saveBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Updating...';
    });
</script>
<script>
$(document).ready(function () {

    function toggleVenue() {
        let eventType = $('#event_type').val();

        if (eventType === 'offline') {
            $('#venueDiv').show();
            $('#venueDiv input').prop('required', true);
        } else {
            $('#venueDiv').hide();
            $('#venueDiv input').prop('required', false);
            $('#venueDiv input').val('');
        }
    }

    toggleVenue();

    $('#event_type').on('change', function () {
        toggleVenue();
    });

});
</script>