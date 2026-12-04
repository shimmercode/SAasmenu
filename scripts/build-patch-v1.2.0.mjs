#!/usr/bin/env node
import { createHash } from 'node:crypto';
import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';

const ROOT = process.cwd();
const OUT_ZIP = path.resolve(ROOT, process.argv[2] || 'dist/digital-menu-saas-v1.2.0-patch.zip');
const STAGING_DIR = '/tmp/patch-build-v1.2.0';

const PATCH_PATHS = [
  'saas-platform/app/Models/Theme.php',
  'saas-platform/app/Controllers/AdminController.php',
  'saas-platform/app/Controllers/OnboardingController.php',
  'saas-platform/app/Controllers/TenantController.php',
  'saas-platform/app/Services/OnboardingService.php',
  'saas-platform/app/Services/ThemeCatalogService.php',
  'saas-platform/app/Services/ThemeRenderer.php',
  'saas-platform/app/Support/helpers.php',
  'saas-platform/public/admin/index.php',
  'saas-platform/resources/views/app.html',
  'saas-platform/routes/api.php',
  'saas-platform/public/themes-assets/previews',
  'saas-platform/public/build/js',
  'saas-platform/public/build/assets',
  'saas-platform/public/build/.vite',
];

const DOC_MAPPINGS = [
  ['docs/release-v1.2.0/AUDIT-AND-THEMES-STATUS.md', 'AUDIT-AND-THEMES-STATUS.md'],
  ['docs/release-v1.2.0/QA-AND-DEMO-REPORT.md', 'QA-AND-DEMO-REPORT.md'],
  ['docs/release-v1.2.0/CPANEL-INSTALL-AND-ROLLBACK.md', 'CPANEL-INSTALL-AND-ROLLBACK.md'],
];

function sha256(filePath) {
  return createHash('sha256').update(fs.readFileSync(filePath)).digest('hex');
}

fs.rmSync(STAGING_DIR, { recursive: true, force: true });
fs.mkdirSync(STAGING_DIR, { recursive: true });
fs.mkdirSync(path.dirname(OUT_ZIP), { recursive: true });
if (fs.existsSync(OUT_ZIP)) fs.unlinkSync(OUT_ZIP);

const manifestEntries = [];

function copyEntry(rel) {
  if (rel.includes('resources/themes/') || rel.endsWith('.env') || rel.includes('node_modules')) {
    throw new Error(`Forbidden path in v1.2.0 patch: ${rel}`);
  }
  const src = path.join(ROOT, rel);
  if (!fs.existsSync(src)) {
    throw new Error(`Missing patch source: ${rel}`);
  }
  const stat = fs.statSync(src);
  if (stat.isDirectory()) {
    for (const child of fs.readdirSync(src)) {
      copyEntry(path.join(rel, child));
    }
    return;
  }
  const dest = path.join(STAGING_DIR, rel);
  fs.mkdirSync(path.dirname(dest), { recursive: true });
  fs.copyFileSync(src, dest);
  if (/\.(php|html|js|css|json|md)$/i.test(rel)) {
    const txt = fs.readFileSync(dest, 'utf8');
    if (txt.includes('/home/user/SAasmenu') || txt.includes('e2b.app')) {
      throw new Error(`Sandbox path reference found in patch file: ${rel}`);
    }
  }
  manifestEntries.push({
    path: rel,
    size: fs.statSync(dest).size,
    sha256: sha256(dest),
  });
}

for (const rel of PATCH_PATHS) {
  copyEntry(rel);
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
  package: 'digital-menu-saas-v1.2.0-patch',
  version: '1.2.0',
  created_at: new Date().toISOString(),
  excludes_protected_themes: true,
  includes_prebuilt_vite_assets: true,
  file_count: manifestEntries.length + 1,
  files: manifestEntries,
};

fs.writeFileSync(
  path.join(STAGING_DIR, 'PATCH-MANIFEST.json'),
  JSON.stringify(manifest, null, 2) + '\n',
  'utf8'
);

execFileSync('zip', ['-r', '-q', OUT_ZIP, '.'], { cwd: STAGING_DIR });
fs.rmSync(STAGING_DIR, { recursive: true, force: true });

const zipStat = fs.statSync(OUT_ZIP);
console.log(JSON.stringify({
  zip_path: path.relative(ROOT, OUT_ZIP),
  bytes: zipStat.size,
  sha256: sha256(OUT_ZIP),
  file_count: manifest.file_count,
}, null, 2));
