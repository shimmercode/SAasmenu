<template>
  <div class="landing-page" dir="rtl" lang="fa">
    <PublicHeader />

    <!-- Hero -->
    <section class="hero-section">
      <div class="hero-grid">
        <div class="hero-copy">
          <span class="hero-badge">پلتفرم حرفه‌ای منوی دیجیتال و QR بدون نیاز به کدنویسی</span>
          <h1>منوی دیجیتال اختصاصی رستوران و کافه خود را در چند دقیقه بسازید</h1>
          <p class="hero-lead">
            پیش از ثبت‌نام، دموی زنده همه قالب‌های واقعی را روی موبایل و دسکتاپ بررسی کنید؛ هر زمان خواستید قیمت‌ها و موجودی را لحظه‌ای تغییر دهید و کد QR اختصاصی میزها را دریافت کنید.
          </p>

          <div class="hero-ctas">
            <router-link to="/themes" class="btn-primary-lg">
              <Eye :size="18" /> مشاهده دمو قالب‌ها
            </router-link>
            <router-link :to="auth.isLoggedIn ? '/dashboard' : '/register'" class="btn-secondary-lg">
              {{ auth.isLoggedIn ? 'ورود به داشبورد' : 'ساخت منوی رایگان' }}
            </router-link>
          </div>

          <div class="hero-facts">
            <span><CheckCircle2 :size="16" /> مشاهده رایگان دموها بدون ورود</span>
            <span><CheckCircle2 :size="16" /> کد QR آماده چاپ و دانلود</span>
            <span><CheckCircle2 :size="16" /> تغییر قالب در هر لحظه</span>
          </div>
        </div>

        <div class="hero-mockup-wrap">
          <div class="mockup-controls">
            <span class="mockup-label">پیش‌نمایش زنده واقعی:</span>
            <button
              v-for="m in heroSamples"
              :key="m.slug"
              type="button"
              :class="['sample-pill', { active: activeHeroSlug === m.slug }]"
              @click="activeHeroSlug = m.slug"
            >
              {{ m.label }}
            </button>
          </div>
          <div class="phone-frame">
            <div class="phone-notch"></div>
            <iframe
              :src="`/demo/${activeHeroSlug}/render`"
              title="پیش‌نمایش زنده منوی دیجیتال روی موبایل"
              loading="eager"
            ></iframe>
          </div>
          <div class="mockup-foot">
            <router-link :to="`/demo/${activeHeroSlug}`" class="mockup-link">
              باز کردن دموی کامل این قالب ←
            </router-link>
          </div>
        </div>
      </div>
    </section>

    <!-- Theme Showcase -->
    <section id="themes-showcase" class="section-block section-light">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="section-eyebrow">گالری زنده قالب‌ها</span>
            <h2>قالب متناسب با سبک رستوران یا کافه خود را انتخاب کنید</h2>
            <p>تمامی قالب‌های زیر از موتور رندر واقعی سیستم بارگذاری می‌شوند و قابل تست پیش از ثبت‌نام هستند.</p>
          </div>
          <router-link to="/themes" class="btn-outline-lg">مشاهده همه قالب‌ها ({{ formatFaNumber(themes.length) }})</router-link>
        </div>

        <div v-if="themesLoading" class="state-box">در حال بارگذاری قالب‌های فعال...</div>
        <div v-else-if="featuredThemes.length === 0" class="state-box">در حال حاضر قالب فعالی در سیستم ثبت نشده است.</div>

        <div v-else class="themes-grid">
          <article v-for="t in featuredThemes" :key="t.slug" class="theme-card">
            <router-link :to="`/demo/${t.slug}`" class="theme-thumb">
              <img v-if="t.preview_image" :src="t.preview_image" :alt="t.name" loading="lazy">
              <div v-else class="thumb-fallback">{{ t.slug }}</div>
              <span class="cat-badge">{{ t.category }}</span>
            </router-link>
            <div class="theme-body">
              <h3>{{ t.name }}</h3>
              <p>{{ t.description }}</p>
              <div class="theme-actions">
                <router-link :to="`/demo/${t.slug}`" class="btn-demo">مشاهده دمو</router-link>
                <button type="button" class="btn-use" @click="chooseTheme(t.slug)">انتخاب این قالب</button>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section id="features" class="section-block">
      <div class="container">
        <div class="center-head">
          <span class="section-eyebrow">امکانات واقعی پلتفرم</span>
          <h2>هر آنچه برای مدیریت منوی آنلاین نیاز دارید</h2>
          <p>ابزارهای پیاده‌سازی‌شده و آماده استفاده برای رستوران‌ها، کافه‌ها و مجموعه‌های غذایی</p>
        </div>

        <div class="features-grid">
          <div v-for="f in features" :key="f.title" class="feature-card">
            <div class="icon-box"><component :is="f.icon" :size="22" /></div>
            <h3>{{ f.title }}</h3>
            <p>{{ f.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="section-block section-dark">
      <div class="container">
        <div class="center-head dark">
          <span class="section-eyebrow">مسیر ساده راه‌اندازی</span>
          <h2>از انتخاب قالب تا چاپ کد QR در ۵ گام</h2>
          <p>بدون نیاز به نصب نرم‌افزار یا دانش فنی؛ همه‌چیز تحت وب و فارسی</p>
        </div>

        <div class="steps-grid">
          <div v-for="(step, idx) in steps" :key="step.title" class="step-card">
            <div class="step-num">{{ formatFaNumber(idx + 1) }}</div>
            <h3>{{ step.title }}</h3>
            <p>{{ step.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Pricing -->
    <section id="pricing" class="section-block section-light">
      <div class="container">
        <div class="center-head">
          <span class="section-eyebrow">تعرفه‌ها و پلن‌ها</span>
          <h2>شفاف، منعطف و متناسب با اندازه مجموعه شما</h2>
          <p>اطلاعات تعرفه‌ها به‌صورت مستقیم از تنظیمات پلن‌های فعال پلتفرم خوانده می‌شود.</p>

          <div class="billing-toggle">
            <button type="button" :class="{ active: billingCycle === 'monthly' }" @click="billingCycle = 'monthly'">پرداخت ماهانه</button>
            <button type="button" :class="{ active: billingCycle === 'yearly' }" @click="billingCycle = 'yearly'">پرداخت سالانه</button>
          </div>
        </div>

        <div v-if="plansLoading" class="state-box">در حال دریافت تعرفه‌ها از سرور...</div>
        <div v-else-if="plans.length === 0" class="state-box">
          در حال حاضر پلن عمومی فعالی تعریف نشده است. می‌توانید پس از ثبت‌نام وضعیت اشتراک را بررسی کنید.
        </div>

        <div v-else class="plans-grid">
          <article v-for="plan in plans" :key="plan.id" :class="['plan-card', { popular: plan.is_popular }]">
            <span v-if="plan.is_popular" class="pop-badge">پیشنهاد ویژه</span>
            <h3>{{ plan.name }}</h3>
            <p class="plan-desc">{{ plan.description }}</p>

            <div class="plan-price">
              <template v-if="planPrice(plan) === 0">
                <strong>رایگان</strong>
              </template>
              <template v-else>
                <strong>{{ formatMoney(planPrice(plan)) }}</strong>
                <span>/ {{ billingCycle === 'monthly' ? 'ماهانه' : 'سالانه' }}</span>
              </template>
            </div>

            <ul class="plan-features">
              <li v-for="(feat, i) in parseJsonList(plan.features)" :key="i">
                <CheckCircle2 :size="15" /> {{ feat }}
              </li>
            </ul>

            <button type="button" class="btn-plan" @click="startWithPlan(plan)">
              {{ planPrice(plan) === 0 ? 'شروع رایگان' : 'انتخاب این پلن' }}
            </button>
          </article>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="section-block">
      <div class="container faq-container">
        <div class="center-head">
          <span class="section-eyebrow">سوالات متداول</span>
          <h2>پاسخ به پرسش‌های رایج قبل از شروع</h2>
        </div>

        <div class="faq-list">
          <div v-for="(item, idx) in faqs" :key="idx" class="faq-item">
            <button type="button" class="faq-q" @click="openFaq = openFaq === idx ? null : idx">
              <span>{{ item.q }}</span>
              <ChevronDown :size="18" :class="{ rotated: openFaq === idx }" />
            </button>
            <div v-if="openFaq === idx" class="faq-a">{{ item.a }}</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Final CTA -->
    <section class="final-cta">
      <div class="container final-inner">
        <h2>آماده‌اید منوی دیجیتال رستوران خود را آنلاین کنید؟</h2>
        <p>ابتدا دموی همه قالب‌ها را رایگان ببینید و با یک کلیک قالب دلخواه را برای رستوران خود فعال کنید.</p>
        <div class="hero-ctas center">
          <router-link to="/themes" class="btn-primary-lg">مشاهده گالری و دموها</router-link>
          <router-link to="/register" class="btn-white-outline">ثبت‌نام رایگان</router-link>
        </div>
      </div>
    </section>

    <PublicFooter />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import {
  Eye, CheckCircle2, Palette, QrCode, UtensilsCrossed, Globe, Smartphone, ShieldCheck, ChevronDown
} from 'lucide-vue-next'
import PublicHeader from '../components/PublicHeader.vue'
import PublicFooter from '../components/PublicFooter.vue'
import { useApi } from '../composables/useApi'
import { useAuthStore } from '../stores/auth'
import { formatMoney, formatFaNumber } from '../utils/format'
import { savePendingTheme } from '../utils/themeIntent'

const router = useRouter()
const auth = useAuthStore()
const { get } = useApi()

const themes = ref<any[]>([])
const plans = ref<any[]>([])
const themesLoading = ref(true)
const plansLoading = ref(true)
const billingCycle = ref<'monthly' | 'yearly'>('monthly')
const openFaq = ref<number | null>(0)

const heroSamples = [
  { slug: 'theme-14', label: 'خانه ایرانی' },
  { slug: 'theme-04', label: 'کافه مدرن' },
  { slug: 'theme-05', label: 'گریل و شبانه' },
]
const activeHeroSlug = ref('theme-14')

const featuredThemes = computed(() => themes.value.slice(0, 6))

const features = [
  { icon: Palette, title: '۱۶ قالب آماده و متنوع', desc: 'قالب‌های اختصاصی برای رستوران سنتی، کافه، فست‌فود، فاین‌داینینگ و فیتنس با امکان پیش‌نمایش پیش از انتخاب.' },
  { icon: QrCode, title: 'تولید و دانلود کد QR', desc: 'ساخت آنی کد QR اختصاصی برای آدرس منوی رستوران با قابلیت دانلود و چاپ روی میزها.' },
  { icon: UtensilsCrossed, title: 'مدیریت دسته‌بندی و محصولات', desc: 'ثبت نام، توضیحات، تصویر غذا، قیمت دقیق، ترتیب نمایش و کنترل لحظه‌ای موجودی یا مخفی‌سازی آیتم‌ها.' },
  { icon: Globe, title: 'زیردامنه و دامنه اختصاصی', desc: 'انتشار منو روی زیردامنه اختصاصی رستوران یا اتصال دامنه شخصی پس از تایید DNS.' },
  { icon: Smartphone, title: 'طراحی موبایل‌محور واقعی', desc: 'تمامی قالب‌ها برای اسکن سریع با موبایل مشتری بهینه‌سازی شده‌اند تا منو بدون تاخیر باز شود.' },
  { icon: ShieldCheck, title: 'جداسازی کامل حساب‌ها', desc: 'اطلاعات هر رستوران در ساختار چندمستاجری امن به‌صورت مستقل نگهداری و مدیریت می‌شود.' },
]

const steps = [
  { title: 'ثبت‌نام سریع', desc: 'ایجاد حساب کاربری یا ورود در کمتر از یک دقیقه.' },
  { title: 'ثبت رستوران و زیردامنه', desc: 'تنظیم نام رستوران، ساعات کاری، تماس و آدرس اینترنتی منو.' },
  { title: 'افزودن منو و تصاویر', desc: 'ایجاد دسته‌بندی‌ها، ثبت محصولات و آپلود عکس غذاها.' },
  { title: 'انتخاب قالب دلخواه', desc: 'انتخاب یکی از قالب‌های فعال و تغییر آن در هر زمان بدون از دست رفتن منو.' },
  { title: 'انتشار و دریافت QR', desc: 'فعال‌سازی منوی عمومی و دانلود کد QR برای چاپ روی میزها.' },
]

const faqs = [
  { q: 'آیا برای دیدن دمو قالب‌ها باید ثبت‌نام کنم؟', a: 'خیر؛ از بخش «قالب‌ها و دمو» می‌توانید بدون ورود یا ثبت‌نام، دموی زنده تمام قالب‌های فعال را در نمای موبایل و دسکتاپ ببینید.' },
  { q: 'اگر بعداً قالب منو را عوض کنم اطلاعات محصولات پاک می‌شود؟', a: 'خیر؛ دسته‌بندی‌ها، قیمت‌ها و تصاویر شما مستقل از قالب در دیتابیس ذخیره می‌شوند و با تغییر قالب فقط ظاهر منوی عمومی تغییر می‌کند.' },
  { q: 'اگر یکی از قالب‌ها توسط مدیر غیرفعال شود منوی رستوران من خراب می‌شود؟', a: 'خیر؛ غیرفعال‌شدن یک قالب فقط انتخاب آن برای منوهای جدید را متوقف می‌کند و رستوران‌هایی که قبلاً از آن استفاده می‌کردند همچنان منوی فعال دارند.' },
  { q: 'چگونه کد QR منو را برای میزها چاپ کنم؟', a: 'پس از ثبت رستوران و انتخاب قالب، از بخش «کد QR» در داشبورد می‌توانید تصویر QR منوی خود را با یک کلیک دانلود و چاپ کنید.' },
  { q: 'آیا امکان اتصال دامنه اختصاصی خودمان وجود دارد؟', a: 'بله؛ علاوه بر زیردامنه رایگان، در بخش «دامنه‌ها» می‌توانید دامنه شخصی خود را ثبت و پس از تنظیم رکورد DNS تایید کنید.' },
]

function planPrice(plan: any): number {
  return billingCycle.value === 'monthly' ? Number(plan.price_monthly || 0) : Number(plan.price_yearly || 0)
}

function parseJsonList(raw: any): string[] {
  if (Array.isArray(raw)) return raw
  if (typeof raw === 'string') {
    try {
      const parsed = JSON.parse(raw)
      return Array.isArray(parsed) ? parsed : []
    } catch {
      return []
    }
  }
  return []
}

function chooseTheme(slug: string) {
  savePendingTheme(slug)
  if (auth.isLoggedIn) {
    router.push({ path: '/onboarding', query: { theme: slug } })
  } else {
    router.push({ path: '/register', query: { theme: slug } })
  }
}

function startWithPlan(plan: any) {
  if (auth.isLoggedIn) {
    router.push({ path: '/onboarding', query: { plan: String(plan.id) } })
  } else {
    router.push({ path: '/register', query: { plan: String(plan.id) } })
  }
}

onMounted(async () => {
  document.title = 'منوساز دیجیتال | ساخت منوی آنلاین و QR اختصاصی رستوران و کافه'
  try {
    const [themesRes, plansRes] = await Promise.all([
      get('/themes').catch(() => null),
      get('/plans').catch(() => null),
    ])
    if (themesRes?.success) {
      themes.value = themesRes.data?.themes || []
      if (themes.value.length > 0 && !themes.value.some((t) => t.slug === activeHeroSlug.value)) {
        activeHeroSlug.value = themes.value[0].slug
      }
    }
    if (plansRes?.success) {
      plans.value = plansRes.data?.plans || []
    }
  } finally {
    themesLoading.value = false
    plansLoading.value = false
  }
})
</script>

<style scoped lang="scss">
.landing-page { background: #fff; color: #0f172a; }
.container { max-width: 1240px; margin: 0 auto; padding: 0 24px; }

.hero-section {
  background: radial-gradient(circle at top right, #eef2ff 0%, #f8fafc 45%, #ffffff 100%);
  padding: 54px 24px 68px;
  border-bottom: 1px solid #e2e8f0;
}

.hero-grid {
  max-width: 1240px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: 44px;
  align-items: center;
  @media (max-width: 960px) { grid-template-columns: 1fr; gap: 36px; }
}

.hero-badge {
  display: inline-block;
  background: #e0e7ff;
  color: #3730a3;
  font-size: 12.5px;
  font-weight: 700;
  padding: 6px 14px;
  border-radius: 999px;
  margin-bottom: 16px;
}

.hero-copy h1 {
  font-size: clamp(28px, 4vw, 44px);
  line-height: 1.3;
  font-weight: 900;
  color: #0b1120;
  margin-bottom: 16px;
}

.hero-lead {
  font-size: 16px;
  color: #475569;
  line-height: 1.85;
  margin-bottom: 26px;
  max-width: 590px;
}

.hero-ctas {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
  &.center { justify-content: center; }
}

.btn-primary-lg {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #4f46e5;
  color: #fff;
  text-decoration: none;
  padding: 13px 24px;
  border-radius: 12px;
  font-weight: 700;
  font-size: 15px;
  box-shadow: 0 10px 24px rgba(79, 70, 229, 0.28);
  transition: transform 0.15s, background 0.15s;
  &:hover { background: #4338ca; transform: translateY(-2px); }
}

.btn-secondary-lg {
  display: inline-flex;
  align-items: center;
  background: #fff;
  color: #0f172a;
  border: 1.5px solid #cbd5e1;
  text-decoration: none;
  padding: 12px 24px;
  border-radius: 12px;
  font-weight: 700;
  font-size: 15px;
  &:hover { border-color: #4f46e5; color: #4f46e5; }
}

.hero-facts {
  margin-top: 24px;
  display: flex;
  flex-wrap: wrap;
  gap: 16px;
  span { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #334155; font-weight: 600; svg { color: #10b981; } }
}

.hero-mockup-wrap {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}

.mockup-controls {
  display: flex;
  align-items: center;
  gap: 6px;
  flex-wrap: wrap;
  justify-content: center;
  .mockup-label { font-size: 12px; color: #64748b; font-weight: 600; }
}

.sample-pill {
  border: 1px solid #cbd5e1;
  background: #fff;
  color: #334155;
  padding: 5px 12px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
  font-family: inherit;
  cursor: pointer;
  &.active { background: #0f172a; color: #fff; border-color: #0f172a; }
}

.phone-frame {
  width: 340px;
  max-width: 100%;
  height: 540px;
  background: #0f172a;
  border-radius: 34px;
  padding: 12px;
  box-shadow: 0 28px 60px rgba(15, 23, 42, 0.24);
  position: relative;
  border: 3px solid #1e293b;
  iframe { width: 100%; height: 100%; border: 0; border-radius: 24px; background: #fff; }
}

.phone-notch {
  position: absolute;
  top: 16px;
  left: 50%;
  transform: translateX(-50%);
  width: 90px;
  height: 16px;
  background: #0f172a;
  border-radius: 999px;
  z-index: 2;
}

.mockup-link {
  font-size: 13px;
  font-weight: 700;
  color: #4f46e5;
  text-decoration: none;
  &:hover { text-decoration: underline; }
}

.section-block { padding: 72px 0; }
.section-light { background: #f8fafc; }
.section-dark { background: #0b1120; color: #f8fafc; }

.section-head {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  gap: 20px;
  flex-wrap: wrap;
  margin-bottom: 34px;
  h2 { font-size: 28px; font-weight: 800; margin: 6px 0; }
  p { color: #64748b; font-size: 15px; }
}

.center-head {
  text-align: center;
  max-width: 680px;
  margin: 0 auto 40px;
  h2 { font-size: 28px; font-weight: 800; margin: 6px 0 10px; }
  p { color: #64748b; font-size: 15px; }
  &.dark p { color: #94a3b8; }
}

.section-eyebrow {
  display: inline-block;
  font-size: 12px;
  font-weight: 700;
  color: #4f46e5;
  background: #eef2ff;
  padding: 4px 12px;
  border-radius: 999px;
}
.section-dark .section-eyebrow { background: rgba(99, 102, 241, 0.2); color: #a5b4fc; }

.btn-outline-lg {
  text-decoration: none;
  padding: 10px 20px;
  border-radius: 10px;
  border: 1.5px solid #cbd5e1;
  background: #fff;
  color: #0f172a;
  font-weight: 700;
  font-size: 14px;
  &:hover { border-color: #4f46e5; color: #4f46e5; }
}

.state-box {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 40px;
  text-align: center;
  color: #64748b;
}

.themes-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
  gap: 22px;
}

.theme-card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  transition: transform 0.2s, box-shadow 0.2s;
  &:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08); }
}

.theme-thumb {
  display: block;
  position: relative;
  aspect-ratio: 16/10;
  background: #0f172a;
  img { width: 100%; height: 100%; object-fit: cover; }
  .thumb-fallback { height: 100%; display: flex; align-items: center; justify-content: center; color: #94a3b8; }
  .cat-badge { position: absolute; top: 12px; right: 12px; background: rgba(15, 23, 42, 0.85); color: #fff; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; }
}

.theme-body {
  padding: 18px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  flex: 1;
  h3 { font-size: 16.5px; font-weight: 700; }
  p { font-size: 13px; color: #64748b; flex: 1; }
}

.theme-actions {
  display: flex;
  gap: 8px;
  padding-top: 10px;
  border-top: 1px solid #f1f5f9;
}

.btn-demo {
  flex: 1;
  text-align: center;
  text-decoration: none;
  padding: 9px 12px;
  border-radius: 9px;
  border: 1px solid #cbd5e1;
  color: #1e293b;
  font-size: 13px;
  font-weight: 600;
  &:hover { border-color: #4f46e5; color: #4f46e5; }
}

.btn-use {
  flex: 1;
  background: #4f46e5;
  color: #fff;
  border: 0;
  border-radius: 9px;
  padding: 9px 12px;
  font-family: inherit;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  &:hover { background: #4338ca; }
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
  gap: 20px;
}

.feature-card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  padding: 24px;
  .icon-box { width: 46px; height: 46px; border-radius: 12px; background: #eef2ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; margin-bottom: 14px; }
  h3 { font-size: 16.5px; font-weight: 700; margin-bottom: 8px; }
  p { font-size: 13.5px; color: #64748b; }
}

.steps-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 18px;
}

.step-card {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 16px;
  padding: 22px;
  .step-num { width: 34px; height: 34px; border-radius: 10px; background: #4f46e5; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; margin-bottom: 12px; }
  h3 { font-size: 15.5px; margin-bottom: 6px; color: #fff; }
  p { font-size: 13px; color: #94a3b8; }
}

.billing-toggle {
  display: inline-flex;
  background: #e2e8f0;
  padding: 4px;
  border-radius: 11px;
  margin-top: 18px;
  button {
    border: 0; background: transparent; padding: 7px 16px; border-radius: 8px; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; color: #475569;
    &.active { background: #fff; color: #0f172a; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08); }
  }
}

.plans-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 22px;
  align-items: stretch;
}

.plan-card {
  background: #fff;
  border: 1.5px solid #e2e8f0;
  border-radius: 18px;
  padding: 28px;
  display: flex;
  flex-direction: column;
  position: relative;
  &.popular { border-color: #4f46e5; box-shadow: 0 18px 36px rgba(79, 70, 229, 0.12); }
  h3 { font-size: 20px; font-weight: 800; }
  .plan-desc { font-size: 13.5px; color: #64748b; margin: 6px 0 18px; }
}

.pop-badge {
  position: absolute;
  top: -12px;
  left: 20px;
  background: #4f46e5;
  color: #fff;
  font-size: 11.5px;
  font-weight: 700;
  padding: 4px 12px;
  border-radius: 999px;
}

.plan-price {
  margin-bottom: 18px;
  strong { font-size: 24px; color: #0f172a; }
  span { font-size: 12.5px; color: #64748b; margin-right: 4px; }
}

.plan-features {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 9px;
  margin-bottom: 24px;
  flex: 1;
  li { display: flex; align-items: center; gap: 8px; font-size: 13.5px; color: #334155; svg { color: #10b981; flex-shrink: 0; } }
}

.btn-plan {
  width: 100%;
  padding: 11px;
  border-radius: 10px;
  border: 0;
  background: #0f172a;
  color: #fff;
  font-family: inherit;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  &:hover { background: #4f46e5; }
}
.plan-card.popular .btn-plan { background: #4f46e5; &:hover { background: #4338ca; } }

.faq-container { max-width: 820px; }
.faq-list { display: flex; flex-direction: column; gap: 10px; }
.faq-item { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; }
.faq-q {
  width: 100%; background: transparent; border: 0; padding: 16px 18px; display: flex; justify-content: space-between; align-items: center; gap: 12px;
  text-align: right; font-family: inherit; font-size: 15px; font-weight: 700; cursor: pointer; color: #0f172a;
  svg { transition: transform 0.2s; &.rotated { transform: rotate(180deg); } }
}
.faq-a { padding: 0 18px 16px; font-size: 14px; color: #475569; line-height: 1.8; }

.final-cta {
  background: linear-gradient(135deg, #312e81 0%, #0f172a 100%);
  color: #fff;
  padding: 64px 24px;
  text-align: center;
  h2 { font-size: 28px; font-weight: 800; margin-bottom: 10px; }
  p { color: #cbd5e1; margin-bottom: 24px; font-size: 15.5px; }
}

.btn-white-outline {
  text-decoration: none;
  color: #fff;
  border: 1.5px solid rgba(255, 255, 255, 0.35);
  padding: 12px 24px;
  border-radius: 12px;
  font-weight: 700;
  font-size: 15px;
  &:hover { background: rgba(255, 255, 255, 0.1); }
}
</style>
