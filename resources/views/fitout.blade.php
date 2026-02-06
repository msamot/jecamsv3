@extends('layouts.app2')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/vendor/img-comparison-slider/styles.css') }}">
<style>
    .uk-dropcap::first-letter,.uk-dropcap>p:first-of-type::first-letter{display:block;margin-right:10px;float:left;font-size:4.5em;line-height:1;margin-bottom:-2px}
</style>
@endsection

@section('content')


 <!-- Hero (Video popup) -->
      <section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-5">
        <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-4 mb-lg-5" style="max-width: 650px">
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4">FIT OUT CONTRACTOR</h1>
          <h2 class="h1 mb-0">Process of making interior spaces suitable for occupation.</h2>
          <h1 class="text-body fs-xs fw-medium text-uppercase mb-sm-4 mt-4">#PCAB ACCREDITED CONTRACTOR</h1>
        </div>
        <div class="position-relative">
          

            <!-- Horizontal (default) image comparison slider -->
            <img-comparison-slider class="focus-none text-white rounded-4" style="--divider-width: .125rem; --divider-color: currentColor">
              <figure slot="first">
                <img src="{{ asset('assets/img/image-comparison-slider/before.jpg') }}" alt="Image before">
                <figcaption class="badge position-absolute top-50 start-0 translate-middle-y fs-sm bg-white text-dark rounded px-3 py-2 ms-3 ms-sm-4">Before</figcaption>
              </figure>
              <figure slot="second">
                <img src="{{ asset('assets/img/image-comparison-slider/after.jpg') }}" alt="Image after">
                <figcaption class="badge position-absolute top-50 end-0 translate-middle-y fs-sm bg-white text-dark rounded px-3 py-2 me-3 me-sm-4">After</figcaption>
              </figure>
              <div slot="handle" style="width: 42px">
                <svg class="text-white border border-dark rounded-circle" width="42" height="42" viewBox="0 0 42 42" xmlns="http://www.w3.org/2000/svg">
                  <g>
                    <circle fill="currentColor" cx="21" cy="21" r="21"></circle>
                  </g>
                  <path fill="#222934" d="M25.5019 19.7494H15.9147V15.9146L11.1211 20.7081L15.9147 25.5017V21.6669H25.5019V25.5017L30.2955 20.7081L25.5019 15.9146V19.7494Z"></path>
                </svg>
              </div>
            </img-comparison-slider>


        </div>
      </section>

      <section  class="container pt-0 mt-1 mt-sm-2 mt-md-4 mt-lg-5 mb-5">
            
         <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-4 mb-lg-5" style="max-width: 650px">
          
          <h2 class="h3 mb-0">Revolutionizing the way we work</h2>
         
        </div>

        <div class="row">

            <div class="col-md-6 mb-sm-5">

                <p style="text-align: justify;text-indent: 30px;">Steelcase (a metal office furniture company in Michigan, USA) teamed up with IPSOS Group (a global market research and consulting firm with worldwide headquarter in Paris, France) and conducted a survey among 10,500 workers in Europe, North America and Asia about the correlation between employees’ satisfaction with their work environment and their level of engagement.</p>

                <p style="text-align: justify;text-indent: 30px;">It was found out that only 11% of respondents were highly satisfied and they were also the most highly engaged. They agree that their workplace allows them to:</p>


                <!-- Bar chart: Multiple bars of different color + Legend -->
                <div id="myChart" style="min-width: 310px; height: 300px; margin-top: 10px;"></div>

                <p style="font-size:11px"><strong>LEGENDS</strong></p>
                <p style="font-size:11px;margin-bottom: 0px;">1. concentrate easily</p>
                <p style="font-size:11px;margin-bottom: 0px;">2. freely express and share ideas</p>
                <p style="font-size:11px;margin-bottom: 0px;">3. work in teams without being interrupted</p>
                <p style="font-size:11px;margin-bottom: 0px;">4. choose where to work within the office, based on their task</p>
                <p style="font-size:11px;margin-bottom: 0px;">5. feel relaxed, calm</p>
                <p style="font-size:11px;margin-bottom: 0px;">6. feel a sense of belonging to their company and its culture</p>

            </div>
            <div class="col-md-6">
                <p style="text-align: justify;text-indent: 30px;">Good office design will directly influence employee morale and engagement with your business. It affects employees’ health, well-being and productivity in the workplace.</p>

                <p style="text-align: justify;text-indent: 30px;">For many companies, it’s hard to find a balance between an open space and enclosed, private spaces. You have to think carefully about how you want to design your space. Open-office plans are great for facilitating collaboration and transparency but this setup also make privacy and focus a real challenge. The struggle now comes down to providing a workplace that employees are happy coming to.</p>

                <p style="text-align: justify;text-indent: 30px;">At <b>Jecams Inc.</b>, we carry out a total solution for office fit out - space planning, floor layout, 3D rendering, implementation and construction, commissioning and testing. That’s why we setup a dedicated team to handle everything from start to finish. We also collaborate with clients to ensure that we deliver an office space that will work best for their employees and appropriate to their requirement and budget.</p>

                <p style="text-align: justify;text-indent: 30px;">Once we know what will inspire people, we can create a workplace where people can flourish. Designing and fitting out attractive offices is what we are delighted to help you with.</p>
            </div>

        </div>

      </section>



       <section class="pb-5 my-xxl-3" style="background:#f2f2f2">

          <section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-8">
            <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-4 mb-lg-8" style="max-width: 850px">
              <h2 class="h3 mb-2">Fit Out Construction Solutions</h2>
              <p>A well planned and properly organized office helps in increasing productivity and performance of employees and thereby helps in expanding your business. Commercial office fit outs maximize the use of the free space and
