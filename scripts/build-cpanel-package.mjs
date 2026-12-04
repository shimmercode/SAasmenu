#!/usr/bin/env node
/**
 * Build standalone cPanel installation ZIP:
 *   dist/saasmenu-cpanel-v1.0.0-rc1.zip
 *
 * - Zero Node.js, npm, Git, SSH, or build steps required on cPanel host
 * - Public DocumentRoot strictly isolated to `public/`
 * - Includes prebuilt `public/build/{js,assets,.vite}`, `public/themes-assets/`,
 *   `public/cpanel-install.php` (locked by default), `app/`, `bootstrap/`, `config/`,
 *   `database/migrations/` (001-017), `resources/themes/` (16 themes), `routes/`,
 *   `scripts/migrate.php`, `docs/theme-expansion/protected-themes-manifest.json`,
 *   5 Persian cPanel guides, `.env.example`, and `SHA256SUMS.txt`.
 */

import fs from 'node:fs';
import path from 'node:path';
import crypto from 'node:crypto';
import { execSync } from 'node:child_process';

const repoRoot = process.cwd();
const outZip = path.resolve(process.argv[2] || 'dist/saasmenu-cpanel-v1.0.0-rc1.zip');
const stageDir = `/tmp/saasmenu-cpanel-stage-${Date.now()}`;

const FORBIDDEN_PATTERNS = [
  /(^|\/)\.env$/i,
  /\.rar$/i,
  /\.tar\.gz$/i,
  /\.zip$/i,
  /backup/i,
  /(^|\/)node_modules(\/|$)/,
  /(^|\/)\.git(\/|$)/,
  /FINAL_SUMMARY\.md$/i,
  /PROJECT_STATUS\.md$/i,
  /staging-verify\.php$/i,
  /playwright/i,
  /\.log$/i,
  /install\.lock$/i,
];

const copyPath = (srcRel, dstRel) => {
  const src = path.join(repoRoot, srcRel);
  const dst = path.join(stageDir, dstRel);
  if (!fs.existsSync(src)) {
    throw new Error(`Missing required source path: ${srcRel}`);
  }
  const stat = fs.statSync(src);
  if (stat.isDirectory()) {
    fs.mkdirSync(dst, { recursive: true });
    for (const entry of fs.readdirSync(src)) {
      copyPath(path.join(srcRel, entry), path.join(dstRel, entry));
    }
    return;
  }
  if (FORBIDDEN_PATTERNS.some(rx => rx.test(srcRel))) {
    return;
  }
  fs.mkdirSync(path.dirname(dst), { recursive: true });
  fs.copyFileSync(src, dst);
};

// 1. Private SaaS runtime (extracted outside public_html, or parent of public/)
for (const dir of ['app', 'bootstrap', 'config', 'database/migrations', 'resources/themes', 'resources/views', 'routes']) {
  copyPath(`saas-platform/${dir}`, dir);
}
copyPath('saas-platform/scripts/migrate.php', 'scripts/migrate.php');
copyPath('saas-platform/.env.example', '.env.example');
copyPath('docs/theme-expansion/protected-themes-manifest.json', 'docs/theme-expansion/protected-themes-manifest.json');

// 2. Public DocumentRoot (`public/` ONLY)
copyPath('saas-platform/public/index.php', 'public/index.php');
copyPath('saas-platform/public/.htaccess', 'public/.htaccess');
copyPath('saas-platform/public/cpanel-install.php', 'public/cpanel-install.php');
copyPath('saas-platform/public/admin/index.php', 'public/admin/index.php');
copyPath('saas-platform/public/themes-assets', 'public/themes-assets');

// Copy ONLY Vite-compiled build outputs (exclude Vite publicDir duplicates)
for (const sub of ['js', 'assets', '.vite']) {
  const srcSub = `saas-platform/public/build/${sub}`;
  if (fs.existsSync(path.join(repoRoot, srcSub))) {
    copyPath(srcSub, `public/build/${sub}`);
  }
}

// 3. Persian cPanel guides + v1.2.0 audit/QA/rollback guides at package root
for (const guide of ['INSTALL.md', 'CPANEL-CHECKLIST.md', 'DATABASE-MIGRATION.md', 'SECURITY.md', 'TROUBLESHOOTING.md']) {
  copyPath(`docs/cpanel/${guide}`, guide);
}
for (const doc of ['AUDIT-AND-THEMES-STATUS.md', 'QA-AND-DEMO-REPORT.md', 'CPANEL-INSTALL-AND-ROLLBACK.md']) {
  if (fs.existsSync(path.join(repoRoot, `docs/release-v1.2.0/${doc}`))) {
    copyPath(`docs/release-v1.2.0/${doc}`, doc);
  }
}

// 4. Writable placeholders (no 777, no logs/uploads data)
for (const placeholderDir of ['storage/logs', 'storage/app/public', 'storage/cache', 'public/uploads']) {
  const full = path.join(stageDir, placeholderDir);
  fs.mkdirSync(full, { recursive: true });
  fs.writeFileSync(path.join(full, '.gitkeep'), '');
}

// 5. Security & Sandbox path scan + SHA256SUMS.txt
const allFiles = [];
const walk = (d) => {
  for (const e of fs.readdirSync(d)) {
    const full = path.join(d, e);
    if (fs.statSync(full).isDirectory()) walk(full);
    else allFiles.push(full);
  }
};
walk(stageDir);
allFiles.sort();

const sumLines = [];
for (const f of allFiles) {
  const rel = path.relative(stageDir, f);
  if (FORBIDDEN_PATTERNS.some(rx => rx.test(rel))) {
    throw new Error(`Forbidden file leaked into cPanel ZIP: ${rel}`);
  }
  if (/\.(php|html|js|css|json|sql|md|htaccess)$/i.test(rel)) {
    const txt = fs.readFileSync(f, 'utf8');
    if (txt.includes('/home/user/SAasmenu') || txt.includes('e2b.app')) {
      throw new Error(`Sandbox path reference found in packaged file: ${rel}`);
    }
  }
  const hash = crypto.createHash('sha256').update(fs.readFileSync(f)).digest('hex');
  sumLines.push(`${hash}  ${rel}`);
}
fs.writeFileSync(path.join(stageDir, 'SHA256SUMS.txt'), sumLines.join('\n') + '\n');

fs.mkdirSync(path.dirname(outZip), { recursive: true });
if (fs.existsSync(outZip)) fs.unlinkSync(outZip);
execSync(`cd "${stageDir}" && zip -rq "${outZip}" .`);

const zipSha = crypto.createHash('sha256').update(fs.readFileSync(outZip)).digest('hex');
const zipSize = fs.statSync(outZip).size;
fs.rmSync(stageDir, { recursive: true, force: true });

console.log(JSON.stringify({
  zip_path: path.relative(repoRoot, outZip),
  zip_size_bytes: zipSize,
  zip_sha256: zipSha,
  packaged_files_count: allFiles.length + 1,
}, null, 2));
