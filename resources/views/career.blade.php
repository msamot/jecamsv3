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
                      <p class="fs-sm text-white mb-1" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);"> <strong>CAREERS</strong></p>
                      <h2 class="display-5 mb-0" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">It's more fun at Jecams Inc.</h2>
                      <p class="text-white mt-0"  style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Apply now and work with us.</p>
                    </div>
                  </div>
                </div>
              </div>
              <img src="{{ asset('assets/img/career/1.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rtl-flip" alt="Image">
            </div>

             <!-- Slide -->
            <div class="swiper-slide" style="background-color: #6dafca">
              <div class="position-absolute d-flex align-items-center w-100 h-100 z-2">
                <div class="container mt-lg-n4">
                  <div class="row">
                    <div class="col-7 col-sm-12 col-md-7 col-lg-7">
                      <p class="fs-sm text-white mb-1" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);"> <strong>CAREERS</strong></p>
                      <h2 class="display-5 mb-0" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">It's more fun at Jecams Inc.</h2>
                      <p class="text-white mt-0"  style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Apply now and work with us.</p>
                    </div>
                  </div>
                </div>
              </div>
              <img src="{{ asset('assets/img/career/2.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rtl-flip" alt="Image">
            </div>

              <!-- Slide -->
            <div class="swiper-slide" style="background-color: #6dafca">
              <div class="position-absolute d-flex align-items-center w-100 h-100 z-2">
                <div class="container mt-lg-n4">
                  <div class="row">
                    <div class="col-7 col-sm-12 col-md-7 col-lg-7">
                      <p class="fs-sm text-white mb-1" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);"> <strong>CAREERS</strong></p>
                      <h2 class="display-5 mb-0" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">It's more fun at Jecams Inc.</h2>
                      <p class="text-white mt-0"  style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Apply now and work with us.</p>
                    </div>
                  </div>
                </div>
              </div>
              <img src="{{ asset('assets/img/career/4.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rtl-flip" alt="Image">
            </div>

          </div>

          <!-- Slider pagination (Bullets) -->
          <div class="swiper-pagination pb-sm-2"></div>
        </div>
        <div class="d-md-none" style="height: 380px"></div>
        <div class="d-none d-md-block d-lg-none" style="height: 420px"></div>
        <div class="d-none d-lg-block d-xl-none" style="height: 500px"></div>
        <div class="d-none d-xl-block d-xxl-none" style="height: 460px"></div>
        <div class="d-none d-xxl-block" style="height: 624px"></div>
      </section>



	<!-- Breadcrumb -->
      <nav class="container pt-3 my-3 my-md-4" aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Careers</li>
        </ol>
      </nav>

      <!-- Posts list + Sidebar -->
      <section class="container pb-5 mb-2 mb-md-3 mb-lg-4 mb-xl-5 mt-5">
        <div class="row">

          <!-- Posts list -->
          <div class="col-lg-9">
            <div class="d-flex flex-column gap-4 mt-n3">
            	<div class="p-5 pt-2 mb-sm-3" style="background: #e0e0e0;">
            		<center>
            			<img src="{{ asset('assets/img/career/no-job-icon.png') }}" style="width:250px">
            			<h1 class="display-7">No Job Vacancy Available </h1>
            			<p class="fs-sm">Thank you for your interest in joining our team. At this time, we do not have any job vacancies available. However, we encourage you to check back periodically for future opportunities. If you would like, you may submit your resume for our records, and we will reach out if a suitable position opens up. We appreciate your understanding and interest in our company.</p>
            		</center>
            	</div>
            </div>
          </div>

          <div class="col-lg-3">
          	<h4 class="h6 mb-4">Jecams Inc.</h4>
                <div class="d-flex flex-wrap gap-3">
                  <p class="mb-1">Our company is now serving small, medium and even large companies and organizations. Our long list of satisfied clients attest our dedication and expertise to our work.</p>
                  <a href="/about-us" class="fs-sm">Read more about Jecams Inc. </a>
                </div>

                <h4 class="h6 pt-5 mb-0">How to apply.</h4>
                <div class="d-flex flex-wrap gap-3">
                  <p class="mb-1">Send us your resume at hrjecamsinc@gmail.com</p>
                  <a href="/contact-us" class="fs-sm">Visit our contact page for more information.  </a>
                </div>
               
          </div>


        </div>
      </section>

@endsection