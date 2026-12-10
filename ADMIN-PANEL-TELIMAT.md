# ELLA — Admin panel təlimatı

## Hostinqə yükləmə
1. Bu qovluqdakı **bütün** faylları hostinqin əsas qovluğuna (adətən `public_html`) yükləyin.
2. Hostinqdə **PHP 7.4 və ya daha yeni** versiya seçilməlidir (cPanel → "Select PHP Version").
3. `data` və `uploads` qovluqlarına yazma icazəsi olmalıdır (adətən 755 kifayətdir).

## İlk giriş
1. Brauzerdə `saytınız.az/admin` açın.
2. İlk dəfə açılanda "Admin hesabını yaradın" səhifəsi çıxır — istifadəçi adı və şifrə yazın.
3. Bundan sonra həmin ad və şifrə ilə daxil olursunuz. Şifrəni "Hesab və şifrə" bölməsindən dəyişə bilərsiniz.

> Saytı yüklədikdən dərhal sonra hesabı yaradın — hesab yaranana qədər bu səhifəni hər kəs aça bilər.

## Şifrəni unutsanız
Hostinqin fayl menecerində `data/admin.json.php` faylını silin. `saytınız.az/admin` yenidən "İlk quraşdırma" səhifəsini açacaq və yeni hesab yarada biləcəksiniz. Saytın məlumatlarına toxunulmur.

## Ehtiyat nüsxə (backup)
Saytın bütün məlumatı iki qovluqdadır:
- `data/` — kurslar, məzunlar, sertifikatlar, müraciətlər, parametrlər
- `uploads/` — admin paneldən yüklənmiş şəkil və videolar

Bu iki qovluğu vaxtaşırı kompüterinizə yükləyin.

## Təhlükəsizlik
- 5 dəfə səhv şifrə yazılanda giriş 15 dəqiqəlik bağlanır.
- 4 saat fəaliyyət olmayanda sistemdən avtomatik çıxılır.
- Şifrə dəyişəndə digər cihazlardakı girişlər bağlanır.

## Fayl ölçüsü limiti
Şəkil və video yükləmə limiti hostinqin PHP parametrlərindən asılıdır. `.htaccess` və `.user.ini` faylları onu 64 MB-a qaldırmağa çalışır. Hostinq buna icazə verməsə, admin panel faktiki limiti video sahəsinin altında göstərir. Böyük videolar üçün YouTube linki istifadə edin.
