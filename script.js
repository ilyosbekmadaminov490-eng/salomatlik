/* ==========================================================================
   SALOMATLIK POLIKLINIKASI — Interaktiv funksiyalar (script.js)
   ========================================================================== */

const DOCTORS_DATA = [
    {
        id: "aliyeva-kamila",
        name: "Aliyeva Kamila",
        initials: "AK",
        color: "av-teal",
        department: "terapevt",
        departmentLabel: "Terapevt",
        experience: "8 yillik tajriba",
        degree: "Oliy toifali shifokor",
        schedule: "Dush–Shan, 08:30 – 16:00",
        room: "102-xona",
        fee: "80 000 so'm",
        bio: "Umumiy terapiya, nafas yo'llari kasalliklari, profilaktik ko'rik va surunkali kasalliklarni nazorat qilish bo'yicha yetakchi mutaxassis.",
        education: "Andijon davlat tibbiyot instituti (2018)"
    },
    {
        id: "karimova-madina",
        name: "Karimova Madina",
        initials: "KM",
        color: "av-rose",
        department: "kardiolog",
        departmentLabel: "Kardiolog",
        experience: "6 yillik tajriba",
        degree: "1-toifali kardiolog",
        schedule: "Dush–Juma, 09:00 – 17:00",
        room: "204-xona",
        fee: "120 000 so'm",
        bio: "Yurak-qon tomir kasalliklari diagnostikasi, EKG tahlili, gipertoniya va aritmiyani zamonaviy protokollar asosida davolash.",
        education: "Toshkent tibbiyot akademiyasi (2020)"
    },
    {
        id: "rasulova-nodira",
        name: "Rasulova Nodira",
        initials: "RN",
        color: "av-blue",
        department: "stomatolog",
        departmentLabel: "Stomatolog",
        experience: "10 yillik tajriba",
        degree: "Oliy toifali stomatolog",
        schedule: "Dush–Shan, 09:00 – 18:00",
        room: "108-xona",
        fee: "100 000 so'm",
        bio: "Og'riqsiz tish davolash, estetik restavratsiya, karies profilaktikasi va professional gigiyenik tozalash bo'yicha mutaxassis.",
        education: "Toshkent davlat stomatologiya instituti (2016)"
    },
    {
        id: "toshmatov-azizbek",
        name: "Toshmatov Azizbek",
        initials: "TA",
        color: "av-indigo",
        department: "laboratoriya",
        departmentLabel: "Laboratoriya",
        experience: "7 yillik tajriba",
        degree: "Klinik laboratoriya shifokori",
        schedule: "Dush–Shan, 07:30 – 14:30",
        room: "105-xona (Lab)",
        fee: "50 000 so'mdan",
        bio: "Bioximik, immunologik, gormonal va umumiy klinik tahlillarni yuqori aniqlikdagi avtomatlashtirilgan analizatorlarda bajarish.",
        education: "Andijon davlat tibbiyot instituti (2019)"
    },
    {
        id: "qodirov-javohir",
        name: "Qodirov Javohir",
        initials: "QJ",
        color: "av-emerald",
        department: "terapevt",
        departmentLabel: "Terapevt",
        experience: "12 yillik tajriba",
        degree: "Oliy toifali terapevt",
        schedule: "Sesh–Shan, 10:00 – 18:00",
        room: "103-xona",
        fee: "90 000 so'm",
        bio: "Oshqozon-ichak, endokrin tizim va umumiy ichki kasalliklar bo'yicha kompleks maslahat hamda davolash rejasi tuzish.",
        education: "Samarqand davlat tibbiyot universiteti (2014)"
    },
    {
        id: "sultonova-dilnoza",
        name: "Sultonova Dilnoza",
        initials: "SD",
        color: "av-amber",
        department: "kardiolog",
        departmentLabel: "Kardiolog",
        experience: "9 yillik tajriba",
        degree: "Exokardiografiya mutaxassisi",
        schedule: "Dush–Shan, 08:30 – 15:30",
        room: "205-xona",
        fee: "130 000 so'm",
        bio: "Yurak UTT (Exokardiografiya), Holter monitoring va yurak ishemik kasalliklarini erta bosqichda aniqlash.",
        education: "Toshkent tibbiyot akademiyasi (2017)"
    }
];

const DEPT_LABELS = {
    terapevt: "Terapevt",
    kardiolog: "Kardiolog",
    stomatolog: "Stomatolog",
    laboratoriya: "Laboratoriya"
};

document.addEventListener("DOMContentLoaded", () => {
    initMobileMenu();
    initFaqAccordion();
    initDoctorsDirectory();
    initDoctorModal();
    initBookingPage();
});

