export interface ImageAsset {
  src: string;
  alt?: string;
  width?: number;
  height?: number;
}

export interface CurrencyConfig {
  code: string;
  symbol: string;
  displayName?: string;
  minorUnit?: number;
  numeralSystem?: "persian" | "latin";
}

export interface OpeningHour {
  day: string;
  open: string;
  close: string;
}

export interface SocialLink {
  label: string;
  url: string;
}

export interface Restaurant {
  id: string;
  name: string;
  slug?: string;
  logo?: ImageAsset | null;
  coverImage?: ImageAsset | null;
  description?: string;
  address?: string;
  phone?: string;
  openingHours?: OpeningHour[];
  socialLinks?: SocialLink[];
  currency: CurrencyConfig;
  locale: string;
  direction: "rtl" | "ltr";
}
