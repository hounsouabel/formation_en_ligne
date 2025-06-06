{{-- filepath: c:\xampp\htdocs\agrivision\resources\views\pages\leçons\lives\create.blade.php --}}
@include('layout_admin.css')

<body>
  <div class="container-scroller">
    @include('layout_admin.nav')
    <div class="container-fluid page-body-wrapper">
      @include('layout_trainer.side')
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-8 mx-auto grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Créer une Leçon Live</h4>
                  <form action="{{ route('leçons.lives.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                      <label for="titre">Titre du live</label>
                      <input type="text" name="titre" id="titre" class="form-control" required>
                    </div>
                    <div class="form-group">
                      <label>Durée</label>
                      <div class="d-flex align-items-center">
                        <input type="number" min="0" max="99" name="duree[h]" class="form-control" style="width:70px;" value="00" placeholder="hh" required>
                        <span class="mx-1">h</span>
                        <input type="number" min="0" max="59" name="duree[min]" class="form-control" style="width:70px;" value="00" placeholder="mm" required>
                        <span class="mx-1">min</span>
                        <input type="number" min="0" max="59" name="duree[s]" class="form-control" style="width:70px;" value="00" placeholder="ss" required>
                        <span class="mx-1">s</span>
                      </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Créer le live</button>
                  </form>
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