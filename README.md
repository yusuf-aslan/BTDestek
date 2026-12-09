# 🏥 Hastane BT Destek Sistemi (Hospital IT Support)

Modern, hızlı ve kullanıcı dostu bir hastane Bilgi İşlem (BT) talep yönetim, envanter takip ve raporlama platformu.

Bu proje, hastane personelinin BT birimine sorunlarını en hızlı şekilde iletmesini sağlamak, BT teknisyenlerinin iş yükünü organize etmek ve kurum envanterini (bilgisayar, yazıcı vb.) dijital ortamda yönetmek amacıyla **Laravel 12** ve **Filament** kullanılarak geliştirilmiştir.

![Yönetim Paneli](gorsel.jpg)

![Personel Arayüzü](ongorsel.jpg)

---

## 🚀 Öne Çıkan Özellikler

### 1. 🖱️ Personel Arayüzü (Public Portal)
Kullanıcı girişi gerektirmeyen, herkesin erişebileceği hızlı işlem merkezi.
*   **Hızlı Talep Oluşturma:** Ad, Bölüm, Kategori ve Açıklama ile saniyeler içinde arıza bildirimi.

*   **Talep Sorgulama:** Takip numarası (Örn: `#BT-2026-X8Y2`) ile anlık durum sorgulama (Bekliyor, İşlemde, Çözüldü).
*   **Duyuru Sistemi:** Kritik sistem kesintileri veya bilgilendirmeler için pop-up ve banner duyurular.
*   **Bilgi Bankası (KB):** Sık yaşanan sorunlar için resimli çözüm rehberleri (Self-Service).
*   **Dosya Yükleme:** Arıza ile ilgili ekran görüntüsü veya hata loglarını güvenli şekilde ekleme.

### 2. 🛠️ Yönetim Paneli (Admin & Teknisyen)
BT personelinin tüm süreci yönettiği güvenli alan.
*   **Dashboard & İstatistikler:** Anlık bekleyen talep sayıları, günlük yoğunluk grafikleri.
*   **Gelişmiş Raporlama:** 
    *   Hangi departmandan daha çok arıza geliyor? (Isı Haritası)
    *   En çok hangi kategori (Yazıcı, Ağ, HBYS) sorun çıkarıyor?
    *   Son 30 günlük talep trend analizi.
    *   Tüm raporları **Excel** formatında dışa aktarma.
*   **İş Emri Çıktısı (Yazdırılabilir Form):** Tamamlanan işler için üzerinde teknisyen ve personel imza alanları bulunan, kurumsal **PDF formatında İş Emri** oluşturma.
*   **Rol ve Yetki Yönetimi:** Admin ve Teknisyen ayrımı. Kategori bazlı yetkilendirme (Örn: Yazılım ekibi sadece Yazılım taleplerini görsün).

### 3. 📦 Envanter Yönetimi (ITAM)
Kurumdaki donanımların yaşam döngüsü takibi.
*   **Envanter Takibi:** Bilgisayar, Yazıcı, Monitör vb. cihazların kaydı.
*   **Detaylı Özellikler:** RAM, Disk, Model gibi teknik özelliklerin (JSON tabanlı esnek yapı) tutulması.
*   **Zimmet Takibi:** Cihazın hangi personelde veya hangi odada olduğunun takibi.
*   **Arıza Geçmişi:** Bir cihazın (Envanterin) detayına girildiğinde, o cihaza ait geçmişte açılmış tüm arıza kayıtlarının listelenmesi.
*   **Excel Import:** Mevcut envanter listelerinin toplu olarak içeri aktarılması.

### 4. 🔔 Bildirim ve Ayarlar
*   **E-Posta Bildirimleri:** Talep oluşturulduğunda, durumu değiştiğinde veya çözüldüğünde otomatik E-Posta gönderimi.
*   **SMTP Ayarları:** Kod dosyasına dokunmadan, yönetim panelinden SMTP sunucu bilgilerini (Host, Port, User, Pass) güncelleyebilme.
*   **Mesai Yönetimi:** Mesai saatleri dışında veya hafta sonlarında talep açılmasını engelleme opsiyonu.
*   **Site Ayarları:** Logo, Başlık, Favicon ve Önemli Hatırlatmalar metinlerinin panelden yönetimi.

---

## 🛠️ Teknik Altyapı (Tech Stack)

*   **Backend:** Laravel 12 (PHP 8.2+)
*   **Admin Panel:** FilamentPHP (TALL Stack)
*   **Frontend:** Blade, Livewire 3, Alpine.js, Tailwind CSS
*   **Veritabanı:** MySQL / MariaDB (SQLite destekli)
*   **Kuyruk Sistemi:** Database Queue (Asenkron işlemler ve Mail gönderimi için)
*   **PDF Motoru:** CSS tabanlı print view (Native tarayıcı desteği ile)

---

## ⚙️ Kurulum (Installation)

Projeyi yerel ortamınızda çalıştırmak için aşağıdaki adımları izleyin:

1.  **Depoyu Klonlayın:**
    ```bash
    git clone https://github.com/yusuf-aslan/BTDestek.git
    cd BTDestek
    ```

2.  **Bağımlılıkları Yükleyin:**
    ```bash
    composer install
    npm install
    ```

3.  **Çevre Ayarlarını Yapılandırın:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *.env dosyasındaki veritabanı ayarlarını yapmayı unutmayın.*

4.  **Veritabanını Hazırlayın:**
    ```bash
    php artisan migrate:fresh --seed
    ```
    *(Bu komut veritabanını oluşturur ve varsayılan Admin kullanıcısını ekler)*

