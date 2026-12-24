import { BrowserRouter, Routes, Route } from 'react-router-dom';
import { GlassNavbar } from './components/layout/GlassNavbar';
import { Footer } from './components/layout/Footer';
import { StickyContactBar } from './components/layout/StickyContactBar';
import { ChatConcierge } from './components/ui/ChatConcierge';
import { HomePage } from './pages/HomePage';
import { AboutPage } from './pages/AboutPage';
import { ServicesPage } from './pages/ServicesPage';
import { ServiceDetailPage } from './pages/ServiceDetailPage';
import { ProductsPage } from './pages/ProductsPage';
import { ProductDetailPage } from './pages/ProductDetailPage';
import { ProjectsPage } from './pages/ProjectsPage';
import { IndustryDetailPage } from './pages/IndustryDetailPage';
import { BlogPage } from './pages/BlogPage';
import { BlogArticlePage } from './pages/BlogArticlePage';
import { SecurityPage } from './pages/SecurityPage';
import { CareersPage } from './pages/CareersPage';
import { LegalPage } from './pages/LegalPage';
import { ContactPage } from './pages/ContactPage';

export function App() {
  return (
    <BrowserRouter>
      <div className="min-h-screen flex flex-col bg-ivory text-ink">
        <GlassNavbar />
        <div className="flex-1">
          <Routes>
            <Route path="/" element={<HomePage />} />
            <Route path="/about" element={<AboutPage />} />
            <Route path="/team" element={<AboutPage />} />
            <Route path="/services" element={<ServicesPage />} />
            <Route path="/services/:slug" element={<ServiceDetailPage />} />
            <Route path="/software-development" element={<ServiceDetailPage forcedSlug="software-development" />} />
            <Route path="/erp-development" element={<ServiceDetailPage forcedSlug="custom-erp" />} />
            <Route path="/textile-erp" element={<ServiceDetailPage forcedSlug="custom-erp" />} />
            <Route path="/industrial-automation" element={<ServiceDetailPage forcedSlug="industrial-automation" />} />
            <Route path="/home-automation" element={<ServiceDetailPage forcedSlug="home-automation" />} />
            <Route path="/digital-marketing" element={<ServiceDetailPage forcedSlug="digital-marketing" />} />
            <Route path="/ai-development" element={<ServiceDetailPage forcedSlug="ai-solutions" />} />
            <Route path="/rnd" element={<ServiceDetailPage forcedSlug="ai-solutions" />} />
            <Route path="/ecommerce" element={<ServiceDetailPage forcedSlug="ecommerce-development" />} />

            <Route path="/products" element={<ProductsPage />} />
            <Route path="/products/:slug" element={<ProductDetailPage />} />
            <Route path="/industries/:slug" element={<IndustryDetailPage />} />
            <Route path="/projects" element={<ProjectsPage />} />
            <Route path="/projects/:slug" element={<ProjectsPage />} />
            <Route path="/blog" element={<BlogPage />} />
            <Route path="/blog/:slug" element={<BlogArticlePage />} />
            <Route path="/security" element={<SecurityPage />} />
            <Route path="/careers" element={<CareersPage />} />
            <Route path="/privacy" element={<LegalPage mode="privacy" />} />
            <Route path="/terms" element={<LegalPage mode="terms" />} />
            <Route path="/contact" element={<ContactPage />} />
            <Route path="*" element={<HomePage />} />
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
