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
                          <th>
                            Actions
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
                            {{ basename($formateur->cv) }}
                          @else
                            <span>Aucun CV</span>
                          @endif
                        </td>
                        <td>
                          <img
                            src="{{ $formateur->photo ? asset('storage/' . $formateur->photo) : asset('/images/default-avatar.jpeg') }}"
                            alt="Photo"
                            style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                        </td>
                        <td class="actions-column">
                          <div class="actions-container">
                            <!-- Icône Détails -->
                            <button type="button" class="icon-btn details-btn" data-bs-toggle="modal" data-bs-target="#detailsModal-{{ $formateur->id }}">
                              <i class="ti-eye"></i>
                            </button>
                            <!-- Icône Supprimer -->
                            <form id="delete-form-{{ $formateur->id }}" action="{{ route('formateurs.destroy', $formateur->id) }}" method="POST" class="d-inline-block">
                              @csrf
                              @method('DELETE')
                              <button type="button" class="icon-btn delete-btn" onclick="confirmDelete({{ $formateur->id }})">
                                <i class="ti-trash"></i>
                              </button>
                            </form>
                          </div>
                        </td>
                      </tr>
                      <!-- Modal pour afficher les détails -->
                      @include('pages.formateurs.modal')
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
