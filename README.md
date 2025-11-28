# TeklifMatik 🚀

**Yapay Zeka Destekli İhale Yönetimi ve Teklif Oluşturma Platformu**

TeklifMatik, ihaleleri analiz eden ve bilgi bankanızı kullanarak otomatik olarak profesyonel teklifler oluşturan, Laravel Filament tabanlı bir SaaS uygulamasıdır.

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel)
![Filament](https://img.shields.io/badge/Filament-4.x-F59E0B?style=flat)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat&logo=php)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-336791?style=flat&logo=postgresql)
![License](https://img.shields.io/badge/License-MIT-green.svg)

## ✨ Özellikler

### 🎯 Temel Özellikler
- **İhale Yönetimi**: PDF/DOCX formatında ihale dosyalarını yükleyin ve yönetin
- **Yapay Zeka Analizi**: Gemini 2.0 Flash ile ihale gereksinimlerini otomatik olarak çıkarın
- **RAG (Retrieval-Augmented Generation)**: Bilgi bankanızı kullanarak bağlama uygun teklifler oluşturun
- **Çoklu Teklif Versiyonları**: Her ihale için birden fazla teklif versiyonu oluşturun ve karşılaştırın
- **PDF İhracatı**: Teklifleri profesyonel PDF formatında indirin
- **Bilgi Bankası**: Şirket portfolyonuzu, geçmiş projelerinizi ve yeteneklerinizi saklayın

### 🔐 Güvenlik ve Yetkilendirme
- **2FA (Two-Factor Authentication)**: Filament v4 native 2FA desteği
- **Kullanıcı İzolasyonu**: Her kullanıcı sadece kendi verilerini görür
- **Güvenli Dosya Yükleme**: PDF/DOCX dosyaları güvenli bir şekilde saklanır

### 🎨 Kullanıcı Arayüzü
- **Modern Dashboard**: Filament 4 ile güçlendirilmiş, kullanıcı dostu arayüz
- **Türkçe Lokalizasyon**: Tam Türkçe dil desteği
- **Responsive Tasarım**: Tüm cihazlarda mükemmel görünüm
- **Onboarding Widget**: Yeni kullanıcılar için adım adım rehber

## 🛠️ Teknoloji Yığını

### Backend
- **Framework**: Laravel 12.x
- **Admin Panel**: Filament 4.x
- **Veritabanı**: PostgreSQL 16 (pgvector extension ile)
- **Queue**: Database driver
- **Cache**: Redis (opsiyonel)

### AI & ML
- **LLM**: Google Gemini 2.0 Flash
- **Embedding**: text-embedding-004 (768 boyutlu)
- **Vector Search**: pgvector ile cosine similarity
- **PDF Parsing**: LlamaParse (Premium PDF parsing)
- **PDF Generation**: barryvdh/laravel-dompdf

### DevOps
- **Container**: Docker + Warden
- **Web Server**: Nginx
- **PHP**: 8.3-FPM
- **Process Manager**: Supervisor (queue worker için)

## 📋 Gereksinimler

- PHP 8.3+
- PostgreSQL 16+ (pgvector extension ile)
- Composer 2.x
- Node.js 20+ & NPM
- Docker & Docker Compose (Warden için)
- Google Gemini API Key
- LlamaParse API Key

## 🚀 Kurulum

### 1. Depoyu Klonlayın

```bash
git clone https://github.com/yourusername/teklifmatik.git
cd teklifmatik
```

### 2. Warden'ı Kurun ve Başlatın

```bash
# Warden kurulumu (ilk kez)
bash <(curl -fsSL https://raw.githubusercontent.com/wardenenv/warden/main/install.sh)

# Projeyi başlatın
warden env-init teklifmatik laravel
warden sign-certificate teklifmatik.test
warden env up -d
```

### 3. Bağımlılıkları Yükleyin

```bash
warden shell
composer install
npm install && npm run build
```

### 4. Ortam Değişkenlerini Ayarlayın

```bash
cp .env.example .env
php artisan key:generate
```

`.env` dosyasını düzenleyin:

```env
APP_NAME=TeklifMatik
APP_URL=https://app.teklifmatik.test
APP_LOCALE=tr
APP_TIMEZONE=Europe/Istanbul

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=teklifmatik
DB_USERNAME=teklifmatik
DB_PASSWORD=teklifmatik

GEMINI_API_KEY=your-gemini-api-key-here
LLAMA_CLOUD_API_KEY=your-llamaparse-api-key-here

```

### 5. Veritabanını Hazırlayın

```bash
# pgvector extension'ını etkinleştirin
psql $DATABASE_URL -c "CREATE EXTENSION IF NOT EXISTS vector;"

# Migration'ları çalıştırın
php artisan migrate

# (Opsiyonel) Örnek veri yükleyin
php artisan db:seed --class=SampleKnowledgeSeeder
```

### 6. Admin Kullanıcısı Oluşturun

```bash
php artisan make:filament-user
```

### 7. Queue Worker'ı Başlatın

```bash
# Yeni bir terminal'de
warden shell
php artisan queue:work --tries=3 --timeout=300
```

### 8. Uygulamayı Ziyaret Edin

🎉 Tarayıcınızda `https://app.teklifmatik.test/admin` adresine gidin!

## 📖 Kullanım

### 1. Bilgi Bankası Oluşturma

1. **Bilgi Bankası** menüsüne gidin
2. **Yeni Bilgi Dokümanı** oluşturun
3. PDF dosyanızı yükleyin (şirket portfolyosu, geçmiş projeler, vb.)
4. Sistem otomatik olarak dosyayı işleyecek ve vektör embedding'leri oluşturacak

### 2. İhale Analizi

1. **İhaleler** menüsüne gidin
2. **Yeni İhale** oluşturun
3. İhale dosyanızı (PDF/DOCX) yükleyin
4. **Analiz Et** butonuna basın
5. Sistem otomatik olarak gereksinimleri çıkaracak

### 3. Teklif Oluşturma

1. Analiz edilen bir ihalenin detayına gidin
2. **Teklif Oluştur** butonuna basın
3. Sistem RAG kullanarak bilgi bankanızdan ilgili bilgileri bulacak
4. Her gereksinim için profesyonel bir cevap oluşturacak
5. Teklif **Teklifler** menüsünde görünecek

### 4. Çoklu Teklif Versiyonları

- Aynı ihale için birden fazla kez **Teklif Oluştur** butonuna basabilirsiniz
- Her tıklama yeni bir teklif versiyonu oluşturur
- Tüm versiyonları **Teklifler** menüsünden karşılaştırabilirsiniz

## 🏗️ Mimari

### RAG (Retrieval-Augmented Generation) Akışı

```
İhale Dosyası (PDF)
    ↓
PDF Parser → Metin Çıkarma
    ↓
Gemini AI → Gereksinim Analizi
    ↓
Her Gereksinim İçin:
    ↓
Embedding Oluştur → Vektör Arama (pgvector)
    ↓
İlgili Bilgi Parçalarını Bul (Top 5)
    ↓
Gemini AI → Bağlama Uygun Cevap Oluştur
    ↓
Teklif Dokümanı
```

### Veritabanı Şeması

**Temel Tablolar:**
- `users` - Kullanıcılar
- `rfps` - İhaleler
- `proposals` - Teklifler (1 ihale → N teklif)
- `knowledge_documents` - Bilgi bankası dokümanları
- `document_chunks` - Vektör embedding'leri ile metin parçaları

## 🔧 Yapılandırma

### Gemini API Ayarları

```php
// config/gemini.php
'model' => 'gemini-2.0-flash',
'embedding_model' => 'text-embedding-004',
```

### Queue Ayarları

```php
// config/queue.php
'default' => env('QUEUE_CONNECTION', 'database'),
```

### Filament Ayarları

```php
// app/Providers/Filament/AdminPanelProvider.php
->brandName('TeklifMatik')
->colors(['primary' => Color::Indigo])
->locale('tr')
```

## 🧪 Test

```bash
# Unit testler
php artisan test

# Feature testler
php artisan test --filter=Feature
```

## 📊 Performans Optimizasyonu

### Vektör Arama Optimizasyonu

```sql
-- pgvector için index oluşturun
CREATE INDEX document_chunks_embedding_idx 
ON document_chunks 
USING ivfflat (embedding vector_cosine_ops) 
WITH (lists = 100);
```

### Queue Worker Optimizasyonu

```bash
# Supervisor ile queue worker'ı daemonize edin
# /etc/supervisor/conf.d/teklifmatik-worker.conf
[program:teklifmatik-worker]
command=php /path/to/artisan queue:work --tries=3 --timeout=300
autostart=true
autorestart=true
```

## 🐛 Sorun Giderme

### LlamaParse Hatası

**Sorun**: "LlamaParse parsing timeout" veya "Job failed"
**Çözüm**: `.env` dosyasında `LLAMA_CLOUD_API_KEY` tanımlı olduğundan emin olun. LlamaParse servisi yoğun olabilir, tekrar deneyin.


### Queue Job Çalışmıyor

**Sorun**: Bilgi bankası dokümanları işlenmiyor
**Çözüm**: Queue worker'ın çalıştığından emin olun:

```bash
php artisan queue:work
```

### Gemini API Rate Limit

**Sorun**: "Rate limit exceeded"
**Çözüm**: `.env` dosyasında farklı bir model kullanın veya rate limiting ekleyin

## 🤝 Katkıda Bulunma

1. Fork edin
2. Feature branch oluşturun (`git checkout -b feature/amazing-feature`)
3. Commit edin (`git commit -m 'feat: Add amazing feature'`)
4. Push edin (`git push origin feature/amazing-feature`)
5. Pull Request açın

## 📝 Lisans

Bu proje [MIT Lisansı](LICENSE) altında lisanslanmıştır.

## 🙏 Teşekkürler

- [Laravel](https://laravel.com) - Web framework
- [Filament](https://filamentphp.com) - Admin panel
- [Google Gemini](https://ai.google.dev) - AI/ML
- [pgvector](https://github.com/pgvector/pgvector) - Vector similarity search
- [Warden](https://warden.dev) - Docker development environment

## 📧 İletişim

Proje Sahibi - [@yourusername](https://github.com/yourusername)

Proje Linki: [https://github.com/yourusername/teklifmatik](https://github.com/yourusername/teklifmatik)

---

⭐️ Bu projeyi beğendiyseniz yıldız vermeyi unutmayın!
