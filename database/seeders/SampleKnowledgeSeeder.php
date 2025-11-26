<?php

namespace Database\Seeders;

use App\Models\KnowledgeDocument;
use App\Services\EmbeddingService;
use Illuminate\Database\Seeder;

class SampleKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $embeddingService = app(EmbeddingService::class);
        
        $doc = KnowledgeDocument::create([
            'user_id' => 1,
            'title' => 'TechSoft Şirket Portfolyosu',
            'file_path' => 'sample-data',
            'file_type' => 'text/plain',
            'status' => 'completed',
        ]);

        $content = <<<CONTENT
ÖRNEK ŞİRKET PORTFOLYOSU - TechSoft Yazılım A.Ş.

GEÇMİŞ PROJELER:

1. E-Ticaret Platformu Geliştirme
Müşteri: ABC Perakende
Teknolojiler: Laravel, Vue.js, PostgreSQL
Proje Süresi: 6 ay
Sonuçlar: %40 satış artışı, modern ve responsive tasarım, SEO optimizasyonu, çoklu dil desteği
Özellikler: Ürün yönetimi, sipariş takibi, ödeme entegrasyonu, admin paneli

2. Kurumsal ERP Sistemi
Müşteri: XYZ Holding
Teknolojiler: .NET Core, React, MSSQL
Proje Süresi: 12 ay
Sonuçlar: %60 verimlilik artışı, entegre iş süreçleri
Modüller: Finans, İnsan Kaynakları, Stok Yönetimi, CRM

3. Mobil Uygulama Geliştirme
Müşteri: DEF Lojistik
Teknolojiler: Flutter, Firebase
Proje Süresi: 4 ay
Sonuçlar: 50.000+ aktif kullanıcı, iOS ve Android desteği
Özellikler: Gerçek zamanlı takip, push notifications, offline mode

YETKİNLİKLERİMİZ:
- Web Geliştirme: Laravel, React, Vue.js, Node.js
- Mobil Geliştirme: Flutter, React Native
- Veritabanı: PostgreSQL, MySQL, MongoDB
- DevOps: Docker, Kubernetes, AWS, CI/CD
- AI/ML: Python, TensorFlow, RAG, Gemini API
- CMS: WordPress, Laravel Filament

ÇALIŞMA YÖNTEMİMİZ:
- Agile/Scrum metodolojisi
- 2 haftalık sprint'ler
- Sürekli müşteri geri bildirimi
- Test-driven development
- Code review ve quality assurance

REFERANSLAR:
ABC Perakende, XYZ Holding, DEF Lojistik ve 20+ başarılı proje
CONTENT;

        $embedding = $embeddingService->embed($content);
        
        $doc->chunks()->create([
            'content' => $content,
            'embedding' => $embedding,
            'chunk_index' => 0,
        ]);

        $this->command->info('Sample knowledge data created successfully!');
    }
}
