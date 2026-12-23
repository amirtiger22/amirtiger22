import { Check } from 'lucide-react';
import { useStore } from '../../store/StoreProvider';

export default function Toast() {
  const { toast } = useStore();

  return (
    <div
      aria-live="polite"
      className={`pointer-events-none fixed bottom-5 left-1/2 z-[90] w-[calc(100%-2rem)] max-w-sm -translate-x-1/2 transition-all duration-500 ease-luxe sm:bottom-8 sm:left-8 sm:translate-x-0 ${
        toast ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'
      }`}
    >
      {toast && (
        <div className="pointer-events-auto flex items-center gap-3 bg-navy px-4 py-3 text-ivory shadow-xl">
          {toast.image ? (
            <img src={toast.image} alt="" className="h-12 w-10 bg-navy2 object-cover" />
          ) : (
            <span className="flex h-8 w-8 items-center justify-center bg-gold text-navy">
              <Check size={16} />
            </span>
          )}
          <div className="min-w-0">
            <p className="text-[11px] font-semibold uppercase tracking-wide2">{toast.title}</p>
            {toast.message && <p className="truncate text-[11px] text-ivory/60">{toast.message}</p>}
          </div>
        </div>
      )}
    </div>
  );
}
