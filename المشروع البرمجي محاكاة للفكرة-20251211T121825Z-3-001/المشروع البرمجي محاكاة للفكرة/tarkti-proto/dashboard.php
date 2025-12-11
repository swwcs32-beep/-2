<?php
// dashboard.php — لوحة التحكم الرئيسية
session_start();

// التحقق من الخطوات السابقة قبل عرض الداشبورد
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['heirs_verified'])) {
    header('Location: heirs_check.php');
    exit;
}
if (empty($_SESSION['payment_done'])) {
    header('Location: payment.php');
    exit;
}

// بيانات تجريبية للمالك والورثة والأصول (محاكاة APIs)
$owner = [
    'name' => $_SESSION['user']['name'] ?? 'محمد بن عبد الله',
    'nid'  => $_SESSION['user']['nid'] ?? '1234567890',
];

// بيانات إضافية للعرض (رقم الصك + رقم العملية)
$txid   = $_SESSION['payment_txid'] ?? null;
$certNo = $_SESSION['heirs_cert_no'] ?? 'غير محدد';

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>منصة تركتي – لوحة التركة التجريبية</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  <header class="absher-header">
    <div class="header-brand">
      <div class="brand-mark">ت</div>
      <div class="brand-text">
        <span class="brand-title">خدمة تركتي</span>
        <span class="brand-subtitle">لوحة إدارة التركة – نموذج تجريبي</span>
      </div>
    </div>
    <div class="header-actions">
      <span class="user-chip">
        <span class="user-name"><?= htmlspecialchars($owner['name'], ENT_QUOTES, 'UTF-8') ?></span>
        <span class="user-nid">هوية: <?= htmlspecialchars($owner['nid'], ENT_QUOTES, 'UTF-8') ?></span>
      </span>
      <a href="logout.php" class="btn btn-ghost">تسجيل الخروج</a>
    </div>
  </header>

  <main class="main-container">

    <!-- شريط أعلى الداشبورد: الخطوات + زر التصدير -->
    <div class="top-actions no-print">
      <div class="stepper">
        <span class="step done">1. تسجيل الدخول</span>
        <span class="step done">2. التحقق من صك حصر الورثة</span>
        <span class="step done">3. دفع الرسوم</span>
        <span class="step active">4. عرض بيانات التركة</span>
      </div>
      <div class="no-print" style="text-align:left; margin-bottom:0.5rem;">
  <a href="report.php" target="_blank" class="btn btn-outline">
    فتح تقرير التركة الرسمي للطباعة
  </a>
