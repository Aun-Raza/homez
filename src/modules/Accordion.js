class Accordion {
  constructor(selector = '.accordion') {
    this.root = document.querySelector(selector);
    if (!this.root) return;

    this.items = Array.from(this.root.querySelectorAll('.acc-item'));
    this.singleOpen = true; // set false to allow multiple open at once
    this.init();
  }

  init() {
    this.items.forEach((item) => {
      // Set initial height for any item marked open
      this.setOpen(item, item.classList.contains('open'));

      item.querySelector('.acc-q').addEventListener('click', () => {
        const isOpen = item.classList.contains('open');
        if (this.singleOpen) {
          this.items.forEach((other) => {
            if (other !== item) this.setOpen(other, false);
          });
        }
        this.setOpen(item, !isOpen);
      });
    });

    // Keep the open panel's height correct when text reflows
    window.addEventListener('resize', () => this.refresh());
  }

  setOpen(item, open) {
    const panel = item.querySelector('.acc-a');
    if (open) {
      item.classList.add('open');
      panel.style.maxHeight = panel.scrollHeight + 'px';
    } else {
      item.classList.remove('open');
      panel.style.maxHeight = '0px';
    }
  }

  refresh() {
    this.items.forEach((item) => {
      if (item.classList.contains('open')) {
        const panel = item.querySelector('.acc-a');
        panel.style.maxHeight = panel.scrollHeight + 'px';
      }
    });
  }
}

export default Accordion;
