/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./src/index.js"
/*!**********************!*\
  !*** ./src/index.js ***!
  \**********************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _css_style_scss__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../css/style.scss */ "./css/style.scss");
/* harmony import */ var _modules_MobileNav__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./modules/MobileNav */ "./src/modules/MobileNav.js");
/* harmony import */ var _modules_PropertiesByCities__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./modules/PropertiesByCities */ "./src/modules/PropertiesByCities.js");
/* harmony import */ var _modules_SearchProperties__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./modules/SearchProperties */ "./src/modules/SearchProperties.js");
/* harmony import */ var _modules_FeaturedListing__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! ./modules/FeaturedListing */ "./src/modules/FeaturedListing.js");
/* harmony import */ var _modules_PropertyType__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! ./modules/PropertyType */ "./src/modules/PropertyType.js");
/* harmony import */ var _modules_ReviewTestimony__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! ./modules/ReviewTestimony */ "./src/modules/ReviewTestimony.js");
/* harmony import */ var _modules_PropertyGallery__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! ./modules/PropertyGallery */ "./src/modules/PropertyGallery.js");
/* harmony import */ var _modules_Accordion__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! ./modules/Accordion */ "./src/modules/Accordion.js");
/* harmony import */ var _modules_Like__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__(/*! ./modules/Like */ "./src/modules/Like.js");
/* harmony import */ var _modules_GoogleMap__WEBPACK_IMPORTED_MODULE_10__ = __webpack_require__(/*! ./modules/GoogleMap */ "./src/modules/GoogleMap.js");


// Our modules / classes










new _modules_MobileNav__WEBPACK_IMPORTED_MODULE_1__["default"]();
new _modules_PropertiesByCities__WEBPACK_IMPORTED_MODULE_2__["default"]();
new _modules_SearchProperties__WEBPACK_IMPORTED_MODULE_3__["default"]();
new _modules_FeaturedListing__WEBPACK_IMPORTED_MODULE_4__["default"]();
new _modules_PropertyType__WEBPACK_IMPORTED_MODULE_5__["default"]();
new _modules_ReviewTestimony__WEBPACK_IMPORTED_MODULE_6__["default"]();
new _modules_PropertyGallery__WEBPACK_IMPORTED_MODULE_7__["default"]();
new _modules_Accordion__WEBPACK_IMPORTED_MODULE_8__["default"]();
new _modules_Like__WEBPACK_IMPORTED_MODULE_9__["default"]();
new _modules_GoogleMap__WEBPACK_IMPORTED_MODULE_10__["default"]();

/***/ },

/***/ "./src/modules/Accordion.js"
/*!**********************************!*\
  !*** ./src/modules/Accordion.js ***!
  \**********************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
class Accordion {
  constructor(selector = '.accordion') {
    this.root = document.querySelector(selector);
    if (!this.root) return;
    this.items = Array.from(this.root.querySelectorAll('.acc-item'));
    this.singleOpen = true; // set false to allow multiple open at once
    this.init();
  }
  init() {
    this.items.forEach(item => {
      // Set initial height for any item marked open
      this.setOpen(item, item.classList.contains('open'));
      item.querySelector('.acc-q').addEventListener('click', () => {
        const isOpen = item.classList.contains('open');
        if (this.singleOpen) {
          this.items.forEach(other => {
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
    this.items.forEach(item => {
      if (item.classList.contains('open')) {
        const panel = item.querySelector('.acc-a');
        panel.style.maxHeight = panel.scrollHeight + 'px';
      }
    });
  }
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Accordion);

/***/ },

