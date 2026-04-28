<div class="search-card">
  <div class="search-tabs">
    <div class="tab active" onclick="setTab(this)">All</div>
    <div class="tab" onclick="setTab(this)">For Sale</div>
    <div class="tab" onclick="setTab(this)">For Rent</div>
  </div>
  <div class="search-bar">
    <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
      <circle cx="12" cy="10" r="3"/>
    </svg>
    <input class="search-input" type="text" placeholder="Enter an address, neighborhood, city, or ZIP code" />
    <div class="divider-v"></div>
    <button class="advanced-btn">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="4" y1="6" x2="20" y2="6"/>
        <line x1="8" y1="12" x2="20" y2="12"/>
        <line x1="12" y1="18" x2="20" y2="18"/>
        <circle cx="4" cy="6" r="2" fill="currentColor" stroke="none"/>
        <circle cx="8" cy="12" r="2" fill="currentColor" stroke="none"/>
        <circle cx="12" cy="18" r="2" fill="currentColor" stroke="none"/>
      </svg>
      Advanced
    </button>
    <button class="search-submit">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"/>
        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
      </svg>
    </button>
  </div>
</div>