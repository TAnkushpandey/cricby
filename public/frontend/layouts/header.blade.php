<!DOCTYPE html>
<html lang="en">
   <head>
      <meta name="robots" content="noindex,nofollow" />
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>CricBy</title>
      
    <link href="{{ asset('frontend/forntend_cs/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/forntend_cs/fonts/css/fontawesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/forntend_cs/fonts/css/brands.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/forntend_cs/fonts/css/solid.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/forntend_cs/css/global.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/forntend_cs/css/index.css') }}" rel="stylesheet">
      
      <!-- <link href="css/bootstrap.min.css" rel="stylesheet" > -->
      <!-- <link href="fonts/css/fontawesome.min.css" rel="stylesheet" > -->
      <!-- <link href="fonts/css/brands.min.css" rel="stylesheet" /> -->
      <!-- <link href="fonts/css/solid.min.css" rel="stylesheet" /> -->
      <!-- <link href="css/global.css" rel="stylesheet"> -->
      <!-- <link href="css/index.css" rel="stylesheet"> -->
      <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
      <!-- <link href="css/flag-icons.css" rel="stylesheet"> -->
      <link rel="stylesheet" href="{{ asset('assets/forntend/css/flag-icons.css') }}">
      <meta name="google-site-verification" content="N0bQF5nVmB8sxtaHOhnCtkoKBILrRBr5kMdoM5gzGxQ" />
   </head>
   <body class="bg-light">
      <section id="header">
         <nav class="navbar navbar-expand-lg navbar-light w-100">
            <div class="container-xl">
               <a class="d-flex p-2" href="index.html">
                  <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" style="fill: rgb(255 255 255);transform: ;msFilter: ;">
                     
                     <path d="m3.67 16.26.54.53-.62.61a9 9 0 0 0 .84 1.11L18.51 4.42a10.93 10.93 0 0 0-1.1-.83l-.62.61-.53-.53.48-.48A10 10 0 0 0 3.2 16.74zM14.86 5.07l.53.53L14 7l-.53-.53zm-2.79 2.8.52.53-1.39 1.4-.53-.53zm-2.8 2.8.53.53-1.4 1.39-.53-.53zm-2.8 2.79L7 14l-1.4 1.4-.53-.53zm.12 6.95.62-.61.53.53-.48.48A10 10 0 0 0 20.8 7.26l-.47.48-.54-.53.62-.61a9 9 0 0 0-.84-1.11L5.49 19.58a10.93 10.93 0 0 0 1.1.83zM18.4 8.61l.53.53-1.4 1.4L17 10zm-2.8 2.8.53.53-1.4 1.39-.53-.53zm-2.8 2.79.53.53-1.39 1.4-.54-.53zM10 17l.53.53-1.4 1.4-.53-.53z">
                         
                     </path>
                  </svg>
                  
                  <b class="fs-4 col_orange ps-1">CricBy</b>
               </a>
               <button class="navbar-toggler offcanvas-nav-btn  ms-auto me-3" type="button">

               <!-- <img src="image/icons-svg/list.svg" width="40" height="40" alt="Open TemplateOnweb website menu"/> -->
               <!-- <img src="{{ asset('assets/forntend/image/icons-svg/list.svg') }}" width="40" height="40" alt="Open TemplateOnweb website menu"/> -->
               
               </button>
               <div class="offcanvas offcanvas-start offcanvas-nav" style="width: 20rem">
                  <div class="offcanvas-header shadow">
                     <a class="d-flex p-2" href="index.html">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" style="fill: rgb(255 255 255);transform: ;msFilter: ;">
                           <path d="m3.67 16.26.54.53-.62.61a9 9 0 0 0 .84 1.11L18.51 4.42a10.93 10.93 0 0 0-1.1-.83l-.62.61-.53-.53.48-.48A10 10 0 0 0 3.2 16.74zM14.86 5.07l.53.53L14 7l-.53-.53zm-2.79 2.8.52.53-1.39 1.4-.53-.53zm-2.8 2.8.53.53-1.4 1.39-.53-.53zm-2.8 2.79L7 14l-1.4 1.4-.53-.53zm.12 6.95.62-.61.53.53-.48.48A10 10 0 0 0 20.8 7.26l-.47.48-.54-.53.62-.61a9 9 0 0 0-.84-1.11L5.49 19.58a10.93 10.93 0 0 0 1.1.83zM18.4 8.61l.53.53-1.4 1.4L17 10zm-2.8 2.8.53.53-1.4 1.39-.53-.53zm-2.8 2.79.53.53-1.39 1.4-.54-.53zM10 17l.53.53-1.4 1.4-.53-.53z"></path>
                        </svg>
                        <b class="fs-4 col_orange ps-1">Cricket News</b>
                     </a>
                     
                     <!-- <img src="{{ asset('assets/forntend/image/icons-svg/x.svg') }}" width="40" height="40" class="ms-auto" data-bs-dismiss="offcanvas" aria-label="Close" alt="Close TemplateOnweb website menu"/> -->
                     <!-- <img src="image/icons-svg/x.svg" width="40" height="40" class="ms-auto" data-bs-dismiss="offcanvas" aria-label="Close" alt="Close TemplateOnweb website menu"/> -->
                  </div>
                  <div class="offcanvas-body pt-0 align-items-center">
                     <ul class="navbar-nav align-items-lg-center ms-auto">
                        <li class="nav-item"> 
                           <a class="nav-link dropdown-toggle active" href="index.html" title="Visit home page">
                           Home
                           </a>
                        </li>

                        <li class="nav-item dropdown">
                           <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Click to see Html website templates category">
                           Live Scores 
                           
                           <!-- <img src="image/icons-svg/chevron-down.svg" width="15" height="15" alt="Submenu open/close icon"> -->

                           <!-- <img src="{{ asset('assets/forntend/image/icons-svg/chevron-down.svg') }}" width="15" height="15" alt="Submenu open/close icon"> -->

                           </a>

                           
                           <div class="dropdown-menu dropdown-menu-xxl tow_category">
                              <div class="columns">
                                 <ul>
                                    <li class="column-item d-flex justify-content-start">
                                       <a href="live.html" class="ps-2 my-auto">Live Score </a>
                                    </li>
                                    <li class="column-item d-flex justify-content-start">
                                       <a href="commentry.html" class="ps-2 my-auto">Commentary</a>
                                    </li>
                                    <li class="column-item d-flex justify-content-start">
                                       <a href="scorecard.html" class="ps-2 my-auto">Scorecard</a>
                                    </li>
                                    <li class="column-item d-flex justify-content-start">
                                       <a href="scorecard.html" class="ps-2 my-auto">Score Board</a>
                                    </li>
                                 </ul>
                              </div>
                           </div>
                        </li>

                        <li class="nav-item dropdown drop_border">
                           <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Click to see Blogs category">
                           State League
                           
                           
                           <!-- <img src="image/icons-svg/chevron-down.svg" width="15" height="15" alt="Submenu open/close icon"> -->
                           
                           <!-- <img src="{{ asset('assets/forntend/image/icons-svg/chevron-down.svg') }}" width="15" height="15" alt="Submenu open/close icon"> -->

                           
                        
                        </a>
                           <ul class="dropdown-menu shadow drop_1 shadow">
                              <li><a class="dropdown-item" href="#">League</a></li>
                              <li class="dropdown-submenu dropend">
                                 <a class="dropdown-item dropdown-toggle border-0" href="javascript:void(0);">India 
                                    <!-- <img src="image/icons-svg/chevron-right.svg" width="15" height="15"> -->
                                    <!-- <img src="{{ asset('assets/forntend/image/icons-svg/chevron-down.svg') }}" width="15" height="15"> -->
                                 </a>
                                 <ul class="dropdown-menu">
                                    <li>
                                       <a class="dropdown-item" href="#">IPL</a>
                                    </li>
                                    <li>
                                       <a class="dropdown-item border-0" href="#">WPL</a>
                                    </li>
                                 </ul>
                              </li>
                              <li class="dropdown-submenu dropend">
                                 <a class="dropdown-item dropdown-toggle border-0" href="javascript:void(0);">Australia    
                                    <!-- <img src="image/icons-svg/chevron-right.svg" width="15" height="15"> -->
                                    <!-- <img src="{{ asset('assets/forntend/image/icons-svg/chevron-right.svg') }}"  width="15" height="15"> -->
                                 </a>
                                 <ul class="dropdown-menu">
                                    <li>
                                       <a class="dropdown-item" href="#">BBL</a>
                                    </li>
                                    <li>
                                       <a class="dropdown-item border-0" href="#">WBBL</a>
                                    </li>
                                 </ul>
                              </li>
                              <li class="dropdown-submenu dropend">
                                 <a class="dropdown-item dropdown-toggle border-0" href="javascript:void(0);">Pakistan     
                                    <!-- <img src="image/icons-svg/chevron-right.svg" width="15" height="15"> -->
                                 
                                    <!-- <img src="{{ asset('assets/forntend/image/icons-svg/chevron-right.svg') }}" width="15" height="15"> -->
                              </a>
                                 <ul class="dropdown-menu">
                                    <li>
                                       <a class="dropdown-item border-0" href="#">PSL</a>
                                    </li>
                                 </ul>
                              </li>
                              <li class="dropdown-submenu dropend">
                                 <a class="dropdown-item dropdown-toggle border-0" href="javascript:void(0);">England 
                                    
                                    <!-- <img src="image/icons-svg/chevron-right.svg" width="15" height="15"></a> -->
                                    <!-- <img src="{{ asset('assets/forntend/image/icons-svg/chevron-right.svg') }}" width="15" height="15"></a> -->
                                 <ul class="dropdown-menu">
                                    <li>
                                       <a class="dropdown-item border-0" href="#">EPL</a>
                                    </li>
                                 </ul>
                              </li>
                           </ul>
                        </li>

                        <li class="nav-item dropdown drop_border">
                           <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                              Ranking
                              
                              <!-- <img src="image/icons-svg/chevron-down.svg" width="15" height="15" alt="Submenu open/close icon"> -->

                              <!-- <img src="{{ asset('assets/forntend/image/icons-svg/chevron-down.svg') }}" width="15" height="15" alt="Submenu open/close icon"> -->
                           </a>
                           
                           
                           <ul class="dropdown-menu drop_1 shadow" aria-labelledby="navbarDropdown">
                               
                                <li>
                                  <a class="dropdown-item" href="ranking/icc_ranking_men.php"> ICC Ranking-Men </a>
                                  <!--T20 Ranking-->
                                  <!--ODI Ranking-->
                                  <!--TEST Ranking-->
                                </li>
                                
                               <li>
                                  <a class="dropdown-item border-0" href="<?php echo"ranking/icc_ranking_women.php"?>"> ICC Ranking-Women </a>
                                  <!--T20 Ranking-->
                                  <!--ODI Ranking-->
                                  <!--TEST Ranking-->
                                  
                                </li>
                           </ul>
                        </li>

                        <li class="nav-item dropdown drop_border">
                           <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                           News
                           <!-- <img src="image/icons-svg/chevron-down.svg" width="15" height="15" alt="Submenu open/close icon"> -->

                           <!-- <img src="{{ asset('assets/forntend/image/icons-svg/chevron-down.svg') }}" width="15" height="15" alt="Submenu open/close icon"> -->
                           </a>
                           <ul class="dropdown-menu drop_1 shadow" aria-labelledby="navbarDropdown">
                              <li><a class="dropdown-item" href="news.html"> News</a></li>
                              <li><a class="dropdown-item border-0" href="news_detail.html"> News Detail</a></li>
                           </ul>
                        </li>

                        <!-- <li class="nav-item"> 
                           <a class="nav-link dropdown-toggle" href="profile.html" title="Visit home page">
                           Profile
                           </a>
                        </li>

                        <li class="nav-item"> 
                           <a class="nav-link dropdown-toggle" href="contact.html" title="Visit home page">
                           Contact Us
                           </a>
                        </li> -->

                     </ul>
                     <ul class="navbar-nav align-items-lg-center ms-auto">
                        <li class="nav-item dropdown">
                           <a class="dropdown-toggle nav_hide nav-link fs-4" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                           <i class="fa fa-search"></i>
                           </a>
                           <ul class="dropdown-menu drop_search p-3 shadow" aria-labelledby="navbarDropdown" style="">
                              <form class="navbar-form" role="search">
                                 <div class="input-group">
                                    <input type="text" class="form-control font_14" placeholder="Search Keyword">
                                    <span class="input-group-btn">
                                    <button class="btn btn-primary bg_blue border-0 rounded-0 p-2 px-3" type="button">
                                    <i class="fa fa-search"></i> </button>
                                    </span>
                                 </div>
                              </form>
                           </ul>
                        </li>
                     </ul>
                  </div>
               </div>
            </div>
            </div>
         </nav>
      </section>