/***/ "./src/modules/FeaturedListing.js"
/*!****************************************!*\
  !*** ./src/modules/FeaturedListing.js ***!
  \****************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
class FeaturedListing {
  constructor() {
    this.track = document.getElementById('listingsTrack');
    this.dotsWrap = document.getElementById('listingsDots');
    if (!this.track || !this.dotsWrap) return;
    this.cards = Array.from(this.track.querySelectorAll('.listing-card'));
    this.gap = 24;
    this.currentPage = 0;
    this.visibleCount = this.getVisible();
    let startX = 0;
    this.track.addEventListener('touchstart', e => {
      startX = e.touches[0].clientX;
    }, {
      passive: true
    });
    this.track.addEventListener('touchend', e => {
      const diff = startX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 40) this.goTo(this.currentPage + (diff > 0 ? 1 : -1));
    });
    window.addEventListener('resize', () => this.init());
    this.init();
  }
  getVisible() {
    const w = window.innerWidth;
    if (w < 600) return 1;
    if (w < 900) return 2;
    return 3;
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
    const cardWidth = (this.track.parentElement.offsetWidth - this.gap * (this.visibleCount - 1)) / this.visibleCount;
    this.track.style.transform = 'translateX(-' + this.currentPage * this.visibleCount * (cardWidth + this.gap) + 'px)';
    this.dotsWrap.querySelectorAll('.dot').forEach((d, i) => {
      d.classList.toggle('active', i === this.currentPage);
    });
  }
  init() {
    this.visibleCount = this.getVisible();
    const cardWidth = (this.track.parentElement.offsetWidth - this.gap * (this.visibleCount - 1)) / this.visibleCount;
    this.cards.forEach(c => {
      c.style.flex = '0 0 ' + cardWidth + 'px';
    });
    this.buildDots();
    this.goTo(this.currentPage);
  }
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (FeaturedListing);

/***/ },

/***/ "./src/modules/GoogleMap.js"
/*!**********************************!*\
  !*** ./src/modules/GoogleMap.js ***!
  \**********************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
class GoogleMap {
  constructor() {
    this.maps = Array.from(document.querySelectorAll('.acf-map'));
    if (!this.maps.length) return;
    this.init();
  }
  init() {
    this.maps.forEach(mapEl => this.renderMap(mapEl));
  }
  renderMap(mapEl) {
    const markers = Array.from(mapEl.querySelectorAll('.marker'));
    const map = new google.maps.Map(mapEl, {
      zoom: 16,
      center: {
        lat: 0,
        lng: 0
      },
      scrollwheel: false,
      styles: [
      // Optional — clean map style
      {
        featureType: 'poi',
        stylers: [{
          visibility: 'off'
        }]
      }]
    });
    const bounds = new google.maps.LatLngBounds();
    markers.forEach(markerEl => {
      const lat = parseFloat(markerEl.dataset.lat);
      const lng = parseFloat(markerEl.dataset.lng);
      const latLng = new google.maps.LatLng(lat, lng);
      const content = markerEl.innerHTML;
      const marker = new google.maps.Marker({
        position: latLng,
        map: map
      });

      // Info window on click
      const infoWindow = new google.maps.InfoWindow({
        content
      });
      marker.addListener('click', () => infoWindow.open(map, marker));
      bounds.extend(latLng);
    });

    // Center map on markers
    if (markers.length === 1) {
      map.setCenter(bounds.getCenter());
      map.setZoom(15);
    } else {
      map.fitBounds(bounds);
    }
  }
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (GoogleMap);

/***/ },

/***/ "./src/modules/Like.js"
/*!*****************************!*\
  !*** ./src/modules/Like.js ***!
  \*****************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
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
    this.favBtns.forEach(btn => {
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
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: new URLSearchParams({
        action: 'homez_toggle_like',
        nonce: this.nonce,
        listing_id: id
      })
    }).then(res => res.json()).then(data => {
      if (!data.success) {
        // Revert on failure
        this.setLiked(btn, liked);
      }
    }).catch(() => {
      // Revert on error
      this.setLiked(btn, liked);
    });
  }
  setLiked(btn, liked) {
    const svg = btn.querySelector('svg');
    btn.setAttribute('data-liked', liked);
    btn.setAttribute('aria-label', liked ? 'Remove from favorites' : 'Add to favorites');
    svg.setAttribute('fill', liked ? 'currentColor' : 'none');
    svg.setAttribute('stroke', liked ? 'none' : 'currentColor');
  }
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Like);

/***/ },

