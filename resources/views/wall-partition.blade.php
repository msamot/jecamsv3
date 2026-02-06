@extends('layouts.app2')


@section('content')
	
<section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-5">
        <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-4 mb-lg-5" style="max-width: 650px">
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4">Featured Products</h1>
          <h2 class="h1 mb-0">OPERABLE WALL PARTITION</h2>
          <p class="fs-sm">92 MM SERIES-62 MM SERIES, FULL FABRIC FINISH/HPL (HIGH PRESSURE LAMINATES) FINISH</p>
        </div>
        <div class="position-relative">
          <div class="ratio" style="--cz-aspect-ratio: calc(672 / 1296 * 100%)">
            <img src="{{ asset('assets/img/featured/1.jpg') }}" class="rounded-5" alt="Image">
          </div>
        </div>
</section>

<section class="container">
	<div class="row">
		<div class="col-12">
			<p class="mt-5"><b>Operable Wall Partitions </b> represent one of the most flexible solutions to making the most of your interior space. With our operable partitions, room sizes can be changed in a matter of moments to control sound and capitalize on the most efficient use of floor space. Suitable for Hotel, banquet hall, conference room ,ballroom, multi-function hall, restaurant, classroom, office, religion, dance studio ,shopping arcades and many other place where seek for space divide with good soundproof performance .</p>
		</div>

		<div class="col-12">
			<img src="{{ asset('assets/img/featured/2.jpg') }}" class="rounded-5" alt="Image" style="width:100%">
		</div>
	</div>


	<div class="row">
		
		<div class="col-md-6 col-sm-12 mt-5">
			<h5>SPECIFICATIONS: (92MM SERIES)</h5>
			<ul>
				<li>PANEL CONSTRUCTION: 92 mm thick. 900mm min) 1200mm (max) width</li>
				<li>HINGES : SOSS or Stainless butterfly for door panel</li>
				<li>ALUMINUM TRACK: 5.5mm x 94mm x 105mm (Satin Finish)</li>
				<li>ALUMINUM JAMB FRAME: 1.20mm x 90mm aluminum profile, powder coated In standard color (white) / satin finish</li>
				<li>ALUMINUM COPE BOARD: 45mm both top and bottom, powder coated In standard color (white) / satin finish</li>
				<li>CARRIER SYSTEM: 2 glider rollers assembly for aluminum track</li>
				<li>PANEL INSULATION: 80 kg/m³ density Rockwool Insulation</li>
				<li>PANEL SOUND BARRIER: 2 skin 3/8" thick Particle Board, G.I Sheet and Rubber Seal as sound barrier</li>
				<li>MECHANICAL CRANKING SEAL: Manually Operated retractable top and bottom seal panel</li>
				<li>END PANEL CLOSURE: Rotatable type of telescopic element to seal the gap between the last panel</li>
				<li>SOUND TRANSMISSION CLASS: 48 STC</li>
			</ul>
		</div>
		<div class="col-md-6 col-sm-12 mt-5">
			<h5>SPECIFICATIONS: (62MM SERIES)</h5>
			<ul>
				<li>PANEL CONSTRUCTION: 62 mm thick. 900mm min) 1200mm (max) width</li>
				<li>HINGES : SOSS or Stainless butterfly for door panel</li>
				<li>ALUMINUM TRACK: 4mm x 80mm x 78mm (Satin Finish)</li>
				<li>ALUMINUM JAMB FRAME: 1.20mm x 62mm aluminum profile, powder coated In standard color (white) / satin finish</li>
				<li>ALUMINUM COPE BOARD: 45mm both top and bottom, powder coated In standard color (white) / satin finish</li>
				<li>CARRIER SYSTEM: 2 glider rollers assembly for aluminum track</li>
				<li>PANEL INSULATION: 60 kg/m³ density Rockwool Insulation</li>
				<li>PANEL SOUND BARRIER: 2 skin 3/8" thick Particle Board, G.I Sheet and Rubber Seal as sound barrier</li>
				<li>MECHANICAL CRANKING SEAL: Manually Operated retractable top and bottom seal panel</li>
				<li>END PANEL CLOSURE: Rotatable type of telescopic element to seal the gap between the last panel</li>
				<li>SOUND TRANSMISSION CLASS: 30 - 35 STC</li>
			</ul>
		</div>

		<div class="col-md-6 col-sm-12"></div>

	</div>

	<div class="row">
		<div class="col-12 mt-5 mb-5">
			<img src="{{ asset('assets/img/featured/3.jpg') }}" class="rounded-5" alt="Image" style="width:100%">
		</div>
	</div>

</section>


@endsection