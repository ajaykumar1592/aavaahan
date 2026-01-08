<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="reviewModalLabel">Write a Review</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ isset($booking) ? route('renter.bookings.rate', $booking->id) : '#' }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-bold">Rating</label>
            <div class="star-rating fs-3 text-warning">
              <i class="bx bx-star cursor-pointer" onclick="setRating(1)"></i>
              <i class="bx bx-star cursor-pointer" onclick="setRating(2)"></i>
              <i class="bx bx-star cursor-pointer" onclick="setRating(3)"></i>
              <i class="bx bx-star cursor-pointer" onclick="setRating(4)"></i>
              <i class="bx bx-star cursor-pointer" onclick="setRating(5)"></i>
            </div>
            <input type="hidden" name="rating" id="reviewRating" value="5">
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Your Comment</label>
            <textarea name="comment" class="form-control" rows="4"
              placeholder="How was your experience with this vehicle and owner?"></textarea>
          </div>
        </div>
        <div class="modal-footer border-top-0">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Submit Review</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function setRating(val) {
    document.getElementById('reviewRating').value = val;
    const stars = document.querySelectorAll('.star-rating i');
    stars.forEach((star, index) => {
      if (index < val) {
        star.classList.replace('bx-star', 'bxs-star');
      } else {
        star.classList.replace('bxs-star', 'bx-star');
      }
    });
  }
</script>
<style>
  .cursor-pointer {
    cursor: pointer;
  }
</style>
