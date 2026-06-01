@include('admin.top-header')

<style>

.stats-card {
    transition: 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
}

.icon-box {
    width: 55px;
    height: 55px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

</style>

<div class="main-section">

@include('admin.header')

<div class="container-fluid">

    {{-- Welcome Card --}}
    <div class="row">

        <div class="col-12 mb-4">

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden"
                 style="background: linear-gradient(135deg, #e8f1ff, #f3e8ff, #fff1e6);">

                <div class="card-body p-4">

                    <div class="row align-items-center">

                        <div class="col-md-8">

                            <h3 class="fw-bold mb-2"
                                style="color:#1e3a8a;">

                                Welcome {{ auth()->user()->name }} 👋

                            </h3>

                            <p class="mb-0 fs-6"
                               style="color:#64748b;">

                                Welcome to B.S. Portfolio Management Admin Dashboard.
                                Manage all website content from here.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Stats --}}
    <div class="row">

        {{-- BLOGS --}}
        <div class="col-md-3 mb-4">

            <div class="card stats-card shadow-sm border-0 rounded-4">

                <div class="card-body d-flex align-items-center">

                    <div class="icon-box bg-warning text-white me-3">

                        <i class="fa fa-blog"></i>

                    </div>

                    <div style="margin-left:15px;">

                        <h5 class="mb-0">
                            {{ $totalBlogs }}
                        </h5>

                        <small class="text-muted">
                            Blogs
                        </small>

                    </div>

                </div>

            </div>

        </div>

        {{-- FAQ --}}
        <div class="col-md-3 mb-4">

            <div class="card stats-card shadow-sm border-0 rounded-4">

                <div class="card-body d-flex align-items-center">

                    <div class="icon-box bg-danger text-white me-3">

                        <i class="fa fa-question-circle"></i>

                    </div>

                    <div style="margin-left:15px;">

                        <h5 class="mb-0">
                            {{ $totalFaqs }}
                        </h5>

                        <small class="text-muted">
                            FAQs
                        </small>

                    </div>

                </div>

            </div>

        </div>

    
    </div>

@include('admin.footer')

</div>

</div>