import http from 'node:http';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.dirname(fileURLToPath(import.meta.url));
const PORT = 8080;

const IMAGE_ALIASES = {
  'chocolate-brownie-fudgy-stack-plate-over-3.jpg': 'chocolate-brownie-fudgy-stack-plate-over-3.webp',
  'chocolate-chip-cookies-stack-warm-baked-1.jpg': 'chocolate-chip-cookies-stack-warm-baked-1.png',
  'chocolate-chip-cookies-stack-warm-baked-3.jpg': 'chocolate-chip-cookies-stack-warm-baked-3.png',
  'chocolate-chip-cookies-stack-warm-baked-5.jpg': 'chocolate-chip-cookies-stack-warm-baked-5.png',
  'grilled-steak-fine-dining-dark-moody-foo-2.jpg': 'grilled-steak-fine-dining-dark-moody-foo-2.webp',
  'persian-tea-traditional-iranian-chai-1.jpg': 'saffron-tea-persian-glass-cup-1.jpg',
  'tiramisu-classic-italian-dessert-duste-1.jpg': 'chocolate-dessert-cake-fine-dining-plate-1.jpg',
  'tropical-smoothie-bowl-fresh-fruit-1.jpg': 'fresh-juice-smoothie-colorful-glass-phot-1.jpg',
};

const MIME = {
  '.html': 'text/html; charset=utf-8',
  '.js': 'application/javascript; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.json': 'application/json; charset=utf-8',
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.png': 'image/png',
  '.webp': 'image/webp',
  '.svg': 'image/svg+xml',
  '.woff': 'font/woff',
  '.woff2': 'font/woff2',
  '.ttf': 'font/ttf',
};

