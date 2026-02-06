@extends('layouts.app2')

@section('css')
   <!-- Vendor styles -->
   
   <link rel="stylesheet" href="{{ asset('assets/vendor/choices.js/choices.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/nouislider/nouislider.min.css') }}">


<style type="text/css">
  
  .figure{
     transition: box-shadow 0.3s ease-in-out;
     background: #ffff;


  }
  .figure:hover{
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
  }

  figcaption{
    background: #e0e0e0;
    padding:5px;
    color:#2c3e50 !important;
  }

</style>

@endsection


@section('content')
       <!-- Special offers carousel -->
      <section class="container pt-5 mt-sm-3 pt-sm-2 ">
         <h5 class=" text-center pt-xxl-2 pb-2 pb-md-1 mb-0">Special offers for you</h5>
         <p class="text-center fs-xs">Limited-Time Deals</p>
        <div class="position-relative px-4 px-md-3 px-lg-4">
          <div class="row position-relative z-2 justify-content-center">

            <!-- Products master slider -->
            <div class="col-md-4 col-xl-5 order-md-2 d-flex justify-content-center justify-content-md-end py-4 py-md-3 py-lg-4">
              <div class="swiper m-0" data-swiper="{
                &quot;spaceBetween&quot;: 24,
                &quot;loop&quot;: true,
                &quot;speed&quot;: 400,
                &quot;controlSlider&quot;: [&quot;#previewImages&quot;, &quot;#backgrounds&quot;],
                &quot;pagination&quot;: {
                  &quot;el&quot;: &quot;#bullets&quot;,
                  &quot;clickable&quot;: true
                },
                &quot;navigation&quot;: {
                  &quot;prevEl&quot;: &quot;#offerPrev&quot;,
                  &quot;nextEl&quot;: &quot;#offerNext&quot;
                }
              }" style="max-width: 416px">
                <div class="swiper-wrapper">

                  <!-- Item -->
                  <div class="swiper-slide h-auto">
                    <div class="card animate-underline h-100 rounded-5 border-0">
                      <div class="pt-3 px-3">
                        <span class="badge text-bg-danger position-absolute top-0 start-0 z-2 mt-2 mt-sm-3 ms-2 ms-sm-3">-30%</span>
                        <img src="{{asset('assets/img/shop/home/offer1.png')}}" alt="Image">
                      </div>
                      <div class="card-body text-center py-3">
                        <div class="d-flex justify-content-center min-w-0 fs-sm fw-medium text-dark-emphasis mb-2">
                          <span class="animate-target text-truncate">Molded Polypropylene Stackable Chair</span>
                        </div>
                        <div class="h6 mb-3">&#8369;6,350.00 <del class="fs-sm fw-normal text-body-tertiary">&#8369;8,350.00</del></div>
                        <a class="btn btn-sm btn-dark stretched-link" href="{{ route('product-details') }}">Shop now</a>
                      </div>

                    </div>
                  </div>

                  <!-- Item -->
                  <div class="swiper-slide h-auto">
                    <div class="card animate-underline h-100 rounded-5 border-0">
                      <div class="pt-3 px-3">
                        <span class="badge text-bg-danger position-absolute top-0 start-0 z-2 mt-2 mt-sm-3 ms-2 ms-sm-3">-17%</span>
                        <img src="{{asset('assets/img/shop/home/offer2-a.png')}}" alt="Image">
                      </div>
                      <div class="card-body text-center py-3">
                        <div class="d-flex justify-content-center min-w-0 fs-sm fw-medium text-dark-emphasis mb-2">
                          <span class="animate-target text-truncate">High Back Mesh Chair </span>
                        </div>
                        <div class="h6 mb-3">&#8369;11,255.50 <del class="fs-sm fw-normal text-body-tertiary">&#8369;21,280.00</del></div>
                        <a class="btn btn-sm btn-dark stretched-link" href="{{ route('product-details') }}">Shop now</a>
                      </div>

                     
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Slider pagination (bullets) -->
            <div class="swiper-pagination position-static d-md-none mt-n3 mb-2" id="bullets"></div>

            <!-- Preview images (controlled slider) -->
            <div class="col-sm-9 col-md-8 col-xl-7 order-md-1 align-self-end">
              <div class="swiper user-select-none" id="previewImages" data-swiper="{
                &quot;allowTouchMove&quot;: false,
                &quot;loop&quot;: true,
                &quot;effect&quot;: &quot;fade&quot;,
                &quot;fadeEffect&quot;: {
                  &quot;crossFade&quot;: true
                }
              }">
                <div class="swiper-wrapper">
                  <div class="swiper-slide">
                    <div class="ratio" style="--cz-aspect-ratio: calc(542 / 718 * 100%)">
                      <img src="{{asset('assets/img/shop/home/offer.png')}}" alt="Image">
                    </div>
                  </div>
                  <div class="swiper-slide">
                    <div class="ratio" style="--cz-aspect-ratio: calc(542 / 718 * 100%)">
                      <img src="{{asset('assets/img/shop/home/offer2.png')}}" alt="Image">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Backgrounds (controlled slider) -->
          <div class="swiper position-absolute top-0 start-0 w-100 h-100 user-select-none" id="backgrounds" data-swiper="{
            &quot;allowTouchMove&quot;: false,
            &quot;loop&quot;: true,
            &quot;effect&quot;: &quot;fade&quot;,
            &quot;fadeEffect&quot;: {
              &quot;crossFade&quot;: true
            }
          }">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <span class="position-absolute top-0 start-0 w-100 h-100 rounded-5 d-none-dark" style="background-color: #dceee7"></span>
                <span class="position-absolute top-0 start-0 w-100 h-100 rounded-5 d-none d-block-dark" style="background-color: #1b282c"></span>
              </div>
              <div class="swiper-slide">
                <span class="position-absolute top-0 start-0 w-100 h-100 rounded-5 d-none-dark" style="background-color: #dddad7"></span>
                <span class="position-absolute top-0 start-0 w-100 h-100 rounded-5 d-none d-block-dark" style="background-color: #272729"></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Slider prev/next buttons -->
        <div class="d-none d-md-flex justify-content-center gap-2 pt-3 mt-2 mt-lg-3">
          <button type="button" class="btn btn-icon btn-outline-secondary  animate-slide-start rounded-circle me-1" id="offerPrev" aria-label="Prev">
            <i class="ci-chevron-left fs-lg animate-target"></i>
          </button>
          <button type="button" class="btn btn-icon btn-outline-secondary  animate-slide-end rounded-circle" id="offerNext" aria-label="Next">
            <i class="ci-chevron-right fs-lg animate-target"></i>
          </button>
        </div>
      </section>


      <!--categories -->
    <div style="background:#f1f1f1">
     <section class="container mt-3 pt-3 pb-3">
        <div class="row">
         <div class="col-12">
           <h5 class="mb-0">Office Chairs <a href="/office-chair-furniture" class="btn btn-outline-dark" style="float:right;margin-top:13px">view all <i class="ci-arrow-right fs-base ms-2 me-n1"></i></a></h5> 
           <p class="fs-sm mt-0">Categories</p>
           
         </div>
        
        <div class="row g-2">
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
     </div>
     
      <section class="container mt-3 pt-3 pb-3">
        <div class="row">
         <div class="col-12">
        <h5 class="mb-0">Office Partition System <a href="/office-partition-system" class="btn btn-outline-dark" style="float:right;margin-top:13px">view all <i class="ci-arrow-right fs-base ms-2 me-n1"></i></a></h5>
        <p class="fs-sm mt-0">Categories</p>
          </div>
        </div>
        <div class="row g-1">

          <div class="col-md-3 col-lg-2 col-12">
            <a href="/contact-us">
              <figure class="figure p-2" style="border:1px solid #e0e0e0;min-height: 265px; background: #2c3e50;padding:20px !important">
                  <h5 style="color:#ffffff" class="mb-0">Want someone to take care of your office needs?</h5>
                  <p class="fs-sm" style="color:#fafafa">Contact one of our sales executives.</p>
                  <button class="btn btn-primary btn-sm">Go to contacts  <i class="ci-arrow-right fs-base ms-2 me-n1"></i></button>
              </figure>
            </a>
          </div>

          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/screen-panel-divider.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Screen Panel Divider<br>&nbsp;</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/workstation-furniture-philippines.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Workstation System<br>&nbsp;</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/foldable-divider.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Movable-foldable Partition<br>&nbsp;</figcaption>
              </figure>
            </a>
          </div>

          


           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/partition-toilet-walls.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Toilet Partition<br>&nbsp;</figcaption>
              </figure>
            </a>
          </div>
          



           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/accordion-doors.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Operable & Accordion Wall System</figcaption>
              </figure>
            </a>
          </div>
          
        </div>
     </section>
     
     <div style="background:#f1f1f1">
     <section class="container mt-3 pt-3 pb-3">
      <div class="row">
         <div class="col-12">
        <h5 class="mb-0">Office Tables <a href="/office-table-furniture" class="btn btn-outline-dark" style="float:right;margin-top:13px">view all <i class="ci-arrow-right fs-base ms-2 me-n1"></i></a></h5>
        <p class="fs-sm mt-0">Categories</p>
        </div>
      </div>
        <div class="row g-1">
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/standing-desk-philippines.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Freestanding Tables</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/executive-office-chair.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Executive Tables</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/conference-table-set.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Conference Tables</figcaption>
              </figure>
            </a>
          </div>
           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/foldable-training-table-philippines.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Training Tables</figcaption>
              </figure>
            </a>
          </div>
           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/table-pantry.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Pantry Tables</figcaption>
              </figure>
            </a>
          </div>

          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/school-desk-philippines.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">School Desk</figcaption>
              </figure>
            </a>
          </div>

           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/center-table-design.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Center Tables</figcaption>
              </figure>
            </a>
          </div>

           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/reception-counter-design.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Reception Counter</figcaption>
              </figure>
            </a>
          </div>
          
        </div>
     </section>
     </div>

     <section class="container mt-3 pt-3">
      <div class="row">
         <div class="col-12">
          <h5 class="mb-0">Filing / Storage Cabinet <a href="/office-filing-storage-cabinet-furniture" class="btn btn-outline-dark" style="float:right;margin-top:13px">view all <i class="ci-arrow-right fs-base ms-2 me-n1"></i></a></h5>
          <p class="fs-sm mt-0">Categories</p>
        </div>
      </div>
        <div class="row g-1">
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/steel-cabinet.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Steel Filing Cabinet</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/wooden-cabinets-for-sale.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Wooden Filing Cabinet</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/storage-racks.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Storage Rack</figcaption>
              </figure>
            </a>
          </div>
           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/file-compactor-storage-system.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Compactor</figcaption>
              </figure>
            </a>
          </div>
           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/podiumjecams.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Podium</figcaption>
              </figure>
            </a>
          </div>

           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/planter-box-design.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Plant Box</figcaption>
              </figure>
            </a>
          </div>

           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/kitchen-cabinet-design.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Kitchen Cabinet</figcaption>
              </figure>
            </a>
          </div>

           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/magazine-rack.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Magazine Rack</figcaption>
              </figure>
            </a>
          </div>

           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/bathroom-sink-cabinet.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Cabinet And Lavatory</figcaption>
              </figure>
            </a>
          </div>

           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/tv-rack-design.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Tv Rack & Bedside Cabinet</figcaption>
              </figure>
            </a>
          </div>
          
        </div>
     </section>

     <div style="background:#f1f1f1">
     <section class="container mt-3 pt-3 pb-3">
      <div class="row">
         <div class="col-12">
          <h5 class="mb-0">Other Office Essential <a href="/office-essential-furniture" class="btn btn-outline-dark" style="float:right;margin-top:13px">view all <i class="ci-arrow-right fs-base ms-2 me-n1"></i></a></h5>
          <p class="fs-sm mt-0">Categories</p>
        </div>
      </div>
        <div class="row g-1">
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/office-desk-accessories.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Office Furniture Accesories</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/flooring-accessories.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Flooring</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/accent-wall.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Wall Accent</figcaption>
              </figure>
            </a>
          </div>
           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/window-blinds-philippines.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Window Blinds</figcaption>
              </figure>
            </a>
          </div>
           
          
        </div>
     </section>
     </div>

     <section class="container mt-3 mb-5 pt-3">
        <div class="row">
           <div class="col-12">
          <h5 class="mb-0">Hardwood Furniture <a href="/office-hardwood-furniture" class="btn btn-outline-dark" style="float:right;margin-top:13px">view all <i class="ci-arrow-right fs-base ms-2 me-n1"></i></a></h5>
          <p class="fs-sm mt-0">Categories</p>
        </div>
      </div>
        <div class="row g-1">
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/wooden-chair-design.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Chairs</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/dining-table-set.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Dining Sets</figcaption>
              </figure>
            </a>
          </div>
          <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/wooden-center-table-design.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Center Table</figcaption>
              </figure>
            </a>
          </div>
           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/wooden-cabinet.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Cabinet</figcaption>
              </figure>
            </a>
          </div>
           
           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/bed-frame-design.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Bed</figcaption>
              </figure>
            </a>
          </div>
           
           <div class="col-md-3 col-lg-2 col-6">
            <a href="{{ route('shop', ['category' => 'Clerical chairs']) }}">
              <figure class="figure p-2" style="border:1px solid #e0e0e0">
                <img src="{{asset('assets/img/shop/home/categories/key-box.jpg')}}" class="figure-img rounded" alt="Image">
                <figcaption class="figure-caption text-center" style="font-size:13px;font-weight: bold;">Accessories & Accent</figcaption>
              </figure>
            </a>
          </div>
           
          
        </div>
     </section>

@endsection


@section('js-footer')

<script src="{{ asset('assets/vendor/choices.js/choices.min.js') }}"></script>  
<script src="{{ asset('assets/vendor/nouislider/nouislider.min.js') }}"></script>
 <script src="{{ asset('assets/vendor/list.js/list.min.js') }}"></script> 

@endsection