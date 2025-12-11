<?php
// report.php — تقرير تركة رسمي للطباعة (نموذج تجريبي)
session_start();
date_default_timezone_set('Asia/Riyadh');

// نفس التحقق المستخدم في dashboard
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

$owner = [
    'name' => $_SESSION['user']['name'] ?? 'محمد بن عبد الله',
    'nid'  => $_SESSION['user']['nid'] ?? '1234567890',
];

$txid    = $_SESSION['payment_txid'] ?? null;
$certNo  = $_SESSION['heirs_cert_no'] ?? 'غير محدد';
$today   = date('Y-m-d');
$timeNow = date('H:i');

// نفس البيانات التجريبية المستخدمة في JavaScript لكن هنا بـ PHP للتقرير
$MOCK_HEIRS = [
    [
        'name'         => 'فاطمة بنت محمد',
        'relation'     => 'زوجة',
        'aiNote'       => 'تحصل الزوجة في أغلب الحالات على الثمن إذا وُجد فرع وارث.',
        'sharePercent' => 12.5,
    ],
    [
        'name'         => 'عبدالله بن محمد',
        'relation'     => 'ابن',
        'aiNote'       => 'الأبناء الذكور يأخذون الباقي تعصيبا مع البنات، للذكر مثل حظ الأنثيين.',
        'sharePercent' => 35,
    ],
    [
        'name'         => 'أحمد بن محمد',
        'relation'     => 'ابن',
        'aiNote'       => 'يشارك أخاه في الباقي بعد أصحاب الفروض.',
        'sharePercent' => 35,
    ],
    [
        'name'         => 'عائشة بنت محمد',
        'relation'     => 'ابنة',
        'aiNote'       => 'البنات يدخلن في الباقي مع الأبناء الذكور بنسبة أنثى واحدة مقابل ذكرين.',
        'sharePercent' => 17.5,
    ],
];

$MOCK_ASSETS = [
    'justice' => [
        ['name' => 'عقار سكني - فيلا بحي الندى',       'ref' => 'صك 123/45',        'value' => 1500000],
        ['name' => 'أرض زراعية - مزرعة الوادي',        'ref' => 'صك 987/22',        'value' => 800000],
    ],
    'tadawul' => [
        ['name' => 'أسهم شركة الاتصالات',              'ref' => 'رمز: STC',         'value' => 250000],
        ['name' => 'محفظة استثمارية متنوعة',           'ref' => 'محفظة رقم 112233', 'value' => 150000],
    ],
    'banks' => [
        ['name' => 'حساب جاري - بنك أ',                'ref' => 'حساب: ****5678',   'value' => 120000],
        ['name' => 'حساب ادخاري - بنك ب',              'ref' => 'حساب: ****9988',   'value' => 90000],
    ],
    'zatca' => [
        ['name' => 'منشأة فردية (محل تجاري)',          'ref' => 'رقم تسجيل: 3001234567', 'value' => 200000],
    ],
    'moc' => [
        ['name' => 'سجل تجاري - مؤسسة المقاولات',      'ref' => 'سجل: 1010123456',  'value' => 300000],
    ],
    'traffic' => [
        ['name' => 'مركبة - تويوتا لاندكروزر 2020',    'ref' => 'لوحة: أ ب ج 1234', 'value' => 180000],
    ],
];

// حساب إجمالي التركة
$totalEstate = 0;
foreach ($MOCK_ASSETS as $group) {
    foreach ($group as $asset) {
        $totalEstate += $asset['value'];
    }
}

// حساب توزيع الورثة
$heirsDistribution = [];
foreach ($MOCK_HEIRS as $h) {
    $shareValue = round(($totalEstate * $h['sharePercent']) / 100);
    $heirsDistribution[] = [
        'name'         => $h['name'],
        'relation'     => $h['relation'],
        'sharePercent' => $h['sharePercent'],
        'shareValue'   => $shareValue,
        'aiNote'       => $h['aiNote'],
    ];
}

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تقرير تركة رقمي – منصة تركتي (نموذج تجريبي)</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    body {
      background-color: #f3f4f6;
    }
    .report-wrapper {
      max-width: 900px;
      margin: 1.5rem auto;
      background-color: #ffffff;
      padding: 1.8rem 2rem;
      border-radius: 18px;
      box-shadow: 0 20px 60px rgba(15, 23, 42, 0.18);
    }
    .report-header-title {
      text-align: center;
      margin-bottom: 0.4rem;
    }
    .report-header-subtitle {
      text-align: center;
      color: #64748b;
      font-size: 0.9rem;
      margin-bottom: 0.6rem;
    }
    .report-meta {
      font-size: 0.85rem;
      color: #475569;
      margin-bottom: 1rem;
    }
    .report-meta span {
      display: inline-block;
      margin-left: 1rem;
    }
    .section-title {
      font-size: 1.05rem;
      margin-top: 1.2rem;
      margin-bottom: 0.4rem;
      border-right: 4px solid #0f7b3a;
      padding-right: 0.4rem;
    }
    .report-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 0.4rem;
      font-size: 0.9rem;
    }
    .report-table th,
    .report-table td {
      border: 1px solid #e2e8f0;
      padding: 0.35rem 0.5rem;
      vertical-align: top;
    }
    .report-table th {
      background-color: #f1f5f9;
      font-weight: 600;
    }
    .text-muted {
      color: #64748b;
      font-size: 0.85rem;
    }
    .print-actions {
      text-align: left;
      margin-top: 0.8rem;
    }
    .print-actions .btn {
      font-size: 0.85rem;
    }

    @media print {
      body {
        background-color: #ffffff;
      }
      .print-actions {
        display: none !important;
      }
      .report-wrapper {
        box-shadow: none;
        border-radius: 0;
        margin: 0;
        padding: 0.8cm 1cm;
      }
      .absher-header,
      .main-footer {
        display: none !important;
      }
    }
  </style>
