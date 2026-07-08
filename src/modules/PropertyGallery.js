class PropertyGallery {
  constructor() {
    this.lightbox = document.getElementById('lightbox');
    this.galleryMore = document.getElementById('gallery-more');
    if (!this.lightbox || !this.galleryMore) return;

    // Full image list passed from PHP (falls back to the visible <img> srcs)
    this.images =
      Array.isArray(window.HOMEZ_GALLERY) && window.HOMEZ_GALLERY.length
        ? window.HOMEZ_GALLERY
        : Array.from(document.querySelectorAll('.gallery-item img')).map(
            (img) => img.src,
          );

    this.img = document.getElementById('lightboxImg');
    this.countEl = document.getElementById('lightboxCount');
    this.closeBtn = this.lightbox.querySelector('.lightbox-close');
    this.prevBtn = this.lightbox.querySelector('.lightbox-prev');
    this.nextBtn = this.lightbox.querySelector('.lightbox-next');
    this.index = 0;

    this.init();
  }

  init() {
    document.querySelectorAll('.gallery-item').forEach((item) => {
      item.addEventListener('click', () => {
        const i = parseInt(item.getAttribute('data-index'), 10) || 0;
        this.open(i);
      });
    });

    this.closeBtn.addEventListener('click', () => this.close());
    this.prevBtn.addEventListener('click', () => this.step(-1));
    this.nextBtn.addEventListener('click', () => this.step(1));

    this.lightbox.addEventListener('click', (e) => {
      if (e.target === this.lightbox) this.close();
    });

    document.addEventListener('keydown', (e) => {
      if (!this.lightbox.classList.contains('open')) return;
      if (e.key === 'Escape') this.close();
      if (e.key === 'ArrowLeft') this.step(-1);
      if (e.key === 'ArrowRight') this.step(1);
    });
  }

  open(i) {
    this.index = i;
    this.render();
    this.lightbox.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  close() {
    this.lightbox.classList.remove('open');
    document.body.style.overflow = '';
  }

  step(dir) {
    this.index = (this.index + dir + this.images.length) % this.images.length;
    this.render();
  }

  render() {
    this.img.src = this.images[this.index];
    this.countEl.textContent = this.index + 1 + ' / ' + this.images.length;
  }
}

export default PropertyGallery;
