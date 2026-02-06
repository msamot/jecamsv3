@extends('layouts.app2')


@section('content')

 <section class="container py-5">
        <div class="row py-1 py-sm-2 py-md-3 py-lg-4 py-xl-5">
          <div class="col-md-4 col-xl-3 mb-4 mb-md-0" style="margin-top: -120px">
            <div class="sticky-md-top text-center text-md-start pe-md-4 pe-lg-5 pe-xl-0" style="padding-top: 120px;">
              <h2>Project Details</h2>
              <p class="mb-0"><b>Client name:</b></p>
              <p class="pb-2 pb-md-3" style="text-transform: uppercase;">AWOT</p>

              <p><b>Description term:</b></p>
              <p>Executive desk, office chairs, conference table set, and customized office furniture are delivered to Awot. We created a functional workspace worthy of their top-tier professionals. Crafted with meticulous attention to detail, these items exude an air of authority and refinement, setting the stage for executive decision-making and strategic planning.</p>
             
            </div>
          </div>
          <div class="col-md-8 offset-xl-1">

          	<div class="row g-2">
          		<div class="col-lg-6">
          			<a class="hover-effect-opacity ratio d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/gallery/awot-1.jpg')}}" style="--cz-aspect-ratio: calc(466 / 636 * 100%)" data-glightbox data-gallery="image">
					  <div class="hover-effect-target position-absolute d-flex flex-column align-items-center top-0 start-0 w-100 h-100 z-2 text-white opacity-0 p-4">
					    <i class="ci-zoom-in fs-2 position-absolute top-50 translate-middle-y"></i>
					    <span class="fs-sm fw-medium text-center mt-auto">Image caption</span>
					  </div>
					  <span class="hover-effect-target position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-25 opacity-0 z-1"></span>
					  <img src="{{asset('assets/img/gallery/awot-1.jpg')}}" alt="Image">
					</a>
          		</div>
          		<div class="col-lg-6">
          			<a class="hover-effect-opacity ratio d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/gallery/awot-3.jpg')}}" style="--cz-aspect-ratio: calc(466 / 636 * 100%)" data-glightbox data-gallery="image">
					  <div class="hover-effect-target position-absolute d-flex flex-column align-items-center top-0 start-0 w-100 h-100 z-2 text-white opacity-0 p-4">
					    <i class="ci-zoom-in fs-2 position-absolute top-50 translate-middle-y"></i>
					    <span class="fs-sm fw-medium text-center mt-auto">Image caption</span>
					  </div>
					  <span class="hover-effect-target position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-25 opacity-0 z-1"></span>
					  <img src="{{asset('assets/img/gallery/awot-3.jpg')}}" alt="Image">
					</a>
          		</div>

          		<div class="col-lg-6">
          			<a class="hover-effect-opacity ratio d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/gallery/awot-4.jpg')}}" style="--cz-aspect-ratio: calc(466 / 636 * 100%)" data-glightbox data-gallery="image">
					  <div class="hover-effect-target position-absolute d-flex flex-column align-items-center top-0 start-0 w-100 h-100 z-2 text-white opacity-0 p-4">
					    <i class="ci-zoom-in fs-2 position-absolute top-50 translate-middle-y"></i>
					    <span class="fs-sm fw-medium text-center mt-auto">Image caption</span>
					  </div>
					  <span class="hover-effect-target position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-25 opacity-0 z-1"></span>
					  <img src="{{asset('assets/img/gallery/awot-4.jpg')}}" alt="Image">
					</a>
          		</div>


          		<div class="col-lg-6">
          			<a class="hover-effect-opacity ratio d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/gallery/awot-5.jpg')}}" style="--cz-aspect-ratio: calc(466 / 636 * 100%)" data-glightbox data-gallery="image">
					  <div class="hover-effect-target position-absolute d-flex flex-column align-items-center top-0 start-0 w-100 h-100 z-2 text-white opacity-0 p-4">
					    <i class="ci-zoom-in fs-2 position-absolute top-50 translate-middle-y"></i>
					    <span class="fs-sm fw-medium text-center mt-auto">Image caption</span>
					  </div>
					  <span class="hover-effect-target position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-25 opacity-0 z-1"></span>
					  <img src="{{asset('assets/img/gallery/awot-5.jpg')}}" alt="Image">
					</a>
          		</div>

          		<div class="col-lg-6">
          			<a class="hover-effect-opacity ratio d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/gallery/awot-6.jpg')}}" style="--cz-aspect-ratio: calc(466 / 636 * 100%)" data-glightbox data-gallery="image">
					  <div class="hover-effect-target position-absolute d-flex flex-column align-items-center top-0 start-0 w-100 h-100 z-2 text-white opacity-0 p-4">
					    <i class="ci-zoom-in fs-2 position-absolute top-50 translate-middle-y"></i>
					    <span class="fs-sm fw-medium text-center mt-auto">Image caption</span>
					  </div>
					  <span class="hover-effect-target position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-25 opacity-0 z-1"></span>
					  <img src="{{asset('assets/img/gallery/awot-6.jpg')}}" alt="Image">
					</a>
          		</div>


          		<div class="col-lg-6">
          			<a class="hover-effect-opacity ratio d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/gallery/awot-7.jpg')}}" style="--cz-aspect-ratio: calc(466 / 636 * 100%)" data-glightbox data-gallery="image">
					  <div class="hover-effect-target position-absolute d-flex flex-column align-items-center top-0 start-0 w-100 h-100 z-2 text-white opacity-0 p-4">
					    <i class="ci-zoom-in fs-2 position-absolute top-50 translate-middle-y"></i>
					    <span class="fs-sm fw-medium text-center mt-auto">Image caption</span>
					  </div>
					  <span class="hover-effect-target position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-25 opacity-0 z-1"></span>
					  <img src="{{asset('assets/img/gallery/awot-7.jpg')}}" alt="Image">
					</a>
          		</div>
          	</div>

          </div>
        </div>
      </section>

 <div style=" background: #f2f2f2">
       <!-- other projects -->
      <section class="container pb-5 pt-5">
      	<h5>Other Projects</h5>
      	<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 gy-5">
      		@for($x = 1; $x<=4; $x++)
      		 <!-- Article -->
              <article class="col">
                <a class="ratio d-flex hover-effect-scale rounded-4 overflow-hidden" href="/gallery-details" style="--cz-aspect-ratio: calc(500 / 636 * 100%)" >
                  <img src="{{asset('assets/img/gallery/f2.jpg')}}" class="hover-effect-target" alt="Image">
                </a>
                <div class="pt-4">
                  <div class="nav align-items-center gap-2 pb-2 mt-n1 mb-1">
                    <a class="nav-link text-body fs-xs text-uppercase d-block p-0" href="#!">CASURECO</a>
                    <hr class="vr my-1 mx-1">
                    <span class="text-body-tertiary fs-xs">October 10, 2024</span>
                  </div>
                  <h3 class="h5 mb-0">
                    <a class="d-block fs-sm fw-medium text-truncate" href="/">Camarines Sur I Electric Cooperative, Inc. (CASURECO I), the first electric cooperative in the province of Camarines Sur, was incorporated and registered on November 27, 1972. It has an area coverage of ten (10) towns/districts and 287 barangays. Jecams Inc supplied, delivered and installed Office Furniture for CASURECO1 New constructed 3-Storey Building such as Workstation, Office Partition, Office Table, Office Chair and Steel Cabinet.</a>
                  </h3>
                </div>
              </article>
              @endfor




      	</div>

      </section>
</div>

@endsection