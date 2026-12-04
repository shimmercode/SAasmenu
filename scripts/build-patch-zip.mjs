#!/usr/bin/env node
import { createHash } from 'node:crypto';
import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';

const ROOT = process.cwd();
const OUT_ZIP = path.resolve(ROOT, process.argv[2] || 'dist/digital-menu-saas-production-fix-v1.0.0.zip');
const STAGING_DIR = '/tmp/patch-build-v1.0.0';

const PATCH_FILES = [
  'saas-platform/app/Controllers/AdminController.php',
  'saas-platform/app/Controllers/AuthController.php',
  'saas-platform/app/Controllers/CategoryController.php',
  'saas-platform/app/Controllers/DomainController.php',
  'saas-platform/app/Controllers/MediaController.php',
  'saas-platform/app/Controllers/OnboardingController.php',
  'saas-platform/app/Controllers/PaymentController.php',
  'saas-platform/app/Controllers/ProductController.php',
  'saas-platform/app/Controllers/QrController.php',
  'saas-platform/app/Controllers/RestaurantController.php',
  'saas-platform/app/Controllers/SubscriptionController.php',
  'saas-platform/app/Core/Auth/AuthService.php',
  'saas-platform/app/Core/Database.php',
  'saas-platform/app/Core/Http/Middleware/AdminMiddleware.php',
  'saas-platform/app/Core/Http/Middleware/AuthMiddleware.php',
  'saas-platform/app/Core/Http/Middleware/SubscriptionMiddleware.php',
  'saas-platform/app/Core/Http/Middleware/TenantMiddleware.php',
  'saas-platform/app/Core/Http/Request.php',
  'saas-platform/app/Core/Http/Response.php',
  'saas-platform/app/Core/Http/Router.php',
  'saas-platform/app/Core/Model.php',
  'saas-platform/app/Models/Category.php',
  'saas-platform/app/Models/Product.php',
  'saas-platform/app/Models/Tenant.php',
  'saas-platform/app/Services/DomainService.php',
  'saas-platform/app/Services/MediaService.php',
  'saas-platform/app/Services/OnboardingService.php',
  'saas-platform/app/Services/Payment/PaymentService.php',
  'saas-platform/app/Services/Payment/SandboxGateway.php',
  'saas-platform/app/Services/Payment/ZarinpalGateway.php',
  'saas-platform/app/Services/QrCodeService.php',
  'saas-platform/app/Services/SubscriptionService.php',
  'saas-platform/app/Services/ThemeRenderer.php',
  'saas-platform/app/Support/helpers.php',
  'saas-platform/bootstrap/app.php',
  'saas-platform/public/.htaccess',
  'saas-platform/public/admin/index.php',
  'saas-platform/public/index.php',
  'saas-platform/public/uploads/.htaccess',
  'saas-platform/routes/api.php',
  'saas-platform/tests/run_audit_suite.php',
];

const DOC_MAPPINGS = [
  ['docs/patch-v1.0.0/PATCH-INSTRUCTIONS.md', 'PATCH-INSTRUCTIONS.md'],
  ['docs/patch-v1.0.0/CHANGELOG.md', 'CHANGELOG.md'],
  ['docs/patch-v1.0.0/QA-REPORT.md', 'QA-REPORT.md'],
];

function sha256(filePath) {
  return createHash('sha256').update(fs.readFileSync(filePath)).digest('hex');
}

fs.rmSync(STAGING_DIR, { recursive: true, force: true });
fs.mkdirSync(STAGING_DIR, { recursive: true });
fs.mkdirSync(path.dirname(OUT_ZIP), { recursive: true });
if (fs.existsSync(OUT_ZIP)) {
  fs.unlinkSync(OUT_ZIP);
}

const manifestEntries = [];

for (const rel of PATCH_FILES) {
  if (rel.includes('resources/themes/') || rel.includes('public/build/') || rel.includes('.env')) {
    throw new Error(`Forbidden path in minimal patch: ${rel}`);
  }
  const src = path.join(ROOT, rel);
  if (!fs.existsSync(src)) {
    throw new Error(`Missing patch source file: ${rel}`);
  }
  const dest = path.join(STAGING_DIR, rel);
  fs.mkdirSync(path.dirname(dest), { recursive: true });
  fs.copyFileSync(src, dest);
  manifestEntries.push({
    path: rel,
    size: fs.statSync(dest).size,
    sha256: sha256(dest),
  });
}

for (const [srcRel, destRel] of DOC_MAPPINGS) {
  const src = path.join(ROOT, srcRel);
  const dest = path.join(STAGING_DIR, destRel);
  fs.copyFileSync(src, dest);
  manifestEntries.push({
    path: destRel,
    size: fs.statSync(dest).size,
    sha256: sha256(dest),
  });
}

const manifest = {
  package: 'digital-menu-saas-production-fix-v1.0.0',
  version: '1.0.0',
  created_at: new Date().toISOString(),
  readiness_status: 'READY FOR STAGING',
  excludes_protected_themes: true,
  excludes_public_build: true,
  file_count: manifestEntries.length + 1,
  files: manifestEntries,
};

fs.writeFileSync(
  path.join(STAGING_DIR, 'PATCH-MANIFEST.json'),
  JSON.stringify(manifest, null, 2) + '\n',
  'utf8'
);

execFileSync('zip', ['-r', '-q', OUT_ZIP, '.'], { cwd: STAGING_DIR });

const zipStat = fs.statSync(OUT_ZIP);
const zipSha = sha256(OUT_ZIP);
const zipList = execFileSync('unzip', ['-Z1', OUT_ZIP], { encoding: 'utf8' }).trim().split('\n');

console.log(JSON.stringify({
  zip_path: path.relative(ROOT, OUT_ZIP),
  bytes: zipStat.size,
  sha256: zipSha,
  total_entries: zipList.length,
  sample_entries: zipList.slice(0, 10),
}, null, 2));