</div>

    </div>

    <!-- تنبيه أن كل شيء تجريبي -->
    <div class="alert alert-info">
      تم التحقق من صك حصر الورثة رقم
      <strong><?= htmlspecialchars($certNo, ENT_QUOTES, 'UTF-8') ?></strong>
      والتأكد (تجريبيًا) من أن المستخدم الحالي أحد الورثة المخوّلين بالاطلاع على بيانات التركة.
      <?php if ($txid): ?>
        <br>تم تسجيل عملية دفع تجريبية برقم مرجع:
        <strong><?= htmlspecialchars($txid, ENT_QUOTES, 'UTF-8') ?></strong>.
      <?php endif; ?>
      <br>
      هذا النموذج يحاكي ربط منصة «تركتي» مع منصة ش وأبشر والجهات الحكومية والمالية،
      باستخدام بيانات تجريبية (Mock) فقط، دون أي تكامل حقيقي.
    </div>

    <!-- 1) بطاقة بيانات المالك -->
    <section class="grid-2">
      <div class="card">
        <h2 class="card-title">بيانات المالك (محاكاة من أبشر)</h2>
        <ul class="data-list">
          <li><span>الاسم الكامل:</span><strong><?= htmlspecialchars($owner['name'], ENT_QUOTES, 'UTF-8') ?></strong></li>
          <li><span>رقم الهوية:</span><strong><?= htmlspecialchars($owner['nid'], ENT_QUOTES, 'UTF-8') ?></strong></li>
          <li><span>الحالة:</span><strong>ملف تركة قيد المعالجة – تجريبي</strong></li>
        </ul>
        <p class="muted">
          يتم في النسخة الحقيقية جلب هذه البيانات مباشرة عبر تكامل آمن مع منصة ش وأبشر.
        </p>
      </div>

      <!-- 2) زر جلب بيانات الورثة -->
      <div class="card">
        <h2 class="card-title">بيانات الورثة (محاكاة من أبشر)</h2>
        <p class="muted">
          اضغط على الزر أدناه لمحاكاة جلب بيانات الورثة آلياً من أبشر.
        </p>
        <button id="btn-load-heirs" class="btn btn-primary">
          جلب بيانات الورثة (محاكاة)
        </button>

        <div id="heirs-section" class="mt" hidden>
          <table class="data-table">
            <thead>
              <tr>
                <th>الاسم</th>
                <th>صلة القرابة</th>
                <th>ملاحظة الذكاء الاصطناعي</th>
                <th>نسبة تقديرية (تجريبية)</th>
              </tr>
            </thead>
            <tbody id="heirs-table-body">
              <!-- يمتلئ عبر JavaScript -->
            </tbody>
          </table>
          <p class="muted">
            النِّسَب المعروضة هنا تجريبية، الغرض منها توضيح طريقة عمل محرك المواريث،
            وليست فتوى شرعية أو مرجعًا قانونيًا.
          </p>
        </div>
      </div>
    </section>

    <!-- 3) جلب بيانات الأصول من الجهات المختلفة -->
    <section class="card mt-large">
      <h2 class="card-title">جلب الأصول من الجهات الحكومية والمالية (محاكاة APIs)</h2>
      <p class="muted">
        كل بطاقة تمثل جهة مختلفة (كتابة العدل، البنوك، تداول، الزكاة والضريبة، وزارة التجارة، المرور).
        عند الضغط على الزر يتم تحميل بيانات تجريبية تمثل استدعاء واجهة برمجية حقيقية.
      </p>
      <!-- ✅ الإيضاح الجديد لطريقة احتساب القيم -->
      <p class="muted">
        يتم في هذا النموذج التجريبي تقدير قيم الأصول كالتالي (محاكاة فقط):
        <br>• <strong>العقارات:</strong> مساحة العقار × متوسط سعر المتر المربع بحسب «البورصة العقارية» الافتراضية.
        <br>• <strong>الأسهم والمحافظ الاستثمارية:</strong> عدد الأسهم × السعر الحالي للسهم في السوق المالية الافتراضية.
        <br>• <strong>المركبات:</strong> متوسط أسعار بيع مركبات مماثلة في منصة المرور الافتراضية، مع مراعاة سجل الحوادث.
      </p>

      <div class="grid-3">
        <div class="mini-card">
          <h3>كتابة العدل</h3>
          <p>صكوك وعقارات مملوكة للمالك.</p>
          <button class="btn btn-outline" data-source="justice">جلب بيانات العقارات</button>
          <div class="mini-card-body" id="assets-justice"></div>
        </div>

        <div class="mini-card">
          <h3>تداول / إيداع</h3>
          <p>الأسهم والمحافظ الاستثمارية.</p>
          <button class="btn btn-outline" data-source="tadawul">جلب بيانات الأسهم</button>
          <div class="mini-card-body" id="assets-tadawul"></div>
        </div>

        <div class="mini-card">
          <h3>البنوك المحلية</h3>
          <p>الحسابات البنكية والأرصدة.</p>
          <button class="btn btn-outline" data-source="banks">جلب بيانات الحسابات</button>
          <div class="mini-card-body" id="assets-banks"></div>
        </div>

        <div class="mini-card">
          <h3>الزكاة والضريبة</h3>
          <p>الأنشطة التجارية والتراخيص.</p>
          <button class="btn btn-outline" data-source="zatca">جلب بيانات الأنشطة</button>
          <div class="mini-card-body" id="assets-zatca"></div>
        </div>

        <div class="mini-card">
          <h3>وزارة التجارة</h3>
          <p>السجلات التجارية والشركات.</p>
          <button class="btn btn-outline" data-source="moc">جلب السجلات التجارية</button>
          <div class="mini-card-body" id="assets-moc"></div>
        </div>

        <div class="mini-card">
          <h3>المرور</h3>
          <p>المركبات المسجلة.</p>
          <button class="btn btn-outline" data-source="traffic">جلب بيانات المركبات</button>
          <div class="mini-card-body" id="assets-traffic"></div>
        </div>
      </div>
    </section>

    <!-- 4) حساب التركة بالذكاء الاصطناعي (محاكاة) -->
    <section class="card mt-large">
      <h2 class="card-title">حساب التركة باستخدام الذكاء الاصطناعي (محاكاة)</h2>
      <p class="muted">
        يقوم هذا القسم بحساب قيمة تقريبية للتركة بناءً على الأصول المحمّلة،
        ثم توزيعها على الورثة حسب نسب تجريبية، مع شرح نصي يقدمه «مساعد تركتي الذكي».
      </p>

      <button id="btn-calc" class="btn btn-primary">
        حساب التركة (نموذج تجريبي)
      </button>

      <div id="calc-section" class="mt" hidden>
        <h3>ملخص التركة</h3>
        <ul class="data-list" id="summary-list">
          <!-- تعبئة عبر JavaScript -->
        </ul>

        <h3 class="mt">توزيع تقديري على الورثة (تجريبي)</h3>
        <table class="data-table">
          <thead>
            <tr>
              <th>الوارث</th>
              <th>صلة القرابة</th>
              <th>النسبة الافتراضية</th>
              <th>القيمة التقريبية</th>
            </tr>
          </thead>
          <tbody id="dist-table-body">
            <!-- تعبئة عبر JavaScript -->
          </tbody>
        </table>

        <div class="ai-note mt">
          <h4>ملاحظة «مساعد تركتي الذكي»</h4>
          <p id="ai-explanation">
            <!-- نص توضيحي يتم إنشاؤه عبر JavaScript -->
          </p>
        </div>

        <p class="muted">
          هذه النتائج لأغراض العرض وشرح الفكرة فقط،
          ولا تُعتَبر مرجعًا شرعيًا أو قانونيًا، والمرجع النهائي يظل للمحاكم والجهات المختصة.
        </p>
      </div>
    </section>
  </main>

  <footer class="main-footer">
    <small> خدمة تركتي – نموذج أولي يحاكي هوية أبشر بصرياً فقط دون أي استخدام لشعارات أو بيانات حقيقية فريق الكلية التقنية التطبيقية بينبع  2025</small>  
</footer>
  <script src="assets/js/app.js"></script>
</body>
</html>
