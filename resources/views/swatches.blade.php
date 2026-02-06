@extends('layouts.app2')

@section('css')
<style type="text/css">
/* Remove Bootstrap's default arrow */
.swatches > .dropdown-toggle::after {
    display: none !important;
}
#swatches-option{
	z-index: 1 !important;
}

@media (max-width: 992px) {
    #swatches-option {
        z-index: auto !important;
    }
}
</style>
@endsection


@section('content')
<section class="container mt-5 mb-5">
	
	<div class="row">

          <!-- Posts content -->
          <div class="col-lg-9 position-relative z-2">
          		
          	<h5>Showing All swatches</h5>
          	
          	<div class="mb-2 border-top">
          		<p class="mb-0 mt-2"><b>Fabric</b></p>
          		<p class="fs-sm mb-0">We simplify our wide selection of laminates and finishes...</p>
				<p class="fs-sm mb-0">Please click "view all" button to look for other selection of laminates available.</p>
				<p class="fs-sm mb-0" style="font-style: italic;"><b>Note:</b> Additional charges may apply in other laminates selection.</p>

				<div class="row mt-5">

					@for($x= 0; $x< 12; $x++)
					<div class="col-md-2 col-lg-2 col-4 mb-1">

						<div class="dropdown swatches">
						  <a class="dropdown-toggle animate-slide-down" data-bs-toggle="dropdown" data-bs-trigger="hover" aria-haspopup="true" aria-expanded="false">
						    <img src="{{asset('assets/img/swatches/sample.jpg') }}" style="width:100%">
						  </a>
						  <div class="dropdown-menu animate-slide-down" style="width: 300px;">
						  	<p><b> <i class="ci-paint" style="color: red;"></i> Linex Pineapple Fabric Swatch </b></p>
						     <img src="{{asset('assets/img/swatches/sample.jpg') }}">
						  </div>
						</div>
					</div>
					@endfor
				</div>
				<div class="mt-3 mb-3" style="text-align: right;">
				<a href=""  class="btn btn-outline-info" >View All <i class="ci-arrow-right fs-base ms-2 me-n1"></i></a>
				</div>
          	</div>

          	<div class="mb-2 border-top">
          		<p class="mb-0 mt-2"><b>Laminates</b></p>
          		<p class="fs-sm mb-0">We simplify our wide selection of laminates and finishes...</p>
				<p class="fs-sm mb-0">Please click "view all" button to look for other selection of laminates available.</p>
				<p class="fs-sm mb-0" style="font-style: italic;"><b>Note:</b> Additional charges may apply in other laminates selection.</p>

				<div class="row mt-5">

					@for($x= 0; $x< 12; $x++)
					<div class="col-md-2 col-lg-2 col-4 mb-1">

						<div class="dropdown swatches">
						  <a class="dropdown-toggle animate-slide-down" data-bs-toggle="dropdown" data-bs-trigger="hover" aria-haspopup="true" aria-expanded="false">
						    <img src="{{asset('assets/img/swatches/sample.jpg') }}" style="width:100%">
						  </a>
						  <div class="dropdown-menu animate-slide-down" style="width: 300px;">
						  	<p><b> <i class="ci-paint" style="color: red;"></i> Linex Pineapple Fabric Swatch</b></p>
						     <img src="{{asset('assets/img/swatches/sample.jpg') }}">
						  </div>
						</div>
					</div>
					@endfor
				</div>
				<div class="mt-3 mb-3" style="text-align: right;">
				<a href=""  class="btn btn-outline-info" >View All <i class="ci-arrow-right fs-base ms-2 me-n1"></i></a>
				</div>
          	</div>


          </div>
          <!-- Sticky sidebar that turns into offcanvas on screens < 992px wide (lg breakpoint) -->
          <aside class="col-lg-3 col-xl-3" style="margin-top: -115px" id="swatches-option">
            <div class="offcanvas-lg offcanvas-end sticky-lg-top ps-lg-4 ps-xl-0" id="blogSidebar">
              <div class="d-none d-lg-block" style="height: 115px"></div>
              <div class="offcanvas-header py-3">
                <h5 class="offcanvas-title">Options</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#blogSidebar" aria-label="Close"></button>
              </div>
              <div class="offcanvas-body d-block pt-2 py-lg-0">
                 <h5>Categories</h5>
          		 <!-- Vertically aligned underline nav links (inside navbar) -->
					<nav class="navbar p-0">
					  <ul class="navbar-nav">
					    <li class="nav-item">
					      <a class="nav-link fs-sm" href="#">
					        <span class="badge bg-primary" style="margin-right:10px">115</span> All
					      </a>
					    </li>
					    <li class="nav-item">
					      <a class="nav-link fs-sm" href="#">
					        <span class="badge bg-primary" style="margin-right:10px">20</span> Fabric
					      </a>
					    </li>
					    <li class="nav-item">
					      <a class="nav-link fs-sm" href="#">
					        <span class="badge bg-primary" style="margin-right:10px">10</span> Laminates
					      </a>
					    </li>

					    <li class="nav-item">
					      <a class="nav-link fs-sm" href="#">
					        <span class="badge bg-primary" style="margin-right:10px">15</span> Window Blinds
					      </a>
					    </li>

					  </ul>
					</nav>
					<div class="d-flex align-items-center justify-content-between bg-body-tertiary rounded p-3 mt-5">
					<div class="me-3">
	                    <h6 class="fs-sm mb-1">Note:</h6>
	                    <p class="mb-0" style="font-size:11px">Actual colors and gradients of the items may vary from the color on your screen due to monitor color restrictions and rendering</p>
                   </div>
               		</div>

              </div>
            </div>
          </aside>


     </div>

</section>
@endsection

@section('sidebar-mobile')

  <!-- Blog sidebar offcanvas toggle that is visible on screens < 992px wide (lg breakpoint) -->
    <button type="button" class="fixed-bottom z-sticky w-100 btn btn-lg btn-dark border-0 border-top border-light border-opacity-10 rounded-0 pb-4 d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#blogSidebar" aria-controls="blogSidebar" data-bs-theme="light">
      <i class="ci-sidebar fs-base me-2"></i>
      options
    </button>

@endsection