import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';

export default function NotFound() {
  return (
    <div className="bg-ivory">
      <div className="shell flex min-h-[60vh] flex-col items-center justify-center py-20 text-center">
        <p className="eyebrow">Error 404</p>
        <h1 className="mt-4 font-serif text-[clamp(2.6rem,7vw,5rem)] font-medium leading-none">
          Off the rail.
        </h1>
        <p className="mt-5 max-w-sm text-sm leading-relaxed text-ink/55">
          This page has moved on to the archive. Let’s get you back to something you can wear.
        </p>
        <div className="mt-8 flex flex-wrap items-center justify-center gap-3">
          <Link to="/shop" className="btn-dark">
            Shop the collection
            <ArrowRight size={15} />
          </Link>
          <Link to="/" className="btn-outline">
            Back home
          </Link>
        </div>
      </div>
    </div>
  );
}
