<section class="py-12 border-y border-white/5 bg-black/40 backdrop-blur-md relative z-20">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-4 divide-x divide-white/5" id="stats-container">
            <div class="text-center px-4 stat-item">
                <div class="text-4xl md:text-5xl font-black text-white mb-2"><span class="counter" data-target="450">0</span>+</div>
                <div class="text-xs uppercase tracking-widest text-gray-500 font-medium">Mahasiswa Aktif</div>
            </div>
            <div class="text-center px-4 stat-item">
                <div class="text-4xl md:text-5xl font-black text-white mb-2"><span class="counter" data-target="4">0</span></div>
                <div class="text-xs uppercase tracking-widest text-gray-500 font-medium">Department</div>
            </div>
            <div class="text-center px-4 stat-item">
                <div class="text-4xl md:text-5xl font-black text-white mb-2"><span class="counter" data-target="24">0</span>+</div>
                <div class="text-xs uppercase tracking-widest text-gray-500 font-medium">Event Tahunan</div>
            </div>
            <div class="text-center px-4 stat-item">
                <div class="text-4xl md:text-5xl font-black text-white mb-2"><span class="counter" data-target="50">0</span>+</div>
                <div class="text-xs uppercase tracking-widest text-gray-500 font-medium">Pengurus</div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    window.addEventListener('app:loaded', () => {
        // Simple GSAP Counter Animation
        const counters = document.querySelectorAll('.counter');
        
        ScrollTrigger.create({
            trigger: '#stats-container',
            start: 'top 90%',
            onEnter: () => {
                counters.forEach(counter => {
                    const target = parseInt(counter.getAttribute('data-target'));
                    gsap.to(counter, {
                        innerHTML: target,
                        duration: 2.5,
                        ease: 'power3.out',
                        snap: { innerHTML: 1 },
                        onUpdate: function() {
                            counter.innerHTML = Math.ceil(this.targets()[0].innerHTML);
                        }
                    });
                });
            },
            once: true
        });
    });
</script>
@endpush