/***/ "./src/modules/MobileNav.js"
/*!**********************************!*\
  !*** ./src/modules/MobileNav.js ***!
  \**********************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
class MobileNav {
  constructor() {
    this.nav = document.querySelector('nav');
    this.hamburger = document.getElementById('navHamburger');
    this.drawer = document.getElementById('navMobile');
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
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (MobileNav);

/***/ },

/***/ "./src/modules/PropertiesByCities.js"
/*!*******************************************!*\
  !*** ./src/modules/PropertiesByCities.js ***!
  \*******************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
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
    this.prevBtn.addEventListener('click', () => this.goTo(this.currentPage - 1));
    this.nextBtn.addEventListener('click', () => this.goTo(this.currentPage + 1));
    let startX = 0;
    this.track.addEventListener('touchstart', e => {
      startX = e.touches[0].clientX;
    }, {
      passive: true
    });
    this.track.addEventListener('touchend', e => {
      const diff = startX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 40) this.goTo(this.currentPage + (diff > 0 ? 1 : -1));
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
    const cardWidth = (this.track.parentElement.offsetWidth - this.gap * (this.visibleCount - 1)) / this.visibleCount;
    this.track.style.transform = 'translateX(-' + this.currentPage * this.visibleCount * (cardWidth + this.gap) + 'px)';
    this.updateArrows(pages);
  }
  init() {
    this.visibleCount = this.getVisible();
    const cardWidth = (this.track.parentElement.offsetWidth - this.gap * (this.visibleCount - 1)) / this.visibleCount;
    this.cards.forEach(c => {
      c.style.flex = '0 0 ' + cardWidth + 'px';
    });
    this.goTo(this.currentPage);
  }
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (PropertiesByCities);

/***/ },

/***/ "./src/modules/PropertyGallery.js"
/*!****************************************!*\
  !*** ./src/modules/PropertyGallery.js ***!
  \****************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
class PropertyGallery {
  constructor() {
    this.lightbox = document.getElementById('lightbox');
    this.galleryMore = document.getElementById('gallery-more');
    if (!this.lightbox || !this.galleryMore) return;

    // Full image list passed from PHP (falls back to the visible <img> srcs)
    this.images = Array.isArray(window.HOMEZ_GALLERY) && window.HOMEZ_GALLERY.length ? window.HOMEZ_GALLERY : Array.from(document.querySelectorAll('.gallery-item img')).map(img => img.src);
    this.img = document.getElementById('lightboxImg');
    this.countEl = document.getElementById('lightboxCount');
    this.closeBtn = this.lightbox.querySelector('.lightbox-close');
    this.prevBtn = this.lightbox.querySelector('.lightbox-prev');
    this.nextBtn = this.lightbox.querySelector('.lightbox-next');
    this.index = 0;
    this.init();
  }
  init() {
    document.querySelectorAll('.gallery-item').forEach(item => {
      item.addEventListener('click', () => {
        const i = parseInt(item.getAttribute('data-index'), 10) || 0;
        this.open(i);
      });
    });
    this.closeBtn.addEventListener('click', () => this.close());
    this.prevBtn.addEventListener('click', () => this.step(-1));
    this.nextBtn.addEventListener('click', () => this.step(1));
    this.lightbox.addEventListener('click', e => {
      if (e.target === this.lightbox) this.close();
    });
    document.addEventListener('keydown', e => {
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
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (PropertyGallery);

/***/ },

