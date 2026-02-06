@extends('layouts.app2')


@section('content')
      

       <!-- Breadcrumb -->
            <nav class=" container pt-3 my-3 my-md-4" aria-label="breadcrumb">
              <ol class="breadcrumb">
                 <li class="breadcrumb-item"><a href="/">Home</a></li>
              <li class="breadcrumb-item"><a href="/blogs">Blogs</a></li>
              <li class="breadcrumb-item active" aria-current="page">Office Furniture Care and Maintenance</li>
              </ol>
            </nav>
    
       <!-- Posts list + Sidebar -->
      <section class="container pb-5 mb-2 mb-md-3 mb-lg-4 mb-xl-5 mt-5">
        <div class="row">

          <!-- Posts list -->
          <div class="col-lg-8">
            <div class="d-flex flex-column gap-4 mt-n3">
                 <!-- Post title -->
                  <h1 class="h3 mb-1">Office Furniture Care and Maintenance</h1>

                  <!-- Post meta -->
                  <div class="nav align-items-center gap-2 border-bottom pb-4 mt-n1 mb-4">
                    <a class="nav-link text-body fs-xs text-uppercase p-0" href="#!">Zahra Salmorin</a>
                    <hr class="vr my-1 mx-1">
                    <span class="text-body-tertiary fs-xs">September 25, 2018</span>
                  </div>

                    <img src="{{asset('assets/img/blog/grid/v2/sample.png') }}" style="width: 100%;" class="mb-3">

                  <p>Proper care will ensure the longest life of your office furniture system. Here are some simple tips to follow. The cleaning method will vary according to the surface finish/materials. </p>
                  <p>Keep your furniture out of direct sunlight. Prolonged exposure may cause the color to fade over time. If possible try to avoid extreme changes in temperature. Protect the surface from dents, scratches, and moisture from hot or cold liquids. </p>
                  <p>If you choose to protect the surface with a glass top, use silicone bumpers or felt pads between the glass and wood surface.</p>
                  <p>Avoid scratching or chipping of tops and panels , tearing or pulling of fabric by always moving the furniture pieces in the way of their intended use, via wheel caster lifting, not dragging. </p>
                  <p>Do not sit on the arms or back of chairs. </p>

                  <p>Always handle your office partition carefully. Avoid excessive force (avoid leaning against the office partition and never lean ladders against the partitions). </p>

                  <p>Do not sit on table top/worktop, because the table is already designed for a specific load. </p>

                  <p>Avoid storing heavy loads on the shelf cabinets and glass shelves. </p>

                  <p>Reposition office equipment and accessories periodically on the surface of the desk to ensure even coloration as the unit ages.</p>
  

                  <!-- Tags + Sharing -->
                  <div class="d-sm-flex align-items-center justify-content-between py-4 py-md-5 mt-n2 mt-md-n3 mb-2 mb-sm-3 mb-md-0">
                    <div class="d-flex flex-wrap gap-2 mb-4 mb-sm-0 me-sm-4">
                     
                    </div>
                    <div class="d-flex align-items-center gap-2">
                      <div class="text-body-emphasis fs-sm fw-medium">Share:</div>
                      <a class="btn btn-icon fs-base btn-outline-secondary border-0" href="#!" data-bs-toggle="tooltip" data-bs-template="<div class=&quot;tooltip fs-xs mb-n2&quot; role=&quot;tooltip&quot;><div class=&quot;tooltip-inner bg-transparent text-body p-0&quot;></div></div>" title="X (Twitter)" aria-label="Follow us on X">
                        <i class="ci-x"></i>
                      </a>
                      <a class="btn btn-icon fs-base btn-outline-secondary border-0" href="#!" data-bs-toggle="tooltip" data-bs-template="<div class=&quot;tooltip fs-xs mb-n2&quot; role=&quot;tooltip&quot;><div class=&quot;tooltip-inner bg-transparent text-body p-0&quot;></div></div>" title="Facebook" aria-label="Follow us on Facebook">
                        <i class="ci-facebook"></i>
                      </a>
                      <a class="btn btn-icon fs-base btn-outline-secondary border-0" href="#!" data-bs-toggle="tooltip" data-bs-template="<div class=&quot;tooltip fs-xs mb-n2&quot; role=&quot;tooltip&quot;><div class=&quot;tooltip-inner bg-transparent text-body p-0&quot;></div></div>" title="Telegram" aria-label="Follow us on Telegram">
                        <i class="ci-telegram"></i>
                      </a>
                    </div>
                  </div>


                  <!-- Subscription CTA -->
                  <div class="d-sm-flex align-items-center justify-content-between bg-body-tertiary rounded-4 py-5 px-4 px-md-5">
                    <div class="mb-4 mb-sm-0 me-sm-4">
                      <h3 class="h5 mb-2">Want someone to take care of your office needs?</h3>
                      <p class="fs-sm mb-0">Contact one of our sales executives.</p>
                    </div>
                    <a href="/contact-us" class="btn btn-dark">
                      <i class="ci-mail fs-base ms-n1 me-2"></i>
                      Contact us
                    </a>
                  </div>


                   <!-- Related articles -->
            <div class="pt-5 mt-1 mt-md-3 mt-lg-2 mt-xl-2">
              <h2 class="h3 pb-2 pb-sm-3">Related articles</h2>
              <div class="d-flex flex-column gap-4 mt-n3">
                @for($x=1; $x <= 3; $x++)
                <!-- Article -->
                <article class="row align-items-start align-items-md-center gx-0 gy-4 pt-3">
                  <div class="col-sm-5 pe-sm-4">
                    <a class="ratio d-flex hover-effect-scale rounded overflow-hidden flex-md-shrink-0" href="/blog-details" style="--cz-aspect-ratio: calc(226 / 306 * 100%)">
                      <img src="{{asset('assets/img/blog/grid/v2/01-b.jpg') }}" class="hover-effect-target" alt="Image">
                    </a>
                  </div>
                  <div class="col-sm-7">
                    <div class="nav align-items-center gap-2 pb-2 mt-n1 mb-1">
                      <a class="nav-link text-body fs-xs text-uppercase p-0" href=""> Zahra Salmorin</a>
                      <hr class="vr my-1 mx-1">
                      <span class="text-body-tertiary fs-xs">August 23, 2024</span>
                    </div>
                    <h3 class="h5 mb-2 mb-md-3">
                      <a class="hover-effect-underline" href="/blog-details">Leather Furniture Care</a>
                    </h3>
                    <p class="mb-0">Regular dusting and vacuum cleaning are the only necessary steps in caring for your product under normal conditions and use....</p>
                  </div>
                </article>

                @endfor

                <!-- View all button -->
                <div class="nav">
                  <a class="nav-link animate-underline px-0 py-2" href="/blogs">
                    <span class="animate-target">View all</span>
                    <i class="ci-chevron-right fs-base ms-1"></i>
                  </a>
                </div>
              </div>
            </div>


            </div>
          </div>

          <div class="col-lg-3 offset-lg-1">
            <div class="sticky-top" style="padding-top: 115px">
            <h4 class="h6 mb-4">Jecams Inc.</h4>
                <div class="d-flex flex-wrap gap-3">
                  <p class="mb-1">Our company is now serving small, medium and even large companies and organizations. Our long list of satisfied clients attest our dedication and expertise to our work.</p>
                  <a href="/about-us" class="fs-sm">Read more about Jecams Inc. </a>
                </div>

                <h4 class="h6 pt-5 mb-2"> Our Products</h4>
                <div class="d-flex flex-wrap gap-3">
                 <nav class="navbar p-0">
                  <ul class="navbar-nav">
                    <li class="nav-item">
                      <a class="nav-link fs-sm" href="/office-chair-furniture">
                        <span class="badge bg-primary" style="margin-right:10px">115</span> Office chairs
                      </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link fs-sm" href="/office-partition-system">
                        <span class="badge bg-primary" style="margin-right:10px">20</span> Office Partition System
                      </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link fs-sm" href="/office-table-furniture">
                        <span class="badge bg-primary" style="margin-right:10px">10</span> Office Tables
                      </a>
                    </li>

                    <li class="nav-item">
                      <a class="nav-link fs-sm" href="/office-filing-storage-cabinet-furniture">
                        <span class="badge bg-primary" style="margin-right:10px">15</span> Filing / Storage Cabinet
                      </a>
                    </li>

                     <li class="nav-item">
                      <a class="nav-link fs-sm" href="/office-essential-furniture">
                        <span class="badge bg-primary" style="margin-right:10px">15</span> Other Office Essential
                      </a>
                    </li>


                    <li class="nav-item">
                      <a class="nav-link fs-sm" href="/office-hardwood-furniture">
                        <span class="badge bg-primary" style="margin-right:10px">15</span> Hardwood Furniture
                      </a>
                    </li>


                  </ul>
                </nav>
                </div>
             </div>
          </div>


        </div>
      </section>

@endsection