@extends('layouts.app2')


@section('css')
 <link rel="stylesheet" href="{{ asset('assets/vendor/choices.js/choices.min.css') }}">
@endsection

@section('content')

 <!-- Page title -->
     <section class="position-relative bg-body-tertiary py-4">
        <img src="{{asset('assets/img/contact-us2.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rtl-flip" alt="Background image">
        <div class="container position-relative z-2 py-4 py-md-5 my-lg-3 my-xl-4 my-xxl-5">
          <div class="row pt-lg-2 pb-2 pb-sm-3 pb-lg-4">
            <div class="col-10 col-md-8 col-lg-4 pt-5 pb-5">
              <div >
              
                <h1 class="text-white mb-0 display-4 " style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Contact us</h1>
                <p class=" text-white mb-0" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Feel free to contact us and we will be happy to help you!</p>
           
          </div>
            </div>
          </div>
        </div>
      </section>


      <!-- Contact details -->
      <section class="container pt-5 mt-2 mt-sm-3 mt-lg-4 mt-xl-5 mb-n3">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 pt-lg-2 pt-xl-0">

          <!-- Location -->
          <div class="col">
            <div class="d-flex align-items-center">
              <i class="ci-map-pin fs-lg text-dark-emphasis"></i>
              <h3 class="h6 ps-2 ms-1 mb-0">Main Office</h3>
            </div>
            <hr class="text-dark-emphasis opacity-50 my-3 my-md-4">
            <ul class="list-unstyled">
              <li>3 Queen St. Forest Hills, Bgy. Gulod</li>
              <li>Novaliches, Quezon City 1117</li>
            </ul>
          </div>

          <!-- Phones -->
          <div class="col">
            <div class="d-flex align-items-center">
              <i class="ci-phone-outgoing fs-lg text-dark-emphasis"></i>
              <h3 class="h6 ps-2 ms-1 mb-0">Call us directly</h3>
            </div>
            <hr class="text-dark-emphasis opacity-50 my-3 my-md-4">
            <ul class="list-unstyled">
              <li>(02) 8281 5618</li>
              <li>(02) 8293 2286</li>
            </ul>
          </div>

          <!-- Emails -->
          <div class="col">
            <div class="d-flex align-items-center">
              <i class="ci-mail fs-lg text-dark-emphasis"></i>
              <h3 class="h6 ps-2 ms-1 mb-0">Send a message</h3>
            </div>
            <hr class="text-dark-emphasis opacity-50 my-3 my-md-4">
            <ul class="list-unstyled">
              <li>Customers: jecamsinc@gmail.com</li>
              
            </ul>
          </div>

          <!-- Working hours -->
          <div class="col">
            <div class="d-flex align-items-center">
              <i class="ci-clock fs-lg text-dark-emphasis"></i>
              <h3 class="h6 ps-2 ms-1 mb-0">Working hours</h3>
            </div>
            <hr class="text-dark-emphasis opacity-50 my-3 my-md-4">
            <ul class="list-unstyled">
              <li>Mon - Sat  08:00 AM - 05:00 PM</li>
            </ul>
          </div>
        </div>
      </section>

       <div class="container py-5 mb-2 mb-sm-3 mb-md-4 mb-lg-5 mt-lg-3 mt-xl-4">
       <!-- Form + Image -->
        <section class="row row-cols-1 row-cols-md-2 g-0 overflow-hidden rounded-5">

          <!-- Contact form -->
          <div class="col bg-body-tertiary py-5 px-4 px-xl-5">
            <form class="needs-validation py-md-2 px-md-1 px-lg-3 mx-lg-3" novalidate="">
              <div class="position-relative mb-4">
                <label for="name" class="form-label">Name *</label>
                <input type="text" class="form-control form-control-lg rounded-pill" id="name" required="">
                <div class="invalid-tooltip bg-transparent z-0 py-0 ps-3">Enter your name!</div>
              </div>
              <div class="position-relative mb-4">
                <label for="email" class="form-label">Email *</label>
                <input type="email" class="form-control form-control-lg rounded-pill" id="email" required="">
                <div class="invalid-tooltip bg-transparent z-0 py-0 ps-3">Enter your email address!</div>
              </div>
              <div class="position-relative mb-4">
                <label class="form-label">Subject *</label>
                <select class="form-select form-select-lg rounded-pill" data-select="{
                  &quot;classNames&quot;: {
                    &quot;containerInner&quot;: [&quot;form-select&quot;, &quot;form-select-lg&quot;, &quot;rounded-pill&quot;]
                  }
                }" required="">
                  <option value="">Select subject</option>
                  <option value="General inquiry">General inquiry</option>
                  <option value="Order status">Order status</option>
                  <option value="Product information">Product information</option>
                  <option value="Website feedback">Website feedback</option>
                  <option value="Website feedback">Otheres</option>
                </select>
                <div class="invalid-tooltip bg-transparent z-0 py-0 ps-3">Select the subject of your message!</div>
              </div>
              <div class="position-relative mb-4">
                <label for="message" class="form-label">Message *</label>
                <textarea class="form-control form-control-lg rounded-6" id="message" rows="5" required=""></textarea>
                <div class="invalid-tooltip bg-transparent z-0 py-0 ps-3">Write your message!</div>
              </div>
              <div class="pt-2">
                <button type="submit" class="btn btn-lg btn-dark rounded-pill">Send message</button>
              </div>
            </form>
          </div>

          <!-- directorry -->
          <div class="col position-relative  p-5">
          	<h3 class="mt-0">Contact Directory</h3>
           <!-- Accordion example with icons -->
			<div class="accordion" id="accordionExample">

			  <!-- Item (expanded) -->
			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingOne">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
			        <i class="ci-viber fs-lg pe-1 me-2"></i>
			        <span class="animate-target me-2">Viber Account Number</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="collapseOne" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
			      <div class="accordion-body">
			      	<div class="row">
			      	 <div class="col-6">
						<div class="list-group list-group-borderless">
						  <button type="button" class="list-group-item list-group-item-action">0926.560.2073</button>
						  <button type="button" class="list-group-item list-group-item-action">0977.443.5939</button>
						  <button type="button" class="list-group-item list-group-item-action">0977.366.7819</button>
						  <button type="button" class="list-group-item list-group-item-action">0906.519.1816</button>
						  <button type="button" class="list-group-item list-group-item-action">0970.787.0291</button>
						  <button type="button" class="list-group-item list-group-item-action">0963.721.9303</button>

						</div>
					</div>
					<div class="col-6">
						<div class="list-group list-group-borderless">
						  <button type="button" class="list-group-item list-group-item-action">0916.531.6693</button>
						  <button type="button" class="list-group-item list-group-item-action">0926.651.5271</button>
						  <button type="button" class="list-group-item list-group-item-action">0926.651.5271</button>
						  <button type="button" class="list-group-item list-group-item-action">0977.255.4229</button>
						  <button type="button" class="list-group-item list-group-item-action">009534888274</button>
						  <button type="button" class="list-group-item list-group-item-action">0905.390.6120</button>

						</div>
					</div>

					</div>
			      </div>
			    </div>
			  </div>

			  <!-- Item -->
			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline collapsed" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
			        <i class="ci-smartphone-2 fs-lg pe-1 me-2"></i>
			        <span class="animate-target me-2">Mobile Numbers</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse" id="collapseTwo" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">
			      	<div class="row">
			      	 <div class="col-6">
						<div class="list-group list-group-borderless">
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9637219303</button>
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9265602073</button>
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9065191816</button>
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9266515271</button>
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9078225769</button>
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9707870291</button>

						</div>
					</div>
					<div class="col-6">
						<div class="list-group list-group-borderless">
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9757940231</button>
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9668894886</button>
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9381517702</button>
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9772554229</button>
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9534888274</button>
						  <button type="button" class="list-group-item list-group-item-action">+(63) 9053906120</button>

						</div>
					</div>

					</div>
			      </div>
			    </div>
			  </div>

			</div>
          </div>
        </section>

    </div>

       <!-- Support / Help center -->
      <section class="container py-5 my-2 my-sm-3 my-lg-4 my-xl-5">
        <div class="d-sm-flex align-items-center justify-content-between py-xxl-3">
          <div class="mb-4 mb-sm-0 me-sm-4">
            <h2 class="h3">Looking for support?</h2>
            <p class="mb-0">We might already have what you're looking for. See our FAQs or head to our dedicated Help Center.</p>
          </div>
          <a class="btn btn-lg btn-outline-dark" href="#!">Help center</a>
        </div>
      </section>

       <!-- Map -->
      <section class="position-relative bg-body-tertiary">
        <a class="position-absolute top-50 start-50 translate-middle z-2 mt-lg-n4" href="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7717.881247084604!2d121.04261!3d14.715949!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b0fae8349795%3A0xf15b73d95049b53a!2sJecams%20Inc.!5e0!3m2!1sen!2sph!4v1741399576260!5m2!1sen!2sph" style="width: 50px" data-bs-toggle="popover" data-bs-placement="top" data-bs-trigger="hover" data-bs-content="Click to view the map" data-glightbox="width: 100vw; height: 100vh;" data-gallery="map" aria-label="Toggle map">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 42.5 54.6"><path d="M42.5 19.2C42.5 8.1 33.2-.7 22 0 12.4.7 4.7 8.5 4.2 18c-.2 2.7.3 5.3 1.1 7.7h0s3.4 10.4 17.4 25c.4.4 1 .4 1.4 0 13.6-13.3 17.4-25 17.4-25h0c.6-2 1-4.2 1-6.5z" fill="#ffffff"></path><g fill="#222934"><path d="M20.4 31.8c-4.5 0-8.1-3.6-8.1-8.1s3.6-8.1 8.1-8.1 8.1 3.6 8.1 8.1-3.7 8.1-8.1 8.1zm0-14.2a6.06 6.06 0 0 0-6.1 6.1 6.06 6.06 0 0 0 6.1 6.1c3.3 0 6.1-2.7 6.1-6.1s-2.8-6.1-6.1-6.1z"></path><circle cx="20.4" cy="23.7" r="3"></circle><path d="M20.4 54.5c-.6 0-1.1-.2-1.4-.6C5 39.3 1.5 29 1.4 28.5a21.92 21.92 0 0 1-1.2-8c.6-10.1 8.6-18.3 18.7-19C24.6 1.1 30 3 34.1 6.9c4.1 3.8 6.4 9.2 6.4 14.8 0 2.4-.4 4.7-1.2 6.9-.1.5-4 12-17.6 25.3-.3.4-.8.6-1.3.6zm-17-26.2c.8 2 4.9 11.6 17 24.2 13.2-13 17-24.5 17.1-24.6.7-2 1.1-4.1 1.1-6.3 0-5-2.1-9.9-5.8-13.3-3.7-3.5-8.6-5.2-13.7-4.8-9.1.6-16.4 8-16.9 17.1-.1 2.5.2 5 1.1 7.3l.1.4z"></path></g></svg>
        </a>
        <img src="{{asset('assets/img/map.jpg')}}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="Map">
        <div class="d-none d-xxl-block" style="height: 600px"></div>
        <div class="d-none d-xl-block d-xxl-none" style="height: 500px"></div>
        <div class="d-none d-lg-block d-xl-none" style="height: 420px"></div>
        <div class="d-none d-md-block d-lg-none" style="height: 350px"></div>
        <div class="d-md-none" style="height: 300px"></div>
        <span class="position-absolute top-0 start-0 z-1 w-100 h-100 bg-body opacity-25"></span>
      </section>


       <!-- FAQ accordion -->
      <section class="container pt-5 mt-2 mt-sm-3 mt-lg-4 mt-xl-5">
        <h2 class="text-center pt-xxl-3 pb-lg-2 pb-xl-3">Popular questions</h2>
        <div class="row justify-content-center">
          <div class="col-md-10 col-lg-9 col-xl-8">

            <!-- Accordion -->
            <div class="accordion accordion-alt-icon" id="faq">

              <!-- Question -->
              <div class="accordion-item">
                <h3 class="accordion-header" id="faqHeading-1">
                  <button type="button" class="accordion-button hover-effect-underline collapsed" data-bs-toggle="collapse" data-bs-target="#faqCollapse-1" aria-expanded="false" aria-controls="faqCollapse-1">
                    <span class="me-2">How much do you charge for delivery?</span>
                  </button>
                </h3>
                <div class="accordion-collapse collapse" id="faqCollapse-1" aria-labelledby="faqHeading-1" data-bs-parent="#faq">
                  <div class="accordion-body">If it’s within Metro Manila, delivery is free of charge but if it’s in provincial areas, a forwarder suggested and chosen by the client shall make the actual delivery. Therefore, it’s up to the forwarder how much it will charge the client. The responsibility over the items will be then transferred to the forwarder.</div>
                </div>
              </div>

              <!-- Question -->
              <div class="accordion-item">
                <h3 class="accordion-header" id="faqHeading-2">
                  <button type="button" class="accordion-button hover-effect-underline collapsed" data-bs-toggle="collapse" data-bs-target="#faqCollapse-2" aria-expanded="false" aria-controls="faqCollapse-2">
                    <span class="me-2">Can workstations be installed by our own technical team?</span>
                  </button>
                </h3>
                <div class="accordion-collapse collapse" id="faqCollapse-2" aria-labelledby="faqHeading-2" data-bs-parent="#faq">
                  <div class="accordion-body">Yes, although any damages incurred during installation caused by service agents other than that of Jecams are not included in the warranty.</div>
                </div>
              </div>

              <!-- Question -->
              <div class="accordion-item">
                <h3 class="accordion-header" id="faqHeading-3">
                  <button type="button" class="accordion-button hover-effect-underline collapsed" data-bs-toggle="collapse" data-bs-target="#faqCollapse-3" aria-expanded="false" aria-controls="faqCollapse-3">
                    <span class="me-2">Do you provide discounts?</span>
                  </button>
                </h3>
                <div class="accordion-collapse collapse" id="faqCollapse-3" aria-labelledby="faqHeading-3" data-bs-parent="#faq">
                  <div class="accordion-body">Standard discounts apply except for bulk orders.</div>
                </div>
              </div>

              <!-- Question -->
              <div class="accordion-item">
                <h3 class="accordion-header" id="faqHeading-4">
                  <button type="button" class="accordion-button hover-effect-underline collapsed" data-bs-toggle="collapse" data-bs-target="#faqCollapse-4" aria-expanded="false" aria-controls="faqCollapse-4">
                    <span class="me-2">How long has Jecams Inc. been in the industry?</span>
                  </button>
                </h3>
                <div class="accordion-collapse collapse" id="faqCollapse-4" aria-labelledby="faqHeading-4" data-bs-parent="#faq">
                  <div class="accordion-body">We started in 2011 as Jecams Enterprises. Then the company incorporated in 2016 and formally became Jecams Inc.</div>
                </div>
              </div>

              <!-- Question -->
              <div class="accordion-item">
                <h3 class="accordion-header" id="faqHeading-5">
                  <button type="button" class="accordion-button hover-effect-underline collapsed" data-bs-toggle="collapse" data-bs-target="#faqCollapse-5" aria-expanded="false" aria-controls="faqCollapse-5">
                    <span class="me-2">What are the services included in your fit out solution?</span>
                  </button>
                </h3>
                <div class="accordion-collapse collapse" id="faqCollapse-5" aria-labelledby="faqHeading-5" data-bs-parent="#faq">
                  <div class="accordion-body">We carry out a total solution for office fit out --- space planning, floor layout, 3D rendering, implementation and construction, commissioning and testing. This includes architectural, electrical, civil, structured cabling, plumbing, fire protection, mechanical, air conditioning system installation, custom furniture and workstation systems, and other related services.</div>
                </div>
              </div>

              <!-- Question -->
              <div class="accordion-item">
                <h3 class="accordion-header" id="faqHeading-6">
                  <button type="button" class="accordion-button hover-effect-underline collapsed" data-bs-toggle="collapse" data-bs-target="#faqCollapse-6" aria-expanded="false" aria-controls="faqCollapse-6">
                    <span class="me-2">What are the payment options that you have?</span>
                  </button>
                </h3>
                <div class="accordion-collapse collapse" id="faqCollapse-6" aria-labelledby="faqHeading-6" data-bs-parent="#faq">
                  <div class="accordion-body">You can pay through cash, check, bank deposit and online bank transfer.</div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </section>
      <br>
      <br>


@endsection


@section('js-footer')

 <!-- Vendor scripts -->
    <script src="{{ asset('assets/vendor/choices.js/choices.min.js') }}"></script>

@endsection