hence uses it in the best way possible.</p>
            </div>
          </section>

         <div class="container position-relative z-2 py-5 my-xxl-3">
            <div class="row">
                <div class="col-md-4">
                    <div class="card text-center mb-sm-1">
                      <div class="card-body">
                        <img src="{{ asset('assets/img/fitout/interior-office-fit-out.png')}}">
                        <p class="card-text fs-sm">It will give people a nice impression of your company; it might even help them push through with the partnership with you. A good office layout plus organized working area is equal to the trust of the people that you will be working with.</p>
                       
                      </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center mb-sm-1">
                      <div class="card-body">
                        <img src="{{ asset('assets/img/fitout/interior-fit-out-philippines.png')}}">
                        <p class="card-text fs-sm">We will maximize your space with the best designs that we have which will surely give you an excellent look of your office. Individuals or employees can now work seamlessly and concentrate effectively at large, it simply presents a sustainable and economic solution that can help a business, regardless of its size to make the most out of the available space.</p>
                       
                      </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center mb-sm-1">
                      <div class="card-body">
                        <img src="{{ asset('assets/img/fitout/commercial-office-fit-out-companies.png')}}">
                        <p class="card-text fs-sm">We ensure that our design reflects your business and that it will surely suit your style. We will not let you down when it comes to our products. Providing you the great services, delivered.</p>
                       
                      </div>
                    </div>
                </div>
            </div>
         </div>

       </section>

       <section class="pb-0 my-xxl-3">
        <div class="container position-relative z-2 py-5 my-xxl-3">
             <div class="row">
                <div class="col-md-6">
                    <p class="uk-dropcap"><b>Jecams Inc.</b> set-up a dedicated team to design, space plan and implement office fit out. The team is composed of experienced professional worker in their respective field, that is, architectural and engineering design and implementation. Thru collaborative process with our client, we are able to create workplace appropriate to your company’s individual office design requirements and budget.</p>
                    <div class="row">
                        <div class="col-4">
                            <img src="{{ asset('assets/img/fitout/office-production-and-installation.png')}}">
                        </div>
                         <div class="col-8">
                            <h6 class="mb-0">Expert in production and installation</h6>
                            <p>of modular furniture such as workstations,customize tables, reception counter,office sofa, chairs and other ‘loose’ furniture. We have the complete range of services, from furniture design, production, logistics and site installation.</p>
                        </div>
                    </div>
                    <hr class="my-0 my-md-2 my-lg-4">
                    <div class="row">
                         <div class="col-8 mt-sm-3">
                            <h6 class="mb-0 ">Offering fast turnaround</h6>
                            <p>quality workmanship at reasonable price. We pride ourselves on delivering exceptional service and value for money.</p>
                        </div>
                        <div class="col-4">
                            <img src="{{ asset('assets/img/fitout/office-furniture-deliveries.png')}}">
                        </div>
                        
                    </div>

                </div>
                <div class="col-md-6">
                    <div class="p-5 pt-md-0 pt-lg-0">
                        <h6>On-site Construction and Installation may include:</h6>
                        <ul class="list-unstyled">
                            <li class="fs-sm"><i class="ci-check-circle" style="color:red"></i> Flooring and suspended ceilings.</li>
                            <li class="fs-sm"><i class="ci-check-circle" style="color:red"></i> Distribution of mechanical and electrical services.</li>
                            <li class="fs-sm"><i class="ci-check-circle" style="color:red"></i> Installation of offices.</li>
                            <li class="fs-sm"><i class="ci-check-circle" style="color:red"></i> Installation of facilities like meeting rooms, board rooms, conference rooms. Fitting out reception areas.</li>
                            <li class="fs-sm"><i class="ci-check-circle" style="color:red"></i> Internal surface finishes.</li>
                            <li class="fs-sm"><i class="ci-check-circle" style="color:red"></i> Installation of workstation with convenience outlet.</li>
                            <li class="fs-sm"><i class="ci-check-circle" style="color:red"></i> Installation of special lighting.</li>
                            <li class="fs-sm"><i class="ci-check-circle" style="color:red"></i> Installation of ICT equipment.</li>
                            <li class="fs-sm"><i class="ci-check-circle" style="color:red"></i> Installation of audio visual equipment.</li>
                            <li class="fs-sm"><i class="ci-check-circle" style="color:red"></i> Fit out of pantry/kitchen areas.</li>
                            <li class="fs-sm"><i class="ci-check-circle" style="color:red"></i> Blinds and Final finishes.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
       </section>


       <!-- Values (Carousel of icon boxes) -->
       <section style="background:#f2f2f2">


         <section class="container pt-5 pb-5 mt-1 mt-sm-2 mt-md-4 mt-lg-8">
            <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-0 mb-lg-8" style="max-width: 850px">
              <h2 class="h3 mb-2">Our Commitments</h2>
              <p>Our passion for providing the best products for our clients extends to giving them the best services. We understand that accurate planning, coordination and implementation of activity sequencing in interior works and design, installation and construction can fundamentally affect the final result of the project. With our recent accreditation on PCAB (Philippine Contractors Accreditation Board) , we offer office fit out, renovation and turnkey projects delivering simplicity of transaction and productivity to our clients.Jecams Inc. office fit out solution may include the following Services:</p>
            </div>
          </section>


         <div class="container position-relative z-2 py-5 my-xxl-3 pt-0">
    <div class="row d-flex justify-content-center mb-5 g-1 align-items-stretch">
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/site-inspection.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">Site Inspection</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/space-planning.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">Space Planning</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/floor-plan.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">Floor Plan</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/3d-rendering-design.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">3D Rendering Design</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/material-and-labor-cost-estimate.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">Material and Labor Cost Estimate</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/blue-print-with-sign-and-seal-of-professional-worker.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">Blueprint with Sign and Seal of Professional Worker</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/mobilisation-and-demolition-of-materials.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">Mobilization and Demobilization of Materials</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/permit-aquisition.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">Permit Acquisition</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/construction-and-installation.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">Construction and Installation</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/commissioning-and-testing.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">Commissioning and Testing</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/turnover-and-warranty.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">Turnover and Warranty</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-2">
            <div class="card text-center mb-sm-1 h-100">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/img/fitout/svg/post-turnover-services.svg')}}" style="width:100px">
                    <p class="fs-sm mt-auto">Post Turnover Services</p>
                </div>
            </div>
        </div>
    </div>
