import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';

export default function BrandStory() {
  return (
    <section className="bg-ivory py-20 lg:py-32" aria-labelledby="story-heading">
      <div className="shell grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
        <div className="reveal relative">
          <div className="overflow-hidden bg-mist">
            <img
              src="/images/story-main.jpg"
              alt="A woman in a tailored ivory coat standing in a minimal concrete interior"
              loading="lazy"
              className="aspect-[4/5] w-full object-cover"
            />
          </div>
          <div className="absolute -bottom-8 -right-4 hidden w-[42%] overflow-hidden border-[10px] border-ivory bg-mist sm:block lg:-right-10">
            <img
              src="/images/story-detail.jpg"
              alt="Close-up of wool coat stitching and a horn button"
              loading="lazy"
              className="aspect-square w-full object-cover"
            />
          </div>
        </div>

        <div className="reveal">
          <p className="eyebrow">Our Story</p>
          <h2 id="story-heading" className="serif-title mt-4 max-w-md">
            Fashion is more than what you wear.
          </h2>
          <p className="mt-6 max-w-md text-[15px] leading-[1.75] text-ink/65">
            At Stylist, we believe personal style is a reflection of individuality. We carefully curate
            modern clothing, footwear and accessories to help you express yourself with confidence.
          </p>

          <dl className="mt-10 grid max-w-md grid-cols-3 gap-4 border-t border-line pt-6">
            {[
              ['2014', 'Founded'],
              ['40+', 'Countries'],
              ['100%', 'Traceable fibres'],
            ].map(([value, label]) => (
              <div key={label}>
                <dt className="font-display text-xl font-bold tracking-tight">{value}</dt>
                <dd className="mt-1 text-[10px] uppercase tracking-wide2 text-ink/45">{label}</dd>
              </div>
            ))}
          </dl>

          <Link to="/info/our-story" className="group mt-9 inline-flex items-center gap-3 border-b border-ink/20 pb-1.5 text-[11px] font-medium uppercase tracking-wide2 transition-colors hover:border-gold hover:text-taupe">
            Discover our story
            <ArrowRight size={14} className="transition-transform duration-300 group-hover:translate-x-1" />
          </Link>
        </div>
      </div>
    </section>
  );
}
