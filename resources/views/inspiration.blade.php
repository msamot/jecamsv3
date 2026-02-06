@extends('layouts.app2')


@section('content')
 <section class="position-relative bg-body-tertiary py-4">
        <img src="{{asset('assets/img/inspiration-header.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rtl-flip" alt="Background image">
        <div class="container position-relative z-2 py-4 py-md-5 my-lg-3 my-xl-4 my-xxl-5">
          <div class="row pt-lg-2 pb-2 pb-sm-3 pb-lg-4">
            <div class="col-10 col-md-8 col-lg-4 pt-5 pb-5">
            	<div >
            	
	             <h2 class="text-white mb-2 display-5 " style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);">Office Design Inspirations</h2>
	              <p class="mb-0 text-white"  style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);">Creating Workspaces That Inspire Productivity and Innovation</p>
        	 
        	</div>
            </div>
          </div>
        </div>
</section>

<section class="container">
	
	<!-- Breadcrumb -->
      <nav class="container pt-3 my-3 my-md-4" aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Design Inspirations</li>
        </ol>
      </nav>
        <section class="container pb-5 mb-2 mb-md-3 mb-lg-4 mb-xl-5">
        <div class="row">

          <!-- Posts content -->
          <div class="col-lg-9 position-relative z-2">

          	 <div id="transitional" class="pt-5" style="scroll-margin-top: 60px">
          	 	 <h4>Transitional Style</h4>
          	 	 <p>A combination between traditional and contemporary style. It is often distinguished with the merging of clean lines and bold colors of contemporary with the rich fabrics and ornate patterns of traditional.</p>

          	 	 <div class="row">
          	 	 	<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/1-traditional-and-contemporary-style-design.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/1-traditional-and-contemporary-style-design-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/2-traditional-and-contemporary-style-design.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/2-traditional-and-contemporary-style-design-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>
          	 	 </div>

          	 </div>


          	 <div id="scandinavian" class="pt-5" style="scroll-margin-top: 60px">
          	 	 <h4>Scandinavian Vibe</h4>
          	 	 <p>A style that implies a bright and muted color palette in the interior that creates a comfy and homey atmosphere. Characterized with simplicity, functionality and subdued elegance.</p>

          	 	 <div class="row">
          	 	 	<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/1-scandinavian-vibe.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/1-scandinavian-vibe-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/2-scandinavian-vibe.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/2-scandinavian-vibe-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/3-scandinavian-vibe.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/3-scandinavian-vibe-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/4-scandinavian-vibe.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/4-scandinavian-vibe-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

          	 	 </div>

          	 </div>



          	  <div id="industrial" class="pt-5" style="scroll-margin-top: 60px">
          	 	 <h4>Industrial Madness</h4>
          	 	 <p>Industrial madness speaks a combination of variety of elements adding a raw and with the re-fined as a signature look in the space, showcases neutral tone, utilitarian objects, wood and metal surfaces</p>

          	 	 <div class="row">
          	 	 	<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/1-industrial-design.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/1-industrial-design-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/2-industrial-design.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/2-industrial-design-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/4-industrial-design.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/4-industrial-design-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/3-industrial-design.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/3-industrial-design-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/6-industrial-design.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/6-industrial-design-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>


					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/5-industrial-design.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/5-industrial-design-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>


					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/7-industrial-design.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/7-industrial-design-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

          	 	 </div>

          	 </div>


          	 <div id="modern" class="pt-5" style="scroll-margin-top: 60px">
          	 	 <h4>Modern Classic</h4>
          	 	 <p>Modern classic aesthetic features a classical architectural details that complements a modern elements in the interior with the use of ornate moldings, classic wall paneling with a complementary but traditional statement color scheme like neutral with an accent hue. Furniture pieces are melded with a modern and classical style that plays a friendly character look in the space</p>

          	 	 <div class="row">
          	 	 	<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/1-modern-classic-aesthetic-features.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/1-modern-classic-aesthetic-features-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/2-modern-classic-aesthetic-features.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/2-modern-classic-aesthetic-features-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/3-modern-classic-aesthetic-features.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/3-modern-classic-aesthetic-features-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/5-modern-classic-aesthetic-features.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/5-modern-classic-aesthetic-features-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/4-modern-classic-aesthetic-features.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/4-modern-classic-aesthetic-features-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

          	 	 </div>

          	 </div>

          	  <div id="sleek" class="pt-5" style="scroll-margin-top: 60px">
          	 	 <h4>Sleek Contemporary</h4>
          	 	 <p>Sleek Contemporary suggests clean lines & relaxing ambience that communicate an aura of cool professionalism with aesthetically functional furniture pieces used for prime comfort and ergonomics.</p>

          	 	 <div class="row">
          	 	 	<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/1-sleek-contemporary.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/1-sleek-contemporary-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/2-sleek-contemporary.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/2-sleek-contemporary-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/3-sleek-contemporary.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/3-sleek-contemporary-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/4-sleek-contemporary.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/4-sleek-contemporary-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/5-sleek-contemporary.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/5-sleek-contemporary-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>


					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/6-sleek-contemporary.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/6-sleek-contemporary-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/8-sleek-contemporary.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/8-sleek-contemporary-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>


					<div class="col-md-6 mt-2">
						 <a class="hover-effect-scale hover-effect-opacity position-relative d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/inspiration/7-sleek-contemporary.jpg') }}" data-glightbox="" data-gallery="product-gallery">
			                  <i class="ci-zoom-in hover-effect-target fs-3 text-white position-absolute top-50 start-50 translate-middle opacity-0 z-2"></i>
			                  <div class="ratio ratio-1x1 hover-effect-target">
			                    <img src="{{asset('assets/img/inspiration/7-sleek-contemporary-a.jpg') }}" alt="Image">
			                  </div>
			             </a>
					</div>

          	 	 </div>

          	 </div>


          </div>


          <!-- Sticky sidebar that turns into offcanvas on screens < 992px wide (lg breakpoint) -->
          <aside class="col-lg-2 col-xl-2 offset-xl-1" style="margin-top: -115px">
            <div class="offcanvas-lg offcanvas-end sticky-lg-top ps-lg-4 ps-xl-0" id="blogSidebar">
              <div class="d-none d-lg-block" style="height: 115px"></div>
              <div class="offcanvas-header py-3">
                <h5 class="offcanvas-title">Options</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#blogSidebar" aria-label="Close"></button>
              </div>
              <div class="offcanvas-body d-block pt-2 py-lg-0">
                 <h5>Browse style</h5>
                <div class="list-group list-group-borderless">
				  <a class="list-group-item list-group-item-action animate-slide-down"  href="#transitional">Transitional Style</a>
				  <a class="list-group-item list-group-item-action animate-slide-down"  href="#scandinavian">Scandinavian Vibe</a>
				  <a class="list-group-item list-group-item-action animate-slide-down"  href="#industrial">Industrial Madness</a>
				  <a class="list-group-item list-group-item-action animate-slide-down"  href="#modern">Modern Classic</a>
				  <a class="list-group-item list-group-item-action animate-slide-down"  href="#sleek">Sleek Contemporary</a>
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