          <!-- START On This Day -->
          <div class="today bg-white rounded_10 pt-3 pb-3 mt-4 border">
            <b class="font_15 px-3 d-block">
              On This Day
              <a class="col_blue float-end font_12" href="{{ route('news_details')}}">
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
                        <a href="{{ route('news_details')}}">
                          <img src="{{ asset('frontend/frontend_cs/image/8.jpg') }}" alt="abc" class="img-fluid rounded_top rounded-bottom-0">
                        </a>
                        <h5 class="bg-black p-3 rounded_bottom fs-6 mb-0">
                          <a class="text-white" href="{{ route('news_details')}}">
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
                        <a href="{{ route('news_details')}}">
                          <img src="{{ asset('frontend/frontend_cs/image/11.jpg') }}" alt="abc" class="img-fluid rounded_top rounded-bottom-0">
                        </a>
                        <h5 class="bg-black p-3 rounded_bottom fs-6 mb-0">
                          <a class="text-white" href="{{ route('news_details')}}">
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