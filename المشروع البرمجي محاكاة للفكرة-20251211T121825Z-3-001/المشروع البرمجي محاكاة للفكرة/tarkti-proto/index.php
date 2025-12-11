<?php
// index.php — الصفحة الرئيسية التعريفية مع الدخول للخدمة
session_start();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>منصة تركتي – نموذج أولي</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="landing-body">
  <header class="absher-header">
    <div class="header-brand">
      <div class="brand-mark">ت</div>
      <div class="brand-text">
        <span class="brand-title">خدمة تركتي</span>
        <span class="brand-subtitle">نموذج أولي — محاكاة هوية أبشر</span>
      </div>
    </div>
    <div class="header-actions">
      <a href="login.php" class="btn btn-ghost">
        الدخول للخدمة التجريبية
      </a>
    </div>
  </header>

  <main class="landing-main">
    <!-- 💠 القسم 1: الهيرو (الفكرة الأساسية + زر الدخول) -->
    <section class="landing-card">
      <h1>خدمة «تركتي» لحصر التركة وتوزيعها رقمياً</h1>
      <p>
        نموذج أولي لخدمة رقمية تساعد الورثة على حصر أصول التركة وربطها
        بالجهات الحكومية والمالية (كتابة العدل، البنوك، تداول، المرور، وزارة التجارة، الزكاة والضريبة)
        مع استخدام الذكاء الاصطناعي في حساب الأنصبة الشرعية وإصدار تقرير تركة رقمي.
      </p>
      <p class="muted" style="margin-top:0.3rem;">
        جميع البيانات في هذه النسخة تجريبية (Mock) لأغراض العرض وإثبات الفكرة فقط،
        ولا يوجد أي ربط حقيقي مع الأنظمة أو قواعد البيانات الفعلية.
      </p>
      <div style="margin-top:1.2rem; display:flex; flex-wrap:wrap; gap:0.75rem;">
        <a href="login.php" class="btn btn-primary btn-lg">
          بدء التجربة (محاكاة تسجيل الدخول عبر منصة ش)
        </a>
        <a href="#about" class="btn btn-outline">
          التعرّف على فكرة الخدمة
        </a>
      </div>
    </section>

    <!-- 💠 القسم 2: ماذا نحل؟ (المشكلة / الحل / الأثر) -->
    <section id="about" class="mt-large">
      <h2 class="card-title" style="margin-bottom:0.6rem;">لماذا «تركتي»؟</h2>
      <p class="muted" style="margin-bottom:0.9rem;">
        الخدمة تستلهم من واقع إجراءات التركة الحالية، وتحوّلها من رحلة يدوية معقّدة
        إلى رحلة رقمية متكاملة وسهلة الفهم للورثة والجهات.
      </p>

      <div class="grid-3">
        <div class="card">
          <h3 class="card-title">المشكلة الحالية</h3>
          <p class="muted">
            • تشتّت بيانات التركة بين عدة جهات (كتابة العدل، البنوك، تداول، المرور… إلخ).<br>
            • تأخر في حصر الأصول ومعرفة كامل الثروة المتروكة.<br>
            • غياب صورة موحدة للأصول والالتزامات، مما يزيد فرص النزاعات العائلية.
          </p>
        </div>

        <div class="card">
          <h3 class="card-title">الفكرة / الحل</h3>
          <p class="muted">
            • منصة واحدة تربط هوية المورِّث والورثة عبر منصة ش و«أبشر» (محاكاة).<br>
            • استدعاء الأصول آليًا من الجهات المختلفة عبر واجهات برمجية (APIs) تجريبية.<br>
            • استخدام محرك ذكاء اصطناعي لحساب الأنصبة وفق قواعد المواريث الشرعية وإنتاج تقرير واضح.
          </p>
        </div>

        <div class="card">
          <h3 class="card-title">الأثر المتوقع</h3>
          <p class="muted">
            • تسريع إجراءات حصر التركة وتوفير وقت الورثة والجهات.<br>
            • زيادة الشفافية وتقليل سوء الفهم والنزاعات.<br>
            • تحريك الأصول المجمدة وإعادتها لدورة الاقتصاد بطريقة منظمة.
          </p>
        </div>
      </div>
    </section>

    <!-- 💠 القسم 3: رحلة المستخدم في الخدمة (الخطوات) -->
    <section class="mt-large">
      <h2 class="card-title" style="margin-bottom:0.4rem;">رحلة المستخدم في خدمة «تركتي» (النموذج التجريبي)</h2>
      <p class="muted" style="margin-bottom:0.8rem;">
        هذه الخطوات تمثل ما يراه المستخدم في النموذج الأولي الحالي، مع محاكاة للتكاملات والرسوم.
      </p>

      <div class="grid-4" style="display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:1rem;">
        <div class="card" style="padding:0.9rem 1rem;">
          <h3 class="card-title" style="font-size:0.95rem;">1. تسجيل الدخول عبر منصة ش (محاكاة)</h3>
          <p class="muted">
            إدخال رقم الهوية ورمز تحقق تجريبي لمحاكاة الدخول الآمن وربط الهوية بحساب الخدمة.
          </p>
        </div>
        <div class="card" style="padding:0.9rem 1rem;">
          <h3 class="card-title" style="font-size:0.95rem;">2. التحقق من صك حصر الورثة</h3>
          <p class="muted">
            إدخال رقم صك حصر الورثة، مع إقرار أن المتقدِّم أحد الورثة المصرّح لهم بالاطلاع على بيانات التركة (محاكاة).
          </p>
        </div>
        <div class="card" style="padding:0.9rem 1rem;">
          <h3 class="card-title" style="font-size:0.95rem;">3. دفع رسوم خدمة التقرير</h3>
          <p class="muted">
            نموذج دفع تجريبي يحاكي ربط الخدمة ببوابة دفع إلكترونية لإصدار تقرير التركة الرقمي.
          </p>
        </div>
        <div class="card" style="padding:0.9rem 1rem;">
          <h3 class="card-title" style="font-size:0.95rem;">4. لوحة التركة وتقرير PDF</h3>
          <p class="muted">
            عرض بيانات المالك والورثة، الأصول من الجهات المختلفة، حسابات تقديرية، وإمكانية تصدير تقرير التركة.
          </p>
        </div>
      </div>
    </section>

    <!-- 💠 القسم 4: من أين تأتي البيانات وكيف تُقدّر القيم؟ -->
    <section class="mt-large">
      <h2 class="card-title" style="margin-bottom:0.4rem;">مصادر البيانات ومحاكاة تقدير القيم</h2>
      <p class="muted" style="margin-bottom:0.8rem;">
        النموذج يوضح كيف يمكن للمنصة أن تتكامل مع الجهات المختلفة لحصر التركة، مع محاكاة لطريقة
        تقدير القيم المالية للأصول:
      </p>

      <div class="grid-3">
        <div class="card">
          <h3 class="card-title">العقارات والصكوك</h3>
          <p class="muted">
            • مصدر البيانات (محاكاة): كتابة العدل / البورصة العقارية.<br>
            • طريقة التقدير: مساحة العقار × متوسط سعر المتر المربع وفق مؤشرات «بورصة عقارية» افتراضية
            تظهر في الواجهة على شكل قيم تقريبية.
          </p>
        </div>

        <div class="card">
          <h3 class="card-title">الأسهم والمحافظ</h3>
          <p class="muted">
            • مصدر البيانات (محاكاة): شركة إيداع والسوق المالية (تداول).<br>
            • طريقة التقدير: عدد الأسهم × السعر اللحظي الافتراضي للسهم في السوق،
            مع تجميع المحافظ الاستثمارية في إجمالي واحد للتركة.
          </p>
        </div>

        <div class="card">
          <h3 class="card-title">المركبات وبقية الأصول</h3>
          <p class="muted">
            • مصدر البيانات (محاكاة): منصة المرور، وزارة التجارة، الزكاة والضريبة، البنوك.<br>
            • المركبات: متوسط أسعار بيع السيارات المشابهة في منصة المرور الافتراضية
            مع مراعاة سجل الحوادث.<br>
            • الحسابات البنكية والأنشطة: قيم تقريبية تمثّل أرصدة وسجل نشاط تجاري.
          </p>
        </div>
      </div>
    </section>

    <!-- 💠 القسم 5: التقنيات المستخدمة في النموذج الأولي -->
    <section class="mt-large">
      <h2 class="card-title" style="margin-bottom:0.4rem;">التقنيات المستخدمة في النموذج الأولي</h2>
      <p class="muted" style="margin-bottom:0.8rem;">
        يعتمد هذا النموذج على تقنيات بسيطة يمكن تطويرها لاحقًا إلى بنية إنتاجية متكاملة.
      </p>

      <div class="grid-2" style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem;">
        <div class="card">
          <h3 class="card-title">الواجهة والتجربة</h3>
          <p class="muted">
            • HTML / CSS / JavaScript بهوية قريبة من النمط الحكومي.<br>
            • تصميم يدعم اللغة العربية (RTL) وخط «Cairo».<br>
            • صفحات: تسجيل الدخول، التحقق من الصك، الدفع، لوحة التركة، تقرير للطباعة (PDF).
          </p>
        </div>
        <div class="card">
          <h3 class="card-title">الخلفية ومحرك الذكاء الاصطناعي</h3>
          <p class="muted">
            • PHP + جلسات (Sessions) لحفظ حالة المستخدم والخطوات.<br>
            • بيانات تجريبية تمثّل استدعاء واجهات برمجية من الجهات المختلفة.<br>
            • منطق مبسّط لمحرك مواريث تجريبي لتوزيع التركة وتوليد شرح نصي للورثة.
          </p>
        </div>
      </div>
    </section>

    <!-- 💠 زر ختامي للدخول للخدمة -->
    <section class="mt-large" style="text-align:center;">
      <h2 class="card-title" style="margin-bottom:0.4rem;">تجربة النموذج الأولي لخدمة «تركتي»</h2>
      <p class="muted" style="margin-bottom:0.9rem;">
        يمكنك الآن الدخول إلى النموذج واستعراض رحلة الخدمة من تسجيل الدخول وحتى إصدار تقرير التركة التجريبي.
      </p>
      <a href="login.php" class="btn btn-primary btn-lg">
        الدخول إلى الخدمة التجريبية
      </a>
    </section>
  </main>

  <footer class="main-footer">
    <small>
      خدمة تركتي – نموذج أولي يحاكي هوية أبشر بصرياً فقط دون أي استخدام لشعارات أو بيانات حقيقية
      – فريق الكلية التقنية التطبيقية بينبع 2025
    </small>
  </footer>
</body>
</html>
