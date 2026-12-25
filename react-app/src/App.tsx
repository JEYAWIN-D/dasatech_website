import React, { useEffect } from 'react';
import { BrowserRouter, Route, Routes, useLocation } from 'react-router-dom';
import { Navbar } from './components/layout/Navbar';
import { Footer } from './components/layout/Footer';
import { ChatConcierge } from './components/ui/ChatConcierge';
import { HomePage } from './pages/HomePage';
import { AboutPage } from './pages/AboutPage';
import { ServicesPage } from './pages/ServicesPage';
import { ServiceDetailPage } from './pages/ServiceDetailPage';
import { ProductsPage } from './pages/ProductsPage';
import { ProductDetailPage } from './pages/ProductDetailPage';
import { BlogPage } from './pages/BlogPage';
import { ContactPage } from './pages/ContactPage';
import { LegalPage } from './pages/LegalPage';

const ROUTE_META: Record<string, { title: string; desc: string }> = {
  '/': {
    title: 'DASA TECH — Custom ERP, Software, IoT, Smart Home & Digital Marketing',
    desc: 'DASA TECH Software Solutions in Erode, Tamil Nadu builds custom ERP platforms, websites, mobile apps, industrial IoT, smart home automation, and digital marketing.',
  },
  '/about': {
    title: 'About DASA TECH — Software Engineering, Mission, Vision & Team',
    desc: 'Meet DASA TECH Software Solutions in Erode, Tamil Nadu: Founder & CEO Jeyawin D, Engineering Family, Mission, Vision, and enterprise clients.',
  },
  '/services': {
    title: 'Enterprise Software Services, Custom ERP, AI & IoT | DASA TECH',
    desc: 'Explore Build, Automate, and Grow engineering services by DASA TECH in Erode, Tamil Nadu.',
  },
  '/products': {
    title: 'Enterprise Software Products, Expenses & ERP Suites | DASA TECH',
    desc: 'Discover Expenses, Pharmacy ERP, School ERP, Warehouse WMS, SnapFlow Studio AI, and Commerce Engine by DASA TECH.',
  },
  '/blog': {
    title: 'Engineering & Architecture Journal | DASA TECH Blog',
    desc: 'Read DASA TECH engineering articles on ERP in South India, AI computer vision, and offline-first sync.',
  },
  '/contact': {
    title: 'Contact DASA TECH — Schedule Software & ERP Consultation',
    desc: 'Connect with DASA TECH in Erode, Tamil Nadu on +91 76399 30148 or Signal dasatech.99.',
  },
};

const RouteMetaSync: React.FC = () => {
  const { pathname } = useLocation();
  useEffect(() => {
    window.scrollTo(0, 0);
    const meta = ROUTE_META[pathname] || ROUTE_META['/'];
    document.title = meta.title;
    const descEl = document.querySelector('meta[name="description"]');
    if (descEl) descEl.setAttribute('content', meta.desc);
    const canonEl = document.querySelector('link[rel="canonical"]');
    if (canonEl) canonEl.setAttribute('href', `https://dasatech.in${pathname === '/' ? '/' : pathname}`);
  }, [pathname]);
  return null;
};

export function App() {
  return (
    <BrowserRouter>
      <RouteMetaSync />
      <Navbar />
      <main>
        <Routes>
          <Route path="/" element={<HomePage />} />
          <Route path="/about" element={<AboutPage />} />
          <Route path="/services" element={<ServicesPage />} />
          <Route path="/services/:id" element={<ServiceDetailPage />} />
          <Route path="/software-development" element={<ServiceDetailPage forcedSlug="software-development" />} />
          <Route path="/custom-software-development" element={<ServiceDetailPage forcedSlug="software-development" />} />
          <Route path="/erp-development" element={<ServiceDetailPage forcedSlug="custom-erp" />} />
          <Route path="/textile-erp" element={<ServiceDetailPage forcedSlug="custom-erp" />} />
          <Route path="/digital-marketing" element={<ServiceDetailPage forcedSlug="digital-marketing" />} />
          <Route path="/home-automation" element={<ServiceDetailPage forcedSlug="home-automation" />} />
          <Route path="/industrial-automation" element={<ServiceDetailPage forcedSlug="iot-solutions" />} />
          <Route path="/ai-development" element={<ServiceDetailPage forcedSlug="ai-solutions" />} />
          <Route path="/ecommerce" element={<ServiceDetailPage forcedSlug="ecommerce-development" />} />
          <Route path="/products" element={<ProductsPage />} />
          <Route path="/products/:id" element={<ProductDetailPage />} />
          <Route path="/blog" element={<BlogPage />} />
          <Route path="/blog/:slug" element={<BlogPage />} />
          <Route path="/contact" element={<ContactPage />} />
          <Route path="/privacy" element={<LegalPage title="Privacy Policy" summary="DASA TECH Software Solutions collects enquiry form details solely to respond to your project request and never sells or shares customer contact data." />} />
          <Route path="/terms" element={<LegalPage title="Terms and Conditions" summary="All software, automation, and digital marketing deliverables are governed by the approved written quotation and project agreement." />} />
          <Route path="/security" element={<LegalPage title="Security Practices" summary="All forms validate inputs server-side, enforce HTTPS, and protect data storage directories." />} />
          <Route path="*" element={<HomePage />} />
        </Routes>
      </main>
      <Footer />
      <ChatConcierge />
    </BrowserRouter>
  );
}

export default App;
