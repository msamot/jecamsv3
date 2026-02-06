@extends('layouts.app2')


@section('content')
<section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-5">
        <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-4 mb-lg-5" style="max-width: 650px">
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4">Featured Products</h1>
          <h2 class="h1 mb-0">STANCHION POST</h2>
          <p class="fs-sm">CROWD CONTROL BARRIER</p>
        </div>
        <div class="position-relative">
          <div class="ratio" style="--cz-aspect-ratio: calc(672 / 1296 * 100%)">
            <img src="{{ asset('assets/img/featured/stanchion.jpg') }}" class="rounded-5" alt="Image">
          </div>
        </div>
</section>


<section class="container pt-5">

	 <div class="row">
          <div class="col-lg-8 offset-lg-2">
				<div class="row">
					<div class="col-md-12 col-xl-12 col-sm-12">
						<p>A stanchion is defined as a sturdy upright fixture that provides support for some other object. It can be a permanent fixture or freestanding.</p>
						<p>Stanchion improved flow of foot traffic and guide customers and patrons, telling them where to queue. In venues that handle large crowds such as stadiums, arenas and retail stores during annual sales, the ability to feed customers into the venue in a measured, orderly way prevents the risk of crowds surging and causing a dangerous crush.</p>
						 <img src="{{ asset('assets/img/featured/stanchion-post.jpg') }}" class="mt-5 mb-5" alt="Image" style="width:100%">
					</div>					
				</div>


				<div class="row">
					<div class="col-md-6 col-xl-6 col-sm-12">
						<h6>STANCHION POST WITH RETRACTABLE BELT</h6>
						<p><b>SPECIFICATIONS:</b></p>
						<ul>
							<li>Belt Color : BLUE OR RED</li>
							<li>Post: STAINLESS STEEL</li>
							<li>Base :32cm </li>
							<li>Belt Length : 150cm</li>
							<li>Height : 90cm </li>
							<li>Weight : 2.5 kg </li>

						</ul>
					</div>
					<div class="col-md-6 col-xl-6 col-sm-12">
						<h6>FEATURES:</h6>
						<p>Quick and easy setup, no tools required.</p>
						<img src="{{ asset('assets/img/featured/fallinline.jpg') }}" alt="Image" style="width:100%">
					</div>
					<div class="col-md-12 col-xl-12 col-sm-12">
						<img src="{{ asset('assets/img/featured/stanchion-post-last.jpg') }}" class="mt-5 mb-5" alt="Image" style="width:100%">
					</div>
				</div>

			</div>
		</div>
</section>

@endsection