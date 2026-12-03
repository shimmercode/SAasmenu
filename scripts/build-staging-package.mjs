#!/usr/bin/env node
/**
 * Build a clean, self-contained Staging release tarball excluding:
 *   - .env (real secrets), passwords, backups, temp files, node_modules, .git
 *   - internal summaries / archives (FINAL_SUMMARY.md, PROJECT_STATUS.md, themes.rar)
 * Includes SHA256SUMS.txt covering every file in the release package.
 */

import fs from 'node:fs';
import path from 'node:path';
import crypto from 'node:crypto';
import { execSync } from 'node:child_process';

const repoRoot = process.cwd();
const outTar = path.resolve(process.argv[2] || '/tmp/saasmenu-staging-release-20261203.tar.gz');
const stageDir = `/tmp/saasmenu-staging-stage-${Date.now()}`;
const pkgRoot = path.join(stageDir, 'saasmenu-staging');

const FORBIDDEN_PATTERNS = [
  /(^|\/)\.env$/i,
  /\.rar$/i,
  /\.tar\.gz$/i,
  /backup/i,
  /(^|\/)node_modules(\/|$)/,
  /(^|\/)\.git(\/|$)/,
  /FINAL_SUMMARY\.md$/i,
  /PROJECT_STATUS\.md$/i,
  /\.log$/i,
];

const copyFiltered = (srcRel, dstRel = srcRel) => {
  const src = path.join(repoRoot, srcRel);
  const dst = path.join(pkgRoot, dstRel);
  if (!fs.existsSync(src)) {
    throw new Error(`Required staging path missing: ${srcRel}`);
  }
  const stat = fs.statSync(src);
  if (stat.isDirectory()) {
    fs.mkdirSync(dst, { recursive: true });
    for (const entry of fs.readdirSync(src)) {
      copyFiltered(path.join(srcRel, entry), path.join(dstRel, entry));
    }
    return;
  }
  if (FORBIDDEN_PATTERNS.some(rx => rx.test(srcRel))) {
    return;
  }
  fs.mkdirSync(path.dirname(dst), { recursive: true });
  fs.copyFileSync(src, dst);
};

// 1. Essential SaaS runtime + Migration Runner + 17 Migrations + staging-verify
const includePaths = [
  'saas-platform/public',
  'saas-platform/app',
  'saas-platform/bootstrap',
  'saas-platform/config',
  'saas-platform/database/migrations',
  'saas-platform/resources/themes',
  'saas-platform/resources/views',
  'saas-platform/routes',
  'saas-platform/scripts/migrate.php',
  'saas-platform/scripts/staging-verify.php',
  'saas-platform/.env.example',
  'scripts/verify-protected-themes.mjs',
  'scripts/playwright-staging-audit.mjs',
  'docs/theme-expansion/protected-themes-manifest.json',
  'docs/staging/01-INSTALL-GUIDE.md',
  'docs/staging/02-PHP-APACHE-CONFIG.md',
  'docs/staging/03-MIGRATION-RUNBOOK.md',
  'docs/staging/04-REAL-TEST-EXECUTION-GUIDE.md',
  'docs/staging/05-PLAYWRIGHT-45-MATRIX.md',
];

for (const p of includePaths) {
  copyFiltered(p);
}

// Create clean empty writable placeholders for storage/
for (const dir of ['saas-platform/storage/logs', 'saas-platform/storage/app/public', 'saas-platform/public/uploads']) {
  const full = path.join(pkgRoot, dir);
  fs.mkdirSync(full, { recursive: true });
  fs.writeFileSync(path.join(full, '.gitkeep'), '');
}

// Walk package, verify zero forbidden files, compute SHA256SUMS.txt
const allFiles = [];
const walk = (dir) => {
  for (const e of fs.readdirSync(dir)) {
    const full = path.join(dir, e);
    if (fs.statSync(full).isDirectory()) walk(full);
    else allFiles.push(full);
  }
};
walk(pkgRoot);
allFiles.sort();

const sumLines = [];
for (const f of allFiles) {
  const rel = path.relative(pkgRoot, f);
  if (FORBIDDEN_PATTERNS.some(rx => rx.test(rel))) {
    throw new Error(`Forbidden file leaked into staging package: ${rel}`);
  }
  const hash = crypto.createHash('sha256').update(fs.readFileSync(f)).digest('hex');
  sumLines.push(`${hash}  ${rel}`);
}
fs.writeFileSync(path.join(pkgRoot, 'SHA256SUMS.txt'), sumLines.join('\n') + '\n');

execSync(`tar -czf "${outTar}" -C "${stageDir}" saasmenu-staging`);
const tarSha = crypto.createHash('sha256').update(fs.readFileSync(outTar)).digest('hex');
const tarSize = fs.statSync(outTar).size;
fs.rmSync(stageDir, { recursive: true, force: true });

console.log(JSON.stringify({
  package_path: outTar,
  package_size_bytes: tarSize,
  package_sha256: tarSha,
  packaged_files_count: allFiles.length + 1, // + SHA256SUMS.txt
}, null, 2));
