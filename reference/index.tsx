import React, { useState, useEffect, useMemo } from 'react';
import {
  ArrowUpRight,
  CheckCircle2,
  FileText,
  ChevronRight,
  Menu,
  X,
  ShieldCheck,
  Sparkles,
  Cloud,
  BarChart3,
  RefreshCw,
  Compass,
  Store,
  Ship,
  Briefcase,
  Palmtree,
  HeartHandshake,
  Sprout,
  Rocket,
  Phone,
  Mail,
  MapPin,
  Sun,
  Moon,
  Send,
  Check,
  Sliders,
  Lock,
  Eye,
  TrendingUp,
  Layers,
  Cpu,
  AlertCircle,
} from 'lucide-react';

/**
 * DAS KAPITAL LIMITED (Kapital PNG)
 * Cloud Bookkeeping · AI-Powered Financial Analytics
 * "Smarter Numbers. Stronger Business. Built for Papua New Guinea."
 */

// ---------------------------------------------------------------------------
// 1. CORPORATE PROFILE DATA (FROM DAS KAPITAL LIMITED BUSINESS PROFILE)
// ---------------------------------------------------------------------------

const SERVICES = [
  {
    id: 'cloud-bookkeeping',
    code: '01',
    title: 'Cloud Bookkeeping Services',
    shortTitle: 'Cloud Bookkeeping',
    icon: Cloud,
    image:
      'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1200&q=80',
    imageAlt: 'Cloud bookkeeping and ledger reconciliation on laptop',
    tagline:
      'Accurate, up-to-date books maintained directly in your cloud accounting system, so you always know where your business stands.',
    badge: 'Xero & Cloud Platforms',
    highlights: [
      { label: 'Cadence Options', value: 'Daily, Weekly or Monthly' },
      { label: 'Core Platform', value: 'Xero & Leading Cloud Tools' },
      { label: 'Compliance', value: 'PNG GST & Statutory Ready' },
    ],
    deliverables: [
      'Daily, weekly, or monthly bookkeeping in Xero and other cloud platforms',
      'Bank feed setup and reconciliations',
      'Accounts payable and receivable management',
      'Payroll processing and compliance support',
      'Chart of accounts design and clean-up',
      'GST and statutory reporting support',
    ],
  },
  {
    id: 'ai-analytics',
    code: '02',
    title: 'AI-Aided Financial Analytics',
    shortTitle: 'AI Financial Analytics',
    icon: BarChart3,
    image:
      'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
    imageAlt: 'AI-aided financial analytics charts and performance dashboard',
    tagline:
      'We layer AI-driven analysis on top of your cloud accounting data to turn raw transactions into clear, actionable insight.',
    badge: 'AI-Powered Insights',
    highlights: [
      { label: 'Reporting Style', value: 'Plain-Language Summaries' },
      { label: 'Risk Engine', value: 'Automated Anomaly Detection' },
      { label: 'Visibility', value: 'Real-Time Cash & KPIs' },
    ],
    deliverables: [
      'AI-generated management reports and performance dashboards',
      'Cash flow monitoring, trend analysis, and forecasting',
      'Automated anomaly and variance detection',
      'KPI tracking tailored to your industry',
      'Plain-language financial summaries for non-accountants',
      'Scenario and budget-vs-actual analysis',
    ],
  },
  {
    id: 'setup-migration',
    code: '03',
    title: 'Cloud Accounting System Setup & Migration',
    shortTitle: 'Setup & Migration',
    icon: RefreshCw,
    image:
      'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80',
    imageAlt: 'Cloud accounting system setup and team onboarding',
    tagline:
      'End-to-end support moving your business onto Xero or another cloud platform, or getting more value from the system you already use.',
    badge: 'Onboarding & Xero Transition',
    highlights: [
      { label: 'Transition From', value: 'Manual Books & Legacy Apps' },
      { label: 'Architecture', value: 'Apps & Bank Integrations' },
      { label: 'Enablement', value: 'Hands-On Staff Training' },
    ],
    deliverables: [
      'Needs assessment and platform recommendation',
      'Migration from manual records or legacy software',
      'System configuration, apps, and integrations',
      'Staff training and ongoing user support',
    ],
  },
  {
    id: 'advisory-support',
    code: '04',
    title: 'Advisory & Outsourced Support',
    shortTitle: 'Advisory & Outsourced CFO',
    icon: Compass,
    image:
      'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1200&q=80',
    imageAlt: 'Executive advisory consultation and financial planning',
    tagline:
      'Ongoing, practical advice that helps SME owners act on their numbers, backed by the full advisory capability of DAS KAPITAL LIMITED.',
    badge: 'Full-Stack Business Advisory',
    highlights: [
      { label: 'Parent Backing', value: 'DAS KAPITAL LIMITED (POM)' },
      { label: 'Wider Scope', value: 'Tax, Import/Export & Advisory' },
      { label: 'Tech Advisory', value: 'Digital, Cyber & AI Guidance' },
    ],
    deliverables: [
      'Financial planning, budgeting, and forecasting',
      'Outsourced finance function for growing businesses',
      'Business performance reviews',
      "Access to DAS KAPITAL LIMITED's wider consulting services (tax, import/export, business advisory) when needed",
      'Advisory support for web-based systems including Digital transformation and tech stack advice, Cybersecurity and assurance, and Data analytics and AI guidance',
    ],
  },
];

const SECTORS_SERVED = [
  {
    id: 'retail',
    name: 'Retail, Trade & Services',
    description:
      'Multi-outlet POS integrations, inventory tracking, daily bank reconciliations, and margin visibility for PNG retailers and service firms.',
    icon: Store,
    kpiFocus: 'Gross Margin & Stock Turn',
    image:
      'https://images.unsplash.com/photo-1556740738-b6a63e27c4df?auto=format&fit=crop&w=900&q=80',
  },
  {
    id: 'import-export',
    name: 'Import & Export Businesses',
    description:
      'Multi-currency landed cost tracking, supplier payables, customs duty reconciliation, and FX cashflow forecasting.',
    icon: Ship,
    kpiFocus: 'FX Exposure & Landed Cost',
    image:
      'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=900&q=80',
  },
  {
    id: 'professional',
    name: 'Professional Practices & Consultancies',
    description:
      'Time-and-billing integration, debtor ageing alerts, partner profitability dashboards, and statutory compliance.',
    icon: Briefcase,
    kpiFocus: 'Debtor Days & Utilization',
    image:
      'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80',
  },
  {
    id: 'hospitality',
    name: 'Hospitality & Tourism Operators',
    description:
      'Seasonal cashflow modeling, payroll & shift cost analytics, supplier controls, and weekly flash P&L reporting.',
    icon: Palmtree,
    kpiFocus: 'RevPAR & Weekly Cash Burn',
    image:
      'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=900&q=80',
  },
  {
    id: 'ngos',
    name: 'NGOs & Not-for-Profit Organisations',
    description:
      'Grant-by-grant fund tracking, donor acquittal reporting, transparent audit trails, and budget-vs-actual variance alerts.',
    icon: HeartHandshake,
    kpiFocus: 'Grant Acquittal & Burn Rate',
    image:
      'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=900&q=80',
  },
  {
    id: 'agriculture',
    name: 'Agriculture Businesses',
    description:
      'Harvest cycle cash forecasting, input cost tracking, outgrower payments, and export receivable management.',
    icon: Sprout,
    kpiFocus: 'Yield Cost & Seasonal Liquidity',
    image:
      'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=900&q=80',
  },
  {
    id: 'startups',
    name: 'Start-Ups Moving Off Manual Books',
    description:
      'Clean migration from spreadsheets and paper ledgers into Xero with structured charts of accounts built for growth.',
    icon: Rocket,
    kpiFocus: 'Runway & Clean Book Readiness',
    image:
      'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=80',
  },
];

const WHY_CHOOSE_US = [
  {
    title: 'Local expertise, trusted foundation.',
    description:
      'Backed by DAS KAPITAL LIMITED — an established Port Moresby accounting and consulting firm with deep Papua New Guinean commercial knowledge.',
    icon: ShieldCheck,
  },
  {
    title: 'Cloud-first, PNG-focused.',
    description:
      'We specialise in Xero and other leading cloud accounting platforms built around PNG business realities—not generic bookkeeping.',
    icon: Cloud,
  },
  {
    title: 'Beyond the numbers.',
    description:
      'Bookkeeping paired with AI-aided analytics gives you plain-language operational insight, not just historical compliance records.',
    icon: Sparkles,
  },
  {
    title: 'Real-time visibility.',
    description:
      'Your books, cash position, and AI management dashboards are accessible anytime, from anywhere across PNG or abroad.',
    icon: Eye,
  },
  {
    title: 'Affordable and scalable.',
    description:
      'Flexible service tiers scaled to fit PNG SMEs—from single-owner enterprises to multi-branch operating teams.',
    icon: TrendingUp,
  },
  {
    title: 'Confidential and secure.',
    description:
      'Strict institutional confidentiality protocols and encrypted cloud systems safeguard your sensitive financial data.',
    icon: Lock,
  },
];

