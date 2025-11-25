{{-- resources/views/components/contact-section.blade.php --}}
<section id="contact" class="py-24 px-6 md:px-12 bg-background text-foreground relative overflow-hidden">
    <!-- Subtle full-width gradient accent -->
    <div class="absolute inset-0 bg-gradient-to-br from-transparent via-primary/5 to-transparent -z-10"></div>

    <div class="max-w-7xl mx-auto">
        <!-- Section Heading -->
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gradient animate-fade-in">
                Get In Touch
            </h2>
            <p class="text-lg text-muted-foreground animate-slide-in-left max-w-2xl mx-auto">
                Have a project in mind? Let's build something amazing together.
            </p>
        </div>

        <!-- Grid: Left = Socials | Right = Form -->
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-start">

            <!-- LEFT: Social Profiles -->
            <div class="space-y-8 animate-slide-in-left">
                <h3 class="text-2xl font-semibold">Connect With Me</h3>

                <div class="space-y-5">
                    <!-- WhatsApp -->
                    <a href="https://wa.me/9779841234567" target="_blank" rel="noopener"
                       class="group flex items-center gap-4 p-4 rounded-xl border border-border/50
                              bg-card/70 backdrop-blur-sm hover:bg-card/90 transition-all duration-300
                              hover:shadow-elegant hover:-translate-y-1">
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-br from-green-500 to-green-600 blur-lg opacity-30
                                           group-hover:opacity-60 transition-opacity"></div>
                            <div class="relative w-12 h-12 flex items-center justify-center rounded-full
                                           bg-gradient-to-br from-green-500 to-green-600 text-white">
                                <i class="fab fa-whatsapp text-lg"></i>
                            </div>
                        </div>
                        <div>
                            <p class="font-medium">WhatsApp</p>
                            <p class="text-sm text-muted-foreground">+977 9829055529</p>
                        </div>
                    </a>

                    <!-- Facebook -->
                    <a href="https://facebook.com/sakilshrestha" target="_blank" rel="noopener"
                       class="group flex items-center gap-4 p-4 rounded-xl border border-border/50
                              bg-card/70 backdrop-blur-sm hover:bg-card/90 transition-all duration-300
                              hover:shadow-elegant hover:-translate-y-1">
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-700 blur-lg opacity-30
                                           group-hover:opacity-60 transition-opacity"></div>
                            <div class="relative w-12 h-12 flex items-center justify-center rounded-full
                                           bg-gradient-to-br from-blue-600 to-blue-700 text-white">
                                <i class="fab fa-facebook-f text-lg"></i>
                            </div>
                        </div>
                        <div>
                            <p class="font-medium">Facebook</p>
                            <p class="text-sm text-muted-foreground">@sakilshrestha</p>
                        </div>
                    </a>

                    <!-- Email -->
                    <a href="mailto:sakil@example.com"
                       class="group flex items-center gap-4 p-4 rounded-xl border border-border/50
                              bg-card/70 backdrop-blur-sm hover:bg-card/90 transition-all duration-300
                              hover:shadow-elegant hover:-translate-y-1">
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-br from-red-500 to-red-600 blur-lg opacity-30
                                           group-hover:opacity-60 transition-opacity"></div>
                            <div class="relative w-12 h-12 flex items-center justify-center rounded-full
                                           bg-gradient-to-br from-red-500 to-red-600 text-white">
                                <i class="fas fa-envelope text-lg"></i>
                            </div>
                        </div>
                        <div>
                            <p class="font-medium">Email</p>
                            <p class="text-sm text-muted-foreground">xrsthasakil123@gmail.com</p>
                        </div>
                    </a>

                    <!-- LinkedIn -->
                    <a href="https://linkedin.com/in/sakilshrestha" target="_blank" rel="noopener"
                       class="group flex items-center gap-4 p-4 rounded-xl border border-border/50
                              bg-card/70 backdrop-blur-sm hover:bg-card/90 transition-all duration-300
                              hover:shadow-elegant hover:-translate-y-1">
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-br from-blue-700 to-blue-800 blur-lg opacity-30
                                           group-hover:opacity-60 transition-opacity"></div>
                            <div class="relative w-12 h-12 flex items-center justify-center rounded-full
                                           bg-gradient-to-br from-blue-700 to-blue-800 text-white">
                                <i class="fab fa-linkedin-in text-lg"></i>
                            </div>
                        </div>
                        <div>
                            <p class="font-medium">LinkedIn</p>
                            <p class="text-sm text-muted-foreground">sakilshrestha</p>
                        </div>
                    </a>

                    <!-- GitHub -->
                    <a href="https://github.com/sakil-shrestha" target="_blank" rel="noopener"
                       class="group flex items-center gap-4 p-4 rounded-xl border border-border/50
                              bg-card/70 backdrop-blur-sm hover:bg-card/90 transition-all duration-300
                              hover:shadow-elegant hover:-translate-y-1">
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-br from-gray-800 to-black blur-lg opacity-30
                                           group-hover:opacity-60 transition-opacity"></div>
                            <div class="relative w-12 h-12 flex items-center justify-center rounded-full
                                           bg-gradient-to-br from-gray-800 to-black text-white">
                                <i class="fab fa-github text-lg"></i>
                            </div>
                        </div>
                        <div>
                            <p class="font-medium">GitHub</p>
                            <p class="text-sm text-muted-foreground">sakil-shrestha</p>
                        </div>
                    </a>
                </div>

                <!-- Location -->
                <div class="mt-8 p-5 rounded-xl bg-primary/5 border border-primary/20">
                    <p class="text-sm text-muted-foreground italic">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        Based in <strong>Nepal</strong> — Available worldwide
                    </p>
                </div>
            </div>

            <!-- RIGHT: Contact Form -->
            <div class="animate-scale-in">
                <form action="{{route('contact.store')}}" method="post" id="contactForm" class="glass-effect border-gradient rounded-xl shadow-premium p-6 md:p-8 space-y-6">
                    @csrf

                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium mb-2 text-left">Name</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                required
                                placeholder="Sakil Shrestha"
                                class="w-full px-4 py-3 rounded-lg border border-border bg-background/50 backdrop-blur-sm
                                       focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition"
                            />
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium mb-2 text-left">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                required
                                placeholder="example@gmail.com"
                                class="w-full px-4 py-3 rounded-lg border border-border bg-background/50 backdrop-blur-sm
                                       focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition"
                            />
                        </div>
                    </div>

                    <!-- Subject -->
                    <div>
                        <label for="subject" class="block text-sm font-medium mb-2 text-left">Subject</label>
                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            required
                            placeholder="Project Discussion"
                            class="w-full px-4 py-3 rounded-lg border border-border bg-background/50 backdrop-blur-sm
                                   focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition"
                        />
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="message" class="block text-sm font-medium mb-2 text-left">Message</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            required
                            placeholder="Tell me about your project..."
                            class="w-full px-4 py-3 rounded-lg border border-border bg-background/50 backdrop-blur-sm
                                   resize-none focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition"
                        ></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button
                            type="submit"
                            class="px-8 py-3 rounded-full text-sm font-semibold transition-all duration-300
                                   hover:scale-105 hover:shadow-premium"
                            style="background: hsl(var(--primary)); color: hsl(var(--primary-foreground));
                                   box-shadow: 0 0 16px hsl(var(--primary) / 0.4);"
                        >
                            Send Message
                        </button>
                    </div>
                </form>

                <!-- Success Message (Hidden by default) -->
                <div id="successAlert" class="hidden mt-6 p-4 rounded-lg bg-green-500/10 border border-green-500/30
                                           text-green-600 animate-fade-in">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span id="successText"></span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- <script>
/* Contact Form Submission (Frontend Only) */
document.getElementById('contactForm')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const subject = document.getElementById('subject').value.trim();
    const message = document.getElementById('message').value.trim();

    if (!name || !email || !subject || !message) {
        alert('Please fill in all fields.');
        return;
    }

    const btn = this.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    btn.innerHTML = 'Sending...';
    btn.disabled = true;

    // Simulate success after 1.5s
    setTimeout(() => {
        document.getElementById('successText').textContent = `Thank you, ${name}! Your message has been sent.`;
        document.getElementById('successAlert').classList.remove('hidden');
        this.reset();
        btn.innerHTML = originalText;
        btn.disabled = false;

        // Hide alert after 5s
        setTimeout(() => {
            document.getElementById('successAlert').classList.add('hidden');
        }, 5000);
    }, 1500);
});
</script> --}}
