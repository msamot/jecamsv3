@extends('layouts.app2')


@section('content')


	<!-- Breadcrumb -->
      <nav class="container pt-3 my-3 my-md-4" aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Events</li>
        </ol>
      </nav>

  <!-- Posts list + Sidebar -->
      <section class="container pb-5 mb-2 mb-md-3 mb-lg-4 mb-xl-5 mt-5">
        <div class="row">

          <!-- Posts list -->
          <div class="col-lg-8">
            <div class="d-flex flex-column gap-4 mt-n3">

              @for($x = 1; $x <=10; $x++ )
             

              <article>
                <!-- Wrap the image with a "ratio" element to avoid content shifts on page load. Formula: imageHeight / imageWidth * 100% -->
                <a class="ratio d-flex hover-effect-scale rounded-4 overflow-hidden" href="/events-details" style="--cz-aspect-ratio: calc(305 / 416 * 100%)">
                  <img src="{{ asset('assets/img/events/sample.jpg') }}" class="hover-effect-target" alt="Image">
                </a>
                <div class="pt-4">
                  <div class="nav align-items-center gap-2 pb-2 mt-n1 mb-1">
                    <a class="nav-link text-body fs-xs text-uppercase p-0" href="#">Admin</a>
                    <hr class="vr my-1 mx-1">
                    <span class="text-body-tertiary fs-xs">Dec 15 2023 - Dec 15 2023</span>
                  </div>
                  <h3 class="h5 mb-0">
                    <a class="hover-effect-underline" href="/events-details">JECAMS THANKS GIVING 2023</a>
                    <p class="mb-1 mt-1 text-truncate fs-sm" style="font-weight: normal;">On March 30, 2020, JECAMS INC. held its annual Sporstfest and celebration of Company’s 8th anniversary at the Santiago Court inside Forest Hills Subdivision. Over 220 employees came along for a fun and competitive day. All players showcased their sportsmanship and physical endurance through different activities such as Amazing Race (Shoot that Ball, Human Scrabble, Pingpong Volleyball, Smorgasboard), Basketball and Volleyball. </p>
                    <a href="/events-details" class="fs-sm ">read more <i class="ci-arrow-right"></i></a>
                  </h3>
                </div>
              </article>


              @endfor
             
            </div>


           


           
            <hr class="mt-4 mt-sm-5">

            <!-- Pagination -->
            <nav aria-label="Blog pages">
              <ul class="pagination pagination-lg">
                <li class="page-item active" aria-current="page">
                  <span class="page-link">
                    1
                    <span class="visually-hidden">(current)</span>
                  </span>
                </li>
                <li class="page-item">
                  <a class="page-link" href="#">2</a>
                </li>
                <li class="page-item">
                  <a class="page-link" href="#">3</a>
                </li>
                <li class="page-item">
                  <a class="page-link" href="#">4</a>
                </li>
                <li class="page-item">
                  <a class="page-link" href="#">5</a>
                </li>
              </ul>
            </nav>
          </div>


          <!-- Sticky sidebar that turns into offcanvas on screens < 992px wide (lg breakpoint) -->
          <aside class="col-lg-4 col-xl-3 offset-xl-1" style="margin-top: -115px">
            <div class="offcanvas-lg offcanvas-end sticky-lg-top ps-lg-4 ps-xl-0" id="blogSidebar">
              <div class="d-none d-lg-block" style="height: 115px"></div>
              <div class="offcanvas-header py-3">
                <h5 class="offcanvas-title">Sidebar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#blogSidebar" aria-label="Close"></button>
              </div>
              <div class="offcanvas-body d-block pt-2 py-lg-0">

              	<h4 class="h6 mb-4">Inspiration Articles</h4>
                <div class="d-flex flex-wrap gap-3">
                  <a class="btn btn-outline-secondary px-3" href="/inspirations#scandinavian">Scandinavian Vibe</a>
                  <a class="btn btn-outline-secondary px-3" href="/inspirations#industrial">Industrial Madness</a>
                  <a class="btn btn-outline-secondary px-3" href="/inspirations#modern">Modern Classic</a>
                  <a class="btn btn-outline-secondary px-3" href="/inspirations#sleek">Sleek Contemporary</a>
                </div>

                <h4 class="h6 pt-5 mb-0">Blog posts</h4>
                <article class="hover-effect-scale position-relative d-flex align-items-center border-bottom py-4">
                  <div class="w-100 pe-3">
                    <h3 class="h6 lh-base fs-sm mb-0">
                      <a class="hover-effect-underline stretched-link" href="/blogs">Office Furniture Care and Maintenance</a>
                    </h3>
                  </div>
                  <div class="ratio w-100" style="max-width: 86px; --cz-aspect-ratio: calc(64 / 86 * 100%)">
                    <img src="{{asset('assets/img/blog/grid/v2/01-a.jpg') }}" class="rounded-2" alt="Image">
                  </div>
                </article>
                <article class="hover-effect-scale position-relative d-flex align-items-center border-bottom py-4">
                  <div class="w-100 pe-3">
                    <h3 class="h6 lh-base fs-sm mb-0">
                      <a class="hover-effect-underline stretched-link" href="/blogs">Wooden / Laminated Furniture Care</a>
                    </h3>
                  </div>
                  <div class="ratio w-100" style="max-width: 86px; --cz-aspect-ratio: calc(64 / 86 * 100%)">
                    <img src="{{asset('assets/img/blog/grid/v2/02-a.jpg') }}" class="rounded-2" alt="Image">
                  </div>
                </article>
                <article class="hover-effect-scale position-relative d-flex align-items-center py-4">
                  <div class="w-100 pe-3">
                    <h3 class="h6 lh-base fs-sm mb-0">
                      <a class="hover-effect-underline stretched-link" href="/blogs">Call Center Setting</a>
                    </h3>
                  </div>
                  <div class="ratio w-100" style="max-width: 86px; --cz-aspect-ratio: calc(64 / 86 * 100%)">
                    <img src="{{asset('assets/img/blog/grid/v2/03-a.jpg') }}" class="rounded-2" alt="Image">
                  </div>
                </article>
               
              </div>
            </div>
          </aside>
        </div>
      </section>


@endsection