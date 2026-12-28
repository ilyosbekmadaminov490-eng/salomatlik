<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Salomatlik poliklinikasi — zamonaviy tibbiy xizmatlar, tajribali shifokorlar va onlayn qabulga yozilish axborot veb-sayti.">
    <title>Bosh sahifa — Salomatlik Poliklinikasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <div class="container nav-wrapper">
            <a href="index.php" class="logo">
                <span class="logo-icon">✚</span>
                <span>SALOMATLIK</span>
            </a>

            <nav class="nav-links" id="navLinks">
                <a href="index.php" class="active">Bosh sahifa</a>
                <a href="index.php#services" class="">Xizmatlar</a>
                <a href="shifokorlar.html" class="">Shifokorlar</a>
                <a href="qabul.php" class="">Onlayn qabul</a>
                <a href="index.php#contact" class="">Aloqa</a>
            </nav>

            <div class="nav-actions">
                <a href="qabul.php" class="btn btn-primary btn-sm">Qabulga yozilish</a>
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Menyuni ochish">☰</button>
            </div>
        </div>
    </header>

    <main>

        <!-- Hero -->
        <section class="hero" id="home">
            <div class="container hero-grid">
                <div>
                    <div class="badge">
                        <span class="badge-dot"></span>
                        Onlayn qabul va axborot portali
                    </div>
                    <h1>Sizning salomatligingiz — <span>bizning ustuvorligimiz!</span></h1>
                    <p class="hero-desc">
                        Andijondagi «Salomatlik» poliklinikasining barcha tibbiy bo'limlari, shifokorlar qabul jadvali, xizmat narxlari va navbatsiz onlayn yozilish imkoniyati bir joyda.
                    </p>
                    <div class="hero-buttons">
                        <a href="qabul.php" class="btn btn-primary">Onlayn qabulga yozilish →</a>
                        <a href="shifokorlar.html" class="btn btn-outline">Shifokorlarni ko'rish</a>
                    </div>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-value">4+</div>
                            <div class="stat-label">Asosiy bo'lim</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">6+</div>
                            <div class="stat-label">Tajribali shifokor</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">08:00</div>
                            <div class="stat-label">Har kuni qabul</div>
                        </div>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="hero-card">
                        <div class="hero-card-header">
                            <span class="hero-card-title">Tezkor bo'limlar</span>
                            <span class="status-pill">Bugun ochiq</span>
                        </div>
                        <div class="quick-list">
                            <a href="terapevt.html" class="quick-item">
                                <div class="quick-icon">🩺</div>
                                <div class="quick-info">
                                    <strong>Terapiya bo'limi</strong>
                                    <span>Umumiy ko'rik va maslahat • 80 000 so'mdan</span>
                                </div>
                                <span class="quick-arrow">→</span>
                            </a>
                            <a href="kardiolog.html" class="quick-item">
                                <div class="quick-icon">❤️</div>
                                <div class="quick-info">
                                    <strong>Kardiologiya</strong>
                                    <span>EKG, Exokardiografiya • 120 000 so'mdan</span>
                                </div>
                                <span class="quick-arrow">→</span>
                            </a>
                            <a href="stomatolog.html" class="quick-item">
                                <div class="quick-icon">🦷</div>
                                <div class="quick-info">
                                    <strong>Stomatologiya</strong>
                                    <span>Og'riqsiz davolash va gigiyena • 100 000 so'mdan</span>
                                </div>
                                <span class="quick-arrow">→</span>
                            </a>
                            <a href="laboratoriya.html" class="quick-item">
                                <div class="quick-icon">🧪</div>
                                <div class="quick-info">
                                    <strong>Laboratoriya</strong>
                                    <span>Qon va bioximik tahlillar • 50 000 so'mdan</span>
                                </div>
                                <span class="quick-arrow">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Xizmatlar -->
        <section class="section" id="services">
            <div class="container">
                <div class="section-header">
                    <div>
                        <div class="section-kicker">Tibbiy yo'nalishlar</div>
                        <h2 class="section-title">Poliklinika xizmatlari</h2>
                        <p class="section-subtitle">Har bir bo'lim ichiga kirib xizmat turlari, narxlar, qabul vaqti va mutaxassislar bilan batafsil tanishing.</p>
                    </div>
                    <a href="qabul.php" class="btn btn-outline btn-sm">Qabulga yozilish</a>
                </div>

                <div class="services-grid">
                    <a href="terapevt.html" class="service-card">
                        <div class="service-icon">🩺</div>
                        <h3>Terapevt</h3>
                        <p>Umumiy tibbiy ko'rik, profilaktika, shamollash va ichki a'zolar kasalliklarini aniqlash hamda davolash.</p>
                        <div class="service-meta">
                            <span>2 ta shifokor</span>
                            <span class="service-link">Batafsil →</span>
                        </div>
                    </a>

                    <a href="kardiolog.html" class="service-card">
                        <div class="service-icon">❤️</div>
                        <h3>Kardiolog</h3>
                        <p>Yurak-qon tomir tizimi diagnostikasi, EKG, Exokardiografiya va qon bosimini nazorat qilish.</p>
                        <div class="service-meta">
                            <span>2 ta shifokor</span>
                            <span class="service-link">Batafsil →</span>
                        </div>
                    </a>

                    <a href="stomatolog.html" class="service-card">
                        <div class="service-icon">🦷</div>
                        <h3>Stomatolog</h3>
                        <p>Zamonaviy uskunalar yordamida karies davolash, tishlarni professional tozalash va estetik tiklash.</p>
                        <div class="service-meta">
                            <span>1 ta shifokor</span>
                            <span class="service-link">Batafsil →</span>
                        </div>
                    </a>

                    <a href="laboratoriya.html" class="service-card">
                        <div class="service-icon">🧪</div>
                        <h3>Laboratoriya</h3>
                        <p>Umumiy qon tahlili, bioximiya, gormonal va PSR tekshiruvlari hamda tezkor natija taqdim etish.</p>
                        <div class="service-meta">
                            <span>07:30 dan ochiq</span>
                            <span class="service-link">Batafsil →</span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- Shifokorlar -->
        <section class="section section-alt" id="doctors">
            <div class="container">
                <div class="section-header">
                    <div>
                        <div class="section-kicker">Bizning jamoa</div>
                        <h2 class="section-title">Tajribali shifokorlarimiz</h2>
                        <p class="section-subtitle">O'zingizga mos mutaxassisni qidiring, ish jadvalini ko'ring va to'g'ridan-to'g'ri qabulga yoziling.</p>
                    </div>
                    <a href="shifokorlar.html" class="btn btn-outline btn-sm">Barcha shifokorlar →</a>
                </div>

                <div class="doctors-grid">
                    <article class="doctor-card">
                        <div class="doctor-top">
                            <div class="doctor-avatar av-teal">AK</div>
                            <div>
                                <span class="doctor-role">Terapevt</span>
                                <h3 class="doctor-name">Aliyeva Kamila</h3>
                                <div class="doctor-exp">8 yillik tajriba • Oliy toifa</div>
                            </div>
                        </div>
                        <div class="doctor-details">
                            <div><span>Qabul vaqti</span><strong>Dush–Shan, 08:30–16:00</strong></div>
                            <div><span>Konsultatsiya</span><strong>80 000 so'm</strong></div>
                        </div>
                        <div class="doctor-actions">
                            <button type="button" class="btn btn-outline btn-sm" onclick="openDoctorModal('aliyeva-kamila')">Batafsil</button>
                            <a href="qabul.html?dept=terapevt&doctor=Aliyeva%20Kamila" class="btn btn-primary btn-sm">Yozilish</a>
                        </div>
                    </article>

                    <article class="doctor-card">
                        <div class="doctor-top">
                            <div class="doctor-avatar av-rose">KM</div>
                            <div>
                                <span class="doctor-role">Kardiolog</span>
                                <h3 class="doctor-name">Karimova Madina</h3>
                                <div class="doctor-exp">6 yillik tajriba • 1-toifa</div>
                            </div>
                        </div>
                        <div class="doctor-details">
                            <div><span>Qabul vaqti</span><strong>Dush–Juma, 09:00–17:00</strong></div>
                            <div><span>Konsultatsiya</span><strong>120 000 so'm</strong></div>
                        </div>
                        <div class="doctor-actions">
                            <button type="button" class="btn btn-outline btn-sm" onclick="openDoctorModal('karimova-madina')">Batafsil</button>
                            <a href="qabul.html?dept=kardiolog&doctor=Karimova%20Madina" class="btn btn-primary btn-sm">Yozilish</a>
                        </div>
                    </article>

                    <article class="doctor-card">
                        <div class="doctor-top">
                            <div class="doctor-avatar av-blue">RN</div>
                            <div>
                                <span class="doctor-role">Stomatolog</span>
                                <h3 class="doctor-name">Rasulova Nodira</h3>
                                <div class="doctor-exp">10 yillik tajriba • Oliy toifa</div>
                            </div>
                        </div>
                        <div class="doctor-details">
                            <div><span>Qabul vaqti</span><strong>Dush–Shan, 09:00–18:00</strong></div>
                            <div><span>Konsultatsiya</span><strong>100 000 so'm</strong></div>
                        </div>
                        <div class="doctor-actions">
                            <button type="button" class="btn btn-outline btn-sm" onclick="openDoctorModal('rasulova-nodira')">Batafsil</button>
                            <a href="qabul.html?dept=stomatolog&doctor=Rasulova%20Nodira" class="btn btn-primary btn-sm">Yozilish</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Afzalliklar -->
        <section class="section">
            <div class="container">
                <div class="section-header">
                    <div>
                        <div class="section-kicker">Nega aynan biz?</div>
                        <h2 class="section-title">Poliklinika afzalliklari</h2>
                    </div>
                </div>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="quick-icon">⚡</div>
                        <h3>Navbatsiz onlayn qabul</h3>
                        <p>Veb-sayt orqali qulay kun va soatni tanlab, elektron talon oling va ortiqcha kutishlarsiz ko'rikdan o'ting.</p>
                    </div>
                    <div class="feature-card">
                        <div class="quick-icon">🔬</div>
                        <h3>Aniq diagnostika</h3>
                        <p>Zamonaviy EKG, UTT va laboratoriya analizatorlari yordamida tezkor hamda ishonchli natijalar.</p>
                    </div>
                    <div class="feature-card">
                        <div class="quick-icon">💳</div>
                        <h3>Ochiq va shaffof narxlar</h3>
                        <p>Har bir bo'lim sahifasida tibbiy xizmatlar ro'yxati va narxlari oldindan aniq ko'rsatilgan.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section class="section section-alt" id="faq">
            <div class="container">
                <div class="section-header">
                    <div>
                        <div class="section-kicker">Savol-javob</div>
                        <h2 class="section-title">Ko'p so'raladigan savollar</h2>
                    </div>
                </div>

                <div class="faq-list">
                    <div class="faq-item open">
                        <button type="button" class="faq-question">Onlayn qabulga qanday yozilish mumkin? <span>+</span></button>
                        <div class="faq-answer">Yuqoridagi «Qabulga yozilish» tugmasini bosing, bo'lim va shifokorni tanlang, ism va telefon raqamingizni kiriting. Tizim sizga avtomatik elektron talon raqamini beradi.</div>
                    </div>
                    <div class="faq-item">
                        <button type="button" class="faq-question">Laboratoriya tahlillari uchun qachon kelish kerak? <span>+</span></button>
                        <div class="faq-answer">Laboratoriya dushanbadan shanbagacha soat 07:30 dan 14:30 gacha ishlaydi. Ko'pchilik qon tahlillari och qoringa topshirilishi tavsiya etiladi.</div>
                    </div>
                    <div class="faq-item">
                        <button type="button" class="faq-question">Birinchi marta kelganda qaysi shifokorga murojaat qilay? <span>+</span></button>
                        <div class="faq-answer">Agar aniq tashxis yoki yo'nalishni bilmasangiz, avval Terapevt qabuliga yoziling. Shifokor dastlabki ko'rikni o'tkazib, kerakli tahlillar yoki tor mutaxassisga yo'naltiradi.</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Aloqa -->
        <section class="section" id="contact">
            <div class="container">
                <div class="section-header">
                    <div>
                        <div class="section-kicker">Bog'lanish</div>
                        <h2 class="section-title">Biz bilan aloqa</h2>
                    </div>
                </div>
                <div class="contact-grid">
                    <div class="contact-card">
                        <div class="quick-icon">📍</div>
                        <h3>Manzilimiz</h3>
                        <p>Andijon shahri, Bobur shoh ko'chasi, 45-uy (Markaziy bekat yaqinida).</p>
                    </div>
                    <div class="contact-card">
                        <div class="quick-icon">📞</div>
                        <h3>Ro'yxatxona telefoni</h3>
                        <p>+998 90 123 45 67<br>Tezkor maslahat va ma'lumot markazi.</p>
                    </div>
                    <div class="contact-card">
                        <div class="quick-icon">🕒</div>
                        <h3>Ish tartibi</h3>
                        <p>Dushanba – Shanba: 08:00 – 19:00<br>Laboratoriya: 07:30 – 14:30 (Yakshanba — dam olish)</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Shifokor batafsil ma'lumot modali -->
    <div class="modal-backdrop" id="doctorModal" role="dialog" aria-modal="true" aria-label="Shifokor ma'lumotlari">
        <div class="modal-box">
            <button type="button" class="modal-close" onclick="closeDoctorModal()" aria-label="Yopish">×</button>
            <div id="doctorModalBody"></div>
        </div>
    </div>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="index.php" class="logo">
                        <span class="logo-icon">✚</span>
                        <span>SALOMATLIK</span>
                    </a>
                    <p>Poliklinika xizmatlari va shifokorlar haqida zamonaviy axborot portali. Sifatli diagnostika, tajribali mutaxassislar va qulay onlayn navbat.</p>
                </div>

                <div class="footer-col">
                    <h4>Bo'limlar</h4>
                    <ul>
                        <li><a href="terapevt.html">Terapevt</a></li>
                        <li><a href="kardiolog.html">Kardiolog</a></li>
                        <li><a href="stomatolog.html">Stomatolog</a></li>
                        <li><a href="laboratoriya.html">Laboratoriya</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Tezkor havolalar</h4>
                    <ul>
                        <li><a href="index.php">Bosh sahifa</a></li>
                        <li><a href="shifokorlar.html">Shifokorlar ro'yxati</a></li>
                        <li><a href="qabul.php">Onlayn qabulga yozilish</a></li>
                        <li><a href="index.php#faq">Ko'p so'raladigan savollar</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Aloqa</h4>
                    <ul>
                        <li>📍 Andijon shahri, Bobur shoh ko'chasi</li>
                        <li>📞 +998 90 123 45 67</li>
                        <li>🕒 Dush–Shan: 08:00 – 19:00</li>
                        <li>✉️ info@salomatlik-poliklinika.uz</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© 2026 Salomatlik poliklinikasi. Barcha huquqlar himoyalangan.</span>
                <span>Web dasturlashga kirish — Mustaqil ta'lim loyihasi</span>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
