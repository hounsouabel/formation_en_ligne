{{-- filepath: c:\xampp\htdocs\agrivision\resources\views\pages\leçons\lives\index.blade.php --}}
@include('layout_admin.css')

<body>
  <div class="container-scroller">
    @include('layout_admin.nav')
    <div class="container-fluid page-body-wrapper">
      @include('layout_trainer.side')
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Liste des Leçons Lives</h4>
                  <div>
                    <a class="nav-link" href="{{ route('leçons.lives.create') }}">
                      <button type="button" class="btn btn-primary btn-icon-text btn-rounded">
                        <i class="ti-plus btn-icon-prepend"></i>Ajouter une leçon live
                      </button>
                    </a>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>Titre</th>
                          <th>Lien du live</th>
                          <th>Durée</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse ($lecons as $lecon)
                          <tr>
                            <td>{{ $lecon->titre }}</td>
                            <td>
                              @if($lecon->live_link)
                                <a href="{{ $lecon->live_link }}" target="_blank">{{ $lecon->live_link }}</a>
                              @else
                                -
                              @endif
                            </td>
                            <td>{{ $lecon->duree ?? '-' }}</td>
                            <td>
                              <form id="delete-form-{{ $lecon->id }}" action="{{ route('leçons.lives.destroy', $lecon->id) }}" method="POST" class="d-inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="icon-btn delete-btn" onclick="confirmDelete({{ $lecon->id }})">
                                  <i class="ti-trash"></i>
                                </button>
                              </form>
                            </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="4" class="text-center">Aucune leçon live pour le moment.</td>
                          </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @include('layout_admin.footer')
      </div>
    </div>
  </div>
  @include('layout_admin.js')
</body>