const HOW_WE_WORK = [
  {
    step: '01',
    title: 'Discovery & Assessment',
    description: 'We review your current bookkeeping, systems, and reporting needs.',
  },
  {
    step: '02',
    title: 'Setup & Migration',
    description:
      'We set up or clean up your Xero (or other cloud platform) file, bank feeds, and chart of accounts.',
  },
  {
    step: '03',
    title: 'Ongoing Bookkeeping',
    description: 'Our team maintains your books on a regular cycle that suits your business.',
  },
  {
    step: '04',
    title: 'Analytics & Reporting',
    description:
      'We layer AI-aided dashboards and reports on your data for clear, real-time insight.',
  },
  {
    step: '05',
    title: 'Advisory Check-ins',
    description:
      'We meet with you regularly to walk through the numbers and support your decisions.',
  },
];

// ---------------------------------------------------------------------------
// 2. EXACT DUAL BRAND LOCKUP (MATCHING PROVIDED LOGO IMAGE)
// ---------------------------------------------------------------------------

function DualBrandLogo({ darkMode, compact = false }) {
  return (
    <div className="flex flex-wrap items-center gap-3.5 sm:gap-4 select-none">
      {/* Left Logo: Exact [DAS | KAPITAL] boxed geometric lockup */}
      <div
        className={`inline-flex items-stretch border-[1.5px] transition-colors ${
          darkMode ? 'border-zinc-200 bg-zinc-950' : 'border-black bg-white'
        }`}
        aria-label="DAS KAPITAL Logo"
      >
        <div
          className={`flex items-center justify-center px-2.5 py-1.5 sm:px-3 sm:py-2 font-bold tracking-[0.14em] text-xs sm:text-sm ${
            darkMode ? 'bg-zinc-100 text-zinc-950' : 'bg-black text-white'
          }`}
        >
          DAS
        </div>
        <div
          className={`flex items-center justify-center px-2.5 py-1.5 sm:px-3.5 sm:py-2 font-extrabold tracking-[0.08em] text-xs sm:text-sm ${
            darkMode ? 'text-white' : 'text-black'
          }`}
        >
          KAPITAL
        </div>
      </div>

      {/* Right Logo: Exact "Kapital PNG — CLOUD BOOKKEEPING • AI-AIDED ANALYTICS" */}
      {!compact && (
        <div className="flex flex-col leading-none">
          <div className="flex items-baseline gap-1.5 text-lg sm:text-[21px] font-bold tracking-tight">
            <span className={darkMode ? 'text-sky-300' : 'text-[#0B3B60]'}>Kapital</span>
            <span className={darkMode ? 'text-teal-400' : 'text-[#14B8A6]'}>PNG</span>
          </div>
          <span
            className={`mt-1 text-[8.5px] sm:text-[9.5px] font-medium uppercase tracking-[0.18em] ${
              darkMode ? 'text-zinc-400' : 'text-slate-500'
            }`}
          >
            CLOUD BOOKKEEPING • AI-AIDED ANALYTICS
          </span>
        </div>
      )}
    </div>
  );
}

// Resilient Photographic Image Wrapper with Smooth Fallback
function SafeImage({ src, alt, className = '' }) {
  const [hasError, setHasError] = useState(false);

  if (hasError) {
    return (
      <div
        className={`flex items-center justify-center bg-gradient-to-br from-[#0B3B60] via-[#0f4c7a] to-[#14B8A6] text-white/80 ${className}`}
        role="img"
        aria-label={alt}
      >
        <span className="text-xs font-semibold uppercase tracking-widest">
          DAS KAPITAL · KAPITAL PNG
        </span>
      </div>
    );
  }

  return (
    <img
      src={src}
      alt={alt}
      loading="lazy"
      onError={() => setHasError(true)}
      className={className}
    />
  );
}

// ---------------------------------------------------------------------------
// 3. MAIN APPLICATION COMPONENT
// ---------------------------------------------------------------------------

