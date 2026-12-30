# Araç Kiralama API

Araç kiralama şirketi için geliştirilmiş REST API. Arayüz yoktur, tüm cevaplar JSON döner.

Kapsam: araç ve müşteri yönetimi, rezervasyon, kiralama başlatma ve iade, fiyat hesabı, raporlar.

## Teknolojiler

- PHP 8.4
- Symfony 8.2
- PostgreSQL 16 (Docker)
- Doctrine ORM + Migrations
- PHPUnit 13
- Postman
- LexikJWTAuthenticationBundle (JWT kimlik doğrulama)
- Symfony Serializer + Validator (istek DTO'ları)

## Kurulum

Gereksinimler: PHP 8.4+, Composer, Docker, Symfony CLI

```bash
git clone https://github.com/mehdi2-dev/arac-kiralama.git
cd arac-kiralama
composer install
docker compose up -d
symfony console doctrine:migrations:migrate
symfony console lexik:jwt:generate-keypair
symfony serve -d
```

**İlk kullanıcıyı oluşturma** (çalışan girişi):

```bash
symfony console security:hash-password 'SIFRENIZ' 'App\Entity\User' --no-interaction
H='CIKTIDAKI_HASH'
symfony console dbal:run-sql "INSERT INTO \"user\" (email, roles, password) VALUES ('personel@arackiralama.com', '[]', rtrim('$H'))"
```

Hash'i tek tırnak içinde bir değişkene almak gerekir; çift tırnak içinde `$` işaretleri kabuk değişkeni sanılır.

API adresi: http://127.0.0.1:8000

## Kimlik Doğrulama (JWT)

`/api/login` dışındaki tüm adresler token ister. Token yoksa veya geçersizse **401** döner.

1. Giriş yapıp token al:
   ```
   POST /api/login
   {"email": "personel@arackiralama.com", "password": "..."}
   → {"token": "eyJ..."}
   ```
2. Sonraki her istekte başlığa ekle: `Authorization: Bearer <token>`

Token 1 saat geçerlidir. Anahtarlar `config/jwt/` altında tutulur ve git'e eklenmez.

**Postman:** Önce **Kimlik → Giriş** isteğini çalıştır; token otomatik olarak `{{token}}` değişkenine kaydedilir ve koleksiyondaki tüm istekler onu kullanır.

## Testler

```bash
php bin/phpunit --testdox
```

- `tests/Service/PriceCalculatorTest.php`: 14 birim test
- Kapsadığı konular: gün sayımı (tolerans sınırları), indirim oranları, toplam fiyat, gecikme günü, gecikme ücreti, km aşım ücreti
- `docs/postman/arac-kiralama.postman_collection.json`: Postman koleksiyonu, 26 istek ve 16 durum kodu testi (başarılı durumlar, 404 ve 422 hata durumları). Postman'de **Import** ile açılır; veri değiştiren istekler Runner'da hariç tutulmalıdır.
"Önce Kimlik → Giriş çalıştırılmalıdır."

## Mimari

| Klasör | Görev |
|---|---|
| `src/Controller/` | HTTP isteğini alır, JSON'u okur, servisi çağırır, cevap döner |
| `src/Service/` | İş kuralları: `PriceCalculator` (hesaplar), `ReservationService`, `RentalService` |
| `src/Repository/` | Veritabanı sorguları (QueryBuilder) |
| `src/Entity/` | Tablolar: Vehicle, Customer, Reservation, Rental |
| `src/Enum/` | Durumlar: VehicleStatus, ReservationStatus, RentalStatus |
| `src/Migrations/` | Şema değişiklikleri |
| `src/Dto/` | İstek gövdeleri: tip ve biçim doğrulaması (`#[MapRequestPayload]`) |
| `src/EventListener/` | Tüm hataları JSON'a çeviren `ExceptionListener` |

- **Doğrulama üç katmanda:** DTO biçim ve tipi, entity alanlar arası tutarlılığı (ehliyet doğumdan sonra mı), servis veritabanına bağlı iş kurallarını (çakışma, yaş, araç durumu) kontrol eder.
- **Hata akışı:** Servis, kural ihlalinde `DomainException` fırlatır; controller yakalar ve 422 döner. Beklenmeyen hatalar `ExceptionListener` tarafından JSON'a çevrilir; iç detay gösterilmez.
- **Eşzamanlılık:** Rezervasyon oluşturma ve teslim, transaction içinde ve ilgili satırlar `PESSIMISTIC_WRITE` ile kilitlenerek yapılır; aynı anda gelen isteklerde çift kayıt oluşmaz.
- **Para hesapları:** float yerine `bcmath` ile yapılır, böylece kuruş hatası oluşmaz.

## Endpoint'ler

### Araçlar

| Metot | URL | Açıklama |
|---|---|---|
| GET | `/vehicles` | Tüm araçları listeler |
| GET | `/vehicles/{id}` | Tek aracı getirir |
| POST | `/vehicles` | Yeni araç ekler |
| PUT | `/vehicles/{id}` | Aracı günceller |
| DELETE | `/vehicles/{id}` | Aracı siler |
| GET | `/vehicles/availability?startAt=...&endAt=...` | Tarih aralığında müsait araçları listeler |

### Müşteriler

| Metot | URL | Açıklama |
|---|---|---|
| GET | `/customers` | Tüm müşterileri listeler |
| GET | `/customers/{id}` | Tek müşteriyi getirir |
| POST | `/customers` | Yeni müşteri ekler |
| PUT | `/customers/{id}` | Müşteriyi günceller |
| DELETE | `/customers/{id}` | Müşteriyi siler |
| GET | `/customers/{id}/rentals` | Müşterinin kiralama geçmişi |

### Rezervasyonlar

| Metot | URL | Açıklama |
|---|---|---|
| GET | `/reservations` | Tüm rezervasyonları listeler |
| GET | `/reservations/{id}` | Tek rezervasyonu getirir |
| POST | `/reservations` | Rezervasyon oluşturur, fiyatı hesaplar |
| POST | `/reservations/{id}/cancel` | Rezervasyonu iptal eder |

### Kiralamalar

| Metot | URL | Açıklama |
|---|---|---|
| POST | `/reservations/{id}/start` | Aracı müşteriye teslim eder, kiralamayı başlatır |
| POST | `/rentals/{id}/return` | Aracı iade alır; gecikme ve km ücretini hesaplar |

### Raporlar

| Metot | URL | Açıklama |
|---|---|---|
| GET | `/reports/active-rentals` | Aktif kiralamalar |
| GET | `/reports/available-vehicles` | Şu an müsait araçlar |
| GET | `/reports/overdue-rentals` | Geciken araçlar |
| GET | `/reports/revenue` | Toplam kiralama geliri |
| GET | `/reports/most-rented-vehicles` | En çok kiralanan araçlar |
| GET | `/customers/{id}/rentals` | Müşteri kiralama geçmişi |

## İş Kuralları ve Varsayımlar

1. **İndirim:** 7+ gün %10, 30+ gün %20, 5+ tamamlanmış kiralaması olan müşteriye %10. Sadece en yüksek olanı uygulanır, toplanmaz.
2. **Gün hesabı:** 24 saatlik bloklar; 2 saate kadar aşım sayılmaz, fazlası yeni gün sayılır. En az 1 gün ücret alınır.
3. **Yaş ve ehliyet:** 21 yaş ve 2 yıllık ehliyet, kiralama başlangıç tarihine göre; hem rezervasyonda hem teslimde kontrol edilir. Müşteri kaydında ehliyet en erken 18 yaşında alınmış olmalıdır.
4. **Km:** Hak = gün × 250 km (gecikme günleri dahil). Aşan her km 5 TL.
5. **Rezervasyonsuz kiralama yok:** Her kiralama bir rezervasyondan başlar.
6. **İptal:** Sadece beklemedeki rezervasyon iptal edilebilir. Başlangıca 24 saatten fazla varsa ücretsiz, değilse 1 günlük ücret alınır.
7. **Fiyat dondurma:** Günlük ücret ve indirim oranı kiralama anında kayda kopyalanır; araç fiyatı sonradan değişse de etkilenmez.
8. **Kimlik doğrulama:** Sadece çalışanlar giriş yapar (tek rol). Müşteriler API'ye erişmez.
9. **2 saat tampon:** Bir rezervasyon bittikten sonra araç 2 saat yeni rezervasyona kapalıdır (temizlik + tolerans). İptal edilmiş rezervasyonlar çakışmaya sayılmaz.
10. **Araç durumu:** Kullanımdaki (InUse) araç ileri tarih için rezerve edilebilir; bakımdaki (Maintenance) araç rezerve edilemez.
11. **Geciken araç:** Aktif kiralama ve bitiş tarihi geçmiş. Raporda tolerans yoktur, tolerans sadece ücrette uygulanır.
12. **Müşteri geçmişi:** Aktif ve tamamlanmış kiralamalar, en yeni üstte. Rezervasyonlar dahil değildir.
13. **Gelir:** Sadece tamamlanmış kiralamaların toplamı. İptal ücretleri dahil değildir. Hiç yoksa "0.00" döner.
14. **Güncelleme kilidi:** Aktif kiralaması olan araç veya müşteri güncellenemez (409). Kiralama bitince kilit kalkar.
15. **Gecikme ücreti:** Günlük fiyatın %150'si (belgedeki kural).
16. **Rezervasyon süresi:** En fazla 90 gün.
17. **Teslim kuralları:** Araç müsait değilse (kullanımda veya bakımda) ya da rezervasyonun bitiş tarihi geçmişse teslim yapılmaz.
18. **Normalizasyon:** Plaka büyük harf ve standart boşluklarla (`34 ABC 123`), e-posta küçük harfle kaydedilir; farklı yazılışlar tekrar kayıt sayılır.
19. **Plaka ve TC:** Plaka Türk plaka biçiminde olmalı (il kodu 01–81). TC kimlik numarası resmi algoritmayla doğrulanır.
20. **Kilometre:** Araç güncellemesinde km düşürülemez.
21. **Müsait araçlar raporu:** Şu an başlamış veya 2 saat içinde başlayacak rezervasyonu olan araçlar listelenmez.
22. **Tarih biçimi:** Rezervasyon tarihleri `YYYY-AA-GG SS:DD`, müşteri tarihleri `YYYY-AA-GG`. Başka biçimler ve olmayan tarihler (30 Şubat) reddedilir.


## Hata Kodları

| Kod | Ne zaman |
|---|---|
| 200 | Başarılı istek |
| 201 | Kayıt oluşturuldu |
| 400 | Bozuk JSON gövdesi |
| 401 | Token yok, geçersiz veya süresi dolmuş; hatalı giriş bilgisi |
| 404 | Kayıt bulunamadı |
| 405 | Adres var ama metot yanlış |
| 409 | Çakışma: plaka veya TC / e-posta / ehliyet no zaten kayıtlı; aktif kiralamada güncelleme veya silme; rezervasyon geçmişi olan araç veya müşteri silinemez |
| 422 | Geçersiz veri: eksik veya hatalı alan, bozuk tarih, iş kuralı ihlali (yaş, çakışma, iptal edilemez...) |
| 500 | Beklenmeyen sunucu hatası (detay gösterilmez) |

Tüm hata cevapları JSON'dur.

## Bilinen Eksikler

- API davranışı için PHPUnit testi yok; Postman koleksiyonu ve elle yapılan testlerle doğrulandı.
- Doğrulama mesajlarının bir kısmı İngilizce.
- Hata cevabı iki biçimde: DTO hataları `{"error": "..."}`, entity hataları `{"errors": {"alan": "..."}}`.
- Rezervasyon çakışması 409 yerine 422 dönüyor (iş kuralı ihlali olarak ele alındı).
- Gecikmiş (iade edilmemiş) bir aracın, orijinal bitiş tarihinden sonrası için yeni rezervasyon alınabilir; teslimde engellenir.
- Liste isteklerinde sayfalama yok.
