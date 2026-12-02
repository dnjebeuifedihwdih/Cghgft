export type DemoMode = 'beauty' | 'digital' | 'pharmacy';

export type ServiceCategory = string;
export type ProductCategory = string;
export type PortfolioCategory = string;

export type EditorialArtVariant =
  | 'chignon'
  | 'keratin'
  | 'nails'
  | 'hairMask'
  | 'roseMist'
  | 'eyeElixir'
  | 'silkSet'
  | 'shampoo'
  | 'journalSkincare'
  | 'journalHair'
  | 'journalBridal'
  | 'workstation'
  | 'calibration'
  | 'warranty'
  | 'audioRig'
  | 'rxCompound'
  | 'vitaminComplex'
  | 'sunCare'
  | 'medicalDevice'
  | 'journalPharmacy'
  | 'journalVitamins';

export interface MediaAsset {
  src?: string;
  alt: string;
  artVariant?: EditorialArtVariant;
  caption?: string;
}

export interface StoryItem {
  id: string;
  title: string;
  shortLabel: string;
  category: string;
  durationLabel: string;
  caption: string;
  highlightMetric: string;
  ctaLabel: string;
  targetPath: string;
  media: MediaAsset;
}

export interface ServiceStep {
  title: string;
  description: string;
  duration: string;
}

export interface ServiceItem {
  id: string;
  slug: string;
  number: string;
  title: string;
  category: string;
  shortDescription: string;
  fullDescription: string;
  durationLabel: string;
  priceFrom: number;
  priceTo: number;
  specialistName: string;
  specialistRole: string;
  media: MediaAsset;
  highlights: string[];
  steps: ServiceStep[];
  careInstructions: string[];
  faqs: { question: string; answer: string }[];
}

export interface ProductVariant {
  id: string;
  label: string;
  price: number;
  inStock: boolean;
}

export interface ProductItem {
  id: string;
  slug: string;
  title: string;
  subtitle: string;
  category: string;
  price: number;
  originalPrice?: number;
  discountPercent?: number;
  inStock: boolean;
  isFeatured: boolean;
  shortDescription: string;
  fullDescription: string;
  media: MediaAsset;
  variants: ProductVariant[];
  keyIngredients: string[];
  howToUse: string;
  suitableFor: string;
  salesRank: number;
}

export interface PortfolioItem {
  id: string;
  slug: string;
  title: string;
  category: string;
  clientFirstName: string;
  dateLabel: string;
  durationLabel: string;
  artistName: string;
  media: MediaAsset;
  summary: string;
  challenge: string;
  technique: string;
  productsUsed: string[];
  outcomeMetric: string;
  clientQuote: string;
}

export interface BlogSection {
  heading: string;
  paragraphs: string[];
}

export interface BlogPost {
  id: string;
  slug: string;
  title: string;
  category: string;
  publishedAt: string;
  readTimeMinutes: number;
  authorName: string;
  authorRole: string;
  excerpt: string;
  media: MediaAsset;
  sections: BlogSection[];
  relatedServiceSlug?: string;
  relatedProductSlug?: string;
}

export interface TeamMember {
  id: string;
  name: string;
  role: string;
  experienceYears: number;
  specialty: string;
  bio: string;
  image?: string;
}

export interface TestimonialItem {
  id: string;
  clientName: string;
  serviceTitle: string;
  dateLabel: string;
  beforeNote: string;
  outcomeNote: string;
  quote: string;
}

export interface FaqItem {
  id: string;
  category: string;
  question: string;
  answer: string;
}

export interface BrandInfo {
  brandName: string;
  shortTagline: string;
  address: string;
  phoneDisplay: string;
  phoneRaw: string;
  mobileDisplay: string;
  email: string;
  hours: string;
  instagramHandle: string;
  copyright: string;
}

export interface DemoDataset {
  key: DemoMode;
  label: string;
  badgeLabel: string;
  info: BrandInfo;
  hero: {
    kicker: string;
    title: string;
    subtitle: string;
    primaryCta: string;
    secondaryCta: string;
    trustItems: string[];
    media: MediaAsset;
  };
  metrics: { value: number; suffix: string; label: string }[];
  servicesSection: {
    kicker: string;
    title: string;
    allLabel: string;
    pageKicker: string;
    pageTitle: string;
    pageDesc: string;
    categories: string[];
  };
  philosophyBand: {
    media: MediaAsset;
    kicker: string;
    title: string;
    description: string;
    pillars: { title: string; desc: string }[];
    linkLabel: string;
  };
  portfolioSection: {
    kicker: string;
    title: string;
    allLabel: string;
    pageKicker: string;
    pageTitle: string;
    pageDesc: string;
    categories: string[];
  };
  productsSection: {
    kicker: string;
    title: string;
    allLabel: string;
    pageKicker: string;
    pageTitle: string;
    pageDesc: string;
    categories: string[];
    specsLabel: string;
    usageLabel: string;
    suitableLabel: string;
    variantLabel: string;
  };
  journalSection: {
    kicker: string;
    title: string;
    archiveLabel: string;
    pageKicker: string;
    pageTitle: string;
    pageDesc: string;
  };
  faqSection: {
    kicker: string;
    title: string;
  };
  ctaBanner: {
    kicker: string;
    title: string;
    subtitle: string;
    primaryBtn: string;
    secondaryBtn: string;
  };
  aboutPage: {
    kicker: string;
    title: string;
    p1: string;
    p2: string;
    ctaPrimary: string;
    ctaSecondary: string;
    teamKicker: string;
    teamTitle: string;
    pillars: { title: string; text: string }[];
  };
  contactPage: {
    kicker: string;
    title: string;
    subtitle: string;
    addressLabel: string;
    phoneLabel: string;
    quickTitle: string;
    quickDesc: string;
    quickBtn: string;
    subjects: string[];
  };
  bookingModal: {
    title: string;
    subtitle: string;
    serviceLabel: string;
    submitLabel: string;
    refPrefix: string;
    notesPlaceholder: string;
    specialistLabel: string;
  };
  navLabels: {
    services: string;
    products: string;
    portfolio: string;
    blog: string;
    aboutMenu: string;
    bookingCta: string;
  };
  freeShippingThreshold: number;
  standardShipping: number;
  popularQueries: string[];
  services: ServiceItem[];
  products: ProductItem[];
  portfolio: PortfolioItem[];
  blog: BlogPost[];
  team: TeamMember[];
  testimonials: TestimonialItem[];
  faqs: FaqItem[];
  stories?: StoryItem[];
}

export interface CartItem {
  productId: string;
  variantId: string;
  variantLabel: string;
  title: string;
  price: number;
  quantity: number;
  media: MediaAsset;
}

export interface BookingRecord {
  id: string;
  referenceCode: string;
  serviceSlug: string;
  serviceTitle: string;
  specialistName: string;
  dateLabel: string;
  timeSlot: string;
  customerName: string;
  phone: string;
  notes: string;
  createdAt: string;
}

export interface OrderRecord {
  id: string;
  orderNumber: string;
  customerName: string;
  phone: string;
  address: string;
  postalCode: string;
  items: CartItem[];
  subtotal: number;
  shippingCost: number;
  total: number;
  createdAt: string;
}

export interface ToastMessage {
  id: string;
  type: 'success' | 'error' | 'info';
  title: string;
  description?: string;
}