export default function App() {
  const [darkMode, setDarkMode] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [activeServiceId, setActiveServiceId] = useState(SERVICES[0].id);
  const [selectedSectorId, setSelectedSectorId] = useState(SECTORS_SERVED[0].id);

  // Interactive Xero + AI Analytics Configurator State
  const [bookkeepingCadence, setBookkeepingCadence] = useState('weekly'); // 'monthly' | 'weekly' | 'daily'
  const [monthlyTxVolume, setMonthlyTxVolume] = useState(350);
  const [needsXeroMigration, setNeedsXeroMigration] = useState(true);
  const [aiAnalyticsLevel, setAiAnalyticsLevel] = useState('executive'); // 'essential' | 'executive' | 'cfo'

  // Modals State
  const [profileModalOpen, setProfileModalOpen] = useState(false);
  const [inquiryModalOpen, setInquiryModalOpen] = useState(false);
  const [inquiryTopic, setInquiryTopic] = useState('Cloud Bookkeeping & AI Analytics');
  const [inquirySubmitted, setInquirySubmitted] = useState(false);
  const [formState, setFormState] = useState({
    fullName: '',
    businessName: '',
    email: '',
    phone: '',
    sector: 'Retail, Trade & Services',
    message: '',
  });

  // Load Google Fonts (Newsreader + Outfit from original workspace)
  useEffect(() => {
    const link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href =
      'https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=Outfit:wght@300;400;500;600;700;800&display=swap';
    document.head.appendChild(link);
    return () => {
      if (document.head.contains(link)) {
        document.head.removeChild(link);
      }
    };
  }, []);

  const activeService = useMemo(
    () => SERVICES.find((s) => s.id === activeServiceId) || SERVICES[0],
    [activeServiceId]
  );

  const selectedSector = useMemo(
    () => SECTORS_SERVED.find((sec) => sec.id === selectedSectorId) || SECTORS_SERVED[0],
    [selectedSectorId]
  );

  // Compute Tailored PNG SME Service Blueprint
  const smeBlueprint = useMemo(() => {
    const cadenceMap = {
      monthly: {
        label: 'Monthly Close & GST Cycle',
        reconciliation: 'Monthly bank & ledger reconciliation',
        turnaround: 'Close within 5 business days of month-end',
        baseScore: 1,
      },
      weekly: {
        label: 'Weekly Cloud Pulse',
        reconciliation: 'Weekly Xero bank feeds, AP/AR & payroll sync',
        turnaround: 'Every Friday executive cash snapshot',
        baseScore: 2,
      },
      daily: {
        label: 'Daily Live Treasury & Books',
        reconciliation: 'Daily Xero reconciliation & multi-account monitoring',
        turnaround: '24-hour transaction ledger accuracy',
        baseScore: 3,
      },
    };

    const aiMap = {
      essential: {
        name: 'Core AI Management Pack',
        features: [
          'Monthly plain-language P&L and cash summary',
          'Automated GST & statutory variance check',
        ],
        briefSample:
          '“Operating cash rose 11.4% this month driven by faster debtor collections (down from 41 to 32 days). GST provision of K 18,450 is fully funded.”',
      },
      executive: {
        name: 'Executive AI Analytics Suite',
        features: [
          'Real-time cashflow forecast & anomaly alerts',
          'Industry KPI dashboard & budget-vs-actual',
          'Plain-language executive commentary for owners',
        ],
        briefSample:
          '“Alert: Freight & customs clearing costs spiked 14.2% above 6-month average on two shipments. Projected 90-day cash buffer remains healthy at K 245,000.”',
      },
      cfo: {
        name: 'Outsourced Finance + Full AI Advisory',
        features: [
          'Scenario modeling, board packs & tax/import-export coordination',
          'Dedicated advisory check-ins + tech/cyber assurance guidance',
          'Continuous AI anomaly detection across all Xero ledgers',
        ],
        briefSample:
          '“Scenario B (15% Q3 inventory expansion) maintains positive net liquidity if supplier terms extend to 45 days. Recommended FX forward cover on USD payables.”',
      },
    };

    const cad = cadenceMap[bookkeepingCadence];
    const ai = aiMap[aiAnalyticsLevel];

    const tierLabel =
      monthlyTxVolume <= 250
        ? 'Emerging SME Tier'
        : monthlyTxVolume <= 750
        ? 'Growth Enterprise Tier'
        : 'Multi-Unit Commercial Tier';

    return {
      cadence: cad,
      ai: ai,
      tierLabel,
      setupNote: needsXeroMigration
        ? 'Includes full Xero Setup, Chart of Accounts design & historical clean-up'
        : 'Direct connection to your existing Xero organisation',
    };
  }, [bookkeepingCadence, monthlyTxVolume, needsXeroMigration, aiAnalyticsLevel]);

  const openConsultation = (topic) => {
    setInquiryTopic(topic);
    setInquirySubmitted(false);
    setInquiryModalOpen(true);
  };

  const handleInquirySubmit = (e) => {
    e.preventDefault();
    setInquirySubmitted(true);
  };

  const scrollToSection = (id) => {
    setMobileMenuOpen(false);
    const el = document.getElementById(id);
    if (el) {
      el.scrollIntoView({ behavior: 'smooth' });
    }
  };

  // Surface Theme Tokens (matching Kapital PNG Navy #0B3B60 + Teal #14B8A6 + Clean Warm Ivory)
  const pageBg = darkMode ? 'bg-zinc-950 text-zinc-100' : 'bg-[#F8FAFC] text-slate-900';
  const cardBg = darkMode
    ? 'bg-zinc-900/90 border-zinc-800'
    : 'bg-white border-slate-200/90 shadow-sm';
  const subtleBg = darkMode
    ? 'bg-zinc-900/60 border-zinc-800'
    : 'bg-slate-50 border-slate-200/80';
  const mutedText = darkMode ? 'text-zinc-400' : 'text-slate-600';

  return (
    <div
      className={`min-h-screen transition-colors duration-300 selection:bg-teal-500/20 selection:text-teal-700 ${pageBg}`}
      style={{ fontFamily: "'Outfit', -apple-system, BlinkMacSystemFont, sans-serif" }}
    >
      {/* ------------------------------------------------------------------ */}
      {/* STICKY NAVIGATION HEADER                                           */}
      {/* ------------------------------------------------------------------ */}
      <header
        className={`sticky top-0 z-40 border-b backdrop-blur-md transition-colors ${
          darkMode
            ? 'border-zinc-800/90 bg-zinc-950/90'
            : 'border-slate-200/90 bg-white/90'
        }`}
      >
        <div className="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
          <a href="#top" className="focus:outline-none">
            <DualBrandLogo darkMode={darkMode} />
          </a>

          <nav className="hidden items-center gap-6 text-xs font-semibold uppercase tracking-wider lg:flex">
            {[
              { id: 'about', label: 'About' },
              { id: 'services', label: 'Services' },
              { id: 'configurator', label: 'AI Studio' },
              { id: 'sectors', label: 'Sectors' },
              { id: 'process', label: 'How We Work' },
              { id: 'contact', label: 'Contact' },
            ].map((item) => (
              <button
                key={item.id}
                onClick={() => scrollToSection(item.id)}
                className={`transition-colors cursor-pointer ${
                  darkMode
                    ? 'text-zinc-300 hover:text-teal-300'
                    : 'text-slate-600 hover:text-[#0B3B60]'
                }`}
              >
                {item.label}
              </button>
            ))}
          </nav>

          <div className="flex items-center gap-2.5">
            <button
              onClick={() => setDarkMode(!darkMode)}
              aria-label="Toggle color theme"
              className={`rounded-lg border p-2 transition-colors cursor-pointer ${
                darkMode
                  ? 'border-zinc-800 bg-zinc-900 text-zinc-200 hover:bg-zinc-800'
                  : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100'
              }`}
            >
              {darkMode ? <Sun className="h-4 w-4 text-teal-300" /> : <Moon className="h-4 w-4" />}
            </button>

            <button
              onClick={() => setProfileModalOpen(true)}
              className={`hidden items-center gap-1.5 rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors sm:inline-flex cursor-pointer ${
                darkMode
                  ? 'border-zinc-700 bg-zinc-900 text-zinc-200 hover:bg-zinc-800'
                  : 'border-slate-300 bg-white text-slate-800 hover:bg-slate-50'
              }`}
            >
              <FileText className="h-3.5 w-3.5 text-[#14B8A6]" />
              <span>Profile</span>
            </button>

            <button
              onClick={() => openConsultation('Cloud Bookkeeping & Xero Discovery')}
              className={`hidden rounded-lg px-4 py-2 text-xs font-semibold transition-colors sm:inline-flex cursor-pointer ${
                darkMode
                  ? 'bg-teal-400 text-zinc-950 hover:bg-teal-300'
                  : 'bg-[#0B3B60] text-white hover:bg-[#082d4a]'
              }`}
            >
              Get Started
            </button>

            <button
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
              aria-label="Toggle navigation menu"
              className={`rounded-lg border p-2 lg:hidden cursor-pointer ${
                darkMode ? 'border-zinc-800 text-zinc-200' : 'border-slate-200 text-slate-700'
              }`}
            >
              {mobileMenuOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
            </button>
          </div>
        </div>

        {mobileMenuOpen && (
          <div
            className={`border-t px-4 py-4 lg:hidden ${
              darkMode ? 'border-zinc-800 bg-zinc-950' : 'border-slate-200 bg-white'
            }`}
          >
            <div className="flex flex-col space-y-2.5 text-sm font-medium">
              {[
                { id: 'about', label: 'About DAS KAPITAL LIMITED' },
                { id: 'services', label: 'Our Services' },
                { id: 'configurator', label: 'Interactive AI & Xero Studio' },
                { id: 'sectors', label: 'Who We Serve' },
                { id: 'process', label: 'How We Work' },
                { id: 'contact', label: 'Contact Port Moresby Desk' },
              ].map((item) => (
                <button
                  key={item.id}
                  onClick={() => scrollToSection(item.id)}
                  className="py-1.5 text-left hover:text-[#14B8A6] cursor-pointer"
                >
                  {item.label}
                </button>
              ))}
              <div className="flex gap-2.5 pt-2">
                <button
                  onClick={() => {
                    setMobileMenuOpen(false);
                    setProfileModalOpen(true);
                  }}
                  className={`flex-1 rounded-lg border py-2.5 text-xs font-semibold cursor-pointer ${
                    darkMode ? 'border-zinc-700' : 'border-slate-300'
                  }`}
                >
                  Business Profile
                </button>
                <button
                  onClick={() => {
                    setMobileMenuOpen(false);
                    openConsultation('Cloud Bookkeeping & Xero Discovery');
                  }}
                  className="flex-1 rounded-lg bg-[#0B3B60] py-2.5 text-xs font-semibold text-white cursor-pointer"
                >
                  Book Consultation
                </button>
              </div>
            </div>
          </div>
        )}
      </header>

      {/* ------------------------------------------------------------------ */}
      {/* HERO SECTION WITH ATMOSPHERIC ARCHITECTURAL BACKGROUND IMAGE       */}
      {/* ------------------------------------------------------------------ */}
      <section id="top" className="relative overflow-hidden pt-12 pb-20 sm:pt-16 sm:pb-24">
        {/* Background Photo + High-Contrast Scrim */}
        <div className="pointer-events-none absolute inset-0">
          <SafeImage
            src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=2000&q=80"
            alt="Modern corporate architecture and financial district"
            className="h-full w-full object-cover object-center opacity-20 dark:opacity-15"
          />
          <div
            className={`absolute inset-0 ${
              darkMode
                ? 'bg-gradient-to-b from-zinc-950/85 via-zinc-950/90 to-zinc-950'
                : 'bg-gradient-to-b from-[#F8FAFC]/85 via-[#F8FAFC]/90 to-[#F8FAFC]'
            }`}
          />
        </div>

        <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            {/* Hero Left Copy */}
            <div className="lg:col-span-7">
              <div
                className={`mb-5 inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-xs font-semibold tracking-wide ${
                  darkMode
                    ? 'border-teal-400/25 bg-teal-400/10 text-teal-300'
                    : 'border-[#0B3B60]/15 bg-[#0B3B60]/5 text-[#0B3B60]'
                }`}
              >
                <Sparkles className="h-3.5 w-3.5 text-[#14B8A6]" />
                <span>CLOUD BOOKKEEPING · AI-POWERED FINANCIAL ANALYTICS</span>
              </div>

              <h1
                className="text-4xl font-semibold tracking-tight sm:text-5xl lg:text-[3.35rem] lg:leading-[1.12]"
                style={{ fontFamily: "'Newsreader', Georgia, serif" }}
              >
                Smarter Numbers. Stronger Business.{' '}
                <span className={darkMode ? 'text-teal-400' : 'text-[#14B8A6]'}>
                  Built for Papua New Guinea.
                </span>
              </h1>

              <p className={`mt-6 max-w-2xl text-base leading-relaxed sm:text-lg ${mutedText}`}>
                <strong>DAS KAPITAL LIMITED</strong> pairs qualified Port Moresby accounting
                expertise with <strong>Xero</strong> cloud technology and{' '}
                <strong>AI-aided financial analytics</strong>—giving PNG small and medium
                enterprises real-time visibility over their numbers, wherever they are.
              </p>

              <div className="mt-8 flex flex-wrap items-center gap-3.5">
                <button
                  onClick={() => openConsultation('Bookkeeping & Xero Discovery Assessment')}
                  className={`inline-flex items-center gap-2 rounded-lg px-6 py-3.5 text-sm font-semibold transition-all cursor-pointer ${
                    darkMode
                      ? 'bg-teal-400 text-zinc-950 hover:bg-teal-300'
                      : 'bg-[#0B3B60] text-white hover:bg-[#082d4a] shadow-md'
                  }`}
                >
                  <span>Book a Discovery Assessment</span>
                  <ChevronRight className="h-4 w-4" />
                </button>

                <button
                  onClick={() => scrollToSection('configurator')}
                  className={`inline-flex items-center gap-2 rounded-lg border px-6 py-3.5 text-sm font-medium transition-colors cursor-pointer ${
                    darkMode
                      ? 'border-zinc-700 bg-zinc-900 text-zinc-200 hover:border-zinc-600'
                      : 'border-slate-300 bg-white text-slate-800 hover:bg-slate-50'
                  }`}
                >
                  <Cpu className="h-4 w-4 text-[#14B8A6]" />
                  <span>Preview AI Analytics Output</span>
                </button>
              </div>

              {/* Core Trust Highlights */}
              <div
                className={`mt-10 grid grid-cols-3 gap-4 border-t pt-7 sm:gap-6 ${
                  darkMode ? 'border-zinc-800' : 'border-slate-200'
                }`}
              >
                <div>
                  <div className="text-lg font-bold sm:text-2xl text-[#0B3B60] dark:text-sky-300">
                    Xero Cloud
                  </div>
                  <div className={`mt-0.5 text-xs sm:text-sm ${mutedText}`}>
                    Specialist Setup &amp; Books
                  </div>
                </div>
                <div>
                  <div className="text-lg font-bold sm:text-2xl text-[#14B8A6]">
                    AI-Aided
                  </div>
                  <div className={`mt-0.5 text-xs sm:text-sm ${mutedText}`}>
                    Plain-Language Insights
                  </div>
                </div>
                <div>
                  <div className="text-lg font-bold sm:text-2xl">
                    Port Moresby
                  </div>
                  <div className={`mt-0.5 text-xs sm:text-sm ${mutedText}`}>
                    Local Advisory &amp; GST Support
                  </div>
                </div>
              </div>
            </div>

            {/* Hero Right Live Xero + AI Snapshot Card */}
            <div className="lg:col-span-5">
              <div className={`overflow-hidden rounded-2xl border ${cardBg}`}>
                {/* Visual Top Banner inside Hero Card */}
                <div className="relative h-36 w-full overflow-hidden">
                  <SafeImage
                    src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1000&q=80"
                    alt="Real-time financial analytics and cloud bookkeeping dashboard"
                    className="h-full w-full object-cover"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-[#0B3B60]/90 via-[#0B3B60]/45 to-transparent" />
                  <div className="absolute bottom-3 left-5 right-5 flex items-end justify-between text-white">
                    <div>
                      <span className="text-[10px] font-bold uppercase tracking-[0.18em] text-teal-300">
                        Kapital PNG · Live Cloud Feed
                      </span>
                      <h2
                        className="text-lg font-medium leading-tight"
                        style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                      >
                        Xero + AI Management Pulse
                      </h2>
                    </div>
                    <span className="inline-flex items-center gap-1.5 rounded-full bg-teal-400/20 px-2.5 py-1 text-[11px] font-semibold text-teal-200 backdrop-blur-sm">
                      <span className="h-1.5 w-1.5 rounded-full bg-teal-300" />
                      Synced
                    </span>
                  </div>
                </div>

                <div className="p-6 sm:p-7">
                  {/* Simulated PNG SME Snapshot */}
                  <div className="grid grid-cols-2 gap-3">
                    <div className={`rounded-xl border p-3.5 ${subtleBg}`}>
                      <span className={`text-xs ${mutedText}`}>Operating Cash (PGK)</span>
                      <div className="mt-1 text-lg font-bold">K 418,920</div>
                      <span className="text-[11px] font-medium text-emerald-600 dark:text-emerald-400">
                        +12.4% vs prior 30d
                      </span>
                    </div>
                    <div className={`rounded-xl border p-3.5 ${subtleBg}`}>
                      <span className={`text-xs ${mutedText}`}>GST &amp; Statutory Status</span>
                      <div className="mt-1 text-lg font-bold text-[#14B8A6]">Reconciled</div>
                      <span className={`text-[11px] ${mutedText}`}>Zero uncoded bank lines</span>
                    </div>
                  </div>

                  {/* Plain-Language AI Summary Box */}
                  <div
                    className={`mt-4 rounded-xl border p-4 ${
                      darkMode
                        ? 'border-teal-400/25 bg-teal-950/20'
                        : 'border-[#14B8A6]/30 bg-[#14B8A6]/5'
                    }`}
                  >
                    <div className="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#0B3B60] dark:text-teal-300">
                      <Sparkles className="h-3.5 w-3.5 text-[#14B8A6]" />
                      <span>AI Plain-Language Summary</span>
                    </div>
                    <p className={`mt-2 text-xs leading-relaxed ${mutedText}`}>
                      “Gross margin held steady at 34.8%. Two supplier invoices totaling{' '}
                      <strong>K 14,200</strong> were flagged as duplicate entries and paused prior
                      to payment run. 90-day cash runway remains strong.”
                    </p>
                  </div>

                  {/* Mini Checklist */}
                  <div className="mt-5 space-y-2 text-xs">
                    {[
                      'Automated bank feed reconciliations in Xero',
                      'Anomaly & variance detection before month-end',
                      'Backed by DAS KAPITAL LIMITED advisory team',
                    ].map((point) => (
                      <div key={point} className="flex items-center gap-2">
                        <CheckCircle2 className="h-4 w-4 shrink-0 text-[#14B8A6]" />
                        <span className={mutedText}>{point}</span>
                      </div>
                    ))}
                  </div>

                  <button
                    onClick={() => setProfileModalOpen(true)}
                    className={`mt-6 flex w-full items-center justify-center gap-2 rounded-xl border py-3 text-xs font-semibold uppercase tracking-wider transition-colors cursor-pointer ${
                      darkMode
                        ? 'border-zinc-700 bg-zinc-800/80 text-zinc-100 hover:bg-zinc-800'
                        : 'border-[#0B3B60]/20 bg-[#0B3B60]/5 text-[#0B3B60] hover:bg-[#0B3B60]/10'
                    }`}
                  >
                    <FileText className="h-3.5 w-3.5 text-[#14B8A6]" />
                    <span>Read Full Business Profile</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* ------------------------------------------------------------------ */}
      {/* ABOUT DAS KAPITAL LIMITED, MISSION & VISION                        */}
      {/* ------------------------------------------------------------------ */}
      <section
        id="about"
        className={`border-y py-20 ${
          darkMode ? 'border-zinc-800 bg-zinc-900/30' : 'border-slate-200 bg-white'
        }`}
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 gap-12 lg:grid-cols-12">
            {/* About Narrative + Executive Photography */}
            <div className="lg:col-span-7">
              <span className="text-xs font-bold uppercase tracking-[0.2em] text-[#14B8A6]">
                About DAS KAPITAL LIMITED
              </span>
              <h2
                className="mt-3 text-3xl font-medium tracking-tight sm:text-4xl"
                style={{ fontFamily: "'Newsreader', Georgia, serif" }}
              >
                Closing the cloud bookkeeping &amp; analytics gap for Papua New Guinean SMEs.
              </h2>

              <div className={`mt-5 space-y-4 text-sm sm:text-base leading-relaxed ${mutedText}`}>
                <p>
                  <strong className={darkMode ? 'text-white' : 'text-slate-900'}>
                    DAS KAPITAL LIMITED
                  </strong>{' '}
                  is a trusted Port Moresby-based consulting firm with a long-standing track record
                  in accounting, bookkeeping, finance, and business advisory services across Papua
                  New Guinea.
                </p>
                <p>
                  We were established to meet a specific and growing need: Papua New Guinean small
                  and medium enterprises (SMEs) increasingly run their businesses on cloud platforms
                  such as <strong className={darkMode ? 'text-white' : 'text-slate-900'}>Xero</strong>,
                  yet very few local providers offer bookkeeping and financial analysis built
                  specifically around these tools. DAS KAPITAL LIMITED closes that gap — combining
                  qualified accounting expertise with cloud technology and AI-aided analytics to
                  give business owners real-time visibility over their numbers, wherever they are.
                </p>
                <p>
                  Under the strength, governance, and professional standards of DAS KAPITAL LIMITED,
                  we deliver a modern, tech-forward service while remaining grounded in the same
                  principles of <strong className={darkMode ? 'text-white' : 'text-slate-900'}>
                    accuracy, confidentiality, and client-focused advice
                  </strong>{' '}
                  that our firm has built its reputation on.
                </p>
              </div>

              {/* Port Moresby Advisory & Cloud Operations Photo Strip */}
              <div className="mt-7 overflow-hidden rounded-2xl border border-slate-200/80 dark:border-zinc-800">
                <div className="relative h-52 sm:h-60 w-full">
                  <SafeImage
                    src="https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1400&q=80"
                    alt="DAS KAPITAL LIMITED Port Moresby cloud accounting and advisory collaboration"
                    className="h-full w-full object-cover"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent" />
                  <div className="absolute bottom-4 left-5 right-5 flex flex-wrap items-center justify-between gap-2 text-white">
                    <div>
                      <span className="text-[11px] font-bold uppercase tracking-widest text-teal-300">
                        Vision City, Waigani · Port Moresby
                      </span>
                      <p className="text-sm font-medium">
                        Qualified Accounting Governance + Modern Cloud &amp; AI Tooling
                      </p>
                    </div>
                    <span className="rounded-full bg-white/15 px-3 py-1 text-xs font-medium backdrop-blur-sm">
                      PNG SME Focus
                    </span>
                  </div>
                </div>
              </div>
            </div>

            {/* Mission & Vision Cards */}
            <div className="flex flex-col justify-center gap-6 lg:col-span-5">
              <div
                className={`rounded-2xl border p-6 sm:p-7 ${
                  darkMode
                    ? 'border-zinc-800 bg-zinc-900'
                    : 'border-[#0B3B60]/15 bg-[#0B3B60] text-white'
                }`}
              >
                <span className="text-xs font-bold uppercase tracking-[0.2em] text-teal-300">
                  Our Mission
                </span>
                <p
                  className="mt-3 text-lg sm:text-xl leading-relaxed"
                  style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                >
                  “To empower Papua New Guinean businesses including SMEs with accurate, real-time,
                  cloud-based financial information and AI-aided insights — so business owners can
                  make faster, better-informed decisions and spend less time chasing spreadsheets.”
                </p>
              </div>

              <div className={`rounded-2xl border p-6 sm:p-7 ${cardBg}`}>
                <span className="text-xs font-bold uppercase tracking-[0.2em] text-[#14B8A6]">
                  Our Vision
                </span>
                <p
                  className="mt-3 text-lg sm:text-xl leading-relaxed"
                  style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                >
                  “To be Papua New Guinea&apos;s leading cloud bookkeeping and financial analytics
                  partner, recognised for making modern accounting technology accessible,
                  affordable, and genuinely useful for local businesses.”
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* ------------------------------------------------------------------ */}
      {/* OUR SERVICES (4 EXACT SERVICE PILLARS)                             */}
      {/* ------------------------------------------------------------------ */}
      <section id="services" className="py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
              <span className="text-xs font-bold uppercase tracking-[0.2em] text-[#14B8A6]">
                Our Services
              </span>
              <h2
                className="mt-3 text-3xl font-medium tracking-tight sm:text-4xl"
                style={{ fontFamily: "'Newsreader', Georgia, serif" }}
              >
                Cloud Accounting &amp; AI Analytics Suite
              </h2>
            </div>
            <p className={`max-w-md text-sm ${mutedText}`}>
              Designed around Xero and other leading cloud accounting platforms for Papua New
              Guinean enterprises.
            </p>
          </div>

          <div className="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-12">
            {/* Left Service Selector */}
            <div className="flex flex-col gap-3 lg:col-span-4">
              {SERVICES.map((service) => {
                const Icon = service.icon;
                const isSelected = service.id === activeService.id;
                return (
                  <button
                    key={service.id}
                    onClick={() => setActiveServiceId(service.id)}
                    className={`flex items-start justify-between gap-3 rounded-xl border p-4 text-left transition-all cursor-pointer ${
                      isSelected
                        ? darkMode
                          ? 'border-teal-400/60 bg-zinc-900 shadow-md'
                          : 'border-[#0B3B60] bg-[#0B3B60] text-white shadow-md'
                        : darkMode
                        ? 'border-zinc-800 bg-zinc-900/40 hover:border-zinc-700'
                        : 'border-slate-200 bg-white hover:border-slate-300'
                    }`}
                  >
                    <div className="flex items-start gap-3">
                      <div
                        className={`mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg ${
                          isSelected
                            ? 'bg-teal-400/20 text-teal-300'
                            : darkMode
                            ? 'bg-zinc-800 text-teal-400'
                            : 'bg-slate-100 text-[#0B3B60]'
                        }`}
                      >
                        <Icon className="h-4 w-4" />
                      </div>
                      <div>
                        <span
                          className={`text-[11px] font-bold tracking-widest ${
                            isSelected ? 'text-teal-300' : 'text-[#14B8A6]'
                          }`}
                        >
                          {service.code}
                        </span>
                        <h3 className="mt-0.5 text-sm font-semibold leading-snug">
                          {service.shortTitle}
                        </h3>
                      </div>
                    </div>
                    <ChevronRight
                      className={`mt-1 h-4 w-4 shrink-0 transition-transform ${
                        isSelected ? 'translate-x-0.5 text-teal-300' : 'opacity-40'
                      }`}
                    />
                  </button>
                );
              })}
            </div>

            {/* Right Active Service Details with Photographic Header */}
            <div className={`overflow-hidden rounded-2xl border lg:col-span-8 ${cardBg}`}>
              <div className="relative h-48 sm:h-56 w-full overflow-hidden">
                <SafeImage
                  src={activeService.image}
                  alt={activeService.imageAlt}
                  className="h-full w-full object-cover transition-transform duration-500 hover:scale-105"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-[#0B3B60]/95 via-[#0B3B60]/45 to-transparent" />
                <div className="absolute bottom-4 left-6 right-6 text-white">
                  <span className="text-xs font-bold uppercase tracking-[0.18em] text-teal-300">
                    {activeService.badge}
                  </span>
                  <h3
                    className="mt-1 text-2xl font-medium sm:text-3xl"
                    style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                  >
                    {activeService.title}
                  </h3>
                </div>
              </div>

              <div className="p-6 sm:p-9">
                <p className="text-base font-medium text-[#0B3B60] dark:text-sky-300">
                  {activeService.tagline}
                </p>

                {/* Highlights Strip */}
                <div className="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
                  {activeService.highlights.map((item) => (
                    <div key={item.label} className={`rounded-xl border p-3.5 ${subtleBg}`}>
                      <span className={`block text-xs ${mutedText}`}>{item.label}</span>
                      <span className="mt-1 block text-sm font-semibold">{item.value}</span>
                    </div>
                  ))}
                </div>

                {/* Exact Deliverables from Business Profile */}
                <div className="mt-7">
                  <h4 className="text-xs font-bold uppercase tracking-wider opacity-75">
                    Included Scope &amp; Deliverables
                  </h4>
                  <ul className="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    {activeService.deliverables.map((item) => (
                      <li key={item} className="flex items-start gap-2.5 text-sm">
                        <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-[#14B8A6]" />
                        <span className={mutedText}>{item}</span>
                      </li>
                    ))}
                  </ul>
                </div>

                <div className="mt-8 flex flex-wrap items-center justify-between gap-4 border-t pt-6 border-slate-200/80 dark:border-zinc-800">
                  <span className={`text-xs ${mutedText}`}>
                    Tailored for PNG SMEs — from single-owner firms to growing multi-site teams.
                  </span>
                  <button
                    onClick={() => openConsultation(activeService.title)}
                    className={`inline-flex items-center gap-2 rounded-lg px-5 py-2.5 text-sm font-semibold transition-colors cursor-pointer ${
                      darkMode
                        ? 'bg-teal-400 text-zinc-950 hover:bg-teal-300'
                        : 'bg-[#0B3B60] text-white hover:bg-[#082d4a]'
                    }`}
                  >
                    <span>Enquire About This Service</span>
                    <ArrowUpRight className="h-4 w-4" />
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* ------------------------------------------------------------------ */}
      {/* INTERACTIVE XERO + AI ANALYTICS BLUEPRINT STUDIO                   */}
      {/* ------------------------------------------------------------------ */}
      <section
        id="configurator"
        className={`relative overflow-hidden border-y py-20 ${
          darkMode ? 'border-zinc-800 bg-zinc-900/30' : 'border-slate-200 bg-white'
        }`}
      >
        {/* Subtle Tech & Data Background Image */}
        <div className="pointer-events-none absolute inset-0">
          <SafeImage
            src="https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=2000&q=80"
            alt="Cloud financial software workspace"
            className="h-full w-full object-cover opacity-[0.06] dark:opacity-[0.07]"
          />
        </div>

        <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="max-w-3xl">
            <span className="text-xs font-bold uppercase tracking-[0.2em] text-[#14B8A6]">
              Interactive Solution Builder
            </span>
            <h2
              className="mt-3 text-3xl font-medium tracking-tight sm:text-4xl"
              style={{ fontFamily: "'Newsreader', Georgia, serif" }}
            >
              Configure Your Cloud Bookkeeping &amp; AI Reporting Cadence
            </h2>
            <p className={`mt-3 text-sm sm:text-base ${mutedText}`}>
              Select your bookkeeping cycle, monthly transaction volume, and AI analytics depth to
              preview how Kapital PNG structures your financial visibility.
            </p>
          </div>

          <div className="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-12">
            {/* Left Controls */}
            <div className={`rounded-2xl border p-6 sm:p-8 lg:col-span-6 ${cardBg}`}>
              {/* Bookkeeping Cadence */}
              <div>
                <label className="block text-sm font-semibold mb-2.5">
                  1. Bookkeeping &amp; Reconciliation Cycle
                </label>
                <div className="grid grid-cols-3 gap-2.5">
                  {[
                    { id: 'monthly', label: 'Monthly', sub: 'Month-end close' },
                    { id: 'weekly', label: 'Weekly', sub: 'Every Friday pulse' },
                    { id: 'daily', label: 'Daily', sub: '24h live ledger' },
                  ].map((opt) => (
                    <button
                      key={opt.id}
                      onClick={() => setBookkeepingCadence(opt.id)}
                      className={`rounded-xl border p-3 text-left transition-all cursor-pointer ${
                        bookkeepingCadence === opt.id
                          ? darkMode
                            ? 'border-teal-400 bg-teal-400/15'
                            : 'border-[#0B3B60] bg-[#0B3B60] text-white'
                          : darkMode
                          ? 'border-zinc-800 bg-zinc-900/60 hover:border-zinc-700'
                          : 'border-slate-200 bg-slate-50 hover:bg-slate-100'
                      }`}
                    >
                      <div className="text-xs font-bold">{opt.label}</div>
                      <div
                        className={`mt-0.5 text-[11px] ${
                          bookkeepingCadence === opt.id
                            ? darkMode
                              ? 'text-teal-200'
                              : 'text-slate-200'
                            : mutedText
                        }`}
                      >
                        {opt.sub}
                      </div>
                    </button>
                  ))}
                </div>
              </div>

              {/* Monthly Transaction Volume Slider */}
              <div className="mt-7">
                <div className="flex items-center justify-between">
                  <label htmlFor="tx-slider" className="text-sm font-semibold">
                    2. Monthly Bank &amp; Invoice Volume
                  </label>
                  <span className="text-base font-bold text-[#14B8A6]">
                    ~{monthlyTxVolume} transactions/mo
                  </span>
                </div>
                <input
                  id="tx-slider"
                  type="range"
                  min={100}
                  max={1500}
                  step={50}
                  value={monthlyTxVolume}
                  onChange={(e) => setMonthlyTxVolume(Number(e.target.value))}
                  className="mt-3 w-full accent-[#14B8A6] cursor-pointer"
                />
                <div className={`mt-1 flex justify-between text-xs ${mutedText}`}>
                  <span>100 (Start-up)</span>
                  <span>750 (Growing SME)</span>
                  <span>1,500+ (Multi-site)</span>
                </div>
              </div>

              {/* AI Analytics Tier */}
              <div className="mt-7">
                <span className="block text-sm font-semibold mb-2.5">
                  3. AI-Aided Financial Analytics Layer
                </span>
                <div className="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                  {[
                    { id: 'essential', name: 'Core AI Pack', desc: 'Plain-language P&L' },
                    { id: 'executive', name: 'Executive AI', desc: 'Cash forecast & alerts' },
                    { id: 'cfo', name: 'Outsourced + AI', desc: 'Scenarios & advisory' },
                  ].map((tier) => (
                    <button
                      key={tier.id}
                      onClick={() => setAiAnalyticsLevel(tier.id)}
                      className={`rounded-xl border p-3 text-left transition-all cursor-pointer ${
                        aiAnalyticsLevel === tier.id
                          ? darkMode
                            ? 'border-teal-400 bg-teal-400/15'
                            : 'border-[#0B3B60] bg-[#0B3B60] text-white'
                          : darkMode
                          ? 'border-zinc-800 bg-zinc-900/60 hover:border-zinc-700'
                          : 'border-slate-200 bg-slate-50 hover:bg-slate-100'
                      }`}
                    >
                      <div className="text-xs font-bold">{tier.name}</div>
                      <div
                        className={`mt-0.5 text-[11px] ${
                          aiAnalyticsLevel === tier.id
                            ? darkMode
                              ? 'text-teal-200'
                              : 'text-slate-200'
                            : mutedText
                        }`}
                      >
                        {tier.desc}
                      </div>
                    </button>
                  ))}
                </div>
              </div>

              {/* Xero Migration Toggle */}
              <div className="mt-6 flex items-center justify-between rounded-xl border p-3.5 border-slate-200/80 dark:border-zinc-800">
                <div>
                  <div className="text-xs font-semibold">
                    Moving from manual books or legacy software?
                  </div>
                  <div className={`text-[11px] ${mutedText}`}>
                    Include Xero setup, bank feeds &amp; chart of accounts migration
                  </div>
                </div>
                <button
                  type="button"
                  onClick={() => setNeedsXeroMigration(!needsXeroMigration)}
                  className={`relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors cursor-pointer ${
                    needsXeroMigration ? 'bg-[#14B8A6]' : 'bg-slate-300 dark:bg-zinc-700'
                  }`}
                  aria-pressed={needsXeroMigration}
                >
                  <span
                    className={`inline-block h-4 w-4 transform rounded-full bg-white transition-transform ${
                      needsXeroMigration ? 'translate-x-6' : 'translate-x-1'
                    }`}
                  />
                </button>
              </div>
            </div>

            {/* Right Blueprint Output */}
            <div
              className={`flex flex-col justify-between rounded-2xl border p-6 sm:p-8 lg:col-span-6 ${cardBg}`}
            >
              <div>
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <span className="rounded-md bg-[#14B8A6]/15 px-2.5 py-1 text-xs font-bold text-[#14B8A6]">
                    {smeBlueprint.tierLabel}
                  </span>
                  <span className={`text-xs font-medium ${mutedText}`}>
                    {smeBlueprint.cadence.turnaround}
                  </span>
                </div>

                <h3
                  className="mt-3 text-2xl font-medium"
                  style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                >
                  {smeBlueprint.cadence.label} + {smeBlueprint.ai.name}
                </h3>

                <p className={`mt-1.5 text-xs ${mutedText}`}>{smeBlueprint.setupNote}</p>

                {/* Simulated Plain-Language AI Insight Preview */}
                <div
                  className={`mt-5 rounded-xl border p-4 ${
                    darkMode
                      ? 'border-teal-400/25 bg-zinc-950'
                      : 'border-[#0B3B60]/15 bg-slate-50'
                  }`}
                >
                  <div className="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-[#14B8A6]">
                    <Sparkles className="h-3.5 w-3.5" />
                    <span>Sample AI Plain-Language Owner Summary</span>
                  </div>
                  <p className="mt-2 text-xs italic leading-relaxed">
                    {smeBlueprint.ai.briefSample}
                  </p>
                </div>

                {/* Included Blueprint Deliverables */}
                <div className="mt-5 space-y-2.5">
                  <div className="flex items-start gap-2 text-xs">
                    <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-[#14B8A6]" />
                    <span>{smeBlueprint.cadence.reconciliation}</span>
                  </div>
                  {smeBlueprint.ai.features.map((feat) => (
                    <div key={feat} className="flex items-start gap-2 text-xs">
                      <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-[#14B8A6]" />
                      <span>{feat}</span>
                    </div>
                  ))}
                </div>
              </div>

              <button
                onClick={() =>
                  openConsultation(
                    `${smeBlueprint.tierLabel}: ${smeBlueprint.cadence.label} (${monthlyTxVolume} tx/mo)`
                  )
                }
                className={`mt-7 flex w-full items-center justify-center gap-2 rounded-xl py-3.5 text-sm font-semibold transition-colors cursor-pointer ${
                  darkMode
                    ? 'bg-teal-400 text-zinc-950 hover:bg-teal-300'
                    : 'bg-[#0B3B60] text-white hover:bg-[#082d4a]'
                }`}
              >
                <span>Request Tailored PNG SME Proposal</span>
                <ArrowUpRight className="h-4 w-4" />
              </button>
            </div>
          </div>
        </div>
      </section>

      {/* ------------------------------------------------------------------ */}
      {/* WHO WE SERVE (7 PNG SECTORS) & WHY CHOOSE US (6 PILLARS)           */}
      {/* ------------------------------------------------------------------ */}
      <section id="sectors" className="py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          {/* Who We Serve */}
          <div className="max-w-3xl">
            <span className="text-xs font-bold uppercase tracking-[0.2em] text-[#14B8A6]">
              Who We Serve
            </span>
            <h2
              className="mt-3 text-3xl font-medium tracking-tight sm:text-4xl"
              style={{ fontFamily: "'Newsreader', Georgia, serif" }}
            >
              Supporting Papua New Guinean SMEs &amp; Organisations
            </h2>
            <p className={`mt-3 text-sm sm:text-base ${mutedText}`}>
              DAS KAPITAL LIMITED works with organisations across Papua New Guinea that use, or
              want to move to, cloud accounting systems. Select a sector to inspect key focus areas:
            </p>
          </div>

          <div className="mt-8 grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-4">
            {SECTORS_SERVED.map((sector) => {
              const Icon = sector.icon;
              const active = sector.id === selectedSector.id;
              return (
                <button
                  key={sector.id}
                  onClick={() => setSelectedSectorId(sector.id)}
                  className={`flex flex-col justify-between rounded-xl border p-4 text-left transition-all cursor-pointer ${
                    active
                      ? darkMode
                        ? 'border-teal-400 bg-zinc-900 shadow-md'
                        : 'border-[#0B3B60] bg-[#0B3B60] text-white shadow-md'
                      : darkMode
                      ? 'border-zinc-800 bg-zinc-900/40 hover:border-zinc-700'
                      : 'border-slate-200 bg-white hover:border-slate-300'
                  }`}
                >
                  <div className="flex items-center justify-between">
                    <Icon
                      className={`h-5 w-5 ${
                        active ? 'text-teal-300' : 'text-[#14B8A6]'
                      }`}
                    />
                    <span
                      className={`text-[10px] font-bold uppercase tracking-wider ${
                        active ? 'text-teal-200' : mutedText
                      }`}
                    >
                      {sector.kpiFocus}
                    </span>
                  </div>
                  <div className="mt-3 text-sm font-semibold leading-snug">{sector.name}</div>
                </button>
              );
            })}
          </div>

          {/* Active Sector Highlight Banner with Sector Photography */}
          <div className={`mt-5 overflow-hidden rounded-2xl border ${cardBg}`}>
            <div className="grid grid-cols-1 md:grid-cols-12">
              <div className="relative h-48 md:h-auto md:col-span-4">
                <SafeImage
                  src={selectedSector.image}
                  alt={selectedSector.name}
                  className="h-full w-full object-cover"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent md:hidden" />
              </div>
              <div className="flex flex-col justify-between gap-4 p-5 sm:p-7 md:col-span-8 sm:flex-row sm:items-center">
                <div>
                  <span className="text-xs font-bold uppercase tracking-wider text-[#14B8A6]">
                    Sector Focus · {selectedSector.kpiFocus}
                  </span>
                  <h3
                    className="mt-1 text-xl font-medium"
                    style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                  >
                    {selectedSector.name}
                  </h3>
                  <p className={`mt-1.5 text-sm leading-relaxed ${mutedText}`}>
                    {selectedSector.description}
                  </p>
                </div>
                <button
                  onClick={() => openConsultation(`Sector Inquiry: ${selectedSector.name}`)}
                  className={`shrink-0 rounded-lg border px-4 py-2.5 text-xs font-semibold transition-colors cursor-pointer ${
                    darkMode
                      ? 'border-teal-400/40 text-teal-300 hover:bg-teal-400/10'
                      : 'border-[#0B3B60] text-[#0B3B60] hover:bg-[#0B3B60]/5'
                  }`}
                >
                  Consult For This Sector
                </button>
              </div>
            </div>
          </div>

          {/* Why Choose DAS KAPITAL LIMITED */}
          <div className="mt-20">
            <div className="max-w-3xl">
              <span className="text-xs font-bold uppercase tracking-[0.2em] text-[#14B8A6]">
                Why Choose DAS KAPITAL LIMITED
              </span>
              <h2
                className="mt-3 text-3xl font-medium tracking-tight sm:text-4xl"
                style={{ fontFamily: "'Newsreader', Georgia, serif" }}
              >
                Local Port Moresby Trust Meets Modern Cloud Intelligence
              </h2>
            </div>

            <div className="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
              {WHY_CHOOSE_US.map((reason) => {
                const Icon = reason.icon;
                return (
                  <div key={reason.title} className={`rounded-2xl border p-6 ${cardBg}`}>
                    <div
                      className={`flex h-10 w-10 items-center justify-center rounded-lg ${
                        darkMode
                          ? 'bg-teal-400/15 text-teal-300'
                          : 'bg-[#0B3B60]/10 text-[#0B3B60]'
                      }`}
                    >
                      <Icon className="h-5 w-5" />
                    </div>
                    <h3
                      className="mt-4 text-lg font-semibold"
                      style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                    >
                      {reason.title}
                    </h3>
                    <p className={`mt-2 text-sm leading-relaxed ${mutedText}`}>
                      {reason.description}
                    </p>
                  </div>
                );
              })}
            </div>
          </div>

          {/* How We Work — 5-Step Process */}
          <div id="process" className="mt-20">
            <div className="max-w-3xl">
              <span className="text-xs font-bold uppercase tracking-[0.2em] text-[#14B8A6]">
                How We Work
              </span>
              <h2
                className="mt-3 text-3xl font-medium tracking-tight sm:text-4xl"
                style={{ fontFamily: "'Newsreader', Georgia, serif" }}
              >
                Five Structured Steps to Real-Time Financial Clarity
              </h2>
            </div>

            <div className="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
              {HOW_WE_WORK.map((item) => (
                <div key={item.step} className={`rounded-2xl border p-5 ${cardBg}`}>
                  <span className="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#14B8A6]/15 text-xs font-bold text-[#14B8A6]">
                    {item.step}
                  </span>
                  <h3
                    className="mt-4 text-base font-semibold"
                    style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                  >
                    {item.title}
                  </h3>
                  <p className={`mt-2 text-xs leading-relaxed ${mutedText}`}>
                    {item.description}
                  </p>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* ------------------------------------------------------------------ */}
      {/* GET IN TOUCH WITH HARBOUR & SKYLINE BACKGROUND IMAGE               */}
      {/* ------------------------------------------------------------------ */}
      <section
        id="contact"
        className="relative overflow-hidden py-20 text-white"
      >
        {/* Background Image + Deep Navy Brand Scrim */}
        <div className="pointer-events-none absolute inset-0">
          <SafeImage
            src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=2000&q=80"
            alt="Corporate advisory leadership in Port Moresby"
            className="h-full w-full object-cover object-center"
          />
          <div
            className={`absolute inset-0 ${
              darkMode ? 'bg-zinc-950/92' : 'bg-[#0B3B60]/92'
            }`}
          />
        </div>

        <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div className="lg:col-span-7">
              <span className="text-xs font-bold uppercase tracking-[0.2em] text-teal-300">
                Get In Touch
              </span>
              <h2
                className="mt-3 text-3xl font-medium tracking-tight text-white sm:text-4xl"
                style={{ fontFamily: "'Newsreader', Georgia, serif" }}
              >
                Ready to move your bookkeeping to the cloud and put AI-aided insight behind your
                numbers?
              </h2>
              <p className="mt-4 text-base leading-relaxed text-slate-200">
                Talk to <strong>DAS KAPITAL LIMITED</strong> today. Our Port Moresby team supports
                SMEs and organisations across Papua New Guinea with Xero onboarding, ongoing cloud
                bookkeeping, and plain-language financial analytics.
              </p>

              {/* Exact Contact Cards from Business Profile */}
              <div className="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div className="rounded-xl border border-white/15 bg-white/5 p-4">
                  <MapPin className="h-5 w-5 text-teal-300" />
                  <div className="mt-2.5 text-xs font-bold uppercase tracking-wider text-teal-200">
                    Office Address
                  </div>
                  <p className="mt-1 text-xs leading-relaxed text-slate-200">
                    P.O. Box 414, Vision City, Waigani, Port Moresby, Papua New Guinea
                  </p>
                </div>

                <a
                  href="tel:+67575388212"
                  className="rounded-xl border border-white/15 bg-white/5 p-4 transition-colors hover:bg-white/10"
                >
                  <Phone className="h-5 w-5 text-teal-300" />
                  <div className="mt-2.5 text-xs font-bold uppercase tracking-wider text-teal-200">
                    Phone
                  </div>
                  <p className="mt-1 text-sm font-semibold text-white">+675 75388212</p>
                  <span className="mt-0.5 block text-[11px] text-slate-300">
                    Port Moresby Advisory Desk
                  </span>
                </a>

                <a
                  href="mailto:daskapitalltd@gmail.com"
                  className="rounded-xl border border-white/15 bg-white/5 p-4 transition-colors hover:bg-white/10"
                >
                  <Mail className="h-5 w-5 text-teal-300" />
                  <div className="mt-2.5 text-xs font-bold uppercase tracking-wider text-teal-200">
                    Email
                  </div>
                  <p className="mt-1 text-xs sm:text-sm font-semibold text-white break-all">
                    daskapitalltd@gmail.com
                  </p>
                  <span className="mt-0.5 block text-[11px] text-slate-300">
                    Direct Confidential Inbox
                  </span>
                </a>
              </div>
            </div>

            {/* Right Action Card */}
            <div className="lg:col-span-5">
              <div className="rounded-2xl border border-white/15 bg-white p-7 sm:p-8 text-slate-900 shadow-xl">
                <DualBrandLogo darkMode={false} />
                <h3
                  className="mt-6 text-2xl font-medium text-[#0B3B60]"
                  style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                >
                  Start Your Cloud Transition
                </h3>
                <p className="mt-2 text-sm text-slate-600">
                  Schedule a discovery call with our Port Moresby specialists or review our full
                  corporate business profile document.
                </p>

                <div className="mt-6 space-y-3">
                  <button
                    onClick={() => openConsultation('Discovery & Xero Assessment')}
                    className="flex w-full items-center justify-center gap-2 rounded-xl bg-[#0B3B60] px-5 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-[#082d4a] cursor-pointer"
                  >
                    <span>Book a Consultation</span>
                    <ArrowUpRight className="h-4 w-4" />
                  </button>

                  <button
                    onClick={() => setProfileModalOpen(true)}
                    className="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 bg-slate-50 px-5 py-3.5 text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-100 cursor-pointer"
                  >
                    <FileText className="h-4 w-4 text-[#14B8A6]" />
                    <span>View Complete Business Profile</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* ------------------------------------------------------------------ */}
      {/* FOOTER                                                             */}
      {/* ------------------------------------------------------------------ */}
      <footer
        className={`border-t py-10 text-xs ${
          darkMode
            ? 'border-zinc-900 bg-zinc-950 text-zinc-500'
            : 'border-slate-200 bg-white text-slate-500'
        }`}
      >
        <div className="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:flex-row sm:items-center sm:px-6 lg:px-8">
          <DualBrandLogo darkMode={darkMode} />
          <div className="text-left sm:text-right leading-relaxed space-y-1">
            <p className="font-semibold text-slate-700 dark:text-zinc-300">
              DAS KAPITAL LIMITED · P.O. Box 414, Vision City, Waigani, Port Moresby, Papua New
              Guinea
            </p>
            <p>
              Tel: +675 75388212 · Email: daskapitalltd@gmail.com · © {new Date().getFullYear()}{' '}
              DAS KAPITAL LIMITED. All rights reserved.
            </p>
          </div>
        </div>
      </footer>

      {/* ------------------------------------------------------------------ */}
      {/* MODAL 1: COMPLETE BUSINESS PROFILE DOCUMENT READER                 */}
      {/* ------------------------------------------------------------------ */}
      {profileModalOpen && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm"
          role="dialog"
          aria-modal="true"
          aria-labelledby="profile-doc-title"
        >
          <div
            className={`relative max-h-[88vh] w-full max-w-2xl overflow-y-auto rounded-2xl border p-6 sm:p-8 shadow-2xl ${
              darkMode
                ? 'border-zinc-800 bg-zinc-950 text-zinc-100'
                : 'border-slate-200 bg-white text-slate-900'
            }`}
          >
            <div className="flex items-start justify-between gap-4 border-b pb-4 border-slate-200 dark:border-zinc-800">
              <div>
                <DualBrandLogo darkMode={darkMode} compact />
                <h3
                  id="profile-doc-title"
                  className="mt-3 text-2xl font-medium"
                  style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                >
                  DAS KAPITAL LIMITED — Business Profile
                </h3>
                <p className="text-xs font-semibold uppercase tracking-wider text-[#14B8A6] mt-0.5">
                  Cloud Bookkeeping · AI-Powered Financial Analytics
                </p>
              </div>
              <button
                onClick={() => setProfileModalOpen(false)}
                aria-label="Close business profile modal"
                className="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-zinc-800 cursor-pointer"
              >
                <X className="h-5 w-5" />
              </button>
            </div>

            <div className={`mt-5 space-y-4 text-sm leading-relaxed ${mutedText}`}>
              <p>
                <strong className={darkMode ? 'text-white' : 'text-slate-900'}>
                  Overview:
                </strong>{' '}
                DAS KAPITAL LIMITED is a trusted Port Moresby-based consulting firm with a
                long-standing track record in accounting, bookkeeping, finance, and business
                advisory services across Papua New Guinea.
              </p>
              <p>
                <strong className={darkMode ? 'text-white' : 'text-slate-900'}>
                  Mission:
                </strong>{' '}
                To empower Papua New Guinean businesses including SMEs with accurate, real-time,
                cloud-based financial information and AI-aided insights — so business owners can
                make faster, better-informed decisions and spend less time chasing spreadsheets.
              </p>
              <p>
                <strong className={darkMode ? 'text-white' : 'text-slate-900'}>
                  Vision:
                </strong>{' '}
                To be Papua New Guinea&apos;s leading cloud bookkeeping and financial analytics
                partner, recognised for making modern accounting technology accessible, affordable,
                and genuinely useful for local businesses.
              </p>
              <div className={`rounded-xl border p-4 ${subtleBg}`}>
                <div className="text-xs font-bold uppercase tracking-wider mb-2 text-[#0B3B60] dark:text-teal-300">
                  Port Moresby Contact Details
                </div>
                <ul className="space-y-1 text-xs">
                  <li>
                    <strong>Entity:</strong> DAS KAPITAL LIMITED
                  </li>
                  <li>
                    <strong>Address:</strong> P.O. Box 414, Vision City, Waigani, Port Moresby,
                    Papua New Guinea
                  </li>
                  <li>
                    <strong>Phone:</strong> +675 75388212
                  </li>
                  <li>
                    <strong>Email:</strong> daskapitalltd@gmail.com
                  </li>
                </ul>
              </div>
            </div>

            <div className="mt-6 flex flex-wrap justify-end gap-3 border-t pt-4 border-slate-200 dark:border-zinc-800">
              <button
                onClick={() => setProfileModalOpen(false)}
                className={`rounded-lg border px-4 py-2.5 text-xs font-semibold cursor-pointer ${
                  darkMode ? 'border-zinc-700 hover:bg-zinc-900' : 'border-slate-300 hover:bg-slate-100'
                }`}
              >
                Close
              </button>
              <button
                onClick={() => {
                  setProfileModalOpen(false);
                  openConsultation('Business Profile & Service Consultation');
                }}
                className="inline-flex items-center gap-1.5 rounded-lg bg-[#14B8A6] px-4 py-2.5 text-xs font-semibold text-white hover:bg-teal-600 cursor-pointer"
              >
                <Send className="h-3.5 w-3.5" />
                <span>Contact DAS KAPITAL LIMITED</span>
              </button>
            </div>
          </div>
        </div>
      )}

      {/* ------------------------------------------------------------------ */}
      {/* MODAL 2: CONSULTATION & ONBOARDING INQUIRY                         */}
      {/* ------------------------------------------------------------------ */}
      {inquiryModalOpen && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm"
          role="dialog"
          aria-modal="true"
          aria-labelledby="inquiry-title"
        >
          <div
            className={`relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border p-6 sm:p-8 shadow-2xl ${
              darkMode
                ? 'border-zinc-800 bg-zinc-950 text-zinc-100'
                : 'border-slate-200 bg-white text-slate-900'
            }`}
          >
            <div className="flex items-start justify-between gap-4 border-b pb-4 border-slate-200 dark:border-zinc-800">
              <div>
                <span className="text-[11px] font-bold uppercase tracking-[0.18em] text-[#14B8A6]">
                  Port Moresby Advisory Desk
                </span>
                <h3
                  id="inquiry-title"
                  className="mt-1 text-2xl font-medium"
                  style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                >
                  Talk to DAS KAPITAL LIMITED
                </h3>
              </div>
              <button
                onClick={() => setInquiryModalOpen(false)}
                aria-label="Close modal"
                className="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-zinc-800 cursor-pointer"
              >
                <X className="h-5 w-5" />
              </button>
            </div>

            {inquirySubmitted ? (
              <div className="py-8 text-center">
                <div className="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-teal-500/15 text-[#14B8A6]">
                  <Check className="h-6 w-6" />
                </div>
                <h4
                  className="mt-4 text-xl font-medium"
                  style={{ fontFamily: "'Newsreader', Georgia, serif" }}
                >
                  Enquiry Sent to Port Moresby Desk
                </h4>
                <p className={`mt-2 text-sm ${mutedText}`}>
                  Thank you, <strong>{formState.fullName || 'Client'}</strong>. We have logged your
                  request regarding <strong>{inquiryTopic}</strong> for{' '}
                  <strong>daskapitalltd@gmail.com</strong> and will contact you shortly.
                </p>
                <button
                  onClick={() => setInquiryModalOpen(false)}
                  className="mt-6 rounded-lg bg-[#0B3B60] px-6 py-2.5 text-xs font-semibold text-white hover:bg-[#082d4a] cursor-pointer"
                >
                  Return to Website
                </button>
              </div>
            ) : (
              <form onSubmit={handleInquirySubmit} className="mt-5 space-y-4">
                <div>
                  <label className="block text-xs font-bold uppercase tracking-wider mb-1">
                    Service / Topic
                  </label>
                  <input
                    type="text"
                    required
                    value={inquiryTopic}
                    onChange={(e) => setInquiryTopic(e.target.value)}
                    className={`w-full rounded-lg border px-3.5 py-2.5 text-sm ${
                      darkMode
                        ? 'border-zinc-800 bg-zinc-900 text-zinc-100'
                        : 'border-slate-300 bg-slate-50 text-slate-900'
                    }`}
                  />
                </div>

                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                  <div>
                    <label className="block text-xs font-medium mb-1">Your Name</label>
                    <input
                      type="text"
                      required
                      placeholder="Full Name"
                      value={formState.fullName}
                      onChange={(e) => setFormState({ ...formState, fullName: e.target.value })}
                      className={`w-full rounded-lg border px-3.5 py-2.5 text-sm ${
                        darkMode
                          ? 'border-zinc-800 bg-zinc-900 text-zinc-100'
                          : 'border-slate-300 bg-white text-slate-900'
                      }`}
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-medium mb-1">Business / Organisation</label>
                    <input
                      type="text"
                      required
                      placeholder="Company Name"
                      value={formState.businessName}
                      onChange={(e) => setFormState({ ...formState, businessName: e.target.value })}
                      className={`w-full rounded-lg border px-3.5 py-2.5 text-sm ${
                        darkMode
                          ? 'border-zinc-800 bg-zinc-900 text-zinc-100'
                          : 'border-slate-300 bg-white text-slate-900'
                      }`}
                    />
                  </div>
                </div>

                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                  <div>
                    <label className="block text-xs font-medium mb-1">Email Address</label>
                    <input
                      type="email"
                      required
                      placeholder="you@company.com.pg"
                      value={formState.email}
                      onChange={(e) => setFormState({ ...formState, email: e.target.value })}
                      className={`w-full rounded-lg border px-3.5 py-2.5 text-sm ${
                        darkMode
                          ? 'border-zinc-800 bg-zinc-900 text-zinc-100'
                          : 'border-slate-300 bg-white text-slate-900'
                      }`}
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-medium mb-1">Phone Number</label>
                    <input
                      type="tel"
                      placeholder="+675 ..."
                      value={formState.phone}
                      onChange={(e) => setFormState({ ...formState, phone: e.target.value })}
                      className={`w-full rounded-lg border px-3.5 py-2.5 text-sm ${
                        darkMode
                          ? 'border-zinc-800 bg-zinc-900 text-zinc-100'
                          : 'border-slate-300 bg-white text-slate-900'
                      }`}
                    />
                  </div>
                </div>

                <div>
                  <label className="block text-xs font-medium mb-1">Sector</label>
                  <select
                    value={formState.sector}
                    onChange={(e) => setFormState({ ...formState, sector: e.target.value })}
                    className={`w-full rounded-lg border px-3.5 py-2.5 text-sm ${
                      darkMode
                        ? 'border-zinc-800 bg-zinc-900 text-zinc-100'
                        : 'border-slate-300 bg-white text-slate-900'
                    }`}
                  >
                    {SECTORS_SERVED.map((sec) => (
                      <option key={sec.id} value={sec.name}>
                        {sec.name}
                      </option>
                    ))}
                  </select>
                </div>

                <div>
                  <label className="block text-xs font-medium mb-1">
                    Current Accounting Setup &amp; Goals
                  </label>
                  <textarea
                    rows={3}
                    placeholder="Let us know if you already use Xero or need migration from spreadsheets/legacy software..."
                    value={formState.message}
                    onChange={(e) => setFormState({ ...formState, message: e.target.value })}
                    className={`w-full rounded-lg border px-3.5 py-2.5 text-sm ${
                      darkMode
                        ? 'border-zinc-800 bg-zinc-900 text-zinc-100'
                        : 'border-slate-300 bg-white text-slate-900'
                    }`}
                  />
                </div>

                <div className="pt-2 flex justify-end gap-3">
                  <button
                    type="button"
                    onClick={() => setInquiryModalOpen(false)}
                    className={`rounded-lg border px-4 py-2.5 text-xs font-semibold cursor-pointer ${
                      darkMode
                        ? 'border-zinc-700 hover:bg-zinc-900'
                        : 'border-slate-300 hover:bg-slate-100'
                    }`}
                  >
                    Cancel
                  </button>
                  <button
                    type="submit"
                    className="inline-flex items-center gap-1.5 rounded-lg bg-[#0B3B60] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#082d4a] cursor-pointer"
                  >
                    <Send className="h-3.5 w-3.5" />
                    <span>Send Inquiry</span>
                  </button>
                </div>
              </form>
            )}
          </div>
        </div>
      )}
    </div>
  );
}