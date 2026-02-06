@extends('layouts.app2')

@section('css')
<style type="text/css">
	
	.truncate-multiline {
	  display: -webkit-box;
	  -webkit-box-orient: vertical;
	  -webkit-line-clamp: 3;  /* Limits to 3 lines */
	  overflow: hidden;
	}

</style>

@endsection
@section('content')
	
 <section class="position-relative bg-body-tertiary py-4">
        <img src="{{ asset('assets/img/articles/featured-article-banner.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rtl-flip" alt="Background image">
        <div class="container position-relative z-2 py-4 py-md-5 my-lg-3 my-xl-4 my-xxl-5">
          <div class="row pt-lg-2 pb-2 pb-sm-3 pb-lg-4">
            <div class="col-10 col-md-8 col-lg-4 pt-5 pb-5">
              <div>
         	 </div>
            </div>
          </div>
        </div>
      </section>


 	<section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-3">
        <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-4 mb-lg-5" style="max-width: 650px">
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-2">READ ARTICLES</h1>
          <h2 class="h1 mb-0">About Office Furniture</h2>
        </div>
      </section>

      <!-- Posts grid -->
      <section class="container mt-2 mb-2">
        <div class="row row-cols-1 row-cols-sm-1 row-cols-lg-3 gy-5 py-2 py-xxl-3">

          
          <!-- Article -->
          <article class="col">
            <a class="ratio d-flex hover-effect-scale  overflow-hidden" href="/space-sells" style="--cz-aspect-ratio: calc(466 / 636 * 100%)">
              <img src="{{asset('assets/img/articles/jecams-article-1.jpg') }}" class="hover-effect-target" alt="Image">
            </a>
            <div class="p-4" style="background-color: #f1f1f1; border:1px solid #e0e0e0">
              <div class="nav pb-2 mb-1">
                <a class="nav-link text-body fs-xs text-uppercase p-0">Featured articles</a>
              </div>
              <h3 class="h5 mb-3">
                <a class="hover-effect-underline" href="/space-sells">SPACE SELLS (AND EVERYTHING IN IT!)</a>
              </h3>
              <div class="nav align-items-center gap-2 fs-xs">
                <a class="nav-link text-body-secondary fs-xs fw-normal p-0">Admin</a>
                <hr class="vr my-1 mx-1">
                <span class="text-body-secondary">30 Oct. 2021</span>
                <p class="truncate-multiline  mb-0" style="font-size: 14px;">Yes, the marketing basics say it. Space can be attributed to the status and classification of organizations and i greatly influence client perception. We have this so-called “silent marketing” ploy that promotes businesses in countless ways. And with this, let’s dissect some of the important factors considered on how companies “dress” their office for success. From reception area furniture to luxury executive table and wood conference tables, everything counts. Just keep in mind that current designs that will be “pandemic resistant” become the mother of all standards for the days to come.</p>
                <a href="/space-sells" class="btn btn-dark btn-sm">read more <i class="ci-chevrons-right"></i></a>
              </div>
            </div>
          </article>

          <article class="col">
            <a class="ratio d-flex hover-effect-scale  overflow-hidden" href="/a-step-head" style="--cz-aspect-ratio: calc(466 / 636 * 100%)">
              <img src="{{asset('assets/img/articles/jecams-article-3.jpg') }}" class="hover-effect-target" alt="Image">
            </a>
            <div class="p-4" style="background-color: #f1f1f1;border:1px solid #e0e0e0">
              <div class="nav pb-2 mb-1">
                <a class="nav-link text-body fs-xs text-uppercase p-0">Featured articles</a>
              </div>
              <h3 class="h5 mb-3">
                <a class="hover-effect-underline" href="/a-step-head">A STEP AHEAD (Second hand vs. Brand new office furniture)</a>
              </h3>
              <div class="nav align-items-center gap-2 fs-xs">
                <a class="nav-link text-body-secondary fs-xs fw-normal p-0">Admin</a>
                <hr class="vr my-1 mx-1">
                <span class="text-body-secondary">26 Oct. 2021</span>
                <p class="truncate-multiline mb-0" style="font-size: 14px;">For start up companies, choosing office furnitures can be likened to a “forward looking” approach on what could be the future of their business. This is critical since it serves as one of the key elements that determines company success. In reality, top caliber workers consider workplace design as a measure of productivity which is (arguably) correct.</p>
                <a href="/a-step-head" class="btn btn-dark btn-sm">read more <i class="ci-chevrons-right"></i></a>
              </div>
            </div>
          </article>

          <article class="col">

            <a class="ratio d-flex hover-effect-scale  overflow-hidden" href="/work-from-home" style="--cz-aspect-ratio: calc(466 / 636 * 100%)">
              <img src="{{asset('assets/img/articles/jecams-article-5.jpg') }}" class="hover-effect-target" alt="Image">
            </a>
            <div class="p-4" style="background-color: #f1f1f1; border:1px solid #e0e0e0">
              <div class="nav pb-2 mb-1">
                <a class="nav-link text-body fs-xs text-uppercase p-0">Featured articles</a>
              </div>
              <h3 class="h5 mb-3">
                <a class="hover-effect-underline" href="/work-from-home">REMOTE OFFICE WORK (WORK FROM HOME)</a>
              </h3>
              <div class="nav align-items-center gap-2 fs-xs">
                <a class="nav-link text-body-secondary fs-xs fw-normal p-0">Admin</a>
                <hr class="vr my-1 mx-1">
                <span class="text-body-secondary">27 Oct. 2021</span>
                <p class="truncate-multiline mb-0" style="font-size: 14px;">One of the challenges brought by this situation of ours really puts pressure on organizations to think creatively, innovate and explore possible options on how people can work remotely and safely to and subject to distancing measures being implemented by the government. </p>
                <a href="/work-from-home" class="btn btn-dark btn-sm">read more <i class="ci-chevrons-right"></i></a>
              </div>
            </div>
          </article>
          
      </div>
  </section>

  <!-- Featured post with video -->
      <section class="container py-4 py-md-5 my-sm-3 my-md-0">
        <div class="row row-cols-1 row-cols-md-2 g-0 overflow-hidden rounded-5">

          <!-- Video -->
          <div class="col position-relative">
            <div class="ratio ratio-4x3"></div>
            <img src="{{asset('assets/img/articles/featured-article-middle-banner.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="Image">
            
          </div>

          <!-- Title + text -->
          <div class="col bg-dark py-5 px-4 px-xl-5" data-bs-theme="dark">
            <div class="py-md-4 py-lg-5 px-md-4 px-lg-5 my-xl-4 my-xxl-5">
              <div class="nav mb-3">
                <a class="nav-link text-body fs-xs text-uppercase p-0" href="#!">office decoration</a>
              </div>
              <h3>Our brands provides access to a broad range of architecture, furniture and technology solutions that help people working to comfortable.</h3>
            </div>
          </div>
        </div>
      </section>


      <!-- Posts grid -->
      <section class="container mt-2 mb-2">
        <div class="row row-cols-1 row-cols-sm-1 row-cols-lg-3 gy-5 py-2 py-xxl-3">

          
          <!-- Article -->
          <article class="col">
            <a class="ratio d-flex hover-effect-scale  overflow-hidden" href="/work-redefined" style="--cz-aspect-ratio: calc(466 / 636 * 100%)">
              <img src="{{asset('assets/img/articles/jecams-article-4.jpg') }}" class="hover-effect-target" alt="Image">
            </a>
            <div class="p-4" style="background-color: #f1f1f1; border:1px solid #e0e0e0">
              <div class="nav pb-2 mb-1">
                <a class="nav-link text-body fs-xs text-uppercase p-0">Featured articles</a>
              </div>
              <h3 class="h5 mb-3">
                <a class="hover-effect-underline" href="/work-redefined">WORKPLACE REDEFINED</a>
              </h3>
              <div class="nav align-items-center gap-2 fs-xs">
                <a class="nav-link text-body-secondary fs-xs fw-normal p-0">Admin</a>
                <hr class="vr my-1 mx-1">
                <span class="text-body-secondary"> 28 Oct. 2021</span>
                <p class="truncate-multiline mb-0" style="font-size: 14px;">Customizing workspace is essential in applying work set up and transforming your home into an office. Though challenging, at some degree, home offices must be designed properly by having the right furniture that promotes an area conducive for home working activities. Commercial office furniture companies are now offering various products in an attempt to be the go-to-place for quality and budget friendly items that will suit the taste of the client.</p>
                <a href="/work-redefined" class="btn btn-dark btn-sm">read more <i class="ci-chevrons-right"></i></a>
              </div>
            </div>
          </article>

          <article class="col">
            <a class="ratio d-flex hover-effect-scale  overflow-hidden" href="/resilience" style="--cz-aspect-ratio: calc(466 / 636 * 100%)">
              <img src="{{asset('assets/img/articles/jecams-article-6.jpg') }}" class="hover-effect-target" alt="Image">
            </a>
            <div class="p-4" style="background-color: #f1f1f1;border:1px solid #e0e0e0">
              <div class="nav pb-2 mb-1">
                <a class="nav-link text-body fs-xs text-uppercase p-0">Featured articles</a>
              </div>
              <h3 class="h5 mb-3">
                <a class="hover-effect-underline" href="/resilience">RESILIENCE: DEVELOPING A WINNING CULTURE THIS PANDEMIC</a>
              </h3>
              <div class="nav align-items-center gap-2 fs-xs">
                <a class="nav-link text-body-secondary fs-xs fw-normal p-0">Admin</a>
                <hr class="vr my-1 mx-1">
                <span class="text-body-secondary"> 28 Oct. 2021</span>
                <p class="truncate-multiline mb-0" style="font-size: 14px;">Today’s workplace is taking its new course, since most organizations are set to embrace change as it happens and where it happens. Traditionally, companies who stood the test of time will always refer to their corporate experience in overcoming challenges and try to go and weather the storm so to speak. We will be looking into some factors that make organizations resilient and challenge ready by looking things, inside out. According to Harvard Business Review, “Resilience is a reactive state of mind created by exposure to suffering, and the more tangible a threat appears, the more resilient people become.</p>
                <a href="/resilience" class="btn btn-dark btn-sm">read more <i class="ci-chevrons-right"></i></a>
              </div>
            </div>
          </article>

          <article class="col">

            <a class="ratio d-flex hover-effect-scale  overflow-hidden" href="/office-in-the-new-norm" style="--cz-aspect-ratio: calc(466 / 636 * 100%)">
              <img src="{{asset('assets/img/articles/jecams-article-2.jpg') }}" class="hover-effect-target" alt="Image">
            </a>
            <div class="p-4" style="background-color: #f1f1f1; border:1px solid #e0e0e0">
              <div class="nav pb-2 mb-1">
                <a class="nav-link text-body fs-xs text-uppercase p-0">Featured articles</a>
              </div>
              <h3 class="h5 mb-3">
                <a class="hover-effect-underline" href="/office-in-the-new-norm">OFFICES IN THE NEW NORM</a>
              </h3>
              <div class="nav align-items-center gap-2 fs-xs">
                <a class="nav-link text-body-secondary fs-xs fw-normal p-0">Admin</a>
                <hr class="vr my-1 mx-1">
                <span class="text-body-secondary"> 28 Oct. 2021</span>
                <p class="truncate-multiline mb-0" style="font-size: 14px;">The coronavirus pandemic had provided scare to many organizations for the past months. It took much from companies that belonged to the top tiers of the industries down to simple business man peddling products on the streets. The timing is almost good for the majority of organizations, since the first quarter is at the initial phase of the implementation of all corporate plans, but in a snap of a finger, corporate priorities shifted from business targets to health and safety..</p>
                <a href="/office-in-the-new-norm" class="btn btn-dark btn-sm">read more <i class="ci-chevrons-right"></i></a>
              </div>
            </div>
          </article>
          
      </div>
  </section>


  <!-- Featured post with video -->
      <section class="container py-4 py-md-5 my-sm-3 my-md-0">
        <div class="row row-cols-1 row-cols-md-2 g-0 overflow-hidden rounded-5">
        	<!-- Title + text -->
          <div class="col bg-dark py-5 px-4 px-xl-5" data-bs-theme="dark">
            <div class="py-md-4 py-lg-5 px-md-4 px-lg-5 my-xl-4 my-xxl-5">
              <div class="nav mb-3">
                <a class="nav-link text-body fs-xs text-uppercase p-0" href="#!">Featured articles</a>
              </div>
              <h3>FITTING IN THE BUDGET FOR FIT OUT PROJECTS.</h3>
              <div class="nav align-items-center gap-2 fs-xs">
                <a class="nav-link text-body-secondary fs-xs fw-normal p-0">Admin</a>
                <hr class="vr my-1 mx-1">
                <span class="text-body-secondary"> 28 Oct. 2021</span>
                <p class="truncate-multiline mb-0 text-light" style="font-size: 14px;">What makes fit out projects very attractive? Well, on a contractor's view point, it is one of the most exciting construction activities, similar to a canvas being painted and transformed into a wonderful work of art. Compared to ground zero construction, the activities involved are easy to organize, can be worked within the budget and a little bit safer compared to other construction related activities. Fit out projects are critical since the outcome must be as close to what is in the mind of the client or based on the details of the design.</p>
                <a href="/fitting-in-the-budget-for-out-project" class="btn btn-dark btn-sm">read more <i class="ci-chevrons-right"></i></a>
              </div>
            </div>
          </div>
        
          <!-- Video -->
          <div class="col position-relative">
            <div class="ratio ratio-4x3"></div>
            <img src="{{asset('assets/img/articles/jecams-article-7.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="Image">
            
          </div>
          </div>
          
      </section>
@endsection