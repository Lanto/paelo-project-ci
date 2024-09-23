@extends('layouts.app-bo')
@section('title','Dashboard')
@section('content')
<div id="main-wrapper">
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
          <div class="card uncover-exciting-enhancements">
            <div class="card-body position-relative z-1 row p-7 py-5">
              <div class="col-xl-7 col-xxl-6">
                <p class="mb-6 text-uppercase fs-3 fw-medium text-muted">Uncover Exciting
                  Enhancements</p>
                <h2 class="mb-6 lh-sm pb-1">Better user experience.
                </h2>
                <h6 class="fw-normal">Find additional information in our most recent blog entry.
                </h6>
                <div class="hstack gap-9 mt-7 mb-5 pb-1">
                  <div class="hstack gap-2">
                    <div class="round-36 bg-white rounded-circle hstack justify-content-center">
                      <i class="ti ti-user fs-5 text-success"></i>
                    </div>
                    <div>
                      <p class="mb-0 fs-2">Team</p>
                      <h6 class="mb-0 fs-2">Up to 240</h6>
                    </div>
                  </div>
                  <div class="hstack gap-2">
                    <div class="round-36 bg-white rounded-circle hstack justify-content-center">
                      <i class="ti ti-circles-relation fs-5 text-primary"></i>
                    </div>
                    <div>
                      <p class="mb-0 fs-2">Progress</p>
                      <h6 class="mb-0 fs-2">Almost 85%</h6>
                    </div>
                  </div>
                </div>
                <a href="javascript:void(0)" class="btn btn-primary fs-3 py-2 fs-3 py-2">Discover updates</a>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="card">
                <div class="card-body">
                  <div class="hstack justify-content-between py-3">
                    <h5 class="mb-0 fw-medium">Formations Assignées
                    </h5>
                    <div class="hstack gap-9">
                      <i class="ti ti-book text-warning fs-13 flex-shrink-0"></i>
                      <h2 class="mb-0 fw-medium fs-10 hstack align-items-start">5
                      </h2>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card">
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
              <div class="card text-bg-success">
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
              <div class="card text-bg-primary">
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
              <div class="card coverage-bg">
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
              <div class="card text-bg-secondary">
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
        <div class="col-lg-4">
          <div class="card w-100">
            <div class="card-body">
              <div class="d-flex flex-row">
                <div>
                  <img src="../assets/images/profile/user-1.jpg" alt="user" class="rounded-circle" width="96" />
                </div>
                <div class="ps-9">
                  <h3 class="fs-6">Markarn Doe</h3>
                  <h6 class="text-muted fw-normal">Designer</h6>
                  <button class="btn bg-success-subtle text-success">
                    Follow
                  </button>
                </div>
              </div>
              <div class="row mt-4 py-3">
                <div class="col text-center border-end">
                  <h2>14</h2>
                  <h6 class="text-muted fw-medium mb-0">Photos</h6>
                </div>
                <div class="col text-center border-end">
                  <h2>54</h2>
                  <h6 class="text-muted fw-medium mb-0">Videos</h6>
                </div>
                <div class="col text-center">
                  <h2>145</h2>
                  <h6 class="text-muted fw-medium mb-0">Tasks</h6>
                </div>
              </div>
            </div>
            <div class="card-body border-top">
              <p class="text-center text-muted mb-9 fs-3 h-65" data-simplebar>
                Lorem Ipsum is simply dummy text of the printing and type setting industry.
                Lorem Ipsum has beenorem Ipsum is simply dummy text of the printing
                and type setting industry.
              </p>
              <ul class="list-unstyled hstack justify-content-center gap-9 mb-0">
                <li>
                  <a class="text-muted link-primary" href="javascript:void(0)">
                    <i class="ti ti-brand-facebook fs-6"></i>
                  </a>
                </li>
                <li>
                  <a class="text-muted link-primary" href="javascript:void(0)">
                    <i class="ti ti-brand-twitter fs-6"></i>
                  </a>
                </li>
                <li>
                  <a class="text-muted link-primary" href="javascript:void(0)">
                    <i class="ti ti-brand-linkedin fs-6"></i>
                  </a>
                </li>
                <li>
                  <a class="text-muted link-primary" href="javascript:void(0)">
                    <i class="ti ti-brand-youtube fs-6"></i>
                  </a>
                </li>
                <li>
                  <a class="text-muted link-primary" href="javascript:void(0)">
                    <i class="ti ti-world fs-6"></i>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="card">
            <div class="card-body pb-0">
              <div class="d-md-flex no-block align-items-center mb-4">
                <h4 class="card-title">Product Calculation</h4>
                <div class="ms-auto">
                  <ul class="list-unstyled mb-0 hstack gap-3">
                    <li>
                      <h6 class="text-muted mb-0 hstack gap-2 fw-medium">
                        <span class="text-bg-info round-10 rounded-circle"></span>2016
                      </h6>
                    </li>
                    <li>
                      <h6 class="text-muted mb-0 hstack gap-2 fw-medium">
                        <span class="text-bg-success round-10 rounded-circle"></span>2023
                      </h6>
                    </li>
                  </ul>
                </div>
              </div>
              <div id="product-calculation" class="mx-n2"></div>
            </div>
          </div>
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
                      <img class="card-img-top img-responsive" src="../assets/images/blog/blog-img1.jpg" alt="Card" />
                    </a>
                    <div class="card-body">
                      <div class="hstack mb-6">
                        <span class="fs-3 fw-normal">20 May 2024</span>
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
              <img class="card-img-top img-responsive" src="../assets/images/blog/blog-img2.jpg" alt="Card" />
            </a>
            <div class="card-body">
              <div class="hstack mb-6">
                <span class="fs-3 fw-normal">20 May 2024</span>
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
              <img class="card-img-top img-responsive" src="../assets/images/blog/blog-img3.jpg" alt="Card" />
            </a>
            <div class="card-body">
              <div class="hstack mb-6">
                <span class="fs-3 fw-normal">20 May 2024</span>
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
                  <div class="card" style="width: 18rem;">
                    <img src="..." class="card-img-top" alt="...">
                    <div class="card-body">
                      <h5 class="card-title">Card title</h5>
                      <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                      <a href="#" class="btn btn-primary">Go somewhere</a>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4">
                  <div class="card" style="width: 18rem;">
                    <img src="..." class="card-img-top" alt="...">
                    <div class="card-body">
                      <h5 class="card-title">Card title</h5>
                      <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                      <a href="#" class="btn btn-primary">Go somewhere</a>
                    </div>
                  </div>
                </div>


                <div class="col-lg-4">
                  <div class="card" style="width: 18rem;">
                    <img src="..." class="card-img-top" alt="...">
                    <div class="card-body">
                      <h5 class="card-title">Card title</h5>
                      <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                      <a href="#" class="btn btn-primary">Go somewhere</a>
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