</div>


      </section>

      <section class="container pt-5 mt-1 mt-sm-2 mt-md-4 mt-lg-8 mb-5">
            <div class="text-center pb-2 pb-sm-3 pb-lg-0 pb-xxl-2 mx-auto mb-4 mb-lg-8" style="max-width: 850px">
              <h2 class="h3 mb-2">We believe in good design workplace</h2>
              <p>Can elevate morale and improve productivity of people and promote the image of the company.
We strive to be a customer service oriented company with transparency in every transaction. We concentrate on
developing an understanding of a client’s specific requirements rather than offering a conventional office design.</p>
            </div>
      


        <!-- Grid -->
        <div class="row g-4 g-sm-3 g-lg-4 mb-xxl-3">
          <div class="col-sm-5 d-flex flex-column gap-4 gap-sm-3 gap-lg-4">
             <!-- Item -->
            <div>

                <a class="hover-effect-opacity ratio d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/home/furniture/gallery/02-a.jpg')}}" style="--cz-aspect-ratio:  calc(529 / 526 * 100%)" data-glightbox data-gallery="image">
                  <div class="hover-effect-target position-absolute d-flex flex-column align-items-center top-0 start-0 w-100 h-100 z-2 text-white opacity-0 p-4">
                    <i class="ci-zoom-in fs-2 position-absolute top-50 translate-middle-y"></i>
                    <span class="fs-sm fw-medium text-center mt-auto"></span>
                  </div>
                  <span class="hover-effect-target position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-25 opacity-0 z-1"></span>
                  <img src="{{asset('assets/img/home/furniture/gallery/02-a.jpg')}}" alt="Image">
                </a>

            </div>

             <!-- Item -->
             <div>

                <a class="hover-effect-opacity ratio d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/home/furniture/gallery/01-a.jpg')}}" style="--cz-aspect-ratio: calc(529 / 526 * 100%)" data-glightbox data-gallery="image">
                  <div class="hover-effect-target position-absolute d-flex flex-column align-items-center top-0 start-0 w-100 h-100 z-2 text-white opacity-0 p-4">
                    <i class="ci-zoom-in fs-2 position-absolute top-50 translate-middle-y"></i>
                    <span class="fs-sm fw-medium text-center mt-auto"></span>
                  </div>
                  <span class="hover-effect-target position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-25 opacity-0 z-1"></span>
                  <img src="{{asset('assets/img/home/furniture/gallery/01-a.jpg')}}" alt="Image">
                </a>

            </div>
           
           
          </div>
          <div class="col-sm-7 d-flex flex-column gap-4 gap-sm-3 gap-lg-4">

            <!-- Item -->

            <div>

                <a class="hover-effect-opacity ratio d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/home/furniture/gallery/03-a.jpg')}}" style="--cz-aspect-ratio: calc(664 / 746 * 100%)" data-glightbox data-gallery="image">
                  <div class="hover-effect-target position-absolute d-flex flex-column align-items-center top-0 start-0 w-100 h-100 z-2 text-white opacity-0 p-4">
                    <i class="ci-zoom-in fs-2 position-absolute top-50 translate-middle-y"></i>
                    <span class="fs-sm fw-medium text-center mt-auto"></span>
                  </div>
                  <span class="hover-effect-target position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-25 opacity-0 z-1"></span>
                  <img src="{{asset('assets/img/home/furniture/gallery/03-a.jpg')}}" alt="Image">
                </a>

            </div>

            <!-- Item -->

            <div>

                <a class="hover-effect-opacity ratio d-flex rounded-4 overflow-hidden" href="{{asset('assets/img/home/furniture/gallery/04-a.jpg')}}" style="--cz-aspect-ratio: calc(365 / 746 * 100%)" data-glightbox data-gallery="image">
                  <div class="hover-effect-target position-absolute d-flex flex-column align-items-center top-0 start-0 w-100 h-100 z-2 text-white opacity-0 p-4">
                    <i class="ci-zoom-in fs-2 position-absolute top-50 translate-middle-y"></i>
                    <span class="fs-sm fw-medium text-center mt-auto"></span>
                  </div>
                  <span class="hover-effect-target position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-25 opacity-0 z-1"></span>
                  <img src="{{asset('assets/img/home/furniture/gallery/04-a.jpg')}}" alt="Image">
                </a>

            </div>

          </div>
        </div>


      </section>



