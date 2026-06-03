class ReviewTestimony {
  constructor() {
    this.track = document.getElementById('reviewsTrack');
    this.dotsWrap = document.getElementById('reviewsDots');

    if (!this.track || !this.dotsWrap) return;

    this.cards = Array.from(this.track.querySelectorAll('.review-card'));
    this.gap = 20;
    this.currentPage = 0;
    this.visibleCount = this.getVisible();

    let startX = 0;
    this.track.addEventListener(
      'touchstart',
      (e) => {
        startX = e.touches[0].clientX;
      },
      { passive: true },
    );
    this.track.addEventListener('touchend', (e) => {
      const diff = startX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 40)
        this.goTo(this.currentPage + (diff > 0 ? 1 : -1));
    });

    window.addEventListener('resize', () => this.init());
    this.init();
  }

  getVisible() {
    const w = window.innerWidth;
    if (w < 600) return 1;
    if (w < 900) return 2;
    if (w < 1100) return 3;
    return 4;
  }

  buildDots() {
    this.dotsWrap.innerHTML = '';
    const pages = Math.ceil(this.cards.length / this.visibleCount);
    for (let i = 0; i < pages; i++) {
      const d = document.createElement('button');
      d.className = 'dot' + (i === this.currentPage ? ' active' : '');
      d.setAttribute('aria-label', 'Page ' + (i + 1));
      d.addEventListener('click', () => this.goTo(i));
      this.dotsWrap.appendChild(d);
    }
  }

  goTo(page) {
    const pages = Math.ceil(this.cards.length / this.visibleCount);
    this.currentPage = Math.max(0, Math.min(page, pages - 1));
    const cardWidth =
      (this.track.parentElement.offsetWidth -
        this.gap * (this.visibleCount - 1)) /
      this.visibleCount;
    this.track.style.transform =
      'translateX(-' +
      this.currentPage * this.visibleCount * (cardWidth + this.gap) +
      'px)';
    this.dotsWrap.querySelectorAll('.dot').forEach((d, i) => {
      d.classList.toggle('active', i === this.currentPage);
    });
  }

  init() {
    this.visibleCount = this.getVisible();
    const cardWidth =
      (this.track.parentElement.offsetWidth -
        this.gap * (this.visibleCount - 1)) /
      this.visibleCount;
    this.cards.forEach((c) => {
      c.style.flex = '0 0 ' + cardWidth + 'px';
    });
    this.buildDots();
    this.goTo(this.currentPage);
  }
}

export default ReviewTestimony;
