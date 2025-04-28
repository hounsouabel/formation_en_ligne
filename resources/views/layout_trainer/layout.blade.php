@include('layout_trainer.css')

<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    @include('layout_trainer.nav')
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_sidebar.html -->
      @include('layout_trainer.side')
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-bold mb-0">Agrivision Dashboard</h4>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card1">
                <div class="fond1">
                  <div class="card-body">
                    <p class="card-title text-md-center text-xl-left">Gerer les</p>
                    <div class="d-flex flex-wrap justify-content-between justify-content-md-center justify-content-xl-between align-items-center">
                      <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">Cours publié</h3>
                      <i class="ti-book icon-md text-muted mb-0 mb-md-3 mb-xl-0"></i>
                    </div>  
                    <p class="mb-0 mt-2 text-danger"><span class="text-black ml-1"><small>Agrivision</small></span></p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card2">
                <div class="fond2">
                  <div class="card-body">
                    <p class="card-title text-md-center text-xl-left">Gerer les</p>
                    <div class="d-flex flex-wrap justify-content-between justify-content-md-center justify-content-xl-between align-items-center">
                      <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">Leçons conçernées</h3>
                      <i class="ti-agenda icon-md text-muted mb-0 mb-md-3 mb-xl-0"></i>
                    </div>  
                    <p class="mb-0 mt-2 text-danger"><span class="text-black ml-1"><small>Agrivision</small></span></p>
                  </div>
                </div>  
              </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card3">
                <div class="fond3">
                  <div class="card-body">
                    <p class="card-title text-md-center text-xl-left">Gerer les</p>
                    <div class="d-flex flex-wrap justify-content-between justify-content-md-center justify-content-xl-between align-items-center">
                      <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">Avis proposées</h3>
                      <i class="ti-comment-alt icon-md text-muted mb-0 mb-md-3 mb-xl-0"></i>
                    </div>  
                    <p class="mb-0 mt-2 text-success"><span class="text-black ml-1"><small>Agrivision</small></span></p>
                  </div>
                </div>  
              </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card">
                <div class="fond4">
                  <div class="card-body">
                    <p class="card-tit text-md-center text-xl-left">GERER LES</p>
                    <div class="d-flex flex-wrap justify-content-between justify-content-md-center justify-content-xl-between align-items-center">
                      <h3 class="mb-0 mb-md-2 mb-xl order-md-1 order-xl-0">Messages reçus/envoyées</h3>
                      <i class="ti-email icon-md text-mutede mb-0 mb-md-3 mb-xl-0"></i>
                    </div>  
                    <p class="mb-0 mt-2 text-success"><span class="text-black ml-1"><small class="text">Agrivision</small></span></p>
                  </div>
                </div> 
              </div>
            </div>
          </div>
          <div class="row">
            <img src="images/agrivision_logo.png" alt="Bienvenue" class="welcome-image">
          </div>
          <div class="rows">
            <h1 class="welcome-trainer">Prêt à diriger ? Bienvenue ! 🏆</h1>
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        @include('layout_trainer.footer')
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  @include('layout_trainer.js')
  <!-- End custom js for this page-->
</body>

</html>