/***/ "./src/modules/PropertyType.js"
/*!*************************************!*\
  !*** ./src/modules/PropertyType.js ***!
  \*************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
class PropertyType {
  constructor() {
    this.track = document.getElementById('typesTrack');
    this.dotsWrap = document.getElementById('typesDots');
    if (!this.track || !this.dotsWrap) return;
    this.cards = Array.from(this.track.querySelectorAll('.type-card'));
    this.gap = 20;
    this.currentPage = 0;
    this.visibleCount = this.getVisibleCount();
    this.cards.forEach(card => {
      card.addEventListener('click', () => {
        this.cards.forEach(c => c.classList.remove('active'));
        card.classList.add('active');
      });
    });
    let startX = 0;
    this.track.addEventListener('touchstart', e => {
      startX = e.touches[0].clientX;
    }, {
      passive: true
    });
    this.track.addEventListener('touchend', e => {
      const diff = startX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 40) this.goTo(this.currentPage + (diff > 0 ? 1 : -1));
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
    const cardWidth = (this.track.parentElement.offsetWidth - this.gap * (this.visibleCount - 1)) / this.visibleCount;
    const offset = this.currentPage * this.visibleCount * (cardWidth + this.gap);
    this.track.style.transform = 'translateX(-' + offset + 'px)';
    this.dotsWrap.querySelectorAll('.dot').forEach((d, i) => {
      d.classList.toggle('active', i === this.currentPage);
    });
  }
  setCardWidths() {
    this.visibleCount = this.getVisibleCount();
    const cardWidth = (this.track.parentElement.offsetWidth - this.gap * (this.visibleCount - 1)) / this.visibleCount;
    this.cards.forEach(c => {
      c.style.flex = '0 0 ' + cardWidth + 'px';
    });
    this.buildDots();
    this.goTo(this.currentPage);
  }
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (PropertyType);

/***/ },

/***/ "./src/modules/ReviewTestimony.js"
/*!****************************************!*\
  !*** ./src/modules/ReviewTestimony.js ***!
  \****************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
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
    this.track.addEventListener('touchstart', e => {
      startX = e.touches[0].clientX;
    }, {
      passive: true
    });
    this.track.addEventListener('touchend', e => {
      const diff = startX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 40) this.goTo(this.currentPage + (diff > 0 ? 1 : -1));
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
    const cardWidth = (this.track.parentElement.offsetWidth - this.gap * (this.visibleCount - 1)) / this.visibleCount;
    this.track.style.transform = 'translateX(-' + this.currentPage * this.visibleCount * (cardWidth + this.gap) + 'px)';
    this.dotsWrap.querySelectorAll('.dot').forEach((d, i) => {
      d.classList.toggle('active', i === this.currentPage);
    });
  }
  init() {
    this.visibleCount = this.getVisible();
    const cardWidth = (this.track.parentElement.offsetWidth - this.gap * (this.visibleCount - 1)) / this.visibleCount;
    this.cards.forEach(c => {
      c.style.flex = '0 0 ' + cardWidth + 'px';
    });
    this.buildDots();
    this.goTo(this.currentPage);
  }
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (ReviewTestimony);

/***/ },

/***/ "./src/modules/SearchProperties.js"
/*!*****************************************!*\
  !*** ./src/modules/SearchProperties.js ***!
  \*****************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
class SearchProperties {
  constructor() {
    this.searchTabs = Array.from(document.querySelectorAll('.search-tabs'));
    this.advancedBtn = document.querySelector('.advanced-btn');
    this.overlay = document.getElementById('filtersOverlay');
    this.init();
  }
  init() {
    // Tabs
    this.searchTabs.forEach(tabGroup => {
      const tabs = Array.from(tabGroup.querySelectorAll('.tab'));
      tabs.forEach(tab => {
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
      this.overlay.addEventListener('click', e => {
        if (e.target === this.overlay) this.closeFilters();
      });

      // Esc closes it
      document.addEventListener('keydown', e => {
        if (e.key === 'Escape') this.closeFilters();
      });
    }
  }
  setTab(tabs, el) {
    tabs.forEach(t => t.classList.remove('active'));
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
    this.overlay.querySelectorAll('select').forEach(s => {
      s.selectedIndex = 0;
    });
  }
}
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (SearchProperties);

/***/ },

