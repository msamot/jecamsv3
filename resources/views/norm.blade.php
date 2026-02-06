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
		          <li class="breadcrumb-item active" aria-current="page">OFFICES IN THE NEW NORM</li>
              </ol>
            </nav>

            <!-- Post title -->
            <h1 class="h3 mb-4">OFFICES IN THE NEW NORM</h1>

            <!-- Post meta -->
            <div class="nav align-items-center gap-2 border-bottom pb-4 mt-n1 mb-4">
              <a class="nav-link text-body fs-xs text-uppercase p-0" href="#!">Admin</a>
              <hr class="vr my-1 mx-1">
              <span class="text-body-tertiary fs-xs">28 Oct. 2021</span>
            </div>
          </div>
        </div>
        <div class="row">

          <!-- Post content -->
          <div class="col-lg-10 offset-lg-1">
            <img src="{{asset('assets/img/articles/article-6-banner-last.jpg') }}" style="width: 100%;">

            <p class="mt-5">
             The corona virus pandemic had provided scare to many organizations for the past months. It took much from companies that belonged to the top tiers of the industries down to simple business man peddling products on the streets. The timing is almost good for the majority of organizations, since the first quarter is at the initial phase of the implementation of all corporate plans, but in a snap of a finger, corporate priorities shifted from business targets to health and safety.
            </p>

            <p>Companies now must act, decide and even include the pandemic as a challenge in working ways on trying to play the game at a different level, with different competitors including the COVID 19 virus. The post pandemic approach of companies can be seen as a “from this” “to that approach” and the top manager must decide fast for now, what will offices look like in the near future. Let’s look at how offices will be in the days to come.</p>

            <h5 class="mt-5">THE BASICS WILL BE HERE TO STAY.</h5>
            <p>
              Office desk and chairs, office tables, office seating furniture, office wall furniture, office conference tables and chairs can still be used. However as part of the compliance to the government regarding social distancing, spaces will be created to avoid contacts among workers and prevent the spread of disease. What we will see would be the sudden decline in the number of used office furniture on two occasions, some to be brought by the employees for their respective home office and management opting to free up more space and decide to get rid of excess items. Used office partitions for example and used executive office furniture can be sold and converted into money rather than having it piled or stored, remember that it’s value depreciates and if unused, it will eventually break down.
            </p>

             <h5 class="mt-5">RESTRUCTURING ORGANIZATIONS</h5>

            <p>Most businesses are focused on the business targets and goals, nobody exactly predicted this catastrophe brought by paralyzing the economic movement in almost all sectors of the society. Not all businesses were given the license to operate, while some will be given restrictions. Streamlining operations will be beneficial and outsourcing will be the key, as it will tend to focus on the project requirement, rather than what or who are needed? Like in the cases of service industries who rely heavily on projects, skills are standard and can be outsourced, starting from point persons, engineers, foremen, labor skilled workers. The project will require quick thinkers that can turn the tides and beat deadlines, remember, what was learned in theory will always be the same, what matters will be finding outsourced (which is more better and practical) players that are project driven and with proven track record on time bound activities.</p>

            <h5 class="mt-5">WHATS'S IN AND WHAT'S NOT.</h5>
            <p>To err is human. This age old saying goes for the accuracy, adaptability and independence that must be evident since we will be facing the post pandemic period. What matters most will be the preparation. Office designs will be on two set up’s and companies will be left to decide either to choose one set up or to maintain both. As offices create space, what will follow would be basic office desk, simple working table and chair, office furniture drawers etc. </p><p>Local furniture stores nowadays are flexible and incorporate simple design most likely for modern meeting rooms with tables and chairs. Circular conference tables can be in, with some adjustments complemented with metal office storage cabinets. At this point, offices will tend to be going on “transparent” or see through set up to promote compliance with distancing measures. They will go for glass executive desk office furniture, office table with glass top, glass meeting table, glass office cubicles or even glass boardroom tables.
            </p>
            

            <h5 class="mt-5">OFFICES: WILL THEY STILL BE RELEVANT?</h5>
            <p>To some sectors and industries like the government, having an office to transact and perform various tasks will be imperative. But for new entrants, virtual offices are ideal options offering services just like having a real office. Working from home or anywhere without distraction is a new means to an end nowadays! Having your own staff, business address, email address and others as needed! Various add on offerings like meeting rooms for closing out deals or pent house business meetings offered at various rates depending on the needs.</p>
           

            <p>Location wise, Makati and BGC areas are teeming with this service offering, ready to move in! This is the cost effective way to manage your business presence and intensify branding campaigns. Services are customized, like if for business address only, address with receptionist ready to accept calls and other services.</p>

            <p>This type of office service will continue to change how business offices are managed, and I remember having advised a research proposal on this 5 years ago, it made a significant impact on the panel, why? I received a high comment but no recommendation, but now, it is peaking at the right moment, at the right point in time. This will complement fast paced businesses with high caliber outsourced assets who do not recognize downtime and are always upbeat and motivated on beating the deadline. Sometimes, owning assets can cause troubles.</p>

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