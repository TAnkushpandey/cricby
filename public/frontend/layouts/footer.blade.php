<section id="footer" class="pt-5 pb-5 bg-black border-top">
 <div class="container-xl">
  	  <div class="row footer_1 row-cols-2 row-cols-sm-2 row-cols-md-4">
	   <div class="col">
	    <b class="text-white font_14 d-block mb-3">Key Series</b>
        <ul class="mb-0">
		 <li><a class="text-white-50 link" href="#">Afghanistan v New Zealand</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">Scotland vs Australia</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">Pakistan vs Bangladesh</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">England vs Sri Lanka</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">West Indies vs South Africa</a></li>
		</ul>	   
	   </div>
	   <div class="col">
	   <b class="text-white font_14 d-block mb-3">Quick Links</b>
        <ul class="mb-0">
		 <li><a class="text-white-50 link" href="#">Road to Future</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">Timeout</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">TimeOut Hindi</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">Hindi Videos</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">ICC Rankings</a></li>
		</ul>	   
	   </div>
	   <div class="col">
	   <b class="text-white font_14 d-block mb-3">Follow Cricket News</b>
        <ul class="mb-0">
		 <li><a class="text-white-50 link" href="#">WhatsApp</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">Instagram</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">Twitter</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">Facebook</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">Youtube</a></li>
		</ul>	   
	   </div>
	   <div class="col">
	   <b class="text-white font_14 d-block mb-3">Cricket News Apps</b>
        <ul class="mb-0">
		 <li><a class="text-white-50 link" href="#">Android App</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">iOS App</a></li>
		 <li class="mt-4 text-white fw-bold">Cricket Sites</li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">The Cricket Monthly</a></li>
		 <li class="mt-3"><a class="text-white-50 link" href="#">Star Sports</a></li>
		</ul>	   
	   </div>
	  </div>
 </div>
</section>

<section id="footer_bottom" class="pt-3 pb-3 bg-dark">
 <div class="container-xl">
  <div class="row footer_bottom_1">
    <div class="col-md-8">
	  <div class="footer_bottom_1_left">
	    <p class="mb-0 text-white-50 font_14">© 2024 Your Website Name. All Rights Reserved | Design by <a class="col_blue fw-bold" href="http://www.templateonweb.com">TemplateOnWeb</a></p>
	  </div>
	</div>
	<div class="col-md-4">
	  <div class="footer_bottom_1_right text-end">
	   <ul class="mb-0 d-flex font_13 flex-wrap">
	    <li><a class="text-white-50 link" href="#">Terms of Use</a></li>
		<li class="mx-2 text-white-50 my-auto">|</li>
		 <li><a class="text-white-50 link" href="#">Privacy Policy</a></li>
		<li class="mx-2 text-white-50 my-auto">|</li>
		 <li><a class="text-white-50 link" href="#">About Us</a></li>
		<li class="mx-2 text-white-50 my-auto">|</li>
		 <li><a class="text-white-50 link" href="#">Contact Us</a></li>
	   </ul>
	  </div>
	</div>
  </div>  
 </div>
</section>

<!-- Video Modal -->
<div class="modal fade" id="templateVideoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="videoModalLabel">Cricket template Youtube video</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <!-- YouTube Embed -->
            <div class="ratio ratio-16x9">
               <iframe id="youtubeVideo" src="" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope" loading="lazy" allowfullscreen></iframe>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- JavaScript to pause the video when modal is closed -->
<script>
   var templateVideoModal = document.getElementById('templateVideoModal');
    templateVideoModal.addEventListener('hide.bs.modal', function () {
   var iframe = document.getElementById('youtubeVideo');
   iframe.src = ''; 
    });
   
    templateVideoModal.addEventListener('show.bs.modal', function () {
   var iframe = document.getElementById('youtubeVideo');
   iframe.src = 'https://www.youtube.com/embed/xHYMdZvV1f0?autoplay=1'; 
    });
</script>
    <script src="{{ asset('frontend/forntend_js/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/forntend_js/js/theme.min.js') }}"> </script>
    <script src="{{ asset('frontend/forntend_js/js/index.js') }}"> </script>
    <script src="{{ asset('frontend/forntend_js/js/youtube-player.js') }}"> </script>

</body>
</html>