</head>
<body onload="window.print()">
  <header class="absher-header no-print">
    <div class="header-brand">
      <div class="brand-mark">ت</div>
      <div class="brand-text">
        <span class="brand-title">خدمة تركتي</span>
        <span class="brand-subtitle">تقرير تركة رقمي – نموذج تجريبي</span>
      </div>
    </div>
  </header>

  <main class="report-wrapper">
    <h1 class="report-header-title">تقرير تركة رقمي (نموذج تجريبي)</h1>
    <div class="report-header-subtitle">
      هذا التقرير ناتج عن نموذج أولي لمنصة «تركتي» ويُستخدم لأغراض العرض فقط.
    </div>

    <div class="report-meta">
      <span>تاريخ إنشاء التقرير: <strong><?= htmlspecialchars($today, ENT_QUOTES, 'UTF-8') ?></strong></span>
      <span>الوقت: <strong><?= htmlspecialchars($timeNow, ENT_QUOTES, 'UTF-8') ?></strong></span><br>
      <span>رقم صك حصر الورثة: <strong><?= htmlspecialchars($certNo, ENT_QUOTES, 'UTF-8') ?></strong></span>
      <?php if ($txid): ?>
        <span>رقم عملية الدفع التجريبية: <strong><?= htmlspecialchars($txid, ENT_QUOTES, 'UTF-8') ?></strong></span>
      <?php endif; ?>
    </div>

    <!-- القسم 1: بيانات المالك -->
    <h2 class="section-title">أولاً: بيانات المالك (المورِّث)</h2>
    <table class="report-table">
      <tr>
        <th>الاسم الكامل</th>
        <td><?= htmlspecialchars($owner['name'], ENT_QUOTES, 'UTF-8') ?></td>
      </tr>
      <tr>
        <th>رقم الهوية الوطنية</th>
        <td><?= htmlspecialchars($owner['nid'], ENT_QUOTES, 'UTF-8') ?></td>
      </tr>
      <tr>
        <th>حالة الملف</th>
        <td>ملف تركة تجريبي لغرض توضيح فكرة المنصة.</td>
      </tr>
    </table>

    <!-- القسم 2: بيانات الورثة -->
    <h2 class="section-title">ثانيًا: بيانات الورثة (محاكاة بيانات أبشر)</h2>
    <table class="report-table">
      <thead>
        <tr>
          <th>الاسم</th>
          <th>صلة القرابة</th>
          <th>ملاحظة النظام الذكي</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($MOCK_HEIRS as $h): ?>
          <tr>
            <td><?= htmlspecialchars($h['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($h['relation'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($h['aiNote'], ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p class="text-muted">
      * تم توليد هذه القائمة بصورة تجريبية، وفي النسخة الفعلية يتم جلب بيانات الورثة مباشرة من منصة ش وأبشر
      بعد التحقق من صك حصر الورثة، ومطابقة هوية المستخدم مع الورثة المصرّح لهم.
    </p>

    <!-- القسم 3: الأصول حسب الجهة -->
    <h2 class="section-title">ثالثًا: الأصول المجمّعة من الجهات الحكومية والمالية (محاكاة APIs)</h2>

    <?php
      $sourceTitles = [
        'justice' => 'كتابة العدل – العقارات والصكوك',
        'tadawul' => 'تداول / إيداع – الأسهم والمحافظ الاستثمارية',
        'banks'   => 'البنوك المحلية – الحسابات والأرصدة',
        'zatca'   => 'الزكاة والضريبة – الأنشطة التجارية والتراخيص',
        'moc'     => 'وزارة التجارة – السجلات التجارية',
        'traffic' => 'الإدارة العامة للمرور – المركبات المسجلة',
      ];
    ?>

    <?php foreach ($MOCK_ASSETS as $key => $assets): ?>
      <h3 style="margin-top:0.8rem; font-size:0.95rem;">
        <?= htmlspecialchars($sourceTitles[$key] ?? $key, ENT_QUOTES, 'UTF-8') ?>
      </h3>
      <table class="report-table">
        <thead>
          <tr>
            <th>الأصل</th>
            <th>المرجع / الوصف</th>
            <th>القيمة التقديرية (ريال)</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $groupTotal = 0;
            foreach ($assets as $a):
              $groupTotal += $a['value'];
          ?>
            <tr>
              <td><?= htmlspecialchars($a['name'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($a['ref'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= number_format($a['value'], 0, '.', ',') ?></td>
            </tr>
          <?php endforeach; ?>
          <tr>
            <th colspan="2">إجمالي هذه الجهة</th>
            <th><?= number_format($groupTotal, 0, '.', ',') ?> ريال</th>
          </tr>
        </tbody>
      </table>
    <?php endforeach; ?>

    <!-- ✅ الإيضاح الجديد لطريقة التقييم -->
    <p class="text-muted">
      * القيم أعلاه تقديرية لغرض العرض فقط، وتم احتسابها في هذا النموذج التجريبي وفق الآتي:
      <br>– <strong>العقارات:</strong> مساحة العقار × متوسط سعر المتر المربع بحسب «البورصة العقارية» الافتراضية.
      <br>– <strong>الأسهم والمحافظ الاستثمارية:</strong> عدد الأسهم × السعر الحالي للسهم في السوق المالية الافتراضية.
      <br>– <strong>المركبات:</strong> متوسط أسعار بيع مركبات مماثلة في منصة المرور الافتراضية، مع مراعاة سجل الحوادث.
      <br>ويمكن في النسخة الفعلية ربط النظام بأسعار السوق الفعلية ومصادر التقييم الرسمية لكل نوع من الأصول.
    </p>

    <!-- القسم 4: ملخص التركة -->
    <h2 class="section-title">رابعًا: ملخص التركة</h2>
    <table class="report-table">
      <tr>
        <th>إجمالي قيمة الأصول التقديرية</th>
        <td><?= number_format($totalEstate, 0, '.', ',') ?> ريال سعودي (تجريبي)</td>
      </tr>
      <tr>
        <th>عدد الجهات المصدِّرة للبيانات</th>
        <td><?= count($MOCK_ASSETS) ?> جهات</td>
      </tr>
      <tr>
        <th>عدد الورثة المشاركين في هذا النموذج</th>
        <td><?= count($MOCK_HEIRS) ?> ورثة</td>
      </tr>
    </table>

    <!-- القسم 5: توزيع تقديري للتركة -->
    <h2 class="section-title">خامسًا: توزيع تقديري للتركة بين الورثة (نموذج تجريبي)</h2>
    <table class="report-table">
      <thead>
        <tr>
          <th>اسم الوارث</th>
          <th>صلة القرابة</th>
          <th>النسبة الافتراضية</th>
          <th>القيمة التقريبية من التركة</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($heirsDistribution as $d): ?>
          <tr>
            <td><?= htmlspecialchars($d['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($d['relation'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= rtrim(rtrim(number_format($d['sharePercent'], 2, '.', ''), '0'), '.') ?>%</td>
            <td><?= number_format($d['shareValue'], 0, '.', ',') ?> ريال</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="ai-note" style="margin-top:0.7rem;">
      <h4>ملاحظة «مساعد تركتي الذكي» (تجريبي)</h4>
      <p class="text-muted" style="margin:0;">
        قام هذا النموذج بحساب قيمة تقريبية للتركة بالاعتماد على الأصول التجريبية
        المجمّعة من الجهات المختلفة، ثم طبَّق نسبًا افتراضية مستوحاة من قواعد المواريث الشرعية
        لتوضيح الفكرة التقنية فقط. في النسخة الفعلية سيتم الاعتماد على
        محرك مواريث شرعي معتمد، يأخذ في الاعتبار الديون والوصايا والحالات الخاصة،
        على أن يكون المرجع النهائي دائمًا للمحاكم والجهات المختصة.
      </p>
    </div>

    <!-- القسم 6: تنبيه قانوني -->
    <h2 class="section-title">سادسًا: تنبيه وبيان مهم</h2>
    <p class="text-muted">
      هذا التقرير جزء من نموذج أولي تجريبي لمنصة «تركتي»، ولا يمثل مستندًا رسميًا
      أو سندًا نظاميًا أو شرعيًا، ولا يجوز الاعتماد عليه في أي دعاوى قضائية
      أو معاملات مالية حقيقية. الغرض الوحيد منه هو توضيح الفكرة التقنية وآلية
      التكامل المحتملة مع الجهات الحكومية والمالية، وكيف يمكن للذكاء الاصطناعي
      دعم إجراءات حصر التركة وتوزيعها.
    </p>

    <div class="print-actions no-print">
      <button type="button" class="btn btn-outline" onclick="window.print();">
        إعادة طباعة التقرير
      </button>
      <a href="dashboard.php" class="btn btn-primary">
        الرجوع إلى لوحة التركة
      </a>
    </div>
  </main>

  <footer class="main-footer">
    <small> خدمة تركتي – نموذج أولي يحاكي هوية أبشر بصرياً فقط دون أي استخدام لشعارات أو بيانات حقيقية فريق الكلية التقنية التطبيقية بينبع  2025</small>  
</footer></body>
</html>
