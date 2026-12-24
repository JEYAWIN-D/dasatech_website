import { BrowserRouter, Routes, Route, Link } from 'react-router-dom';
import { GlassNavbar } from './components/layout/GlassNavbar';
import { Footer } from './components/layout/Footer';
import { StickyContactBar } from './components/layout/StickyContactBar';
import { ChatConcierge } from './components/ui/ChatConcierge';
import { HomePage } from './pages/HomePage';
import { AboutPage } from './pages/AboutPage';
import { ServicesPage } from './pages/ServicesPage';
import { ProductsPage } from './pages/ProductsPage';
import { ContactPage } from './pages/ContactPage';
import { ServicePrototypePage } from './pages/ServicePrototypePage';

function StagePlaceholder({ title }: { title: string }) {
  return (
    <main className="pt-28 pb-24 px-5 max-w-3xl mx-auto space-y-4">
      <span className="font-mono text-xs uppercase tracking-widest text-bronze">STAGE 4–5 MIGRATION SCOPE</span>
      <h1 className="font-display font-bold text-3xl text-ink">{title}</h1>
      <p className="text-ink/80 text-base">
        This detail route is scheduled for Stages 4–5 (Deep Detail &amp; Trust/Growth Pages) once Stage 3 is approved.
      </p>
      <div className="flex flex-wrap gap-3 pt-2">
        <Link to="/" className="px-5 py-2.5 rounded-studio bg-ink text-ivory font-display text-xs font-semibold">
          Back to Home
        </Link>
        <Link to="/services" className="px-5 py-2.5 rounded-studio border border-ink/25 text-ink font-display text-xs font-semibold">
          Services Directory
        </Link>
        <Link to="/products" className="px-5 py-2.5 rounded-studio border border-ink/25 text-ink font-display text-xs font-semibold">
          Products Catalog
        </Link>
      </div>
    </main>
  );
}

export function App() {
  return (
    <BrowserRouter>
      <div className="min-h-screen flex flex-col bg-ivory text-ink">
        <GlassNavbar />
        <div className="flex-1">
          <Routes>
            <Route path="/" element={<HomePage />} />
            <Route path="/about" element={<AboutPage />} />
            <Route path="/services" element={<ServicesPage />} />
            <Route path="/services/custom-erp" element={<ServicePrototypePage />} />
            <Route path="/products" element={<ProductsPage />} />
            <Route path="/contact" element={<ContactPage />} />
            <Route path="*" element={<StagePlaceholder title="Detail Page Scheduled for Stages 4–5" />} />
          </Routes>
        </div>
        <Footer />
        <StickyContactBar />
        <ChatConcierge />
      </div>
    </BrowserRouter>
  );
}

export default App;
