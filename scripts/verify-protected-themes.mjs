#!/usr/bin/env node
import fs from 'node:fs';
import crypto from 'node:crypto';
import path from 'node:path';
import { execSync } from 'node:child_process';

const TRUSTED_MANIFEST_SHA256 = '2c7ceffb03ff6b4fb09eac6daa6965ffccd7ef9cb3e59cdd091d0920edf74b51';
const EXPECTED_PROTECTED_IDS = ['01', '02', '03', '04', '06', '08', '09', '10', '11', '13', '14', '15', '16'];
const saasOnly = process.argv.includes('--saas-only');
const manifestPath = path.resolve('docs/theme-expansion/protected-themes-manifest.json');

if (!fs.existsSync(manifestPath)) {
  console.error('FAIL: Manifest missing:', manifestPath);
  process.exit(1);
}

const rawManifest = fs.readFileSync(manifestPath);
const manifestSha256 = crypto.createHash('sha256').update(rawManifest).digest('hex');
const manifest = JSON.parse(rawManifest.toString('utf8'));

// Always enforce the trusted reference SHA-256 so simultaneous edits to Manifest + theme files cannot bypass verification.
// Optional CLI/ENV override only adds an extra check; it never weakens the hardcoded trusted reference unless explicitly matched.
const argExpected = process.argv.find(a => a.startsWith('--expected-manifest-sha256='))?.split('=')[1]
  || process.env.PROTECTED_MANIFEST_SHA256 || TRUSTED_MANIFEST_SHA256;

if (manifestSha256 !== TRUSTED_MANIFEST_SHA256 || manifestSha256 !== argExpected) {
  console.error(`FAIL: Manifest SHA-256 mismatch! trusted=${TRUSTED_MANIFEST_SHA256}, expected=${argExpected}, actual=${manifestSha256}`);
  process.exit(1);
}

// Verify manifest scope matches exact 13 protected themes
const actualIds = manifest.themes.map(t => t.theme.replace('theme-', '')).sort();
const expectedSorted = [...EXPECTED_PROTECTED_IDS].sort();
if (JSON.stringify(actualIds) !== JSON.stringify(expectedSorted)) {
  console.error('FAIL: Manifest theme set mismatch!', { actualIds, expectedSorted });
  process.exit(1);
}

let gitManifestStatus = 'UNTRACKED';
try {
  gitManifestStatus = execSync('git status --porcelain docs/theme-expansion/protected-themes-manifest.json', { encoding: 'utf8' }).trim() || 'CLEAN_IN_GIT';
} catch {
  gitManifestStatus = 'GIT_UNAVAILABLE';
}

const sha256 = (p) => crypto.createHash('sha256').update(fs.readFileSync(p)).digest('hex');
const normalizeSyncedHtml = (html) => html
  .replace(/\/themes-assets\/images\//g, 'images/')
  .replace(/\/themes-assets\/fonts\//g, 'fonts/')
  .replace(/\/themes-assets\/styles\//g, 'styles/')
  .replace(/\/themes-assets\/data\//g, 'data/');

let failures = 0;
for (const entry of manifest.themes) {
  if (!/^[a-f0-9]{64}$/.test(entry.preview_sha256 || '') || !/^[a-f0-9]{64}$/.test(entry.saas_sha256 || '')) {
    failures++;
    console.error(`FAIL ${entry.theme}: invalid SHA-256 format in manifest`);
    continue;
  }
  if (entry.historical_verification_status !== 'NOT PROVEN') {
    failures++;
    console.error(`FAIL ${entry.theme}: historical_verification_status altered to '${entry.historical_verification_status}' without historical proof`);
    continue;
  }
  const saasOk = fs.existsSync(entry.saas_file) && sha256(entry.saas_file) === entry.saas_sha256;
  if (saasOnly) {
    if (!saasOk) {
      failures++;
      console.error(`FAIL ${entry.theme}: saas=DRIFT`);
    } else {
      console.log(`LOCK OK ${entry.theme} (saas-only, historical=${entry.historical_verification_status})`);
    }
    continue;
  }
  const tpOk = fs.existsSync(entry.preview_file) && sha256(entry.preview_file) === entry.preview_sha256;
  let syncEquivalent = false;
  if (fs.existsSync(entry.preview_file) && fs.existsSync(entry.saas_file)) {
    const tpText = fs.readFileSync(entry.preview_file, 'utf8');
    const saasNorm = normalizeSyncedHtml(fs.readFileSync(entry.saas_file, 'utf8'));
    syncEquivalent = (tpText === saasNorm);
  }
  if (!tpOk || !saasOk || !syncEquivalent) {
    failures++;
    console.error(`FAIL ${entry.theme}: preview=${tpOk ? 'OK' : 'DRIFT'} saas=${saasOk ? 'OK' : 'DRIFT'} sync_equiv=${syncEquivalent}`);
  } else {
    console.log(`LOCK OK ${entry.theme} (historical=${entry.historical_verification_status}, sync_equiv=true)`);
  }
}

console.log(`Manifest SHA-256: ${manifestSha256} (anchor=MATCHED, git=${gitManifestStatus})`);
if (failures > 0) {
  console.error(`Integrity check failed for ${failures} protected theme(s).`);
  process.exit(1);
}
console.log(`All ${manifest.themes.length} protected themes match forward integrity manifest & sync equivalence.`);
