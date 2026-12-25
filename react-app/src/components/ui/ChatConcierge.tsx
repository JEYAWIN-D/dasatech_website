import React, { useState } from 'react';
import { Bot, Send, X } from 'lucide-react';
import { CONTACT } from '../../data/siteContent';

interface Msg {
  from: 'bot' | 'user';
  text: string;
}

function answerQuery(q: string): string {
  const s = q.toLowerCase();
  if (s.includes('erp') || s.includes('pharmacy') || s.includes('school') || s.includes('textile')) {
    return 'We build custom ERP platforms for manufacturing, textile, school, pharmacy, and warehouse operations with zero per-seat fees. Call or WhatsApp +91 76399 30148 to scope yours.';
  }
  if (s.includes('expense') || s.includes('finops')) {
    return 'Expenses (https://expense.dasatech.in) tracks project costs, approvals, and budgets in real time.';
  }
  if (s.includes('home') || s.includes('nexomatic')) {
    return 'Residential smart home automation is delivered with Nexomatic, starting with a free site visit. Call +91 76399 30148 to book.';
  }
  if (s.includes('marketing') || s.includes('seo') || s.includes('reel') || s.includes('price')) {
    return 'Digital marketing plans start from ₹18,000 + GST a month (ad spend and on-location shoot travel are separate).';
  }
  return `You can reach founder Jeyawin D directly by phone or WhatsApp at ${CONTACT.phoneDisplay}, or on Signal at ${CONTACT.signal}.`;
}

export const ChatConcierge: React.FC = () => {
  const [open, setOpen] = useState(false);
  const [input, setInput] = useState('');
  const [messages, setMessages] = useState<Msg[]>([
    { from: 'bot', text: 'Ask about custom ERP, Expenses, factory IoT, smart home with Nexomatic, or digital marketing.' },
  ]);

  const send = (e: React.FormEvent) => {
    e.preventDefault();
    const trimmed = input.trim();
    if (!trimmed) return;
    setMessages((prev) => [...prev, { from: 'user', text: trimmed }, { from: 'bot', text: answerQuery(trimmed) }]);
    setInput('');
  };

  return (
    <div className="fixed bottom-20 md:bottom-6 right-5 z-50">
      {open ? (
        <div className="w-80 rounded-2xl bg-[#16101C] border border-[#F3EEE6]/15 shadow-2xl overflow-hidden text-sm">
          <div className="px-4 py-3 bg-[#7A1F2B] text-[#F3EEE6] flex items-center justify-between">
            <span className="font-semibold">DASA Assistant</span>
            <button type="button" onClick={() => setOpen(false)} aria-label="Close assistant">
              <X className="w-4 h-4" />
            </button>
          </div>
          <div className="p-4 space-y-3 max-h-72 overflow-y-auto">
            {messages.map((m, idx) => (
              <div
                key={idx}
                className={`p-3 rounded-xl leading-relaxed ${
                  m.from === 'bot' ? 'bg-[#0E0A12] text-[#F3EEE6]/90' : 'bg-[#E8701A] text-[#0E0A12] ml-6'
                }`}
              >
                {m.text}
              </div>
            ))}
          </div>
          <form onSubmit={send} className="p-3 border-t border-[#F3EEE6]/10 flex gap-2">
            <input
              value={input}
              onChange={(e) => setInput(e.target.value)}
              placeholder="Ask a question..."
              className="flex-1 bg-[#0E0A12] border border-[#F3EEE6]/15 rounded-lg px-3 py-2 text-xs text-[#F3EEE6]"
            />
            <button type="submit" aria-label="Send message" className="px-3 py-2 rounded-lg bg-[#E8701A] text-[#0E0A12]">
              <Send className="w-4 h-4" />
            </button>
          </form>
        </div>
      ) : (
        <button
          type="button"
          onClick={() => setOpen(true)}
          aria-label="Open DASA Assistant"
          className="w-12 h-12 rounded-full bg-[#E8701A] text-[#0E0A12] shadow-lg flex items-center justify-center hover:bg-[#D9A441] transition-colors"
        >
          <Bot className="w-5 h-5" />
        </button>
      )}
    </div>
  );
};
