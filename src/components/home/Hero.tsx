import { useRef } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';

export default function Hero() {
  const imageRef = useRef<HTMLDivElement>(null);

  const handleMove = (event: React.PointerEvent<HTMLElement>) => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const node = imageRef.current;
    if (!node) return;
    const rect = event.currentTarget.getBoundingClientRect();
    const x = (event.clientX - rect.left) / rect.width - 0.5;
    const y = (event.clientY - rect.top) / rect.height - 0.5;
    node.style.transform = `translate3d(${x * -14}px, ${y * -10}px, 0) scale(1.04)`;
  };

  const resetMove = () => {
    if (imageRef.current) imageRef.current.style.transform = 'translate3d(0,0,0) scale(1)';
  };

  return (
    <section
      aria-label="New collection campaign"
      onPointerMove={handleMove}
      onPointerLeave={resetMove}
      className="relative overflow-hidden bg-ivory"
    >
      <div className="grid lg:grid-cols-[1.02fr_1fr]">
        <div className="order-2 flex flex-col justify-center px-5 pb-14 pt-10 sm:px-8 lg:order-1 lg:px-14 lg:py-20 xl:px-20">
          <div className="animate-fadeUp" style={{ animationDelay: '80ms' }}>
            <span aria-hidden className="mb-5 block h-px w-14 bg-ink/30" />
            <p className="eyebrow">New Collection</p>
          </div>

          <h1
            className="display-hero mt-5 animate-fadeUp text-[clamp(3.1rem,10.5vw,7.4rem)]"
            style={{ animationDelay: '180ms' }}
          >
            <span className="block text-ink">Summer</span>
            <span className="block text-taupe">Essentials</span>
          </h1>

          <div
            className="mt-7 flex items-center gap-4 animate-fadeUp"
            style={{ animationDelay: '320ms' }}
          >
            <span aria-hidden className="h-px w-10 bg-ink/25" />
            <span className="text-[10px] font-medium uppercase tracking-luxe text-ink/60">
              Drop now live
            </span>
            <span aria-hidden className="h-px w-10 bg-ink/25" />
          </div>

          <p
            className="mt-6 max-w-sm text-[15px] leading-relaxed text-ink/65 animate-fadeUp"
            style={{ animationDelay: '400ms' }}
          >
            Discover a carefully curated collection of modern fashion, timeless essentials and statement
            pieces.
          </p>

          <div
            className="mt-9 flex flex-wrap items-center gap-6 animate-fadeUp"
            style={{ animationDelay: '500ms' }}
          >
            <Link to="/shop" className="btn-dark group">
              Shop now
              <ArrowRight
                size={15}
                className="transition-transform duration-300 group-hover:translate-x-1"
              />
            </Link>
            <Link to="/shop?sort=newest" className="link-arrow">
              New arrivals
              <ArrowRight size={14} />
            </Link>
          </div>
        </div>

        <div className="relative order-1 lg:order-2">
          <div className="relative h-[54vh] min-h-[400px] overflow-hidden bg-mist lg:h-full lg:min-h-[660px]">
            <div ref={imageRef} className="h-full w-full transition-transform duration-500 ease-luxe">
              <img
                src="/images/hero.jpg"
                alt="Two models wearing oversized charcoal and cream hoodies from the summer collection"
                className="h-full w-full animate-slowZoom object-cover object-[50%_30%]"
              />
            </div>

            <div className="absolute right-4 top-5 flex h-[104px] w-[104px] flex-col items-center justify-center rounded-full bg-[#e7ddcd]/95 text-center ring-1 ring-ink/10 backdrop-blur-sm sm:right-6 sm:top-7 sm:h-[132px] sm:w-[132px] lg:right-8 lg:top-9 lg:h-[152px] lg:w-[152px]">
              <span className="text-[8px] uppercase tracking-luxe text-ink/60 sm:text-[9px]">Up to</span>
              <span className="font-display text-[30px] font-black leading-none tracking-tight text-navy sm:text-4xl lg:text-[42px]">
                50%
              </span>
              <span className="text-[8px] uppercase tracking-luxe text-ink/60 sm:text-[9px]">Off</span>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
