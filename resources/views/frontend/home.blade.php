
<x-layout>
     <!-- Hero Section -->
  <section id="home" class="relative flex flex-col-reverse lg:flex-row items-center justify-between max-w-7xl mx-auto px-6 md:px-10 lg:px-16 pt-32 pb-24 overflow-hidden">
    <canvas id="particles"></canvas>



    <!-- Left Side -->
    <div class="lg:w-1/2 fade-in">
      <button class="px-5 py-2 mb-6 bg-gray-100 rounded-full text-sm font-medium text-gray-600 border border-gray-300 hover:bg-gray-200 transition">
        ● Available for Opportunities
      </button>

      <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 leading-tight mb-4">
        Hi, I'm <br />Sakil Shrestha
      </h1>

      <p class="text-xl text-gray-600 font-medium mb-1">Laravel Developer</p>
      <p class="text-gray-400 mb-5">BSc.CSIT Student</p>

      <p class="text-gray-600 max-w-lg mb-8">
        Crafting elegant web solutions with Laravel. Passionate about clean architecture and building scalable
        applications that make a difference.
      </p>

      <div class="flex items-center gap-4 mb-10">
        <a href="#projects"
          class="px-6 py-3 bg-black text-white rounded-lg font-medium hover:scale-105 transition-transform flex items-center gap-2">
          View My Work →
        </a>
        <a href="resume.pdf" download
          class="px-6 py-3 bg-white border border-gray-300 rounded-lg font-medium hover:bg-gray-100 hover:scale-105 transition-transform flex items-center gap-2">
          ⬇ Download CV
        </a>
      </div>

      <!-- Social Media Icons (Circular like screenshot) -->
      <div class="flex items-center gap-4 text-lg">
        <a href="https://github.com/sakil-shrestha" target="blank" class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded-full text-gray-600 hover:text-black hover:bg-gray-100 transition">
          <i class="fa-brands fa-github"></i>
        </a>
        <a href="https://www.linkedin.com/in/sakil-xrstha-454411323" target="blank"class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded-full text-gray-600 hover:text-blue-700 hover:bg-gray-100 transition">
          <i class="fa-brands fa-linkedin-in"></i>
        </a>
        <a href="mailto:xrsthasakil123@gmail.com" target="blank"class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded-full text-gray-600 hover:text-red-600 hover:bg-gray-100 transition">
          <i class="fa-solid fa-envelope"></i>
        </a>
      </div>
    </div>

    <!-- Right Side -->
    <div class="relative lg:w-1/2 flex justify-center fade-in">
      <div
        class="relative w-64 h-64 md:w-80 md:h-80 rounded-full overflow-hidden shadow-lg border-4 border-white hover:scale-105 transition-transform duration-700">
        <img src="frontend/image/sakil.png"
          alt="Profile" class="w-full h-full object-cover" />
        <div
          class="absolute bottom-4 right-4 bg-black text-white rounded-lg px-4 py-2 text-center shadow-lg">
          <span class="text-2xl font-bold">3+</span><br />
          <span class="text-xs uppercase tracking-wide">Years Experience</span>
        </div>
      </div>
    </div>
  </section>
  <hr>











   <!-- Particle Network -->
  <script>
    const canvas = document.getElementById('particles');
    const ctx = canvas.getContext('2d');
    let particlesArray;

    canvas.width = window.innerWidth;
    canvas.height = document.body.scrollHeight;

    class Particle {
      constructor(x, y, dx, dy, size) {
        this.x = x;
        this.y = y;
        this.dx = dx;
        this.dy = dy;
        this.size = size;
      }

      draw() {
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 5);
        ctx.fillStyle = 'rgba(100,100,100,0.5)';
        ctx.fill();
      }

      update() {
        this.x += this.dx;
        this.y += this.dy;

        if (this.x > canvas.width || this.x < 0) this.dx = -this.dx;
        if (this.y > canvas.height || this.y < 0) this.dy = -this.dy;

        this.draw();
      }
    }

    function connect() {
      let maxDistance = 30000; // increase spacing between connections
      for (let a = 0; a < particlesArray.length; a++) {
        for (let b = a; b < particlesArray.length; b++) {
          let dx = particlesArray[a].x - particlesArray[b].x;
          let dy = particlesArray[a].y - particlesArray[b].y;
          let distance = dx * dx + dy * dy;
          if (distance < maxDistance) {
            let opacity = 1 - distance / maxDistance;
            ctx.strokeStyle = `rgba(150,150,150,${opacity * 0.4})`;
            ctx.lineWidth = 0.7;
            ctx.beginPath();
            ctx.moveTo(particlesArray[a].x, particlesArray[a].y);
            ctx.lineTo(particlesArray[b].x, particlesArray[b].y);
            ctx.stroke();
          }
        }
      }
    }

    function init() {
      particlesArray = [];
      let numberOfParticles = 55; // fewer particles for more spacing
      for (let i = 0; i < numberOfParticles; i++) {
        let size = Math.random() * 2 + 1;
        let x = Math.random() * canvas.width;
        let y = Math.random() * canvas.height;
        let dx = (Math.random() - 0.5) * 0.4;
        let dy = (Math.random() - 0.5) * 0.4;
        particlesArray.push(new Particle(x, y, dx, dy, size));
      }
    }

    function animate() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      for (let i = 0; i < particlesArray.length; i++) {
        particlesArray[i].update();
      }
      connect();
      requestAnimationFrame(animate);
    }

    window.addEventListener('resize', () => {
      canvas.width = window.innerWidth;
      canvas.height = document.body.scrollHeight;
      init();
    });

    init();
    animate();
  </script>


  <!-- Fade Animation -->
  <script>
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add("visible");
      });
    }, { threshold: 0.2 });

    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
  </script>

</x-layout>
