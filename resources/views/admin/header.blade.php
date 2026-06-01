<!-- fixed-top-->
<div class="row d-none">
    <!-- success message open -->
    <div class="col-10">
        @if(session()->get('success'))
            <div class="alert alert-info alert-dismissible fade in">
                <a href="javascript:void(0);" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                <strong>Success!</strong> {{ session()->get('success') }}
            </div>
        @endif

        @if(session()->get('error'))
            <div class="alert alert-danger alert-dismissible fade in">
                <a href="javascript:void(0);" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                <strong>Error!</strong> {{ session()->get('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    <!-- success message close -->
</div>
<div id='cssmenu'>
    <ul class="pt-0">

        <!-- Dashboard -->
        <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
        </li>

        <!-- Services -->
        <li class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <a href="#">
                <i class="fa-solid fa-briefcase"></i> Services
            </a>

            <ul>
                <li class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.services.index') }}">
                        Manage Services
                    </a>
                </li>
            </ul>
        </li>

        <!-- Events -->
        <li class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
            <a href="#">
                <i class="fa fa-calendar"></i> Events
            </a>

            <ul>
                <li class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.events.index') }}">
                        Manage Events
                    </a>
                </li>
            </ul>
        </li>

        <!-- Content Management -->
        <li class="{{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
            <a href="#">
                <i class="fa fa-folder"></i> Content Management
            </a>

            <ul>
                <li class="{{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.pages.index') }}">
                        Dynamic Pages
                    </a>
                </li>
            </ul>
        </li>

        <!-- FAQ & Blogs -->
        <li class="{{ request()->routeIs('admin.faqs.*') || request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
            <a href="#">
                <i class="fa-solid fa-blog"></i> FAQ & Blogs
            </a>

            <ul>

                <li class="{{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.faqs.index') }}">
                        Manage FAQ
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.blogs.index') }}">
                        Manage Blogs
                    </a>
                </li>

            </ul>
        </li>

        <!-- Enquiries -->
        <li class="{{
    request()->routeIs('admin.callback-enquiries.*') ||
    request()->routeIs('admin.service-enquiries.*') ||
    request()->routeIs('admin.contact-enquiries.*') ||
    request()->routeIs('admin.event-enquiries.*')
    ? 'active'
    : ''
}}">
            <a href="#">
                <i class="fa-solid fa-phone-volume"></i> Enquiries
            </a>

            <ul>

                <li class="{{ request()->routeIs('admin.callback-enquiries.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.callback-enquiries.index') }}">
                        Callback Enquiries
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.service-enquiries.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.service-enquiries.index') }}">
                        Service Enquiries
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.contact-enquiries.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.contact-enquiries.index') }}">
                        Contact Enquiries
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.event-enquiries.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.event-enquiries.index') }}">
                        Event Enquiries
                    </a>
                </li>

            </ul>
        </li>

    </ul>
</div>