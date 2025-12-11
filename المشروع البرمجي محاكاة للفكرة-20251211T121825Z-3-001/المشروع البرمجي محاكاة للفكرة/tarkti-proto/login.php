<?php
// login.php — محاكاة تسجيل الدخول عبر منصة ش/أبشر
session_start();

// معالجة النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nid  = trim($_POST['nid'] ?? '');
    $otp  = trim($_POST['otp'] ?? '');

    // في النموذج الأولي نقبل أي بيانات غير فارغة
    if ($nid !== '' && $otp !== '') {
        $_SESSION['user'] = [
            'nid'  => $nid,
            'name' => 'محمد بن عبد الله', // اسم تجريبي
        ];
        // ✅ بدل dashboard.php نذهب أولاً للتحقق من الصك
        header('Location: heirs_check.php');
        exit;
    } else {
        $error = 'الرجاء إدخال رقم الهوية الوطنية ورمز التحقق (تجريبي).';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>منصة تركتي – تسجيل الدخول التجريبي</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  <header class="absher-header">
    <div class="header-brand">
      <div class="brand-mark">ت</div>
      <div class="brand-text">
        <span class="brand-title">خدمة تركتي</span>
        <span class="brand-subtitle">محاكاة تسجيل الدخول عبر منصة ش</span>
      </div>
    </div>
  </header>

  <main class="main-container">
    <!-- مؤشّر خطوات بسيط (اختياري) -->
    <div class="stepper">
      <span class="step active">1. تسجيل الدخول</span>
      <span class="step">2. التحقق من صك حصر الورثة</span>
      <span class="step">3. دفع الرسوم</span>
      <span class="step">4. عرض بيانات التركة</span>
    </div>

    <div class="card card-narrow">
      <h2 class="card-title">تسجيل الدخول (نموذج تجريبي)</h2>
      <p class="muted">
        هذه الصفحة تحاكي عملية الدخول عبر منصة ش وأبشر لأغراض العرض فقط،
        ولا تتصل فعليًا بأي جهة رسمية أو بيانات حقيقية.
      </p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <form method="post" class="form-grid">
        <div class="form-group">
          <label for="nid">رقم الهوية الوطنية</label>
          <input type="text" id="nid" name="nid" required placeholder="1XXXXXXXXX">
        </div>

        <div class="form-group">
          <label for="otp">رمز التحقق (OTP) – تجريبي</label>
          <input type="text" id="otp" name="otp" required placeholder="1234">
        </div>

        <button type="submit" class="btn btn-primary btn-full">
          دخول (محاكاة)
        </button>
      </form>

      <p class="demo-note">
        * في هذا النموذج نقبل أي رقم هوية وأي رمز تحقق، لغرض استعراض الواجهة فقط.
      </p>
    </div>
  </main>

   <footer class="main-footer">
    <small> خدمة تركتي – نموذج أولي يحاكي هوية أبشر بصرياً فقط دون أي استخدام لشعارات أو بيانات حقيقية فريق الكلية التقنية التطبيقية بينبع  2025</small>  
</footer></body>
</html>
