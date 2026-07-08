class Like {
  constructor() {
    this.favBtns = Array.from(document.querySelectorAll('.fav-btn'));
    if (!this.favBtns.length) return;
    this.likes = window.homezData?.likes || [];
    this.ajaxUrl = window.homezData?.ajaxUrl || '';
    this.nonce = window.homezData?.nonce || '';
    this.loggedIn = window.homezData?.isLoggedIn || false;
    this.init();

    console.log('homezData', window.homezData);
  }

  init() {
    // Set initial state from server
    this.favBtns.forEach((btn) => {
      const id = btn.dataset.listingId;
      if (this.likes.includes(parseInt(id))) {
        this.setLiked(btn, true);
      }
      btn.addEventListener('click', () => this.toggle(btn));
    });
  }

  toggle(btn) {
    if (!this.loggedIn) {
      window.location.href = window.homezData?.loginUrl || '/login';
      return;
    }

    const id = btn.dataset.listingId;
    const liked = btn.getAttribute('data-liked') === 'true';

    // Optimistic UI update
    this.setLiked(btn, !liked);

    // Send to server
    fetch(this.ajaxUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        action: 'homez_toggle_like',
        nonce: this.nonce,
        listing_id: id,
      }),
    })
      .then((res) => res.json())
      .then((data) => {
        if (!data.success) {
          // Revert on failure
          this.setLiked(btn, liked);
        }
      })
      .catch(() => {
        // Revert on error
        this.setLiked(btn, liked);
      });
  }

  setLiked(btn, liked) {
    const svg = btn.querySelector('svg');
    btn.setAttribute('data-liked', liked);
    btn.setAttribute(
      'aria-label',
      liked ? 'Remove from favorites' : 'Add to favorites',
    );
    svg.setAttribute('fill', liked ? 'currentColor' : 'none');
    svg.setAttribute('stroke', liked ? 'none' : 'currentColor');
  }
}

export default Like;
