<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>WhisperHRM - Modern HR Solution</title>

        <!-- Tailwind CDN & Config -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            brand: {
                                50: '#f0f9ff',
                                100: '#e0f2fe',
                                500: '#0ea5e9',
                                600: '#0284c7', // Sky Blue (Primary)
                                700: '#0369a1',
                                800: '#075985',
                                900: '#0c4a6e',
                            }
                        },
                        fontFamily: {
                            sans: ['Poppins', 'Montserrat', 'sans-serif'],
                        },
                        animation: {
                            'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                            'zoom-in': 'zoomIn 20s linear infinite',
                        },
                        keyframes: {
                            fadeInUp: {
                                '0%': { opacity: '0', transform: 'translateY(20px)' },
                                '100%': { opacity: '1', transform: 'translateY(0)' },
                            },
                            zoomIn: {
                                '0%': { transform: 'scale(1)' },
                                '100%': { transform: 'scale(1.1)' },
                            }
                        }
                    }
                }
            }
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <style>
            body { font-family: 'Poppins', 'Montserrat', sans-serif; }
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="bg-white text-gray-900 antialiased" x-data="{ 
        scrolled: false, 
        activeSlide: 0,
        slides: [
            { id: 1, image: 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=1920&q=80', title: 'Modern Workforce', subtitle: 'Manage your entire team with unmatched finesse.' },
            { id: 2, image: 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1920&q=80', title: 'Collaborate Better', subtitle: 'Streamlined tools for a connected workplace.' },
            { id: 3, image: 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1920&q=80', title: 'Data Driven', subtitle: 'Powerful analytics at your fingertips.' }
        ],
        init() {
            window.addEventListener('scroll', () => {
                this.scrolled = window.scrollY > 50;
            });
            setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
            }, 5000);
        }
    }">
        
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 w-full z-50 transition-all duration-300" 
             :class="{ 'bg-white/90 backdrop-blur-md shadow-sm py-4': scrolled, 'bg-transparent py-6': !scrolled }">
            <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <x-application-logo class="w-8 h-8 transition-colors duration-300" x-bind:class="scrolled ? 'text-brand-600' : 'text-white'" />
                    <span class="text-xl font-bold tracking-tight transition-colors duration-300" x-bind:class="scrolled ? 'text-gray-900' : 'text-white'">WhisperHRM</span>
                </div>
                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-medium hover:text-brand-600 transition" x-bind:class="scrolled ? 'text-gray-900' : 'text-white'">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="font-medium hover:text-brand-600 transition" x-bind:class="scrolled ? 'text-gray-900' : 'text-white'">Log in</a>
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <!-- Hero Section (Slider) -->
        <section class="relative h-screen flex items-center justify-center overflow-hidden">
            <!-- Slides -->
            <template x-for="(slide, index) in slides" :key="slide.id">
                <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out"
                     x-show="activeSlide === index"
                     x-transition:enter="opacity-0"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="opacity-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0">
                    
                    <!-- Background Image with Zoom Animation -->
                    <div class="absolute inset-0 bg-cover bg-center animate-zoom-in" :style="`background-image: url('${slide.image}')`"></div>
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gray-900/60 mix-blend-multiply"></div>
                </div>
            </template>

            <!-- Content -->
            <div class="relative z-10 text-center px-6 max-w-4xl mx-auto mt-16">
                <!-- Text Transition Key -->
                <div x-key="activeSlide"> 
                    <h1 x-text="slides[activeSlide].title" class="text-5xl md:text-7xl font-extrabold tracking-tight text-white mb-6 leading-tight animate-fade-in-up"></h1>
                    <p x-text="slides[activeSlide].subtitle" class="text-xl md:text-2xl text-gray-200 mb-10 max-w-2xl mx-auto font-light animate-fade-in-up" style="animation-delay: 0.2s;"></p>
                </div>
                
                <div class="flex justify-center gap-4 animate-fade-in-up" style="animation-delay: 0.4s;">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-brand-600 text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-brand-700 transition shadow-xl shadow-brand-500/30 hover:-translate-y-1 backdrop-blur-sm border border-brand-500/50">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-white text-gray-900 px-8 py-4 rounded-full font-semibold text-lg hover:bg-gray-100 transition shadow-xl hover:-translate-y-1">
                            Login to Portal
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Slider Indicators -->
            <div class="absolute bottom-10 left-0 w-full flex justify-center gap-3 z-20">
                <template x-for="(slide, index) in slides" :key="slide.id">
                    <button @click="activeSlide = index" 
                            class="w-3 h-3 rounded-full transition-all duration-300"
                            :class="activeSlide === index ? 'bg-white w-8' : 'bg-white/50 hover:bg-white/80'">
                    </button>
                </template>
            </div>
        </section>

        <!-- Features Grid (Animated Cards) -->
        <section class="py-24 bg-white relative overflow-hidden">
            <!-- Background Decoration -->
            <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent"></div>

            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16 max-w-2xl mx-auto" x-data="{ shown: false }" x-intersect.once="shown = true">
                    <span class="text-brand-600 font-semibold tracking-wide uppercase text-sm mb-2 block">Features</span>
                    <h2 class="text-4xl font-bold text-gray-900 mb-4 transition-all duration-700 transform"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'">
                        Everything you need
                    </h2>
                    <p class="text-gray-500 text-lg transition-all duration-700 delay-100 transform"
                       :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'">
                        Powerful tools wrapped in a minimalist design.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="group bg-gray-50 p-8 rounded-3xl border border-gray-100 hover:shadow-2xl hover:shadow-brand-500/10 transition-all duration-500 hover:-translate-y-2 relative overflow-hidden" 
                         x-data="{ shown: false }" x-intersect.half="shown = true">
                         <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-brand-100 rounded-full blur-2xl opacity-0 group-hover:opacity-50 transition-opacity duration-500"></div>

                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-brand-600 mb-6 shadow-sm group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Employee Management</h3>
                        <p class="text-gray-500 leading-relaxed">Centralize your employee data. Track details, roles, and departments effortlessly with our intuitive interface.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="group bg-gray-50 p-8 rounded-3xl border border-gray-100 hover:shadow-2xl hover:shadow-purple-500/10 transition-all duration-500 hover:-translate-y-2 relative overflow-hidden"
                         x-data="{ shown: false }" x-intersect.half="shown = true">
                         <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-purple-100 rounded-full blur-2xl opacity-0 group-hover:opacity-50 transition-opacity duration-500"></div>

                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-purple-600 mb-6 shadow-sm group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Smart Attendance</h3>
                        <p class="text-gray-500 leading-relaxed">Geo-fenced clock-ins and real-time tracking to ensure your workforce is where they need to be.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="group bg-gray-50 p-8 rounded-3xl border border-gray-100 hover:shadow-2xl hover:shadow-orange-500/10 transition-all duration-500 hover:-translate-y-2 relative overflow-hidden"
                         x-data="{ shown: false }" x-intersect.half="shown = true">
                         <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-orange-100 rounded-full blur-2xl opacity-0 group-hover:opacity-50 transition-opacity duration-500"></div>

                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-orange-600 mb-6 shadow-sm group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Automated Payroll</h3>
                        <p class="text-gray-500 leading-relaxed">Calculate salaries, deductions, and generate payslips with a single click. Compliance made easy.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-brand-900 relative overflow-hidden text-white">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
            <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
                <h2 class="text-3xl md:text-5xl font-bold mb-6">Ready to streamline your HR?</h2>
                <p class="text-brand-100 text-lg mb-10">Join thousands of companies using WhisperHRM to manage their teams.</p>
                <div class="flex justify-center gap-4">
                    <a href="{{ route('login') }}" class="bg-white text-brand-900 px-8 py-4 rounded-full font-bold text-lg hover:bg-brand-50 transition shadow-xl hover:-translate-y-1">
                        Get Started Today
                    </a>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-gray-400 py-12 border-t border-gray-800">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center gap-2 mb-4 md:mb-0">
                    <x-application-logo class="w-6 h-6 text-brand-500 fill-current" />
                    <span class="text-white font-bold tracking-tight">WhisperHRM</span>
                </div>
                <p class="text-sm">
                    &copy; {{ date('Y') }} WhisperHRM. Minimalist Edition.
                </p>
            </div>
        </footer>
    </body>
</html>
