@extends('layouts.app2')


@section('css')
 <style type="text/css">
  .help-card i{
    font-size:50px;color:#2ecc71
  }
  .help-card h5{
    color:#2ecc71; text-transform: uppercase;
    margin-top:5px;
  }
  .help-card{
    background: #f1f1f1;
    padding: 20px;
    min-height: 260px;
    padding-top: 50px;
    border:1px solid #e0e0e0;
    margin-top: 15px;
  }

  .help-card:hover {
  box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.3);
  border:1px solid #2ecc71;
  background: #ffff;
}

  .help-card:hover > i{
    color: #2eb927;
  }

  .help-card:hover > h5{
    color: #2eb927;
  }

 </style>
@endsection

@section('content')

 <div class="container py-5 mb-2 mt-n2 mt-sm-1 my-md-3 my-lg-4 mb-xl-5">
        <div class="row justify-content-center">
          <div class="col-12">
            <h1 class="h2 pb-2 pb-sm-3 pb-lg-4 text-center">Help Desk</h1>
            

            <div class="row ">

                <div class="col-lg-4 col-md-6">
                  <div class="text-center help-card">
                    <i class="ci-user" style=""></i>
                    <h5>About Us</h5>
                    <p class="fs-sm">Know more about who we are, what we do and why we are trusted by more than 3,000 companies nationwide by clicking <a href="/about-us">here </a>.</p>
                  </div>
                </div>

                 <div class="col-lg-4 col-md-6">
                  <div class="text-center help-card">
                    <i class="ci-shopping-cart"></i>
                    <h5>Shop</h5>
                    <p class="fs-sm">Browse through our online catalog and choose from the widest selection of office furniture, tables, chairs, and workstations <a href="/shop">here </a>.</p>
                  </div>
                </div>


                 <div class="col-lg-4 col-md-6">
                  <div class="text-center help-card">
                    <i class="ci-image"></i>
                    <h5>Swatches</h5>
                    <p class="fs-sm">See our rich selection of swatches by following this URL: <a href="/swatches">https://www.jecams.com.ph/swatches</a></p>
                  </div>
                </div>

                <div class="col-lg-4 col-md-6">
                  <div class="text-center help-card">
                   <i class="ci-camera-2"></i>
                    <h5>Gallery</h5>
                    <p class="fs-sm">Click this link <a href="/gallery">here </a>. to see visual proofs of our work and see for yourself why we’ve earned that PCAB accreditation.</p>
                  </div>
                </div>

                 <div class="col-lg-4 col-md-6">
                  <div class="text-center help-card">
                    <i class="ci-chat"></i>
                    <h5>Testimonials</h5>
                    <p class="fs-sm">Check the list of our growing number of clients and learn why they love working with us. Follow this link: <a href="/testimonials">https://www.jecams.com.ph/testimonials</a>.</p>
                  </div>
                </div>


                 <div class="col-lg-4 col-md-6">
                  <div class="text-center help-card">
                    <i class="ci-file-text"></i>
                    <h5>Blogs</h5>
                    <p class="fs-sm">We’d like to share our thoughts and passion and we appreciate a visit to our collection of posts <a href="/blogs">here </a>.</p>
                  </div>
                </div>

           

                <div class="col-lg-4 col-md-6">
                  <div class="text-center help-card">
                   <i class="ci-star-half"></i>
                    <h5>Careers</h5>
                    <p class="fs-sm">If you are interested in being a part of a fun, dynamic team, check out our career opportunities <a href="/careers">here </a> .</p>
                  </div>
                </div>

                 <div class="col-lg-4 col-md-6">
                  <div class="text-center help-card">
                    <i class="ci-phone-call"></i>
                    <h5>Contact Us</h5>
                    <p class="fs-sm">We appreciate your feedback and we welcome any inquiry. Click <a href="/contact-us">here </a> to contact us.</p>
                  </div>
                </div>


            </div>

        </div>
    </div>
</div>
@endsection