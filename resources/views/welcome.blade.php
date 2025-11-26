<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TeklifMatik - Yapay Zeka ile İhale Yönetimi</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        primary: '#4F46E5',
                        secondary: '#10B981',
                        dark: '#0F172A',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0F172A;
            color: #F8FAFC;
        }
        .hero-gradient {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.2) 0%, rgba(15, 23, 42, 0) 100%);
        }
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="antialiased">
    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass-card border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-cyan-400">
                        TeklifMatik
                    </span>
                </div>
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/admin') }}" class="text-sm font-medium text-slate-300 hover:text-white transition">Kontrol Paneli</a>
                        @else
                            <a href="{{ route('filament.admin.auth.login') }}" class="text-sm font-medium text-slate-300 hover:text-white transition">Giriş Yap</a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 sm:pt-40 sm:pb-24 overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full hero-gradient pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-center">
                <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                    <div class="inline-flex items-center px-3 py-1 rounded-full border border-indigo-500/30 bg-indigo-500/10 text-indigo-300 text-sm font-medium mb-6">
                        <span class="flex h-2 w-2 rounded-full bg-indigo-400 mr-2 animate-pulse"></span>
                        Yapay Zeka Destekli Teklif Hazırlama
                    </div>
                    <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl lg:text-5xl xl:text-6xl">
                        <span class="block">Daha Fazla İhale</span>
                        <span class="block text-indigo-400">Daha Az Zaman</span>
                    </h1>
                    <p class="mt-3 text-base text-slate-400 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        İhale süreçlerinizi yapay zeka ile otomatikleştirin. Şirketinizin bilgi birikimini kullanarak dakikalar içinde kazandıran teklifler oluşturun.
                    </p>
                    <div class="mt-8 sm:max-w-lg sm:mx-auto sm:text-center lg:text-left lg:mx-0">
                        <a href="{{ route('filament.admin.auth.login') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10 transition-all shadow-lg shadow-indigo-500/30">
                            Hemen Başla
                        </a>
                        <a href="#features" class="mt-3 sm:mt-0 sm:ml-3 inline-flex items-center justify-center px-8 py-3 border border-slate-700 text-base font-medium rounded-lg text-slate-300 bg-slate-800 hover:bg-slate-700 md:py-4 md:text-lg md:px-10 transition-all">
                            Nasıl Çalışır?
                        </a>
                    </div>
                </div>
                <div class="mt-12 relative sm:max-w-lg sm:mx-auto lg:mt-0 lg:max-w-none lg:mx-0 lg:col-span-6 lg:flex lg:items-center">
                    <div class="relative mx-auto w-full rounded-lg shadow-lg lg:max-w-md overflow-hidden ring-1 ring-white/10">
                        <img class="w-full" src="{{ asset('images/hero.png') }}" alt="Yapay Zeka Görseli">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-40"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="py-24 bg-slate-900/50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-base text-indigo-400 font-semibold tracking-wide uppercase">Özellikler</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-white sm:text-4xl">
                    İhale sürecinizi hızlandırın
                </p>
                <p class="mt-4 max-w-2xl text-xl text-slate-400 mx-auto">
                    TeklifMatik, yapay zeka gücünü şirketinizin kurumsal hafızasıyla birleştiriyor.
                </p>
            </div>

            <div class="mt-20">
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Feature 1 -->
                    <div class="glass-card rounded-xl p-8 hover:border-indigo-500/50 transition duration-300">
                        <div class="h-12 w-12 rounded-lg bg-indigo-500/20 flex items-center justify-center mb-6">
                            <svg class="h-6 w-6 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Akıllı İhale Analizi</h3>
                        <p class="text-slate-400">
                            Karmaşık ihale dosyalarını yükleyin, yapay zeka gereksinimleri, son tarihleri ve teslimatları otomatik olarak çıkarsın.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="glass-card rounded-xl p-8 hover:border-indigo-500/50 transition duration-300">
                        <div class="h-12 w-12 rounded-lg bg-purple-500/20 flex items-center justify-center mb-6">
                            <svg class="h-6 w-6 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Kurumsal Hafıza (RAG)</h3>
                        <p class="text-slate-400">
                            Geçmiş projeleriniz ve başarı hikayeleriniz indekslenir. Bu "Kurumsal Hafıza" ile yeni gereksinimlere anında cevap verin.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="glass-card rounded-xl p-8 hover:border-indigo-500/50 transition duration-300">
                        <div class="h-12 w-12 rounded-lg bg-cyan-500/20 flex items-center justify-center mb-6">
                            <svg class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Anında Teklif Oluşturma</h3>
                        <p class="text-slate-400">
                            Saniyeler içinde kapsamlı teklif taslakları oluşturun. Markdown editörle gözden geçirin, düzenleyin ve dışa aktarın.
                        </p>
                    </div>
                </div>
            </div>

            <!-- How it Works -->
            <div class="mt-24">
                <h3 class="text-2xl font-bold text-white text-center mb-12">Nasıl Çalışır?</h3>
                <div class="max-w-4xl mx-auto">
                    <div class="space-y-8">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold">1</div>
                            <div>
                                <h4 class="text-lg font-semibold text-white">Bilgi Bankanızı Oluşturun</h4>
                                <p class="text-slate-400 mt-1">Geçmiş projelerinizi, referanslarınızı ve şirket yeteneklerinizi sisteme yükleyin. Bu, yapay zekanın sizin adınıza konuşması için gerekli veri tabanıdır.</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold">2</div>
                            <div>
                                <h4 class="text-lg font-semibold text-white">İhaleyi Analiz Edin</h4>
                                <p class="text-slate-400 mt-1">Yeni bir ihale dosyası geldiğinde, yapay zeka bunu okur ve "Müşteri ne istiyor?" sorusunu otomatik olarak çıkarır.</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold">3</div>
                            <div>
                                <h4 class="text-lg font-semibold text-white">Teklifi Oluşturun</h4>
                                <p class="text-slate-400 mt-1">Sistem, müşterinin isteğiyle sizin tecrübenizi birleştirir ve profesyonel bir teklif taslağı hazırlar. Siz sadece son rötuşları yapın!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <p class="text-slate-500">© {{ date('Y') }} TeklifMatik. Tüm hakları saklıdır.</p>
            <div class="flex space-x-6">
                <a href="#" class="text-slate-500 hover:text-white">Gizlilik</a>
                <a href="#" class="text-slate-500 hover:text-white">Şartlar</a>
            </div>
        </div>
    </footer>
</body>
</html>
