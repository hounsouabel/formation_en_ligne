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
                    <a class="nav-link" href="{{route('formateurs.create')}}">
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
                            N°
                          </th>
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
                            Mot de passe
                          </th>
                          <th>
                            Biographie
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
                      @foreach ($formateurs as $user)
                        <tr data-item-id="1">
                          <td class="py-1">
                            {{$user->id}}
                          </td>
                          <td>
                            {{$user->nom ?? 'À compléter'}}
                          </td>
                          <td>
                            {{$user->prenom}}
                          </td>
                          <td>
                            {{$user->email}}
                          </td>
                          <td>
                            {{$user->telephone}}
                          </td>
                          <td>
                            {{$user->password}}
                          </td>
                          <td>
                            {{$user->biographie}}
                          </td>
                          <td>
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="User Photo" style="width: 50px; height: 50px; border-radius: 50%;">
                          </td>
                          <td class="actions-column">
                            <div class="actions-container">
                                <!-- Icône Modifier -->
                                <a href="{{route('users.edit', $user->id)}}" class="icon-btn edit-btn">
                                    <i class="ti-pencil"></i>
                                </a>
                                <!-- Icône Supprimer -->
                                <form id="delete-form-{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="icon-btn delete-btn" onclick="confirmDelete({{ $user->id }})">
                                        <i class="ti-trash"></i>
                                    </button>
                                </form>
                            </div>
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
