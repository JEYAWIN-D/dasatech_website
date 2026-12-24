import { BrowserRouter, Routes, Route, Link } from 'react-router-dom';
import { GlassNavbar } from './components/layout/GlassNavbar';
import { Footer } from './components/layout/Footer';
import { StickyContactBar } from './components/layout/StickyContactBar';
import { HomePage } from './pages/HomePage';
import { ServicePrototypePage } from './pages/ServicePrototypePage';

function StagePlaceholder({ title }: { title: string }) {
  return (
    <main className="pt-28 pb-24 px-5 max-w-3xl mx-auto space-y-4">
      <span className="font-mono text-xs uppercase tracking-widest text-bronze">STAGE 2 PROTOTYPE SCOPE</span>
      <h1 className="font-display font-bold text-3xl text-ink">{title}</h1>
      <p className="text-ink/80 text-base">
        This route is scheduled for Stages 3–5 of the React migration plan once Stage 2 is reviewed and approved.
      </p>
      <div className="flex flex-wrap gap-3 pt-2">
        <Link to="/" className="px-5 py-2.5 rounded-studio bg-ink text-ivory font-display text-xs font-semibold">
          Back to Homepage Prototype
        </Link>
        <Link to="/services/custom-erp" className="px-5 py-2.5 rounded-studio border border-ink/25 text-ink font-display text-xs font-semibold">
          View Custom ERP Service Prototype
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
            <Route path="/services/custom-erp" element={<ServicePrototypePage />} />
            <Route path="*" element={<StagePlaceholder title="Route Scheduled for Upcoming Migration Stage" />} />
          </Routes>
        </div>
        <Footer />
        <StickyContactBar />
      </div>
    </BrowserRouter>
  );
}

export default App;
