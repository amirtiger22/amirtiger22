import { Link } from 'react-router-dom';
import { ArrowLeft } from 'lucide-react';

export default function NotFound() {
  return (
    <div className="bg-ivory">
      <div className="shell flex min-h-[60vh] flex-col items-center justify-center py-20 text-center">
        <p className="eyebrow">خطای ۴۰۴</p>
        <h1 className="mt-4 font-serif text-[clamp(2.6rem,7vw,5rem)] font-medium leading-none">
          صفحه پیدا نشد.
        </h1>
        <p className="mt-5 max-w-sm text-sm leading-relaxed text-ink/55">
          این صفحه به آرشیو منتقل شده است. بگذارید شما را به جایی برگردانیم که چیزی برای پوشیدن پیدا کنید.
        </p>
        <div className="mt-8 flex flex-wrap items-center justify-center gap-3">
          <Link to="/shop" className="btn-dark">
            دیدن کالکشن
            <ArrowLeft size={15} />
          </Link>
          <Link to="/" className="btn-outline">
            بازگشت به خانه
          </Link>
        </div>
      </div>
    </div>
  );
}
