import "./gallery.scss";
import darkLuxury from "../src/themes/dark-luxury/theme.json" with { type: "json" };
import contemporaryMinimal from "../src/themes/contemporary-minimal/theme.json" with { type: "json" };
import warmCraft from "../src/themes/warm-craft/theme.json" with { type: "json" };
import type { ThemeManifest } from "../src/core/contracts/theme.js";

const THEMES = [darkLuxury, contemporaryMinimal, warmCraft] as unknown as ThemeManifest[];

const grid = document.querySelector<HTMLElement>("#gallery-grid");
if (grid) {
  for (const theme of THEMES) {
    const card = document.createElement("article");
    card.className = "gallery-card";

    const title = document.createElement("h2");
    title.className = "gallery-card__title";
    title.textContent = theme.name;

    const desc = document.createElement("p");
    desc.className = "gallery-card__desc";
    desc.textContent = theme.description ?? "";

    const meta = document.createElement("p");
    meta.className = "gallery-card__meta";
    meta.textContent = `نسخه ${theme.version} · ${theme.status} · ${theme.direction}`;

    const tags = document.createElement("p");
    tags.className = "gallery-card__tags";
    tags.textContent = (theme.tags ?? []).join("، ");

    const link = document.createElement("a");
    link.className = "gallery-card__link";
    link.href = `/prototypes/${theme.id}/`;
    link.textContent = "مشاهده پیش‌نمایش زنده";

    card.append(title, desc, meta, tags, link);
    grid.appendChild(card);
  }
}
