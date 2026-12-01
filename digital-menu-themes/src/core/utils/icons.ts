import {
  ArrowLeft,
  ArrowUp,
  Cake,
  ChefHat,
  Clock,
  Coffee,
  Croissant,
  CupSoda,
  Flame,
  IceCreamCone,
  Leaf,
  MapPin,
  Minus,
  Phone,
  Pizza,
  Plus,
  Salad,
  Sandwich,
  ShoppingBag,
  Soup,
  Sparkles,
  Star,
  Trash2,
  UtensilsCrossed,
  Wheat,
  X,
  type IconNode
} from "lucide";

const ICONS: Record<string, IconNode> = {
  "arrow-left": ArrowLeft,
  "arrow-up": ArrowUp,
  cake: Cake,
  "chef-hat": ChefHat,
  clock: Clock,
  coffee: Coffee,
  croissant: Croissant,
  "cup-soda": CupSoda,
  flame: Flame,
  "ice-cream": IceCreamCone,
  leaf: Leaf,
  "map-pin": MapPin,
  minus: Minus,
  phone: Phone,
  pizza: Pizza,
  plus: Plus,
  salad: Salad,
  sandwich: Sandwich,
  "shopping-bag": ShoppingBag,
  soup: Soup,
  sparkles: Sparkles,
  star: Star,
  trash: Trash2,
  utensils: UtensilsCrossed,
  wheat: Wheat,
  x: X
};

function iconNodeToSvg(node: IconNode, size = 20): string {
  const [tag, attrs, children] = node;
  const attrString = Object.entries(attrs ?? {})
    .map(([k, v]) => `${k}="${String(v)}"`)
    .join(" ");
  const inner = (children ?? [])
    .map((child) => {
      if (typeof child === "string") return child;
      return iconNodeToSvg(child as IconNode, size);
    })
    .join("");
  return `<svg xmlns="http://www.w3.org/2000/svg" width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><${tag} ${attrString}>${inner}</${tag}></svg>`;
}

/** Render a Lucide icon as inline SVG (locally bundled, no CDN). */
export function icon(name: string, size = 20): string {
  const node = ICONS[name];
  if (!node) return "";
  return iconNodeToSvg(node, size);
}

/** Hydrate all `[data-icon]` placeholders in the document with inline SVG. */
export function hydrateIcons(root: ParentNode = document): void {
  const placeholders = root.querySelectorAll<HTMLElement>("[data-icon]");
  for (const placeholder of placeholders) {
    const name = placeholder.getAttribute("data-icon") ?? "";
    const size = Number(placeholder.getAttribute("data-icon-size") ?? "20");
    const svg = icon(name, Number.isFinite(size) ? size : 20);
    if (svg) placeholder.innerHTML = svg;
  }
}
