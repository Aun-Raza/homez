class SearchProperties {
  constructor() {
    this.searchTabs = Array.from(document.querySelectorAll('.search-tabs'));
    this.advancedBtn = document.querySelector('.advanced-btn');
    this.overlay = document.getElementById('filtersOverlay');
    this.init();
  }

  init() {
    // Tabs
    this.searchTabs.forEach((tabGroup) => {
      const tabs = Array.from(tabGroup.querySelectorAll('.tab'));
      tabs.forEach((tab) => {
        tab.addEventListener('click', () => this.setTab(tabs, tab));
      });
    });

    // Advanced filters modal
    if (this.advancedBtn && this.overlay) {
      this.modal = this.overlay.querySelector('.filters-modal');
      this.closeBtn = this.overlay.querySelector('.filters-close');
      this.resetBtn = this.overlay.querySelector('.filters-btn-reset');

      this.advancedBtn.addEventListener('click', () => this.openFilters());
      this.closeBtn.addEventListener('click', () => this.closeFilters());
      this.resetBtn.addEventListener('click', () => this.resetFilters());

      // Click outside the modal closes it
      this.overlay.addEventListener('click', (e) => {
        if (e.target === this.overlay) this.closeFilters();
      });

      // Esc closes it
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') this.closeFilters();
      });
    }
  }

  setTab(tabs, el) {
    tabs.forEach((t) => t.classList.remove('active'));
    el.classList.add('active');

    const input = document.getElementById('propertyStatusInput');
    if (input) {
      input.value = el.dataset.value;
    }
  }

  openFilters() {
    this.overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  closeFilters() {
    this.overlay.classList.remove('open');
    document.body.style.overflow = '';
  }

  resetFilters() {
    this.overlay.querySelectorAll('select').forEach((s) => {
      s.selectedIndex = 0;
    });
  }
}

export default SearchProperties;
