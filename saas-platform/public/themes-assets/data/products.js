(function(){
  function esc(v){
    if(v===null||v===undefined)return '';
    return String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
  }
  window.__THEME_ESC__ = esc;
  if (window.__MENU_DATA__ && window.__MENU_DATA__.restaurant) {
    var d = window.__MENU_DATA__;
    var r = d.restaurant || {};
    var cats = Array.isArray(d.categories) ? d.categories : [];
    var settings = d.settings || {};
    window.RESTAURANT = {
      name: r.name || 'منوی دیجیتال',
      tagline: r.description || '',
      phone: r.phone || '',
      hours: typeof r.working_hours === 'string' ? r.working_hours : (r.hours || ''),
      address: r.address || '',
      instagram: r.instagram || '',
      currency: settings.currency || 'تومان'
    };
    window.CATEGORIES = cats.map(function(c){
      return { id: String(c.id), name: esc(c.name || ''), description: esc(c.description || ''), icon: 'grid', image: c.image ? esc(c.image) : null };
    });
    var list = [];
    cats.forEach(function(c){
      (c.products || []).forEach(function(p){
        list.push({
          id: String(p.id),
          category_id: String(c.id),
          name: esc(p.name || ''),
          description: esc(p.description || ''),
          price: Number(p.price || 0),
          available: p.is_available !== undefined ? Boolean(Number(p.is_available)) : true,
          featured: Boolean(Number(p.is_featured || 0)),
          photo: p.image ? esc(p.image) : null,
          ingredients: Array.isArray(p.ingredients) ? p.ingredients.map(esc) : [],
          allergens: Array.isArray(p.allergens) ? p.allergens.map(esc) : []
        });
      });
    });
    window.PRODUCTS = list;
  }
})();

/**
 * Standard Product Data Contract
 * ==========================================
 * این فایل قرارداد داده بین Frontend و Backend است.
 * PHP نهایی همین ساختار JSON را تولید می‌کند.
 *
 * ساختار:
 * - categories: آرایه دسته‌بندی‌ها
 * - products: آرایه محصولات
 * - restaurant: اطلاعات رستوران
 */

var RESTAURANT = window.RESTAURANT || {
  name: 'کافه رستوران نوبهار',
  tagline: 'قهوه تخصصی از بهترین دانه‌ها',
  phone: '۰۲۱-۱۲۳۴۵۶۷۸',
  hours: 'هر روز ۸:۰۰ تا ۲۳:۰۰',
  address: 'تهران، خیابان ولیعصر، پلاک ۱۲۳',
  instagram: '@atelier_coffee',
  currency: 'تومان'
};

var CATEGORIES = window.CATEGORIES || [
  { id: 'hot-coffee', name: 'قهوه گرم', icon: 'coffee' },
  { id: 'iced-coffee', name: 'قهوه سرد', icon: 'iced-coffee' },
  { id: 'tea', name: 'چای و دمنوش', icon: 'tea' },
  { id: 'smoothies', name: 'اسموتی و شیک', icon: 'smoothie' },
  { id: 'breakfast', name: 'صبحانه و برانچ', icon: 'breakfast' },
  { id: 'desserts', name: 'کیک و دسر', icon: 'dessert' }
];

/**
 * @typedef {Object} Product
 * @property {string} id - شناسه یکتا (snake_case)
 * @property {string} category_id - شناسه دسته
 * @property {string} name - نام محصول (فارسی)
 * @property {string} description - توضیحات
 * @property {number} price - قیمت به تومان (integer)
 * @property {boolean} available - وضعیت موجودی
 * @property {boolean} featured - ویژه/محبوب
 * @property {string|null} photo - مسیر تصویر (null = بدون تصویر)
 * @property {string} photo_verdict - 'exact' | 'close' | 'missing'
 * @property {string[]} ingredients - مواد تشکیل‌دهنده
 * @property {string[]} allergens - کدهای حساسیت‌زا
 * @property {Variant[]} [variants] - تغییرات اندازه/طعم
 */

