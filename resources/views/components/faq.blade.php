<section class="py-24 bg-background">
  <div class="max-w-[900px] mx-auto px-4">

    <!-- Heading -->
    <div class="text-center mb-16">
      <span class="text-gold text-sm font-medium uppercase tracking-widest">
        Got Questions?
      </span>

      <h2 class="mt-3 font-display text-3xl md:text-4xl font-bold text-foreground">
        Frequently Asked Questions
      </h2>

      <p class="mt-4 text-muted-foreground text-lg">
        Everything you need to know about our platform
      </p>
    </div>

    <!-- Accordion -->
    <div class="space-y-4">

      <!-- Item -->
      <div class="faq-item bg-white rounded-xl border">
        <button class="faq-btn w-full flex justify-between items-center p-6 text-left font-semibold">
          How does BoutiqueHub work?
          <span class="faq-icon transition-transform"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 9l6 6l6 -6" /></svg></span>
        </button>
        <div class="faq-content hidden px-6 pb-6 text-muted-foreground">
            Simply select your city, dress type, and budget, then fill out a quick form with your details.
            We'll connect you with the best matching boutiques in your area who will reach out to you directly via WhatsApp or phone.
        </div>
      </div>

      <div class="faq-item bg-white rounded-xl border">
        <button class="faq-btn w-full flex justify-between items-center p-6 text-left font-semibold">
          Is there any charge for customers?
          <span class="faq-icon transition-transform"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 9l6 6l6 -6" /></svg></span>
        </button>
        <div class="faq-content hidden px-6 pb-6 text-muted-foreground">
            No! Our service is completely free for customers. We connect you with boutiques at no cost. 
            You only pay the boutique directly for any purchases you make.</div>
      </div>

      <div class="faq-item bg-white rounded-xl border">
        <button class="faq-btn w-full flex justify-between items-center p-6 text-left font-semibold">
          How do I know the boutiques are genuine?
          <span class="faq-icon transition-transform"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 9l6 6l6 -6" /></svg></span>
        </button>
        <div class="faq-content hidden px-6 pb-6 text-muted-foreground">
          All boutiques on our platform are verified. We personally check their credentials,
            visit their shops, and ensure they have a good track record before listing them.
        </div>
      </div>

      <div class="faq-item bg-white rounded-xl border">
        <button class="faq-btn w-full flex justify-between items-center p-6 text-left font-semibold">
          Can I get a home visit from boutiques?
          <span class="faq-icon transition-transform"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 9l6 6l6 -6" /></svg></span>
        </button>
        <div class="faq-content hidden px-6 pb-6 text-muted-foreground">
          Many of our partner boutiques offer home consultation services. You can request this
           when filling out the lead form, and boutiques that offer this service will reach out to you.
        </div>
      </div>

      <div class="faq-item bg-white rounded-xl border">
        <button class="faq-btn w-full flex justify-between items-center p-6 text-left font-semibold">
          What if I'm not satisfied with the boutique recommendations?
          <span class="faq-icon transition-transform"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 9l6 6l6 -6" /></svg></span>
        </button>
        <div class="faq-content hidden px-6 pb-6 text-muted-foreground">
          You can always submit another inquiry with different preferences, 
          or contact our support team. We'll help you find the perfect boutique for your needs.
        </div>
      </div>

      <div class="faq-item bg-white rounded-xl border">
        <button class="faq-btn w-full flex justify-between items-center p-6 text-left font-semibold text-primary">
          Do you cover all cities in India?
          <span class="faq-icon transition-transform text-primary"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 9l6 6l6 -6" /></svg></span>
        </button>
        
        <div class="faq-content hidden px-6 pb-6 text-muted-foreground"> 
            We're currently active in major Tier 1 and Tier 2 cities with high wedding demand. 
            We're expanding rapidly and adding new cities every month. Check our cities page for the current list
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Accordion Script -->
<script>
  document.querySelectorAll(".faq-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".faq-content").forEach(c => c.classList.add("hidden"));
      document.querySelectorAll(".faq-icon").forEach(i => i.classList.remove("rotate-180"));

      const content = btn.nextElementSibling;
      const icon = btn.querySelector(".faq-icon");

      if (content.classList.contains("hidden")) {
        content.classList.remove("hidden");
        icon.classList.add("rotate-180");
      }
    });
  });
</script>

