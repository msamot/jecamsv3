@extends('layouts.app2')


@section('content')

<!-- Page title -->
      <section class="position-relative bg-body-tertiary py-4">
        <img src="{{asset('assets/img/gallery-bg.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rtl-flip" alt="Background image">
        <div class="container position-relative z-2 py-4 py-md-5 my-lg-3 my-xl-4 my-xxl-5">
          <div class="row pt-lg-2 pb-2 pb-sm-3 pb-lg-4">
            <div class="col-12 col-md-8 col-lg-6 p-5">
            	<div >
                
                <h1 class="text-white mb-0 display-4 " style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Gallery & Projects</h1>
                <p class=" text-white mb-0" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">We are very happy to present some of our work and deliveries on-site.</p>
	              
        	</div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="container pt-5">
      	<div class="row justify-content-center">
      		<div class="col-lg-8 col-md-8 col-sm-12">
      			<h6>Jecams Inc. delivers to contract and large projects, loose furniture such as tables, chairs, pantry room accessories, office sofa, cabinets, lavatory, wall dividers, workstation, custom furniture, and a lot more.</h6>
      		</div>
      	</div>
      </section>
       
       <!-- Featured projects -->
      <section class="container pb-5 pt-5">
        <div class="row gy-5 pb-5">

          <!-- Article -->
          <article class="col-md-6">
            <a class="ratio d-flex hover-effect-scale rounded-4 overflow-hidden" href="/gallery-details" style="--cz-aspect-ratio: calc(500 / 636 * 100%)">
              <img src="{{asset('assets/img/gallery/f1.jpg')}}" class="hover-effect-target" alt="Image">
            </a>
            <div class="pt-4">
              <div class="nav align-items-center gap-2 pb-2 mt-n1 mb-1">
                <a class="nav-link text-body fs-xs text-uppercase p-0" href="#!">SMARTBIZ</a>
                <hr class="vr my-1 mx-1">
                <span class="text-body-tertiary fs-xs">October 13, 2024</span>
              </div>
              <h3 class="h5 mb-0">
                <a class="d-block fs-sm fw-medium text-truncate" href="">Minimalist training tables, light-weight chairs made with PVC backrest & seatrest, custom made L-shape freestanding table, modern executive table and chairs for SMARTBIZ.</a>
              </h3>
            </div>
          </article>

          <div class="col-md-6">
            <div class="row row-cols-1 row-cols-sm-2 gy-5">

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

               <!-- Article -->
              <article class="col">
                <a class="ratio d-flex hover-effect-scale rounded-4 overflow-hidden" href="/gallery-details" style="--cz-aspect-ratio: calc(500 / 636 * 100%)">
                  <img src="{{asset('assets/img/gallery/f3.jpg')}}" class="hover-effect-target" alt="Image">
                </a>
                <div class="pt-4">
                  <div class="nav align-items-center gap-2 pb-2 mt-n1 mb-1">
                    <a class="nav-link text-body fs-xs text-uppercase d-block p-0" href="#!">DESIREE</a>
                    <hr class="vr my-1 mx-1">
                    <span class="text-body-tertiary fs-xs">October 10, 2024</span>
                  </div>
                  <h3 class="h5 mb-0">
                    <a class="d-block fs-sm fw-medium text-truncate" href="/">Modern modular chairs and space-efficient office workstation for DESIREE.</a>
                  </h3>
                </div>
              </article>
            </div>
          </div>
        </div>
        <hr class="my-0 my-md-2 my-lg-4">
      </section>



       <!-- other projects -->
      <section class="container pb-5">
      	<div class="row row-cols-1 row-cols-sm-4 gy-5">
      		@for($x = 1; $x<=15; $x++)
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
@endsection