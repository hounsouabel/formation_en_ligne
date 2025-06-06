<!-- Modal détails formateur -->
<div class="modal fade" id="detailsModal-{{ $formateur->id }}" tabindex="-1" aria-labelledby="detailsModalLabel-{{ $formateur->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header custom-modal-header text-white">
        <h5 class="modal-title" id="detailsModalLabel-{{ $formateur->id }}">Détails du formateur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <p><strong>Nom :</strong> {{ $formateur->nom }}</p>
            <p><strong>Prénom :</strong> {{ $formateur->prenom }}</p>
            <p><strong>Email :</strong> {{ $formateur->email }}</p>
            <p><strong>Téléphone :</strong> {{ $formateur->telephone }}</p>
            <p><strong>Domaine de formation :</strong> {{ $formateur->domaine_formation }}</p>
            <p><strong>CV :</strong>
              @if ($formateur->cv)
                <a href="{{ asset('storage/' . $formateur->cv) }}" target="_blank">{{ $formateur->cv_original_name ?? basename($formateur->cv) }}</a>
                <div class="mt-2">
                    @php
                        $extension = strtolower(pathinfo($formateur->cv, PATHINFO_EXTENSION));
                    @endphp
                    @if($extension === 'pdf')
                        <embed src="{{ asset('storage/' . $formateur->cv) }}" type="application/pdf" style="width:100%; min-height:70vh; border:none;" />
                    @else
                        <a href="{{ asset('storage/' . $formateur->cv) }}" target="_blank" class="btn btn-info">Ouvrir le CV</a>
                    @endif
                </div>
              @else
                Aucun CV
              @endif
            </p>
          </div>
          <div class="col-md-6 text-center">
            <p><strong>Photo :</strong></p>
            <img src="{{ $formateur->photo ? asset('storage/' . $formateur->photo) : asset('/images/default-avatar.jpeg') }}"
                 alt="Photo"
                 class="img-fluid rounded shadow"
                 style="max-height: 200px;">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>