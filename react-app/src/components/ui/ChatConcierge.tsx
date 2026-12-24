import { FormEvent, useState } from 'react';
import { Bot, X, Send } from 'lucide-react';
import { Link } from 'react-router-dom';
import { SITE_CONTACT } from '../../data/siteData';

interface ChatMessage {
  sender: 'bot' | 'user';
  text: string;
}

function getApprovedAnswer(q: string): string {
  const lower = q.toLowerCase();
  if (lower.includes('expense') || lower.includes('expence')) {
    return 'DASA EXPENCES (expense.dasatech.in) handles itemized quotations, split payments, milestone billing, and project expense tracking.';
  }
  if (lower.includes('erp') || lower.includes('textile') || lower.includes('school') || lower.includes('pharmacy')) {
    return 'We build custom ERP platforms tailored to Manufacturing, Textile, School, Warehouse, and Pharmacy (pharmacy.dasatech.in) workflows.';
  }
  if (lower.includes('iot') || lower.includes('home') || lower.includes('nexomatic')) {
    return 'We engineer Industrial IoT & SCADA telemetry separately from residential Smart Home Automation (delivered in collaboration with Nexomatic).';
  }
  if (lower.includes('contact') || lower.includes('phone') || lower.includes('call') || lower.includes('price')) {
    return `You can reach our Erode engineering team directly on ${SITE_CONTACT.phoneDisplay} or Signal ${SITE_CONTACT.signalHandle} for custom scope and pricing.`;
  }
  return `I can answer questions from our approved service and product catalog. For specific architecture or quotation details, please call ${SITE_CONTACT.phoneDisplay} or use our Contact form.`;
}

export function ChatConcierge() {
  const [open, setOpen] = useState(false);
  const [input, setInput] = useState('');
  const [messages, setMessages] = useState<ChatMessage[]>([
    {
      sender: 'bot',
      text: 'Welcome to DASA TECH. Ask about our Custom ERP, DASA EXPENCES, IoT Automation, or how to reach our engineering team.',
    },
  ]);

  function handleSend(e: FormEvent) {
    e.preventDefault();
    const trimmed = input.trim();
    if (!trimmed) return;
    setMessages((prev) => [...prev, { sender: 'user', text: trimmed }, { sender: 'bot', text: getApprovedAnswer(trimmed) }]);
    setInput('');
  }

  return (
    <div className="fixed bottom-16 md:bottom-5 right-4 z-40 flex flex-col items-end gap-2">
      {open && (
        <div className="w-[320px] sm:w-[360px] rounded-lg bg-ink text-ivory border border-champagne/35 shadow-2xl overflow-hidden flex flex-col">
          <div className="px-4 py-3 bg-charcoal border-b border-champagne/20 flex items-center justify-between">
            <div className="flex items-center gap-2">
              <Bot className="w-4 h-4 text-champagne" />
              <span className="font-display font-bold text-xs">DASA Assistant</span>
            </div>
            <button type="button" onClick={() => setOpen(false)} aria-label="Close assistant" className="text-lavender hover:text-ivory">
              <X className="w-4 h-4" />
            </button>
          </div>

          <div className="p-3.5 space-y-2.5 max-h-64 overflow-y-auto text-xs">
            {messages.map((m, i) => (
              <div
                key={i}
                className={`p-2.5 rounded-studio ${
                  m.sender === 'bot' ? 'bg-charcoal border border-white/10 text-ivory' : 'bg-plum text-ivory ml-6'
                }`}
              >
                {m.text}
              </div>
            ))}
            <div className="pt-1">
              <Link to="/contact" onClick={() => setOpen(false)} className="font-mono text-[11px] text-champagne hover:underline">
                Need a human engineer? Open Contact Form →
              </Link>
            </div>
          </div>

          <form onSubmit={handleSend} className="p-2.5 border-t border-white/10 flex gap-2">
            <input
              type="text"
              value={input}
              onChange={(e) => setInput(e.target.value)}
              placeholder="Ask about ERP, IoT, Products..."
              className="flex-1 px-3 py-1.5 rounded-studio bg-charcoal border border-white/15 text-xs text-ivory focus:border-champagne focus:outline-none"
            />
            <button type="submit" aria-label="Send message" className="p-2 rounded-studio bg-champagne text-ink">
              <Send className="w-3.5 h-3.5" />
            </button>
          </form>
        </div>
      )}

      <button
        type="button"
        onClick={() => setOpen(!open)}
        aria-label="Toggle DASA Assistant"
        className="w-12 h-12 rounded-full bg-ink border border-champagne/60 text-champagne shadow-xl flex items-center justify-center hover:bg-charcoal transition-colors"
      >
        <Bot className="w-5 h-5" />
      </button>
    </div>
  );
}
