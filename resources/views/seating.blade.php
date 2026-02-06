@extends('layouts.app2')

@section('css')
   <!-- Vendor styles -->
   
   <link rel="stylesheet" href="{{ asset('assets/vendor/choices.js/choices.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/nouislider/nouislider.min.css') }}">
  
@endsection


@section('content')

 <!-- Breadcrumb -->
      <nav class="container pt-lg-2 my-3 my-lg-4" aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/">Home</a></li>
          <li class="breadcrumb-item"><a href="/shop">Shop</a></li>
          <li class="breadcrumb-item active" aria-current="page">Office Chairs</li>
        </ol>
      </nav>

       <section class="container mt-0 pt-0 pb-3">
        <div class="row">
        <div class="row g-0">
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/clerical-chair.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Clerical Chairs</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/mesh-seat-office-chair.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Mesh Chairs</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/high-back-chair-design.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Highback Chairs</figcaption>
              </figure>
            </a>
          </div>
           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/mid-back-task-chair.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Midback Chairs</figcaption>
              </figure>
            </a>
          </div>
           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/3-seater-gang-chair.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Gang Chair</figcaption>
              </figure>
            </a>
          </div>
           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/plastic-chairs.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Plastic-stackable Chairs</figcaption>
              </figure>
            </a>
          </div>


          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/waiting-area-chair-philippines.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Visitors Chair</figcaption>
              </figure>
            </a>
          </div>


          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/reception-sofa-for-office.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Office Sofa</figcaption>
              </figure>
            </a>
          </div>

          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/modular-office-seating.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Modular Seating</figcaption>
              </figure>
            </a>
          </div>

          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/accent-chair-philippines.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Hotel-resort Chairs</figcaption>
              </figure>
            </a>
          </div>

          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/classroom-school-chair-philippines.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">School-training Chairs</figcaption>
              </figure>
            </a>
          </div>

          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/bar-stool-chair.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Barstool & Drafting Chair</figcaption>
              </figure>
            </a>
          </div>


        </div>
     </section>

