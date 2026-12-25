<!-- ye header k liye hai  -->
  @include('layouts.frontend.header')
<!-- yha header end hota hai  -->

<section id="schedule" class="pt-2 pb-3">
  <div class="container-xl">
  
    <div class="row schedule2 mt-4">
      <div class="col-md-9">
        <!-- <div class="live_1">
            <b class="font_14">England vs Sri Lanka, 2nd Test at London, ENG v SL, Aug 29 2024 - Live Cricket Score</b>
        </div> -->
        <div class="schedule2_left">

          <!--START ICC Women's Cricket Rankings -->
          <div class="schedule2_left2  rounded_10 mx-0 border pt-3 pb-3  bg-white mt-4">
            <h3 class="mb-3 px-3">
              ICC Women's Cricket Rankings
            </h3>
            <ul class="nav nav-tabs mb-0 px-3 flex-wrap">
            <li class="nav-item">
              <a href="#profile1" data-bs-toggle="tab" aria-expanded="true" class="nav-link active ps-0">
                <span class="d-md-block">
                  Batting
                  <br>
                  <!-- <span class="font_11 fw-normal">
                    1st Men's Test
                  </span> -->
                </span>
                </span>
              </a>
            </li>

            <li class="nav-item">
              <a href="#profile2" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                <span class="d-md-block">
                  Bowling
                  <br>
                  <!-- <span class="font_11 fw-normal">
                    3rd Men's T20I
                  </span> -->
                </span>
              </a>
            </li>

            <li class="nav-item">
              <a href="#profile3" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                <span class="d-md-block">
                  All rounder
                  <br>
                  <!-- <span class="font_11 fw-normal">
                    T20 league
                  </span> -->
                </span>
              </a>
            </li>
            
            <li class="nav-item">
              <a href="#profile4" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                <span class="d-md-block">
                  Teams
                  <br>
                  <!-- <span class="font_11 fw-normal">
                    2nd Men's Test
                  </span> -->
                </span>
              </a>
            </li>

            <!-- <li class="nav-item">
              <a href="#profile5" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                <span class="d-md-block">
                  Maharaja T20
                  <br>
                  <span class="font_11 fw-normal">
                    T20 league
                  </span>
                </span>
              </a>
            </li> -->

          </ul>

            <div class="tab-content mt-3">
              <div class="tab-pane active" id="profile1">
                <div class="schedule2_left1 row px-1 mx-0">
                  <div class="col-md-6">
                    <div class="schedule2_left1_left position-relative">
                      <div class="schedule2_left1_left1">
                        <a href="news_detail.html">
                          <img src="{{ asset('frontend/frontend_cs/image/2.jpg') }}" alt="abc" class="img-fluid rounded_10">
                        </a>
                      </div>
                    </div>
                    <div class="schedule2_left1_left_last mt-2">
                      <ul class="mb-0">
                        <li class="font_12 fw-bold">
                          <a href="news_detail.html">
                            Stats - 9 out of 11 for Bangladesh
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            Race to WTC final
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            WTC table
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            Report
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="schedule2_left1_right">
                      <h3>
                        <a href="news_detail.html">
                          Isam: Shadman and Zakir draw up the opening blueprint
                        </a>
                      </h3>
                      <ul class="mb-0">
                        <li class="d-flex mb-3">
                          <a class="d-block p-2 px-3 bg_light" href="news_detail.html">
                            <i class="fa fa-trophy col_blue me-1 font_12">
                            </i>
                            PAK vs BAN: Bangladesh won by 10 wickets
                            <i class="fa fa-chevron-right col_blue ms-1 font_11">
                            </i>
                          </a>
                        </li>
                        <li class="d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Rasool: Has the Pakistan cricket system begun to creak?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            The champion cricketer is back - whither Shakib the hero?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Shakib picks up fine, demerit point for throw at Rizwan
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Pakistan, Bangladesh penalised for slow over-rates
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            How Pakistan avoided the Pindi draw they feared
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="profile2">
                <div class="schedule2_left1 row px-1 mx-0">
                  <div class="col-md-6">
                    <div class="schedule2_left1_left position-relative">
                      <div class="schedule2_left1_left1">
                        <a href="news_detail.html">
                          <img src="{{ asset('frontend/frontend_cs/image/3.jpg') }}" alt="abc" class="img-fluid rounded_10">
                        </a>
                      </div>
                    </div>

                    <div class="schedule2_left1_left_last mt-2">
                      <ul class="mb-0">
                        <li class="font_12 fw-bold">
                          <a href="news_detail.html">
                            Stats - 9 out of 11 for Bangladesh
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            Race to WTC final
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            WTC table
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            Report
                          </a>
                        </li>
                      </ul>
                    </div>

                  </div>

                  <div class="col-md-6">
                    <div class="schedule2_left1_right">
                      <h3>
                        <a href="news_detail.html">
                          SL look to keep series alive under the London sun
                        </a>
                      </h3>
                      <ul class="mb-0">
                        <li class="d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Rasool: Has the Pakistan cricket system begun to creak?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            The champion cricketer is back - whither Shakib the hero?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Shakib picks up fine, demerit point for throw at Rizwan
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Pakistan, Bangladesh penalised for slow over-rates
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            How Pakistan avoided the Pindi draw they feared
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="profile3">
                <div class="schedule2_left1 row px-1 mx-0">
                  <div class="col-md-6">
                    <div class="schedule2_left1_left position-relative">
                      <div class="schedule2_left1_left1">
                        <a href="news_detail.html">
                          <img src="{{ asset('frontend/frontend_cs/image/4.jpg') }}" alt="abc" class="img-fluid rounded_10">
                        </a>
                      </div>
                    </div>
                    <div class="schedule2_left1_left_last mt-2">
                      <ul class="mb-0">
                        <li class="font_12 fw-bold">
                          <a href="news_detail.html">
                            Stats - 9 out of 11 for Bangladesh
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            Race to WTC final
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            WTC table
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            Report
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="schedule2_left1_right">
                      <h3>
                        <a href="news_detail.html">
                          Klaasen pulls out of CPL for family reasons
                        </a>
                      </h3>
                      <ul class="mb-0">
                        <li class="d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Rasool: Has the Pakistan cricket system begun to creak?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            The champion cricketer is back - whither Shakib the hero?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Shakib picks up fine, demerit point for throw at Rizwan
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Pakistan, Bangladesh penalised for slow over-rates
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            How Pakistan avoided the Pindi draw they feared
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="profile4">
                <div class="schedule2_left1 row px-1 mx-0">
                  <div class="col-md-6">
                    <div class="schedule2_left1_left position-relative">
                      <div class="schedule2_left1_left1">
                        <a href="news_detail.html">
                          <img src="{{ asset('frontend/frontend_cs/image/5.jpg') }}" alt="abc" class="img-fluid rounded_10">
                        </a>
                      </div>
                    </div>
                    <div class="schedule2_left1_left_last mt-2">
                      <ul class="mb-0">
                        <li class="font_12 fw-bold">
                          <a href="news_detail.html">
                            Stats - 9 out of 11 for Bangladesh
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            Race to WTC final
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            WTC table
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            Report
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="schedule2_left1_right">
                      <h3>
                        <a href="news_detail.html">
                          Athapaththu: Franchise cricket isn't about the money
                        </a>
                      </h3>
                      <ul class="mb-0">
                        <li class="d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Rasool: Has the Pakistan cricket system begun to creak?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            The champion cricketer is back - whither Shakib the hero?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Shakib picks up fine, demerit point for throw at Rizwan
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Pakistan, Bangladesh penalised for slow over-rates
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            How Pakistan avoided the Pindi draw they feared
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="profile5">
                <div class="schedule2_left1 row px-1 mx-0">
                  <div class="col-md-6">
                    <div class="schedule2_left1_left position-relative">
                      <div class="schedule2_left1_left1">
                        <a href="news_detail.html">
                          <img src="{{ asset('frontend/frontend_cs/image/6.jpg') }}" alt="abc" class="img-fluid rounded_10">
                        </a>
                      </div>
                    </div>
                    <div class="schedule2_left1_left_last mt-2">
                      <ul class="mb-0">
                        <li class="font_12 fw-bold">
                          <a href="news_detail.html">
                            Stats - 9 out of 11 for Bangladesh
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            Race to WTC final
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            WTC table
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="news_detail.html">
                            Report
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="schedule2_left1_right">
                      <h3>
                        <a href="news_detail.html">
                          Red-hot WI expose SA's lack of depth on the road to 2026
                        </a>
                      </h3>
                      <ul class="mb-0">
                        <li class="d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Rasool: Has the Pakistan cricket system begun to creak?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            The champion cricketer is back - whither Shakib the hero?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Shakib picks up fine, demerit point for throw at Rizwan
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            Pakistan, Bangladesh penalised for slow over-rates
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="news_detail.html">
                            How Pakistan avoided the Pindi draw they feared
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!--END ICC Women's Cricket Rankings-->
          
        </div>
      </div>
      <div class="col-md-3 ps-2">
        <div class="schedule2_right">
 

          <!-- START On This Day -->
          <div class="today bg-white rounded_10 pt-3 pb-3 mt-4 border">
            <b class="font_15 px-3 d-block">
              On This Day
              <a class="col_blue float-end font_12" href="news_detail.html">
                See all
              </a>
            </b>

            <hr class="mt-2">
            <div id="carousel_pick" class="carousel slide mt-3 d-none d-md-block" data-bs-ride="carousel">
              <div class="carousel-inner">

                <div class="carousel-item active">
                  <div class="row pick_inner row-cols-1 mx-0">
                    <div class="col px-2">
                      <div class="pick_inner_left">
                        <a href="news_detail.html">
                          <img src="{{ asset('frontend/frontend_cs/image/8.jpg') }}" alt="abc" class="img-fluid rounded_top rounded-bottom-0">
                        </a>
                        <h5 class="bg-black p-3 rounded_bottom fs-6 mb-0">
                          <a class="text-white" href="news_detail.html">
                            Centurion in the history of international cricket?
                            <br>
                            <span class="font_12 text-white-50 fw-normal d-block mt-2">
                              Lorem Porta
                            </span>
                          </a>
                        </h5>
                      </div>
                    </div>

                  </div>
                </div>

                <div class="carousel-item">
                  <div class="row pick_inner row-cols-1 mx-0">
                    <div class="col px-2">
                      <div class="pick_inner_left">
                        <a href="news_detail.html">
                          <img src="{{ asset('frontend/frontend_cs/image/11.jpg') }}" alt="abc" class="img-fluid rounded_top rounded-bottom-0">
                        </a>
                        <h5 class="bg-black p-3 rounded_bottom fs-6 mb-0">
                          <a class="text-white" href="news_detail.html">
                            Centurion in the history of international cricket?
                            <br>
                            <span class="font_12 text-white-50 fw-normal d-block mt-2">
                              Lorem Porta
                            </span>
                          </a>
                        </h5>
                      </div>
                    </div>

                  </div>
                </div>

              </div>
            </div>
          </div>
          <!-- END On This Day -->

          <!-- START Today Matches - -->
          <div class="playlist bg-white rounded_10 pt-2 pb-2 mt-4 border">
            <b class="font_15 px-3 d-block">
              Today Matches
            </b>
            <hr class="mt-2 mb-2">
            <div class="col-md-12">
              <div class="story_inner_left pt-2 pb-0">
                <ul class="d-flex mb-0">
                  <li>
                    <a href="https://cricby.com/news_details">
                      <img width="90" style="margin-left: 05px; margin-right: 00px;" class="rounded_10" alt="abc" src="https://cricby.com/assets/forntend/image/3.jpg">
                    </a>
                  </li>

                  <li class="ms-3">
                    <span class="fw-bold">
                      <a href="https://cricby.com/news_details">ICC rankings: Brook and Rizwan make gains</a>
                    </span><br>
                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="https://cricby.com/news_details">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped </a>
                    </p>
                  </li>
                </ul>

                <ul class="d-flex mb-0">
                  <li>
                    <a href="https://cricby.com/news_details">
                      <img width="90" style="margin-left: 05px; margin-right: 00px;" class="rounded_10" alt="abc" src="https://cricby.com/assets/forntend/image/3.jpg">
                    </a>
                  </li>

                  <li class="ms-3">
                    <span class="fw-bold">
                      <a href="https://cricby.com/news_details">ICC rankings: Brook and Rizwan make gains</a>
                    </span><br>
                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="https://cricby.com/news_details">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped</a>
                    </p>
                  </li>
                </ul>

                <ul class="d-flex mb-0">
                  <li>
                    <a href="https://cricby.com/news_details">
                      <img width="90" style="margin-left: 05px; margin-right: 00px;" class="rounded_10" alt="abc" src="https://cricby.com/assets/forntend/image/3.jpg">
                    </a>
                  </li>

                  <li class="ms-3">
                    <span class="fw-bold">
                      <a href="https://cricby.com/news_details">ICC rankings: Brook and Rizwan make gains</a>
                    </span><br>
                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="https://cricby.com/news_details">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped</a>
                    </p>
                  </li>
                </ul>
                <ul class="d-flex mb-0">
                  <li>
                    <a href="https://cricby.com/news_details">
                      <img width="90" style="margin-left: 05px; margin-right: 00px;" class="rounded_10" alt="abc" src="https://cricby.com/assets/forntend/image/3.jpg">
                    </a>
                  </li>

                  <li class="ms-3">
                    <span class="fw-bold">
                      <a href="https://cricby.com/news_details">ICC rankings: Brook and Rizwan make gains</a>
                    </span><br>
                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="https://cricby.com/news_details">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped</a>
                    </p>
                  </li>
                </ul>

              </div>
            </div>
          </div>
          <!-- END Today Matches - -->

          <!-- START SCHEDULE Matches - -->
          <div class="playlist bg-white rounded_10 pt-3 pb-3 mt-4 border">
            <b class="font_15 px-3 d-block">
              Schedule Matches
            </b>
            <hr class="mt-2 mb-2">
            <ul class="mb-0 ">
              <li class="d-flex bg_hover p-2 px-3">
                <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                </i>
                <a href="news_detail.html">
                  MRF has launched its " Ace of Pace" initiative- which aims to discover India's fast bowlers discover India's fast bowlers
                </a>
              </li>
              <li class=" d-flex bg_hover p-2 px-3">
                <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                </i>
                <a href="news_detail.html">
                  DP World signs agreement as title partner of delhi capitals women's team in a historic move discover India's fast bowlers
                </a>
              </li>

              <li class="d-flex bg_hover p-2 px-3">
                <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                </i>
                <a href="news_detail.html">
                  MRF has launched its " Ace of Pace" initiative- which aims to discover India's fast bowlers discover India's fast bowlers
                </a>
              </li>
              <li class="d-flex bg_hover p-2 px-3">
                <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                </i>
                <a href="news_detail.html">
                  MRF has launched its " Ace of Pace" initiative- which aims to discover India's fast bowlers discover India's fast bowlers
                </a>
              </li>
              <li class="d-flex bg_hover p-2 px-3">
                <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                </i>
                <a href="news_detail.html">
                  MRF has launched its " Ace of Pace" initiative- which aims to discover India's fast bowlers discover India's fast bowlers
                </a>
              </li>
              <li class="d-flex bg_hover p-2 px-3">
                <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                </i>
                <a href="news_detail.html">
                  MRF has launched its " Ace of Pace" initiative- which aims to discover India's fast bowlers discover India's fast bowlers
                </a>
              </li>

              <li class="mt-1 d-flex bg_hover p-2 px-3">
                <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                </i>
                <a href="news_detail.html">
                  Australia begin defence on Oct 5; Ind-Pak on Oct 6
                </a>
              </li>
              <li class="mt-1 d-flex bg_hover p-2 px-3">
                <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                </i>
                <a href="news_detail.html">
                  Women's T20 WC moved from Bangladesh to UAE
                </a>
              </li>
              <li class="mt-1 d-flex bg_hover p-2 px-3">
                <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                </i>
                <a href="news_detail.html">
                  Pacer Darcie Brown fit for T20 WC
                </a>
              </li>

            </ul>
          </div>
        
        </div>
      </div>
    </div>
  </div>
</section>


<!-- This is use for Footer -->
@include('layouts.frontend.footer')
<!-- Footer yha end hua hai -->