@include('layout_admin.css')

<body>
  <div class="container-scroller">
    <!-- partial:../../partials/_navbar.html -->
    @include('layout_admin.nav')
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:../../partials/_sidebar.html -->
      
      @include('layout_admin.side')
      
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Striped Table</h4>
                  <div>
                    <a class="nav-link" href="">
                        <button type="button" class="btn btn-primary btn-icon-text btn-rounded">
                            <i class="ti-plus btn-icon-prepend"></i>Ajouter une catégorie
                        </button>
                    </a>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>
                            Nom
                          </th>
                          <th>
                            Prénoms
                          </th>
                          <th>
                            Email
                          </th>
                          <th>
                            Téléphone
                          </th>
                          <th>
                            Domaine de dormation
                          </th>
                          <th>
                            CV
                          </th>
                          <th>
                            Photo
                          </th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach ($formateurs as $formateur)
                      <tr>
                        <td>{{ $formateur->nom }}</td>
                        <td>{{ $formateur->prenom }}</td>
                        <td>{{ $formateur->email }}</td>
                        <td>{{ $formateur->telephone }}</td>
                        <td>{{ $formateur->domaine_formation }}</td>
                        <td>
                          @if ($formateur->cv)
                            <a href="{{ asset('storage/' . $formateur->cv) }}" target="_blank" class="btn btn-info btn-sm">
                              Voir le CV
                            </a>
                          @else
                            <span>Aucun CV</span>
                          @endif
                        </td>
                        <td>
                          @if ($formateur->photo)
                            <a href="{{ asset('storage/' . $formateur->photo) }}" target="_blank" class="btn btn-primary btn-sm">
                              Voir la photo
                            </a>
                          @else
                            <span>Aucune photo</span>
                          @endif
                        </td>
                        <td class="actions-column">
                          <form action="" method="POST" class="d-inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="icon-btn delete-btn">
                              <i class="ti-trash"></i>
                            </button>
                          </form>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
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
