<div class="modal fade" id="addJobModal" tabindex="-1" aria-labelledby="addJobModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addJobModalLabel">Add New Job</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="addJobForm" action="{{ route('job.store') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label for="jobTitle" class="form-label">Job Title</label>
            <input type="text" class="form-control" id="jobTitle" name="job_title" required>
          </div>
          <div class="mb-3">
            <label for="job_description" class="form-label">Job Description</label>
            <textarea name="job_description" id="job_description" class="form-control" rows="5" placeholder="Enter the job description..."></textarea>
          </div>
          <div class="mb-3">
            <label for="skills_required" class="form-label">Skills Required</label>
            <!-- CORRECTED: Changed name from "skillsrequired" to "skills_required" -->
            <textarea name="skills_required" id="skills_required" class="form-control" rows="3" placeholder="Enter skills separated by commas..."></textarea>
          </div>
          <div class="mb-3">
            <label for="experience" class="form-label">Experience</label>
            <input type="text" class="form-control" id="experience" name="experience" required>
          </div>
          <div class="mb-3">
            <label for="qualification" class="form-label">Qualification</label>
            <input type="text" class="form-control" id="qualification" name="qualification" required>
          </div>
          <div class="mb-3">
            <label for="roles_responsibilities" class="form-label">Roles & Responsibilities</label>
            <textarea name="roles_responsibilities" id="roles_responsibilities" class="form-control" rows="5" placeholder="Describe the roles and responsibilities..."></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" form="addJobForm" class="btn btn-primary">Save Job</button>
      </div>
    </div>
  </div>
</div>