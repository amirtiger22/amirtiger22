import { useEffect, useRef } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';

export default function Campaign() {
  const imageRef = useRef<HTMLDivElement>(null);
  const sectionRef = useRef<HTMLElement>(null);

  useEffect(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    let frame = 0;
    const update = () => {
      frame = 0;
      const section = sectionRef.current;
      const image = imageRef.current;
      if (!section || !image) return;
      const rect = section.getBoundingClientRect();
      const offset = (rect.top + rect.height / 2 - window.innerHeight / 2) / window.innerHeight;
      image.style.transform = `translate3d(0, ${Math.max(-70, Math.min(70, offset * -60))}px, 0) scale(1.12)`;
    };
    const onScroll = () => {
      if (!frame) frame = window.requestAnimationFrame(update);
    };
    update();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => {
      window.removeEventListener('scroll', onScroll);
      if (frame) window.cancelAnimationFrame(frame);
    };
  }, []);

  return (
    <section
      ref={sectionRef}
      aria-labelledby="campaign-heading"
      className="relative flex min-h-[520px] items-center overflow-hidden bg-navy py-24 lg:min-h-[620px]"
    >
      <div ref={imageRef} className="absolute inset-0 will-change-transform">
        <img
          src="/images/campaign.jpg"
          alt="A woman in a charcoal wool coat walking across sand dunes at golden hour"
          loading="lazy"
          className="h-full w-full object-cover object-center"
        />
      </div>
      <div aria-hidden className="absolute inset-0 bg-gradient-to-r from-navy/85 via-navy/45 to-navy/10" />
      <div aria-hidden className="absolute inset-0 bg-gradient-to-t from-navy/50 to-transparent" />

      <div className="shell relative">
        <div className="max-w-xl">
          <p className="text-[10px] font-medium uppercase tracking-luxe text-gold">The Campaign</p>
          <h2
            id="campaign-heading"
            className="mt-4 font-serif text-[clamp(2.2rem,5vw,4.1rem)] font-medium uppercase leading-[0.98] tracking-[-0.01em] text-ivory"
          >
            The art of
            <span className="block italic">everyday style</span>
          </h2>
          <p className="mt-6 max-w-sm text-sm leading-relaxed text-ivory/70">
            Discover timeless pieces designed to become part of your everyday wardrobe.
          </p>
          <Link to="/shop" className="btn-light group mt-9">
            Shop the collection
            <ArrowRight size={15} className="transition-transform duration-300 group-hover:translate-x-1" />
          </Link>
        </div>
      </div>
    </section>
  );
}
