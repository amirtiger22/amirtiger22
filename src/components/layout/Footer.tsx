import { Link } from 'react-router-dom';
import { ArrowLeft, Instagram, Youtube } from 'lucide-react';
import { FOOTER_COLUMNS, SOCIAL_LINKS } from '../../data/site';
import { toPersianDigits } from '../../lib/format';

export default function Footer() {
  return (
    <footer className="bg-navy text-ivory">
      <div className="shell py-14 lg:py-20">
        <div className="grid gap-12 lg:grid-cols-[1.4fr_2fr]">
          <div className="max-w-sm">
            <div className="flex items-center gap-2">
              <span aria-hidden className="block h-2 w-2 bg-gold" />
              <span className="font-display text-[19px] font-black uppercase leading-none tracking-[0.34em]">
                Stylist
              </span>
            </div>
            <p className="mt-6 text-sm leading-relaxed text-ivory/60">
              خانهٔ مدی مدرن که بر طراحیِ سنجیده، پارچه‌های طبیعی و قطعه‌هایی بنا شده که برای سال‌ها
              پوشیده می‌شوند — نه فقط برای یک فصل.
            </p>

            <div className="mt-8 flex items-center gap-5">
              {SOCIAL_LINKS.map((social) => (
                <a
                  key={social.label}
                  href={social.href}
                  target="_blank"
                  rel="noreferrer noopener"
                  className="text-[10px] tracking-wide2 text-ivory/70 transition-colors hover:text-gold"
                >
                  {social.label}
                </a>
              ))}
              <a
                href="https://instagram.com"
                target="_blank"
                rel="noreferrer noopener"
                aria-label="اینستاگرام"
                className="text-ivory/50 transition-colors hover:text-gold"
              >
                <Instagram size={16} strokeWidth={1.5} />
              </a>
              <a
                href="https://youtube.com"
                target="_blank"
                rel="noreferrer noopener"
                aria-label="یوتیوب"
                className="text-ivory/50 transition-colors hover:text-gold"
              >
                <Youtube size={16} strokeWidth={1.5} />
              </a>
            </div>
          </div>

          <div className="grid grid-cols-2 gap-8 sm:grid-cols-3">
            {FOOTER_COLUMNS.map((column) => (
              <div key={column.title}>
                <h3 className="text-[10px] font-semibold tracking-luxe text-ivory/45">
                  {column.title}
                </h3>
                <ul className="mt-4 space-y-2.5">
                  {column.links.map((link) => (
                    <li key={link.label}>
                      <Link
                        to={link.to}
                        className="text-[13px] text-ivory/75 transition-colors hover:text-gold"
                      >
                        {link.label}
                      </Link>
                    </li>
                  ))}
                </ul>
              </div>
            ))}
          </div>
        </div>

        <div className="mt-14 flex flex-col gap-6 border-t border-ivory/10 pt-8 sm:flex-row sm:items-center sm:justify-between">
          <Link to="/#newsletter" className="group inline-flex items-center gap-3 text-[11px] tracking-wide2 text-ivory/75 transition-colors hover:text-gold">
            عضویت در خبرنامه
            <ArrowLeft size={14} className="transition-transform duration-300 group-hover:-translate-x-1" />
          </Link>
          <div className="flex items-center gap-2" aria-label="روش‌های پرداخت پذیرفته‌شده">
            {['VISA', 'MC', 'AMEX', 'PAY'].map((method) => (
              <span
                key={method}
                className="border border-ivory/20 px-2 py-1 text-[9px] font-semibold uppercase tracking-wide2 text-ivory/60"
              >
                {method}
              </span>
            ))}
          </div>
        </div>

        <div className="mt-8 flex flex-col gap-2 text-[10px] tracking-wide2 text-ivory/35 sm:flex-row sm:justify-between">
          <p>© {toPersianDigits(new Date().getFullYear())} استایلیست. تمامی حقوق محفوظ است.</p>
          <p>طراحی در کپنهاگ · ارسال به سراسر جهان</p>
        </div>
      </div>
    </footer>
  );
}
