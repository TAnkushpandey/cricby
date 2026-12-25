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
        <!-- <div class="live_1">
            <b class="font_14">England vs Sri Lanka, 2nd Test at London, ENG v SL, Aug 29 2024 - Live Cricket Score</b>
        </div> -->
        <div class="schedule2_left">

          <!--START ICC Men's Cricket Rankings -->
          <div class="schedule2_left2  rounded_10 mx-0 border pt-3 pb-3  bg-white mt-4">
            <h3 class="mb-3 px-3">
              ICC men's Cricket Rankings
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
           
            <ul class="nav nav-tabs mb-0 px-3 flex-wrap">
              <li class="nav-item">
                <a href="#profile1" data-bs-toggle="tab" aria-expanded="true" class="nav-link active ps-0" format-tabs>
                  <span class="d-md-block">
                      TEST
                    <br>
                  </span>
                </a>
              </li>

              <li class="nav-item">
                <a href="#profile2" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                  <span class="d-md-block">
                    ODI
                    <br>
                  </span>
                </a>
              </li>

              <li class="nav-item">
                <a href="#profile3" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                  <span class="d-md-block">
                    T20  
                    <br>
                  </span>
                </a>
              </li>
            </ul>
            
           

            <div class="tab-content mt-3">
              <div class="tab-pane active" id="profile1">
                <div class="schedule2_left1 row px-1 mx-0">
                  
                  <div class="col-md-12">
                    <!-- <div class="schedule2_left1_left position-relative">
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
                    </div> -->

                    <div class="table-responsive">
                              <table class="table font_12 mb-0">
                                 <thead class="border-0">
                                    <tr class="bg-light">
                                       <th class="text-muted">BATTING</th>
                                       <th class="text-muted"></th>
                                       <th class="text-muted">R</th>
                                       <th class="text-muted">B</th>
                                       <th class="text-muted">4s</th>
                                       <th class="text-muted">6s</th>
                                       <th class="text-muted">SR</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <tr class="border-bottom">
                                       <td><a href="#"><b> Abdullah Shafique</b> </a></td>
                                       <td>b Taskin Ahmed</td>
                                       <td><b>0</b></td>
                                       <td>6</td>
                                       <td>0</td>
                                       <td>0</td>
                                       <td>0.00</td>
                                    </tr>
                                    <tr class="border-bottom">
                                       <td><a href="#"><b> Saim Ayub</b>  </a></td>
                                       <td>st †Litton Das b Mehidy Hasan Miraz</td>
                                       <td><b>53</b></td>
                                       <td>113</td>
                                       <td>4</td>
                                       <td>3</td>
                                       <td>54.70</td>
                                    </tr>
                                    <tr class="border-bottom">
                                       <td><a href="#"><b> Shan Masood (c)</b> </a></td>
                                       <td>lbw b Mehidy Hasan Miraz</td>
                                       <td><b>55</b></td>
                                       <td>67</td>
                                       <td>2</td>
                                       <td>0</td>
                                       <td>80.20</td>
                                    </tr>
                                    <tr class="border-bottom">
                                       <td><a href="#"><b> Babar Azam </b> </a></td>
                                       <td>lbw b Shakib Al Hasan</td>
                                       <td><b>32</b></td>
                                       <td>76</td>
                                       <td>3</td>
                                       <td>0</td>
                                       <td>48.00</td>
                                    </tr>
                                    <tr class="border-bottom">
                                       <td><a href="#"><b> Saud Shakeel</b>  </a></td>
                                       <td>b Taskin Ahmed</td>
                                       <td><b>19</b></td>
                                       <td>33</td>
                                       <td>2</td>
                                       <td>0</td>
                                       <td>58.30</td>
                                    </tr>
                                    <tr class="border-bottom">
                                       <td><a href="#"><b> Mohammad Rizwan</b>  </a></td>
                                       <td>c Najmul Hossain Shanto b Nahid Rana</td>
                                       <td><b>29</b></td>
                                       <td>66</td>
                                       <td>2</td>
                                       <td>0</td>
                                       <td>48.10</td>
                                    </tr>
                                    <tr class="border-bottom">
                                       <td><a href="#"><b> Salman Agha </b>  </a></td>
                                       <td>c Shakib Al Hasan b Taskin Ahmed</td>
                                       <td><b>54</b></td>
                                       <td>88</td>
                                       <td>4</td>
                                       <td>1</td>
                                       <td>68.00</td>
                                    </tr>
                                    <tr class="border-bottom">
                                       <td><a href="#"><b> Khurram Shahzad  </b>  </a></td>
                                       <td>c Shakib Al Hasan b Mehidy Hasan Miraz</td>
                                       <td><b>14</b></td>
                                       <td>54</td>
                                       <td>1</td>
                                       <td>0</td>
                                       <td>38.00</td>
                                    </tr>
                                    <tr class="border-bottom">
                                       <td><a href="#"><b> Mohammad Ali   </b>  </a></td>
                                       <td>c Shadman Islam b Mehidy Hasan Miraz</td>
                                       <td><b>4</b></td>
                                       <td>14</td>
                                       <td>0</td>
                                       <td>0</td>
                                       <td>28.00</td>
                                    </tr>
                                    <tr class="border-bottom">
                                       <td><a href="#"><b> Abrar Ahmed    </b>  </a></td>
                                       <td>st †Litton Das b Mehidy Hasan Miraz</td>
                                       <td><b>9</b></td>
                                       <td>6</td>
                                       <td>1</td>
                                       <td>0</td>
                                       <td>118.00</td>
                                    </tr>
                                    <tr class="border-bottom">
                                       <td><a href="#"><b> Mir Hamza    </b>  </a></td>
                                       <td>not out</td>
                                       <td><b>0</b></td>
                                       <td>0</td>
                                       <td>0</td>
                                       <td>0</td>
                                       <td>-</td>
                                    </tr>
                                    <tr class="border-bottom">
                                       <td>Extras</td>
                                       <td>(lb 4, nb 1, w 1)</td>
                                       <td><b>6</b></td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                    </tr>
                                    <tr class="bg-light">
                                       <td><b class="font_14">TOTAL</b></td>
                                       <td><b class="font_14">85.1 Ov(RR: 3.21)</b></td>
                                       <td><b class="font_14">274</b></td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                    </tr>
                                 </tbody>
                              </table>
                           </div>
                  </div>

                  <!-- <div class="col-md-6">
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
                  </div> -->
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

          <!--END ICC Men's Cricket Rankings -->
        </div>
      </div>

      <div class="col-md-3 ps-2">
        <div class="schedule2_right">
            <!-- start ICC World Test Championship -->
            <div class="live_right_4 pt-3 pb-3 border rounded_10 bg-white mt-4">
              <b class="font_14 d-block px-3">ICC World Test Championship</b>
              <hr class="mt-2 mb-0">
              <div class="table-responsive">
                  <table class="table font_12 mb-0">
                    <thead class="border-0">
                        <tr class="bg-light">
                          <th class="text-muted border-end">TEAM</th>
                          <th class="text-muted">M</th>
                          <th class="text-muted">W</th>
                          <th class="text-muted">L</th>
                          <th class="text-muted">D</th>
                          <th class="text-muted">PT</th>
                          <th class="text-muted">PCT</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-bottom">
                          <td class="border-end"><a href="#"><b>IND</b> </a></td>
                          <td>9</td>
                          <td>6</td>
                          <td>2</td>
                          <td>1</td>
                          <td>74</td>
                          <td>68.52</td>
                        </tr>
                        <tr class="border-bottom">
                          <td class="border-end"><a href="#"><b>ENG</b> </a></td>
                          <td>8</td>
                          <td>7</td>
                          <td>2</td>
                          <td>1</td>
                          <td>84</td>
                          <td>68.52</td>
                        </tr>
                        <tr class="border-bottom">
                          <td class="border-end"><b>AUS</b></td>
                          <td>7</td>
                          <td>4</td>
                          <td>2</td>
                          <td>1</td>
                          <td>54</td>
                          <td>68.52</td>
                        </tr>
                        <tr class="border-bottom">
                          <td class="border-end"><b>SA</b> </td>
                          <td>10</td>
                          <td>5</td>
                          <td>2</td>
                          <td>1</td>
                          <td>74</td>
                          <td>68.52</td>
                        </tr>
                        <tr class="border-bottom">
                          <td class="border-end"><b>NZ</b> </td>
                          <td>9</td>
                          <td>4</td>
                          <td>2</td>
                          <td>1</td>
                          <td>74</td>
                          <td>68.52</td>
                        </tr>
                        <tr class="border-bottom">
                          <td class="border-end"><b>BAN</b> </td>
                          <td>8</td>
                          <td>5</td>
                          <td>2</td>
                          <td>1</td>
                          <td>74</td>
                          <td>68.52</td>
                        </tr>
                        <tr class="border-bottom">
                          <td class="border-end"><b>SL</b> </td>
                          <td>10</td>
                          <td>5</td>
                          <td>2</td>
                          <td>1</td>
                          <td>74</td>
                          <td>68.52</td>
                        </tr>
                        <tr class="border-bottom">
                          <td class="border-end"><b>PAK</b> </td>
                          <td>11</td>
                          <td>7</td>
                          <td>2</td>
                          <td>1</td>
                          <td>74</td>
                          <td>68.52</td>
                        </tr>
                        <tr class="border-bottom">
                          <td class="border-end"><b>WI</b> </td>
                          <td>5</td>
                          <td>2</td>
                          <td>2</td>
                          <td>1</td>
                          <td>74</td>
                          <td>68.52</td>
                        </tr>
                    </tbody>
                  </table>
              </div>
              
              <b class="d-block text-center font_14 mt-2"><a class="col_blue" href="#">FULL TABLE</a></b>
            </div>
            <!--end ICC World Test Championship -->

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

              <!-- <li class="mt-1 d-flex bg_hover p-2 px-3">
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
              </li> -->

            </ul>
          </div>
        
        </div>
      </div>
    </div>
  </div>
</section>

<style>/* Ranking Category */
.ranking-tabs {
    display: flex;
    gap: 20px;
    border-bottom: 1px solid #e5e5e5;
}

.ranking-tabs .nav-link {
    border: none;
    border-radius: 0;
    color: #111;
    font-size: 14px;
    padding: 12px 0;
    position: relative;
}

.ranking-tabs .nav-link.active {
    color: #07866f;
    font-weight: 700;
    background: transparent;
}

.ranking-tabs .nav-link.active::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: #07866f;
}

/* TEST ODI T20 */
.format-tabs {
    display: flex;
    gap: 16px;
    padding: 20px 15px;
}

.format-tabs .nav-link {
    min-width: 66px;
    text-align: center;
    border: 1px solid #07866f;
    border-radius: 25px;
    color: #111;
    background: #fff;
    font-size: 12px;
    padding: 9px 15px;
}

.format-tabs .nav-link.active {
    background: #07866f;
    color: #fff;
    border-color: #07866f;
    font-weight: 700;
}
</style>
<!-- This is use for Footer -->
@include('layouts.frontend.footer')
<!-- Footer yha end hua hai -->