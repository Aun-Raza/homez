class MobileNav {
  constructor() {
    this.nav       = document.querySelector('nav');
    this.hamburger = document.getElementById('navHamburger');
    this.drawer    = document.getElementById('navMobile');

    if (!this.hamburger || !this.drawer) return;

    this.hamburger.addEventListener('click', () => this.toggle());

    // Close when a mobile link is tapped
    this.drawer.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => this.close());
    });

    // Close when clicking outside the nav
    document.addEventListener('click', e => {
      if (!this.nav.contains(e.target)) this.close();
    });

    // Close and reset when resizing back to desktop
    window.addEventListener('resize', () => {
      if (window.innerWidth > 768) this.close();
    });
  }

  toggle() {
    this.drawer.classList.contains('open') ? this.close() : this.open();
  }

  open() {
    this.drawer.classList.add('open');
    this.nav.classList.add('menu-open');
    this.hamburger.setAttribute('aria-expanded', 'true');
    this.drawer.setAttribute('aria-hidden', 'false');
  }

  close() {
    this.drawer.classList.remove('open');
    this.nav.classList.remove('menu-open');
    this.hamburger.setAttribute('aria-expanded', 'false');
    this.drawer.setAttribute('aria-hidden', 'true');
  }
}

export default MobileNav;
