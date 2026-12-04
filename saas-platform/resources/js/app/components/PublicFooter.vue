<template>
  <footer class="site-footer">
    <div class="footer-inner">
      <div class="footer-brand">
        <h3>منوساز دیجیتال</h3>
        <p>پلتفرم یکپارچه ساخت منوی آنلاین و QR برای رستوران‌ها، کافه‌ها و مجموعه‌های غذایی با ۱۶ قالب استاندارد و کنترل کامل از پنل مدیریت.</p>
      </div>

      <div class="footer-col">
        <h4>دسترسی سریع</h4>
        <ul>
          <li><router-link to="/themes">گالری و دمو قالب‌ها</router-link></li>
          <li><a href="/#features">امکانات سامانه</a></li>
          <li><a href="/#how-it-works">مراحل راه‌اندازی</a></li>
          <li><a href="/#pricing">تعرفه‌ها و پلن‌ها</a></li>
          <li><a href="/#faq">سوالات متداول</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>شروع و مدیریت</h4>
        <ul>
          <li><router-link to="/register">ثبت‌نام و ساخت منو</router-link></li>
          <li><router-link to="/login">ورود به پنل رستوران</router-link></li>
          <li><router-link to="/demo/theme-14">دموی قالب سنتی ایرانی</router-link></li>
          <li><router-link to="/demo/theme-04">دموی قالب کافه مدرن</router-link></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© {{ new Date().getFullYear() }} منوساز دیجیتال — تمامی حقوق محفوظ است.</span>
      <span>پشتیبانی‌شده با موتور رندر اختصاصی قالب‌های منو</span>
    </div>
  </footer>
</template>

<style scoped lang="scss">
.site-footer {
  background: #0b1120;
  color: #cbd5e1;
  padding: 52px 24px 24px;
  border-top: 1px solid #1e293b;
}

.footer-inner {
  max-width: 1240px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 2fr 1fr 1fr;
  gap: 36px;
  @media (max-width: 800px) { grid-template-columns: 1fr; gap: 24px; }
}

.footer-brand {
  h3 { color: #fff; font-size: 18px; margin-bottom: 10px; }
  p { font-size: 13.5px; color: #94a3b8; max-width: 440px; line-height: 1.8; }
}

.footer-col {
  h4 { color: #f8fafc; font-size: 14.5px; margin-bottom: 12px; }
  ul { list-style: none; display: flex; flex-direction: column; gap: 8px; }
  a { text-decoration: none; color: #94a3b8; font-size: 13.5px; &:hover { color: #fff; } }
}

.footer-bottom {
  max-width: 1240px;
  margin: 34px auto 0;
  padding-top: 18px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 10px;
  font-size: 12.5px;
  color: #64748b;
}
</style>
