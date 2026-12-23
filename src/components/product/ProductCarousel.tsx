import { useRef, useState } from 'react';
import { ArrowLeft, ArrowRight } from 'lucide-react';
import type { Product } from '../../data/products';
import ProductCard from './ProductCard';

type Props = {
  products: Product[];
  label?: string;
};

export default function ProductCarousel({ products, label = 'Products' }: Props) {
  const scroller = useRef<HTMLDivElement>(null);
  const drag = useRef({ active: false, startX: 0, scrollLeft: 0, moved: false });
  const [dragging, setDragging] = useState(false);

  const scrollByPage = (direction: 1 | -1) => {
    const element = scroller.current;
    if (!element) return;
    element.scrollBy({ left: direction * Math.round(element.clientWidth * 0.85), behavior: 'smooth' });
  };

  const onPointerDown = (event: React.PointerEvent) => {
    if (event.pointerType !== 'mouse') return;
    const element = scroller.current;
    if (!element) return;
    drag.current = { active: true, startX: event.clientX, scrollLeft: element.scrollLeft, moved: false };
    setDragging(true);
  };

  const onPointerMove = (event: React.PointerEvent) => {
    const element = scroller.current;
    if (!element || !drag.current.active) return;
    const delta = event.clientX - drag.current.startX;
    if (Math.abs(delta) > 6) drag.current.moved = true;
    element.scrollLeft = drag.current.scrollLeft - delta;
  };

  const endDrag = () => {
    drag.current.active = false;
    setDragging(false);
  };

  return (
    <div className="relative">
      <div className="mb-5 flex items-center justify-end gap-2">
        <button
          type="button"
          onClick={() => scrollByPage(-1)}
          aria-label="Previous products"
          className="flex h-10 w-10 items-center justify-center border border-ink/15 text-ink transition-colors hover:border-ink hover:bg-ink hover:text-ivory"
        >
          <ArrowLeft size={16} strokeWidth={1.5} />
        </button>
        <button
          type="button"
          onClick={() => scrollByPage(1)}
          aria-label="Next products"
          className="flex h-10 w-10 items-center justify-center border border-ink/15 text-ink transition-colors hover:border-ink hover:bg-ink hover:text-ivory"
        >
          <ArrowRight size={16} strokeWidth={1.5} />
        </button>
      </div>

      <div
        ref={scroller}
        role="region"
        aria-label={`${label} carousel`}
        tabIndex={0}
        onPointerDown={onPointerDown}
        onPointerMove={onPointerMove}
        onPointerUp={endDrag}
        onPointerLeave={endDrag}
        onKeyDown={(event) => {
          if (event.key === 'ArrowRight') {
            event.preventDefault();
            scrollByPage(1);
          }
          if (event.key === 'ArrowLeft') {
            event.preventDefault();
            scrollByPage(-1);
          }
        }}
        onClickCapture={(event) => {
          if (drag.current.moved) {
            event.preventDefault();
            event.stopPropagation();
            drag.current.moved = false;
          }
        }}
        className={`no-scrollbar -mx-5 flex snap-x snap-mandatory gap-4 overflow-x-auto px-5 pb-1 sm:mx-0 sm:gap-5 sm:px-0 lg:gap-6 ${
          dragging ? 'cursor-grabbing select-none' : 'cursor-grab'
        }`}
      >
        {products.map((product) => (
          <div
            key={product.id}
            className="w-[74%] shrink-0 snap-start sm:w-[46%] md:w-[32%] lg:w-[calc((100%-4.5rem)/4)]"
          >
            <ProductCard product={product} />
          </div>
        ))}
      </div>
    </div>
  );
}
