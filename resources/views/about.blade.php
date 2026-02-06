@extends('layouts.app2')


@section('content')

	 <!-- Hero slider -->
      <section class="position-relative">
        <div class="swiper position-absolute top-0 start-0 w-100 h-100" data-swiper="{
          &quot;effect&quot;: &quot;fade&quot;,
          &quot;loop&quot;: true,
          &quot;speed&quot;: 400,
          &quot;pagination&quot;: {
            &quot;el&quot;: &quot;.swiper-pagination&quot;,
            &quot;clickable&quot;: true
          },
          &quot;autoplay&quot;: {
            &quot;delay&quot;: 5500,
            &quot;disableOnInteraction&quot;: false
          }
        }" data-bs-theme="dark">
          <div class="swiper-wrapper">

            <!-- Slide -->
            <div class="swiper-slide" style="background-color: #6dafca">
              <div class="position-absolute d-flex align-items-center w-100 h-100 z-2">
                <div class="container mt-lg-n4">
                  <div class="row">
                    <div class="col-7 col-sm-12 col-md-7 col-lg-7">
                      <p class="fs-sm text-white mb-lg-4" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);"> <strong>ABOUT US</strong></p>
                      <h2 class="display-4 pb-2 pb-md-3 pb-lg-4" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">PCAB Accredited Contractor.</h2>
                      <a class="btn btn-lg btn-light rounded-pill" href="">Learn more</a>
                    </div>
                  </div>
                </div>
              </div>
              <img src="{{ asset('assets/img/about/header1.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rtl-flip" alt="Image">
            </div>

          </div>

          <!-- Slider pagination (Bullets) -->
          <div class="swiper-pagination pb-sm-2"></div>
        </div>
        <div class="d-md-none" style="height: 380px"></div>
        <div class="d-none d-md-block d-lg-none" style="height: 420px"></div>
        <div class="d-none d-lg-block d-xl-none" style="height: 500px"></div>
        <div class="d-none d-xl-block d-xxl-none" style="height: 560px"></div>
        <div class="d-none d-xxl-block" style="height: 624px"></div>
      </section>


        <!-- Values (Carousel of icon boxes) -->
      <section class="container-start pt-5">
        <div class="row align-items-center g-0 pt-2 pt-sm-3 pt-md-4 pt-lg-5">
          <div class="col-md-4 col-lg-3 pb-1 pb-md-0 pe-3 ps-md-0 mb-4 mb-md-0">
            <div class="d-flex flex-md-column align-items-end align-items-md-start">
              <div class="mb-md-5 me-3 me-md-0">
                <h2 class="text-body fs-sm fw-normal">Values</h2>
                <h3 class="h1 mb-0">Simple values to achieve goals</h3>
              </div>

              <!-- External slider prev/next buttons -->
              <div class="d-flex gap-2">
                <button type="button" id="prev-values" class="btn btn-icon btn-outline-secondary rounded-circle animate-slide-start me-1" aria-label="Prev">
                  <i class="ci-chevron-left fs-xl animate-target"></i>
                </button>
                <button type="button" id="next-values" class="btn btn-icon btn-outline-secondary rounded-circle animate-slide-end" aria-label="Next">
                  <i class="ci-chevron-right fs-xl animate-target"></i>
                </button>
              </div>
            </div>
          </div>

          <div class="col-md-8 col-lg-9">
            <div class="ps-md-4 ps-lg-5">
              <div class="swiper" data-swiper="{
                &quot;slidesPerView&quot;: &quot;auto&quot;,
                &quot;spaceBetween&quot;: 24,
                &quot;loop&quot;: true,
                &quot;navigation&quot;: {
                  &quot;prevEl&quot;: &quot;#prev-values&quot;,
                  &quot;nextEl&quot;: &quot;#next-values&quot;
                }
              }">
                <div class="swiper-wrapper">

                  <!-- Item -->
                  <div class="swiper-slide w-auto h-auto">
                    <div class="card h-100 rounded-4 px-3" style="max-width: 306px">
                      <div class="card-body py-5 px-3">
                        <div class="h4 h5 d-flex align-items-center">
                          <i class="ci-user-plus fs-4 me-3"></i>
                          Innovative
                        </div>
                        <p class="mb-0">Pursuing new creative ideas that have the potential to improve the designs in office furniture world.</p>
                      </div>
                    </div>
                  </div>

                  <!-- Item -->
                  <div class="swiper-slide w-auto h-auto">
                    <div class="card h-100 rounded-4 px-3" style="max-width: 306px">
                      <div class="card-body py-5 px-3">
                        <div class="h4 h5 d-flex align-items-center">
                          <i class="ci-shopping-bag fs-4 me-3"></i>
                          Committed
                        </div>
                        <p class="mb-0">Committing to good product service, after sales and other initiatives that impact lives within and outside the organization.</p>
                      </div>
                    </div>
                  </div>

                  <!-- Item -->
                  <div class="swiper-slide w-auto h-auto">
                    <div class="card h-100 rounded-4 px-3" style="max-width: 306px">
                      <div class="card-body py-5 px-3">
                        <div class="h4 h5 d-flex align-items-center">
                          <i class="ci-trending-up fs-4 me-3"></i>
                          Accountable
                        </div>
                        <p class="mb-0">Acknowledging and assuming responsibility for actions, products, decisions and policies. It can be applied to individual accountability within and outside the organization.</p>
                      </div>
                    </div>
                  </div>

                  <!-- Item -->
                  <div class="swiper-slide w-auto h-auto">
                    <div class="card h-100 rounded-4 px-3" style="max-width: 306px">
                      <div class="card-body py-5 px-3">
                        <div class="h4 h5 d-flex align-items-center">
                          <i class="ci-rocket fs-4 me-3"></i>
                          Valuing Client
                        </div>
                        <p class="mb-0">Value your clients and they will value you, we take good care of our clients and we value the partnerships that we have every time we associate.</p>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      </section>


      <!-- Principles -->
      <section class="container py-5 my-2 my-sm-3 mb-md-2 mt-lg-4 my-xl-5">
        <div class="row pt-2 pt-sm-3 pt-md-4 pt-lg-5">
          <div class="col-md-5 col-lg-6 pb-1 pb-sm-2 pb-md-0 mb-4 mb-md-0">
            <div class="ratio ratio-1x1">
              <img src="{{asset('assets/img/about/principle.jpg')}}" class="rounded-5" alt="Image">
            </div>
          </div>
          <div class="col-md-7 col-lg-6 pt-md-3 pt-xl-4 pt-xxl-5">
            <div class="ps-md-3 ps-lg-4 ps-xl-5 ms-xxl-4">
              <h2 class="text-body fs-sm fw-normal">Principles</h2>
              <h3 class="h1 pb-1 pb-sm-2 pb-lg-3">Who we are</h3>
              <p class="pb-xl-3">Jecams Inc. is a producer and manufacturer of office furniture systems, chairs, tables and other office furnishings. With our recent accreditation of PCAB , our company is offering office fit out and turnkey projects, numerous projects have been completed. Offering a complete solution to office productivity and creating an efficient environment. We believe in a good design workplace can elevate morale and improve productivity of people and promote the image of the company. A handful of satisfied clients attest our dedication to work and passion to serve our clients better.</p>

              <p>In our effort to serve you better and deliver quality items and materials, we strive for continuous improvement of our products, services and our people.</p>

              <!-- Accordion -->
              <div class="accordion accordion-alt-icon" id="principles">

                <!-- Item (expanded) -->
                <div class="accordion-item">
                  <h3 class="accordion-header" id="headingFocus">
                    <button type="button" class="accordion-button animate-underline collapsed" data-bs-toggle="collapse" data-bs-target="#focus" aria-expanded="false" aria-controls="focus">
                      <span class="animate-target me-2">Our Mission</span>
                    </button>
                  </h3>
                  <div class="accordion-collapse collapse" id="focus" aria-labelledby="headingFocus" data-bs-parent="#principles">
                    <div class="accordion-body">To provide the best and the widest office furniture solutions and reliable after-sales support service commitment resulting to total customer satisfaction.</div>
                  </div>
                </div>

                <!-- Item -->
                <div class="accordion-item">
                  <h3 class="accordion-header" id="headingReputation">
                    <button type="button" class="accordion-button animate-underline collapsed" data-bs-toggle="collapse" data-bs-target="#reputation" aria-expanded="false" aria-controls="reputation">
                      <span class="animate-target me-2">Our Vision</span>
                    </button>
                  </h3>
                  <div class="accordion-collapse collapse" id="reputation" aria-labelledby="headingReputation" data-bs-parent="#principles">
                    <div class="accordion-body">To be recognized as the country's premier furniture system solution and quality product provider with the best customer support in fast lead-time</div>
                  </div>
                </div>

                
              </div>
            </div>
          </div>
        </div>
      </section>


      <!-- Features -->
      <section class="bg-dark py-5 mt-n2 mt-sm-0" data-bs-theme="dark" >
        <div class="container pt-1 pt-sm-2 pt-md-3 pb-md-2 pt-lg-4 pb-lg-3 pb-xl-4 pt-xl-5 pb-xxl-5 mt-xxl-3">
          <div class="row">
            <div class="col-lg-3 d-flex flex-column flex-sm-row flex-lg-column align-items-center align-items-lg-start pb-3 mb-3 mb-md-4">
              <h2 class="h1 text-center text-sm-start mb-sm-0 mb-lg-5 me-sm-4 me-lg-0">We Design</h2>
              <a class="btn btn-lg btn-outline-light rounded-pill ms-sm-auto ms-lg-0" href="">View catalog</a>
            </div>
            <div class="col-lg-9">
              <div class="overflow-auto" data-simplebar="">
                <div class="d-flex gap-4">
                  <div class="w-100" style="min-width: 230px">
                    <img src="{{asset('assets/img/about/feature01-a.jpg')}}" class="d-block rounded-4 mb-4" alt="Image">
                    <h3 class="h5 pb-1 mb-2">For Success</h3>
                    <p class="text-body fs-sm mb-4">Invest in interior design that’s right for your business if you want to feel and perform better at work. Few things can have an amazing effect on people’s temperament and productivity level and it could be caused by the design of your workplace. People will be more efficient in their job because of having an excellent workplace and organized working area that will inspire them to do their task on time.</p>
                  </div>
                  <div class="w-100" style="min-width: 230px">
                    <img src="{{asset('assets/img/about/feature02-a.jpg')}}" class="d-block rounded-4 mb-4" alt="Image">
                    <h3 class="h5 pb-1 mb-2">For Innovation and Development</h3>
                    <p class="text-body fs-sm mb-4">Every organization needs to embrace changes. We have to constantly innovate and develop our products to succeed. We innovate to produce useful products and we develop to make things better, faster and economical. We also strive hard to implement and execute policies that enhance the quality of service within our organization.</p>
                  </div>
                  <div class="w-100" style="min-width: 230px">
                    <img src="{{asset('assets/img/about/feature03-a.jpg')}}" class="d-block rounded-4 mb-4" alt="Image">
                    <h3 class="h5 pb-1 mb-2">For Quality</h3>
                    <p class="text-body fs-sm mb-4">Employees always strive to produce excellent work that pushes the company upward. They embrace their responsibilities, enjoy the process of solving problems, and provide effective solutions and added value to our customers.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>



      <section class="container py-5 mt-2 mb-1 my-sm-3 my-md-4 my-lg-5">
        <div class="d-flex align-items-end justify-content-between pb-3 mb-1 mb-md-3">
          <div class="me-4">
            <h2 class="text-body fs-sm fw-normal"></h2>
            <h3 class="h1 mb-0">Products and Services</h3>
            <p> Our products and services ranges from custom design, production, delivery and installation, implementation and construction.</p>
          </div>

          <!-- External slider prev/next buttons -->
          <div class="d-flex justify-content-center justify-content-md-start gap-2">
            <button type="button" id="prev-positions" class="btn btn-icon btn-outline-secondary rounded-circle animate-slide-start me-1" aria-label="Prev">
              <i class="ci-chevron-left fs-xl animate-target"></i>
            </button>
            <button type="button" id="next-positions" class="btn btn-icon btn-outline-secondary rounded-circle animate-slide-end" aria-label="Next">
              <i class="ci-chevron-right fs-xl animate-target"></i>
            </button>
          </div>
        </div>

        <!-- Slider -->
        <div class="swiper" data-swiper="{
          &quot;slidesPerView&quot;: 1,
          &quot;spaceBetween&quot;: 24,
          &quot;loop&quot;: true,
          &quot;navigation&quot;: {
            &quot;prevEl&quot;: &quot;#prev-positions&quot;,
            &quot;nextEl&quot;: &quot;#next-positions&quot;
          },
          &quot;breakpoints&quot;: {
            &quot;500&quot;: {
              &quot;slidesPerView&quot;: 2
            },
            &quot;800&quot;: {
              &quot;slidesPerView&quot;: 3
            },
            &quot;1080&quot;: {
              &quot;slidesPerView&quot;: 3
            }
          }
        }">
          <div class="swiper-wrapper py-2">	

          	 <!-- Category -->
            <div class="swiper-slide h-auto">
              <div class="position-relative d-flex justify-content-between align-items-center h-100  bg-success-subtle  rounded-5 overflow-hidden ps-2 ps-xl-3">
                <div class="d-flex flex-column pt-4 px-3 pb-3">
                  <p class="fs-xs pb-2 mb-1">124 products</p>
                  <h2 class="h5 mb-2 mb-xxl-3">Office Chairs</h2>
                  <div class="nav">
                    <a class="nav-link animate-underline stretched-link text-body-emphasis text-nowrap px-0" href="">
                      <span class="animate-target">Shop now</span>
                      <i class="ci-chevron-right fs-base ms-1"></i>
                    </a>
                  </div>
                </div>
                <div class="ratio w-100 align-self-end rtl-flip" style="max-width: 216px; --cz-aspect-ratio: calc(240 / 216 * 100%)">
                  <img src="{{asset('assets/img/about/chair1.png')}}" alt="Image">
                </div>
              </div>
            </div>

            <!-- Category -->
            <div class="swiper-slide h-auto">
              <div class="position-relative d-flex justify-content-between align-items-center h-100  bg-success-subtle  rounded-5 overflow-hidden ps-2 ps-xl-3">
                <div class="d-flex flex-column pt-4 px-3 pb-3">
                  <p class="fs-xs pb-2 mb-1">124 products</p>
                  <h2 class="h5 mb-2 mb-xxl-3">Office Partition System</h2>
                  <div class="nav">
                    <a class="nav-link animate-underline stretched-link text-body-emphasis text-nowrap px-0" href="">
                      <span class="animate-target">Shop now</span>
                      <i class="ci-chevron-right fs-base ms-1"></i>
                    </a>
                  </div>
                </div>
                <div class="ratio w-100 align-self-end rtl-flip" style="max-width: 216px; --cz-aspect-ratio: calc(240 / 216 * 100%)">
                   <img src="{{asset('assets/img/about/partition.png')}}" alt="Image">
                </div>
              </div>
            </div>

            <!-- Category -->
            <div class="swiper-slide h-auto">
              <div class="position-relative d-flex justify-content-between align-items-center h-100  bg-success-subtle  rounded-5 overflow-hidden ps-2 ps-xl-3">
                <div class="d-flex flex-column pt-4 px-3 pb-3">
                  <p class="fs-xs pb-2 mb-1">124 products</p>
                  <h2 class="h5 mb-2 mb-xxl-3">Office Tables</h2>
                  <div class="nav">
                    <a class="nav-link animate-underline stretched-link text-body-emphasis text-nowrap px-0" href="">
                      <span class="animate-target">Shop now</span>
                      <i class="ci-chevron-right fs-base ms-1"></i>
                    </a>
                  </div>
                </div>
                <div class="ratio w-100 align-self-end rtl-flip" style="max-width: 216px; --cz-aspect-ratio: calc(240 / 216 * 100%)">
                  <img src="{{asset('assets/img/about/table1.png')}}" alt="Image">
                </div>
              </div>
            </div>
           	
           	 <!-- Category -->
            <div class="swiper-slide h-auto">
              <div class="position-relative d-flex justify-content-between align-items-center h-100  bg-success-subtle  rounded-5 overflow-hidden ps-2 ps-xl-3">
                <div class="d-flex flex-column pt-4 px-3 pb-3">
                  <p class="fs-xs pb-2 mb-1">124 products</p>
                  <h2 class="h5 mb-2 mb-xxl-3">Filing / Storage Cabinet</h2>
                  <div class="nav">
                    <a class="nav-link animate-underline stretched-link text-body-emphasis text-nowrap px-0" href="">
                      <span class="animate-target">Shop now</span>
                      <i class="ci-chevron-right fs-base ms-1"></i>
                    </a>
                  </div>
                </div>
                <div class="ratio w-100 align-self-end rtl-flip" style="max-width: 216px; --cz-aspect-ratio: calc(240 / 216 * 100%)">
                  <img src="{{asset('assets/img/about/cabinet1.png')}}" alt="Image">
                </div>
              </div>
            </div>
             <!-- Category -->
            <div class="swiper-slide h-auto">
              <div class="position-relative d-flex justify-content-between align-items-center h-100  bg-success-subtle  rounded-5 overflow-hidden ps-2 ps-xl-3">
                <div class="d-flex flex-column pt-4 px-3 pb-3">
                  <p class="fs-xs pb-2 mb-1">124 products</p>
                  <h2 class="h5 mb-2 mb-xxl-3">Other Office Essential</h2>
                  <div class="nav">
                    <a class="nav-link animate-underline stretched-link text-body-emphasis text-nowrap px-0" href="">
                      <span class="animate-target">Shop now</span>
                      <i class="ci-chevron-right fs-base ms-1"></i>
                    </a>
                  </div>
                </div>
                <div class="ratio w-100 align-self-end rtl-flip" style="max-width: 216px; --cz-aspect-ratio: calc(240 / 216 * 100%)">
                  <img src="{{asset('assets/img/about/other1.png')}}" alt="Image">
                </div>
              </div>
            </div>
             <!-- Category -->
            <div class="swiper-slide h-auto">
              <div class="position-relative d-flex justify-content-between align-items-center h-100  bg-success-subtle  rounded-5 overflow-hidden ps-2 ps-xl-3">
                <div class="d-flex flex-column pt-4 px-3 pb-3">
                  <p class="fs-xs pb-2 mb-1">124 products</p>
                  <h2 class="h5 mb-2 mb-xxl-3">Hardwood Furniture</h2>
                  <div class="nav">
                    <a class="nav-link animate-underline stretched-link text-body-emphasis text-nowrap px-0" href="">
                      <span class="animate-target">Shop now</span>
                      <i class="ci-chevron-right fs-base ms-1"></i>
                    </a>
                  </div>
                </div>
                <div class="ratio w-100 align-self-end rtl-flip" style="max-width: 216px; --cz-aspect-ratio: calc(240 / 216 * 100%)">
                  <img src="{{asset('assets/img/about/hardwood1.png')}}" alt="Image">
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <br>
      <br>


@endsection