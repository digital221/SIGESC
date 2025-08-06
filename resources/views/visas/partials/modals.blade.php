<!-- Modal Examiner -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Examiner la demande</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form class="ajax-form" action="{{ route('visas.review', $visa) }}" method="POST" data-action="review">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Notes d'examen</label>
            <textarea class="form-control" name="notes" rows="3" placeholder="Notes optionnelles..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-warning">Mettre en examen</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Approuver -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Approuver la demande</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form class="ajax-form" action="{{ route('visas.approve', $visa) }}" method="POST" data-action="approve">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Motif d'approbation</label>
            <textarea class="form-control" name="reason" rows="3" placeholder="Motif optionnel..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-success">Approuver</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Rejeter -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Rejeter la demande</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form class="ajax-form" action="{{ route('visas.reject', $visa) }}" method="POST" data-action="reject">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Motif de rejet <span class="text-danger">*</span></label>
            <textarea class="form-control" name="reason" rows="3" placeholder="Motif obligatoire..." required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-danger">Rejeter</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Programmer Entretien -->
<div class="modal fade" id="interviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Programmer un entretien</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form class="ajax-form" action="{{ route('visas.schedule-interview', $visa) }}" method="POST" data-action="interview">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Date et heure de l'entretien <span class="text-danger">*</span></label>
            <input type="datetime-local" class="form-control" name="interview_date" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea class="form-control" name="notes" rows="3" placeholder="Instructions ou notes..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Programmer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Émettre Visa -->
<div class="modal fade" id="issueModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Émettre le visa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form class="ajax-form" action="{{ route('visas.issue', $visa) }}" method="POST" data-action="issue">
        @csrf
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Numéro de visa <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="visa_number" required placeholder="Ex: SN-2024-001234">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nombre d'entrées <span class="text-danger">*</span></label>
              <select class="form-select" name="visa_entries" required>
                <option value="1">1 entrée</option>
                <option value="2">2 entrées</option>
                <option value="5">5 entrées</option>
                <option value="999">Entrées multiples</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Date d'expiration <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="visa_expiry_date" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-success">Émettre le visa</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Marquer comme Récupéré -->
<div class="modal fade" id="collectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Marquer comme récupéré</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form class="ajax-form" action="{{ route('visas.collect', $visa) }}" method="POST" data-action="collect">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Récupéré par <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="collected_by" required placeholder="Nom de la personne">
          </div>
          <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea class="form-control" name="notes" rows="3" placeholder="Notes de remise..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-dark">Confirmer la récupération</button>
        </div>
      </form>
    </div>
  </div>
</div>
