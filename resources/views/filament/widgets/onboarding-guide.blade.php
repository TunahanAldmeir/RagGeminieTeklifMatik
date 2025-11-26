<x-filament::widget>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <div class="fi-wi-stats-overview-card relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-500/10">
                    <svg class="h-6 w-6 text-primary-600 dark:text-primary-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">TeklifMatik'e Hoş Geldiniz! 👋</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Yapay zeka ile profesyonel teklifler oluşturun</p>
                </div>
            </div>

            <!-- What is RFP -->
            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-800/50">
                <h3 class="mb-2 font-semibold text-gray-900 dark:text-white">📋 TeklifMatik Nedir?</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    TeklifMatik, <strong>her türlü teklif talebini</strong> analiz edip otomatik teklif hazırlayan yapay zeka platformudur:
                </p>
                <ul class="mt-2 space-y-1 text-sm text-gray-600 dark:text-gray-400">
                    <li>• <strong>Kamu İhaleleri:</strong> Resmi ihale dokümanlarını analiz edin</li>
                    <li>• <strong>Özel Sektör RFP'leri:</strong> Şirketlerden gelen teklif taleplerini değerlendirin</li>
                    <li>• <strong>Proje Teklifleri:</strong> Yazılım, danışmanlık, inşaat projeleri için teklif hazırlayın</li>
                    <li>• <strong>Hizmet Teklifleri:</strong> Herhangi bir hizmet için profesyonel teklif oluşturun</li>
                </ul>
            </div>

            <!-- Quick Start -->
            <div>
                <h3 class="mb-4 font-semibold text-gray-900 dark:text-white">🚀 Hızlı Başlangıç (3 Adım)</h3>
                
                <div class="space-y-4">
                    <!-- Step 1 -->
                    <div class="flex gap-4">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-primary-500 text-sm font-bold text-white">1</div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 dark:text-white">📚 Bilgi Bankası Oluşturun</h4>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                <strong>Bilgi Bankası</strong> menüsünden şirketinizin portfolyosunu, geçmiş projelerini, referanslarını ve yeteneklerini yükleyin. 
                                Bu, yapay zekanın sizin adınıza konuşması için gerekli "hafıza"dır.
                            </p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex gap-4">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-primary-500 text-sm font-bold text-white">2</div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 dark:text-white">🔍 Teklif Talebini Analiz Edin</h4>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                <strong>Teklif Talepleri</strong> menüsünden bir teklif talebi (RFP, ihale dokümanı, proje özeti) yükleyin ve 
                                <strong>"Analiz Et"</strong> butonuna basın. Yapay zeka, müşterinin ne istediğini otomatik olarak çıkaracak.
                            </p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex gap-4">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-primary-500 text-sm font-bold text-white">3</div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 dark:text-white">✨ Teklif Oluşturun</h4>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                <strong>"Teklif Oluştur"</strong> butonuna basın. Sistem, bilgi bankanızdan ilgili bilgileri bulup, 
                                her gereksinim için profesyonel bir cevap hazırlayacak. Markdown editörde düzenleyip kullanabilirsiniz!
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tech Info -->
            <div class="rounded-lg border border-gray-200 bg-white p-3 dark:border-gray-700 dark:bg-gray-800">
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    <strong>Teknoloji:</strong> Google Gemini 2.0 Flash + RAG (Retrieval-Augmented Generation) + PostgreSQL Vector Database
                </p>
            </div>
        </div>
    </div>
</x-filament::widget>
