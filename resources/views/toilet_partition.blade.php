@extends('layouts.app2')


@section('content')
<section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-5">
        <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-4 mb-lg-5" style="max-width: 650px">
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4">Featured Products</h1>
          <h2 class="h1 mb-0">TOILET PARTITION WALL</h2>
          <p class="fs-sm">PHENOLIC COMPACT BOARD</p>
        </div>
        <div class="position-relative">
          <div class="ratio" style="--cz-aspect-ratio: calc(672 / 1296 * 100%)">
            <img src="{{ asset('assets/img/featured/toiletpartitionbanner.jpg') }}" class="rounded-5" alt="Image">
          </div>
        </div>
</section>

<section class="container pt-5">

	 <div class="row">
          <div class="col-lg-8 offset-lg-2">
				<div class="row">
					<div class="col-md-6 col-xl-6 col-sm-12">
						<p><b>SURFACE:</b> Colored decorative paper impregnated with melamine resin.</p>
					</div>
					<div class="col-md-6 col-xl-6 col-sm-12">
						<p><b>CORE:</b> Consists of layers of Kraft paper impregnated with phenolic resin.</p>
					</div>
				</div>


				<div class="row">
					<div class="col-md-6 col-xl-6 col-sm-12">
						<h6>CHARACTERISTICS:</h6>
						<ul>
							<li>12mm thick</li>
							<li>Water and Humidity Resistant</li>
							<li>Impact Resistant</li>
							<li>Acid and Alkali Resistant</li>
							<li>Heat Resistant</li>
							<li>Available in various color and designs.</li>

						</ul>

						<h6>APPLICATIONS :</h6>
						<ul>
							<li>Toilet partitions</li>
							<li>Shower Partition</li>
							<li>Urinal Partition</li>
							<li>Cubicle and Urinal Ledge</li>
						</ul>
					</div>
					<div class="col-md-6 col-xl-6 col-sm-12">
						<img src="{{ asset('assets/img/featured/material-wood.jpg') }}" class="rounded-5" alt="Image" style="width:100%">
					</div>
				</div>


				<div class="row">
					<div class="col-md-12 col-xl-12 col-sm-12 mt-5 text-center">
						<img src="{{ asset('assets/img/featured/toilet-partition-plan.jpg') }}" alt="Image" style="width:100%">
						<h6>TOILET PARTITION PLAN</h6>
					</div>

					<div class="col-md-12 col-xl-12 col-sm-12 mt-5 text-center">
						<img src="{{ asset('assets/img/featured/front-elevation.jpg') }}" alt="Image" style="width:100%">
						<h6>FRONT ELEVATION</h6>
					</div>

					<div class="col-md-12 col-xl-12 col-sm-12 mt-5 text-center">
						<img src="{{ asset('assets/img/featured/stainless-steel-series.jpg') }}" alt="Image" style="width:100%">
						<h6>STAINLESS STEEL SERIES</h6>
					</div>

					<div class="col-md-12 col-xl-12 col-sm-12 mt-5 text-center">
						<img src="{{ asset('assets/img/featured/nylon-series.jpg') }}" alt="Image" style="width:100%">
						<h6>NYLON SERIES</h6>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12 col-xl-12 col-sm-12 mt-5 text-center">
						<h6>TOILET PARTITION WITH STAINLESS STEEL ACCESSORIES</h6>
					</div>
					<div class="col-md-6 col-xl-6 col-sm-6">
						<img src="{{ asset('assets/img/featured/toilet-partition-with-accessories-style-1.jpg') }}" alt="Image" style="width:100%">
					</div>
					<div class="col-md-6 col-xl-6 col-sm-6">
						<img src="{{ asset('assets/img/featured/toilet-partition-with-accessories-style-2.jpg') }}" alt="Image" style="width:100%">
					</div>
				</div>

				<div class="row">
					<div class="col-md-12 col-xl-12 col-sm-12 mt-5 text-center">
						<h6>TOILET PARTITION WITH PVC ACCESSORIES</h6>
					</div>
					<div class="col-md-6 col-xl-6 col-sm-6 mb-5">
						<img src="{{ asset('assets/img/featured/toilet-partition-with-pvc-accessories-style-4.jpg') }}" alt="Image" style="width:100%">
					</div>
					<div class="col-md-6 col-xl-6 col-sm-6 mb-5">
						<img src="{{ asset('assets/img/featured/toilet-partition-with-pvc-accessories-style-2.jpg') }}" alt="Image" style="width:100%">
					</div>
					<div class="col-md-6 col-xl-6 col-sm-6 mb-5">
						<img src="{{ asset('assets/img/featured/toilet-partition-with-pvc-accessories-style-3.jpg') }}" alt="Image" style="width:100%">
					</div>

					<div class="col-md-6 col-xl-6 col-sm-6 mb-5">
						<img src="{{ asset('assets/img/featured/toilet-partition-with-pvc-accessories-style-1.jpg') }}" alt="Image" style="width:100%">
					</div>
				</div>

   </div>
</div>
</section>


@endsection