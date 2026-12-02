// Shared Demo Data for All Theme Previews
// All 13 themes use this same dataset for meaningful visual comparison

const demoRestaurant = {
  name: 'کافه آفتاب',
  nameEn: 'Café Aftab',
  description: 'کافه سنتی با منوی متنوع از غذاهای ایرانی و بین‌المللی',
  descriptionEn: 'Traditional café with diverse Iranian and international menu',
  phone: '021-12345678',
  email: 'info@cafe-aftab.test',
  address: 'تهران، خیابان ولیعصر، پلاک ۱۲۳',
  currency: 'تومان',
  currencyEn: 'Toman',
  direction: 'rtl',
  locale: 'fa-IR'
};

const demoCategories = [
  {
    id: 1,
    name: 'پیش‌غذا',
    nameEn: 'Appetizers',
    products: [
      {
        id: 101,
        name: 'سالاد سزار',
        nameEn: 'Caesar Salad',
        description: 'سالاد کلاسیک با سس سزار و نان تست',
        price: 45000,
        available: true,
        featured: true,
        ingredients: ['کاهو', 'نان تست', 'سس سزار', 'پنیر پارمزان'],
        allergens: ['گلوتن', 'لبنیات'],
        image: '🥗'
      },
      {
        id: 102,
        name: 'سوپ جو',
        nameEn: 'Barley Soup',
        description: 'سوپ گرم با جو و سبزیجات تازه',
        price: 35000,
        available: true,
        featured: false,
        ingredients: ['جو', 'هویج', 'سیب‌زمینی', 'پیاز'],
        allergens: ['گلوتن'],
        image: '🍲'
      },
      {
        id: 103,
        name: 'نان سیر',
        nameEn: 'Garlic Bread',
        description: 'نان تازه با کره سیر و جعفری',
        price: 28000,
        available: true,
        featured: false,
        ingredients: ['نان', 'کره', 'سیر', 'جعفری'],
        allergens: ['گلوتن', 'لبنیات'],
        image: '🥖'
      },
      {
        id: 104,
        name: 'بروسکتا',
        nameEn: 'Bruschetta',
        description: 'نان تست با گوجه، ریحان و روغن زیتون',
        price: 38000,
        available: false,
        featured: false,
        ingredients: ['نان', 'گوجه', 'ریحان', 'روغن زیتون'],
        allergens: ['گلوتن'],
        image: '🍅'
      }
    ]
  },
  {
    id: 2,
    name: 'غذای اصلی',
    nameEn: 'Main Course',
    products: [
      {
        id: 201,
        name: 'چلوکباب کوبیده',
        nameEn: 'Koobideh Kebab',
        description: 'غذای سنتی ایرانی با برنج زعفرانی',
        price: 185000,
        available: true,
        featured: true,
        ingredients: ['گوشت چرخ‌کرده', 'برنج', 'گوجه کبابی', 'کره'],
        allergens: [],
        image: '🍢'
      },
      {
        id: 202,
        name: 'قورمه‌سبزی',
        nameEn: 'Ghormeh Sabzi',
        description: 'خورشت سنتی با سبزی و گوشت',
        price: 165000,
        available: true,
        featured: true,
        ingredients: ['سبزی قورمه', 'گوشت', 'لوبیا قرمز', 'لیمو عمانی'],
        allergens: [],
        image: '🥘'
      },
      {
        id: 203,
        name: 'جوجه‌کباب',
        nameEn: 'Joojeh Kebab',
        description: 'جوجه کباب با زعفران و برنج',
        price: 175000,
        available: true,
        featured: false,
        ingredients: ['مرغ', 'زعفران', 'برنج', 'گوجه'],
        allergens: [],
        image: '🍗'
      },
      {
        id: 204,
        name: 'فسنجان',
        nameEn: 'Fesenjan',
        description: 'خورشت فسنجان با گردو و انار',
        price: 195000,
        available: true,
        featured: false,
        ingredients: ['گردو', 'رب انار', 'مرغ', 'پیاز'],
        allergens: ['آجیل'],
        image: '🍛'
      },
      {
        id: 205,
        name: 'زرشک‌پلو با مرغ',
        nameEn: 'Zereshk Polo',
        description: 'برنج زرشکی با مرغ زعفرانی',
        price: 155000,
        available: false,
        featured: false,
        ingredients: ['برنج', 'زرشک', 'مرغ', 'زعفران'],
        allergens: [],
        image: '🍚'
      }
    ]
  },
  {
    id: 3,
    name: 'نوشیدنی',
    nameEn: 'Beverages',
    products: [
      {
        id: 301,
        name: 'چای زعفرانی',
        nameEn: 'Saffron Tea',
        description: 'چای دم‌کرده با زعفران',
        price: 25000,
        available: true,
        featured: true,
        ingredients: ['چای', 'زعفران', 'نبات'],
        allergens: [],
        image: '🍵'
      },
      {
        id: 302,
        name: 'قهوه ترک',
        nameEn: 'Turkish Coffee',
        description: 'قهوه سنتی تلخ',
        price: 30000,
        available: true,
        featured: false,
        ingredients: ['قهوه', 'شکر', 'هل'],
        allergens: [],
        image: '☕'
      },
      {
        id: 303,
        name: 'دوغ',
        nameEn: 'Doogh',
        description: 'دوغ سنتی با نعنا',
        price: 18000,
        available: true,
        featured: false,
        ingredients: ['ماست', 'آب', 'نعنا', 'نمک'],
        allergens: ['لبنیات'],
        image: '🥛'
      },
      {
        id: 304,
        name: 'شربت بهارنارنج',
        nameEn: 'Orange Blossom Syrup',
        description: 'شربت خنک با بهارنارنج',
        price: 22000,
        available: true,
        featured: false,
        ingredients: ['بهارنارنج', 'شکر', 'آب', 'یخ'],
        allergens: [],
        image: '🧃'
      }
    ]
  },
  {
    id: 4,
    name: 'دسر',
    nameEn: 'Desserts',
    products: [
      {
        id: 401,
        name: 'باقلوا',
        nameEn: 'Baklava',
        description: 'شیرینی سنتی با پسته و بادام',
        price: 55000,
        available: true,
        featured: true,
        ingredients: ['فیلو', 'پسته', 'بادام', 'شربت'],
        allergens: ['گلوتن', 'آجیل'],
        image: '🍮'
      },
      {
        id: 402,
        name: 'شله‌زرد',
        nameEn: 'Sholeh Zard',
        description: 'دسر سنتی با زعفران و گلاب',
        price: 32000,
        available: true,
        featured: false,
        ingredients: ['برنج', 'زعفران', 'گلاب', 'شکر', 'دارچین'],
        allergens: [],
        image: '🍯'
      },
      {
        id: 403,
        name: 'فرنی',
        nameEn: 'Fereni',
        description: 'فرنی با آرد برنج و شیر',
        price: 28000,
        available: true,
        featured: false,
        ingredients: ['آرد برنج', 'شیر', 'شکر', 'گلاب'],
        allergens: ['لبنیات'],
        image: '🍚'
      }
    ]
  }
];

// Helper function to format Persian price
function formatPrice(price, currency = 'تومان', usePersianDigits = true) {
  const formatted = price.toLocaleString('en-US');
  if (usePersianDigits) {
    const persianDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    return formatted.replace(/\d/g, d => persianDigits[d]) + ' ' + currency;
  }
  return formatted + ' ' + currency;
}
