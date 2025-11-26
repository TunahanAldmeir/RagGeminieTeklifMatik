<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/samples/generate/{type}', function ($type) {
    if ($type === 'knowledge') {
        $pdf = new \TCPDF();
        $pdf->SetCreator('TeklifMatik');
        $pdf->SetAuthor('TechSoft Yazılım A.Ş.');
        $pdf->SetTitle('Örnek Şirket Portfolyosu');
        
        $pdf->AddPage();
        $pdf->SetFont('dejavusans', 'B', 18);
        $pdf->Cell(0, 10, 'ÖRNEK ŞİRKET PORTFOLYOSU', 0, 1, 'C');
        
        $pdf->Ln(5);
        $pdf->SetFont('dejavusans', '', 12);
        $pdf->Cell(0, 10, 'TechSoft Yazılım A.Ş.', 0, 1, 'C');
        
        $pdf->Ln(10);
        $pdf->SetFont('dejavusans', 'B', 14);
        $pdf->Cell(0, 10, 'GEÇMİŞ PROJELER VE YETKİNLİKLER', 0, 1);
        
        $pdf->Ln(5);
        $pdf->SetFont('dejavusans', 'B', 12);
        $pdf->Cell(0, 8, '1. E-Ticaret Platformu Geliştirme', 0, 1);
        $pdf->SetFont('dejavusans', '', 11);
        $pdf->Cell(0, 6, '   • Müşteri: ABC Perakende', 0, 1);
        $pdf->Cell(0, 6, '   • Teknoloji: Laravel, Vue.js, PostgreSQL', 0, 1);
        $pdf->Cell(0, 6, '   • Süre: 6 ay', 0, 1);
        $pdf->Cell(0, 6, '   • Sonuç: %40 satış artışı', 0, 1);
        
        $pdf->Ln(5);
        $pdf->SetFont('dejavusans', 'B', 12);
        $pdf->Cell(0, 8, '2. Kurumsal ERP Sistemi', 0, 1);
        $pdf->SetFont('dejavusans', '', 11);
        $pdf->Cell(0, 6, '   • Müşteri: XYZ Holding', 0, 1);
        $pdf->Cell(0, 6, '   • Teknoloji: .NET Core, React, MSSQL', 0, 1);
        $pdf->Cell(0, 6, '   • Süre: 12 ay', 0, 1);
        $pdf->Cell(0, 6, '   • Sonuç: %60 verimlilik artışı', 0, 1);
        
        $pdf->Ln(5);
        $pdf->SetFont('dejavusans', 'B', 12);
        $pdf->Cell(0, 8, '3. Mobil Uygulama Geliştirme', 0, 1);
        $pdf->SetFont('dejavusans', '', 11);
        $pdf->Cell(0, 6, '   • Müşteri: DEF Lojistik', 0, 1);
        $pdf->Cell(0, 6, '   • Teknoloji: Flutter, Firebase', 0, 1);
        $pdf->Cell(0, 6, '   • Süre: 4 ay', 0, 1);
        $pdf->Cell(0, 6, '   • Sonuç: 50.000+ aktif kullanıcı', 0, 1);
        
        $pdf->Ln(10);
        $pdf->SetFont('dejavusans', 'B', 12);
        $pdf->Cell(0, 8, 'YETKİNLİKLERİMİZ:', 0, 1);
        $pdf->SetFont('dejavusans', '', 11);
        $pdf->Cell(0, 6, '• Web Geliştirme: Laravel, React, Vue.js', 0, 1);
        $pdf->Cell(0, 6, '• Mobil: Flutter, React Native', 0, 1);
        $pdf->Cell(0, 6, '• Veritabanı: PostgreSQL, MySQL, MongoDB', 0, 1);
        $pdf->Cell(0, 6, '• DevOps: Docker, Kubernetes, AWS', 0, 1);
        $pdf->Cell(0, 6, '• AI/ML: Python, TensorFlow, RAG', 0, 1);
        
        return response($pdf->Output('ornek-portfolyo.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="ornek-portfolyo.pdf"');
    }
    
    if ($type === 'rfp') {
        $pdf = new \TCPDF();
        $pdf->SetCreator('TeklifMatik');
        $pdf->SetTitle('Örnek İhale Dosyası');
        
        $pdf->AddPage();
        $pdf->SetFont('dejavusans', 'B', 18);
        $pdf->Cell(0, 10, 'TEKLİF TALEBİ - WEB SİTESİ GELİŞTİRME', 0, 1, 'C');
        
        $pdf->Ln(5);
        $pdf->SetFont('dejavusans', '', 12);
        $pdf->Cell(0, 10, 'Proje Adı: Kurumsal Web Sitesi Yenileme', 0, 1, 'C');
        
        $pdf->Ln(10);
        $pdf->SetFont('dejavusans', 'B', 14);
        $pdf->Cell(0, 10, 'PROJE GEREKSİNİMLERİ', 0, 1);
        
        $pdf->Ln(5);
        $pdf->SetFont('dejavusans', 'B', 12);
        $pdf->Cell(0, 8, '1. Teknik Gereksinimler:', 0, 1);
        $pdf->SetFont('dejavusans', '', 11);
        $pdf->Cell(0, 6, '   • Modern ve responsive tasarım', 0, 1);
        $pdf->Cell(0, 6, '   • CMS entegrasyonu (WordPress veya Laravel)', 0, 1);
        $pdf->Cell(0, 6, '   • Çoklu dil desteği (TR, EN)', 0, 1);
        $pdf->Cell(0, 6, '   • SEO optimizasyonu', 0, 1);
        $pdf->Cell(0, 6, '   • SSL sertifikası', 0, 1);
        
        $pdf->Ln(5);
        $pdf->SetFont('dejavusans', 'B', 12);
        $pdf->Cell(0, 8, '2. İçerik Gereksinimleri:', 0, 1);
        $pdf->SetFont('dejavusans', '', 11);
        $pdf->Cell(0, 6, '   • Ana sayfa', 0, 1);
        $pdf->Cell(0, 6, '   • Hakkımızda', 0, 1);
        $pdf->Cell(0, 6, '   • Ürünler/Hizmetler', 0, 1);
        $pdf->Cell(0, 6, '   • Blog', 0, 1);
        $pdf->Cell(0, 6, '   • İletişim formu', 0, 1);
        
        $pdf->Ln(5);
        $pdf->SetFont('dejavusans', 'B', 12);
        $pdf->Cell(0, 8, '3. Performans Gereksinimleri:', 0, 1);
        $pdf->SetFont('dejavusans', '', 11);
        $pdf->Cell(0, 6, '   • Sayfa yükleme süresi < 2 saniye', 0, 1);
        $pdf->Cell(0, 6, '   • Mobil uyumluluk %100', 0, 1);
        $pdf->Cell(0, 6, '   • Google PageSpeed > 90', 0, 1);
        
        $pdf->Ln(5);
        $pdf->SetFont('dejavusans', 'B', 12);
        $pdf->Cell(0, 8, '4. Teslim Süresi:', 0, 1);
        $pdf->SetFont('dejavusans', '', 11);
        $pdf->Cell(0, 6, '   • Maksimum 3 ay', 0, 1);
        
        $pdf->Ln(5);
        $pdf->SetFont('dejavusans', 'B', 12);
        $pdf->Cell(0, 8, '5. Bütçe:', 0, 1);
        $pdf->SetFont('dejavusans', '', 11);
        $pdf->Cell(0, 6, '   • 50.000 - 100.000 TL arası', 0, 1);
        
        $pdf->Ln(10);
        $pdf->SetFont('dejavusans', 'B', 12);
        $pdf->Cell(0, 8, 'Teklif Son Tarihi: 15 Aralık 2025', 0, 1);
        
        return response($pdf->Output('ornek-ihale.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="ornek-ihale.pdf"');
    }
    
    abort(404);
})->name('sample.download');