/* ---------- 1. Mobil menyu ---------- */
function initMobileMenu() {
    const toggle = document.getElementById("menuToggle");
    const nav = document.getElementById("navLinks");
    if (!toggle || !nav) return;

    toggle.addEventListener("click", () => {
        nav.classList.toggle("open");
    });

    nav.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => nav.classList.remove("open"));
    });
}

/* ---------- 2. FAQ Akkordeon ---------- */
function initFaqAccordion() {
    document.querySelectorAll(".faq-question").forEach((btn) => {
        btn.addEventListener("click", () => {
            const item = btn.closest(".faq-item");
            const isOpen = item.classList.contains("open");
            document.querySelectorAll(".faq-item").forEach((el) => el.classList.remove("open"));
            if (!isOpen) item.classList.add("open");
        });
    });
}

/* ---------- 3. Shifokorlar ro'yxati, qidiruv va filtr ---------- */
function initDoctorsDirectory() {
    const grid = document.getElementById("doctorsDirectory");
    if (!grid) return;

    const searchInput = document.getElementById("doctorSearch");
    const chips = document.querySelectorAll(".chip[data-filter]");
    let currentFilter = "all";
    let searchTerm = "";

    function render() {
        const filtered = DOCTORS_DATA.filter((doc) => {
            const matchesDept = currentFilter === "all" || doc.department === currentFilter;
            const hay = `${doc.name} ${doc.departmentLabel} ${doc.degree} ${doc.bio}`.toLowerCase();
            const matchesQuery = hay.includes(searchTerm.trim().toLowerCase());
            return matchesDept && matchesQuery;
        });

        if (filtered.length === 0) {
            grid.innerHTML = `
                <div class="content-card" style="grid-column: 1 / -1; text-align: center;">
                    <h3>Shifokor topilmadi</h3>
                    <p style="margin-bottom:0;">Boshqa kalit so'z yoki bo'limni tanlab ko'ring.</p>
                </div>`;
            return;
        }

        grid.innerHTML = filtered.map((doc) => `
            <article class="doctor-card">
                <div class="doctor-top">
                    <div class="doctor-avatar ${doc.color}">${doc.initials}</div>
                    <div>
                        <span class="doctor-role">${doc.departmentLabel}</span>
                        <h3 class="doctor-name">${doc.name}</h3>
                        <div class="doctor-exp">${doc.experience} • ${doc.degree}</div>
                    </div>
                </div>
                <div class="doctor-details">
                    <div><span>Qabul vaqti</span><strong>${doc.schedule}</strong></div>
                    <div><span>Konsultatsiya</span><strong>${doc.fee}</strong></div>
                </div>
                <div class="doctor-actions">
                    <button type="button" class="btn btn-outline btn-sm" onclick="openDoctorModal('${doc.id}')">Batafsil</button>
                    <a href="qabul.html?dept=${doc.department}&doctor=${encodeURIComponent(doc.name)}" class="btn btn-primary btn-sm">Qabulga yozilish</a>
                </div>
            </article>
        `).join("");
    }

    chips.forEach((chip) => {
        chip.addEventListener("click", () => {
            chips.forEach((c) => c.classList.remove("active"));
            chip.classList.add("active");
            currentFilter = chip.dataset.filter;
            render();
        });
    });

    if (searchInput) {
        searchInput.addEventListener("input", (e) => {
            searchTerm = e.target.value;
            render();
        });
    }

    render();
}

/* ---------- 4. Shifokor haqida batafsil modal ---------- */
function initDoctorModal() {
    const backdrop = document.getElementById("doctorModal");
    if (!backdrop) return;

    backdrop.addEventListener("click", (e) => {
        if (e.target === backdrop) closeDoctorModal();
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeDoctorModal();
    });
}

function openDoctorModal(doctorId) {
    const doc = DOCTORS_DATA.find((d) => d.id === doctorId);
    const backdrop = document.getElementById("doctorModal");
    const body = document.getElementById("doctorModalBody");
    if (!doc || !backdrop || !body) return;

    body.innerHTML = `
        <div class="doctor-top" style="margin-bottom: 18px;">
            <div class="doctor-avatar ${doc.color}">${doc.initials}</div>
            <div>
                <span class="doctor-role">${doc.departmentLabel}</span>
                <h2 style="font-size:1.35rem; margin: 2px 0;">${doc.name}</h2>
                <div class="doctor-exp">${doc.degree} • ${doc.experience}</div>
            </div>
        </div>
        <p style="color: var(--text-muted); margin-bottom: 18px;">${doc.bio}</p>
        <div class="info-row"><span>Ta'lim</span><strong>${doc.education}</strong></div>
        <div class="info-row"><span>Qabul vaqti</span><strong>${doc.schedule}</strong></div>
        <div class="info-row"><span>Xona</span><strong>${doc.room}</strong></div>
        <div class="info-row"><span>Konsultatsiya narxi</span><strong>${doc.fee}</strong></div>
        <div style="display:flex; gap:10px; margin-top: 18px;">
            <a href="qabul.html?dept=${doc.department}&doctor=${encodeURIComponent(doc.name)}" class="btn btn-primary" style="flex:1;">Qabulga yozilish</a>
            <button type="button" class="btn btn-outline" onclick="closeDoctorModal()">Yopish</button>
        </div>
    `;
    backdrop.classList.add("open");
}

