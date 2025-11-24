<!-- ===== Enhanced Project Section ===== -->
<section id="projects" class="py-24 px-6 md:px-12 bg-background text-foreground relative overflow-hidden">
  <div class="max-w-6xl mx-auto text-center">

    <!-- Heading -->
    <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gradient animate-fade-in">
      Featured Projects
    </h2>

    <!-- Search Bar (Centered) -->
    <div class="mb-12 flex justify-center animate-slide-in-left">
      <input
        id="projectSearch"
        type="text"
        placeholder="Search projects by name or tech..."
        class="w-full max-w-md px-5 py-3 rounded-lg border border-border shadow-sm focus:ring-2 focus:ring-black outline-none transition-all duration-300"
        onkeyup="filterProjects()"
      />
    </div>

    <!-- Project Grid -->
    <div id="projectContainer" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

      <!-- Card 1 -->
      <article class="project-card glass-effect border-gradient rounded-xl shadow-premium p-5 animate-fade-in flex flex-col h-full"
               data-title="E-Commerce Website" data-tech="laravel tailwind mysql js">
        <div class="relative h-48 rounded-lg overflow-hidden mb-4 flex-shrink-0">
          <div class="screenshot-container flex overflow-x-auto snap-x snap-mandatory scrollbar-hide">
            <img src="frontend/image/sakil.png" alt="ecommerce 1" class="snap-center min-w-full object-cover h-48">
          </div>
        </div>

        <div class="flex-grow">
          <h3 class="text-xl font-semibold mb-2">E-Commerce Website</h3>
          <p class="text-sm text-muted-foreground mb-6">Full-stack ecommerce platform (Laravel, Tailwind, Livewire).</p>
        </div>

        <!-- Buttons Centered -->
        <div class="flex justify-center gap-3 mt-auto">
          <a href="#" target="_blank"
             class="project-live px-5 py-2 rounded-lg text-sm font-medium transition-all duration-300 hover:scale-105"
             style="background: hsl(var(--primary)); color: hsl(var(--primary-foreground)); border:1px solid hsl(var(--primary)); box-shadow:0 0 12px hsl(var(--primary) / 0.35);">
            Live
          </a>

          <a href="#" target="_blank"
             class="project-gh px-5 py-2 rounded-lg text-sm font-medium border border-black text-black transition-all duration-300 hover:bg-black hover:text-white hover:scale-105">
            GitHub
          </a>
        </div>
      </article>

      <!-- Card 2 -->
      <article class="project-card glass-effect border-gradient rounded-xl shadow-premium p-5 animate-fade-in flex flex-col h-full"
               data-title="Professional Appointment Website" data-tech="html tailwind js">
        <div class="relative h-48 rounded-lg overflow-hidden mb-4 flex-shrink-0">
          <div class="screenshot-container flex overflow-x-auto snap-x snap-mandatory scrollbar-hide">
            <img src="frontend/image/skillSewa.png" alt="portfolio 1" class="snap-center min-w-full object-cover h-48">
            <img src="portfolio-2.jpg" alt="portfolio 2" class="snap-center min-w-full object-cover h-48">
          </div>
        </div>

        <div class="flex-grow">
          <h3 class="text-xl font-semibold mb-2">professional appointment Website</h3>
          <p class="text-sm text-muted-foreground mb-6">A premium portfolio with particles, timeline and animations.</p>
        </div>

        <!-- Buttons Centered -->
        <div class="flex justify-center gap-3 mt-auto">
          <a href="#" target="_blank"
             class="project-live px-5 py-2 rounded-lg text-sm font-medium transition-all duration-300 hover:scale-105"
             style="background: hsl(var(--primary)); color: hsl(var(--primary-foreground)); border:1px solid hsl(var(--primary)); box-shadow:0 0 12px hsl(var(--primary) / 0.35);">
            Live
          </a>

          <a href="#" target="_blank"
             class="project-gh px-5 py-2 rounded-lg text-sm font-medium border border-black text-black transition-all duration-300 hover:bg-black hover:text-white hover:scale-105">
            GitHub
          </a>
        </div>
      </article>

      <!-- Add more cards with same structure -->
    </div>
  </div>
</section>
<hr>


<script>
    function filterProjects() {
  const q = document.getElementById('projectSearch').value.trim().toLowerCase();
  document.querySelectorAll('.project-card').forEach(card => {
    const title = (card.dataset.title || '').toLowerCase();
    const tech = (card.dataset.tech || '').toLowerCase();
    const match = !q || title.includes(q) || tech.includes(q);
    card.style.display = match ? 'block' : 'none';
  });
}
</script>
