<?php
// heirs_check.php — التحقق من وجود صك حصر الورثة وإقرار أن المستخدم أحد الورثة (محاكاة)
session_start();
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $certNo   = trim($_POST['cert_no'] ?? '');
    $isHeir   = isset($_POST['im_heir']);

    if ($certNo === '') {
        $error = 'الرجاء إدخال رقم صك حصر الورثة.';
    } elseif (!$isHeir) {
        $error = 'الرجاء الإقرار بأنك أحد الورثة المذكورين في الصك.';
    } else {
        // في النسخة الفعلية سيتم التحقق من الصك ومن أن رقم الهوية ضمن الورثة
        // هنا مجرد محاكاة:
        $_SESSION['heirs_cert_no']  = $certNo;
        $_SESSION['heirs_verified'] = true;

        header('Location: payment.php');
        exit;
    }
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>منصة تركتي – التحقق من صك حصر الورثة</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  <header class="absher-header">
    <div class="header-brand">
      <div class="brand-mark">ت</div>
      <div class="brand-text">
        <span class="brand-title">خدمة تركتي</span>
        <span class="brand-subtitle">التحقق من صك حصر الورثة – نموذج تجريبي</span>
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
      <span class="step active">2. التحقق من صك حصر الورثة</span>
      <span class="step">3. دفع الرسوم</span>
      <span class="step">4. عرض بيانات التركة</span>
    </div>

    <div class="card card-narrow">
      <h2 class="card-title">التحقق من أهلية الوصول إلى بيانات التركة</h2>
      <p class="muted">
        قبل عرض تفاصيل الأصول والورثة، يجب التحقق من:
        <br>1) وجود صك حصر ورثة.  
        <br>2) أن المستخدم الحالي هو أحد الورثة المذكورين في الصك (محاكاة).
      </p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <form method="post" class="form-grid">
        <div class="form-group">
          <label for="cert_no">رقم صك حصر الورثة</label>
          <input type="text" id="cert_no" name="cert_no" required placeholder="مثال: 123456789/44/ق">
        </div>

        <div class="form-group">
          <label class="checkbox-label">
            <input type="checkbox" name="im_heir" value="1">
            <span>أقرّ أنني أحد الورثة المخولين بالاطلاع على تفاصيل هذه التركة.</span>
          </label>
        </div>

        <button type="submit" class="btn btn-primary btn-full">
          التحقق والمتابعة (محاكاة)
        </button>
      </form>

      <p class="demo-note">
        * في النسخة الحقيقية، سيتم التحقق آلياً من رقم الصك، ومطابقة رقم الهوية مع قائمة الورثة
        عبر تكامل آمن مع وزارة العدل ومنصة ش.<br>
        * في هذا النموذج، يتم قبول المدخلات لأغراض العرض فقط.
      </p>
    </div>
  </main>

   <footer class="main-footer">
    <small> خدمة تركتي – نموذج أولي يحاكي هوية أبشر بصرياً فقط دون أي استخدام لشعارات أو بيانات حقيقية فريق الكلية التقنية التطبيقية بينبع  2025</small>  
</footer></body>
</html>
