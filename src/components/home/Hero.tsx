import { useRef } from 'react';
import { Link } from 'react-router-dom';
import { ArrowLeft } from 'lucide-react';

export default function Hero() {
  const imageRef = useRef<HTMLImageElement>(null);

  const handleMove = (event: React.PointerEvent<HTMLElement>) => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const node = imageRef.current;
    if (!node) return;
    const rect = event.currentTarget.getBoundingClientRect();
    const x = (event.clientX - rect.left) / rect.width - 0.5;
    const y = (event.clientY - rect.top) / rect.height - 0.5;
    node.style.transform = `translate3d(${x * 14}px, ${y * 10}px, 0) scale(1.05)`;
  };

  const resetMove = () => {
    if (imageRef.current) imageRef.current.style.transform = 'translate3d(0,0,0) scale(1)';
  };

  return (
    <section
      aria-label="کمپین کالکشن جدید"
      onPointerMove={handleMove}
      onPointerLeave={resetMove}
      className="relative isolate overflow-hidden bg-espresso"
    >
      <div className="relative h-[72vh] min-h-[460px] w-full sm:h-[78vh] lg:h-[86vh] lg:min-h-[600px]">
        <img
          ref={imageRef}
          src="/images/hero.jpg"
          alt="دو مدل با پوشاک کرم و زغالی از کالکشن جدید استایلیست"
          className="absolute inset-0 h-full w-full animate-slowZoom object-cover object-[50%_35%] transition-transform duration-700 ease-luxe"
        />

        {/* dark scrim, strongest behind the Persian copy on the start side */}
        <div className="absolute inset-0 bg-gradient-to-l from-espresso via-espresso/70 to-espresso/15" />
        <div className="absolute inset-0 bg-gradient-to-t from-espresso/85 via-transparent to-espresso/25" />

        <div className="relative z-10 flex h-full items-center">
          <div className="shell">
            <div className="max-w-2xl text-cream">
              <p
                className="animate-fadeUp text-[11px] font-medium tracking-luxe text-cream/70 sm:text-[12px]"
                style={{ animationDelay: '80ms' }}
              >
                کالکشن جدید — پاییز و زمستان
              </p>

              <h1
                className="display-hero mt-5 animate-fadeUp text-[clamp(2.6rem,6.6vw,5.4rem)]"
                style={{ animationDelay: '180ms' }}
              >
                <span className="block">تایم‌لس،</span>
                <span className="block text-cream/85">به رنگ طبیعت</span>
              </h1>

              <p
                className="mt-6 max-w-md animate-fadeUp text-[14px] leading-[2] text-cream/75 sm:text-[15px]"
                style={{ animationDelay: '300ms' }}
              >
                پایه‌های ضروری برای کمدی مدرن. پارچه‌های پریمیوم، برش‌های دقیق و طراحی‌هایی که سال‌ها
                می‌مانند.
              </p>

              <div
                className="mt-9 flex flex-wrap items-center gap-4 animate-fadeUp"
                style={{ animationDelay: '420ms' }}
              >
                <Link
                  to="/shop"
                  className="btn group bg-cream text-espresso hover:bg-brass"
                >
                  خرید کنید
                  <ArrowLeft
                    size={16}
                    className="transition-transform duration-300 group-hover:-translate-x-1"
                  />
                </Link>
                <Link
                  to="/collections"
                  className="btn border border-cream/40 text-cream hover:border-cream hover:bg-cream/10"
                >
                  کالکشن‌ها
                </Link>
              </div>
            </div>
          </div>
        </div>

        <span
          aria-hidden
          className="absolute bottom-8 left-6 z-10 hidden text-[10px] tracking-luxe text-cream/45 lg:block vertical-caption"
        >
          اسکرول کنید
        </span>
      </div>
    </section>
  );
}