<!-- Page title -->
      <h1 class="h3 container pb-2 pb-md-3 pb-lg-4">Office Chairs for Sale</h1>

   <!-- Products grid + Sidebar with filters -->
    <section class="container pb-5 mb-2 mb-sm-3 mb-lg-4 mb-xl-5">
      <div class="row">

          <!-- Filter sidebar that turns into offcanvas on screens < 992px wide (lg breakpoint) -->
          <aside class="col-lg-3">
            <div class="offcanvas-lg offcanvas-start pe-lg-4" id="filterSidebar">
              <div class="offcanvas-header py-3">
                <h5 class="offcanvas-title">Filter products</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filterSidebar" aria-label="Close"></button>
              </div>
              <div class="offcanvas-body flex-column pt-2 py-lg-0">

                <!-- Categories -->
                <div class="accordion pb-2" id="categories">

                  <!-- Category -->
                  <div class="accordion-item border-0 mb-3">
                    <h4 class="accordion-header" id="headingBakery">
                      <button type="button" class="accordion-button collapsed p-0" data-bs-toggle="collapse" data-bs-target="#bakery" aria-expanded="false" aria-controls="bakery">
                        <span class="d-flex align-items-center justify-content-center bg-body-secondary rounded-circle me-3" style="width: 56px; height: 56px">
                          <img src="{{asset('assets/img/home/furniture/categories/01.png')}}" width="50" alt="Image">
                        </span>
                        <span class="fs-sm">Office Chairs</span>
                      </button>
                    </h4>
                    <div class="accordion-collapse collapse" id="bakery" aria-labelledby="headingBakery" data-bs-parent="#categories">
                      <div class="accordion-body ps-4 pb-0">
                        <ul class="nav flex-column gap-2 border-start px-4 pb-1 ms-1 mb-0">
                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Shop all</a>
                          </li>
                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Clerical Chairs <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>
                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Mesh Chairs <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>
                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Highback Chairs <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>
                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Midback Chairs <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>
                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Gang Chairs <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>
                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Plastic-stackable Chairs <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>

                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Visitors Chair <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>

                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Office Sofa <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>

                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Modular Seating <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>

                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Hotel / Resort Chairs <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>

                           <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">School / Training chairs <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>

                           <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Barstool & Drafting Chair Stool <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>

                  <!-- Category -->
                  <div class="accordion-item border-0 mb-3">
                    <h4 class="accordion-header" id="headingVegetables">
                      <button type="button" class="accordion-button collapsed p-0" data-bs-toggle="collapse" data-bs-target="#vegetables" aria-expanded="false" aria-controls="vegetables">
                        <span class="d-flex align-items-center justify-content-center bg-body-tertiary rounded-circle me-3" style="width: 56px; height: 56px">
                          <img src="{{asset('assets/img/home/furniture/categories/02.png')}}" width="50" alt="Image">
                        </span>
                        <span class="fs-sm">Office Tables</span>
                      </button>
                    </h4>
                    <div class="accordion-collapse collapse" id="vegetables" aria-labelledby="headingVegetables" data-bs-parent="#categories">
                      <div class="accordion-body ps-4 pb-0">
                        <ul class="nav flex-column gap-2 border-start px-4 pb-1 ms-1 mb-0">
                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Shop all</a>
                          </li>
                          <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Freestanding Tables <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                         <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Executive Tables <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                         <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Conference Tables <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                         <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Training Tables <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>



                        </ul>
                      </div>
                    </div>
                  </div>

                  <!-- Category -->
                  <div class="accordion-item border-0 mb-3">
                    <h4 class="accordion-header" id="headingFruits">
                      <button type="button" class="accordion-button collapsed p-0" data-bs-toggle="collapse" data-bs-target="#fruits" aria-expanded="false" aria-controls="fruits">
                        <span class="d-flex align-items-center justify-content-center bg-body-tertiary rounded-circle me-3" style="width: 56px; height: 56px">
                          <img src="{{asset('assets/img/home/furniture/categories/03.png')}}" width="50" alt="Image">
                        </span>
                        <span class="fs-sm">Storage / Filing Cabinets</span>
                      </button>
                    </h4>
                    <div class="accordion-collapse collapse" id="fruits" aria-labelledby="headingFruits" data-bs-parent="#categories">
                      <div class="accordion-body ps-4 pb-0">
                        <ul class="nav flex-column gap-2 border-start px-4 pb-1 ms-1 mb-0">
                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Shop all</a>
                          </li>
                          <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Steel Filing Cabinet <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                         <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Wooden Filing Cabinet <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                         <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Storage Rack <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                        </ul>
                      </div>
                    </div>
                  </div>

                  <!-- Category -->
                  <div class="accordion-item border-0 mb-3">
                    <h4 class="accordion-header" id="headingItalian">
                      <button type="button" class="accordion-button collapsed p-0" data-bs-toggle="collapse" data-bs-target="#italian" aria-expanded="false" aria-controls="italian">
                        <span class="d-flex align-items-center justify-content-center bg-body-tertiary rounded-circle me-3" style="width: 56px; height: 56px">
                          <img src="{{asset('assets/img/home/furniture/categories/04.png')}}" width="50" alt="Image">
                        </span>
                        <span class="fs-sm">Office Partition System</span>
                      </button>
                    </h4>
                    <div class="accordion-collapse collapse" id="italian" aria-labelledby="headingItalian" data-bs-parent="#categories">
                      <div class="accordion-body ps-4 pb-0">
                        <ul class="nav flex-column gap-2 border-start px-4 pb-1 ms-1 mb-0">
                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Shop all</a>
                          </li>
                          <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Screen Panel Divider <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                         <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Toilet Partition <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                         <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Workstation System <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>
                        </ul>
                      </div>
                    </div>
                  </div>

                  <!-- Category -->
                  <div class="accordion-item border-0 mb-3">
                    <h4 class="accordion-header" id="headingBeverages">
                      <button type="button" class="accordion-button collapsed p-0" data-bs-toggle="collapse" data-bs-target="#beverages" aria-expanded="false" aria-controls="beverages">
                        <span class="d-flex align-items-center justify-content-center bg-body-tertiary rounded-circle me-3" style="width: 56px; height: 56px">
                          <img src="{{asset('assets/img/home/furniture/categories/05.png')}}" width="50" width="40" alt="Image">
                        </span>
                        <span class="fs-sm">Hardwood Furniture</span>
                      </button>
                    </h4>
                    <div class="accordion-collapse collapse" id="beverages" aria-labelledby="headingBeverages" data-bs-parent="#categories">
                      <div class="accordion-body ps-4 pb-0">
                        <ul class="nav flex-column gap-2 border-start px-4 pb-1 ms-1 mb-0">
                         <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Shop all</a>
                          </li>
                          <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Dining Sets <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                         <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Bed <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                         <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Accessories & Accent <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>
                        </ul>
                      </div>
                    </div>
                  </div>

                  <!-- Category -->
                  <div class="accordion-item border-0 mb-3">
                    <h4 class="accordion-header" id="headingMeat">
                      <button type="button" class="accordion-button collapsed p-0" data-bs-toggle="collapse" data-bs-target="#meat" aria-expanded="false" aria-controls="meat">
                        <span class="d-flex align-items-center justify-content-center bg-body-tertiary rounded-circle me-3" style="width: 56px; height: 56px">
                          <img src="{{asset('assets/img/home/furniture/categories/06.png')}}" width="50" alt="Image">
                        </span>
                        <span class="fs-sm">Other Essentials</span>
                      </button>
                    </h4>
                    <div class="accordion-collapse collapse" id="meat" aria-labelledby="headingMeat" data-bs-parent="#categories">
                      <div class="accordion-body ps-4 pb-0">
                        <ul class="nav flex-column gap-2 border-start px-4 pb-1 ms-1 mb-0">
                          <li class="nav-item pb-1 ps-3 ms-1">
                            <a class="nav-link d-block fw-normal p-0" href="#!">Shop all</a>
                          </li>
                          <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Flooring <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                         <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Wall Accent <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>

                         <li class="nav-item pb-1 ps-3 ms-1">
                          <a class="nav-link d-block fw-normal p-0" href="#!">Wall Accent <span class="fs-xs text-body-secondary ms-1">(235)</span></a>
                         </li>
                        </ul>
                      </div>
                    </div>
                  </div>

                 
                </div>


                <!-- Filters -->
                <div class="accordion border-top mb-4">

                  <!-- Status -->
                  <div class="accordion-item">
                    <h4 class="accordion-header" id="headingStatus">
                      <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#status" aria-expanded="false" aria-controls="status">
                        Status
                      </button>
                    </h4>
                    <div class="accordion-collapse collapse" id="status" aria-labelledby="headingStatus">
                      <div class="accordion-body">
                        <div class="d-flex flex-column gap-2">
                          <div class="form-check mb-0">
                            <input type="checkbox" class="form-check-input" id="instock">
                            <label for="instock" class="form-check-label text-body-emphasis">In stock</label>
                          </div>
                          <div class="form-check mb-0">
                            <input type="checkbox" class="form-check-input" id="sale" checked="">
                            <label for="sale" class="form-check-label text-body-emphasis">% Sale</label>
                          </div>
                          <div class="form-check mb-0">
                            <input type="checkbox" class="form-check-input" id="delivery">
                            <label for="delivery" class="form-check-label text-body-emphasis">Free delivery</label>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Banner -->
                <div class="rounded-4 overflow-hidden" style="background-color: #a6cddc" data-bs-theme="light">
                  <div class="pt-3 px-3 mt-3 mx-3">
                    <h4 class="mb-2 mb-xl-3">Upgrade with stylish desks, comfy chairs & smart storage.</h4>
                    <div class="nav">
                      <a class="nav-link animate-underline stretched-link px-0" href="#!">
                        <span class="animate-target">Shop now</span>
                        <i class="ci-chevron-right fs-base mt-1 ms-1"></i>
                      </a>
                    </div>
                  </div>
                  <div class="ratio mt-n2" style="--cz-aspect-ratio: calc(240 / 282 * 100%)">
                    <img src="{{asset('assets/img/shop/furniture/banner.png') }}" alt="Banner">
                  </div>
                </div>
              </div>
            </div>
          </aside>

          <!-- Product grid -->
          <div class="col-lg-9">

             <!-- Sorting -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
              <div class="fs-sm text-body-emphasis text-nowrap mb-2 mb-sm-0">Found <span class="fw-semibold">256</span> items</div>
              <div class="d-flex align-items-center text-nowrap">
                <label class="form-label fw-semibold mb-0 me-2">Sort by:</label>
                <div style="width: 200px">
                  <select class="form-select rounded-pill" data-select="{
                    &quot;removeItemButton&quot;: false,
                    &quot;classNames&quot;: {
                      &quot;containerInner&quot;: [&quot;form-select&quot;, &quot;rounded-pill&quot;]
                    }
                  }">
                    <option value="Relevance">Relevance</option>
                    <option value="Popularity">Popularity</option>
                    <option value="Price: Low to High">Price: Low to High</option>
                    <option value="Price: High to Low">Price: High to Low</option>
                    <option value="Newest Arrivals">Newest Arrivals</option>
                  </select>
                </div>
              </div>
            </div>

             <!-- Grid -->
            <div class="row row-cols-2 row-cols-sm-2 row-cols-md-4 row-cols-lg-3 row-cols-xl-4 g-4">

               @for($count = 1; $count <= 12; $count++)
              <!-- Item -->
              <div class="col">
                <div class="animate-underline mb-sm-2">
                  <a class="hover-effect-opacity ratio ratio-1x1 d-block mb-3" href="{{ route('product-details') }}">
                    <img src="{{ asset('assets/img/shop/furniture/04-a.png') }}" class="hover-effect-target opacity-100" alt="Product">
                    <img src="{{ asset('assets/img/shop/furniture/04-hover.jpg')}}" class="position-absolute top-0 start-0 hover-effect-target opacity-0 rounded-4" alt="Room">
                  </a>
                  
                  <h3 class="mb-2">
                    <a class="d-block fs-sm fw-medium text-truncate" href="/">
                      <span class="animate-target">Wooden Chair in Elmwood, Rattan Backrest and Leatherette Seat</span>
                    </a>
                  </h3>
                  <div class="h6">&#8369;14,599.00</div>
                  <div class="d-flex gap-2">
                    <button type="button" class="btn btn-dark w-100 rounded-pill px-3">Add to cart</button>
                    <button type="button" class="btn btn-icon btn-secondary rounded-circle animate-pulse" aria-label="Add to wishlist">
                      <i class="ci-heart fs-base animate-target"></i>
                    </button>
                  </div>
                </div>
              </div>

               @endfor
            </div>


               <!-- Pagination -->
            <nav class="border-top mt-4 pt-3" aria-label="Catalog pagination">
              <ul class="pagination pagination-lg pt-2 pt-md-3">
                <li class="page-item disabled me-auto">
                  <a class="page-link d-flex align-items-center h-100 fs-lg px-2" href="#!" aria-label="Previous page">
                    <i class="ci-chevron-left mx-1"></i>
                  </a>
                </li>
                <li class="page-item active" aria-current="page">
                  <span class="page-link">
                    1
                    <span class="visually-hidden">(current)</span>
                  </span>
                </li>
                <li class="page-item">
                  <a class="page-link" href="#!">2</a>
                </li>
                <li class="page-item">
                  <a class="page-link" href="#!">3</a>
                </li>
                <li class="page-item">
                  <span class="page-link pe-none">...</span>
                </li>
                <li class="page-item">
                  <a class="page-link" href="#!">16</a>
                </li>
                <li class="page-item ms-auto">
                  <a class="page-link d-flex align-items-center h-100 fs-lg px-2" href="#!" aria-label="Next page">
                    <i class="ci-chevron-right mx-1"></i>
                  </a>
                </li>
              </ul>
            </nav>


          </div>
        

        </div>
  </section>

@endsection


@section('sidebar-mobile')
 <!-- Filter offcanvas toggle that is visible on screens < 992px wide (lg breakpoint) -->
    <button type="button" class="fixed-bottom z-sticky w-100 btn btn-lg btn-dark border-0 border-top border-light border-opacity-10 rounded-0 pb-4 d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#filterSidebar" aria-controls="filterSidebar" data-bs-theme="light">
      <i class="ci-filter fs-base me-2"></i>
      Filters
    </button>
@endsection


@section('js-footer')

<script src="{{ asset('assets/vendor/choices.js/choices.min.js') }}"></script>  
<script src="{{ asset('assets/vendor/nouislider/nouislider.min.js') }}"></script>
 <script src="{{ asset('assets/vendor/list.js/list.min.js') }}"></script> 

@endsection