function closeDoctorModal() {
    const backdrop = document.getElementById("doctorModal");
    if (backdrop) backdrop.classList.remove("open");
}

/* ---------- 5. PHP + MySQL orqali qabul CRUD ---------- */
function initBookingPage() {
    const form=document.getElementById("bookingForm");
    if(!form) return;
    const deptSelect=document.getElementById("bookDept");
    const doctorSelect=document.getElementById("bookDoctor");
    const dateInput=document.getElementById("bookDate");
    const alertBox=document.getElementById("bookingSuccess");
    const today=new Date().toISOString().split("T")[0];
    dateInput.min=today; dateInput.value=today;

    function populateDoctors(dept, preselectName="") {
        const list=dept ? DOCTORS_DATA.filter(d=>d.department===dept) : DOCTORS_DATA;
        doctorSelect.innerHTML=list.map(d=>`<option value="${d.name}" ${d.name===preselectName?"selected":""}>${d.name} (${d.departmentLabel})</option>`).join("");
    }
    const params=new URLSearchParams(location.search);
    if(params.get("dept") && DEPT_LABELS[params.get("dept")]) deptSelect.value=params.get("dept");
    populateDoctors(deptSelect.value,params.get("doctor")||"");
    deptSelect.addEventListener("change",()=>populateDoctors(deptSelect.value));

    const STORAGE_KEY = "salomatlik_demo_bookings";
    function readLocalBookings() {
        try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || "[]"); }
        catch { return []; }
    }
    function writeLocalBookings(items) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
    }

    async function loadBookings(){
        const box=document.getElementById("bookingsList"); if(!box) return;
        const rows = readLocalBookings();
        if(!rows.length){box.innerHTML="<p>Hozircha faol yozuvlar yo'q.</p>";return;}
        box.innerHTML=rows.map(b=>`<div class="appointment-item">
          <div class="appointment-top"><span class="ticket-code">#${b.id} • ${escapeHTML(b.department)}</span><span class="status-pill">Saqlangan</span></div>
          <div class="appointment-meta"><strong>${escapeHTML(b.doctor)}</strong><br>Bemor: ${escapeHTML(b.full_name)} (${escapeHTML(b.phone)})<br>Vaqt: ${escapeHTML(b.appointment_date)} • ${escapeHTML(b.appointment_time)}${b.note?'<br>Izoh: '+escapeHTML(b.note):''}</div>
          <button class="btn btn-danger-soft btn-sm" type="button" onclick="deleteBooking(${b.id})">O'chirish</button>
        </div>`).join("");
    }
    form.addEventListener("submit",async e=>{
        e.preventDefault();
        const data={
          fullName:document.getElementById("bookName").value.trim(),
          phone:document.getElementById("bookPhone").value.trim(),
          dept:deptSelect.value, doctor:doctorSelect.value,
          date:dateInput.value,time:document.getElementById("bookTime").value,
          note:document.getElementById("bookNote").value.trim()
        };
        if(!data.fullName||!data.phone||!data.date||!data.time){alert("Barcha majburiy maydonlarni to'ldiring.");return;}
        const rows = readLocalBookings();
        const nextId = rows.reduce((m, r) => Math.max(m, r.id || 0), 0) + 1;
        rows.unshift({
          id: nextId,
          full_name: data.fullName,
          phone: data.phone,
          department: DEPT_LABELS[data.dept] || data.dept,
          doctor: data.doctor,
          appointment_date: data.date,
          appointment_time: data.time,
          note: data.note
        });
        writeLocalBookings(rows);
        alertBox.textContent="Arizangiz muvaffaqiyatli saqlandi! (Demo rejim — GitHub Pages; PHP/MySQL versiyasi main branchda)";
        alertBox.classList.add("show"); form.reset(); dateInput.value=today;
        populateDoctors(deptSelect.value); loadBookings();
    });
    loadBookings();
}
function escapeHTML(value){
 return String(value??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"}[c]));
}
async function deleteBooking(id){
 if(!confirm("Ushbu yozuvni o'chirmoqchimisiz?")) return;
 try{
  const rows = JSON.parse(localStorage.getItem("salomatlik_demo_bookings") || "[]").filter(r => r.id !== id);
  localStorage.setItem("salomatlik_demo_bookings", JSON.stringify(rows));
  location.reload();
 }catch(e){alert(e.message);}
}
