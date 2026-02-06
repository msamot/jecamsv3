@extends('layouts.app2')


@section('content')


       <!-- Post content + Sidebar sharing -->
      <section class="container pb-5 mb-2 mb-md-3 mb-lg-4 mb-xl-5">
        <div class="row">
          <div class="col-lg-8 offset-lg-2">
            <!-- Breadcrumb -->
            <nav class="pt-3 my-3 my-md-4" aria-label="breadcrumb">
              <ol class="breadcrumb">
                 <li class="breadcrumb-item"><a href="/">Home</a></li>
		          <li class="breadcrumb-item"><a href="/events">Events</a></li>
		          <li class="breadcrumb-item active" aria-current="page">JECAMS THANKS GIVING 2023</li>
              </ol>
            </nav>

            <!-- Post title -->
            <h1 class="h3 mb-4">8TH YEAR ANNIVERSARY x SPORTSFEST 2019</h1>

            <!-- Post meta -->
            <div class="nav align-items-center gap-2 border-bottom pb-4 mt-n1 mb-4">
              <a class="nav-link text-body fs-xs text-uppercase p-0" href="#!">Admin</a>
              <hr class="vr my-1 mx-1">
              <span class="text-body-tertiary fs-xs">Mar 30 2019 - Mar 30 2019</span>
            </div>
          </div>
        </div>
        <div class="row">

          <!-- Post content -->
          <div class="col-lg-8 offset-lg-2">
            <p>On March 30, 2020, JECAMS INC. held its annual Sporstfest and celebration of Company’s 8th anniversary at the Santiago Court inside Forest Hills Subdivision. Over 220 employees came along for a fun and competitive day. All players showcased their sportsmanship and physical endurance through different activities such as Amazing Race (Shoot that Ball, Human Scrabble, Pingpong Volleyball, Smorgasboard), Basketball and Volleyball. </p><p>As it is tradition, 6 teams were formed: Accel, League Prodigies, Integrantz, Fusion Falcons, Spartans and Cardinals. All of them displayed their “never-say-die” attitude in all the activities in store. Since the company is celebrating its 8th founding anniversary, we prepared a raffle with 8 pcs of prizes of different varieties in between the games – 8 Anniversary Tumblers, 8 Anniversary Mugs, 8 Bench towels, 8 Bench Daily Scent Cologne, 8 Yema cakes, 8 grocery items worth P250.00, 8 8kg of rice, 8 P800.00 bills. Team Cardinals won the Amazing Race while Team Accel won the Cheerleading competition. This Olympic-themed event has always been an important event as it brings the JECAMS family together. It is also a great opportunity not only to encourage physical activity but also some bonding time among employees and top management.</p>
            

            <!--- grid image preview -->
            <div class="row">
            	 @for($x = 1; $x <=10; $x++ )
            	<div class="col-lg-4 col-sm-6 col-md-4">
            	<a class="hover-effect-opacity ratio d-flex rounded-4 overflow-hidden m-2" href="{{ asset('assets/img/events/sample2.jpg') }}" style="--cz-aspect-ratio: calc(466 / 636 * 100%)" data-glightbox data-gallery="image">
				  <div class="hover-effect-target position-absolute d-flex flex-column align-items-center top-0 start-0 w-100 h-100 z-2 text-white opacity-0 p-4">
				    <i class="ci-zoom-in fs-2 position-absolute top-50 translate-middle-y"></i>
				    <span class="fs-sm fw-medium text-center mt-auto">Image caption</span>
				  </div>
				  <span class="hover-effect-target position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-25 opacity-0 z-1"></span>
				  <img src="{{ asset('assets/img/events/sample2.jpg') }}" alt="Image">
				</a>

				</div>
				 @endfor

            </div>

             <hr class="mt-4 mt-sm-5">
             <a href="/events" class="btn btn-outline-info"><i class="ci-arrow-left"></i> Back to events</a>
          </div>


          <!-- Sharing sticky sidebar visible on screens > 991px wide (lg breakpoint) -->
          <aside class="col-lg-2 d-none d-lg-block" style="margin-top: -115px">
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

@endsection