<!-- ye header k liye hai  -->
  @include('layouts.frontend.header')
<!-- yha header end hota hai  -->
<section id="contact" class="pt-4 pb-4">
   <div class="container-xl">
      <div class="row contact_1 text-center">
         <div class="col-md-12">
            <h1>Contact Us</h1>
            <p class="mt-3 mb-0">We make ourselves better day by day, we encourage the use of technology and
               think beyond boundaries.
            </p>
         </div>
      </div>
      <div class="row row-cols-1  row-cols-sm-2 row-cols-md-3  contact_2 mt-4">
         <div class="col">
            <div class="contact_2_left bg-white rounded_10 p-4 border text-center">
               <span class="d-inline-block text-center bg_blue text-white rounded-circle fs-3"><i class="fa fa-phone"></i></span>
               <h4 class="mt-3">Phone Number</h4>
               <h6 class="mt-3"><a href="#">+91 9621435779</a></h6>
               <h6 class="mt-3 mb-0"><a href="#">+91  9451552379</a></h6>
            </div>
         </div>
         <div class="col">
            <div class="contact_2_left bg-white rounded_10 p-4 border text-center">
               <span class="d-inline-block text-center bg_blue text-white rounded-circle fs-3"><i class="fa fa-envelope"></i></span>
               <h4 class="mt-3">Email</h4>
               <h6 class="mt-3"><a href="#">cricbyall@gmail.com</a></h6>
               <h6 class="mt-3 mb-0"><a href="#">cricbyofficial@gmail.com</a></h6>
            </div>
         </div>
         <div class="col">
            <div class="contact_2_left bg-white rounded_10 p-4 border text-center">
               <span class="d-inline-block text-center bg_blue text-white rounded-circle fs-3"><i class="fa fa-phone"></i></span>
               <h4 class="mt-3">Phone Number</h4>
               <h6 class="mt-3">Hours of Operation</h6>
               <h6 class="mt-3 mb-0">10:00 - 05:00</h6>
            </div>
         </div>
      </div>
      <div class="row row-cols-1  row-cols-sm-2 row-cols-md-2  contact_2 mt-4">
         <div class="col">
            <div class="contact_2_left bg-white rounded_10 p-4 border text-center">
               <span class="d-inline-block text-center bg_blue text-white rounded-circle fs-3"><i class="fa fa-map-marker"></i></span>
               <h4 class="mt-3">London Office</h4>
               <h6 class="mt-3 mb-0">1002 – 1005 Porta DSquare 4, Ipsum Marg, Semper, Ahmedabad, <br> Gujarat 320051</h6>
            </div>
         </div>
         <div class="col">
            <div class="contact_2_left bg-white rounded_10 p-4 border text-center">
               <span class="d-inline-block text-center bg_blue text-white rounded-circle fs-3"><i class="fa fa-map-marker"></i></span>
               <h4 class="mt-3">India Office</h4>
               <h6 class="mt-3 mb-0">1002 – 1005 Porta DSquare 4, Ipsum Marg, Semper, Ahmedabad, <br> Gujarat 320051</h6>
            </div>
         </div>
      </div>
      <div class="row row-cols-1  row-cols-sm-2 row-cols-md-2 contact_3 mt-4">
         <div class="col">
            <div class="contact_3_left border p-4 rounded_10">
               <form class="row g-3 needs-validation" novalidate="">
                  <div class="col-md-6">
                     <input type="text" class="form-control" id="first Name" value="First Name" required="">
                     <div class="valid-feedback">
                        Looks good!
                     </div>
                     <div class="invalid-feedback">
                        Please provide a valid first name.
                     </div>
                  </div>
                  <div class="col-md-6">
                     <input type="text" class="form-control" id="last Name" value="Last Name" required="">
                     <div class="valid-feedback">
                        Looks good!
                     </div>
                     <div class="invalid-feedback">
                        Please provide a valid last name.
                     </div>
                  </div>
                  <div class="col-md-6">
                     <input type="text" class="form-control" id="phone" value="Phone" required="">
                     <div class="valid-feedback">
                        Looks good!
                     </div>
                     <div class="invalid-feedback">
                        Please provide a valid phone.
                     </div>
                  </div>
                  <div class="col-md-6">
                     <input type="text" class="form-control" id="email" value="Email" required="">
                     <div class="valid-feedback">
                        Looks good!
                     </div>
                     <div class="invalid-feedback">
                        Please provide a valid last email.
                     </div>
                  </div>
                  <div class="col-md-12">
                     <textarea id="message" value="Your Message (Maximum 300 words)" class="form-control form_text" required=""></textarea>
                     <div class="valid-feedback">
                        Looks good!
                     </div>
                     <div class="invalid-feedback">
                        Please provide a valid message.
                     </div>
                  </div>
                  <div class="col-12">
                     <div class="form-check font_14">
                        <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required="">
                        <label class="form-check-label" for="invalidCheck">
                        Before registration read our <a href="#">Privacy Statement</a> and <a href="#">Terms &amp; Conditions</a>
                        </label>
                        <div class="valid-feedback">
                           Looks good!
                        </div>
                        <div class="invalid-feedback">
                           You must agree before submitting.
                        </div>
                     </div>
                  </div>
                  <div class="col-12">
                     <button class="btn btn-primary button" type="submit">Send Messsage </button>
                  </div>
               </form>
            </div>
         </div>
         <div class="col">
            <div class="contact_3_right">
               <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d114964.53925916665!2d-80.29949920266738!3d25.782390733064336!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88d9b0a20ec8c111%3A0xff96f271ddad4f65!2sMiami%2C+FL%2C+USA!5e0!3m2!1sen!2sin!4v1530774403788" height="350" style="border:0; width:100%;" allowfullscreen=""></iframe>
            </div>
         </div>
      </div>
   </div>
</section>
<!-- This is use for Footer -->
@include('layouts.frontend.footer')
<!-- Footer yha end hua hai -->
