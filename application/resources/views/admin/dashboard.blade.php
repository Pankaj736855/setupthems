@extends('admin.layouts.app')
@section('title', 'Admin - Dashboard Website Management')
@section('meta_description', 'Admin dashboard page')
@section('meta_keywords', 'admin,dashboard,management')
@section('content')
<div class="content pb-0">
	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-0">Dashboard</h4>
		</div>
		<div class="gap-2 d-flex align-items-center flex-wrap">
			<div class="daterangepick form-control w-auto d-flex align-items-center me-2">
				<i class="ti ti-calendar text-dark me-2"></i>
				<span class="reportrange-picker-field text-dark">Today - {{ date('d M, Y'); }}</span>
			</div>
			<a href="javascript:void(0);" class="btn btn-icon btn-outline-light shadow"
				data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Refresh"
				data-bs-original-title="Refresh"><i class="ti ti-refresh"></i></a>
			<a href="javascript:void(0);" class="btn btn-icon btn-outline-light shadow"
				data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Collapse"
				data-bs-original-title="Collapse" id="collapse-header"><i
					class="ti ti-transition-top"></i></a>
		</div>
	</div>

	<div class="row">
    <!-- Total Categories -->
    <div class="col-xl-3 col-sm-6">
        <div class="card dashboard-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 text-muted">Total Categories</p>
                        <h3 class="mb-0 counter" data-count="{{ $totalCategories }}">0</h3>
                    </div>
                    <div class="dashboard-icon bg-primary">
                        <i class="ti ti-category-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Posts -->
    <div class="col-xl-3 col-sm-6">
        <div class="card dashboard-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 text-muted">Total Posts</p>
                        <h3 class="mb-0 counter" data-count="{{ $totalPosts }}">0</h3>
                    </div>
                    <div class="dashboard-icon bg-success">
                        <i class="ti ti-file-text"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Products -->
    <div class="col-xl-3 col-sm-6">
        <div class="card dashboard-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 text-muted">Total Products</p>
                        <h3 class="mb-0 counter" data-count="{{ $totalProducts }}">0</h3>
                    </div>
                    <div class="dashboard-icon bg-warning">
                        <i class="ti ti-package"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Testimonials -->
    <div class="col-xl-3 col-sm-6">
        <div class="card dashboard-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 text-muted">Total Testimonials</p>
                        <h3 class="mb-0 counter" data-count="{{ $totalTestimonials }}">0</h3>
                    </div>
						<div class="dashboard-icon bg-info">
							<i class="ti ti-message-circle"></i>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".counter");
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute("data-count")) || 0;
        let current = 0;
        const duration = 1200;
        const increment = target / (duration / 20);
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.innerText = Math.ceil(current);
                setTimeout(updateCounter, 20);
            } else {
                counter.innerText = target;
            }
        };
        updateCounter();
    });
});
</script>
@endsection