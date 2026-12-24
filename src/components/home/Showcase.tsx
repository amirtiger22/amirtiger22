import { useEffect, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { toPersianDigits } from '../../lib/format';

const ANNOTATIONS = [
  { label: 'چرم تمام‌دانه', detail: 'دباغی گیاهی در توسکانی' },
  { label: 'لبه‌های دوخته‌شده با دست', detail: 'دوخت زینی، به دست یک هنرمند' },
  { label: 'یراق طلایی مات', detail: 'برنج توپر، نه رویِ آبکاری‌شده' },
  { label: 'آستر جیر', detail: 'یک جیب صاف، بدون شلوغی' },
];

const FLOATS = [
  { src: '/images/float-sneaker.png', className: 'start-[2%] top-[12%] w-[22%] lg:w-[26%]', depth: 90, tilt: -8 },
  { src: '/images/float-sunglasses.png', className: 'end-[0%] top-[34%] w-[26%] lg:w-[30%]', depth: 140, tilt: 6 },
  { src: '/images/float-watch.png', className: 'start-[8%] bottom-[8%] w-[18%] lg:w-[20%]', depth: 200, tilt: -5 },
];

export default function Showcase() {
  const sectionRef = useRef<HTMLDivElement>(null);
  const objectRef = useRef<HTMLDivElement>(null);
  const barRef = useRef<HTMLDivElement>(null);
  const floatRefs = useRef<Array<HTMLDivElement | null>>([]);
  const [active, setActive] = useState(0);

  useEffect(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    let frame = 0;
    const update = () => {
      frame = 0;
      const section = sectionRef.current;
      if (!section) return;
      const rect = section.getBoundingClientRect();
      const total = section.offsetHeight - window.innerHeight;
      const progress = Math.min(1, Math.max(0, -rect.top / Math.max(1, total)));

      if (objectRef.current) {
        const rotate = -18 + progress * 36;
        const lift = 4 - progress * 8;
        const scale = 0.92 + progress * 0.12;
        objectRef.current.style.transform = `perspective(1400px) rotateY(${rotate}deg) rotateX(${lift}deg) scale(${scale})`;
      }

      floatRefs.current.forEach((node, index) => {
        if (!node) return;
        const depth = FLOATS[index].depth;
        node.style.transform = `translate3d(0, ${(progress - 0.5) * -depth}px, 0) rotate(${
          FLOATS[index].tilt
        }deg)`;
      });

      if (barRef.current) barRef.current.style.width = `${progress * 100}%`;
      setActive(Math.min(ANNOTATIONS.length - 1, Math.floor(progress * ANNOTATIONS.length)));
    };

    const onScroll = () => {
      if (!frame) frame = window.requestAnimationFrame(update);
    };

    update();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    return () => {
      window.removeEventListener('scroll', onScroll);
      window.removeEventListener('resize', onScroll);
      if (frame) window.cancelAnimationFrame(frame);
    };
  }, []);

  return (
    <section ref={sectionRef} aria-label="ویترین آتلیه" className="relative bg-navy text-ivory">
      <div className="relative h-[210vh]">
        <div className="sticky top-0 flex h-screen items-center overflow-hidden">
          <div
            aria-hidden
            className="pointer-events-none absolute inset-0 opacity-[0.07]"
            style={{
              backgroundImage:
                'radial-gradient(circle at 70% 40%, #c9a227 0, transparent 45%), radial-gradient(circle at 20% 80%, #e94560 0, transparent 40%)',
            }}
          />

          <div className="shell relative grid w-full items-center gap-10 py-16 lg:grid-cols-[0.95fr_1.05fr] lg:gap-16">
            <div>
              <p className="text-[10px] font-medium uppercase tracking-luxe text-gold">آتلیه</p>
              <h2 className="mt-4 font-serif text-[clamp(2.2rem,4.6vw,3.9rem)] font-medium leading-[1.03]">
                ساخته‌شده تا
                <span className="block italic text-ivory/70">در دست بچرخد.</span>
              </h2>
              <p className="mt-6 max-w-sm text-sm leading-relaxed text-ivory/60">
                اسکرول کنید و «کیف دسته‌دار ساختارمند» را از هر زاویه ببینید — بافت چرم، دوخت و
                یراق‌هایی که آن را از آنِ ما می‌کند.
              </p>

              <ul className="mt-10 space-y-1">
                {ANNOTATIONS.map((item, index) => {
                  const isActive = index === active;
                  return (
                    <li
                      key={item.label}
                      className={`flex items-center gap-4 border-t border-ivory/10 py-3 transition-opacity duration-500 ${
                        isActive ? 'opacity-100' : 'opacity-35'
                      }`}
                    >
                      <span className="w-6 text-[10px] tabular-nums text-gold">
                        {toPersianDigits(String(index + 1).padStart(2, '0'))}
                      </span>
                      <span className="flex-1">
                        <span className="block text-[11px] font-semibold uppercase tracking-wide2">
                          {item.label}
                        </span>
                        <span className="mt-0.5 block text-[11px] text-ivory/45">{item.detail}</span>
                      </span>
                      <span
                        aria-hidden
                        className={`h-px transition-all duration-500 ${
                          isActive ? 'w-8 bg-gold' : 'w-0 bg-transparent'
                        }`}
                      />
                    </li>
                  );
                })}
              </ul>

              <div className="mt-8 h-px w-full max-w-sm bg-ivory/15">
                <div ref={barRef} className="h-px w-0 bg-gold transition-[width] duration-150" />
              </div>
            </div>

            <div className="relative mx-auto flex aspect-square w-full max-w-[560px] items-center justify-center">
              <div
                aria-hidden
                className="absolute inset-[6%] rounded-full bg-gradient-to-br from-[#f6f1e7] via-[#e9e0d1] to-[#cfc3b0] opacity-90"
              />
              <div
                aria-hidden
                className="absolute inset-[6%] rounded-full ring-1 ring-inset ring-navy/10"
              />

              {FLOATS.map((float, index) => (
                <div
                  key={float.src}
                  ref={(node) => {
                    floatRefs.current[index] = node;
                  }}
                  className={`pointer-events-none absolute ${float.className} drop-shadow-[0_24px_36px_rgba(0,0,0,0.45)] transition-transform duration-200`}
                >
                  <img src={float.src} alt="" aria-hidden className="h-auto w-full" loading="lazy" />
                </div>
              ))}

              <div
                ref={objectRef}
                className="relative z-10 w-[62%] transition-transform duration-200 will-change-transform"
              >
                <img
                  src="/images/showcase.jpg"
                  alt="کیف چرمی خاکی‌رنگ ساختارمند، عکاسی‌شده روی پایهٔ سنگی"
                  loading="lazy"
                  className="h-auto w-full drop-shadow-[0_30px_50px_rgba(0,0,0,0.35)]"
                />
              </div>

              <span className="absolute bottom-2 end-2 text-[9px] uppercase tracking-luxe text-navy/40">
                نمای {toPersianDigits(360)}°
              </span>
            </div>
          </div>

          <Link
            to="/product/structured-top-handle-bag"
            className="absolute inset-x-0 bottom-8 mx-auto hidden w-max text-[10px] uppercase tracking-luxe text-ivory/60 transition-colors hover:text-gold lg:block"
          >
            خرید این قطعه
          </Link>
        </div>
      </div>
    </section>
  );
}
