<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Villa Mágica San Pablo Etla</title>
    <meta name="description" content="Cabañas y restaurante en un entorno natural.">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['"Cormorant Garamond"', 'serif'],
                    },
                    colors: {
                        stone: { 950: '#0c0a09' },
                        amber: { 450: '#f0b429' }
                    }
                }
            }
        }
    </script>

    <style>
        html { scroll-padding-top: 5rem; }
        .text-shadow { text-shadow: 0 2px 20px rgba(0,0,0,0.6); }
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #0c0a09; }
        ::-webkit-scrollbar-thumb { background: #44403c; border-radius: 5px; }
        ::-webkit-scrollbar-thumb:hover { background: #57534e; }
    </style>
</head>

<body class="bg-stone-950 text-stone-200 font-sans antialiased selection:bg-amber-500/30">

    @php
        $whatsapp = '5219513604855';
        $waLink = function ($mensaje) use ($whatsapp) {
            return 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode($mensaje);
        };
    @endphp

    {{-- ══════════════════ NAVBAR ══════════════════ --}}
    <header id="navbar" class="fixed top-0 inset-x-0 z-50 transition-all duration-300 bg-transparent">
        <nav class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="#inicio" class="flex items-center gap-2 group">
                <img src="/img/logo.png" alt="Villa Mágica San Pablo Etla" class="h-12 sm:h-16 md:h-20 w-auto drop-shadow-lg">
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-stone-300">
                <a href="#inicio"      class="hover:text-amber-450 transition-colors">Inicio</a>
                <a href="#reservaciones"     class="hover:text-amber-450 transition-colors">Reservaciones</a>
                <a href="#menu"        class="hover:text-amber-450 transition-colors">Menú</a>
                <a href="#cabanas"     class="hover:text-amber-450 transition-colors">Cabañas</a>
                <a href="#contacto"    class="hover:text-amber-450 transition-colors">Contáctanos</a>
            </div>

            <button id="menuBtn" class="md:hidden text-stone-200 p-2" aria-label="Abrir menú">
                <svg id="iconMenu" class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg id="iconClose" class="w-7 h-7 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </nav>

        <div id="mobileMenu" class="hidden md:hidden bg-stone-950/95 backdrop-blur-md border-t border-white/5">
            <div class="px-6 py-6 flex flex-col gap-4 text-stone-200">
                <a href="#inicio"      class="py-2 hover:text-amber-450 transition-colors">Inicio</a>
                <a href="#reservaciones"     class="hover:text-amber-450 transition-colors">Reservaciones</a>
                <a href="#menu"        class="py-2 hover:text-amber-450 transition-colors">Menú</a>
                <a href="#cabanas"     class="py-2 hover:text-amber-450 transition-colors">Cabañas</a>
                <a href="#contacto"    class="py-2 hover:text-amber-450 transition-colors">Contáctanos</a>
            </div>
        </div>
    </header>

    {{-- ══════════════════ HERO ══════════════════ --}}
    <section id="inicio" class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="/img/villa.png"
                 alt="Cabaña en la montaña al atardecer" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-stone-950/70 via-stone-950/50 to-stone-950"></div>
        </div>

        <div class="relative z-10 text-center px-6 max-w-3xl">
            <p class="text-amber-450 tracking-[0.3em] uppercase text-xs md:text-sm mb-6 text-shadow">Bienvenido a</p>
            <h1 class="font-serif text-5xl md:text-7xl font-semibold text-white leading-tight text-shadow">
                Villa Magica<br class="hidden sm:block"> San Pablo Etla
            </h1>
            <p class="mt-6 text-lg md:text-xl text-stone-300 font-light max-w-xl mx-auto text-shadow">
                Servicio de comida desayuno y comida, cabañas y renta de eventos.
            </p>
        </div>
    </section>

<section id="reservaciones" class="relative py-24 px-6 overflow-hidden">
    <div class="absolute inset-0">
        <img src="/img/fondo.png" alt="" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-stone-950 via-stone-950/60 to-stone-950"></div>
    </div>

    <div class="relative z-10 max-w-2xl mx-auto">

        <div class="text-center mb-14">
            <p class="text-amber-400 tracking-[0.25em] uppercase text-xs mb-3">
                Reservaciones
            </p>
            <h2 class="font-serif text-4xl md:text-5xl font-semibold text-white">
                Villa Magica San Pablo Etla
            </h2>
            <p class="mt-4 text-stone-400 text-sm leading-relaxed max-w-md mx-auto">
                Disfruta una experiencia gastronómica única en un entorno natural y acogedor.
            </p>
        </div>

        <div class="bg-stone-950/30 backdrop-blur-md border border-white/15 rounded-2xl p-8 md:p-10 shadow-2xl shadow-black/50">

            <form id="reservaForm" class="space-y-6">

                <div>
                    <label class="block text-[0.7rem] uppercase tracking-wider text-amber-300/80 font-medium mb-2">
                        Nombre completo
                    </label>
                    <input type="text" name="nombre" required placeholder="Juan Pérez"
                        class="w-full rounded-xl bg-black/40 border border-white/15 px-4 py-3.5 text-sm text-white placeholder-stone-500 focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition">
                </div>

                <div class="grid sm:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-[0.7rem] uppercase tracking-wider text-amber-300/80 font-medium mb-2">Fecha</label>
                        <input type="date" name="fecha" required
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-4 py-3.5 text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition [color-scheme:dark]">
                    </div>

                    <div>
                        <label class="block text-[0.7rem] uppercase tracking-wider text-amber-300/80 font-medium mb-2">Hora</label>
                        <input type="time" name="hora" required
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-4 py-3.5 text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition [color-scheme:dark]">
                    </div>

                </div>

                <div>
                    <label class="block text-[0.7rem] uppercase tracking-wider text-amber-300/80 font-medium mb-2">
                        Número de personas
                    </label>
                    <select name="personas" required
                        class="w-full rounded-xl bg-black/40 border border-white/15 px-4 py-3.5 text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition">
                        <option value="" disabled selected class="bg-stone-900 text-stone-500">
                            Selecciona...
                        </option>
                        @for ($i = 1; $i <= 10; $i++)
                            <option value="{{ $i }}" class="bg-stone-900 text-white">{{ $i }} {{ $i === 1 ? 'persona' : 'personas' }}</option>
                        @endfor
                    </select>
                </div>

                <p id="r_error" class="hidden text-sm text-red-400"></p>

                <button type="submit"
                    class="w-full flex items-center justify-center gap-3 bg-amber-450 hover:bg-amber-400 text-stone-950 text-sm font-semibold uppercase tracking-wide py-4 rounded-xl transition shadow-lg shadow-amber-900/30">

                    Reservar ahora
                </button>

                <p class="text-center text-xs text-stone-500">
                    Se abrirá WhatsApp con tu solicitud lista.
                </p>

            </form>
        </div>
    </div>
</section>

    <section id="menu" class="relative py-28 px-6 overflow-hidden">
        <div class="absolute inset-0">
            <img src="/img/foot.png" alt="" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-stone-950 via-stone-950/60 to-stone-950"></div>
        </div>

        <div class="relative z-10 max-w-2xl mx-auto text-center">
            <p class="text-amber-450 tracking-[0.3em] uppercase text-xs mb-4">Nuestro Menú</p>
            <h2 class="font-serif text-4xl md:text-5xl font-semibold text-white">Descubre Nuestra Oferta</h2>
            <p class="mt-5 text-stone-300 font-light text-lg">
                Explora nuestra selección de platos gourmet y bebidas exquisitas.
            </p>

            <a href="#"
               onclick="openMenuModal(); return false;"
               class="mt-10 inline-block px-8 py-3 border border-amber-400 text-amber-400 text-sm tracking-widest uppercase
                      hover:bg-amber-400 hover:text-black transition-all duration-500 rounded-full shadow-lg hover:shadow-amber-400/40">
                Ver Menú
            </a>
        </div>
    </section>

<section id="cabañas" class="relative py-28 px-6 overflow-hidden">


</section>

<footer class="relative bg-gradient-to-b from-stone-950 via-black to-stone-950 border-t border-white/10 py-12 px-6 overflow-hidden">

    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute w-96 h-96 bg-amber-500/10 blur-3xl rounded-full top-0 left-1/4 animate-pulse"></div>
        <div class="absolute w-72 h-72 bg-orange-400/10 blur-3xl rounded-full bottom-0 right-1/4 animate-pulse"></div>
    </div>

    <div class="relative max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-8 text-sm">
        <div class="flex flex-col items-center md:items-start gap-2">
            <img src="/img/logo.png"
                 class="h-16 md:h-20 drop-shadow-[0_0_15px_rgba(255,180,80,0.35)] hover:scale-105 transition">
        </div>

        <p class="text-stone-500 text-center md:text-left">
            © {{ date('Y') }} Villa Mágica San Pablo Etla
        </p>

        <div class="flex gap-4 items-center">

            <a href="https://www.facebook.com/p/Villa-M%C3%A1gica-San-Pablo-Restaurant-Parador-Tur%C3%ADstico-100094121001251" target="_blank"
               class="group w-10 h-10 flex items-center justify-center rounded-full bg-white/5 border border-white/10 backdrop-blur hover:bg-blue-500/20 hover:scale-110 transition">
                <svg class="w-5 h-5 text-stone-300 group-hover:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M22 12a10 10 0 10-11.5 9.9v-7h-2.2V12h2.2V9.8c0-2.2 1.3-3.4 3.3-3.4.9 0 1.9.2 1.9.2v2.1h-1.1c-1.1 0-1.5.7-1.5 1.4V12h2.5l-.4 2.9h-2.1v7A10 10 0 0022 12"/>
                </svg>
            </a>

            <a href="https://www.instagram.com/villamagicasanpablo/?hl=es" target="_blank"
               class="group w-10 h-10 flex items-center justify-center rounded-full bg-white/5 border border-white/10 backdrop-blur hover:bg-pink-500/20 hover:scale-110 transition">
                <svg class="w-5 h-5 text-stone-300 group-hover:text-pink-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M7 2C4 2 2 4 2 7v10c0 3 2 5 5 5h10c3 0 5-2 5-5V7c0-3-2-5-5-5H7zm5 5a5 5 0 110 10 5 5 0 010-10zm6.5-.8a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4zM12 9a3 3 0 100 6 3 3 0 000-6z"/>
                </svg>
            </a>

            <a href="https://www.tiktok.com/@villamagicasanpablo" target="_blank"
               class="group w-10 h-10 flex items-center justify-center rounded-full bg-white/5 border border-white/10 backdrop-blur hover:bg-white/20 hover:scale-110 transition">
                <svg class="w-5 h-5 text-stone-300 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M16 2c.3 1.7 1.5 3.2 3 3.7v2.6c-1.2 0-2.4-.4-3.3-1v6.6a5.5 5.5 0 11-5.5-5.5c.4 0 .7 0 1 .1v2.8a2.6 2.6 0 102.6 2.6V2h2.2z"/>
                </svg>
            </a>

            <a href="https://wa.me/5219513604855" target="_blank"
               class="group w-10 h-10 flex items-center justify-center rounded-full bg-white/5 border border-white/10 backdrop-blur hover:bg-green-500/20 hover:scale-110 transition">
                <svg class="w-5 h-5 text-stone-300 group-hover:text-green-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12.04 2C6.6 2 2.2 6.4 2.2 11.8c0 1.7.4 3.3 1.2 4.7L2 22l5.6-1.3c1.3.7 2.8 1 4.3 1 5.4 0 9.8-4.4 9.8-9.8S17.4 2 12 2z"/>
                </svg>
            </a>

            <a href="https://maps.app.goo.gl/cSHP6jBHR5ikWqiY8" target="_blank"
               class="group w-10 h-10 flex items-center justify-center rounded-full bg-white/5 border border-white/10 backdrop-blur hover:bg-amber-500/20 hover:scale-110 transition">
                <svg class="w-5 h-5 text-stone-300 group-hover:text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C8 2 5 5 5 9c0 5 7 13 7 13s7-8 7-13c0-4-3-7-7-7zm0 9.5A2.5 2.5 0 1112 6a2.5 2.5 0 010 5.5z"/>
                </svg>
            </a>

        </div>
    </div>
</footer>

    <div id="menuModal"
         class="fixed inset-0 bg-black/80 backdrop-blur-md flex items-center justify-center z-[60] p-4 opacity-0 pointer-events-none transition-all duration-500 overflow-y-auto">

        <div id="modalContent" class="relative max-w-5xl w-full my-16 transform scale-95 transition-all duration-500">

            <button onclick="closeMenuModal()"
                    class="absolute -top-12 right-0 text-white text-3xl leading-none hover:text-amber-400 transition"
                    aria-label="Cerrar menú">
                &times;
            </button>

            <div class="grid md:grid-cols-2 gap-6">

                {{-- MENÚ COMIDA --}}
                <div class="bg-[#f5f1e8] text-black p-8 md:p-10 rounded-sm shadow-2xl font-serif">
                    <h2 class="text-center text-xl tracking-[0.3em] mb-6">MENÚ</h2>
                    <div class="space-y-6 text-sm">
                        <div>
                            <h3 class="border-b border-black pb-1 mb-2 tracking-widest">ENTRADAS</h3>
                            <p class="flex justify-between"><span>Volcán de chorizo</span> <span>$85</span></p>
                            <p class="flex justify-between"><span>Queso fundido</span> <span>$90</span></p>
                        </div>
                        <div>
                            <h3 class="border-b border-black pb-1 mb-2 tracking-widest">PRINCIPALES</h3>
                            <p class="flex justify-between"><span>Molletes gourmet</span> <span>$120</span></p>
                            <p class="flex justify-between"><span>Carne asada</span> <span>$150</span></p>
                        </div>
                        <div>
                            <h3 class="border-b border-black pb-1 mb-2 tracking-widest">POSTRES</h3>
                            <p class="flex justify-between"><span>Flan casero</span> <span>$60</span></p>
                        </div>
                    </div>
                </div>

                {{-- MENÚ BEBIDAS --}}
                <div class="bg-[#f5f1e8] text-black p-8 md:p-10 rounded-sm shadow-2xl font-serif">
                    <h2 class="text-center text-xl tracking-[0.3em] mb-6">BEBIDAS</h2>
                    <div class="space-y-6 text-sm">
                        <div>
                            <h3 class="border-b border-black pb-1 mb-2 tracking-widest">CAFÉ</h3>
                            <p class="flex justify-between"><span>Espresso</span> <span>$35</span></p>
                            <p class="flex justify-between"><span>Capuccino</span> <span>$45</span></p>
                        </div>
                        <div>
                            <h3 class="border-b border-black pb-1 mb-2 tracking-widest">REFRESCANTES</h3>
                            <p class="flex justify-between"><span>Agua fresca</span> <span>$30</span></p>
                            <p class="flex justify-between"><span>Refresco</span> <span>$35</span></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <a href="{{ $waLink('Hola, me gustaría hacer una consulta sobre el Refugio Alpino.') }}"
        target="_blank" rel="noopener"
        class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 
                rounded-full 
                bg-gradient-to-br from-emerald-500 to-emerald-700
                shadow-[0_0_25px_rgba(16,185,129,0.6)]
                hover:shadow-[0_0_40px_rgba(16,185,129,0.9)]
                transition-all duration-300 ease-out
                hover:scale-110 active:scale-95"
        aria-label="Contactar por WhatsApp">

            <span class="absolute inset-0 rounded-full bg-emerald-400/30 blur-lg animate-pulse"></span>

            <svg class="relative w-7 h-7 fill-white drop-shadow-lg" viewBox="0 0 24 24">
                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.8 14.18c-.24.68-1.42 1.31-1.95 1.35-.5.05-1.13.07-1.83-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.17-4.94-4.37-.14-.19-1.18-1.57-1.18-2.99s.75-2.12 1.01-2.41c.26-.29.57-.36.76-.36l.55.01c.18 0 .41-.07.64.49.24.57.81 1.99.88 2.13.07.14.12.31.02.5-.09.19-.14.31-.28.47l-.42.49c-.14.14-.28.29-.12.57.16.28.72 1.18 1.54 1.92 1.06.94 1.95 1.24 2.23 1.38.28.14.44.12.6-.07.16-.19.69-.81.88-1.09.18-.28.37-.23.62-.14.25.09 1.6.76 1.87.9.28.14.46.21.53.32.07.12.07.65-.17 1.33z"/>
            </svg>

            <span class="absolute bottom-1 right-1 w-2.5 h-2.5 bg-green-400 border-2 border-white rounded-full animate-ping"></span>
            <span class="absolute bottom-1 right-1 w-2.5 h-2.5 bg-green-500 border-2 border-white rounded-full"></span>

    </a>

    <script>
        const menuBtn    = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const iconMenu   = document.getElementById('iconMenu');
        const iconClose  = document.getElementById('iconClose');

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            iconMenu.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        });

        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                iconMenu.classList.remove('hidden');
                iconClose.classList.add('hidden');
            });
        });


        const navbar = document.getElementById('navbar');
        const solidClasses = ['bg-stone-950/80', 'backdrop-blur-md', 'border-b', 'border-white/5', 'shadow-lg', 'shadow-black/30'];
        const onScroll = () => {
            if (window.scrollY > 40) {
                navbar.classList.add(...solidClasses);
            } else {
                navbar.classList.remove(...solidClasses);
            }
        };
        window.addEventListener('scroll', onScroll);
        onScroll();

        const reservaForm = document.getElementById('reservaForm');
        const rError = document.getElementById('r_error');
        const WHATSAPP = '{{ $whatsapp }}';

        reservaForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const nombre   = reservaForm.elements['nombre'].value.trim();
            const fecha    = reservaForm.elements['fecha'].value;
            const hora     = reservaForm.elements['hora'].value;
            const personas = reservaForm.elements['personas'].value;

            if (!nombre || !fecha || !hora || !personas) {
                rError.textContent = 'Por favor completa todos los campos.';
                rError.classList.remove('hidden');
                return;
            }
            rError.classList.add('hidden');

            const [a, m, d] = fecha.split('-');
            const fechaFmt = `${d}/${m}/${a}`;

            const mensaje =
                `¡Hola! Quiero hacer una reservación en Villa Mágica San Pablo Etla:\n\n` +
                `   -Nombre: ${nombre}\n` +
                `   -Fecha: ${fechaFmt}\n` +
                `   - Hora: ${hora}\n` +
                `   -Personas: ${personas}\n\n` +
                `¿Me confirman la disponibilidad? ¡Gracias!`;

            const url = `https://wa.me/${WHATSAPP}?text=${encodeURIComponent(mensaje)}`;
            window.open(url, '_blank');
        });

        // Modal del menú
        const menuModal    = document.getElementById('menuModal');
        const modalContent = document.getElementById('modalContent');

        function openMenuModal() {
            menuModal.classList.remove('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-95');
            modalContent.classList.add('scale-100');
            document.body.style.overflow = 'hidden';
        }

        function closeMenuModal() {
            menuModal.classList.add('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            document.body.style.overflow = '';
        }

        menuModal.addEventListener('click', (e) => {
            if (e.target === menuModal) closeMenuModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenuModal();
        });
    </script>
</body>
</html>
