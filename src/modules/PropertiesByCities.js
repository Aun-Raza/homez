class PropertiesByCities {
  constructor() {
    this.track = document.getElementById('citiesTrack');
    this.prevBtn = document.getElementById('citiesPrev');
    this.nextBtn = document.getElementById('citiesNext');

    if (!this.track || !this.prevBtn || !this.nextBtn) return;

    this.cards = Array.from(this.track.querySelectorAll('.city-card'));
    this.gap = 20;
    this.currentPage = 0;
    this.visibleCount = this.getVisible();

    this.prevBtn.addEventListener('click', () =>
      this.goTo(this.currentPage - 1),
    );
    this.nextBtn.addEventListener('click', () =>
      this.goTo(this.currentPage + 1),
    );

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

  updateArrows(pages) {
    this.prevBtn.classList.toggle('disabled', this.currentPage === 0);
    this.nextBtn.classList.toggle('disabled', this.currentPage >= pages - 1);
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
    this.updateArrows(pages);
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
    this.goTo(this.currentPage);
  }
}

export default PropertiesByCities;
