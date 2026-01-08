<div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold" id="shareModalLabel">Share this vehicle</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="text-muted small mb-3">Share this link via</p>
        <div class="d-flex justify-content-between mb-4">
          <a href="#" class="btn btn-outline-primary btn-icon rounded-circle shadow-sm" title="Facebook">
            <i class="bx bxl-facebook"></i>
          </a>
          <a href="#" class="btn btn-outline-info btn-icon rounded-circle shadow-sm" title="Twitter">
            <i class="bx bxl-twitter"></i>
          </a>
          <a href="#" class="btn btn-outline-success btn-icon rounded-circle shadow-sm" title="WhatsApp">
            <i class="bx bxl-whatsapp"></i>
          </a>
          <a href="#" class="btn btn-outline-danger btn-icon rounded-circle shadow-sm" title="Email">
            <i class="bx bx-envelope"></i>
          </a>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control bg-light" id="shareLink" value="{{ url()->current() }}" readonly>
          <button class="btn btn-primary" type="button" id="copyLinkBtn">Copy</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('copyLinkBtn').addEventListener('click', function() {
    const copyText = document.getElementById('shareLink');
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value);

    this.innerText = 'Copied!';
    this.classList.replace('btn-primary', 'btn-success');

    setTimeout(() => {
      this.innerText = 'Copy';
      this.classList.replace('btn-success', 'btn-primary');
    }, 2000);
  });
</script>
