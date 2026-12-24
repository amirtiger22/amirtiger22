import { Link } from 'react-router-dom';
import { ArrowLeft } from 'lucide-react';
import { toPersianDigits } from '../../lib/format';

export default function BrandStory() {
  return (
    <section className="bg-ivory py-20 lg:py-32" aria-labelledby="story-heading">
      <div className="shell grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
        <div className="reveal relative">
          <div className="overflow-hidden bg-mist">
            <img
              src="/images/story-main.jpg"
              alt="زنی با پالتوی استخوانی دوخته‌شده، در فضایی مینیمال با دیوارهای بتنی"
              loading="lazy"
              className="aspect-[4/5] w-full object-cover"
            />
          </div>
          <div className="absolute -bottom-8 -end-4 hidden w-[42%] overflow-hidden border-[10px] border-ivory bg-mist sm:block lg:-end-10">
            <img
              src="/images/story-detail.jpg"
              alt="نمای نزدیک از دوخت پالتوی پشمی و یک دکمهٔ شاخی"
              loading="lazy"
              className="aspect-square w-full object-cover"
            />
          </div>
        </div>

        <div className="reveal">
          <p className="eyebrow">داستان ما</p>
          <h2 id="story-heading" className="serif-title mt-4 max-w-md">
            مد، چیزی فراتر از پوشیدن است.
          </h2>
          <p className="mt-6 max-w-md text-[15px] leading-[1.75] text-ink/65">
            در استایلیست معتقدیم استایل شخصی بازتاب فردیت است. ما پوشاک، کفش و اکسسوری مدرن را با
            دقت گزینش می‌کنیم تا به شما کمک کنیم با اعتمادبه‌نفس خودتان را بیان کنید.
          </p>

          <dl className="mt-10 grid max-w-md grid-cols-3 gap-4 border-t border-line pt-6">
            {[
              ['2014', 'سال بنیان‌گذاری'],
              ['40+', 'کشور'],
              ['100%', 'الیاف قابل ردیابی'],
            ].map(([value, label]) => (
              <div key={label}>
                <dt className="font-display text-xl font-bold tracking-tight">
                  {toPersianDigits(value)}
                </dt>
                <dd className="mt-1 text-[10px] uppercase tracking-wide2 text-ink/45">{label}</dd>
              </div>
            ))}
          </dl>

          <Link to="/info/our-story" className="group mt-9 inline-flex items-center gap-3 border-b border-ink/20 pb-1.5 text-[11px] font-medium uppercase tracking-wide2 transition-colors hover:border-gold hover:text-taupe">
            داستان ما را کشف کنید
            <ArrowLeft size={14} className="transition-transform duration-300 group-hover:-translate-x-1" />
          </Link>
        </div>
      </div>
    </section>
  );
}
