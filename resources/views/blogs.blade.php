@extends('layouts.app2')


@section('content')

<section class="container pt-5 mt-1 mt-sm-2 mt-md-2 mt-lg-2">
        <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-2 mb-lg-2" style="max-width: 650px">
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4">Blogs</h1>
          <h2 class="h2 mb-0">Read articles about office furniture</h2>
        </div>
  
</section>


<!-- Posts grid -->
      <section class="container mt-5 mb-5">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 gy-5 py-2 py-xxl-3">

          @for($x=1; $x <= 12; $x++)
          <!-- Article -->
          <article class="col">
            <a class="ratio d-flex hover-effect-scale rounded-4 overflow-hidden" href="/blogs-details" style="--cz-aspect-ratio: calc(466 / 636 * 100%)">
              <img src="{{asset('assets/img/blog/grid/v2/01-b.jpg') }}" class="hover-effect-target" alt="Image">
            </a>
            <div class="pt-4">
              <div class="nav pb-2 mb-1">
                <a class="nav-link text-body fs-xs text-uppercase p-0">Furniture Care</a>
              </div>
              <h3 class="h5 mb-3">
                <a class="hover-effect-underline" href="/blogs-details">Office Furniture Care and Maintenance</a>
              </h3>
              <div class="nav align-items-center gap-2 fs-xs">
                <a class="nav-link text-body-secondary fs-xs fw-normal p-0">Zahra Salmorin</a>
                <hr class="vr my-1 mx-1">
                <span class="text-body-secondary">September 25, 2018</span>
              </div>
            </div>
          </article>
          @endfor
      </div>
  </section>

@endsection