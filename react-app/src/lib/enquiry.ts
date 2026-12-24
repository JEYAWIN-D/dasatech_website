import { z } from 'zod';

export const enquirySchema = z.object({
  name: z.string().trim().min(2, 'Please enter your full name (at least 2 characters).'),
  phone: z
    .string()
    .trim()
    .min(7, 'Please enter a valid phone or WhatsApp number.')
    .regex(/^[+0-9\s()-]{7,20}$/, 'Phone number may only contain digits, +, spaces, or hyphens.'),
  email: z
    .string()
    .trim()
    .email('Please enter a valid email address.')
    .optional()
    .or(z.literal('')),
  company: z.string().trim().optional(),
  industry: z.string().trim().optional(),
  service: z.string().trim().min(2, 'Please select a service or product.'),
  budget: z.string().trim().optional(),
  timeline: z.string().trim().optional(),
  message: z.string().trim().min(10, 'Please describe your requirements (at least 10 characters).'),
  consent: z.literal(true, {
    errorMap: () => ({ message: 'Please confirm privacy consent so we can contact you.' }),
  }),
});

export type EnquiryFormValues = z.infer<typeof enquirySchema>;

export interface EnquiryResponse {
  success: boolean;
  refCode?: string;
  message?: string;
}

export async function submitEnquiry(payload: EnquiryFormValues): Promise<EnquiryResponse> {
  const res = await fetch('/api/contact.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      name: payload.name,
      phone: payload.phone,
      email: payload.email || '',
      company: payload.company || '',
      service: payload.service,
      message: [
        payload.message,
        payload.industry ? `Industry: ${payload.industry}` : '',
        payload.budget ? `Budget: ${payload.budget}` : '',
        payload.timeline ? `Timeline: ${payload.timeline}` : '',
      ]
        .filter(Boolean)
        .join('\n'),
      consent: payload.consent,
    }),
  });
  const data = (await res.json()) as EnquiryResponse;
  if (!res.ok || !data.success) {
    throw new Error(data.message || 'Unable to submit enquiry. Please try again or call +91 76399 30148.');
  }
  return data;
}