/**
 * @typedef {Object} Variant
 * @property {string} label - نام تغییر (مثلاً 'سایز بزرگ')
 * @property {number} price_delta - تفاوت قیمت (می‌تواند منفی باشد)
 */

var PRODUCTS = window.PRODUCTS || [
  // ===== قهوه گرم (12 محصول) =====
  {
    id: 'espresso',
    category_id: 'hot-coffee',
    name: 'اسپرسو',
    description: 'شات غلیظ و متمرکز قهوه با کرمای طلایی',
    price: 95000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/turkish-coffee-cup-saucer-traditional-1.webp',
    photo_verdict: 'close',
    ingredients: ['دانه قهوه عربیکا', 'آب'],
    allergens: []
  },
  {
    id: 'double-espresso',
    category_id: 'hot-coffee',
    name: 'دبل اسپرسو',
    description: 'دو شات اسپرسو برای انرژی بیشتر',
    price: 125000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/turkish-coffee-cup-saucer-traditional-2.webp',
    photo_verdict: 'close',
    ingredients: ['دانه قهوه عربیکا', 'آب'],
    allergens: []
  },
  {
    id: 'americano',
    category_id: 'hot-coffee',
    name: 'آمریکانو',
    description: 'اسپرسو با آب گرم، طعمی ملایم‌تر',
    price: 110000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/turkish-coffee-cup-saucer-traditional-1.webp',
    photo_verdict: 'close',
    ingredients: ['دانه قهوه عربیکا', 'آب'],
    allergens: []
  },
  {
    id: 'latte',
    category_id: 'hot-coffee',
    name: 'لاته',
    description: 'اسپرسو با شیر بخار و لایه نازک کف شیر',
    price: 150000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/specialty-coffee-latte-art-minimal-cafe--1.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'شیر'],
    allergens: ['milk']
  },
  {
    id: 'cappuccino',
    category_id: 'hot-coffee',
    name: 'کاپوچینو',
    description: 'اسپرسو، شیر بخار و کف شیر متعادل',
    price: 150000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/cappuccino-art-cafe.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'شیر'],
    allergens: ['milk']
  },
  {
    id: 'flat-white',
    category_id: 'hot-coffee',
    name: 'فلت وایت',
    description: 'دو شات اسپرسو با شیر میکروفوم',
    price: 155000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/specialty-coffee-latte-art-minimal-cafe--3.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'شیر'],
    allergens: ['milk']
  },
  {
    id: 'mocha',
    category_id: 'hot-coffee',
    name: 'موکا',
    description: 'اسپرسو، شکلات و شیر',
    price: 170000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/specialty-coffee-latte-art-minimal-cafe--4.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'شیر', 'شکلات'],
    allergens: ['milk']
  },
  {
    id: 'caramel-macchiato',
    category_id: 'hot-coffee',
    name: 'کارامل ماکیاتو',
    description: 'اسپرسو، شیر، وانیل و سس کارامل',
    price: 175000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/specialty-coffee-latte-art-minimal-cafe--5.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'شیر', 'وانیل', 'کارامل'],
    allergens: ['milk']
  },
  {
    id: 'vanilla-latte',
    category_id: 'hot-coffee',
    name: 'لاته وانیلی',
    description: 'لاته با سیروپ وانیل',
    price: 165000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/specialty-coffee-latte-art-minimal-cafe--3.webp',
    photo_verdict: 'missing',
    ingredients: ['دانه قهوه', 'شیر', 'وانیل'],
    allergens: ['milk']
  },
  {
    id: 'turkish-coffee',
    category_id: 'hot-coffee',
    name: 'قهوه ترک',
    description: 'قهوه سنتی با هل',
    price: 120000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/turkish-coffee-cup-saucer-traditional-4.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'آب', 'هل'],
    allergens: []
  },
  {
    id: 'french-press',
    category_id: 'hot-coffee',
    name: 'فرنچ پرس',
    description: 'قهوه دم‌کرده با فرنچ پرس',
    price: 140000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/turkish-coffee-cup-saucer-traditional-4.webp',
    photo_verdict: 'close',
    ingredients: ['دانه قهوه', 'آب'],
    allergens: []
  },
  {
    id: 'hot-chocolate',
    category_id: 'hot-coffee',
    name: 'هات چاکلت',
    description: 'شکلات داغ غلیظ با خامه',
    price: 155000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/hot-chocolate-mug-whipped-cream-cocoa-ca-1.webp',
    photo_verdict: 'missing',
    ingredients: ['شکلات', 'شیر', 'خامه'],
    allergens: ['milk']
  },

  // ===== قهوه سرد (10 محصول) =====
  {
    id: 'iced-americano',
    category_id: 'iced-coffee',
    name: 'آیس آمریکانو',
    description: 'آمریکانو خنک با یخ',
    price: 130000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/iced-latte-coffee-cold-glass-layered-mil-1.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'آب', 'یخ'],
    allergens: []
  },
  {
    id: 'iced-latte',
    category_id: 'iced-coffee',
    name: 'آیس لاته',
    description: 'لاته سرد با شیر خنک و یخ',
    price: 160000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/iced-latte-coffee-cold-glass-layered-mil-2.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'شیر', 'یخ'],
    allergens: ['milk']
  },
  {
    id: 'iced-mocha',
    category_id: 'iced-coffee',
    name: 'آیس موکا',
    description: 'موکای خنک با شکلات و یخ',
    price: 180000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/iced-latte-coffee-cold-glass-layered-mil-3.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'شیر', 'شکلات', 'یخ'],
    allergens: ['milk']
  },
  {
    id: 'iced-caramel-macchiato',
    category_id: 'iced-coffee',
    name: 'آیس کارامل ماکیاتو',
    description: 'ماکیاتوی خنک با کارامل',
    price: 185000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/iced-latte-coffee-cold-glass-layered-mil-5.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'شیر', 'کارامل', 'یخ'],
    allergens: ['milk']
  },
  {
    id: 'cold-brew',
    category_id: 'iced-coffee',
    name: 'کلد برو',
    description: 'قهوه دم‌کرده سرد، ۱۲ ساعت',
    price: 165000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/iced-latte-coffee-cold-glass-layered-mil-5.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'آب'],
    allergens: []
  },
  {
    id: 'frappe',
    category_id: 'iced-coffee',
    name: 'فراپه قهوه',
    description: 'قهوه یخ‌زده با کف خامه‌ای',
    price: 170000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/iced-mocha-coffee-drink-whipped-cream-pl-1.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'شیر', 'یخ', 'خامه'],
    allergens: ['milk']
  },
  {
    id: 'iced-vanilla-latte',
    category_id: 'iced-coffee',
    name: 'آیس لاته وانیلی',
    description: 'لاته سرد با وانیل',
    price: 175000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/iced-mocha-coffee-drink-whipped-cream-pl-2.webp',
    photo_verdict: 'exact',
    ingredients: ['دانه قهوه', 'شیر', 'وانیل', 'یخ'],
    allergens: ['milk']
  },
  {
    id: 'espresso-tonic',
    category_id: 'iced-coffee',
    name: 'اسپرسو تونیک',
    description: 'اسپرسو با آب تونیک و یخ',
    price: 175000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/iced-mocha-coffee-drink-whipped-cream-pl-3.webp',
    photo_verdict: 'close',
    ingredients: ['دانه قهوه', 'آب تونیک', 'یخ'],
    allergens: []
  },
  {
    id: 'affogato',
    category_id: 'iced-coffee',
    name: 'آفوگاتو',
    description: 'بستنی وانیلی با یک شات اسپرسو داغ',
    price: 185000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/iced-mocha-coffee-drink-whipped-cream-pl-5.webp',
    photo_verdict: 'close',
    ingredients: ['دانه قهوه', 'بستنی وانیل'],
    allergens: ['milk', 'egg']
  },
  {
    id: 'nitro-cold-brew',
    category_id: 'iced-coffee',
    name: 'نیترو کلد برو',
    description: 'کلد برو با نیتروژن، بافت نرم',
    price: 195000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/iced-latte-coffee-cold-glass-layered-mil-2.webp',
    photo_verdict: 'missing',
    ingredients: ['دانه قهوه', 'آب'],
    allergens: []
  },

  // ===== چای و دمنوش (10 محصول) =====
  {
    id: 'black-tea',
    category_id: 'tea',
    name: 'چای سیاه',
    description: 'چای کلاسیک سیاه',
    price: 65000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/saffron-tea-persian-glass-cup-1.webp',
    photo_verdict: 'close',
    ingredients: ['چای سیاه', 'آب'],
    allergens: []
  },
  {
    id: 'green-tea',
    category_id: 'tea',
    name: 'چای سبز',
    description: 'چای سبز ملایم با آنتی‌اکسیدان',
    price: 75000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/saffron-tea-persian-glass-cup-2.webp',
    photo_verdict: 'close',
    ingredients: ['چای سبز', 'آب'],
    allergens: []
  },
  {
    id: 'masala-chai',
    category_id: 'tea',
    name: 'چای ماسالا',
    description: 'چای با ادویه‌های هندی، شیر و زنجبیل',
    price: 95000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/saffron-tea-persian-glass-cup-4.webp',
    photo_verdict: 'close',
    ingredients: ['چای سیاه', 'شیر', 'زنجبیل', 'دارچین'],
    allergens: ['milk']
  },
  {
    id: 'chamomile',
    category_id: 'tea',
    name: 'دمنوش بابونه',
    description: 'دمنوش آرامش‌بخش بابونه',
    price: 70000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/saffron-tea-persian-glass-cup-4.webp',
    photo_verdict: 'close',
    ingredients: ['بابونه', 'آب'],
    allergens: []
  },
  {
    id: 'lemon-verbena',
    category_id: 'tea',
    name: 'دمنوش به‌لیمو',
    description: 'دمنوش تازه به‌لیمو',
    price: 70000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/saffron-tea-persian-glass-cup-5.webp',
    photo_verdict: 'close',
    ingredients: ['به‌لیمو', 'آب'],
    allergens: []
  },
  {
    id: 'mint-tea',
    category_id: 'tea',
    name: 'چای نعنا',
    description: 'چای با نعنا تازه',
    price: 75000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/saffron-tea-persian-glass-cup-2.webp',
    photo_verdict: 'missing',
    ingredients: ['چای', 'نعنا'],
    allergens: []
  },
  {
    id: 'matcha-latte',
    category_id: 'tea',
    name: 'ماچا لاته',
    description: 'چای سبز ژاپنی با شیر',
    price: 120000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/matcha-latte-cup-pexels-stockcake-2.webp',
    photo_verdict: 'missing',
    ingredients: ['ماچا', 'شیر'],
    allergens: ['milk']
  },
  {
    id: 'iced-matcha',
    category_id: 'tea',
    name: 'آیس ماچا',
    description: 'ماچای سرد با شیر و یخ',
    price: 125000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/matcha-latte-cup-pexels-stockcake-3.webp',
    photo_verdict: 'missing',
    ingredients: ['ماچا', 'شیر', 'یخ'],
    allergens: ['milk']
  },
  {
    id: 'iced-lemon-tea',
    category_id: 'tea',
    name: 'آیس لیمو',
    description: 'چای سرد با لیمو تازه',
    price: 85000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/fresh-mint-lemonade-glass.webp',
    photo_verdict: 'missing',
    ingredients: ['چای', 'لیمو', 'یخ'],
    allergens: []
  },
  {
    id: 'iced-peach-tea',
    category_id: 'tea',
    name: 'آیس هلو',
    description: 'چای سرد با طعم هلو',
    price: 90000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/saffron-tea-persian-glass-cup-5.webp',
    photo_verdict: 'missing',
    ingredients: ['چای', 'هلو', 'یخ'],
    allergens: []
  },

  // ===== اسموتی و شیک (11 محصول) =====
  {
    id: 'strawberry-smoothie',
    category_id: 'smoothies',
    name: 'اسموتی توت‌فرنگی',
    description: 'توت‌فرنگی تازه با ماست',
    price: 110000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/fresh-juice-smoothie-colorful-glass-phot-3.webp',
    photo_verdict: 'exact',
    ingredients: ['توت‌فرنگی', 'ماست', 'عسل'],
    allergens: ['milk']
  },
  {
    id: 'mango-smoothie',
    category_id: 'smoothies',
    name: 'اسموتی انبه',
    description: 'انبه رسیده با شیر نارگیل',
    price: 115000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/fresh-juice-smoothie-colorful-glass-phot-5.webp',
    photo_verdict: 'exact',
    ingredients: ['انبه', 'شیر نارگیل'],
    allergens: []
  },
  {
    id: 'banana-pb',
    category_id: 'smoothies',
    name: 'اسموتی موز و بادام‌زمینی',
    description: 'موز، کره بادام‌زمینی و شیر',
    price: 120000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/fresh-juice-smoothie-colorful-glass-phot-3.webp',
    photo_verdict: 'exact',
    ingredients: ['موز', 'کره بادام‌زمینی', 'شیر'],
    allergens: ['peanut', 'milk']
  },
  {
    id: 'berry-smoothie',
    category_id: 'smoothies',
    name: 'اسموتی بری',
    description: 'میکس توت با ماست یونانی',
    price: 115000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/fresh-juice-smoothie-colorful-glass-phot-4.webp',
    photo_verdict: 'exact',
    ingredients: ['توت‌فرنگی', 'بلوبری', 'ماست'],
    allergens: ['milk']
  },
  {
    id: 'chocolate-shake',
    category_id: 'smoothies',
    name: 'میلک‌شیک شکلاتی',
    description: 'بستنی شکلاتی با شیر',
    price: 125000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/fresh-juice-smoothie-colorful-glass-phot-5.webp',
    photo_verdict: 'close',
    ingredients: ['بستنی شکلات', 'شیر'],
    allergens: ['milk']
  },
  {
    id: 'vanilla-shake',
    category_id: 'smoothies',
    name: 'شیک وانیلی',
    description: 'بستنی وانیل با شیر',
    price: 120000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/vanilla-milkshake-whipped-cream-pexels-s-2.webp',
    photo_verdict: 'missing',
    ingredients: ['بستنی وانیل', 'شیر'],
    allergens: ['milk']
  },
  {
    id: 'strawberry-shake',
    category_id: 'smoothies',
    name: 'شیک توت‌فرنگی',
    description: 'بستنی توت‌فرنگی',
    price: 120000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/fresh-juice-smoothie-colorful-glass-phot-3.webp',
    photo_verdict: 'missing',
    ingredients: ['بستنی توت‌فرنگی', 'شیر'],
    allergens: ['milk']
  },
  {
    id: 'orange-juice',
    category_id: 'smoothies',
    name: 'آب پرتقال',
    description: 'آب پرتقال تازه',
    price: 85000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/fresh-orange-juice-glass.webp',
    photo_verdict: 'exact',
    ingredients: ['پرتقال'],
    allergens: []
  },
  {
    id: 'pomegranate-juice',
    category_id: 'smoothies',
    name: 'آب انار',
    description: 'آب انار تازه',
    price: 95000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/fresh-pomegranate-juice-glass.webp',
    photo_verdict: 'exact',
    ingredients: ['انار'],
    allergens: []
  },
  {
    id: 'lemonade',
    category_id: 'smoothies',
    name: 'لیموناد',
    description: 'لیمو تازه با نعنا',
    price: 75000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/fresh-mint-lemonade-glass.webp',
    photo_verdict: 'exact',
    ingredients: ['لیمو', 'نعنا', 'شکر'],
    allergens: []
  },
  {
    id: 'mojito',
    category_id: 'smoothies',
    name: 'موهیتو',
    description: 'لیمو، نعنا و سودا',
    price: 95000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/mojito-lime-mint-drink-glass-cafe-photog-1.webp',
    photo_verdict: 'missing',
    ingredients: ['لیمو', 'نعنا', 'سودا'],
    allergens: []
  },

  // ===== صبحانه و برانچ (12 محصول) =====
  {
    id: 'english-breakfast',
    category_id: 'breakfast',
    name: 'صبحانه انگلیسی',
    description: 'تخم‌مرغ، بیکن، لوبیا و نان تست',
    price: 245000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/avocado-toast-egg-poached-sourdough-plat-1.webp',
    photo_verdict: 'exact',
    ingredients: ['تخم‌مرغ', 'بیکن', 'لوبیا', 'نان', 'گوجه'],
    allergens: ['gluten', 'egg']
  },
  {
    id: 'tomato-omelette',
    category_id: 'breakfast',
    name: 'املت گوجه',
    description: 'تخم‌مرغ با گوجه و پیاز',
    price: 135000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/avocado-toast-egg-poached-sourdough-plat-2.webp',
    photo_verdict: 'exact',
    ingredients: ['تخم‌مرغ', 'گوجه', 'پیاز'],
    allergens: ['egg']
  },
  {
    id: 'mushroom-omelette',
    category_id: 'breakfast',
    name: 'املت قارچ',
    description: 'تخم‌مرغ با قارچ و پنیر',
    price: 145000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/avocado-toast-egg-poached-sourdough-plat-3.webp',
    photo_verdict: 'exact',
    ingredients: ['تخم‌مرغ', 'قارچ', 'پنیر'],
    allergens: ['egg', 'milk']
  },
  {
    id: 'fried-eggs',
    category_id: 'breakfast',
    name: 'نیمرو',
    description: 'دو تخم‌مرغ با نان تست',
    price: 95000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/avocado-toast-egg-poached-sourdough-plat-4.webp',
    photo_verdict: 'exact',
    ingredients: ['تخم‌مرغ', 'نان', 'کره'],
    allergens: ['egg', 'gluten']
  },
  {
    id: 'eggs-benedict',
    category_id: 'breakfast',
    name: 'تخم‌مرغ بندیکت',
    description: 'تخم‌مرغ پوچد، ژامبون، سس هلندز',
    price: 195000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/avocado-toast-egg-poached-sourdough-plat-5.webp',
    photo_verdict: 'exact',
    ingredients: ['تخم‌مرغ', 'ژامبون', 'سس هلندز', 'نان انگلیسی'],
    allergens: ['egg', 'gluten', 'milk']
  },
  {
    id: 'pancakes',
    category_id: 'breakfast',
    name: 'پنکیک آمریکایی',
    description: 'پنکیک نرم با شربت افرا',
    price: 145000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/pancake-stack-syrup-butter-breakfast-pla-2.webp',
    photo_verdict: 'exact',
    ingredients: ['آرد', 'شیر', 'تخم‌مرغ', 'کره', 'شربت افرا'],
    allergens: ['gluten', 'egg', 'milk']
  },
  {
    id: 'waffles',
    category_id: 'breakfast',
    name: 'وافل بلژیکی',
    description: 'وافل بلژیکی با توت و خامه',
    price: 155000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/belgian-waffle-berries.webp',
    photo_verdict: 'exact',
    ingredients: ['آرد', 'شیر', 'تخم‌مرغ', 'توت', 'خامه'],
    allergens: ['gluten', 'egg', 'milk']
  },
  {
    id: 'french-toast',
    category_id: 'breakfast',
    name: 'فرنچ تست',
    description: 'نان فرانسوی با تخم‌مرغ و دارچین',
    price: 135000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/pancake-stack-syrup-butter-breakfast-pla-3.webp',
    photo_verdict: 'close',
    ingredients: ['نان', 'تخم‌مرغ', 'شیر', 'دارچین'],
    allergens: ['gluten', 'egg', 'milk']
  },
  {
    id: 'butter-croissant',
    category_id: 'breakfast',
    name: 'کروسان کره‌ای',
    description: 'کروسان تازه با کره فرانسوی',
    price: 85000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/artisan-croissant-bakery-warm-rustic-foo-1.webp',
    photo_verdict: 'exact',
    ingredients: ['آرد', 'کره', 'مخمر'],
    allergens: ['gluten', 'milk']
  },
  {
    id: 'avocado-toast',
    category_id: 'breakfast',
    name: 'آووکادو تست',
    description: 'نان خمیرترش با آووکادو و تخم‌مرغ',
    price: 175000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/avocado-toast-brunch-minimal-food-photog-1.webp',
    photo_verdict: 'exact',
    ingredients: ['نان', 'آووکادو', 'تخم‌مرغ', 'لیمو'],
    allergens: ['gluten', 'egg']
  },
  {
    id: 'egg-sandwich',
    category_id: 'breakfast',
    name: 'ساندویچ تخم‌مرغ',
    description: 'تخم‌مرغ، کاهو، گوجه در نان',
    price: 125000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/avocado-toast-brunch-minimal-food-photog-2.webp',
    photo_verdict: 'close',
    ingredients: ['نان', 'تخم‌مرغ', 'کاهو', 'گوجه'],
    allergens: ['gluten', 'egg']
  },
  {
    id: 'cheese-mushroom-toast',
    category_id: 'breakfast',
    name: 'تست پنیر قارچ',
    description: 'تست با پنیر و قارچ',
    price: 135000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/avocado-toast-brunch-minimal-food-photog-3.webp',
    photo_verdict: 'close',
    ingredients: ['نان', 'پنیر', 'قارچ'],
    allergens: ['gluten', 'milk']
  },

  // ===== کیک و دسر (12 محصول) =====
  {
    id: 'ny-cheesecake',
    category_id: 'desserts',
    name: 'چیزکیک نیویورکی',
    description: 'چیزکیک کلاسیک با پایه بیسکوییت',
    price: 165000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/new-york-cheesecake-slice-cafe-plate-pho-2.webp',
    photo_verdict: 'missing',
    ingredients: ['پنیر خامه‌ای', 'بیسکوییت', 'کره', 'تخم‌مرغ', 'شکر'],
    allergens: ['milk', 'egg', 'gluten']
  },
  {
    id: 'tiramisu',
    category_id: 'desserts',
    name: 'تیرامیسو',
    description: 'دسر ایتالیایی با قهوه و ماسکارپونه',
    price: 175000,
    available: true,
    featured: true,
    photo: '/themes-assets/images/tiramisu-italian-dessert-slice-cocoa-pla-1.webp',
    photo_verdict: 'missing',
    ingredients: ['ماسکارپونه', 'قهوه', 'بیسکویت', 'پودر کاکائو', 'شکر'],
    allergens: ['milk', 'egg', 'gluten']
  },
  {
    id: 'brownie',
    category_id: 'desserts',
    name: 'براونی شکلاتی',
    description: 'براونی فاجی با شکلات خالص',
    price: 120000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/chocolate-brownie-fudgy-stack-plate-over-1.webp',
    photo_verdict: 'exact',
    ingredients: ['شکلات', 'آرد', 'تخم‌مرغ', 'کره', 'شکر'],
    allergens: ['gluten', 'egg', 'milk']
  },
  {
    id: 'red-velvet',
    category_id: 'desserts',
    name: 'رد ولوت',
    description: 'کیک قرمز با فراستینگ پنیری',
    price: 165000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/red-velvet-cake-slice-cream-cheese-frost-2.webp',
    photo_verdict: 'missing',
    ingredients: ['آرد', 'کاکائو', 'پنیر خامه‌ای', 'تخم‌مرغ'],
    allergens: ['gluten', 'egg', 'milk']
  },
  {
    id: 'carrot-cake',
    category_id: 'desserts',
    name: 'کیک هویج',
    description: 'کیک هویج با گردو و فراستینگ',
    price: 155000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/carrot-cake-slice-cream-frosting-cafe-pl-2.webp',
    photo_verdict: 'missing',
    ingredients: ['هویج', 'گردو', 'آرد', 'تخم‌مرغ', 'دارچین'],
    allergens: ['gluten', 'egg', 'nuts']
  },
  {
    id: 'chocolate-cake',
    category_id: 'desserts',
    name: 'کیک شکلاتی',
    description: 'کیک شکلاتی غنی با گاناش',
    price: 170000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/chocolate-brownie-fudgy-stack-plate-over-2.webp',
    photo_verdict: 'close',
    ingredients: ['شکلات', 'آرد', 'تخم‌مرغ', 'کره'],
    allergens: ['gluten', 'egg', 'milk']
  },
  {
    id: 'fruit-tart',
    category_id: 'desserts',
    name: 'تارت میوه',
    description: 'تارت با کاستارد و میوه تازه',
    price: 145000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/chocolate-dessert-cake-fine-dining-plate-1.webp',
    photo_verdict: 'exact',
    ingredients: ['آرد', 'کره', 'کاستارد', 'میوه تازه'],
    allergens: ['gluten', 'egg', 'milk']
  },
  {
    id: 'choc-chip-cookie',
    category_id: 'desserts',
    name: 'کوکی شکلاتی',
    description: 'کوکی نرم با تکه‌های شکلات',
    price: 75000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/chocolate-chip-cookies-stack-warm-baked-3.webp',
    photo_verdict: 'exact',
    ingredients: ['آرد', 'شکلات', 'کره', 'تخم‌مرغ'],
    allergens: ['gluten', 'egg', 'milk']
  },
  {
    id: 'donut',
    category_id: 'desserts',
    name: 'دونات',
    description: 'دونات سرخ‌شده با گلیز',
    price: 65000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/glazed-donut-bakery-cafe-photography-1.webp',
    photo_verdict: 'missing',
    ingredients: ['آرد', 'شکر', 'تخم‌مرغ', 'روغن'],
    allergens: ['gluten', 'egg']
  },
  {
    id: 'cinnamon-roll',
    category_id: 'desserts',
    name: 'رول دارچین',
    description: 'رول دارچین با گلیز پنیری',
    price: 95000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/cinnamon-roll-pastry-glaze-cafe-plate-ph-1.webp',
    photo_verdict: 'missing',
    ingredients: ['آرد', 'دارچین', 'پنیر خامه‌ای', 'کره'],
    allergens: ['gluten', 'milk']
  },
  {
    id: 'panna-cotta',
    category_id: 'desserts',
    name: 'پاناکوتا',
    description: 'دسر ایتالیایی خامه‌ای با سس بری',
    price: 135000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/chocolate-dessert-cake-fine-dining-plate-2.webp',
    photo_verdict: 'exact',
    ingredients: ['خامه', 'شیر', 'ژلاتین', 'وانیل'],
    allergens: ['milk']
  },
  {
    id: 'creme-brulee',
    category_id: 'desserts',
    name: 'کرم بروله',
    description: 'کرم وانیلی با رویه کاراملی',
    price: 145000,
    available: true,
    featured: false,
    photo: '/themes-assets/images/chocolate-dessert-cake-fine-dining-plate-3.webp',
    photo_verdict: 'exact',
    ingredients: ['خامه', 'تخم‌مرغ', 'وانیل', 'شکر'],
    allergens: ['milk', 'egg']
  }
];

// آمار داده‌ها
console.log(`Data Contract loaded: ${PRODUCTS.length} products, ${CATEGORIES.length} categories`);
