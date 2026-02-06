@extends('layouts.app2')


@section('content')
	
 <!-- Hero (Video popup) -->
      <section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-5">
        <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-4 mb-lg-5" style="max-width: 650px">
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4">Featured Products</h1>
          <h2 class="h1 mb-0">Compactor and Storage Solutions</h2>
        </div>
        <div class="position-relative">
          <div class="ratio" style="--cz-aspect-ratio: calc(672 / 1296 * 100%)">
            <img src="{{ asset('assets/img/featured/compactor.jpg') }}" class="rounded-5" alt="Image">
          </div>
        </div>
      </section>

      <section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-5">
        <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-0 mb-lg-0" style="max-width: 650px">
          
          <h2 class="h4 mb-0">MOBILE COMPACTOR SYSTEM - MECHANICAL</h2>
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4">Eloguently Maximizing Large Workspace</h1>
        </div>
      </section>

      <!-- Image + Text -->
      <section class="container pt-0 pb-5 mt-md-0 mt-xl-5 mb-xxl-3">
        <div class="row py-4 py-lg-5">
          <div class="col-md-5 col-lg-7">
            <div class="position-relative h-100">
              <div class="ratio ratio-16x9"></div>
              <img src="{{ asset('assets/img/featured/compactor2.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded-5" alt="Image">
            </div>
          </div>
          <div class="col-md-6 col-lg-5">
            <div class="pt-4 py-md-5 my-lg-3 my-xl-4 my-xxl-5 ps-md-3 ps-lg-4 ps-xxl-5">
              
              <p>Our mechanical wheel type mobile compactor is designed using different gear ratio so that the cabinet can be moved by generally turning the handwheel. This design minimizes the power to move a large object. Besides, gear and roller chains have been tested for the firmness. This is the reason why we can vouch that our mobile compactor can move much smother and quieter.</p>
              <h5>Key Strengths</h5>
              <ul>
              	<li>Platform w/ adjustable foot caps (NO drilling or pre-leveling on the floor)</li>
              	<li>Easy setup, assembling, leveling and disassembly</li>
              	<li>Vertical bay insertion methodology for maximizing room space efficiency</li>
              </ul>

              <h5>Ideal for:</h5>
              <ul>
              	<li>Office Supplies</li>
              	<li>Backroom Inventory</li>
              	<li>Books, Parts, Tools</li>
              	<li>Medical Supplies</li>
              	<li>Sporting Goods</li>

              </ul>

            </div>
          </div>
        </div>


        <div class="row">
        	<div class="col-md-12">
        		 <img src="{{ asset('assets/img/featured/compactor3.jpg') }}" alt="Image">
        	</div>
        	<div class="col-md-6 mt-5">
        		<div class="d-flex gap-3">
                <span class="display-5 text-success-emphasis">228%</span>
                
                <p><span class="h6 pt-1 mb-0" style="display:block">of usage space with 100% efficiency</span> Optimize your space without expensive remoulding, because only the access aisle is necessary for sliding shelves, room capacity can be more than doubled in comparison to stationary shelving.</p>
              </div>
        	</div>
        	<div class="col-md-6 mt-5">
        		<h5>Your Advantages at a Glance</h5>
        		<ul>
        			<li>Optimal surface-use increases storage capacity to 228%.</li>
        			<li>Faster and easier access to archive material.</li>
        			<li>Manual, with sliding shelf handle</li>
        			<li>Mechanical, with handwheel or automatic rotary reel</li>
        		</ul>
        	</div>
        </div>


        <div class="row">
        	<div class="col-md-6 mt-5">
        		<img src="{{ asset('assets/img/featured/4.jpg') }}" alt="Image" style="width:100%;">
        		<h5 class="mt-3">Specifications:</h5>
        		<dl class="row">
				  <dt class="col-sm-4 fs-sm">MATERIAL:</dt>
				  <dd class="col-sm-8 fs-sm">Cold Rolled Steel</dd>
				  <dt class="col-sm-4 fs-sm">FINISH:</dt>
				  <dd class="col-sm-8 fs-sm">Epoxy Powder Coating</dd>
				  <dt class="col-sm-4 fs-sm">SHELF SIZE: </dt>
				  <dd class="col-sm-8 fs-sm"> 880</dd>
				  <dt class="col-sm-4 fs-sm">HEIGHT</dt>
				  <dd class="col-sm-8 fs-sm">2150</dd>
				  <dt class="col-sm-4 fs-sm">NO. OF SHELF:</dt>
				  <dd class="col-sm-8 fs-sm">4pcs. per bay</dd>
				   <dt class="col-sm-4 fs-sm">LOADING PER SHELF: </dt>
				  <dd class="col-sm-8 fs-sm">40kg UDL</dd>
				   <dt class="col-sm-4 fs-sm">NO. OF SHELF:</dt>
				  <dd class="col-sm-8 fs-sm">4pcs. per bay</dd>
				   <dt class="col-sm-4 fs-sm">AISLE SIZE:</dt>
				  <dd class="col-sm-8 fs-sm">800 mm</dd>
				   <dt class="col-sm-4 fs-sm">ANTI TILT MECHANISM: </dt>
				  <dd class="col-sm-8 fs-sm">Nylon Guide D40mm</dd>
				   <dt class="col-sm-4 fs-sm">MATERIAL THICKNESS:</dt>
				  <dd class="col-sm-8 fs-sm">Back Panel-0.7mm, Shelf-0.7mm, Side Panel-0.7mm Base Frame-2mm, Post-1.5mm, Top Panel-1.0mm, Front Panel-0.8/1.0mm</dd>
				  <dt class="col-sm-4 fs-sm">WHEEL:  </dt>
				  <dd class="col-sm-8 fs-sm">D60mm Bearing with Nylon Coating, Loading : 150kg/wheel</dd>
				  <dt class="col-sm-4 fs-sm">RAIL: </dt>
				  <dd class="col-sm-8 fs-sm">Made of 3mm Cold Rolled Steel Using Laser Cut Process and with Adjustable Foot Cap</dd>
				</dl>
        	</div>

        	<div class="col-md-6 mt-5">
        		<div class="row">
        			<div class="col-md-6 col-sm-6 mb-2">
        				<img src="{{ asset('assets/img/featured/5.jpg') }}" alt="Image" style="width:100%;">
        				<p class="text-center p-2"><strong>Strong & Slick Steel Handle</strong></p>
        			</div>
        			<div class="col-md-6 col-sm-6  mb-2">
        				<img src="{{ asset('assets/img/featured/6.jpg') }}" alt="Image" style="width:100%;">
        				<p class="text-center p-2"><strong>Adjustable Foot Cap</strong></p>
        			</div>
        			<div class="col-md-6 col-sm-6  mb-2">
        				<img src="{{ asset('assets/img/featured/7.jpg') }}" alt="Image" style="width:100%;">
        				<p class="text-center p-2"><strong>Smooth Anti-tilt</strong></p>
        			</div>
        			<div class="col-md-6 col-sm-6 mb-2">
        				<img src="{{ asset('assets/img/featured/8.jpg') }}" alt="Image" style="width:100%;">
        				<p class="text-center p-2"><strong>Central Lock</strong></p>
        			</div>
        		</div>
        	</div>

        </div>
      </section>

      <!-- Values (Carousel of icon boxes) -->
      <section class="container-start pt-0">
        <div class="row align-items-center g-0 pt-2 pt-sm-3 pt-md-4 pt-lg-5">
          <div class="col-md-4 col-lg-3 pb-1 pb-md-0 pe-3 ps-md-0 mb-4 mb-md-0">
            <div class="d-flex flex-md-column align-items-end align-items-md-start">
              <div class="mb-md-5 me-3 me-md-0">
                <h2 class="text-body fs-sm fw-normal">Description</h2>
                <h3 class="h1 mb-0">Accessories</h3>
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
                    <div class="card h-100 rounded-4" style="max-width: 306px">
                      <div class="card-body p-0">
                        <img src="{{ asset('assets/img/featured/9.jpg') }}" alt="Image" style="width:100%;">
                        <div class="p-2">
	                        <p class="mb-1"><b>MMC001</b></p>
	                        <p class="m-0 fs-sm"><b>Desc :</b> MMC Desktop</p>
	                        <p class="m-0 fs-sm"><b>Dimension</b> : W852xD360xH37</p>
	                        <p class="m-0 fs-sm"><b>Packing dim </b> : W872xD380xH47</p>
	                        <p class="m-0 fs-sm"><b>Weight/VOL </b> : 4kg / 0.02</p>
                  		</div>
                      </div>
                    </div>
                  </div>

                  <div class="swiper-slide w-auto h-auto">
                    <div class="card h-100 rounded-4" style="max-width: 306px">
                      <div class="card-body p-0">
                        <img src="{{ asset('assets/img/featured/10.jpg') }}" alt="Image" style="width:100%;">
                        <div class="p-2">
	                        <p class="mb-1"><b>MMC002</b></p>
	                        <p class="m-0 fs-sm"><b>Desc :</b> MMC Lateral Frame</p>
	                        <p class="m-0 fs-sm"><b>Dimension</b> : W895xD360xH97</p>
	                        <p class="m-0 fs-sm"><b>Packing dim </b> : W915xD380xH117</p>
	                        <p class="m-0 fs-sm"><b>Weight/VOL </b> : 5kg / 0.04</p>
                  		</div>
                      </div>
                    </div>
                  </div>

                  <div class="swiper-slide w-auto h-auto">
                    <div class="card h-100 rounded-4" style="max-width: 306px">
                      <div class="card-body p-0">
                        <img src="{{ asset('assets/img/featured/11.jpg') }}" alt="Image" style="width:100%;">
                        <div class="p-2">
	                        <p class="mb-1"><b>MMC003</b></p>
	                        <p class="m-0 fs-sm"><b>Desc :</b> MMC Shelf</p>
	                        <p class="m-0 fs-sm"><b>Dimension</b> : W897xD361xH25</p>
	                        <p class="m-0 fs-sm"><b>Packing dim </b> : W910xD380xH40</p>
	                        <p class="m-0 fs-sm"><b>Weight/VOL </b> : 2.2kg / 0.01</p>
                  		</div>
                      </div>
                    </div>
                  </div>


                  <div class="swiper-slide w-auto h-auto">
                    <div class="card h-100 rounded-4" style="max-width: 306px">
                      <div class="card-body p-0">
                        <img src="{{ asset('assets/img/featured/12.jpg') }}" alt="Image" style="width:100%;">
                        <div class="p-2">
	                        <p class="mb-1"><b>MMC004</b></p>
	                        <p class="m-0 fs-sm"><b>Desc :</b> MMC Cloth Hanging Rod</p>
	                        <p class="m-0 fs-sm"><b>Dimension</b> : W870xD333xH70</p>
	                        <p class="m-0 fs-sm"><b>Packing dim </b> : W890xD90xH90</p>
	                        <p class="m-0 fs-sm"><b>Weight/VOL </b> : 1.5kg / 0.01</p>
                  		</div>
                      </div>
                    </div>
                  </div>

                  <div class="swiper-slide w-auto h-auto">
                    <div class="card h-100 rounded-4" style="max-width: 306px">
                      <div class="card-body p-0">
                        <img src="{{ asset('assets/img/featured/13.jpg') }}" alt="Image" style="width:100%;">
                        <div class="p-2">
	                        <p class="mb-1"><b>MMC005</b></p>
	                        <p class="m-0 fs-sm"><b>Desc :</b> MMC Drawer</p>
	                        <p class="m-0 fs-sm"><b>Dimension</b> : W875xD360xH150</p>
	                        <p class="m-0 fs-sm"><b>Packing dim </b> : W895xD380xH170</p>
	                        <p class="m-0 fs-sm"><b>Weight/VOL </b> : 6kg / 0.07</p>
                  		</div>
                      </div>
                    </div>
                  </div>

                  <div class="swiper-slide w-auto h-auto">
                    <div class="card h-100 rounded-4" style="max-width: 306px">
                      <div class="card-body p-0">
                        <img src="{{ asset('assets/img/featured/9.jpg') }}" alt="Image" style="width:100%;">
                        <div class="p-2">
	                        <p class="mb-1"><b>MMC006</b></p>
	                        <p class="m-0 fs-sm"><b>Desc :</b> MMC Swing Door</p>
	                        <p class="m-0 fs-sm"><b>Dimension</b> : W895xD20xH198</p>
	                        <p class="m-0 fs-sm"><b>Packing dim </b> : W70xD500xH2000</p>
	                        <p class="m-0 fs-sm"><b>Weight/VOL </b> : 15kg / 0.07</p>
                  		</div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      </section>


       <!-- Image + Text -->
      <section class="container pt-0 pb-5 mt-md-0 mt-xl-5 mb-xxl-3">
        <div class="row py-4 py-lg-5">
          <div class="col-md-5 col-lg-7">
            <div class="position-relative h-100">
              <div class="ratio ratio-16x9"></div>
              <img src="{{ asset('assets/img/featured/compactor4.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded-5" alt="Image">
            </div>
          </div>
          <div class="col-md-6 col-lg-5">
            <div class="pt-4 py-md-5 my-lg-3 my-xl-4 my-xxl-5 ps-md-3 ps-lg-4 ps-xxl-5">
              <ul>
                <li>Rails are made of 25mm solid square bar</li>
                <li>Pretreatment process including deionized water rinse followed by electrostatic polyester epoxy powder coating as standard finish</li>
                <li>Industrial wheels - quite & strong</li>
              
                <li>Standard in track anti-tilt mechanism</li>
                <li> The built-in safety locks for mechanical type cabinets are designed to safeguard users from being accidentally trapped in aisles</li>
                <li>Heavy duty iron die casting wheels with anti rust zinc coating</li>
                <li>Close type front panel that avoids dust</li>
                <li>Central locking system</li>

              </ul>

            </div>
          </div>
        </div>


       <section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-5">
        <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-0 mb-lg-0" style="max-width: 650px">
          
          <h2 class="h4 mb-0">TECHNICAL INFORMATION</h2>
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4">STANDARD BAY TYPES</h1>
        </div>

      </section>


      <section class="container">
        <div class="row">
          <div class="col-12"> <img src="{{ asset('assets/img/featured/16.jpg') }}" alt="Image" style="width:100%"></div>
          <div class="col-12"> <p class="fw-200 text-center">BAY DEEP CONFIGURATIONS</p><img src="{{ asset('assets/img/featured/17.jpg') }}" alt="Image" style="width:100%"></div>

          <div class="col-12"> <p class="fw-200 text-center mb-0 mt-5">BAY CONFIGURATIONS</p><img src="{{ asset('assets/img/featured/18.jpg') }}" alt="Image" style="width:100%"></div>
        </div>
      </section>

      <section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-5">
        <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-0 mb-lg-0" style="max-width: 650px">
          
          <h2 class="h4 mb-0">MOBILE COMPACTOR SYSTEM - HAND PUSH</h2>
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4">Eloguently Maximizing Large Workspace</h1>
        </div>
      </section>

       <!-- Image + Text -->
      <section class="container pt-0 pb-5 mt-md-0 mt-xl-5 mb-xxl-3">
        <div class="row py-4 py-lg-5">
          <div class="col-md-5 col-lg-7">
            <div class="position-relative h-100">
              <div class="ratio ratio-16x9"></div>
              <img src="{{ asset('assets/img/featured/19.jpg') }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded-5" alt="Image">
            </div>
          </div>
          <div class="col-md-6 col-lg-5">
            <div class="pt-4 py-md-5 my-lg-3 my-xl-4 my-xxl-5 ps-md-3 ps-lg-4 ps-xxl-5">
              <p>Specially made for file organization and space efficiency. Maximizes storage capacity of your current space, creates more “people” space and helps you focus on your important task.</p>

            </div>
          </div>
        </div>


        <div class="row">
           <div class="col-md-6 col-sm-12">
               <p class="h4">IDEAL FOR :</p>
               <ul>
                <li>Office Supplies *Medical Supplies</li>
                <li>Backroom Inventory *Central Locking System</li>
                <li>Backroom Inventory *Central Locking System</li>
               </ul>
               <p>Our nearly unlimited storage solutions that will address your specific storage needs</p>
               <ul>
                <li>Rails are made of 25mm solid square bar</li>
                <li>Pretreatment process including deionized water rinse followed by electrostatic polyester epoxy powder coating as standard finish</li>
                <li>Industrial wheels - quite & strong</li>
                <li>Standard in track anti-tilt mechanism</li>

              </ul>
           </div>
           <div class="col-md-6 col-sm-12">
             <img src="{{ asset('assets/img/featured/20.jpg') }}" alt="Image" style="width: 100%;">
           </div>
        </div>


         <div class="row">
          <div class="col-md-6 mt-5">
            <h5 class="mt-3">Specifications:</h5>
            <dl class="row">
          <dt class="col-sm-4 fs-sm">MATERIAL:</dt>
          <dd class="col-sm-8 fs-sm">Cold Rolled Steel</dd>
          <dt class="col-sm-4 fs-sm">FINISH:</dt>
          <dd class="col-sm-8 fs-sm">Epoxy Powder Coating</dd>
          <dt class="col-sm-4 fs-sm">SHELF SIZE: </dt>
          <dd class="col-sm-8 fs-sm">W910xD355xH25 mm</dd>
          <dt class="col-sm-4 fs-sm">WIDTH:</dt>
          <dd class="col-sm-8 fs-sm">980</dd>
          <dt class="col-sm-4 fs-sm">HEIGHT:</dt>
          <dd class="col-sm-8 fs-sm">2150</dd>
          <dt class="col-sm-4 fs-sm">NO. OF SHELF:</dt>
          <dd class="col-sm-8 fs-sm">4pcs. per bay</dd>
           <dt class="col-sm-4 fs-sm">LOADING PER SHELF: </dt>
          <dd class="col-sm-8 fs-sm">40kg UDL</dd>
           <dt class="col-sm-4 fs-sm">NO. OF SHELF:</dt>
          <dd class="col-sm-8 fs-sm">4pcs. per bay</dd>
           <dt class="col-sm-4 fs-sm">AISLE SIZE:</dt>
          <dd class="col-sm-8 fs-sm">800 mm</dd>
           <dt class="col-sm-4 fs-sm">ANTI TILT MECHANISM: </dt>
          <dd class="col-sm-8 fs-sm">Nylon Guide D40mm</dd>
           <dt class="col-sm-4 fs-sm">MATERIAL THICKNESS:</dt>
          <dd class="col-sm-8 fs-sm">Back Panel-0.7mm, Shelf-0.7mm, Side Panel-0.7mm Base Frame-2mm, Post-1.5mm, Top Panel-1.0mm, Front Panel-0.8/1.0mm</dd>
          <dt class="col-sm-4 fs-sm">WHEEL:  </dt>
          <dd class="col-sm-8 fs-sm">D60mm Bearing with Nylon Coating, Loading : 150kg/wheel</dd>
          <dt class="col-sm-4 fs-sm">RAIL: </dt>
          <dd class="col-sm-8 fs-sm">Made of 3mm Cold Rolled Steel Using Laser Cut Process and with Adjustable Foot Cap</dd>
          <dt class="col-sm-4 fs-sm">MOVEMENT: </dt>
          <dd class="col-sm-8 fs-sm">Left/Right</dd>
        </dl>
          </div>

          <div class="col-md-6 mt-5">
            <div class="row">
              <div class="col-md-6 col-sm-6 mb-2">
                <img src="{{ asset('assets/img/featured/21.jpg') }}" alt="Image" style="width:100%;">
                <p class="text-center p-2"><strong>Strong & Slick Steel Handle</strong></p>
              </div>
              <div class="col-md-6 col-sm-6  mb-2">
                <img src="{{ asset('assets/img/featured/6.jpg') }}" alt="Image" style="width:100%;">
                <p class="text-center p-2"><strong>Adjustable Foot Cap</strong></p>
              </div>
              <div class="col-md-6 col-sm-6  mb-2">
                <img src="{{ asset('assets/img/featured/7.jpg') }}" alt="Image" style="width:100%;">
                <p class="text-center p-2"><strong>Smooth Anti-tilt</strong></p>
              </div>
              <div class="col-md-6 col-sm-6 mb-2">
                <img src="{{ asset('assets/img/featured/8.jpg') }}" alt="Image" style="width:100%;">
                <p class="text-center p-2"><strong>Central Lock</strong></p>
              </div>
            </div>
          </div>

        </div>



        <div class="row">
           <div class="col-md-12">
              <h5>ACCESSORIES</h5>
           </div>
          <div class="col-md-3 col-sm-6 mb-1">
            <div class="card h-100 rounded-4 mb-1">
                      <div class="card-body p-0">
                        <img src="{{ asset('assets/img/featured/25.jpg') }}" alt="Image" style="width:100%;">
                        <div class="p-2">
                          <p class="mb-1"><b>MMC001</b></p>
                          <p class="m-0 fs-sm"><b>Desc :</b> MMC Desktop</p>
                          <p class="m-0 fs-sm"><b>Dimension</b> : W852xD360xH37</p>
                          <p class="m-0 fs-sm"><b>Packing dim </b> : W872xD380xH47</p>
                          <p class="m-0 fs-sm"><b>Weight/VOL </b> : 4kg / 0.02</p>
                      </div>
                      </div>
                    </div>
          </div>

          <div class="col-md-3 col-sm-6 mb-1">
            <div class="card h-100 rounded-4 mb-1">
                      <div class="card-body p-0">
                        <img src="{{ asset('assets/img/featured/26.jpg') }}" alt="Image" style="width:100%;">
                        <div class="p-2">
                          <p class="mb-1"><b>HMC005</b></p>
                          <p class="m-0 fs-sm"><b>Desc :</b> HMC Lateral Frame</p>
                          <p class="m-0 fs-sm"><b>Dimension</b> : W840xD355xH79</p>
                          <p class="m-0 fs-sm"><b>Packing dim </b> : W860xD375xH90</p>
                          <p class="m-0 fs-sm"><b>Weight/VOL </b> : 5kg / 0.03</p>
                      </div>
                      </div>
                    </div>
          </div>

          <div class="col-md-3 col-sm-6 mb-1">
            <div class="card h-100 rounded-4 mb-1">
                      <div class="card-body p-0">
                        <img src="{{ asset('assets/img/featured/27.jpg') }}" alt="Image" style="width:100%;">
                        <div class="p-2">
                          <p class="mb-1"><b>HMC006</b></p>
                          <p class="m-0 fs-sm"><b>Desc :</b> HMC Drawer</p>
                          <p class="m-0 fs-sm"><b>Dimension</b> : W840xD355xH150</p>
                          <p class="m-0 fs-sm"><b>Packing dim </b> : W860xD375xH160</p>
                          <p class="m-0 fs-sm"><b>Weight/VOL </b> : 6kg / 0.05</p>
                      </div>
                      </div>
                    </div>
          </div>

          <div class="col-md-3 col-sm-6 mb-1">
            <div class="card h-100 rounded-4 mb-1">
                      <div class="card-body p-0">
                        <img src="{{ asset('assets/img/featured/28.jpg') }}" alt="Image" style="width:100%;">
                        <div class="p-2">
                          <p class="mb-1"><b>HMC007</b></p>
                          <p class="m-0 fs-sm"><b>Desc :</b> HMC Swing Door</p>
                          <p class="m-0 fs-sm"><b>Dimension</b> : W840xD18xH1895</p>
                          <p class="m-0 fs-sm"><b>Packing dim </b> : W60xD450xH1930</p>
                          <p class="m-0 fs-sm"><b>Weight/VOL </b> : 15kg / 0.05</p>
                      </div>
                      </div>
                    </div>
          </div>

        </div>



      </section>


      <section class="container">
        <div class="row">
          <div class="col-md-6 col-sm-12">  <h2 class="h4 mb-0">TECHNICAL INFORMATION</h2>
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4">STANDARD BAY TYPES</h1>
          <img src="{{ asset('assets/img/featured/29.jpg') }}" alt="Image" style="width:100%"></div>
          <div class="col-md-6 col-sm-12"> 
            <p class="fw-200 text-center">BAY DEEP CONFIGURATIONS</p>
            <img src="{{ asset('assets/img/featured/30.jpg') }}" alt="Image" style="width:100%">

          </div>
        </div>
      </section>


      <section class="container">
        <div class="row">
           <img src="{{ asset('assets/img/featured/32.jpg') }}" alt="Image" style="width:100%">
        </div>
      </section>

@endsection