@endsection



@section('js-footer')
<script src="{{ asset('assets/vendor/img-comparison-slider/index.js') }}"></script>
<!--
<script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script defer src="https://code.highcharts.com/highcharts.js"></script>
@endsection

@section('js-sub-footer')

<script defer type="text/javascript">
        $(function () {
            Highcharts.chart('myChart', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: ''
                },
                subtitle: {
                    text: ''
                },
                xAxis: {
                    type: 'category'
                },
                yAxis: {
                    title: {
                        text: ''
                    }

                },
                legend: {
                    enabled: false
                },
                plotOptions: {
                    series: {
                        borderWidth: 0,
                        dataLabels: {
                            enabled: true,
                            format: '{point.y:.1f}%'
                        }
                    }
                },
                tooltip: {
                    headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                    pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> of total<br/>'
                },
                series: [{
                    name: 'Results',
                    colorByPoint: true,
                    data: [{
                        name: '1',
                        y: 98,
                        drilldown: null
                    }, {
                        name: '2',
                        y: 97,
                        drilldown: null
                    }, {
                        name: '3',
                        y: 95,
                        drilldown: null
                    }, {
                        name: '4',
                        y: 88,
                        drilldown: null
                    }, {
                        name: '5',
                        y: 95,
                        drilldown: null
                    }, {
                        name: '6',
                        y: 97,
                        drilldown: null
                    }]
                }],

            });
        });
    </script>

@endsection