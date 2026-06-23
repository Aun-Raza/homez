<?php 
  
get_header();
pageBanner(
  "Frequently Asked Questions",
  "Everything you need to know about buying, renting, and listing with homez.",
  [
    [ "name" => get_the_title(), "url" => get_the_permalink()]
  ]
); 

?>

<!-- <div class="container">
  <div class="container--narrow">
  
  </div>
</div> -->

<div class="faq-wrap">
  <div class="accordion" id="accordion">

    <!-- Repeat per question. Add class "open" to the one shown expanded by default. -->
    <div class="acc-item open">
      <button class="acc-q" type="button">
        How do I schedule a property viewing?
        <span class="acc-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
      </button>
      <div class="acc-a">
        <div class="acc-a-inner">Simply open any listing and click "Request Info" or "Send Message" on the agent's card. You'll hear back within a few hours to confirm a time that works for you — in person or via a virtual tour.</div>
      </div>
    </div>

    <div class="acc-item">
      <button class="acc-q" type="button">
        Are there any fees for using homez?
        <span class="acc-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
      </button>
      <div class="acc-a">
        <div class="acc-a-inner">Browsing listings and contacting agents is completely free for buyers and renters. Sellers can list a property with transparent, upfront pricing — no hidden costs or surprise commissions.</div>
      </div>
    </div>

    <div class="acc-item">
      <button class="acc-q" type="button">
        Can I rent and buy through the same agent?
        <span class="acc-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
      </button>
      <div class="acc-a">
        <div class="acc-a-inner">Absolutely. Many of our agents handle both rentals and sales, so whether you're renting now and buying later, they can support you through the entire journey.</div>
      </div>
    </div>

    <div class="acc-item">
      <button class="acc-q" type="button">
        How do I list my own property?
        <span class="acc-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
      </button>
      <div class="acc-a">
        <div class="acc-a-inner">Click "Add Property" in the top navigation, create a free account, and follow the guided steps to add photos, pricing, and details. Our team reviews each submission before it goes live.</div>
      </div>
    </div>

    <div class="acc-item">
      <button class="acc-q" type="button">
        Is my personal information secure?
        <span class="acc-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
      </button>
      <div class="acc-a">
        <div class="acc-a-inner">Yes. We use industry-standard encryption to protect your data and never share your contact details with third parties without your consent. You're always in control of who can reach you.</div>
      </div>
    </div>

    <div class="acc-item">
      <button class="acc-q" type="button">
        What areas does homez cover?
        <span class="acc-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
      </button>
      <div class="acc-a">
        <div class="acc-a-inner">We currently operate across 28 cities and are expanding rapidly. Use the search bar on the homepage to check availability in your preferred neighborhood or city.</div>
      </div>
    </div>

  </div>
</div>

<?php get_footer(); ?>