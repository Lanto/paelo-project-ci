@extends('layouts.app-bo')
@section('title','Dashboard')
@section('content')
<style>
  .info-box {
    background-color: #fff3cd;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
  }

  .legend-box {
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
  }

  .legend-box span {
    display: inline-block;
    width: 20px;
    height: 20px;
    margin-right: 5px;
    border-radius: 50%;
  }

  .legend-box .nothing-assigned {
    background-color: #0000ff;
  }

  .legend-box .not-started {
    background-color: #ff0000;
  }

  .legend-box .in-progress {
    background-color: #ffbf00;
  }

  .legend-box .all-done {
    background-color: #00ff00;
  }

  .notAllowed {
    cursor: not-allowed;
    /* opacity: 0.8;*/
    box-shadow: none;
    pointer-events: none;
    /* Désactive tous les événements de la souris */
  }

  .notAllowed:hover {
    transform: none;
    /* Empêche l'effet de transformation au survol */
    box-shadow: none;
    /* Empêche l'effet d'ombre au survol */
  }

  .card {
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
  }

  .card:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  }

  .card img {
    border-radius: 5px 5px 0 0;
    object-fit: cover;
    height: 200px;
    width: 100%;
  }


  .card-body {
    padding: 10px;
  }
</style>

<div class="body-wrapper">
  <div class="container-fluid">
    <div class="d-md-flex align-items-center justify-content-between mb-7">
      <div class="mb-4 mb-md-0">
        <h4 class="fs-6 mb-0">Dashboard</h4>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a class="text-muted text-decoration-none" href="../main/index.html">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
          </ol>
        </nav>
      </div>

    </div>

    <div class="row">
      <div class="col-lg-7">
        <div class="card uncover-exciting-enhancements notAllowed">
          <div class="card-body position-relative z-1 row p-7 py-5">
            <div class="col-xl-7 col-xxl-10">
              <h2 class="mb-6 lh-sm pb-1">{{ __('other.disabled') }} {{ __('menus.trainings') }}
              </h2>
              <div class="row gap-2">
                <div class="col-md-5">
                  <button type="button" class="btn d-flex bg-primary-subtle w-100 d-block text-primary ">
                    {{ __('menus.online_training_and_evaluation') }}
                    <span class="badge ms-auto text-bg-primary">20</span>
                  </button>
                </div>
                <div class="col-md-5">
                  <button type="button" class="btn d-flex bg-info-subtle w-100 d-block text-info ">
                    {{ __('menus.external_presentiel') }} <span class="badge ms-auto text-bg-info">2</span>
                  </button>
                </div>
                <div class="col-md-5">
                  <button type="button" class="btn d-flex bg-warning-subtle w-100 d-block text-warning ">
                    {{ __('menus.online_reading_procedures') }}
                    <span class="badge ms-auto text-bg-warning">3</span>
                  </button>
                </div>
                <div class="col-md-5">
                  <button type="button" class="btn d-flex bg-danger-subtle w-100 d-block text-danger ">
                    {{ __('menus.interactive_apprentice_booklet') }} <span class="badge ms-auto text-bg-danger">4</span>
                  </button>
                </div>

              </div>
              <h2 class="mb-6 lh-sm pb-1">{{ __('menus.assign_trainings') }}
              </h2>
              <div class="row gap-2">
                <div class="col-md-5">
                  <button type="button" class="btn d-flex bg-primary-subtle w-100 d-block text-primary ">
                    {{ __('menus.assign_trainings') }}
                    <span class="badge ms-auto text-bg-primary">1</span>
                  </button>
                </div>
                <div class="col-md-5">
                  <button type="button" class="btn d-flex bg-info-subtle w-100 d-block text-info ">
                    {{ __('users.completed_trainings') }}<span class="badge ms-auto text-bg-info">2</span>
                  </button>
                </div>
                <div class="col-md-5">
                  <button type="button" class="btn d-flex bg-warning-subtle w-100 d-block text-warning ">
                    {{ __('users.timespent') }}
                    <span class="badge ms-auto text-bg-warning">00:00:00</span>
                  </button>
                </div>

              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <div class="hstack justify-content-between py-3">
                  <h5 class="mb-0 fw-medium"><a href="">{{ __('other.how_this_webpage_works') }}</a> <br> <a href="">{{ __('other.how_to_use_the_training_plateform') }}</a> <br>
                    <a href="">{{ __('other.watch_video') }}</a>
                  </h5>
                  <div class="hstack gap-9">
                    <i class="ti ti-book text-warning fs-13 flex-shrink-0"></i>
                    <h2 class="mb-0 fw-medium fs-10 hstack align-items-start">
                    </h2>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card notAllowed">
              <div class="card-body">
                <div class="hstack justify-content-between py-3">
                  <h5 class="mb-0 fw-medium">Formations complétées
                  </h5>
                  <div class="hstack gap-9">
                    <i class="ti ti-check text-success fs-13 flex-shrink-0"></i>
                    <h2 class="mb-0 fw-medium fs-10 hstack align-items-start">15</h2>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="row">
          <div class="col-md-6">
            <div class="card text-bg-success ">
              <div class="card-body">
                <h5 class="text-white fw-normal">Total Profit</h5>
              </div>
              <div id="total-profit"></div>
              <div class="card-body">
                <h5 class="fs-6 text-white mb-1">43.16%</h5>
                <h6 class="text-white fw-medium mb-0">Avg. Commission</h6>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card text-bg-primary ">
              <div class="card-body">
                <h5 class="text-white fw-normal">Total Profit</h5>
              </div>
              <div id="total-profit2"></div>
              <div class="card-body">
                <h5 class="fs-6 text-white mb-1">24.3K</h5>
                <h6 class="text-white fw-medium mb-0">New Candidates</h6>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card coverage-bg ">
              <div class="card-body pb-3">
                <h5 class="text-white fw-normal">Coverage</h5>
              </div>
              <div id="coverage"></div>
              <div class="card-body pt-2">
                <h5 class="fs-6 text-white mb-1">24.3K</h5>
                <h6 class="text-white fw-medium mb-0">New Candidates</h6>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card text-bg-secondary ">
              <div class="card-body">
                <h5 class="text-white fw-normal">Pending Tasks</h5>
              </div>
              <div id="pending-tasks"></div>
              <div class="card-body">
                <h5 class="fs-6 text-white mb-1">18 Days</h5>
                <h6 class="text-white fw-medium mb-0">Time to finish</h6>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="container mt-3">
        <div class="row">
          <div class="col-4">
            <a href="#" class="btn btn-primary w-100">
              {{ __('menus.my_qr_code') }}
            </a>
          </div>
          <div class="col-4">
            <a href="#" class="btn btn-primary w-100">
              {{ __('menus.training_requests') }}
            </a>
          </div>
          <div class="col-4">
            <a href="#" class="btn btn-primary w-100">
              {{ __('menus.contractor_inventory_consultation') }}
            </a>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <div class="legend-box">
              <p>
                Legend:
              </p>
              <span class="nothing-assigned">
              </span>
              Nothing assigned
              <span class="not-started">
              </span>
              Not Started
              <span class="in-progress">
              </span>
              In progress
              <span class="all-done">
              </span>
              All Done
            </div>
          </div>
        </div>
        <div class="row">
          @foreach($categories as $category)
          <div class="col-sm-6 col-xxl-4">
            <div class="card overflow-hidden rounded-2 border">
              <div class="position-relative">
                <a href="{{ url(app()->getLocale() . '/users/dashboard/' . $category->id) }}" class="hover-img d-block overflow-hidden">
                  <img src="{{ Storage::url($category->image) }}" class="card-img-top rounded-0" alt="{{ $category->name }}">
                </a>
                <a href="javascript:void(0)" class="text-bg-primary rounded-circle p-2 text-white d-inline-flex position-absolute bottom-0 end-0 mb-n3 me-3">
                  <i class="ti ti-basket fs-4"></i>
                </a>
              </div>
              <div class="card-body pt-3 p-4">
                <h6 class="fw-semibold fs-4">{{ __("menus.$category->code") }}</h6>
                <div class="d-flex align-items-center justify-content-between">
                  <h6 class="fw-semibold fs-4 mb-0">{{ __('other.click_here') }}</h6>
                  <ul class="list-unstyled d-flex align-items-center mb-0">
                    <li><i class="ti ti-star text-warning"></i></li>
                    <li><i class="ti ti-star text-warning"></i></li>
                    <li><i class="ti ti-star text-warning"></i></li>
                    <li><i class="ti ti-star text-warning"></i></li>
                    <li><i class="ti ti-star text-warning"></i></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>



        <div class="col-lg-12">
          <H1>Catalogue Training</H1>
        </div>



        <div id="carouselExampleControls" class="carousel carousel-dark slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <div class="row">
                <div class="col-lg-4">
                  <div class="card">
                    <a href="javascript:void(0)">
                      <img class="card-img-top img-responsive" src="{{ asset('assets/images/blog/blog-img1.jpg')}}" alt="Card" />
                    </a>
                    <div class="card-body">
                      <div class="hstack mb-6">
                        <h2>20 May 2024</h2>
                        <div class="ms-auto">
                          <a href="javascript:void(0)" class="link hstack gap-1 lh-1 fw-light link-primary fs-3 fw-normal text-muted">
                            <i class="ti ti-message-circle-2 fs-5"></i>3 Comments
                          </a>
                        </div>
                      </div>
                      <h4 class="mb-0">
                        Featured Hydroflora Pots Garden & Outdoors
                      </h4>
                    </div>
                  </div>
                </div>



                <div class="col-lg-4">
                  <div class="card">
                    <a href="javascript:void(0)">
                      <img class="card-img-top img-responsive" src="{{ asset('assets/images/blog/blog-img2.jpg')}}" alt="Card" />
                    </a>
                    <div class="card-body">
                      <div class="hstack mb-6">
                        <h2>20 May 2024</h2>
                        <div class="ms-auto">
                          <a href="javascript:void(0)" class="link hstack gap-1 lh-1 fw-light link-primary fs-3 fw-normal text-muted">
                            <i class="ti ti-message-circle-2 fs-5"></i>3 Comments
                          </a>
                        </div>
                      </div>
                      <h4 class="mb-0">
                        Featured Hydroflora Pots Garden & Outdoors
                      </h4>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="card">
                    <a href="javascript:void(0)">
                      <img class="card-img-top img-responsive" src="{{ asset('assets/images/blog/blog-img3.jpg')}}" alt="Card" />
                    </a>
                    <div class="card-body">
                      <div class="hstack mb-6">
                        <h2>20 May 2024</h2>
                        <div class="ms-auto">
                          <a href="javascript:void(0)" class="link hstack gap-1 lh-1 fw-light link-primary fs-3 fw-normal text-muted">
                            <i class="ti ti-message-circle-2 fs-5"></i>3 Comments
                          </a>
                        </div>
                      </div>
                      <h4 class="mb-0">
                        Featured Hydroflora Pots Garden & Outdoors
                      </h4>
                    </div>
                  </div>
                </div>

              </div>



            </div>
            <div class="carousel-item">



              <div class="row">

                <div class="col-lg-4">
                  <div class="card">
                    <a href="javascript:void(0)">
                      <img class="card-img-top img-responsive" src="{{ asset('assets/images/blog/blog-img1.jpg')}}" alt="Card" />
                    </a>
                    <div class="card-body">
                      <div class="hstack mb-6">
                        <h2>20 May 2024</h2>
                        <div class="ms-auto">
                          <a href="javascript:void(0)" class="link hstack gap-1 lh-1 fw-light link-primary fs-3 fw-normal text-muted">
                            <i class="ti ti-message-circle-2 fs-5"></i>3 Comments
                          </a>
                        </div>
                      </div>
                      <h4 class="mb-0">
                        Featured Hydroflora Pots Garden & Outdoors
                      </h4>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4">
                  <div class="card">
                    <a href="javascript:void(0)">
                      <img class="card-img-top img-responsive" src="{{ asset('assets/images/blog/blog-img1.jpg')}}" alt="Card" />
                    </a>
                    <div class="card-body">
                      <div class="hstack mb-6">
                        <h2>20 May 2024</h2>
                        <div class="ms-auto">
                          <a href="javascript:void(0)" class="link hstack gap-1 lh-1 fw-light link-primary fs-3 fw-normal text-muted">
                            <i class="ti ti-message-circle-2 fs-5"></i>3 Comments
                          </a>
                        </div>
                      </div>
                      <h4 class="mb-0">
                        Featured Hydroflora Pots Garden & Outdoors
                      </h4>
                    </div>
                  </div>
                </div>


                <div class="col-lg-4">
                  <div class="card">
                    <a href="javascript:void(0)">
                      <img class="card-img-top img-responsive" src="{{ asset('assets/images/blog/blog-img1.jpg')}}" alt="Card" />
                    </a>
                    <div class="card-body">
                      <div class="hstack mb-6">
                        <h2>20 May 2024</h2>
                        <div class="ms-auto">
                          <a href="javascript:void(0)" class="link hstack gap-1 lh-1 fw-light link-primary fs-3 fw-normal text-muted">
                            <i class="ti ti-message-circle-2 fs-5"></i>3 Comments
                          </a>
                        </div>
                      </div>
                      <h4 class="mb-0">
                        Featured Hydroflora Pots Garden & Outdoors
                      </h4>
                    </div>
                  </div>
                </div>

              </div>


            </div>

          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </div>
  </div>
  <button class="btn btn-primary p-3 rounded-circle d-flex align-items-center justify-content-center customizer-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
    <i class="icon ti ti-settings fs-7"></i>
  </button>
</div>

@endsection