/***/ "./css/style.scss"
/*!************************!*\
  !*** ./css/style.scss ***!
  \************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		if (!(moduleId in __webpack_modules__)) {
/******/ 			delete __webpack_module_cache__[moduleId];
/******/ 			var e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = __webpack_modules__;
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/chunk loaded */
/******/ 	(() => {
/******/ 		var deferred = [];
/******/ 		__webpack_require__.O = (result, chunkIds, fn, priority) => {
/******/ 			if(chunkIds) {
/******/ 				priority = priority || 0;
/******/ 				for(var i = deferred.length; i > 0 && deferred[i - 1][2] > priority; i--) deferred[i] = deferred[i - 1];
/******/ 				deferred[i] = [chunkIds, fn, priority];
/******/ 				return;
/******/ 			}
/******/ 			var notFulfilled = Infinity;
/******/ 			for (var i = 0; i < deferred.length; i++) {
/******/ 				var [chunkIds, fn, priority] = deferred[i];
/******/ 				var fulfilled = true;
/******/ 				for (var j = 0; j < chunkIds.length; j++) {
/******/ 					if ((priority & 1 === 0 || notFulfilled >= priority) && Object.keys(__webpack_require__.O).every((key) => (__webpack_require__.O[key](chunkIds[j])))) {
/******/ 						chunkIds.splice(j--, 1);
/******/ 					} else {
/******/ 						fulfilled = false;
/******/ 						if(priority < notFulfilled) notFulfilled = priority;
/******/ 					}
/******/ 				}
/******/ 				if(fulfilled) {
/******/ 					deferred.splice(i--, 1)
/******/ 					var r = fn();
/******/ 					if (r !== undefined) result = r;
/******/ 				}
/******/ 			}
/******/ 			return result;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/jsonp chunk loading */
/******/ 	(() => {
/******/ 		// no baseURI
/******/ 		
/******/ 		// object to store loaded and loading chunks
/******/ 		// undefined = chunk not loaded, null = chunk preloaded/prefetched
/******/ 		// [resolve, reject, Promise] = chunk loading, 0 = chunk loaded
/******/ 		var installedChunks = {
/******/ 			"index": 0,
/******/ 			"./style-index": 0
/******/ 		};
/******/ 		
/******/ 		// no chunk on demand loading
/******/ 		
/******/ 		// no prefetching
/******/ 		
/******/ 		// no preloaded
/******/ 		
/******/ 		// no HMR
/******/ 		
/******/ 		// no HMR manifest
/******/ 		
/******/ 		__webpack_require__.O.j = (chunkId) => (installedChunks[chunkId] === 0);
/******/ 		
/******/ 		// install a JSONP callback for chunk loading
/******/ 		var webpackJsonpCallback = (parentChunkLoadingFunction, data) => {
/******/ 			var [chunkIds, moreModules, runtime] = data;
/******/ 			// add "moreModules" to the modules object,
/******/ 			// then flag all "chunkIds" as loaded and fire callback
/******/ 			var moduleId, chunkId, i = 0;
/******/ 			if(chunkIds.some((id) => (installedChunks[id] !== 0))) {
/******/ 				for(moduleId in moreModules) {
/******/ 					if(__webpack_require__.o(moreModules, moduleId)) {
/******/ 						__webpack_require__.m[moduleId] = moreModules[moduleId];
/******/ 					}
/******/ 				}
/******/ 				if(runtime) var result = runtime(__webpack_require__);
/******/ 			}
/******/ 			if(parentChunkLoadingFunction) parentChunkLoadingFunction(data);
/******/ 			for(;i < chunkIds.length; i++) {
/******/ 				chunkId = chunkIds[i];
/******/ 				if(__webpack_require__.o(installedChunks, chunkId) && installedChunks[chunkId]) {
/******/ 					installedChunks[chunkId][0]();
/******/ 				}
/******/ 				installedChunks[chunkId] = 0;
/******/ 			}
/******/ 			return __webpack_require__.O(result);
/******/ 		}
/******/ 		
/******/ 		var chunkLoadingGlobal = globalThis["webpackChunkreal_estate"] = globalThis["webpackChunkreal_estate"] || [];
/******/ 		chunkLoadingGlobal.forEach(webpackJsonpCallback.bind(null, 0));
/******/ 		chunkLoadingGlobal.push = webpackJsonpCallback.bind(null, chunkLoadingGlobal.push.bind(chunkLoadingGlobal));
/******/ 	})();
/******/ 	
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module depends on other loaded chunks and execution need to be delayed
/******/ 	var __webpack_exports__ = __webpack_require__.O(undefined, ["./style-index"], () => (__webpack_require__("./src/index.js")))
/******/ 	__webpack_exports__ = __webpack_require__.O(__webpack_exports__);
/******/ 	
/******/ })()
;
//# sourceMappingURL=index.js.map