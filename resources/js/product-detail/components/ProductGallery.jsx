import { useRef, useState } from 'react';
import { resolveAsset } from '../utils';

export default function ProductGallery({
    images = [],
    activeIndex = 0,
    onSelect,
    productName,
    assetUrl = '',
}) {
    const touchStartX = useRef(null);
    const [dragOffset, setDragOffset] = useState(0);
    const [isDragging, setIsDragging] = useState(false);

    const safeIndex = Math.min(Math.max(activeIndex, 0), Math.max(images.length - 1, 0));
    const activeImage = images[safeIndex];
    const hasMultiple = images.length > 1;

    if (!activeImage) {
        return null;
    }

    const goPrev = () => onSelect((safeIndex - 1 + images.length) % images.length);
    const goNext = () => onSelect((safeIndex + 1) % images.length);

    const handleTouchStart = (e) => {
        if (!hasMultiple) {
            return;
        }
        touchStartX.current = e.changedTouches[0]?.clientX ?? null;
        setIsDragging(true);
    };

    const handleTouchMove = (e) => {
        if (!isDragging || touchStartX.current === null) {
            return;
        }
        const currentX = e.changedTouches[0]?.clientX ?? touchStartX.current;
        setDragOffset(currentX - touchStartX.current);
    };

    const handleTouchEnd = () => {
        if (!isDragging) {
            return;
        }
        if (Math.abs(dragOffset) > 40) {
            if (dragOffset < 0) {
                goNext();
            } else {
                goPrev();
            }
        }
        touchStartX.current = null;
        setIsDragging(false);
        setDragOffset(0);
    };

    return (
        <section aria-label={`Photo gallery for ${productName}`}>
            <div
                className="relative select-none overflow-hidden rounded-[2rem] border border-line bg-peach shadow-sm touch-pan-y"
                onTouchStart={handleTouchStart}
                onTouchMove={handleTouchMove}
                onTouchEnd={handleTouchEnd}
                onTouchCancel={handleTouchEnd}
            >
                <div
                    className={`flex ${isDragging ? '' : 'transition-transform duration-300 ease-out'}`}
                    style={{ transform: `translateX(calc(-${safeIndex * 100}% + ${dragOffset}px))` }}
                >
                    {images.map((image, index) => (
                        <img
                            key={image.src}
                            src={resolveAsset(assetUrl, image.src)}
                            alt={image.alt}
                            className="aspect-square w-full shrink-0 object-cover"
                            loading={index === 0 ? 'eager' : 'lazy'}
                            draggable={false}
                        />
                    ))}
                </div>

                {hasMultiple && (
                    <>
                        <button
                            type="button"
                            onClick={goPrev}
                            aria-label="Previous photo"
                            className="absolute left-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-ink shadow-md backdrop-blur transition hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C86A4B] sm:left-4 sm:h-10 sm:w-10"
                        >
                            <svg className="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            onClick={goNext}
                            aria-label="Next photo"
                            className="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-ink shadow-md backdrop-blur transition hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C86A4B] sm:right-4 sm:h-10 sm:w-10"
                        >
                            <svg className="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                    </>
                )}

                <span className="absolute bottom-5 right-5 rounded-full bg-ink/70 px-3 py-1 text-[11px] font-medium text-white backdrop-blur">
                    {String(safeIndex + 1).padStart(2, '0')} / {String(images.length).padStart(2, '0')}
                </span>
            </div>

            {/* Thumbnail selector */}
            <div className="mt-4 grid grid-cols-3 gap-3" role="group" aria-label="Select product photo">
                {images.map((image, index) => {
                    const isActive = index === safeIndex;

                    return (
                        <button
                            key={image.src}
                            type="button"
                            onClick={() => onSelect(index)}
                            aria-label={`Show photo: ${image.label}`}
                            aria-pressed={isActive}
                            className={`group relative aspect-square overflow-hidden rounded-2xl border-2 bg-white transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C86A4B]/50 focus-visible:ring-offset-2 ${
                                isActive
                                    ? 'border-[#C86A4B] ring-2 ring-[#C86A4B]/20 ring-offset-2 ring-offset-cream'
                                    : 'border-line hover:border-brand-300'
                            }`}
                        >
                            <img
                                src={resolveAsset(assetUrl, image.src)}
                                alt=""
                                className="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                loading="lazy"
                            />
                        </button>
                    );
                })}
            </div>
        </section>
    );
}
