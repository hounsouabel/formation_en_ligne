@include('layout_admin.css')

<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    @include('layout_admin.nav')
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
              <div class="carte1">
                <div class="carte1-inner">
                  <div class="carte1-front">
                    <p>Agrivision Holding Executive Academy</p>
                  </div>
                  <div class="carte1-back">
                    <p>Back Side</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
              <div class="carte2">
                <div class="carte2-inner">
                  <div class="carte2-front">
                    <p>Agrivision Holding Executive Academy</p>
                  </div>
                  <div class="carte2-back">
                    <p>Back Side</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
              <div class="carte3">
                <div class="carte3-inner">
                  <div class="carte3-front">
                    <p>Agrivision Holding Executive Academy</p>
                  </div>
                  <div class="carte3-back">
                    <p>Back Side</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
              <div class="carte4">
                <div class="carte4-inner">
                  <div class="carte4-front">
                    <p>Agrivision Holding Executive Academy</p>
                  </div>
                  <div class="carte4-back">
                    <p>Back Side</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <img src="images/agrivision_logo.png" alt="Bienvenue" class="welcome-image">
          </div>
          <div class="rows">
            <h1 class="welcome-admin">Prêt à diriger ? Bienvenue ! 🏆</h1>
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        @include('layout_admin.footer')
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  @include('layout_admin.js')
  <!-- End custom js for this page-->
</body>

</html>

