<x-filament::widget>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-filament::card>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    📥 Örnek Belgeler
                </h3>
                <span class="text-xs text-gray-500 dark:text-gray-400">Hemen test edin!</span>
            </div>
            
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Sistemi denemek için hazır örnek belgeler. İndirip yükleyerek TeklifMatik'i hemen test edebilirsiniz.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Sample Knowledge Document -->
                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:border-primary-500 transition">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Örnek Şirket Portfolyosu</h4>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                Yazılım şirketi referans projesi. Bilgi Bankası'na yükleyin.
                            </p>
                            <a href="{{ route('sample.download', 'knowledge') }}" 
                               class="inline-flex items-center mt-2 text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400">
                                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                İndir (PDF)
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Sample RFP Document -->
                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:border-primary-500 transition">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Örnek İhale Dosyası</h4>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                Web sitesi geliştirme ihalesi. İhaleler'e yükleyip analiz edin.
                            </p>
                            <a href="{{ route('sample.download', 'rfp') }}" 
                               class="inline-flex items-center mt-2 text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400">
                                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                İndir (PDF)
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3 border border-blue-200 dark:border-blue-800">
                <div class="flex items-start space-x-2">
                    <svg class="h-5 w-5 text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm text-blue-800 dark:text-blue-200">
                        <strong>Nasıl Kullanılır?</strong>
                        <ol class="mt-1 ml-4 list-decimal space-y-1">
                            <li>Portfolyo belgesini indirin → Bilgi Bankası'na yükleyin</li>
                            <li>İhale dosyasını indirin → İhaleler'e yükleyin</li>
                            <li>"Analiz Et" butonuna basın</li>
                            <li>"Teklif Oluştur" ile otomatik teklif alın!</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::card>
</x-filament::widget>