const THEMES = [
  { id: 1, file: 'theme-01.html', thumb: '/previews/theme-01.jpg', name: 'رستوران سرآشپز — سرمه‌ای و طلایی', style: 'کارت‌های بشقابی دایره‌ای و نوار دسته‌بندی سرمه‌ای', cat: 'رستوران ایرانی' },
  { id: 2, file: 'theme-02.html', thumb: '/previews/theme-02.jpg', name: 'شیرینی‌سرای نبات — پوستر قنادی', style: 'پوستر کرم‌رنگ با ردیف‌های متناوب و فوتر قهوه‌ای', cat: 'کافه و شیرینی' },
  { id: 3, file: 'theme-03.html', thumb: '/previews/theme-03.jpg', name: 'رستوران مسیر سبز — ستون مارپیچ', style: 'ستون مرکزی کرم مارپیچ با بشقاب‌های دایره‌ای متناوب', cat: 'رستوران و گریل' },
  { id: 4, file: 'theme-04.html', thumb: '/previews/theme-04.jpg', name: 'کافه نعنا — دو رنگ قهوه و کرم', style: 'پس‌زمینه نعنایی، دسته‌بندی کپسولی و جزئیات دورنگ کرم‌قهوه‌ای', cat: 'کافه' },
  { id: 5, file: 'theme-05.html', thumb: '/images/hero-night-grill-flames.webp', name: 'گریل و کافه شبانه — استیک و لانژ', style: 'تم ذغالی و مس سوخته با هیروی آتش زنده، برش‌های امضای سرآشپز و ۴۰ آیتم در ۸ دسته‌بندی', cat: 'فست‌فود و گریل' },
  { id: 6, file: 'theme-06.html', thumb: '/previews/theme-06.jpg', name: 'کافه خامه — نئومورفیک و کارت ویژه', style: 'کارت ویژه برجسته با نقطه‌های صفحه‌بندی و سایه‌های نرم نئومورفیک', cat: 'کافه و صبحانه' },
  { id: 7, file: 'theme-07.html', thumb: '/images/hero-rangin-world-table.webp', name: 'رنگین‌نوار — کافه و رستوران بین‌المللی', style: 'چیدمان مجله‌ای عاجی گرم با کدگذاری رنگی ۴ فرهنگ آشپزی جهان در ۴۲ آیتم', cat: 'مدرن و خلاقانه' },
  { id: 8, file: 'theme-08.html', thumb: '/previews/theme-08.jpg', name: 'رستوران زیتون سبز — تب‌های عمودی چرخیده', style: 'نوار دسته‌بندی عمودی در حاشیه، هدر زیتونی و کارت‌های خاکی‌سبز', cat: 'رستوران ایرانی' },
  { id: 9, file: 'theme-09.html', thumb: '/previews/theme-09.jpg', name: 'رستوران ادیتوریال ونیز — دایره‌های متصل', style: 'بوم سرمه‌ای تیره با بشقاب‌های دایره‌ای متناوب، خطوط طلایی و نشان وزن', cat: 'لوکس و مجلسی' },
  { id: 10, file: 'theme-10.html', thumb: '/previews/theme-10.jpg', name: 'کافه ماتنادانگ — پوستر پنج‌ستونه شماره‌دار', style: 'ستون‌های شماره‌دار ۰۱ تا ۰۵ با عکس در پایین و نوار پیشنهاد ویژه', cat: 'کافه و شیرینی' },
  { id: 11, file: 'theme-11.html', thumb: '/images/avocado-soup-overhead.webp', name: 'لاروش — آشپزخانه فرنگی (بازسازی مرجع)', style: 'پوستر ادیتوریال بی‌کادر با ردیف‌های زیگزاگ بشقاب، حلقه قلم‌زده و مُهر پایین', cat: 'لوکس و مجلسی' },
  { id: 12, file: 'theme-12.html', thumb: '/images/hero-modern-blue-bowls.webp', name: 'گریل‌خانه مدرن بلو — تغذیه ورزشی', style: 'برند تخصصی فیتنس با پالت سرمه‌ای نفتی و سبز طبیعی، ماکروهای محاسبه‌شده و ۴۰ وعده', cat: 'رستوران و گریل' },
  { id: 13, file: 'theme-13.html', thumb: '/images/belgian-waffle-berries.webp', name: 'کافه موج کاکائو — تقسیم S-Curve (بازسازی مرجع)', style: 'پوستر تمام‌قد کرم و کاکائویی با موج S-curve پیوسته و برچسب‌های منحنی روی موج', cat: 'کافه و شیرینی' },
  { id: 14, file: 'theme-14.html', thumb: '/images/hero-khaneh-irani.webp', name: 'خانه ایرانی — معماری ارسی و گچ‌بری گرم', style: 'قاب طاق جناقی ارسی، نوار پیشکش سرآشپز، ستون فهرست چسبان و کارت‌های طاق‌دار', cat: 'رستوران سنتی ایرانی' },
  { id: 15, file: 'theme-15.html', thumb: '/images/hero-eyvan-firoozeh.webp', name: 'ایوان فیروزه‌ای — شبستان لاجوردی و حوض', style: 'نوار کاشی هندسی، قوس دوپله عمارت، تب‌های کاشی‌نشان و شربت‌خانه شیشه‌ای حوض', cat: 'رستوران سنتی ایرانی' },
  { id: 16, file: 'theme-16.html', thumb: '/images/hero-sofrehkhaneh-asil.webp', name: 'سفره‌خانه اصیل — ترمه، چوب گردو و سماور', style: 'سفره‌نامه دوقسمتی کاغذ گرم و چوب گردو با مدالیون‌های مسی و سایدبار سماورخانه', cat: 'رستوران سنتی ایرانی' },
];

