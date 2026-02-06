@extends('layouts.app2')


@section('content')

 <!-- Hero (Video popup) -->
      <section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-8">
        <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-0 mb-lg-0" style="max-width: 850px">
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4">What Clients are saying</h1>
          <h2 class="h1 mb-0">Our ultimate goal is the total satisfication and exceeding the expectations of our clients.</h2>
        </div>
      </section>


      <!-- Reviews -->
      <section class="pt-2 pt-sm-3 pt-md-4 pt-lg-5 pb-5 my-xxl-3">
        <div class="position-relative py-2 py-sm-3 py-md-4 py-lg-5">
          <div class="container position-relative z-2 py-5 my-xxl-3">

            <!-- Reviews grid -->
            <div class="row g-4">
              <div class="col-lg-4 d-flex flex-column flex-md-row flex-lg-column gap-4">

                <!-- Review -->
                <div class="card w-100 bg-transparent border-1 rounded-5 overflow-hidden p-xl-2">
                  <div class="card-body position-relative z-1 pb-1 pb-lg-2 pb-xl-3">
                    <div class="d-flex gap-1 text-warning mb-3">
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                    </div>
                    <p class="mb-0">We are very satisfied with the delivery of our new firniture in our office in our Paranque office. With Ms. Stepahnie’s good customer service and aftersales support, assistignus in a smooth transaction within our orders. We will rate this 5 star and definitely order again.</p>
                  </div>
                  <div class="card-footer position-relative z-1 d-flex align-items-center bg-transparent border-0 py-4">
                    <div class="ratio ratio-1x1 flex-shrink-0 bg-body-secondary rounded-circle overflow-hidden" style="width: 44px;border:1px solid #e0e0e0">
                      <img src="{{asset('assets/img/home/furniture/review/avatar1.png')}}" alt="Avatar">
                    </div>
                    <div class="fs-sm ps-2 ms-1">
                      <div class="fw-semibold text-dark-emphasis">Marvin Nercua</div>
                      <div>Hr/admin Officer - AGX Philippines</div>
                    </div>
                  </div>
                  <span class="position-absolute top-0 start-0 w-100 h-100 bg-white d-none-dark"></span>
                  <span class="position-absolute top-0 start-0 w-100 h-100 bg-white d-none d-block-dark" style="opacity: .08"></span>
                </div>

                <!-- Review -->
                <div class="card w-100 bg-transparent border-1 rounded-5 overflow-hidden p-xl-2">
                  <div class="card-body position-relative z-1 pb-1 pb-lg-2 pb-xl-3">
                    <div class="d-flex gap-1 text-warning mb-3">
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                    </div>
                   
                    <p class="mb-0">Jecams works professionally. They know what they are doing. They are particular with the details and flexible with 11-hour adjustments. Their pricing is competitive, and materials used are top-notch. Highly recommended to other companies looking for office furnishings and furniture. </p>
                  </div>
                  <div class="card-footer position-relative z-1 d-flex align-items-center bg-transparent border-0 py-4">
                    <div class="ratio ratio-1x1 flex-shrink-0 bg-body-secondary rounded-circle overflow-hidden" style="width: 44px;border:1px solid #e0e0e0">
                      <img src="{{asset('assets/img/home/furniture/review/avatar2.png')}}" alt="Avatar">
                    </div>
                    <div class="fs-sm ps-2 ms-1">
                      <div class="fw-semibold text-dark-emphasis">Jerson</div>
                      <div>Sunplus Software - Southern Asia</div>
                    </div>
                  </div>
                  <span class="position-absolute top-0 start-0 w-100 h-100 bg-white d-none-dark"></span>
                  <span class="position-absolute top-0 start-0 w-100 h-100 bg-white d-none d-block-dark" style="opacity: .08"></span>
                </div>
              </div>
              <div class="col-lg-4 d-flex flex-column flex-md-row flex-lg-column gap-4">

                <!-- Review -->
                <div class="card w-100 bg-transparent border-1 rounded-5 overflow-hidden p-xl-2">
                  <div class="card-body position-relative z-1 pb-1 pb-lg-2 pb-xl-3">
                    <div class="d-flex gap-1 text-warning mb-3">
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                    </div>
                    
                    <p class="mb-0">Dear Jecams, Rarely has a supplier given us such complete cooperation. We have always been able to rely on your flexibility and courteous service. Your staff(Ms. Almera Sison) has consistently made extra efforts to assist us in completing our projects on time.Your supporting work on the Doe project did not go unnoticed.</p>
                  </div>
                  <div class="card-footer position-relative z-1 d-flex align-items-center bg-transparent border-0 py-4">
                    <div class="ratio ratio-1x1 flex-shrink-0 bg-body-secondary rounded-circle overflow-hidden" style="width: 44px;border:1px solid #e0e0e0">
                      <img src="{{asset('assets/img/home/furniture/review/avatar3.png')}}" alt="Avatar">
                    </div>
                    <div class="fs-sm ps-2 ms-1">
                      <div class="fw-semibold text-dark-emphasis">Ms. Rona Mabag</div>
                      <div>Admin - Mars Laboratory</div>
                    </div>
                  </div>
                  <span class="position-absolute top-0 start-0 w-100 h-100 bg-white d-none-dark"></span>
                  <span class="position-absolute top-0 start-0 w-100 h-100 bg-white d-none d-block-dark" style="opacity: .08"></span>
                </div>

                <!-- Review -->
                <div class="card w-100 bg-transparent border-1 rounded-5 overflow-hidden p-xl-2">
                  <div class="card-body position-relative z-1 pb-1 pb-lg-2 pb-xl-3">
                    <div class="d-flex gap-1 text-warning mb-3">
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                    </div>
                   
                    <p class="mb-0">I am writing this email to express my gratitudeto Ms. Rechele of Jecams Inc. for making our transaction smooth and fast. They are also accomodating when it comes to revisions on designs and such. She was very patient, friendly and professional. Also, all the tables were delivered safe and compete. My over all experience with this company was great.</p>
                  </div>
                  <div class="card-footer position-relative z-1 d-flex align-items-center bg-transparent border-0 py-4">
                    <div class="ratio ratio-1x1 flex-shrink-0 bg-body-secondary rounded-circle overflow-hidden" style="width: 44px;border:1px solid #e0e0e0">
                       <img src="{{asset('assets/img/home/furniture/review/avatar4.png')}}" alt="Avatar">
                    </div>
                    <div class="fs-sm ps-2 ms-1">
                      <div class="fw-semibold text-dark-emphasis">Irish Garalde</div>
                      <div>Purchasing And Property Dept. - Philippine Christian University</div>
                    </div>
                  </div>
                  <span class="position-absolute top-0 start-0 w-100 h-100 bg-white d-none-dark"></span>
                  <span class="position-absolute top-0 start-0 w-100 h-100 bg-white d-none d-block-dark" style="opacity: .08"></span>
                </div>
              </div>
              <div class="col-lg-4 d-flex flex-column flex-md-row flex-lg-column gap-4">

                <!-- Review -->
                <div class="card w-100 bg-transparent border-1 rounded-5 overflow-hidden p-xl-2">
                  <div class="card-body position-relative z-1 pb-1 pb-lg-2 pb-xl-3">
                    <div class="d-flex gap-1 text-warning mb-3">
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                      <i class="ci-star-filled"></i>
                    </div>
                    
                    <p class="mb-0">JECAMS, Inc. has been supplying our office furniture and partitions for the past three years. Aside from giving us a reasonable costs, we are satisfied with how they deliver and install their products in our offices. They also provide us after-sales support in terms of office partition repairs and re-layout. Ms. Buneconsejo's role as our account handler/representative has been very helpful in providing for our needs and requirements. Overall, we would continue availing of JECAMS' products and services for our office and would gladly recommend them to other companies.</p>
                  </div>
                  <div class="card-footer position-relative z-1 d-flex align-items-center bg-transparent border-0 py-4">
                    <div class="ratio ratio-1x1 flex-shrink-0 bg-body-secondary rounded-circle overflow-hidden" style="width: 44px;border:1px solid #e0e0e0">
                      <img src="{{asset('assets/img/home/furniture/review/avatar5.jpg')}}" alt="Avatar">
                    </div>
                    <div class="fs-sm ps-2 ms-1">
                      <div class="fw-semibold text-dark-emphasis">Diwa Talisayon</div>
                      <div>Associate Architect - AMH Philippines, Inc.</div>
                    </div>
                  </div>
                  <span class="position-absolute top-0 start-0 w-100 h-100 bg-white d-none-dark"></span>
                  <span class="position-absolute top-0 start-0 w-100 h-100 bg-white d-none d-block-dark" style="opacity: .08"></span>
                </div>

              </div>
            </div>
          </div>

          <!-- Background color -->
          <!--
          <div class="position-absolute top-0 start-0 w-100 h-100 d-none-dark" style="background: linear-gradient(90deg, rgba(227,227,227,1) 0%, rgba(227,227,227,1) 100%); border-top-right-radius: 48px; border-top-left-radius: 48px"></div>
          <div class="position-absolute top-0 start-0 w-100 h-100 d-none d-block-dark" style="background: linear-gradient(119deg, #333126 0%, #372e2f 52.24%); border-top-right-radius: 48px; border-top-left-radius: 48px"></div>-->
        </div>
      </section>

@endsection