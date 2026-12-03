#!/usr/bin/env node
import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const srcDir = path.join(root, 'theme-preview');
const saasPublic = path.join(root, 'saas-platform', 'public', 'themes-assets');
const saasThemes = path.join(root, 'saas-platform', 'resources', 'themes');

function copyDir(from, to, transform) {
  if (!fs.existsSync(from)) return;
  fs.mkdirSync(to, { recursive: true });
  for (const entry of fs.readdirSync(from, { withFileTypes: true })) {
    const srcPath = path.join(from, entry.name);
    const dstPath = path.join(to, entry.name);
    if (entry.isDirectory()) {
      copyDir(srcPath, dstPath, transform);
    } else if (transform) {
      fs.writeFileSync(dstPath, transform(fs.readFileSync(srcPath, 'utf8'), entry.name), 'utf8');
    } else {
      fs.copyFileSync(srcPath, dstPath);
    }
  }
}

function rewriteAssetPaths(content) {
  return content
    .replace(/(["'\(])fonts\//g, '$1/themes-assets/fonts/')
    .replace(/(["'\(])styles\//g, '$1/themes-assets/styles/')
    .replace(/(["'\(])images\//g, '$1/themes-assets/images/')
    .replace(/(["'\(])data\/products\.js/g, '$1/themes-assets/data/products.js');
}

// 1. Sync fonts & styles
copyDir(path.join(srcDir, 'fonts'), path.join(saasPublic, 'fonts'));
copyDir(path.join(srcDir, 'styles'), path.join(saasPublic, 'styles'));

// 2. Sync images (WebP and existing assets)
copyDir(path.join(srcDir, 'images'), path.join(saasPublic, 'images'));

// 3. Sync data/products.js with /themes-assets/images/ prefix
fs.mkdirSync(path.join(saasPublic, 'data'), { recursive: true });
const prodJs = fs.readFileSync(path.join(srcDir, 'data', 'products.js'), 'utf8');
fs.writeFileSync(path.join(saasPublic, 'data', 'products.js'), rewriteAssetPaths(prodJs), 'utf8');

// 4. Sync theme-01..theme-16
let synced = 0;
for (let i = 1; i <= 16; i++) {
  const num = String(i).padStart(2, '0');
  const htmlFile = path.join(srcDir, `theme-${num}.html`);
  if (!fs.existsSync(htmlFile)) {
    throw new Error(`Missing theme file: ${htmlFile}`);
  }
  const targetDir = path.join(saasThemes, `theme-${num}`);
  fs.mkdirSync(targetDir, { recursive: true });
  const rawHtml = fs.readFileSync(htmlFile, 'utf8');
  fs.writeFileSync(path.join(targetDir, 'index.html'), rewriteAssetPaths(rawHtml), 'utf8');
  synced++;
}

console.log(`Synced ${synced} themes, fonts, styles, images, and data/products.js -> saas-platform`);
