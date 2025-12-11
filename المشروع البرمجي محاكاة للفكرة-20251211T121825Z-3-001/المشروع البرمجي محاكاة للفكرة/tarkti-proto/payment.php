<?php
// payment.php — دفع رسوم خدمة إعداد تقرير التركة (محاكاة)
session_start();
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['heirs_verified'])) {
    header('Location: heirs_check.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount   = 50; // قيمة تجريبية
    $method   = trim($_POST['method'] ?? '');
    $cardNo   = trim($_POST['card_no'] ?? '');
    $exp      = trim($_POST['exp'] ?? '');
    $cvv      = trim($_POST['cvv'] ?? '');

    if ($method === '' || $cardNo === '' || $exp === '' || $cvv === '') {
        $error = 'الرجاء إدخال جميع بيانات الدفع المطلوبة (تجريبية).';
    } else {
        // لا يوجد ربط فعلي مع بوابة دفع — مجرد محاكاة ناجحة
        $_SESSION['payment_done'] = true;
        $_SESSION['payment_txid'] = 'TK-' . date('YmdHis');

        header('Location: dashboard.php');
        exit;
    }
}

$user = $_SESSION['user'];
$certNo = $_SESSION['heirs_cert_no'] ?? 'غير محدد';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>منصة تركتي – دفع رسوم الخدمة (تجريبي)</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  <header class="absher-header">
    <div class="header-brand">
      <div class="brand-mark">ت</div>
      <div class="brand-text">
        <span class="brand-title">خدمة تركتي</span>
        <span class="brand-subtitle">دفع رسوم إعداد تقرير التركة – نموذج تجريبي</span>
      </div>
    </div>
    <div class="header-actions">
      <span class="user-chip">
        <span class="user-name"><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></span>
        <span class="user-nid">هوية: <?= htmlspecialchars($user['nid'], ENT_QUOTES, 'UTF-8') ?></span>
      </span>
      <a href="logout.php" class="btn btn-ghost">تسجيل الخروج</a>
    </div>
  </header>

  <main class="main-container">
    <div class="stepper">
      <span class="step done">1. تسجيل الدخول</span>
      <span class="step done">2. التحقق من صك حصر الورثة</span>
      <span class="step active">3. دفع الرسوم</span>
      <span class="step">4. عرض بيانات التركة</span>
    </div>

    <div class="card card-narrow">
      <h2 class="card-title">رسوم خدمة إعداد تقرير التركة (تجريبية)</h2>

      <ul class="data-list">
        <li><span>رقم صك حصر الورثة:</span><strong><?= htmlspecialchars($certNo, ENT_QUOTES, 'UTF-8') ?></strong></li>
        <li><span>نوع الخدمة:</span><strong>إعداد تقرير تركة رقمي شامل</strong></li>
        <li><span>قيمة الرسوم (تجريبية):</span><strong>50 ريال سعودي</strong></li>
      </ul>

      <p class="muted">
        هذه عملية دفع وهمية لأغراض العرض فقط،
        ولا يتم فيها أي خصم حقيقي أو تخزين لبيانات البطاقة.
      </p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <form method="post" class="form-grid">
        <div class="form-group">
          <label for="method">طريقة الدفع (تجريبية)</label>
          <select id="method" name="method">
            <option value="">اختر طريقة الدفع</option>
            <option value="mada">مدى</option>
            <option value="visa">Visa / MasterCard</option>
          </select>
        </div>

        <div class="form-group">
          <label for="card_no">رقم البطاقة</label>
          <input type="text" id="card_no" name="card_no" placeholder="XXXX XXXX XXXX XXXX">
        </div>

        <div class="form-group">
          <label for="exp">تاريخ الانتهاء</label>
          <input type="text" id="exp" name="exp" placeholder="MM/YY">
        </div>

        <div class="form-group">
          <label for="cvv">CVV</label>
          <input type="text" id="cvv" name="cvv" placeholder="XXX">
        </div>

        <button type="submit" class="btn btn-primary btn-full">
          إتمام الدفع (محاكاة)
        </button>
      </form>

      <p class="demo-note">
        * في النسخة الفعلية، يتم الربط مع بوابة دفع معتمدة، مع تشفير كامل للبيانات،
        وإصدار إيصال دفع رسمي ورقم عملية من مزود الخدمة.
      </p>
    </div>
  </main>

  <footer class="main-footer">
    <small> خدمة تركتي – نموذج أولي يحاكي هوية أبشر بصرياً فقط دون أي استخدام لشعارات أو بيانات حقيقية فريق الكلية التقنية التطبيقية بينبع  2025</small>  
</footer></body>
</html>
