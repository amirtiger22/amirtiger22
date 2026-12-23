import { useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';
import NotFound from './NotFound';

type Section = { heading: string; body: string };

const CONTENT: Record<string, { title: string; eyebrow: string; intro: string; sections: Section[] }> = {
  'our-story': {
    title: 'Our story',
    eyebrow: 'About Stylist',
    intro:
      'Stylist began in 2014 with a single rail in a Copenhagen studio and a stubborn idea: that a wardrobe should be built slowly, from pieces worth repairing.',
    sections: [
      {
        heading: 'Fewer, better pieces',
        body: 'We design two collections a year, not twelve. Each style is sampled three times before it goes into production, and anything that does not earn its place in a real wardrobe does not make it to the site.',
      },
      {
        heading: 'Natural fibres, traceable mills',
        body: 'Wool from Biella, cashmere from a single mill in Scotland, silk from Como, leather from vegetable-tanned hides in Tuscany. We publish the mill behind every fabric and visit each one at least once a year.',
      },
      {
        heading: 'Made to be repaired',
        body: 'Every piece of outerwear and leather goods comes with a lifetime repair promise. Send it back and our atelier will re-stitch, re-line or re-sole it — because the most sustainable garment is the one you already own.',
      },
    ],
  },
  contact: {
    title: 'Contact us',
    eyebrow: 'Client care',
    intro:
      'Our client care team answers within one working day. For sizing advice, repairs or an order question, write to us — a person reads every message.',
    sections: [
      { heading: 'Studio', body: 'Refshalevej 163A, 1432 Copenhagen K, Denmark' },
      { heading: 'Email', body: 'care@stylist.example — Monday to Friday, 9:00–17:00 CET' },
      { heading: 'Telephone', body: '+45 32 96 00 00 — Monday to Friday, 10:00–16:00 CET' },
    ],
  },
  shipping: {
    title: 'Shipping',
    eyebrow: 'Delivery',
    intro: 'Orders are dispatched from Copenhagen within 24 hours, Monday to Friday.',
    sections: [
      {
        heading: 'Rates',
        body: 'Complimentary standard shipping on all orders over $75. Below that, standard delivery is $8. Express delivery is $18 and arrives in 1–2 working days.',
      },
      {
        heading: 'Where we ship',
        body: 'We ship to 40 countries across Europe, North America, Asia and Australia. Duties and taxes are calculated at checkout for EU, UK and US destinations.',
      },
      {
        heading: 'Tracking',
        body: 'You will receive a tracking link as soon as your parcel leaves the studio. Parcels are carbon-offset and packed in recycled, plastic-free materials.',
      },
    ],
  },
  returns: {
    title: 'Returns',
    eyebrow: '30-day returns',
    intro: 'If a piece is not right, send it back within 30 days — unworn, with tags attached.',
    sections: [
      {
        heading: 'How to return',
        body: 'Open your order in the account area and choose “Return items”, or write to care@stylist.example with your order number. We will email a prepaid label for EU, UK and US addresses.',
      },
      {
        heading: 'Refunds',
        body: 'Refunds are issued to the original payment method within five working days of the parcel arriving at our warehouse. Original shipping is refunded on faulty items only.',
      },
      {
        heading: 'Exchanges',
        body: 'Exchanges for a different size are free. Place a new order and return the original — we will refund it as soon as it is scanned by the carrier.',
      },
    ],
  },
  'size-guide': {
    title: 'Size guide',
    eyebrow: 'Fit',
    intro:
      'Our clothing is cut with a relaxed, modern line. If you are between sizes and prefer a closer fit, take the smaller size.',
    sections: [
      {
        heading: 'Womenswear',
        body: 'XS — UK 6 / EU 34 · S — UK 8 / EU 36 · M — UK 10 / EU 38 · L — UK 12 / EU 40 · XL — UK 14 / EU 42',
      },
      {
        heading: 'Menswear',
        body: 'XS — chest 86cm · S — chest 92cm · M — chest 98cm · L — chest 104cm · XL — chest 110cm',
      },
      {
        heading: 'Footwear',
        body: 'Our shoes run true to size in EU sizing. If you are a half size, take the size up for boots and the size down for loafers.',
      },
    ],
  },
  faqs: {
    title: 'FAQs',
    eyebrow: 'Help',
    intro: 'The questions our client care team answers most often.',
    sections: [
      {
        heading: 'When will my order arrive?',
        body: 'Standard delivery takes 2–4 working days in Europe and 3–6 working days elsewhere. Express orders placed before 14:00 CET ship the same day.',
      },
      {
        heading: 'Do you restock sold-out pieces?',
        body: 'Core styles are restocked twice a year. Seasonal colours and sale pieces are produced once and not repeated.',
      },
      {
        heading: 'Can I change my order after placing it?',
        body: 'Write to us within one hour of ordering and we will adjust the size, colour or address before dispatch.',
      },
      {
        heading: 'How do I care for knitwear?',
        body: 'Hand wash cold with a pH-neutral detergent, press water out in a towel and dry flat. Never hang knitwear — it will stretch at the shoulder.',
      },
    ],
  },
  privacy: {
    title: 'Privacy policy',
    eyebrow: 'Legal',
    intro:
      'This demo storefront does not send personal data to a server. Cart, wishlist and demo orders are stored in your browser only.',
    sections: [
      {
        heading: 'What we collect',
        body: 'Nothing beyond what you type into the forms on this demo: cart contents, saved pieces and demo order details are written to your browser’s local storage so the experience survives a refresh.',
      },
      {
        heading: 'Cookies',
        body: 'No advertising or analytics cookies are set by this demo. Your browser’s local storage is used for cart and wishlist state.',
      },
      {
        heading: 'Your rights',
        body: 'You can clear all demo data at any time by clearing this site’s storage in your browser settings.',
      },
    ],
  },
  terms: {
    title: 'Terms & conditions',
    eyebrow: 'Legal',
    intro: 'The short version: this is a demonstration storefront, not a live shop.',
    sections: [
      {
        heading: 'Demonstration only',
        body: 'STYLIST is a design demonstration. No payment is processed, no order is fulfilled and no goods are shipped. Checkout is simulated end to end.',
      },
      {
        heading: 'Product information',
        body: 'Names, prices, fabrics and measurements are illustrative. Any resemblance to a real product catalogue is intentional in style, not in commerce.',
      },
      {
        heading: 'Liability',
        body: 'The demo is provided as-is for evaluation and design review purposes.',
      },
    ],
  },
};

export default function InfoPage() {
  const { slug = '' } = useParams();
  const content = CONTENT[slug];
  const [message, setMessage] = useState('');
  const [sent, setSent] = useState(false);

  if (!content) return <NotFound />;

  return (
    <div className="bg-ivory">
      <div className="shell grid gap-12 py-12 lg:grid-cols-[1fr_2fr] lg:gap-20 lg:py-20">
        <div>
          <p className="eyebrow">{content.eyebrow}</p>
          <h1 className="mt-3 font-serif text-[clamp(2rem,4vw,3rem)] font-medium leading-none">
            {content.title}
          </h1>
          <p className="mt-4 max-w-sm text-sm leading-relaxed text-ink/55">{content.intro}</p>

          <nav aria-label="Help pages" className="mt-8 space-y-2 border-t border-line pt-5">
            {Object.entries(CONTENT).map(([key, item]) => (
              <Link
                key={key}
                to={`/info/${key}`}
                className={`block text-[11px] uppercase tracking-wide2 transition-colors ${
                  key === slug ? 'text-ink' : 'text-ink/40 hover:text-ink'
                }`}
              >
                {item.title}
              </Link>
            ))}
          </nav>
        </div>

        <div>
          <div className="space-y-8 border-t border-line pt-8">
            {content.sections.map((section) => (
              <section key={section.heading}>
                <h2 className="text-[11px] font-semibold uppercase tracking-luxe">{section.heading}</h2>
                <p className="mt-2.5 max-w-xl text-[14px] leading-[1.75] text-ink/60">{section.body}</p>
              </section>
            ))}
          </div>

          {slug === 'contact' && (
            <form
              className="mt-10 border border-line p-6"
              onSubmit={(event) => {
                event.preventDefault();
                setSent(true);
                setMessage('');
              }}
            >
              <h2 className="text-[11px] font-semibold uppercase tracking-luxe">Send a message</h2>
              <label className="mt-4 block">
                <span className="mb-2 block text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">
                  Message
                </span>
                <textarea
                  value={message}
                  onChange={(event) => {
                    setMessage(event.target.value);
                    setSent(false);
                  }}
                  rows={4}
                  required
                  className="w-full border border-line bg-ivory px-3 py-2 text-sm outline-none focus:border-ink"
                  placeholder="How can we help?"
                />
              </label>
              <button type="submit" className="btn-dark mt-4">
                Send message
                <ArrowRight size={15} />
              </button>
              {sent && (
                <p className="mt-3 text-[11px] text-ink/55">
                  Thanks — in a live shop this would reach the studio. The demo does not send email.
                </p>
              )}
            </form>
          )}

          <Link to="/shop" className="link-arrow mt-10 inline-flex">
            Continue shopping
            <ArrowRight size={14} />
          </Link>
        </div>
      </div>
    </div>
  );
}
