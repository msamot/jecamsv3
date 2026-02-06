@extends('layouts.app2')

@section('css')
 <style type="text/css">
 	h5 {
 	color: #2eb927 !important;
	}
 </style>
@endsection

@section('content')

<div style="background: #f2f2f2;padding-top: 80px;padding-bottom: 80px;">
	<section class="container">
		<h2 class="text-center mb-0">Frequently Asked Questions</h2>
	</section>
</div>

<section class="container">
	
	<!-- Breadcrumb -->
      <nav class="container pt-3 my-3 my-md-4" aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Frequently Asked Questions</li>
        </ol>
      </nav>
        <section class="container pb-5 mb-2 mb-md-3 mb-lg-4 mb-xl-5">
        <div class="row">

          <!-- Posts content -->
          <div class="col-lg-9 position-relative z-2">

          	 <h5 id="general" style="scroll-margin-top: 60px" class="mb-1">General Questions</h5>
    	
          	 <div class="accordion accordion-alt-icon" >

          	 	<div class="accordion-item">
			    <h3 class="accordion-header" id="headingOne">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
			        <span class="animate-target me-2">Why don’t you have a brochure/ catalogue/ price list of your products?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="collapseOne" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Our products are dynamic and since it’s constantly updating, we decided to just put the items on our website--- www.jecams.com.ph. There, you can choose from our wide range of products depending on your office needs--- seating, partitions, office tables, filing cabinets, and other office essentials.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
			        <span class="animate-target me-2">How long has Jecams Inc. been in the industry?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="collapseTwo" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">We started in 2011 as Jecams Enterprises. Then the company incorporated in 2016 and formally became Jecams Inc.</div>
			    </div>
			  </div>

			   <div class="accordion-item">
			    <h3 class="accordion-header" id="headingthree">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
			        <span class="animate-target me-2">Is Jecams Inc. a contractor or sub-contractor?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="collapseThree" aria-labelledby="headingthree" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Contractor. In fact we are accredited by the Philippine Contractors Accreditation Board (PCAB), as all contractors in the country must first secure a license before undertaking construction under the Republic Act 4566 otherwise known as the Contractors’ License Law .</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingfour">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="true" aria-controls="collapsefour">
			        <span class="animate-target me-2">Do you manufacture your own products?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="collapsefour" aria-labelledby="headingfour" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, although our products are a combination of imported and manufactured items.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingfive">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="true" aria-controls="collapsefive">
			        <span class="animate-target me-2">Do you have your own industrial site?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="collapsefive" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, our production area is in Novaliches, Quezon City where the head office is also located.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingsix">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="true" aria-controls="collapsesix">
			        <span class="animate-target me-2">Why do items are still being shown on the website when most of them are out of stock?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="collapsesix" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Our products are moving in full swing due to the demand. That’s why we always have to check our inventory first before we can confirm if the product is available or not.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingseven">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#collapseseven" aria-expanded="true" aria-controls="collapseseven">
			        <span class="animate-target me-2">Do you fabricate steel and metal products?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="collapseseven" aria-labelledby="headingseven" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, we produce steel tables and cabinets.</div>
			    </div>
			  </div>
          	 </div>



          	 <h5 id="fitout" style="scroll-margin-top: 100px" class="mb-1 mt-5">Fit-out solutions</h5>
    	
          	 <div class="accordion accordion-alt-icon" >
          	 	
          	 	<div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#f1" aria-expanded="true" aria-controls="f1">
			        <span class="animate-target me-2">Have you done plenty of fit-out projects?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="f1" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes. Since our accreditation from the Philippine Contractors Accreditation Board (PCAB) in 2015, we have completed numerous office fit out and turnkey projects --- offering a complete solution to office productivity and creating an efficient environment.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#f2" aria-expanded="true" aria-controls="f2">
			        <span class="animate-target me-2">Do you offer fit-out services outside Metro Manila?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="f2" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, if the terms of service satisfy both Jecams and the client.</div>
			    </div>
			  </div>

			   <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#f3" aria-expanded="true" aria-controls="f3">
			        <span class="animate-target me-2">What are the services included in your fit out solution?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="f3" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">We carry out a total solution for office fit out --- space planning, floor layout, 3D rendering, implementation and construction, commissioning and testing. This includes architectural, electrical, civil, structured cabling, plumbing, fire protection, mechanical, air conditioning system installation, custom furniture and workstation systems, and other related services.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#f4" aria-expanded="true" aria-controls="f4">
			        <span class="animate-target me-2">What are the advantages of getting your services for fit-out projects?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="f4" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Jecams caters both fit out service and production of modular furniture resulting to seamless implementation of your office requirement. We design offices, space plan, construct and install furniture. In short, we handle everything from start to finish. This means you only have one point-of-contact.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#f5" aria-expanded="true" aria-controls="f5">
			        <span class="animate-target me-2">How long does it take for a typical office space to be constructed?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="f5" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">It would take at least 30 to 45 days, but may take longer depending on the extent of the area.</div>
			    </div>
			  </div>

			   <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#f6" aria-expanded="true" aria-controls="f6">
			        <span class="animate-target me-2">Do you perform site visit?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="f6" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, upon the instruction of the client.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#f7" aria-expanded="true" aria-controls="f7">
			        <span class="animate-target me-2">How long does it usually take for you to finish the office layout?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="f7" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">We can present the final layout in 3 to 7 days.</div>
			    </div>
			  </div>

			   <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#f8" aria-expanded="true" aria-controls="f8">
			        <span class="animate-target me-2">Can we have a tour in your production plant?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="f8" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes. We’ll be happy to tour you around our site.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#f9" aria-expanded="true" aria-controls="f9">
			        <span class="animate-target me-2">Is processing of building permit included in the services that you offer?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="f9" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, permit acquisition is one of the services we can help you with.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#f10" aria-expanded="true" aria-controls="f10">
			        <span class="animate-target me-2">If I’m not satisfied with how the sales executive is handling my account, can I request for someone else to take his/her place?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="f10" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, you can choose another one. We have 28 Sales Executive as of yet and the number is expected to grow in the next few months.</div>
			    </div>
			  </div>

          	 </div><!--end accordion-->


          	  <h5 id="chairs" style="scroll-margin-top: 100px" class="mb-1 mt-5">Chairs</h5>
    	
          	 <div class="accordion accordion-alt-icon" >

          	 	 <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#c1" aria-expanded="true" aria-controls="c1">
			        <span class="animate-target me-2">Do you use a specific brand for your office chairs and partitions?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="c1" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">For high-end series, we exclusively tie-up with Marshallord.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#c2" aria-expanded="true" aria-controls="c2">
			        <span class="animate-target me-2">Where do your raw materials come from?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="c2" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">We import our chairs from countries within Asia--- Taiwan, Malaysia, Thailand, China and Vietnam.</div>
			    </div>
			  </div>


			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#c3" aria-expanded="true" aria-controls="c3">
			        <span class="animate-target me-2">Do you provide re-upholstery services for chairs?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="c3" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Only if the chairs were originally purchased from us.</div>
			    </div>
			  </div>


			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#c4" aria-expanded="true" aria-controls="c4">
			        <span class="animate-target me-2">Are your chairs, ergonomic?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="c4" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, all our chairs provide optimum comfort.</div>
			    </div>
			  </div>

          	 </div><!--end accordion-->


          	 <h5 id="product" style="scroll-margin-top: 100px" class="mb-1 mt-5">Product</h5>
    	
          	 <div class="accordion accordion-alt-icon" >

          	 	<div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#p1" aria-expanded="true" aria-controls="p1">
			        <span class="animate-target me-2">For bulk orders, can we request for a product demo first to see the actual unit?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="p1" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, we actually recommend it even for small orders.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#p2" aria-expanded="true" aria-controls="p2">
			        <span class="animate-target me-2">What is your company policy for replacement?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="p2" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Replacements can be provided if it’s due to product failure or failure to abide by specifications, or if the item or items is/are defective.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#p3" aria-expanded="true" aria-controls="p3">
			        <span class="animate-target me-2">What is your company policy for order cancellation?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="p3" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">In case of cancellation seven (7) days after the issuance and receipt of the Purchase Order, we impose a penalty of thirty percent (30%) on all items returned after delivery/ installation.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#p4" aria-expanded="true" aria-controls="p4">
			        <span class="animate-target me-2">Do you allow the clients to replace their ordered items after their approval of the quotation/ issuance of purchase order/ down payment has been provided?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="p4" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Only changes in design or specifications are allowed but it’s subject to price adjustment as the parties may agree. On the contrary, a change of mind on the part of the client shall not entitle them to an exchange or refund under Republic Act 7394, otherwise known as “The Consumer Act of the Philippines.”</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#p5" aria-expanded="true" aria-controls="p5">
			        <span class="animate-target me-2">What will happen if there’s no stock of the requested item/s after the client’s approval of the quotation/ issuance of purchase order/ down payment has been provided?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="p5" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Availability of stocks should be determined 10 days from the date of proposal, subject to a written confirmation. It may also vary without prior notice.</div>
			    </div>
			  </div>

			   <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#p6" aria-expanded="true" aria-controls="p6">
			        <span class="animate-target me-2">Do you design your items?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="p6" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes we do, but there are imported items too.</div>
			    </div>
			  </div>

			   <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#p7" aria-expanded="true" aria-controls="p7">
			        <span class="animate-target me-2">Do you perform quality check before the delivery of the items?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="p7" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes. We are committed to provide products of adequate value so we ensure that our final products passed our quality standard.</div>
			    </div>
			  </div>

			   <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#p8" aria-expanded="true" aria-controls="p8">
			        <span class="animate-target me-2">What are the types of finishing you use on your wood furniture?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="p8" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Planning for wood finishing also involves thinking about the properties of the wood that you are going to finish, as these can greatly affect the appearance and performance of finishes, and also the type of finishing system that will give the wood the characteristics you are seeking. With ours, we use powder coating, wet paint, laminates, duco to name a few.</div>
			    </div>
			  </div>


          	 </div><!--end accordion-->

          	  <h5 id="warranty" style="scroll-margin-top: 100px" class="mb-1 mt-5">Product Warranty</h5>
    	
          	 <div class="accordion accordion-alt-icon" >

          	 	<div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#w1" aria-expanded="true" aria-controls="w1">
			        <span class="animate-target me-2">How long is your product warranty?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="w1" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">We provide a maximum warranty of 1 year except for high-end system, like the Marshallord Series.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#w2" aria-expanded="true" aria-controls="w2">
			        <span class="animate-target me-2">Why haven’t some chairs had warranty?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="w2" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Since our chairs are imported, this happens only if the original manufacturer does not provide us with warranty. But Jecams now offers in-house warranty for as long as three (3) months for most of our chairs.</div>
			    </div>
			  </div>


			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#w3" aria-expanded="true" aria-controls="w3">
			        <span class="animate-target me-2">Why haven’t items had a warranty certificate?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="w3" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">We can provide warranty certificate upon request.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#w4" aria-expanded="true" aria-controls="w4">
			        <span class="animate-target me-2">Why do most of your items are covered by short warranty only?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="w4" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Basic warranty as stated by Philippine Law is set to a minimum time frame of six (6) months and a maximum time frame of one (1) year. There's also an in-house warranty (example: 7-day warranty). This type of warranty is an independent service given by a company out of generosity. Those items that have shorter warranties are covered only by Jecams’ in-house warranty.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#w5" aria-expanded="true" aria-controls="w5">
			        <span class="animate-target me-2">Do you repair furniture?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="w5" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, but only if it was purchased from us and if it’s still under warranty. Fees may apply for those that are beyond warranty.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#w6" aria-expanded="true" aria-controls="w6">
			        <span class="animate-target me-2">What are the scope and limitation of the warranty?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="w6" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">A standard one (1) year manufacturer’s warranty against factory defect from date of delivery in parts and services shall apply. To ascertain the actual date of delivery, that appearing in the Delivery Receipt shall prevail. Further, the warranty does not include upgrades and relocation, damage to items caused by accident, improper use or abuse of the items, alterations, scratches, dents or repairs done by a person other than Jecams Inc. Service Agents, usage of component parts not supplied by Jecams Inc., poor operating environment, fire and other natural calamities. Fabrics, leatherette, mesh, and the likes are not included in the warranty.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#w7" aria-expanded="true" aria-controls="w7">
			        <span class="animate-target me-2">Who should we talk to if we have a complaint or clarification regarding the products and services?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="w7" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Our Sales Team is always willing to assist you with your queries and concerns. Visit our Contact Us page to get our contact information. Click <a href="/contact-us">here</a>.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#w8" aria-expanded="true" aria-controls="w8">
			        <span class="animate-target me-2">What’s your edge among other office furniture companies?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="w8" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">We have the widest selection of office furniture--- seating, partitions, office tables, filing cabinets, and other office essentials. We are not just an office furniture company; we handle everything from start to finish. We also carry out a total solution for office fit out --- space planning, floor layout, 3D rendering, implementation and construction, commissioning and testing. This includes architectural, electrical, civil, structured cabling, plumbing, fire protection, mechanical, air conditioning system installation, custom furniture and workstation systems, and other related services. We are a one-stop shop for all your office needs.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#w9" aria-expanded="true" aria-controls="w9">
			        <span class="animate-target me-2">Are you a VAT-registered company?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="w9" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, as mandated by the Philippine law. A person or entity that offers sale of goods or properties or services should be VAT-registered.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#w10" aria-expanded="true" aria-controls="w10">
			        <span class="animate-target me-2">Do you honor VAT-exempt companies?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="w10" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, provided they present a copy of their certification.</div>
			    </div>
			  </div>


          	 </div><!--end accordion-->


          	 <h5 id="quality" style="scroll-margin-top: 100px" class="mb-1 mt-5">Product Quality</h5>
    	
          	 <div class="accordion accordion-alt-icon" >

          	 	<div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#q1" aria-expanded="true" aria-controls="q1">
			        <span class="animate-target me-2">How durable are your products?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="q1" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">The durability of furniture varies according to the material used for making it. Metal furniture is more durable compared to wooden and plastic furniture. All our products are of great quality but its durability would mainly depend on its usage and maintenance.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#q2" aria-expanded="true" aria-controls="q2">
			        <span class="animate-target me-2">How can you assure that the installation of workstation (panels, tables, chairs, etc.) is being done humanely?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="q2" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">We watch the safety of our team. There are protective measures we enforced to ensure that accident, injury or death does not occur in the work place during the course of installation.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#q3" aria-expanded="true" aria-controls="q3">
			        <span class="animate-target me-2">Can workstations be installed by our own technical team?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="q3" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, although any damages incurred during installation caused by service agents other than that of Jecams are not included in the warranty.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#q4" aria-expanded="true" aria-controls="q4">
			        <span class="animate-target me-2">Can your furniture (e.g. chairs and tables) be assembled by our technical team instead of Jecams’?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="q4" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, although any damages incurred during assembly caused by service agents other than that of Jecams are not included in the warranty.</div>
			    </div>
			  </div>


			  </div><!--end accordion-->



			  <h5 id="quotation" style="scroll-margin-top: 100px" class="mb-1 mt-5">Product Quotation</h5>
    	
          	 <div class="accordion accordion-alt-icon" >

          	 	<div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#qq1" aria-expanded="true" aria-controls="qq1">
			        <span class="animate-target me-2">Why should we buy from you?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="qq1" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">We are committed to producing quality products and providing exceptional services. Our team also provides great after-sales support.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#qq2" aria-expanded="true" aria-controls="qq2">
			        <span class="animate-target me-2">How do you send the quotation?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="qq2" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">We send it through email as a PDF file. But you can simply approve the quotation by replying to the email with your confirmation.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#qq3" aria-expanded="true" aria-controls="qq3">
			        <span class="animate-target me-2">Can we still ask for further discount even if the quotation was already generated for us?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="qq3" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, but it will be subjected to management’s approval.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#qq4" aria-expanded="true" aria-controls="qq4">
			        <span class="animate-target me-2">How can we signify our engagement with your products and services?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="qq4" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">By signing on the conforme part of the quotation which would mean you have read, understood and agreed with our terms and conditions.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#qq5" aria-expanded="true" aria-controls="qq5">
			        <span class="animate-target me-2">Can you send us a more detailed / itemized quotation?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="qq5" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Bill of Materials (BOM) will be sent after we received your confirmation or your Purchase Order.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#qq6" aria-expanded="true" aria-controls="qq6">
			        <span class="animate-target me-2">Is it possible to be assisted by 2 or 3 sales executives?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="qq6" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, especially for fit out solution. The project is usually divided into two components. One agent will handle the supplies and one will handle the actual fit out.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#qq7" aria-expanded="true" aria-controls="qq7">
			        <span class="animate-target me-2">Does your quotation includes VAT?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="qq7" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Yes, but we honor VAT-exempt companies provided they present a valid certification.</div>
			    </div>
			  </div>


			  </div><!--end accordion-->


			  <h5 id="pricing" style="scroll-margin-top: 100px" class="mb-1 mt-5">Pricing</h5>
    	
          	 <div class="accordion accordion-alt-icon" >

          	 	<div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#pp1" aria-expanded="true" aria-controls="pp1">
			        <span class="animate-target me-2">Why do you impose penalty for late payments?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="pp1" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Penalty is imposed to encourage timely payments.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#pp2" aria-expanded="true" aria-controls="pp2">
			        <span class="animate-target me-2">Do you provide discounts?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="pp2" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Standard discounts apply except for bulk orders.</div>
			    </div>
			  </div>

			   </div><!--end accordion-->


			   <h5 id="delivery" style="scroll-margin-top: 100px" class="mb-1 mt-5">Delivery</h5>
    	
          	 <div class="accordion accordion-alt-icon" >

          	 	<div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#dd1" aria-expanded="true" aria-controls="dd1">
			        <span class="animate-target me-2">How much do you charge for delivery?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="dd1" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">If it’s within Metro Manila, delivery is free of charge but if it’s in provincial areas, a forwarder suggested and chosen by the client shall make the actual delivery. Therefore, it’s up to the forwarder how much it will charge the client. The responsibility over the items will be then transferred to the forwarder.</div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#dd2" aria-expanded="true" aria-controls="dd2">
			        <span class="animate-target me-2">What is the delivery timeframe?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="dd2" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">For Standard Items, delivery shall be made within a period of 10-15 working days upon receipt of the purchase order, down payment and complete specifications. For Indent Items, it can be within a period of 45-60 working days.</div>
			    </div>
			  </div>

			   </div><!--end accordion-->


			   <h5 id="payment" style="scroll-margin-top: 100px" class="mb-1 mt-5">Payment</h5>
    	
          	 <div class="accordion accordion-alt-icon" >

          	 	<div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#pay1" aria-expanded="true" aria-controls="pay1">
			        <span class="animate-target me-2">What are the terms of payment you offer?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="pay1" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">
			      	<p>We have flexible payment terms that we offer:</p>
			      	<ul>
			      		<li>Cash on Delivery (COD)</li>
			      		<li>50% Down Payment and 50% Payment upon Completion of Delivery</li>
			      		<li>Progressive Billing (for fit out projects)</li>
			      		<li>Payment 15 days after invoice date</li>
			      		<li>Payment 30 days after invoice date</li>
			      	</ul>
			      </div>
			    </div>
			  </div>

			  <div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#pay2" aria-expanded="true" aria-controls="pay2">
			        <span class="animate-target me-2">What are the payment options that you have?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="pay2" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">You can pay through cash, check, bank deposit and online bank transfer.</div>
			    </div>
			  </div>

			   </div><!--end accordion-->


			   <h5 id="indent" style="scroll-margin-top: 100px" class="mb-1 mt-5">Indent Items</h5>
    	
          	 <div class="accordion accordion-alt-icon" >

          	 	<div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#i1" aria-expanded="true" aria-controls="i1">
			        <span class="animate-target me-2">Is there a shorter lead time for indent items?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="i1" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">To properly set the expectation, the standard timeframe is 30-45 days, but we always try to expedite it to meet our client’s deadline.</div>
			    </div>
			  </div>

			   </div><!--end accordion-->

			 <h5 id="maintain" style="scroll-margin-top: 100px" class="mb-1 mt-5">Furniture Maintenance</h5>
    	
          	 <div class="accordion accordion-alt-icon" >

          	 	<div class="accordion-item">
			    <h3 class="accordion-header" id="headingTwo">
			      <button type="button" class="accordion-button animate-underline" data-bs-toggle="collapse" data-bs-target="#m1" aria-expanded="true" aria-controls="m1">
			        <span class="animate-target me-2">Can you give us tips on how to maintain furniture so it would always look as good as new?</span>
			      </button>
			    </h3>
			    <div class="accordion-collapse collapse show" id="m1" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
			      <div class="accordion-body">Please visit our <a href="/blogs">blog page </a>for tips on how to properly care for your furniture.</div>
			    </div>
			  </div>

			   </div><!--end accordion-->

          </div>


          <!-- Sticky sidebar that turns into offcanvas on screens < 992px wide (lg breakpoint) -->
          <aside class="col-lg-2 col-xl-2 offset-xl-1" style="margin-top: -115px; border-left:1px solid #f2f2f2">
            <div class="offcanvas-lg offcanvas-end sticky-lg-top ps-lg-4 ps-xl-0" id="blogSidebar">
              <div class="d-none d-lg-block" style="height: 115px"></div>
              <div class="offcanvas-header py-3">
                <!--<h5 class="offcanvas-title">Options</h5> -->
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#blogSidebar" aria-label="Close"></button>
              </div>
              <div class="offcanvas-body d-block pt-2 py-lg-0">
              	<h6>Related Topics</h6>
                <div class="list-group list-group-borderless">
				  <a class="list-group-item list-group-item-action animate-slide-down"  href="#general">General Questions</a>
				  <a class="list-group-item list-group-item-action animate-slide-down"  href="#fitout">Fit-out solutions</a>
				  <a class="list-group-item list-group-item-action animate-slide-down"  href="#chairs">Chairs</a>
				  <a class="list-group-item list-group-item-action animate-slide-down"  href="#product">Product</a>
				  <a class="list-group-item list-group-item-action animate-slide-down"  href="#warranty">Product Warranty</a>
				  <a class="list-group-item list-group-item-action animate-slide-down"  href="#quality">Product Quality</a>
				   <a class="list-group-item list-group-item-action animate-slide-down"  href="#quotation">Product Quotation</a>
				   <a class="list-group-item list-group-item-action animate-slide-down"  href="#pricing">Pricing</a>
				   <a class="list-group-item list-group-item-action animate-slide-down"  href="#delivery">Delivery</a>
				   <a class="list-group-item list-group-item-action animate-slide-down"  href="#payment">Payment</a>
				   <a class="list-group-item list-group-item-action animate-slide-down"  href="#indent">Indent Items</a>
				   <a class="list-group-item list-group-item-action animate-slide-down"  href="#maintain">Furniture maintenance</a>
				</div>


              </div>
            </div>
          </aside>

      </div>

</section>





@endsection


@section('sidebar-mobile')

  <!-- Blog sidebar offcanvas toggle that is visible on screens < 992px wide (lg breakpoint) -->
    <button type="button" class="fixed-bottom z-sticky w-100 btn btn-lg btn-dark border-0 border-top border-light border-opacity-10 rounded-0 pb-4 d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#blogSidebar" aria-controls="blogSidebar" data-bs-theme="light">
      <i class="ci-sidebar fs-base me-2"></i>
      topics
    </button>

@endsection