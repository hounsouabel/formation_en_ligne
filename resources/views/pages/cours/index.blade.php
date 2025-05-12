@include('layout_admin.css')

<body>
  <div class="container-scroller">
    <!-- partial:../../partials/_navbar.html -->
    @include('layout_admin.nav')
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:../../partials/_sidebar.html -->
      
      @include('layout_trainer.side')
      
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Striped Table</h4>
                  <div>
                    <a class="nav-link" href="{{route('cours.create')}}">
                        <button type="button" class="btn btn-primary btn-icon-text btn-rounded">
                            <i class="ti-plus btn-icon-prepend"></i>Ajouter une formation
                        </button>
                    </a>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>
                            Titre
                          </th>
                          <th>
                            Description
                          </th>
                          <th>
                            Prix
                          </th>
                          <th>
                            Image
                          </th>
                          <th>
                            Gratuit
                          </th>
                          <th>
                            Publié
                          </th>
                          <th>
                            Categorie
                          </th>
                          <th>
                            Actions
                          </th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach ($cours as $cour)
                      <tr>
                        <td>{{ $cour->titre }}</td>
                        <td>{{ $cour->description }}</td>
                        <td>{{ $cour->prix }}</td>
                        <td><img src="{{ asset('storage/' . $cour->image) }}" alt="Image" style="width: 50px; height: 50px;"></td>
                        <td>
                          <form action="{{ route('cours.update', $cour->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <label class="switch">
                              <input type="checkbox" onchange="this.form.submit()" {{ $cour->is_free ? 'checked' : '' }}>
                              <span class="check"></span>
                            </label>
                            <input type="hidden" name="is_free" value="{{ $cour->is_free ? 0 : 1 }}">
                          </form>
                        </td>
                      <td>
                        @if (!$cour->is_published)
                          <form action="{{ route('cours.publish', $cour->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary btn-sm">Publier</button>
                          </form>
                        @else
                          <span class="badge badge-success">Publié</span>
                        @endif
                      </td>
                      <td>{{ $cour->categorie->nom }}</td>
                      <td class="actions-column">
                        <div class="actions-container">
                          <!-- Icône Détails -->
                          <button type="button" class="icon-btn details-btn" data-bs-toggle="modal" data-bs-target="#detailsModal-{{ $cour->id }}">
                            <i class="ti-eye"></i>
                          </button>
                          <!-- Icône Modifier -->
                          <a href="{{route('cours.edit', $cour->id)}}" class="icon-btn edit-btn">
                            <i class="ti-pencil"></i>
                          </a>
                          <!-- Icône Supprimer -->
                          <form id="delete-form-{{ $cour->id }}" action="{{ route('cours.destroy', $cour->id) }}" method="POST" class="d-inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="icon-btn delete-btn" onclick="confirmDelete({{ $cour->id }})">
                              <i class="ti-trash"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                    <!-- Modal pour afficher les détails -->
                    @include('pages.cours.modal')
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
