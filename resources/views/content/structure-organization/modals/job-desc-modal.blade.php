<div class="modal fade" id="jobDescriptionModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-position"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-job-desc" method="post">
        <div class="modal-body">
          @csrf
          <input type="text" name="positionid" id="positionId">
        </div>
        <div class="text-center py-3">
          <button class="btn btn-sm btn-primary" type="submit">{{ lang('finish') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
