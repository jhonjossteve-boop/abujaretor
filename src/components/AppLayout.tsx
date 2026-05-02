import React, { useState } from 'react';
import {
  Home, Building2, Landmark, Building, Search, Hammer, Database,
  FileCode, Folder, Download, Check, ShieldCheck, Smartphone, Server, Phone, MessageCircle, MapPin, ArrowRight, FileText, ChevronDown,
  UploadCloud, Trash2, Star, Move, Image as ImageIcon, Sparkles
} from 'lucide-react';


const HERO_IMG = 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734198202_6be7f1cf.jpg';

const sampleListings = [
  { title: 'Luxury 5-Bedroom Duplex in Maitama', area: 'Maitama', price: '₦250M', type: 'House', beds: 5, baths: 6, img: 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734219052_abea7d02.jpg' },
  { title: 'Modern 4-Bedroom Terrace in Asokoro', area: 'Asokoro', price: '₦180M', type: 'House', beds: 4, baths: 5, img: 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734246977_bfa1938e.png' },
  { title: 'Luxury 3-Bedroom Apartment in Wuse 2', area: 'Wuse 2', price: '₦75M', type: 'Apartment', beds: 3, baths: 4, img: 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734263386_447e0aa6.jpg' },
  { title: 'Executive Penthouse in CBD', area: 'Central Area', price: '₦220M', type: 'Apartment', beds: 4, baths: 5, img: 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734275372_3c5378aa.png' },
  { title: '1000sqm Land in Katampe', area: 'Katampe', price: '₦65M', type: 'Land', beds: 0, baths: 0, img: 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734292195_3e60a770.jpg' },
  { title: 'Commercial Office in CBD', area: 'Central Area', price: '₦350M', type: 'Commercial', beds: 0, baths: 4, img: 'https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734324104_e56d25bf.png' },
];

const fileTree = [
  { name: 'index.php', desc: 'Home page with hero, search, featured properties' },
  { name: 'listings.php', desc: 'Property listings with filters (type, area, price, beds)' },
  { name: 'property.php', desc: 'Property detail with gallery + inquiry form' },
  { name: 'request-property.php', desc: 'Property search request form' },
  { name: 'errand.php', desc: 'Errand services request form' },
  { name: 'database.sql', desc: 'Complete schema + 12 sample Abuja listings' },
  { name: '.htaccess', desc: 'Apache config + security headers' },
  { name: 'README.md', desc: 'Full cPanel installation guide' },
  { name: 'includes/config.php', desc: 'Database & site configuration' },
  { name: 'includes/db.php', desc: 'PDO database connection' },
  { name: 'includes/header.php', desc: 'Shared site header + nav' },
  { name: 'includes/footer.php', desc: 'Shared footer + WhatsApp button' },
  { name: 'includes/image_helper.php', desc: 'GD-based upload, resize & validation (NEW)' },
  { name: 'admin/login.php', desc: 'Admin authentication' },
  { name: 'admin/dashboard.php', desc: 'Stats overview' },
  { name: 'admin/listings.php', desc: 'Manage listings (list/delete)' },
  { name: 'admin/listing-form.php', desc: 'Add/edit listing + drag-drop image manager' },
  { name: 'admin/image-handler.php', desc: 'AJAX endpoint: upload/delete/reorder/feature (NEW)' },
  { name: 'admin/inquiries.php', desc: 'Customer inquiries with status' },
  { name: 'admin/requests.php', desc: 'Property requests management' },
  { name: 'admin/errands.php', desc: 'Errand requests management' },
  { name: 'assets/css/style.css', desc: 'Responsive stylesheet (~600 lines)' },
  { name: 'assets/js/main.js', desc: 'Mobile menu, gallery, smooth scroll' },
  { name: 'assets/uploads/', desc: 'Property image uploads (write-protected via .htaccess)' },
];

const uploadFeatures = [
  { icon: UploadCloud, title: 'Drag & Drop Zone', desc: 'Drop multiple images at once. Real-time progress bar shows upload status.' },
  { icon: ImageIcon, title: 'Live Thumbnail Grid', desc: 'See all gallery images in a clean grid with hover-reveal action buttons.' },
  { icon: Move, title: 'Reorder by Dragging', desc: 'Drag any thumbnail to a new position. Order saves automatically to the database.' },
  { icon: Star, title: 'Set Cover Image', desc: 'Click the star on any thumbnail to make it the listing\'s featured cover image.' },
  { icon: Trash2, title: 'Delete with Confirm', desc: 'Removes from disk AND database. Auto-promotes the next image if cover is deleted.' },
  { icon: Sparkles, title: 'GD Auto-Resize', desc: 'Images resized to 1600px max width and compressed to 82% quality for fast loading.' },
];


const dbTables = [
  { name: 'admins', desc: 'Admin user accounts (with hashed passwords)' },
  { name: 'listings', desc: 'All property listings' },
  { name: 'listing_images', desc: 'Gallery images per listing (foreign key)' },
  { name: 'inquiries', desc: 'Contact / inspection requests' },
  { name: 'property_requests', desc: 'Property search submissions' },
  { name: 'errand_requests', desc: 'Errand service requests' },
];

const features = [
  { icon: Home, title: 'Home Page', desc: 'Hero, search box, featured properties, services, why-us, CTA' },
  { icon: Building2, title: 'Property Listings', desc: 'Filter by area, type, price, bedrooms with real-time results' },
  { icon: Landmark, title: 'Property Details', desc: 'Image gallery, full description, title docs, inspection request' },
  { icon: Search, title: 'Property Request', desc: 'Submit what you need: type, budget, location, bedrooms, notes' },
  { icon: Hammer, title: 'Errand Services', desc: 'Inspection, document verification, agent meetings, info gathering' },
  { icon: ShieldCheck, title: 'Admin Dashboard', desc: 'Login, CRUD listings, inquiries, requests, errand management' },
];

const techSpecs = [
  { icon: Server, label: 'Backend', value: 'PHP 7.4+' },
  { icon: Database, label: 'Database', value: 'MySQL via PDO' },
  { icon: FileCode, label: 'Frontend', value: 'HTML5, CSS3, Vanilla JS' },
  { icon: Smartphone, label: 'Responsive', value: 'Mobile-first design' },
  { icon: ShieldCheck, label: 'Security', value: 'Prepared statements, CSRF-safe' },
  { icon: Folder, label: 'Hosting', value: 'cPanel-ready (no Composer)' },
];

const AppLayout: React.FC = () => {
  const [openFile, setOpenFile] = useState<string | null>(null);

  const scrollTo = (id: string) => {
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' });
  };

  return (
    <div className="min-h-screen bg-slate-50 text-slate-900 font-sans">
      {/* Top Bar */}
      <header className="sticky top-0 z-50 bg-white border-b border-slate-200 shadow-sm">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
          <div className="flex items-center gap-2">
            <div className="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center">
              <Home className="w-5 h-5" />
            </div>
            <div className="leading-tight">
              <div className="font-bold text-slate-900">Abuja<span className="text-emerald-600">Property</span></div>
              <div className="text-[11px] text-slate-500 -mt-0.5">PHP / MySQL Package</div>
            </div>
          </div>
          <nav className="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
            <button onClick={() => scrollTo('preview')} className="hover:text-emerald-600">Preview</button>
            <button onClick={() => scrollTo('features')} className="hover:text-emerald-600">Features</button>
            <button onClick={() => scrollTo('files')} className="hover:text-emerald-600">Files</button>
            <button onClick={() => scrollTo('install')} className="hover:text-emerald-600">Install Guide</button>
          </nav>
          <a
            href="/php-package/README.md"
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition"
          >
            <FileText className="w-4 h-4" /> View README
          </a>
        </div>
      </header>

      {/* Hero */}
      <section className="relative overflow-hidden">
        <div className="absolute inset-0 bg-cover bg-center" style={{ backgroundImage: `url(${HERO_IMG})` }} />
        <div className="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-slate-900/75 to-emerald-900/70" />
        <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 text-white">
          <div className="max-w-3xl">
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/40 text-amber-300 text-xs font-semibold mb-5">
              <Check className="w-3.5 h-3.5" /> Now With Drag-and-Drop Image Upload · 25 Files
            </div>

            <h1 className="font-bold text-4xl md:text-6xl leading-tight mb-5">
              Abuja Property Agency<br />
              <span className="text-amber-400">Full PHP / MySQL Website</span>
            </h1>
            <p className="text-lg text-slate-200/90 mb-8 max-w-2xl">
              A complete real estate platform for Nigeria's capital — built with pure PHP, MySQL,
              HTML, CSS &amp; JavaScript. Drop into cPanel File Manager, import the SQL, and you're live.
            </p>
            <div className="flex flex-wrap gap-3">
              <button onClick={() => scrollTo('preview')} className="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3 rounded-lg inline-flex items-center gap-2 transition">
                See Live Preview <ArrowRight className="w-4 h-4" />
              </button>
              <button onClick={() => scrollTo('install')} className="bg-white/10 hover:bg-white/20 backdrop-blur border border-white/30 text-white font-semibold px-6 py-3 rounded-lg inline-flex items-center gap-2 transition">
                <Download className="w-4 h-4" /> Installation Guide
              </button>
            </div>

            <div className="grid grid-cols-3 gap-6 mt-12 max-w-xl">
              <div><div className="font-bold text-3xl text-amber-400">25</div><div className="text-sm text-slate-300">Files</div></div>
              <div><div className="font-bold text-3xl text-amber-400">6</div><div className="text-sm text-slate-300">DB Tables</div></div>
              <div><div className="font-bold text-3xl text-amber-400">12</div><div className="text-sm text-slate-300">Sample Listings</div></div>
            </div>
          </div>
        </div>
      </section>


      {/* Tech Specs Strip */}
      <section className="bg-white border-y border-slate-200">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            {techSpecs.map((s) => (
              <div key={s.label} className="flex items-center gap-3">
                <div className="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center flex-shrink-0">
                  <s.icon className="w-5 h-5" />
                </div>
                <div>
                  <div className="text-[11px] uppercase tracking-wider text-slate-500 font-semibold">{s.label}</div>
                  <div className="text-sm font-semibold text-slate-900">{s.value}</div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Live Preview */}
      <section id="preview" className="py-16 md:py-24">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <span className="inline-block text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Live Design Preview</span>
            <h2 className="font-bold text-3xl md:text-4xl mt-3 mb-3">What Your Visitors Will See</h2>
            <p className="text-slate-600 max-w-2xl mx-auto">Mock-up of the home page that visitors will land on, with featured Abuja properties from your sample database.</p>
          </div>

          {/* Mock home page */}
          <div className="rounded-2xl overflow-hidden shadow-2xl border border-slate-200 bg-white">
            <div className="bg-slate-100 px-4 py-2.5 flex items-center gap-2 border-b border-slate-200">
              <div className="flex gap-1.5">
                <span className="w-3 h-3 rounded-full bg-red-400"></span>
                <span className="w-3 h-3 rounded-full bg-amber-400"></span>
                <span className="w-3 h-3 rounded-full bg-emerald-400"></span>
              </div>
              <div className="flex-1 mx-3 bg-white rounded px-3 py-1 text-xs text-slate-500">https://yourdomain.com/</div>
            </div>

            {/* Mock hero */}
            <div className="relative h-72 bg-cover bg-center" style={{ backgroundImage: `url(${HERO_IMG})` }}>
              <div className="absolute inset-0 bg-gradient-to-r from-slate-900/85 to-slate-900/40" />
              <div className="relative h-full flex items-center px-8">
                <div className="max-w-lg text-white">
                  <div className="text-xs font-semibold inline-block bg-amber-400/20 text-amber-300 px-3 py-1 rounded-full mb-3 border border-amber-400/40">Abuja's #1 Property Agency</div>
                  <h3 className="text-3xl font-bold mb-2">Find Your Dream Property in <span className="text-amber-400">Nigeria's Capital</span></h3>
                  <p className="text-sm text-slate-200 mb-4">Verified land, luxury homes, modern apartments &amp; commercial spaces.</p>
                  <div className="flex gap-2">
                    <span className="bg-emerald-600 text-white text-xs font-semibold px-4 py-2 rounded">Browse Properties</span>
                    <span className="bg-white/10 backdrop-blur border border-white/40 text-white text-xs font-semibold px-4 py-2 rounded">Request Property</span>
                  </div>
                </div>
              </div>
            </div>

            {/* Mock search */}
            <div className="px-8 -mt-8 relative z-10">
              <div className="bg-white rounded-xl shadow-xl p-4 border border-slate-100">
                <div className="flex gap-2 mb-3 flex-wrap">
                  {['All', 'Houses', 'Apartments', 'Land', 'Commercial'].map((t, i) => (
                    <span key={t} className={`text-xs font-semibold px-3 py-1 rounded ${i === 0 ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600'}`}>{t}</span>
                  ))}
                </div>
                <div className="grid grid-cols-1 md:grid-cols-4 gap-2">
                  <select className="text-sm border border-slate-200 rounded px-3 py-2"><option>All Areas</option><option>Maitama</option><option>Asokoro</option><option>Wuse 2</option><option>Gwarinpa</option></select>
                  <select className="text-sm border border-slate-200 rounded px-3 py-2"><option>Min Price</option><option>₦10M</option><option>₦50M</option></select>
                  <select className="text-sm border border-slate-200 rounded px-3 py-2"><option>Max Price</option><option>₦100M</option><option>₦500M</option></select>
                  <button className="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded px-4 py-2 inline-flex items-center justify-center gap-1.5"><Search className="w-4 h-4" /> Search</button>
                </div>
              </div>
            </div>

            {/* Featured listings preview */}
            <div className="p-8 pt-12">
              <div className="text-center mb-8">
                <span className="text-xs font-bold uppercase tracking-wider text-emerald-700">Featured Listings</span>
                <h3 className="text-2xl font-bold mt-1">Handpicked Premium Properties</h3>
              </div>
              <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                {sampleListings.map((p) => (
                  <article key={p.title} className="bg-white rounded-xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    <div className="relative aspect-[4/3] overflow-hidden">
                      <img src={p.img} alt={p.title} className="w-full h-full object-cover" />
                      <span className="absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded">{p.type}</span>
                      <span className="absolute bottom-3 right-3 bg-slate-900/90 text-white text-sm font-bold px-2.5 py-1 rounded">{p.price}</span>
                    </div>
                    <div className="p-4">
                      <div className="flex items-center gap-1 text-xs text-slate-500 mb-1">
                        <MapPin className="w-3 h-3" /> {p.area}, Abuja
                      </div>
                      <h4 className="font-bold text-slate-900 mb-3 leading-snug">{p.title}</h4>
                      <div className="flex items-center gap-3 pt-3 border-t border-slate-100 text-xs text-slate-500">
                        {p.beds > 0 && <span>{p.beds} Beds</span>}
                        {p.baths > 0 && <span>{p.baths} Baths</span>}
                        <span className="ml-auto text-emerald-600 font-semibold inline-flex items-center gap-1">View <ArrowRight className="w-3 h-3" /></span>
                      </div>
                    </div>
                  </article>
                ))}
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Features */}
      <section id="features" className="py-16 md:py-24 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <span className="inline-block text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Pages &amp; Features</span>
            <h2 className="font-bold text-3xl md:text-4xl mt-3">Everything You Asked For</h2>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {features.map((f) => (
              <div key={f.title} className="p-6 rounded-xl border border-slate-200 hover:border-emerald-500 hover:shadow-lg transition-all bg-white">
                <div className="w-12 h-12 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                  <f.icon className="w-6 h-6" />
                </div>
                <h3 className="font-bold text-lg mb-2">{f.title}</h3>
                <p className="text-slate-600 text-sm leading-relaxed">{f.desc}</p>
              </div>
            ))}
          </div>

          {/* Database section */}
          <div className="mt-16">
            <div className="bg-gradient-to-br from-slate-900 to-slate-800 rounded-2xl p-8 md:p-12 text-white">
              <div className="flex items-center gap-3 mb-6">
                <Database className="w-8 h-8 text-amber-400" />
                <h3 className="text-2xl font-bold">MySQL Database Schema</h3>
              </div>
              <p className="text-slate-300 mb-8 max-w-2xl">6 properly indexed tables with foreign keys. Includes 12 sample Abuja property listings ready to display. Just import via phpMyAdmin.</p>

              <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                {dbTables.map((t) => (
                  <div key={t.name} className="bg-slate-800/60 border border-slate-700 rounded-lg p-4 hover:border-emerald-500/50 transition">
                    <div className="font-mono text-emerald-400 text-sm font-bold mb-1">{t.name}</div>
                    <div className="text-xs text-slate-400">{t.desc}</div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* NEW: Image Upload Manager Showcase */}
      <section className="py-16 md:py-24 bg-gradient-to-br from-emerald-50 via-white to-amber-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <span className="inline-flex items-center gap-1.5 text-amber-700 bg-amber-100 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
              <Sparkles className="w-3.5 h-3.5" /> New · Just Added
            </span>
            <h2 className="font-bold text-3xl md:text-4xl mt-3 mb-3">Drag-and-Drop Image Manager</h2>
            <p className="text-slate-600 max-w-2xl mx-auto">The admin form now has a full image manager — no more pasting URLs. Upload, resize, reorder, and delete property photos with a modern interface.</p>
          </div>

          {/* Feature grid */}
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-12">
            {uploadFeatures.map((f) => (
              <div key={f.title} className="p-5 bg-white rounded-xl border border-slate-200 hover:border-emerald-500 hover:shadow-lg transition-all">
                <div className="w-11 h-11 rounded-lg bg-gradient-to-br from-emerald-500 to-emerald-700 text-white flex items-center justify-center mb-3 shadow-md shadow-emerald-200">
                  <f.icon className="w-5 h-5" />
                </div>
                <h3 className="font-bold mb-1.5 text-slate-900">{f.title}</h3>
                <p className="text-sm text-slate-600 leading-relaxed">{f.desc}</p>
              </div>
            ))}
          </div>

          {/* Mock image manager UI */}
          <div className="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
            <div className="bg-slate-900 px-6 py-3 flex items-center gap-2 border-b border-slate-700">
              <div className="flex gap-1.5">
                <span className="w-3 h-3 rounded-full bg-red-400"></span>
                <span className="w-3 h-3 rounded-full bg-amber-400"></span>
                <span className="w-3 h-3 rounded-full bg-emerald-400"></span>
              </div>
              <div className="flex-1 mx-3 bg-slate-800 rounded px-3 py-1 text-xs text-slate-400 font-mono">
                yourdomain.com/admin/listing-form.php?id=5
              </div>
              <span className="text-xs text-emerald-400 font-semibold">● Admin Panel</span>
            </div>

            <div className="p-6 md:p-8">
              <h4 className="font-bold text-lg mb-1 text-slate-900">Property Images</h4>
              <p className="text-xs text-slate-500 mb-5">Upload up to 20 images (JPG, PNG, or WebP, max 8MB each). Drag thumbnails to reorder.</p>

              {/* Mock dropzone */}
              <div className="border-2 border-dashed border-emerald-400 bg-emerald-50/40 rounded-xl p-8 text-center mb-6 hover:bg-emerald-50/80 transition-colors">
                <UploadCloud className="w-12 h-12 text-emerald-600 mx-auto mb-3" strokeWidth={1.5} />
                <h5 className="font-bold text-slate-900 mb-1">Drag &amp; drop images here</h5>
                <p className="text-sm text-slate-500 mb-3">or click to browse files</p>
                <span className="inline-flex bg-emerald-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">Choose Files</span>
              </div>

              <h5 className="font-semibold text-sm mb-3 text-slate-700">Gallery Images <span className="text-slate-400 font-normal">(6)</span></h5>

              {/* Mock thumbnail grid */}
              <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                {sampleListings.map((p, i) => (
                  <div key={p.title} className="relative aspect-[4/3] rounded-lg overflow-hidden border-2 border-slate-200 bg-slate-100 group cursor-move hover:border-emerald-500 transition-all hover:-translate-y-0.5">
                    <img src={p.img} alt="" className="w-full h-full object-cover" />
                    {i === 0 && (
                      <span className="absolute top-1.5 left-1.5 bg-amber-400 text-slate-900 text-[10px] font-bold px-2 py-0.5 rounded">★ Cover</span>
                    )}
                    <div className="absolute top-1.5 right-1.5 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                      <button className="w-7 h-7 bg-white/95 rounded-md flex items-center justify-center text-amber-600 hover:scale-110 transition shadow">
                        <Star className="w-3.5 h-3.5" />
                      </button>
                      <button className="w-7 h-7 bg-white/95 rounded-md flex items-center justify-center text-red-600 hover:bg-red-600 hover:text-white transition shadow">
                        <Trash2 className="w-3.5 h-3.5" />
                      </button>
                    </div>
                    <div className="absolute bottom-1.5 right-1.5 w-6 h-6 bg-black/50 rounded text-white opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                      <Move className="w-3 h-3" />
                    </div>
                  </div>
                ))}
              </div>

              {/* Tech notes */}
              <div className="mt-6 grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                <div className="flex items-start gap-2 p-3 rounded-lg bg-slate-50 border border-slate-200">
                  <Check className="w-4 h-4 text-emerald-600 flex-shrink-0 mt-0.5" />
                  <div><strong className="text-slate-900">MIME validation</strong><div className="text-slate-500">Server-side finfo + ext checks</div></div>
                </div>
                <div className="flex items-start gap-2 p-3 rounded-lg bg-slate-50 border border-slate-200">
                  <Check className="w-4 h-4 text-emerald-600 flex-shrink-0 mt-0.5" />
                  <div><strong className="text-slate-900">GD library resize</strong><div className="text-slate-500">Max 1600px, 82% quality</div></div>
                </div>
                <div className="flex items-start gap-2 p-3 rounded-lg bg-slate-50 border border-slate-200">
                  <Check className="w-4 h-4 text-emerald-600 flex-shrink-0 mt-0.5" />
                  <div><strong className="text-slate-900">EXIF auto-rotate</strong><div className="text-slate-500">Phone photos display correctly</div></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>


      {/* File Tree */}
      <section id="files" className="py-16 md:py-24 bg-slate-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <span className="inline-block text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Project Files</span>
            <h2 className="font-bold text-3xl md:text-4xl mt-3 mb-3">Clean Folder Structure</h2>
            <p className="text-slate-600 max-w-2xl mx-auto">All {fileTree.length} files are ready to upload via cPanel File Manager. Click any file to see its purpose.</p>

          </div>

          <div className="bg-slate-900 rounded-xl overflow-hidden shadow-2xl">
            <div className="bg-slate-800 px-4 py-3 border-b border-slate-700 flex items-center gap-2">
              <Folder className="w-4 h-4 text-amber-400" />
              <span className="text-sm font-mono text-slate-300">abuja-property/</span>
            </div>
            <div className="p-2 max-h-[500px] overflow-y-auto">
              {fileTree.map((f) => (
                <button
                  key={f.name}
                  onClick={() => setOpenFile(openFile === f.name ? null : f.name)}
                  className="w-full text-left px-4 py-2.5 rounded hover:bg-slate-800 transition flex items-start gap-3 group"
                >
                  <FileCode className="w-4 h-4 text-slate-500 flex-shrink-0 mt-0.5 group-hover:text-emerald-400" />
                  <div className="flex-1 min-w-0">
                    <div className="font-mono text-sm text-slate-300 group-hover:text-white">{f.name}</div>
                    {openFile === f.name && (
                      <div className="text-xs text-slate-400 mt-1">{f.desc}</div>
                    )}
                  </div>
                  <ChevronDown className={`w-4 h-4 text-slate-600 transition ${openFile === f.name ? 'rotate-180 text-emerald-400' : ''}`} />
                </button>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* Installation Guide */}
      <section id="install" className="py-16 md:py-24 bg-white">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <span className="inline-block text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">cPanel Deployment</span>
            <h2 className="font-bold text-3xl md:text-4xl mt-3">5-Minute Installation</h2>
          </div>

          <div className="space-y-4">
            {[
              { n: 1, title: 'Create MySQL Database', desc: 'In cPanel → MySQL Databases, create a new database and user. Add user to database with ALL PRIVILEGES.' },
              { n: 2, title: 'Import database.sql', desc: 'Open phpMyAdmin → select your database → Import tab → upload database.sql → Go. All 6 tables + 12 sample listings created.' },
              { n: 3, title: 'Upload Files via File Manager', desc: 'In cPanel File Manager, navigate to public_html. Upload all files preserving folder structure (or upload as zip and extract).' },
              { n: 4, title: 'Edit includes/config.php', desc: 'Set DB_NAME, DB_USER, DB_PASS to match what you created in step 1. Also update SITE_URL, SITE_PHONE, SITE_WHATSAPP.' },
              { n: 5, title: 'Login to Admin', desc: 'Visit yourdomain.com/admin/login.php. Default: admin / admin123 (change immediately!). Start adding listings.' },
            ].map((step) => (
              <div key={step.n} className="flex gap-4 p-5 rounded-xl border border-slate-200 bg-white hover:border-emerald-500 hover:shadow-lg transition">
                <div className="w-12 h-12 rounded-full bg-emerald-600 text-white font-bold text-lg flex items-center justify-center flex-shrink-0">{step.n}</div>
                <div>
                  <h3 className="font-bold text-lg mb-1">{step.title}</h3>
                  <p className="text-slate-600 text-sm leading-relaxed">{step.desc}</p>
                </div>
              </div>
            ))}
          </div>

          <div className="mt-10 p-6 rounded-xl bg-amber-50 border border-amber-200">
            <div className="flex items-start gap-3">
              <ShieldCheck className="w-6 h-6 text-amber-600 flex-shrink-0 mt-0.5" />
              <div>
                <h4 className="font-bold text-amber-900 mb-1">Security Reminder</h4>
                <p className="text-sm text-amber-800">Change the default admin password (<code className="bg-amber-100 px-1.5 py-0.5 rounded">admin / admin123</code>) immediately after first login. The system auto-rehashes on first login. Also enable SSL via cPanel (free Let's Encrypt) and uncomment the HTTPS redirect in <code className="bg-amber-100 px-1.5 py-0.5 rounded">.htaccess</code>.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* CTA */}
      <section className="py-16 bg-gradient-to-br from-slate-900 via-emerald-900 to-slate-900 text-white">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 className="text-3xl md:text-4xl font-bold mb-4">Your PHP Package is Ready</h2>
          <p className="text-slate-300 mb-8 text-lg">All files have been generated. Download the project from your Famous workspace, upload to cPanel, import the SQL — and you're live.</p>
          <div className="flex flex-wrap gap-3 justify-center">
            <a
              href="https://wa.me/2348012345678"
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1da851] text-white font-semibold px-6 py-3 rounded-lg transition"
            >
              <MessageCircle className="w-5 h-5" /> Sample WhatsApp Button
            </a>
            <a
              href="tel:+2348012345678"
              className="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur border border-white/30 text-white font-semibold px-6 py-3 rounded-lg transition"
            >
              <Phone className="w-5 h-5" /> Sample Call Button
            </a>
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="bg-slate-900 text-slate-400 py-10 border-t border-slate-800">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <div className="flex items-center justify-center gap-2 mb-3">
            <Building className="w-5 h-5 text-emerald-500" />
            <span className="font-bold text-white">Abuja Property Agency</span>
          </div>
          <p className="text-sm">Custom PHP / MySQL package · Built for Nigerian real estate · cPanel-ready</p>
          <p className="text-xs text-slate-500 mt-3">© {new Date().getFullYear()} — All files generated and saved to <code className="bg-slate-800 px-1.5 py-0.5 rounded">/php-package/</code> in your project</p>
        </div>
      </footer>
    </div>
  );
};

export default AppLayout;
