class PropertyType {
  constructor() {
    this.track = document.getElementById('typesTrack');
    this.dotsWrap = document.getElementById('typesDots');

    if (!this.track || !this.dotsWrap) return;

    this.cards = Array.from(this.track.querySelectorAll('.type-card'));
    this.gap = 20;
    this.currentPage = 0;
    this.visibleCount = this.getVisibleCount();

    this.cards.forEach((card) => {
      card.addEventListener('click', () => {
        this.cards.forEach((c) => c.classList.remove('active'));
        card.classList.add('active');
      });
    });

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

    window.addEventListener('resize', () => this.setCardWidths());
    this.setCardWidths();
  }

  getVisibleCount() {
    const w = window.innerWidth;
    if (w < 480) return 2;
    if (w < 720) return 3;
    if (w < 960) return 4;
    if (w < 1100) return 5;
    return 6;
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
    const offset =
      this.currentPage * this.visibleCount * (cardWidth + this.gap);
    this.track.style.transform = 'translateX(-' + offset + 'px)';
    this.dotsWrap.querySelectorAll('.dot').forEach((d, i) => {
      d.classList.toggle('active', i === this.currentPage);
    });
  }

  setCardWidths() {
    this.visibleCount = this.getVisibleCount();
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

export default PropertyType;