5.  **Depolama Bağlantısını Kurun:**
    ```bash
    php artisan storage:link
    ```

6.  **Uygulamayı Başlatın:**
    ```bash
    npm run build
    php artisan serve
    ```

7.  **Giriş Bilgileri:**
    *   **Admin Paneli:** `/admin`
    *   **E-Posta:** `admin@btdestek.com`
    *   **Şifre:** `password`

---
## 🔄 Geliştirme Süreci (Changelog)

*   **v1.38 - Kurum Rengi:** Destek sitesindeki tüm mavi tonlar kurum logosunun rengine (#00637D) çevrildi. Tailwind'in blue paleti app.css'te bu renkten türetilen tonlarla yeniden tanımlandı; yönetim paneli (amber) etkilenmez.

*   **v1.37 - Belirgin IP Adresi:** Alt şeritteki cihaz IP adresi mavi zeminli büyük kutuya alındı (telefonda sorulduğunda kolay okunsun). Mobilde yer açmak için Kurulum butonu gizlenir, Uzak Destek (indir) butonu kalır.

*   **v1.36 - Tüm Sayfalarda Alt Şerit:** Uzak Destek / IP alt şeridi artık her ekran boyutunda ve tüm sayfalarda (eğitim videoları, bilgi bankası dahil) aynı. Sağ alttaki kayan kartlar ve diğer sayfalardaki açılır yuvarlak buton kaldırıldı.

*   **v1.35 - Uzak Destek / IP Şeridi:**
    *   **Dar Ekranlar:** Sağ alttaki Uzak Destek ve IP kartları 1880 pikselden dar ekranlarda içeriğin üstüne biniyordu. Bu ekranlarda kartlar sayfanın altında ince bir şeride dönüştü (solda TightVNC İndir/Kurulum, sağda cihaz IP adresi). Şerit kaydırırken ekranın altında sabit kalır, sayfa sonunda footer'ın üstünde durur ve onu kapatmaz. Geniş ekranlarda kartlar eskisi gibi sağ altta durur.
    *   **Bildirimler:** Talep güncelleme bildirimleri şeridin üstünde açılır.

*   **v1.34 - Mükerrer Talep Engeli:**
    *   **Sunucu Kontrolü:** Aynı dahili numara ya da bilgisayardan, son 30 dakika içinde, aynı kategori, konu ve açıklamayla gelen ve henüz kapanmamış talep yeniden açılmaz; kullanıcıya mevcut talep numarası "Bu talebiniz zaten alınmıştı" mesajıyla gösterilir. Boşluk ve büyük/küçük harf farkı dikkate alınmaz.
    *   **Eşzamanlı Gönderim:** Butona arka arkaya basılınca gelen istekler kilitle sırayla işlenir, böylece aynı anda gelen kopyalar da yakalanır.
    *   **Form:** "Talebi Gönder" butonu ilk tıklamada kilitlenir ve "Gönderiliyor…" yazar.

*   **v1.33 - Kişisel İş Listesi ve Hatırlatmalar:**
    *   **İş Listem:** Her kullanıcının yalnızca kendisinin gördüğü iş listesi (yönetici de başkasının listesini göremez). İşe başlık, ayrıntılı açıklama (zengin metin), alt adımlar, son tarih, öncelik, durum ve ilgili talep eklenebilir. Sekmeler: Yapılacaklar, Gecikenler, Bugün, Bu Hafta, Tamamlananlar.
    *   **Hatırlatmalar:** Son tarihten seçilen süre önce (bitiş anında, 15 dk, 1 saat, 3 saat, 1 gün, 3 gün, 1 hafta) ve süre geçince sağ üstteki bildirim ziline uyarı düşer. Günün ilk girişinde "bugün biten / geciken işler" özeti gelir. Panel açıkken 30 saniyelik kontrolle çalışır; ek kurulum gerekmez.
    *   **Fotoğraflar:** İşe birden fazla fotoğraf eklenebilir; ekran görüntüsü formun herhangi bir yerinde Ctrl+V ile yapıştırılabilir (en fazla 10, her biri 10 MB; büyükler 1920 piksele küçültülür). Fotoğraflar herkese açık klasörde değil özel diskte tutulur, yalnızca sahibine süreli imzalı adresle gösterilir. Fotoğraf kaldırılınca ya da iş silinince dosyası da silinir; tekrarlanan işin sonraki kopyasına taşınmaz.
    *   **Tekrarlanan İşler:** Her gün, hafta içi, her hafta, her ay. Tamamlanınca bir sonraki tarih için alt adımları sıfırlanmış yeni iş oluşur.
    *   **Hızlı Kullanım:** Anasayfada "İş Listem" kutusu (hızlı ekleme, tek tıkla tamamlama), menüde geciken/bugünkü iş rozeti, listede 1 saat / yarın / 1 hafta erteleme, talep ekranında "İş Listeme Ekle" butonu.
    *   **Düzeltme:** Talep atama bildirimleri kuyruğa yazıldığı ve sunucuda kuyruk işçisi olmadığı için hiç ulaşmıyordu; artık doğrudan bildirim ziline düşer.

*   **v1.32 - Talep Alma Saatleri İfadesi:**
    *   **Metin Düzeltmesi:** Talep alımı mesai bitişinden önce kapatılabildiği için destek sayfasındaki "Mesai Saatleri Dışındayız" uyarısı "Talep Alma Saatleri Dışındayız", saat etiketi de "Talep Alma Saatleri" oldu. Ayarlardaki alanlar da "Talep Alma Başlangıcı / Bitişi" olarak adlandırıldı.

*   **v1.31 - Logo Açık/Koyu Tema Uyumu:**
    *   **Otomatik Logo Renkleri:** Logo koyu yazılı da beyaz yazılı da yüklense yazı kısmı ayırt edilir; açık temada koyu, koyu temada beyaz gösterilir. İkon ve renkli kısımlar değişmez. Hem yönetim panelinde hem personel sayfalarının başlığında geçerlidir.

*   **v1.30 - Üst Çubuk Düzenlemesi:**
    *   **Kurum Logosu:** Ayarlardaki site logosu panelin sol üstünde görünür. Koyu temada logodaki koyu yazı otomatik olarak beyaza çevrilmiş kopyasıyla gösterilir (ikon renkleri korunur).
    *   **Ana Sayfa Bağlantısı:** Ayarlar menüsünden kaldırılıp arama kutusunun yanına taşındı.
    *   **Gelişmiş Arama:** Arama kutusu Ctrl+K ile açılır. Talepler takip numarası, konu, talep eden, telefon ve bölümle; envanter ad, demirbaş no, seri no ve modelle aranır. Sonuçlarda durum, kategori, talep eden ve bölüm görünür.

*   **v1.29 - Çözüm Oranı Düzeltmesi:**
    *   **Çözüm Oranı:** Son 7 günde gelen taleplerden kaçının çözüldüğünü gösterir. Daha önce açılıp bu dönemde kapanan talepler oranı %100'ün üzerine çıkarıyordu.
    *   **Trend Grafiği:** Çözülen sayısı gelen sayısını geçtiğinde çubuklar artık grafik alanından taşmaz.

*   **v1.28 - Panelde Otomatik Yenileme:**
    *   **Canlı Panel:** Anasayfadaki kartlar, Bekleyen Talepler listesi, acil uyarısı ve trend 30 saniyede bir sayfa yenilenmeden güncellenir. Teknisyen performans tablosunda seçili dönem ve sıralama korunur.

*   **v1.27 - Talep Güncelleme Bildirimleri:**
    *   **Anlık Bildirim:** Destek sayfaları açıkken 30 saniyede bir talepler kontrol edilir. Durum değişince ya da çözüm notu yazılınca sol altta numara, konu, yeni durum, notun başı ve "Görüntüle" butonuyla bildirim çıkar; sekme başlığında da görünür. Bildirim kapatılana kadar sayfalar arasında kalır.
    *   **Takip Edilen Talepler:** Bu bilgisayardan açılan talepler ile bu tarayıcıda oluşturulan veya numarasıyla sorgulanan talepler takip edilir (en fazla 30). Son görülen durum tarayıcıda saklandığı için sayfa kapalıyken olan değişiklik de bir sonraki açılışta bildirilir.
    *   **Canlı Güncelleme:** "Son 24 Saatteki Talepleriniz" kutusundaki durum ve açık talep sorgulama penceresindeki durum ile çözüm notu sayfa yenilenmeden güncellenir.

*   **v1.26 - Panelde Kategori Dökümü:**
    *   **İstatistik Kartları:** Toplam, Bekleyen, Bugün Gelen, Çözülen ve Acil kartlarında kategoriler sayılarıyla listelenir. En kalabalık 4 kategori gösterilir, kalanı "Diğer" altında toplanır. Kart ve kategori satırlarına tıklanınca talep listesi ilgili sekme ve filtreyle açılır.
    *   **Bekleyen Talepler:** Her satırda kategori, bölüm, geçen süre ve atanan kişi görünür. Acil ve yüksek öncelikli talepler listenin başına gelir. Başlıktaki sayı toplam bekleyen sayısını gösterir; liste 8 talepten uzunsa "Tüm bekleyen talepleri gör" bağlantısı çıkar.
    *   **Düzeltme:** Acil uyarısındaki "Görüntüle" bağlantısı artık yalnızca bekleyen acil talepleri açar.

*   **v1.25 - Resmi Tatil ve Bayram Günleri:**
    *   **Resmi Tatiller:** 1 Ocak, 23 Nisan, 1 Mayıs, 19 Mayıs, 15 Temmuz, 30 Ağustos ve 29 Ekim her yıl otomatik tatil sayılır; 28 Ekim yarım gündür (13:00). "Ayarlar / Mesai & Kurallar" sekmesindeki "Resmi Tatilleri Uygula" seçeneğiyle kapatılabilir.
    *   **Tatil Günleri Ekranı:** "Ayarlar / Tatil Günleri" ekranından dini bayramlar, arifeler ve idari izinler başlangıç-bitiş tarihiyle girilir. Yarım gün seçilirse kapanış saatine kadar talep alınır. İsteğe bağlı özel mesaj yazılabilir. Aynı güne girilen kayıt resmi tatilin önüne geçer.
    *   **Destek Sayfası:** Tatil günü, hafta sonu ve mesai dışında talep formu kapanır. "Tatil Günlerinde Talep Kabul Et" açılırsa tatil kuralları uygulanmaz. Mesai, hafta sonu ve tatil kontrolü tek yerde (`App\Support\TicketIntake`) toplandı; uyarı ile talep kaydı aynı kuralı kullanır. Form kapalıyken "Mesai Saatleri Dışındayız" uyarısı ve mesai saatleri (ör. "Hafta içi 08:00 - 16:30") gösterilir; yarım günlerde kapanışa kadar "Bugün mesai bitiş saati: 13:00" bilgisi çıkar.

*   **v1.24 - Video Konusu Önerileri:**
    *   **Öneri Formu:** Eğitim videoları sayfasının altındaki "Aradığınız videoyu bulamadınız mı?" kutusundan kullanıcılar video konusu önerir (konu, modül, isteğe bağlı açıklama, birim, ad soyad). Arama sonuçsuz kalırsa form açık gelir ve aranan kelime konuya yazılır. Aynı IP'den saatte en fazla 5 öneri alınır; görünmez bir alan bot gönderimlerini eler.
    *   **Tekrarlanan Öneriler:** Aynı modülde açık durumdaki bir öneriyle aynı konu (büyük/küçük harf ve noktalama farkı gözetilmeden) gelirse yeni kayıt açılmaz, "İsteyen" sayısı artar.
    *   **Video Önerileri Ekranı:** "Bilgi ve Eğitim / Video Önerileri" menüsünde öneriler en çok istenene göre listelenir; Bekliyor, Hazırlanıyor, Yayınlandı ve Reddedildi durumları ve hazırlanan videoya bağlantı verilebilir. Benzer öneriler toplu "Birleştir" işlemiyle tek kayıtta toplanır. Bekleyen öneri sayısı menüde rozetle görünür. Özellik "Ayarlar / Eğitim Videoları" sekmesinden kapatılabilir.
    *   **Bilgi ve Eğitim Menüsü:** Admin panelinde Bilgi Bankası, Eğitim Videoları, Video Modülleri ve Video Önerileri "Talep Yönetimi" altından çıkarılıp ayrı "Bilgi ve Eğitim" menüsünde toplandı.

*   **v1.23 - Uzak Destek ve IP Kartları Simgeye Küçülür:**
    *   **Daha Az Yer Kaplama:** Sağ alttaki Uzak Destek ve Cihaz IP kartları ana sayfa dışındaki sayfalarda (Eğitim Videoları, Bilgi Bankası, Durum Sorgula) yuvarlak bir simgeye küçülür; simgeye tıklayınca açılır, dışarı tıklayınca veya Esc ile kapanır. Ana sayfada kartlar eskisi gibi açık görünür.
    *   **Video Açıklama Editörü:** Eğitim videosu açıklaması zengin metin editörüyle yazılır (kalın, italik, bağlantı, başlık, liste, alıntı). İçerik gösterilmeden önce güvenlik için temizlenir; eski düz metin açıklamalar aynen görünmeye devam eder.
    *   **Video Sıralama:** Eğitim videoları sayfasında videolar Önerilen, En Yeni, En Çok İzlenen ve A-Z olarak sıralanabilir; seçim modül ve arama değişince korunur. Liste kartlarında yalnızca başlık gösterilir, açıklama izleme sayfasında kalır. Admin video listesinde son eklenen video en üstte gelir.

*   **v1.22 - Eğitim Videoları ve Sistem Bilgileri:**
    *   **Eğitim Videoları:** Ekran kullanımını anlatan videolar "Bilgi ve Eğitim / Eğitim Videoları" menüsünden eklenir. Video dosya olarak yüklenebilir (MP4/WebM, isteğe bağlı .vtt altyazı ve kapak görseli) veya YouTube/Vimeo/doğrudan video bağlantısı olarak verilebilir. Videolar modül, sıra ve yayın durumuyla yönetilir.
    *   **Video Modülleri:** "Bilgi ve Eğitim / Video Modülleri" ekranından modüller (ör. Stok, Personel, Kan Bankası) renk, açıklama ve sırayla tanımlanır; liste sürüklenerek sıralanır. Her video bir modüle bağlanır, video formundan da yeni modül eklenebilir. Destek sayfasında solda renkli modül listesi ve video sayıları yer alır; modül seçilince yalnızca o modülün videoları listelenir (`/egitim-videolari?modul=slug`). Pasif modüller ve videoları kullanıcılara gösterilmez; modül silinirse videoları silinmez.
    *   **Görünürlük:** Her video "Herkes" veya "Yalnızca personel" olarak işaretlenir. Personel videoları yalnızca giriş yapmış kullanıcılara görünür. Yüklenen dosyalar dışarıya kapalı diskte saklanır ve yetki kontrolüyle, ileri/geri sarılabilir şekilde sunulur.
    *   **Destek Sayfası Menüsü:** Ayarlar / Eğitim Videoları sekmesinden sayfa açılıp kapatılır; menü başlığı, menüdeki sırası, sayfa açıklaması ve en büyük video boyutu buradan yönetilir. Kapalıyken yetkili kullanıcılar sayfayı önizleyebilir.
    *   **Yetki:** Admin olmayan kullanıcılara "Eğitim Videoları" modül yetkisi verilebilir.
    *   **Sistem Bilgileri:** Ayarlar / Sistem Bilgileri sayfası uygulama, sunucu, PHP, veritabanı ve depolama durumunu gösterir; GitHub bağlantısı (şifreli erişim anahtarı) ile sunucudaki sürümü GitHub'daki dalla karşılaştırır.
    *   **Dağıtım Notu:** Yeni migrasyonlar var. Video yükleme sınırları için `docker/php/uploads.ini` (512 MB) eklendi ve `docker-compose.yml` ile `docker/nginx/default.conf` güncellendi; kod çekildikten sonra `docker-compose up -d` ile konteynerler yeniden oluşturulmalı (image build gerekmez), ardından `php artisan migrate --force` ve `php artisan optimize` çalıştırılmalıdır.

*   **v1.21 - Eş Zamanlı Talep Düzenleme Kilidi:**
    *   **Eş Zamanlı Düzenleme Koruması:** Talebi ilk açan kullanıcı geçici düzenleme kilidini alır. Adminler dahil diğer kullanıcılar, talebi kimin açık tuttuğunu belirten bir uyarı görür. Aynı hesabın farklı sekmeleri de ayrı değerlendirilir.
    *   **Talebi Bırak:** Onay sonrasında kaydedilmemiş değişiklikler bırakılır ve başka kullanıcı talebi açabilir.
    *   **Otomatik Kilit Süresi:** Kilit açık ekranda 30 saniyede bir yenilenir. Sayfadan ayrılırken bırakılır; bağlantı kopması durumunda son yenilemeden yaklaşık 2 dakika sonra sona erer.
    *   **Kayıt ve Atama Koruması:** Düzenleme, silme ve listedeki atama işlemleri kilidi kontrol eder. Kilidi sona ermiş eski sekmelerin kayıt yapması engellenir.
    *   **Mevcut İş Akışı:** Talebi görüntülemek veya bırakmak, atanan teknisyeni ve talep durumunu değiştirmez.

*   **v1.20 - Uzak Destek ve Yeni Talep Durumu:**
    *   **Uzak Destek Kartı:** Kullanıcı portalında, sabit cihaz IP kartının üzerine TightVNC uzak destek kartı eklendi. Kart açık ve koyu temayla uyumlu, mobil ekranlarda taşmayacak ve daha az alan kaplayacak şekilde tasarlandı.
    *   **Yönetilebilir Bağlantılar:** TightVNC indirme bağlantısı, Bilgi Bankası kurulum rehberi bağlantısı ve kart açıklaması Ayarlar / Uzak Destek sekmesinden değiştirilebilir hale getirildi. Boş bırakılan bağlantının butonu kullanıcıya gösterilmez.
    *   **Kompakt Eylemler:** Uzak destek kartındaki “İndir” ve “Kurulum” butonları daha küçük ikon, yazı ve boşluklarla sadeleştirildi.
    *   **İşlem Yapıldı Durumu:** Taleplere “İşlem Yapıldı” durumu eklendi. Bu durum admin tablolarında, kullanıcı sorgulamasında ve yazdırma ekranında mor renkle ayırt edilir; “Çözüldü” gibi talebi kapatır, Bekleyenler listesinden çıkarıp Çözülenler sekmesine taşır ve çözüm istatistiklerine dahil edilir.
    *   **Dağıtım Notu:** Yeni paket veya Docker image değişikliği yoktur. Üç veritabanı migrasyonu bulunduğu için kod çekildikten sonra `php artisan migrate --force` çalıştırılmalıdır.

*   **v1.19 - Rich Editor ve Çözüm Görselleri:**
    *   **Teknisyen Rich Editor:** Dahili notlar hariç teknik açıklama alanları Filament Rich Editor ile yenilendi. Çözüm notuna biçimlendirilmiş metin ve görsel eklenebilir.
    *   **Kullanıcıya Görsel Çözüm:** Teknisyenin çözüm notuna eklediği görseller, talep durum sorgulama sonucunda kullanıcıya gösterilir. Görsele tıklanınca yeni sekme açılmadan lightbox içinde büyütülür.
    *   **Geniş Sorgulama Ekranı:** Talep sorgulama penceresi görsel ve uzun çözüm notlarını rahat görüntülemek için genişletildi.
    *   **Talep Düzenleme İyileştirmeleri:** Uzun başlıklar kısaltıldı, açılış tarihi Talep Bilgileri kartına eklendi ve tekniker işlemleri üç sütunlu hale getirildi.
    *   **Ek Galerisi ve Sesle Yazı:** Eklerdeki görsellerin lightbox görünümü düzeltildi; mikrofonla yazma kontrolleri Rich Editor ile uyumlu hale getirildi.
    *   **Hızlı Dağıtım:** Bu sürümde yeni paket veya veritabanı migrasyonu yoktur; Docker image build gerektirmeden uygulanabilir.

*   **v1.18 - Yönetim Paneli Bakım ve Sesli Notlar:**
    *   **Güvenli Önbellek Temizleme:** Herkese açık `/clear-cache` adresi kaldırıldı. Önbellek temizleme işlemi, yalnızca yöneticilerin erişebildiği Ayarlar / Bakım sekmesine taşındı.
    *   **Mikrofonla Çözüm Notu:** Talep düzenleme ekranındaki “Çözüm Notu / Açıklama” alanına Türkçe ses tanıma ile metin ekleme ve kaydı istenildiğinde durdurma kontrolleri eklendi.
    *   **Ayarlar Sayfası Akışı:** “Ayarları Kaydet” eylemi, standart Filament sayfalarındaki gibi üst başlığın sağına taşındı.
    *   **Kompakt Admin Markası:** Yönetim paneli üst çubuğunda uzun site adı yerine favicon/amblem, kısa “BT Destek” adı ve tam kurum adı için ipucu kullanılmaya başlandı. Public portalın logo düzeni korunmuştur.

*   **v1.17 - Talep Başarı Ekranı, Görünürlük Kontrolleri ve Akış İyileştirmesi:**
    *   **Talep Başarı Ekranı:** Kullanıcı yeni bir destek talebi oluşturduktan sonra, kafa karışıklığını önlemek adına form tamamen gizlenir. Sadece üretilen talep bilgilerini (Talep no, kopyalama ve yazdırma seçenekleri) içeren başarı ekranı gösterilir.
    *   **Yeni Talep Ekle Butonu:** Başarı ekranının altına yerleştirilen buton ile kullanıcı tek tıkla sayfayı sıfırlayarak yeni bir talep formuna geri dönebilir.
    *   **Admin Panel E-posta Gizleme:** SMTP ayarları pasif durumdaysa, admin panel "Talep Düzenleme" (Edit) ekranındaki e-posta alanı da otomatik gizlenecek şekilde uyarlandı.
    *   **Arızalı PC IP Alanı Toggle Ayarı:** Talep formundaki "Arızalı PC IP" alanını Genel Ayarlar / Görünüm sekmesinden tamamen açıp kapatabilme özelliği eklendi. Pasifleştirildiğinde hem kullanıcı formundan hem de admin paneli talep detayından gizlenir.
    *   **Teknisyen Çözüm Kontrolü:** Çözüm notu doldurulup durumun "çözüldü" seçilmediği durumlarda sistemin orijinal onay modalı (popup) tetiklenerek durumun otomatik "çözüldü" olarak işaretlenip kaydedilmesi sağlandı.
    *   **Turuncu Buton Renk Dengesi:** Turuncu/Amber butonlardaki beyaz yazı rengi özelleştirmesi, açık modda varsayılan görünümü bozmamak için sadece karanlık modda (dark mode) aktif olacak şekilde sınırlandırıldı.
    *   **Faaliyet Yetkilendirmesi & Salt Okunur Sayfa:** Faaliyet kayıtlarının sadece o faaliyeti açan/oluşturan kişi tarafından silinebilmesini ve düzenlenebilmesini sağlayan `ActivityPolicy` entegre edildi. Başkasının faaliyetine tıklandığında düzenleme yerine salt-okunur (View) ekran açılır.
    *   **Faaliyet Sayfa Başlığı Kısaltma:** Faaliyet detay sayfasında ve ekmek kırıntısında (breadcrumbs) açıklama yerine `Faaliyet Türü (Tarih)` yapısı kullanılarak başlık uzunluğu kısaltıldı.
    *   **Talepleri Aktarma Komutu:** İhtiyaç fazlası veya mükerrer personellerin tüm taleplerini ve faaliyetlerini başka bir personele güvenle aktarıp eski kullanıcıyı silebilen `tickets:transfer` Artisan komutu geliştirildi.
    *   **Raporlardan Taleplere Doğrudan Erişim:** Teknisyen Raporları sayfasında listelenen kapatılan taleplerin "Takip No" alanlarına tıklanabilir link özelliği eklendi; talepler yeni sekmede açılarak doğrudan düzenleme ekranına yönlendirilir.
    *   **Admin Panel Dashboard Yenileme:** Admin anasayfası (Panel) tamamen yeniden tasarlandı:
        *   5 adet renkli gradyan istatistik kartı (Toplam Talep, Bekleyen, Bugün Gelen, Çözülen, Acil & Bekleyen).
        *   Bekleyen acil talep varsa kırmızı uyarı bandı; tıklanınca filtreli talep listesine gider.
        *   Aktif duyurular varsa renkli badge'lerle panelin üstünde gösterilir.
        *   Bekleyen talepler listesi: tıklanabilir takip no, önceliğe göre renkli nokta ve badge, bölüm bilgisi.
        *   Son 7 günlük talep trendi: gelen (mor) ve çözülen (yeşil) barlar yan yana; haftalık özet ve çözüm oranı.
        *   Teknisyen performans tablosu: avatar, aktif iş / bugün çözülen / toplam çözülen, doluluk progress bar (sadece adminlere).
        *   Dashboard tam sayfa genişliğine (`screen-2xl`) taşındı.
    *   **Sistem Sürümü:** Footer alanındaki sürüm numarası v1.17'ye güncellendi.

*   **v1.16 - Gelişmiş Raporlama, Faaliyet Yetkilendirme & Performans:**
    *   **Hızlı Faaliyet Modalı UI Düzeltmesi:** Modal içindeki alanlar arası boşluklar, textarea genişliği ve buton hizalaması düzeltildi. Tüm stiller Filament admin panel CSS uyumsuzluğunu aşmak için inline CSS'e dönüştürüldü.
    *   **Faaliyet Yetkilendirmesi:** `accessible_modules` listesine `Faaliyetlerim` seçeneği eklendi; admin olmayan teknisyenlere de bu modül yetkisi verilebilir hale getirildi.
    *   **Teknisyen Bazlı Gelişmiş Rapor Sayfası:** Raporlar sayfası tamamen yeniden tasarlandı. Teknisyen + tarih aralığı filtresi, 5 özet kart (Çözülen Talep, Atanan Talep, Ort. Çözüm Süresi, Faaliyet Sayısı, Toplam Faaliyet Süresi), iki sekme (Kapatılan Talepler + Faaliyetler) ve Excel export (iki ayrı sheet) eklendi.
    *   **Raporlar Karanlık Tema Desteği:** `<style>` bloğu + `.dark` CSS selector yöntemi ile her iki tema için tam uyum sağlandı.
    *   **Veritabanı Performans İndexleri:** `tickets` tablosuna 7 index, `activities` tablosuna 3 index eklenerek sorgu performansı önemli ölçüde artırıldı.
    *   **Ses Dosyası Yerelleştirildi:** TicketWatcher bildirimi için dış CDN yerine `public/sounds/notification.mp3` kullanılmaya başlandı.
    *   **Polling Optimizasyonu:** TicketWatcher kontrol aralığı 20sn → 30sn olarak güncellendi, sunucu yükü %33 azaltıldı.
    *   **Sistem Sürümü:** Footer alanındaki sürüm numarası v1.16'ya güncellendi.

*   **v1.15 - Faaliyet Yönetimi (IT Activity Log) Sistemi:**
    *   **Hızlı Faaliyet Ekleme Modalı:** BT personelinin bilet dışındaki plansız faaliyetlerini (saha çalışmaları, telefon destekleri, toplantılar) kolayca kaydedebilmesi için arayüzde üst bar (Header) kısmına "Hızlı Faaliyet Ekle" modalı entegre edildi.
    *   **Faaliyet Raporlama & Filtreleme:** Teknisyenlerin kendi faaliyetlerini takip edebileceği, yöneticilerin ise tüm faaliyetleri görüp tarih/teknisyen bazlı filtreleyebileceği ve Excel olarak dışa aktarabileceği "Faaliyetlerim" menüsü (Resource) oluşturuldu.
    *   **Sistem Sürümü:** Footer alanındaki sürüm numarası v1.15'e güncellendi.

*   **v1.14 - IP Tabanlı Talep Geçmişi ve Global Genişlik:**
    *   **IP Tabanlı Son 24 Saat Talep Geçmişi:** Kullanıcıların talep numaralarını unutma ihtimaline karşı sorgulama alanının üstünde, son 24 saat içinde o IP'den açılan biletleri listeleyen dinamik ve tek tıkla sorgulama sağlayan alan eklendi.
    *   **Global Genişlik & UI İyileştirmeleri:** Yönetim paneli genelinde varsayılan sayfa genişliği `screen-2xl` yapıldı. Talepler tablosunda satır eylemleri "İşlemler" dropdown butonu altında toplandı, Takip No sütunu varsayılan olarak gizlendi.
    *   **Sistem Sürümü:** Footer alanındaki sürüm numarası v1.14'e güncellendi.

*   **v1.13 - Akıllı Bildirimler, QR Kod ve UI Özelleştirme:**
    *   **Envanter QR Kod:** Tüm cihazlar için 80x50mm boyutlarında, detay sayfasına yönlendiren QR barkod yazdırma özelliği eklendi.
    *   **Dinamik Menü Yerleşimi:** Admin paneli için Yatay (Modern) ve Dikey (Klasik) menü seçenekleri getirildi.
    *   **Akıllı Bildirim Sistemi:** Yeni talep geldiğinde çalan "Sesli Uyarı" ve Talep Listesi'ndeyken otomatik sayfa yenileme (Auto-Refresh) özelliği eklendi.
    *   **Bilgi Bankası Etiketleri:** Makaleler için etiket (Tag) sistemi ve etiket bazlı arama/filtreleme özelliği eklendi.
    *   **Gelişmiş Formlar:** IP adresi kopyalama butonları, isteğe bağlı bölüm alanı ve daha geniş makale editörü ile kullanım kolaylığı sağlandı.
    *   **Menü Gruplandırma:** Admin paneli hiyerarşisi yeniden düzenlenerek sadeleştirildi.

*   **v1.12 - Kullanıcı Deneyimi ve Görünürlük Odaklı Güncellemeler:**
    *   **Geliştirilmiş Form Gönderim Butonu:** Talep gönder butonu, dikkat çekici Yeşil (Emerald) renge dönüştürüldü, boyutu büyütüldü ve üzerine hafif bir nabız (pulse) animasyonu eklendi. Ayrıca üzerine açıkça "(BURAYA TIKLAYIN)" ibaresi eklenerek fark edilebilirliği artırıldı.
    *   **Talep No Kopyalama:** Talep başarıyla oluşturulduktan sonra ekrana gelen takip numarasını tek tıkla panoya kopyalayan "Talep No Kopyala" butonu eklendi.
    *   **Kategori Bazlı Yetki Kısıtlaması (Admin Dahil):** Admin kullanıcıları dahi olsalar, eğer bir kategoriye atanmışlarsa sadece o kategorinin taleplerini görecek şekilde kısıtlandılar. Bu kısıtlama Dashboard (Bekleyen Talepler) ve yan menüdeki sayaçlara (badge) da yansıtıldı.
    *   **Akıllı Bekleme Süresi:** Taleplerin bekleme süresi artık 'çözüldü' veya 'iptal' durumuna geçtiğinde duruyor. Hesaplama `now()` yerine çözüm tarihini baz alacak şekilde düzeltildi.
    *   **Gelişmiş Form Alanları:** Admin panelindeki "Açıklama" ve "Çözüm Notu" alanları 10 satır yüksekliğine çıkarılarak daha geniş bir görüş alanı sağlandı.
    *   **Talep Kabul Saatleri Kontrolü:** "Mesai Saatleri" ifadesi "Talep Kabul Saatleri" olarak güncellendi. Kullanıcı formu doldurmaya başlamadan önce sistemin kapalı olup olmadığı kontrol ediliyor ve erken uyarı gösteriliyor.
    *   **Konu Başlığı Karakter Sınırı:** Konu başlığına 100 karakter sınırı getirildi ve tüm detayın başlığa yazılmasını engelleyen hem ön yüz hem arka yüz doğrulamaları eklendi.
    *   **Hızlı Kaydet:** Talep düzenleme sayfasının en üstüne "Değişiklikleri Kaydet" butonu eklendi.
    *   **Versiyon Bilgisi:** Footer alanına sistem versiyonu (v1.12) eklendi.

*   **v1.11 - Sistem Güvenliği ve Yedekleme:**

*   **v1.10 - Detaylı Envanter Yönetimi Geliştirmeleri:**
    *   **PDF Raporuna Teknik Özellikler:** Envanter sorgulama PDF raporuna RAM ve Monitör teknik özellikleri eklendi.
    *   **Cihaz Şablonlarına Marka Model:** Cihaz şablonlarına (DeviceTemplate) Marka Model alanı eklendi, böylece şablondan envanter oluşturulurken model bilgisi otomatik dolduruluyor.
    *   **Envanter Formu Şablon İyileştirmeleri:** Yeni envanter eklerken "Cihaz Şablonu Seçin" alanı artık sadece yeni kayıt oluştururken gösteriliyor ve var olan kayıtları düzenlerken gizleniyor.
    *   **Lokasyon Yönetimi Geliştirmeleri:** "Ana Birim" oluşturma formu, mevcut ana birimler arasından seçim yapmaya veya yeni bir ana birim eklemeye olanak tanıyan bir modal ile geliştirildi.
    *   **Envanter Listesi ve Sorgu Ekranında Teknik Özellik Tooltip'i:** "Tüm Envanterler" listesi ve "Envanter Sorgula" ekranında "Marka Model" üzerine gelindiğinde, RAM ve Monitör gibi teknik özellikler bir araç ipucu (tooltip) olarak gösteriliyor.
    *   **Envanter Formu Marka Model Girişi:** Envanter ekleme/düzenleme formundaki "Marka Model" alanı, artık herhangi bir değer girilmesine izin veren ve şablonlardan doldurulan modeller için doğrulama sorununu gideren bir metin giriş alanı olarak yapılandırıldı.

*   **v1.9 - Envanter Yönetimi ve Raporlama Geliştirmeleri:**
    *   **Terminoloji Güncellemesi:** Proje genelinde "Varlık" kelimesi "Envanter" olarak değiştirildi.
    *   **Saha Kaldırma:** Kullanılmayan `Demirbaş No`, `Seri Numarası`, `Zimmetli Personel` ve `Bilgisayar Adı` alanları sistemden kaldırıldı.
    *   **Envanter Sorgulama Geliştirmesi:** "Envanter Sorgulama" sayfasına model bazlı arama ve tüm bölümlerde arama yapma özelliği eklendi.
    *   **Çöp Kutusu (Soft Delete):** Envanter yönetimine, silinen kayıtların geri getirilebilmesi için "Çöp Kutusu" özelliği eklendi.
    *   **Yeni Alan: Arızalı PC IP:** Kullanıcıların, arızalı bir cihaz için ayrı bir IP adresi girebilmesi sağlandı.
    *   **Raporlama Arayüzü:** "Raporlar ve İstatistikler" sayfasının yerleşimi, tablonun üstte, grafiklerin altta olacak şekilde yeniden düzenlendi.
*   **v1.8 - Envanter Sorgulama & Raporlama:**
    *   **Envanter Sorgula (Asset Query):** "Envanter Yönetimi" altına, envanterleri "Ana Birim" ve "Model" bazlı filtreleyip listeleyebilen özel bir sorgulama sayfası eklendi.
    *   **Yazdır / PDF:** Filtrelenen envanter listesinin, kurumsal formatta yazdırılabilmesi veya PDF olarak kaydedilebilmesi için raporlama özelliği eklendi.
*   **v1.7 - İçe Aktarma & Arayüz İyileştirmeleri:**
    *   **Veri Aktarım Düzeltmesi:** "Bölüm - Birim Yönetimi" için Excel/CSV dosyalarını içe aktarma özelliği onarıldı. Dosya tipi doğrulaması ve Türkçe karakter kodlama sorunları giderildi.
    *   **Menü Yeniden Düzenlemesi:** "Envanter Yönetimi" ve "Bölüm - Birim Yönetimi" menüleri, daha tutarlı bir kullanıcı deneyimi için "Envanter Yönetimi" grubu altında birleştirildi.
*   **v1.6 - Kullanıcı Deneyimi & Çıktı Geliştirmeleri:**
    *   **PHP 8.4 Desteği:** Proje altyapısı PHP 8.4'e güncellendi.
    *   **Opsiyonel E-posta Alanı:** Talep formundaki e-posta alanı artık panelden isteğe bağlı olarak gösterilip gizlenebiliyor.
    *   **Talep Çıktısı & PDF:** Talep oluşturulduktan sonra kullanıcılar artık taleplerinin bir kopyasını yazdırabilir veya PDF olarak indirebilir.
    *   **Terminoloji Güncellemesi:** Kullanıcı arayüzünde "Takip Numarası" ifadesi, daha anlaşılır olan "Talep Numarası" olarak değiştirildi.
    *   **PDF Türkçe Karakter Desteği:** Oluşturulan PDF çıktılarındaki Türkçe karakter sorunu giderildi.
*   **v1.5 - Raporlama & Çıktı:** Gelişmiş grafiksel raporlar ve PDF iş emri çıktısı eklendi.
*   **v1.4 - Envanter Yönetimi:** ITAM modülü, cihaz takibi ve talep ilişkilendirme.
*   **v1.3 - Bildirimler:** SMTP entegrasyonu ve otomatik e-posta bildirimleri.
*   **v1.2 - Panel Ayarları:** Veritabanı tabanlı genel ayarlar ve SMTP konfigürasyonu.
*   **v1.0 - Çekirdek:** Talep toplama, KB ve Admin paneli.

---
**Lisans:** MIT License
