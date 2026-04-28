class SearchProperties {
  constructor() {
    this.searchTabs = Array.from(document.querySelectorAll('.search-tabs'));
    this.init();
  }

  init() {
    this.searchTabs.forEach((tabGroup) => {
      const tabs = Array.from(tabGroup.querySelectorAll('.tab'));
      tabs.forEach((tab) => {
        tab.addEventListener('click', () => this.setTab(tabs, tab));
      });
    });
  }

  setTab(tabs, el) {
    tabs.forEach((t) => t.classList.remove('active'));
    el.classList.add('active');
  }
}

export default SearchProperties;
