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


       <!-- Post content + Sidebar sharing -->
      <section class="container pb-5 mb-2 mb-md-3 mb-lg-4 mb-xl-5">
        <div class="row">
          <div class="col-lg-10 offset-lg-1">
            <!-- Breadcrumb -->
            <nav class="pt-3 my-3 my-md-4" aria-label="breadcrumb">
              <ol class="breadcrumb">
                 <li class="breadcrumb-item"><a href="/">Home</a></li>
		          <li class="breadcrumb-item"><a href="/featured-articles">featured articles</a></li>
		          <li class="breadcrumb-item active" aria-current="page">WORKPLACE REDEFINED</li>
              </ol>
            </nav>

            <!-- Post title -->
            <h1 class="h3 mb-4">WORKPLACE REDEFINED</h1>

            <!-- Post meta -->
            <div class="nav align-items-center gap-2 border-bottom pb-4 mt-n1 mb-4">
              <a class="nav-link text-body fs-xs text-uppercase p-0" href="#!">Admin</a>
              <hr class="vr my-1 mx-1">
              <span class="text-body-tertiary fs-xs">26 Oct. 2021</span>
            </div>
          </div>
        </div>
        <div class="row">

          <!-- Post content -->
          <div class="col-lg-10 offset-lg-1">
            <img src="{{asset('assets/img/articles/article-4-banner-last.jpg') }}" style="width: 100%;">

            <p class="mt-5">
             Customizing workspace is essential in applying work set up and transforming your home into an office. Though challenging, at some degree, home offices must be designed properly by having the right furniture that promotes an area conducive for home working activities. Commercial office furniture companies are now offering various products in an attempt to be the go-to-place for quality and budget friendly items that will suit the taste of the client.
            </p>

            <p>
              Home based work poses many challenges that might hinder productivity due to the divided attention in trying to balance work and home tasks. However, most will agree that the success of remote work sometimes can be attributed to the home office set up to be used by the worker. At some point, the dilemma would always be about focus, but still, the majority of organization had shifted to this new work paradigm unknown to many, but practiced by some.
            </p>

            <h5 class="mt-5 mb-2 text-center">WHAT IS HOME OFFICE?</h5>
            <p>Home offices are the areas that are complemented with the right home office furniture that enables individuals to perform and be productive as expected by the organization while at home. During this pandemic, many organizations embraced the new work home office set up. Companies allowed their employees to bring home their equipment to perform tasks right at the comfort of their home. Some find it very productive, m ost especially that work life balance can be achieved the most without the daily hassle of commute, the struggles of going to work preparation and the stress of overtime worries. Employees dedicate space for office set up that provides home based workers to perform at their best, of course with the support of the management.</p>

            <h5 class="mt-5 mb-2 text-center">FACT: PRODUCTIVE OR NOT?</h5>
            <p>As stated in the research by Nicholas Bloom, a professor in Stanford, in his paper entitled ‘Does Working from Home Work? The findings are: that remote working led to a 13 percent increase in performance, with a 9 percent rise in minutes per shift and a 4 percent increase in calls per minute. Home workers also improved work satisfaction, lesser turn over, breaks and sick days were recorded. There is more to gain than to lose using this set up and the best worker will emerge above the rest, still work culture issues and management style will be the determining factor.</p>

            <div class="row g-2 ">
              <div class="col-12 col-lg-6">
                 <div style="background:#f2f2f2;padding:10px;padding-top:30px;border:1px solid #e0e0e0">
                 <h5>STAKES ARE HIGH</h5>
                 <p>Work settings under home office set up are considered to be decisive investments for the company based on management evaluation. Expectations are high since commitments are lined up, and it's not a vacation type of scenario. Work set up offers limitations like, face to face interactions with other people or raising up concerns personally results into a huge amount of stress on the worker. The management often gauge outputs based on performance, level of responsibility and levels of trust. Finally, resources, interventions and strategies must be available to make people feel that they are still connected, valued and cared for by the management.</p>
                 </div>
              </div>
              <div class="col-12  col-lg-6">
                <div style="background:#f2f2f2;padding:10px;padding-top:30px;border:1px solid #e0e0e0">
                 <h5>OFFICE FURNITURE AT HOME</h5>
                 <p>Buying office furniture for home offices had been a challenge both for organizations and its users. Compact sized office table pa and chair sets are being manufactured and customized by various office furniture companies. Home office furniture packages are being offered to draw attention for customers who are into this ‘ideal’ work set up like having small furniture set ups, or having the white home office or any form of collaborative office furniture for home use. Modular office furniture fit for clients, small desk and chair set,<a href=""> office furniture for small spaces</a>, home office desk <a href="">chair sets</a> and many more.</p>
               </div>
              </div>
            
            </div>

            
            <p class="mt-5">Working from home now and in the future provides better collaboration between office and home work set up to ensure the mutual interest of both employers and employees are protected. Indeed, for newbies on this type of work set up, many inconveniences or challenges will be encountered within the first three months of operations which is normal. The management must be able to find ways on how to consistently be connected with their home based workforce just like in the office set up. </p>
            <p>Lines of communications must be clear, instructions must be direct and feedback must be encouraged to be able to have a <a href="https://www.forbes.com/sites/johnrampton/2015/02/18/8-expert-tips-to-having-a-healthy-company-environment/" target="_blank">healthy working environment</a> that is working best to the advantage of the company. As for companies who had long been into this set up, many game changing points can be taken from their experiences and be incorporated to the current processes of companies under home based work status.</p>

            <hr>

            <p><a href="/">JECAMS Inc.</a> is a recognized and reliable solutions provider for office, home-office, furniture and furnishing needs. Being in business for a decade, we offer various services from planning and consultation, 3D perspective and estimates on projects, planning up to production. Talk to us and we’ll be happy to assist you.</p>

            <p>For space maximization concerns, you may contact <a href="/">www.jecams.com.ph</a> or @ 8.281.5618, 8.376.9251 and 8.293.2286.</p>
          </div>


          <!-- Sharing sticky sidebar visible on screens > 991px wide (lg breakpoint) -->
          <aside class="col-lg-1 d-none d-lg-block" style="margin-top: -115px">
            <div class="sticky-top" style="padding-top: 115px">
              <div class="d-flex flex-column align-items-center gap-2">
                <div class="text-body-emphasis fs-sm fw-medium">Share:</div>
                <a class="btn btn-icon fs-base btn-outline-secondary border-0" href="#!" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-template="<div class=&quot;tooltip fs-xs mb-n2&quot; role=&quot;tooltip&quot;><div class=&quot;tooltip-inner bg-transparent text-body p-0&quot;></div></div>" title="X (Twitter)" aria-label="Follow us on X">
                  <i class="ci-x"></i>
                </a>
                <a class="btn btn-icon fs-base btn-outline-secondary border-0" href="#!" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-template="<div class=&quot;tooltip fs-xs mb-n2&quot; role=&quot;tooltip&quot;><div class=&quot;tooltip-inner bg-transparent text-body p-0&quot;></div></div>" title="Facebook" aria-label="Follow us on Facebook">
                  <i class="ci-facebook"></i>
                </a>
                <a class="btn btn-icon fs-base btn-outline-secondary border-0" href="#!" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-template="<div class=&quot;tooltip fs-xs mb-n2&quot; role=&quot;tooltip&quot;><div class=&quot;tooltip-inner bg-transparent text-body p-0&quot;></div></div>" title="Telegram" aria-label="Follow us on Telegram">
                  <i class="ci-telegram"></i>
                </a>
              </div>
            </div>
          </aside>
        </div>
      </section>


        <!-- Posts grid -->
      <section class="container mt-0 mb-5 pt-5 border-top">

          <h2 class="h3 text-center pb-2 pb-sm-3">Related articles</h2>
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

@endsection