const SHOWCASE_HTML = `<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>گالری زنده ۱۶ قالب منوی دیجیتال</title>
  <link rel="preload" href="/fonts/YekanBakhFaNum.ttf" as="font" type="font/ttf" crossorigin>
  <link rel="stylesheet" href="/fonts/fonts.css">
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'YekanBakhFaNum','Vazirmatn',system-ui,sans-serif;font-synthesis:none;background:#0f172a;color:#f8fafc;min-height:100vh}
    .topbar{position:sticky;top:0;z-index:40;background:rgba(15,23,42,.92);backdrop-filter:blur(12px);border-bottom:1px solid #1e293b;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px}
    .brand{display:flex;align-items:center;gap:10px}
    .brand h1{font-size:18px;font-weight:800;color:#fff}
    .brand span{font-size:12px;background:#4f46e5;padding:3px 10px;border-radius:999px;color:#fff;font-weight:700}
    .filters{display:flex;gap:8px;flex-wrap:wrap}
    .fbtn{background:#1e293b;color:#cbd5e1;border:1px solid #334155;padding:7px 14px;border-radius:999px;cursor:pointer;font-family:inherit;font-size:12px;font-weight:600}
    .fbtn.active{background:#4f46e5;color:#fff;border-color:#4f46e5}
    .grid{max-width:1320px;margin:28px auto;padding:0 24px 60px;display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px}
    .card{background:#1e293b;border:1px solid #334155;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;transition:transform .2s,border-color .2s}
    .card:hover{transform:translateY(-4px);border-color:#6366f1}
    .thumb{position:relative;aspect-ratio:4/3;background:#020617;overflow:hidden;cursor:pointer}
    .thumb img{width:100%;height:100%;object-fit:cover}
    .num{position:absolute;top:10px;right:10px;background:rgba(15,23,42,.85);color:#fff;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:800}
    .cat{position:absolute;top:10px;left:10px;background:rgba(79,70,229,.9);color:#fff;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:700}
    .cbody{padding:16px;display:flex;flex-direction:column;gap:8px;flex:1}
    .cbody h2{font-size:15px;font-weight:700;color:#fff}
    .cbody p{font-size:13px;color:#94a3b8;line-height:1.5;flex:1}
    .cactions{display:flex;gap:8px;margin-top:6px}
    .btn{flex:1;padding:9px 12px;border-radius:10px;border:none;cursor:pointer;font-family:inherit;font-size:12px;font-weight:700;text-align:center;text-decoration:none}
    .btn-primary{background:#4f46e5;color:#fff}
    .btn-outline{background:#0f172a;color:#e2e8f0;border:1px solid #334155}
    .viewer{position:fixed;inset:0;z-index:100;background:rgba(2,6,23,.95);display:none;flex-direction:column}
    .viewer.open{display:flex}
    .vbar{display:flex;justify-content:space-between;align-items:center;padding:12px 20px;background:#0f172a;border-bottom:1px solid #1e293b;gap:12px;flex-wrap:wrap}
    .vcontrols{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
    .vbtn{background:#1e293b;color:#e2e8f0;border:1px solid #334155;padding:7px 14px;border-radius:8px;cursor:pointer;font-family:inherit;font-size:12px;font-weight:700;text-decoration:none}
    .vbtn.active{background:#4f46e5;border-color:#4f46e5;color:#fff}
    .vbtn.close{background:#dc2626;border-color:#dc2626;color:#fff}
    .stage{flex:1;display:flex;justify-content:center;align-items:center;padding:16px;overflow:hidden}
    .frame-wrap{height:100%;width:390px;max-width:100%;background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 24px 80px rgba(0,0,0,.6);border:6px solid #1e293b;transition:width .25s}
    .frame-wrap.tablet{width:768px;border-radius:16px}
    .frame-wrap.desktop{width:100%;border-radius:10px;border-width:2px}
    iframe{width:100%;height:100%;border:none;background:#fff}
  </style>
</head>
<body>
  <header class="topbar">
    <div class="brand">
      <h1>گالری زنده ۱۶ قالب منوی دیجیتال</h1>
      <span>محیط پیش‌نمایش تعاملی (شامل ۳ قالب سنتی ایرانی)</span>
    </div>
    <div class="filters" id="filters"></div>
  </header>

  <main class="grid" id="grid"></main>

  <div class="viewer" id="viewer">
    <div class="vbar">
      <div class="vcontrols">
        <button class="vbtn" onclick="step(-1)">→ قالب قبلی</button>
        <strong id="vtitle" style="font-size:14px"></strong>
        <button class="vbtn" onclick="step(1)">قالب بعدی ←</button>
      </div>
      <div class="vcontrols">
        <button class="vbtn active" id="vp-mobile" onclick="setVp('mobile')">موبایل (390px)</button>
        <button class="vbtn" id="vp-tablet" onclick="setVp('tablet')">تبلت (768px)</button>
        <button class="vbtn" id="vp-desktop" onclick="setVp('desktop')">دسکتاپ (تمام‌عرض)</button>
        <a class="vbtn" id="vnewtab" href="#" target="_blank" rel="noopener">باز کردن تمام‌صفحه ↗</a>
        <button class="vbtn close" onclick="closeViewer()">بستن ×</button>
      </div>
    </div>
    <div class="stage">
      <div class="frame-wrap" id="frameWrap">
        <iframe id="vframe" src="about:blank"></iframe>
      </div>
    </div>
  </div>

  <script>
    const THEMES = ${JSON.stringify(THEMES)};
    const cats = ['همه', ...new Set(THEMES.map(t => t.cat))];
    let activeCat = 'همه';
    let currentIdx = 0;

    function renderFilters() {
      document.getElementById('filters').innerHTML = cats.map(c =>
        '<button class="fbtn ' + (c === activeCat ? 'active' : '') + '" onclick="setCat(\\'' + c + '\\')">' + c + '</button>'
      ).join('');
    }
    window.setCat = (c) => { activeCat = c; renderFilters(); renderGrid(); };

    function renderGrid() {
      const list = activeCat === 'همه' ? THEMES : THEMES.filter(t => t.cat === activeCat);
      document.getElementById('grid').innerHTML = list.map(t => {
        return '<div class="card">' +
          '<div class="thumb" onclick="openViewer(' + t.id + ')">' +
            '<img src="' + t.thumb + '" alt="' + t.name + '">' +
            '<span class="num">#' + String(t.id).padStart(2, '0') + '</span>' +
            '<span class="cat">' + t.cat + '</span>' +
          '</div>' +
          '<div class="cbody">' +
            '<h2>' + t.name + '</h2>' +
            '<p>' + t.style + '</p>' +
            '<div class="cactions">' +
              '<button class="btn btn-primary" onclick="openViewer(' + t.id + ')">پیش‌نمایش تعاملی</button>' +
              '<a class="btn btn-outline" href="/' + t.file + '" target="_blank" rel="noopener">تمام‌صفحه</a>' +
            '</div>' +
          '</div>' +
        '</div>';
      }).join('');
    }

    window.openViewer = (id) => {
      currentIdx = THEMES.findIndex(t => t.id === id);
      if (currentIdx < 0) currentIdx = 0;
      loadCurrent();
      document.getElementById('viewer').classList.add('open');
    };
    window.closeViewer = () => {
      document.getElementById('viewer').classList.remove('open');
      document.getElementById('vframe').src = 'about:blank';
    };
    window.step = (dir) => {
      currentIdx = (currentIdx + dir + THEMES.length) % THEMES.length;
      loadCurrent();
    };
    function loadCurrent() {
      const t = THEMES[currentIdx];
      document.getElementById('vtitle').textContent = '#' + String(t.id).padStart(2, '0') + ' — ' + t.name;
      document.getElementById('vframe').src = '/' + t.file;
      document.getElementById('vnewtab').href = '/' + t.file;
    }
    window.setVp = (mode) => {
      const fw = document.getElementById('frameWrap');
      fw.className = 'frame-wrap' + (mode === 'mobile' ? '' : ' ' + mode);
      ['mobile', 'tablet', 'desktop'].forEach(m => {
        document.getElementById('vp-' + m).classList.toggle('active', m === mode);
      });
    };
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeViewer();
    });

    renderFilters();
    renderGrid();
  </script>
</body>
</html>`;

const server = http.createServer((req, res) => {
  const urlPath = decodeURIComponent((req.url || '/').split('?')[0]);

  if (urlPath === '/' || urlPath === '/index.html') {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(SHOWCASE_HTML);
    return;
  }

  let rel = urlPath.replace(/^\/+/, '');
  if (rel.startsWith('images/')) {
    const base = path.basename(rel);
    if (IMAGE_ALIASES[base]) {
      rel = 'images/' + IMAGE_ALIASES[base];
    }
  }

  const filePath = path.resolve(ROOT, rel);
  if (!filePath.startsWith(ROOT)) {
    res.writeHead(403);
    res.end('Forbidden');
    return;
  }

  fs.readFile(filePath, (err, data) => {
    if (err) {
      res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
      res.end('Not found');
      return;
    }
    const ext = path.extname(filePath).toLowerCase();
    res.writeHead(200, {
      'Content-Type': MIME[ext] || 'application/octet-stream',
      'Cache-Control': 'no-cache',
    });
    res.end(data);
  });
});

server.listen(PORT, '0.0.0.0', () => {
  console.log(`Menu Showcase Preview running on http://0.0.0.0:${PORT}`);
});
