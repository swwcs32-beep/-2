// app.js — منطق النموذج التجريبي لمنصة تركتي

// بيانات ورثة تجريبية (محاكاة جلب من أبشر)
const MOCK_HEIRS = [
  {
    name: "فاطمة بنت محمد",
    relation: "زوجة",
    aiNote: "تحصل الزوجة في أغلب الحالات على الثمن إذا وُجد فرع وارث.",
    sharePercent: 12.5 // تجريبي: 1/8
  },
  {
    name: "عبدالله بن محمد",
    relation: "ابن",
    aiNote: "الأبناء الذكور يأخذون الباقي تعصيبا مع البنات، للذكر مثل حظ الأنثيين.",
    sharePercent: 35 // تجريبي
  },
  {
    name: "أحمد بن محمد",
    relation: "ابن",
    aiNote: "يشارك أخاه في الباقي بعد أصحاب الفروض.",
    sharePercent: 35 // تجريبي
  },
  {
    name: "عائشة بنت محمد",
    relation: "ابنة",
    aiNote: "البنات يدخلن في الباقي مع الأبناء الذكور بنسبة أنثى واحدة مقابل ذكرين.",
    sharePercent: 17.5 // تجريبي
  }
];

// بيانات أصول تجريبية لكل جهة (محاكاة APIs)
const MOCK_ASSETS = {
  justice: [
    { name: "عقار سكني - فيلا بحي الندى", ref: "صك 123/45", value: 1500000 },
    { name: "أرض زراعية - مزرعة الوادي", ref: "صك 987/22", value: 800000 }
  ],
  tadawul: [
    { name: "أسهم شركة الاتصالات", ref: "رمز: STC", value: 250000 },
    { name: "محفظة استثمارية متنوعة", ref: "محفظة رقم 112233", value: 150000 }
  ],
  banks: [
    { name: "حساب جاري - بنك أ", ref: "حساب: ****5678", value: 120000 },
    { name: "حساب ادخاري - بنك ب", ref: "حساب: ****9988", value: 90000 }
  ],
  zatca: [
    { name: "منشأة فردية (محل تجاري)", ref: "رقم تسجيل: 3001234567", value: 200000 }
  ],
  moc: [
    { name: "سجل تجاري - مؤسسة المقاولات", ref: "سجل: 1010123456", value: 300000 }
  ],
  traffic: [
    { name: "مركبة - تويوتا لاندكروزر 2020", ref: "لوحة: أ ب ج 1234", value: 180000 }
  ]
};

document.addEventListener("DOMContentLoaded", () => {
  const heirsBtn = document.getElementById("btn-load-heirs");
  const heirsSection = document.getElementById("heirs-section");
  const heirsTableBody = document.getElementById("heirs-table-body");

  const calcBtn = document.getElementById("btn-calc");
  const calcSection = document.getElementById("calc-section");
  const summaryList = document.getElementById("summary-list");
  const distTableBody = document.getElementById("dist-table-body");
  const aiExplanation = document.getElementById("ai-explanation");

  // 1) زر جلب الورثة
  if (heirsBtn) {
    heirsBtn.addEventListener("click", () => {
      heirsTableBody.innerHTML = "";
      MOCK_HEIRS.forEach(h => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${h.name}</td>
          <td>${h.relation}</td>
          <td>${h.aiNote}</td>
          <td>${h.sharePercent}% (تجريبي)</td>
        `;
        heirsTableBody.appendChild(tr);
      });
      heirsSection.hidden = false;
      heirsBtn.textContent = "تم تحميل بيانات الورثة (تجريبي)";
      heirsBtn.disabled = true;
    });
  }

  // 2) زر جلب الأصول حسب الجهة
  const sourceButtons = document.querySelectorAll("button[data-source]");
  sourceButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      const source = btn.getAttribute("data-source");
      const container = document.getElementById(`assets-${source}`);
      const items = MOCK_ASSETS[source] || [];

      if (!container) return;

      if (items.length === 0) {
        container.innerHTML = `<p class="muted">لا توجد بيانات تجريبية لهذه الجهة حاليًا.</p>`;
        return;
      }

      let total = 0;
      let html = `<ul class="mini-list">`;
      items.forEach(a => {
        total += a.value;
        html += `
          <li>
            <div class="mini-list-title">${a.name}</div>
            <div class="mini-list-meta">${a.ref}</div>
            <div class="mini-list-value">${a.value.toLocaleString("ar-SA")} ريال</div>
          </li>
        `;
      });
      html += `</ul>`;
      html += `<div class="mini-list-total">إجمالي تقديري: <strong>${total.toLocaleString("ar-SA")} ريال</strong></div>`;
      container.innerHTML = html;

      btn.textContent = "تم جلب البيانات (تجريبي)";
      btn.disabled = true;
    });
  });

  // 3) حساب التركة (تجريبي)
  if (calcBtn) {
    calcBtn.addEventListener("click", () => {
      // حساب إجمالي كل الأصول المحمّلة فعلاً
      let totalEstate = 0;
      Object.keys(MOCK_ASSETS).forEach(source => {
        MOCK_ASSETS[source].forEach(a => {
          totalEstate += a.value;
        });
      });

      // تعبئة ملخص التركة
      summaryList.innerHTML = `
        <li><span>إجمالي قيمة الأصول (تقديري):</span><strong>${totalEstate.toLocaleString("ar-SA")} ريال</strong></li>
        <li><span>عدد الجهات المصدِّرة للبيانات:</span><strong>${Object.keys(MOCK_ASSETS).length} جهات</strong></li>
        <li><span>عدد الورثة (وفق أبشر التجريبي):</span><strong>${MOCK_HEIRS.length} ورثة</strong></li>
      `;

      // توزيع تجريبي على الورثة بناءً على النسب الافتراضية
      distTableBody.innerHTML = "";
      MOCK_HEIRS.forEach(h => {
        const shareValue = Math.round((totalEstate * h.sharePercent) / 100);
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${h.name}</td>
          <td>${h.relation}</td>
          <td>${h.sharePercent}%</td>
          <td>${shareValue.toLocaleString("ar-SA")} ريال</td>
        `;
        distTableBody.appendChild(tr);
      });

      // شرح نصي من "مساعد تركتي الذكي"
      aiExplanation.innerHTML = `
        قام النظام بتحليل بيانات الورثة الواردة من أبشر (تجريبيًا)،
        ثم احتسب قيمة تقريبية للتركة بالاعتماد على الأصول الواردة من كتابة العدل، البنوك،
        تداول، الزكاة والضريبة، وزارة التجارة، والمرور.<br><br>
        بعد ذلك تم تطبيق نسب افتراضية مستوحاة من قواعد المواريث الشرعية
        لتوضيح كيفية توزيع التركة بين الزوجة والأبناء والبنات.
        في النسخة الفعلية يتم الاعتماد على محرك مواريث شرعي معتمد،
        مع الأخذ بالاعتبار الديون والوصايا والحالات الخاصة.
      `;

      calcSection.hidden = false;
      calcBtn.textContent = "إعادة حساب التركة (تجريبي)";
    });
  }
});
