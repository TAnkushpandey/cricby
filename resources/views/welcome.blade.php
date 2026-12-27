<!-- ye header k liye hai  -->
  @include('layouts.frontend.header')
<!-- yha header end hota hai  -->

<!--START Live Match ard -->
  @include('cards.live_match_card')
<!--END Live Match Card -->

<section id="schedule" class="pt-2 pb-3">
  <div class="container-xl">
 
    <div class="row schedule2 mt-4">
      <div class="col-md-9">
        <div class="schedule2_left">

          <!--START Visual Stories -->
            @include('cards.visual_stories')
          <!--END Visual Stories -->

          <!--START Coverage News -->
          <div class="schedule2_left2  rounded_10 mx-0 border pt-3 pb-3  bg-white mt-4">
            <h5 class="mb-3 px-3">
              Coverage News
            </h5>
            <ul class="nav nav-tabs mb-0 px-3 flex-wrap">

              <li class="nav-item">
                <a href="#profile1" data-bs-toggle="tab" aria-expanded="true" class="nav-link active ps-0">
                  <span class="d-md-block">
                    Pak vs Ban
                    <br>
                    <span class="font_11 fw-normal">
                      1st Men's Test
                    </span>
                  </span>
                  </span>
                </a>
              </li>

              <li class="nav-item">
                <a href="#profile2" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                  <span class="d-md-block">
                    WI vs SA
                    <br>
                    <span class="font_11 fw-normal">
                      3rd Men's T20I
                    </span>
                  </span>
                </a>
              </li>

              <li class="nav-item">
                <a href="#profile3" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                  <span class="d-md-block">
                    WCPL
                    <br>
                    <span class="font_11 fw-normal">
                      T20 league
                    </span>
                  </span>
                </a>
              </li>

              <li class="nav-item">
                <a href="#profile4" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                  <span class="d-md-block">
                    Eng vs SL
                    <br>
                    <span class="font_11 fw-normal">
                      2nd Men's Test
                    </span>
                  </span>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="#profile5" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                  <span class="d-md-block">
                    Maharaja T20
                    <br>
                    <span class="font_11 fw-normal">
                      T20 league
                    </span>
                  </span>
                </a>
              </li>
            </ul>

            <div class="tab-content mt-3">
              <div class="tab-pane active" id="profile1">
                <div class="schedule2_left1 row px-1 mx-0">
                  <div class="col-md-6">
                    <div class="schedule2_left1_left position-relative">
                      <div class="schedule2_left1_left1">
                        <a href="{{ route('news_details') }}">
                          <img src="{{ asset('frontend/frontend_cs/image/2.jpg') }}" alt="abc" class="img-fluid rounded_10">
                        </a>
                      </div>
                    </div>
                    <div class="schedule2_left1_left_last mt-2">
                      <ul class="mb-0">
                        <li class="font_12 fw-bold">
                          <a href="{{ route('news_details') }}">
                            Stats - 9 out of 11 for Bangladesh
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Race to WTC final
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            WTC table
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Report
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="schedule2_left1_right">
                      <h3>
                        <a href="{{ route('news_details') }}">
                          Isam: Shadman and Zakir draw up the opening blueprint
                        </a>
                      </h3>
                      <ul class="mb-0">
                        <li class="d-flex mb-3">
                          <a class="d-block p-2 px-3 bg_light" href="{{ route('news_details') }}">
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
                          <a href="{{ route('news_details') }}">
                            Rasool: Has the Pakistan cricket system begun to creak?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            The champion cricketer is back - whither Shakib the hero?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Shakib picks up fine, demerit point for throw at Rizwan
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Pakistan, Bangladesh penalised for slow over-rates
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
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
                        <a href="{{ route('news_details') }}">
                          <img src="{{ asset('frontend/frontend_cs/image/3.jpg') }}" alt="abc" class="img-fluid rounded_10">
                        </a>
                      </div>
                    </div>

                    <div class="schedule2_left1_left_last mt-2">
                      <ul class="mb-0">
                        <li class="font_12 fw-bold">
                          <a href="{{ route('news_details') }}">
                            Stats - 9 out of 11 for Bangladesh
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Race to WTC final
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            WTC table
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Report
                          </a>
                        </li>
                      </ul>
                    </div>

                  </div>

                  <div class="col-md-6">
                    <div class="schedule2_left1_right">
                      <h3>
                        <a href="{{ route('news_details') }}">
                          SL look to keep series alive under the London sun
                        </a>
                      </h3>
                      <ul class="mb-0">
                        <li class="d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Rasool: Has the Pakistan cricket system begun to creak?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            The champion cricketer is back - whither Shakib the hero?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Shakib picks up fine, demerit point for throw at Rizwan
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Pakistan, Bangladesh penalised for slow over-rates
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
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
                        <a href="{{ route('news_details') }}">
                          <img src="{{ asset('frontend/frontend_cs/image/4.jpg') }}" alt="abc" class="img-fluid rounded_10">
                        </a>
                      </div>
                    </div>
                    <div class="schedule2_left1_left_last mt-2">
                      <ul class="mb-0">
                        <li class="font_12 fw-bold">
                          <a href="{{ route('news_details') }}">
                            Stats - 9 out of 11 for Bangladesh
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Race to WTC final
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            WTC table
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Report
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="schedule2_left1_right">
                      <h3>
                        <a href="{{ route('news_details') }}">
                          Klaasen pulls out of CPL for family reasons
                        </a>
                      </h3>
                      <ul class="mb-0">
                        <li class="d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Rasool: Has the Pakistan cricket system begun to creak?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            The champion cricketer is back - whither Shakib the hero?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Shakib picks up fine, demerit point for throw at Rizwan
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Pakistan, Bangladesh penalised for slow over-rates
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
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
                        <a href="{{ route('news_details') }}">
                          <img src="{{ asset('frontend/frontend_cs/image/5.jpg') }}" alt="abc" class="img-fluid rounded_10">
                        </a>
                      </div>
                    </div>
                    <div class="schedule2_left1_left_last mt-2">
                      <ul class="mb-0">
                        <li class="font_12 fw-bold">
                          <a href="{{ route('news_details') }}">
                            Stats - 9 out of 11 for Bangladesh
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Race to WTC final
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            WTC table
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Report
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="schedule2_left1_right">
                      <h3>
                        <a href="{{ route('news_details') }}">
                          Athapaththu: Franchise cricket isn't about the money
                        </a>
                      </h3>
                      <ul class="mb-0">
                        <li class="d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Rasool: Has the Pakistan cricket system begun to creak?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            The champion cricketer is back - whither Shakib the hero?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Shakib picks up fine, demerit point for throw at Rizwan
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Pakistan, Bangladesh penalised for slow over-rates
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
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
                        <a href="{{ route('news_details') }}">
                          <img src="{{ asset('frontend/frontend_cs/image/6.jpg') }}" alt="abc" class="img-fluid rounded_10">
                        </a>
                      </div>
                    </div>
                    <div class="schedule2_left1_left_last mt-2">
                      <ul class="mb-0">
                        <li class="font_12 fw-bold">
                          <a href="{{ route('news_details') }}">
                            Stats - 9 out of 11 for Bangladesh
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Race to WTC final
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            WTC table
                          </a>
                          <i class="fa fa-circle font_4 mx-1 align-middle text-muted">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Report
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="schedule2_left1_right">
                      <h3>
                        <a href="{{ route('news_details') }}">
                          Red-hot WI expose SA's lack of depth on the road to 2026
                        </a>
                      </h3>
                      <ul class="mb-0">
                        <li class="d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Rasool: Has the Pakistan cricket system begun to creak?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            The champion cricketer is back - whither Shakib the hero?
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Shakib picks up fine, demerit point for throw at Rizwan
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
                            Pakistan, Bangladesh penalised for slow over-rates
                          </a>
                        </li>
                        <li class="mt-2 d-flex">
                          <i class="fa fa-chevron-right col_blue me-2 font_10 mt-1">
                          </i>
                          <a href="{{ route('news_details') }}">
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
          <!--END Coverage News -->

          <!-- START T20I-Cricket -->
          <div class="story row rounded_10 mx-0 border pt-3  bg-white mt-4">
            <b class="font_14 px-3"> T20I-Cricket <a class="col_blue float-end" href="https://cricby.com/news_details">See all</a></b>
            <!--<b class="fs-2 d-block mb-3"> Match Coverage <a class="col_blue float-end" href="{{ route('news_details') }}">See all</a></b> </b>-->
            <hr class="mt-2 mb-0">

            <div class="coverage mt-4">
              <div class="row row-cols-1  row-cols-sm-2 row-cols-md-3">
                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/11.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Jewell-led beat Bulls despite McDermott heroics </a></b>
                    <!--<span class="font_14">7h ago  Lorem Porta</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/12.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> LIVE: Openers tee off for India in West </a></b>
                    <!--<span class="font_14">3h ago  Nulla Quis</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>

                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/13.jpg') }}" alt="abc" class="img-fluid rounded_10"></a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Incididunt ut labore et dolore magna aliqua Ut enim </a></b>
                    <!--<span class="font_14">5h ago  Ipsum Amet</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <br>
            <hr class="mt-2 mb-0">

            <div class="story_inner row">
              <div class="col-md-6">
                <div class="story_inner_left border-end pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/2.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">Shami in Bengal's probables list for 2024-25 domestic season</a>
                      </span><br>

                      <!--<span class="font_11">12 hrs ago</a> -->
                      <!--    <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i> -->
                      <!--    <a href="https://cricby.com/news_details">Cricnews staff</a> -->
                      <!--</span>-->

                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="story_inner_left pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/3.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">ICC rankings: Brook and Rizwan make gains, Babar loses ground</a>
                      </span><br>
                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <hr class="mt-0 mb-0">
          </div>
          <!-- END T20I-Cricket -->

          <!-- START ODI-Cricket -->
          <div class="story row rounded_10 mx-0 border pt-3  bg-white mt-4">
            <b class="font_14 px-3"> ODI-Cricket <a class="col_blue float-end" href="https://cricby.com/news_details">See all</a></b>
            <!--<b class="fs-2 d-block mb-3"> Match Coverage <a class="col_blue float-end" href="{{ route('news_details') }}">See all</a></b> </b>-->
            <hr class="mt-2 mb-0">

            <div class="coverage mt-4">
              <div class="row row-cols-1  row-cols-sm-2 row-cols-md-3">
                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/11.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Jewell-led beat Bulls despite McDermott heroics </a></b>
                    <!--<span class="font_14">7h ago  Lorem Porta</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/12.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> LIVE: Openers tee off for India in West </a></b>
                    <!--<span class="font_14">3h ago  Nulla Quis</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>

                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/13.jpg') }}" alt="abc" class="img-fluid rounded_10"></a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Incididunt ut labore et dolore magna aliqua Ut enim </a></b>
                    <!--<span class="font_14">5h ago  Ipsum Amet</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <br>
            <hr class="mt-2 mb-0">

            <div class="story_inner row">
              <div class="col-md-6">
                <div class="story_inner_left border-end pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/2.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">Shami in Bengal's probables list for 2024-25 domestic season</a>
                      </span><br>

                      <!--<span class="font_11">12 hrs ago</a> -->
                      <!--    <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i> -->
                      <!--    <a href="https://cricby.com/news_details">Cricnews staff</a> -->
                      <!--</span>-->

                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="story_inner_left pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/3.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">ICC rankings: Brook and Rizwan make gains, Babar loses ground</a>
                      </span><br>
                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <hr class="mt-0 mb-0">
          </div>
          <!-- END ODI-Cricket -->

          <!-- START END IPL & WPL -->
          <div class="story row rounded_10 mx-0 border pt-3  bg-white mt-4">
            <b class="font_14 px-3"> IPL & WPL <a class="col_blue float-end" href="https://cricby.com/news_details">See all</a></b>
            <!--<b class="fs-2 d-block mb-3"> Match Coverage <a class="col_blue float-end" href="{{ route('news_details') }}">See all</a></b> </b>-->
            <hr class="mt-2 mb-0">

            <div class="coverage mt-4">
              <div class="row row-cols-1  row-cols-sm-2 row-cols-md-3">
                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/11.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Jewell-led beat Bulls despite McDermott heroics </a></b>
                    <!--<span class="font_14">7h ago  Lorem Porta</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/12.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> LIVE: Openers tee off for India in West </a></b>
                    <!--<span class="font_14">3h ago  Nulla Quis</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>

                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/13.jpg') }}" alt="abc" class="img-fluid rounded_10"></a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Incididunt ut labore et dolore magna aliqua Ut enim </a></b>
                    <!--<span class="font_14">5h ago  Ipsum Amet</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <br>
            <hr class="mt-2 mb-0">

            <div class="story_inner row">
              <div class="col-md-6">
                <div class="story_inner_left border-end pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/2.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">Shami in Bengal's probables list for 2024-25 domestic season</a>
                      </span><br>

                      <!--<span class="font_11">12 hrs ago</a> -->
                      <!--    <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i> -->
                      <!--    <a href="https://cricby.com/news_details">Cricnews staff</a> -->
                      <!--</span>-->

                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="story_inner_left pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/3.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">ICC rankings: Brook and Rizwan make gains, Babar loses ground</a>
                      </span><br>
                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <hr class="mt-0 mb-0">
          </div>
          <!-- END IPL & WPL -->

          <!-- START ICC & BCCI -->
          <div class="story row rounded_10 mx-0 border pt-3  bg-white mt-4">
            <b class="font_14 px-3"> ICC & BCCI <a class="col_blue float-end" href="https://cricby.com/news_details">See all</a></b>
            <!--<b class="fs-2 d-block mb-3"> Match Coverage <a class="col_blue float-end" href="{{ route('news_details') }}">See all</a></b> </b>-->
            <hr class="mt-2 mb-0">

            <div class="coverage mt-4">
              <div class="row row-cols-1  row-cols-sm-2 row-cols-md-3">
                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/11.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Jewell-led beat Bulls despite McDermott heroics </a></b>
                    <!--<span class="font_14">7h ago  Lorem Porta</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/12.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> LIVE: Openers tee off for India in West </a></b>
                    <!--<span class="font_14">3h ago  Nulla Quis</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>

                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/13.jpg') }}" alt="abc" class="img-fluid rounded_10"></a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Incididunt ut labore et dolore magna aliqua Ut enim </a></b>
                    <!--<span class="font_14">5h ago  Ipsum Amet</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <br>
            <hr class="mt-2 mb-0">

            <div class="story_inner row">
              <div class="col-md-6">
                <div class="story_inner_left border-end pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/2.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">Shami in Bengal's probables list for 2024-25 domestic season</a>
                      </span><br>

                      <!--<span class="font_11">12 hrs ago</a> -->
                      <!--    <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i> -->
                      <!--    <a href="https://cricby.com/news_details">Cricnews staff</a> -->
                      <!--</span>-->

                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="story_inner_left pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/3.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">ICC rankings: Brook and Rizwan make gains, Babar loses ground</a>
                      </span><br>
                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <hr class="mt-0 mb-0">
          </div>
          <!-- END ICC & BCCI -->

          <!-- START World-Cup -->
          <div class="story row rounded_10 mx-0 border pt-3  bg-white mt-4">
            <b class="font_14 px-3"> World-Cup <a class="col_blue float-end" href="https://cricby.com/news_details">See all</a></b>
            <!--<b class="fs-2 d-block mb-3"> Match Coverage <a class="col_blue float-end" href="{{ route('news_details') }}">See all</a></b> </b>-->
            <hr class="mt-2 mb-0">

            <div class="coverage mt-4">
              <div class="row row-cols-1  row-cols-sm-2 row-cols-md-3">
                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/11.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Jewell-led beat Bulls despite McDermott heroics </a></b>
                    <!--<span class="font_14">7h ago  Lorem Porta</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/12.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> LIVE: Openers tee off for India in West </a></b>
                    <!--<span class="font_14">3h ago  Nulla Quis</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>

                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/13.jpg') }}" alt="abc" class="img-fluid rounded_10"></a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Incididunt ut labore et dolore magna aliqua Ut enim </a></b>
                    <!--<span class="font_14">5h ago  Ipsum Amet</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <br>
            <hr class="mt-2 mb-0">

            <div class="story_inner row">
              <div class="col-md-6">
                <div class="story_inner_left border-end pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/2.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">Shami in Bengal's probables list for 2024-25 domestic season</a>
                      </span><br>

                      <!--<span class="font_11">12 hrs ago</a> -->
                      <!--    <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i> -->
                      <!--    <a href="https://cricby.com/news_details">Cricnews staff</a> -->
                      <!--</span>-->

                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="story_inner_left pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/3.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">ICC rankings: Brook and Rizwan make gains, Babar loses ground</a>
                      </span><br>
                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <hr class="mt-0 mb-0">
          </div>
          <!-- END World-Cup -->

          <!-- START Test-Cricket -->
          <div class="story row rounded_10 mx-0 border pt-3  bg-white mt-4">
            <b class="font_14 px-3"> Test-Cricket <a class="col_blue float-end" href="https://cricby.com/news_details">See all</a></b>
            <!--<b class="fs-2 d-block mb-3"> Match Coverage <a class="col_blue float-end" href="{{ route('news_details') }}">See all</a></b> </b>-->
            <hr class="mt-2 mb-0">

            <div class="coverage mt-4">
              <div class="row row-cols-1  row-cols-sm-2 row-cols-md-3">
                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/11.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Jewell-led beat Bulls despite McDermott heroics </a></b>
                    <!--<span class="font_14">7h ago  Lorem Porta</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/12.jpg') }}" alt="abc" class="img-fluid rounded_10">
                    </a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> LIVE: Openers tee off for India in West </a></b>
                    <!--<span class="font_14">3h ago  Nulla Quis</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details">Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>

                  </div>
                </div>

                <div class="col">
                  <div class="coverage_left">
                    <a href="https://cricby.com/news_details">
                      <img src="{{ asset('frontend/frontend_cs/image/13.jpg') }}" alt="abc" class="img-fluid rounded_10"></a>
                    <b class="fs-6 d-block mb-1 mt-2"><a href="https://cricby.com/news_details"> Incididunt ut labore et dolore magna aliqua Ut enim </a></b>
                    <!--<span class="font_14">5h ago  Ipsum Amet</span>-->

                    <span class="font_11">Dec 16, 2025
                      <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                      <a href="{{ route('news_details') }}">Ankush Pandy</a>
                    </span>
                    <p>
                      <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <br>
            <hr class="mt-2 mb-0">

            <div class="story_inner row">
              <div class="col-md-6">
                <div class="story_inner_left border-end pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/2.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">Shami in Bengal's probables list for 2024-25 domestic season</a>
                      </span><br>

                      <!--<span class="font_11">12 hrs ago</a> -->
                      <!--    <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i> -->
                      <!--    <a href="https://cricby.com/news_details">Cricnews staff</a> -->
                      <!--</span>-->

                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>

              <div class="col-md-6">
                <div class="story_inner_left pt-3 pb-3">
                  <ul class="d-flex mb-0">
                    <li>
                      <a href="https://cricby.com/news_details">
                        <img width="150" class="rounded_10" alt="abc" src="{{ asset('frontend/frontend_cs/image/3.jpg') }}">
                      </a>
                    </li>

                    <li class="ms-3">
                      <span class="fw-bold">
                        <a href="https://cricby.com/news_details">ICC rankings: Brook and Rizwan make gains, Babar loses ground</a>
                      </span><br>
                      <span class="font_11">Dec 16, 2025
                        <i class="fa fa-circle font_4 mx-1 align-middle text-muted"></i>
                        <a href="https://cricby.com/news_details">Ankush Pandy</a>
                      </span>
                      <p>
                        <a href="https://cricby.com/news_details"> Inglis and Stoinis stepped away against the unusual deliveries</a>
                      </p>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <hr class="mt-0 mb-0">
          </div>
          <!-- END Test-Cricket -->

        </div>
      </div>
      <div class="col-md-3 ps-2">
        <div class="schedule2_right">

          <!-- START On This Day -->
            @include('cards.on_this_day')
          <!-- END On This Day -->

          <!-- START Today Matches - -->
            @include('cards.today_matches')
          <!-- END Today Matches - -->

          <!-- START SCHEDULE Matches - -->
          
          <!-- START SCHEDULE Matches - -->
            @include('cards.schedule_matches')
          <!-- END SCHEDULE Matches - -->
        </div>
      </div>
    </div>
  </div>
</section>

<!-- This is use for Footer -->
@include('layouts.frontend.footer')
<!-- Footer yha end hua hai -->