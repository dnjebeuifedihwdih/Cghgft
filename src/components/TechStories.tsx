import React, { useCallback, useEffect, useState } from 'react';
import {
  ArrowLeft,
  ChevronLeft,
  ChevronRight,
  Pause,
  Play,
  X,
} from 'lucide-react';
import { AnimatePresence, motion } from 'motion/react';
import { StoryItem } from '../types';
import { MediaFrame } from './MediaFrame';
import { toPersianDigits } from '../utils/format';

interface TechStoriesProps {
  stories: StoryItem[];
  onNavigate: (path: string) => void;
  title?: string;
  accentVariant?: 'digital' | 'pharmacy';
  compact?: boolean;
}

const STORY_DURATION_MS = 5500;

export function TechStories({
  stories,
  onNavigate,
  title = 'استوری‌های بررسی و لابراتوار',
  accentVariant = 'digital',
  compact = false,
}: TechStoriesProps) {
  const [activeIndex, setActiveIndex] = useState<number | null>(null);
  const [viewedIds, setViewedIds] = useState<Record<string, boolean>>({});
  const [isPaused, setIsPaused] = useState(false);
  const [progress, setProgress] = useState(0);

  const activeStory = activeIndex !== null ? stories[activeIndex] ?? null : null;
  const isPharmacy = accentVariant === 'pharmacy';

  const markViewed = useCallback(
    (idx: number) => {
      const target = stories[idx];
      if (!target) return;
      setViewedIds((prev) => (prev[target.id] ? prev : { ...prev, [target.id]: true }));
    },
    [stories],
  );

  const openStory = (idx: number) => {
    setActiveIndex(idx);
    setProgress(0);
    setIsPaused(false);
    markViewed(idx);
  };

  const closeModal = useCallback(() => {
    setActiveIndex(null);
    setProgress(0);
    setIsPaused(false);
  }, []);

  const goNext = useCallback(() => {
    setActiveIndex((prev) => {
      if (prev === null) return null;
      if (prev >= stories.length - 1) {
        return null;
      }
      const next = prev + 1;
      markViewed(next);
      setProgress(0);
      return next;
    });
  }, [markViewed, stories.length]);

  const goPrev = useCallback(() => {
    setActiveIndex((prev) => {
      if (prev === null) return null;
      const target = prev <= 0 ? 0 : prev - 1;
      markViewed(target);
      setProgress(0);
      return target;
    });
  }, [markViewed]);

  useEffect(() => {
    if (activeIndex === null || isPaused) return;
    const stepMs = 50;
    const increment = (stepMs / STORY_DURATION_MS) * 100;
    const timer = window.setInterval(() => {
      setProgress((prev) => {
        if (prev + increment >= 100) {
          goNext();
          return 0;
        }
        return prev + increment;
      });
    }, stepMs);

    return () => window.clearInterval(timer);
  }, [activeIndex, isPaused, goNext]);

  useEffect(() => {
    if (activeIndex === null) return;
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') closeModal();
      else if (e.key === 'ArrowLeft') goNext();
      else if (e.key === 'ArrowRight') goPrev();
      else if (e.key === ' ') {
        e.preventDefault();
        setIsPaused((p) => !p);
      }
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [activeIndex, closeModal, goNext, goPrev]);

  if (!stories || stories.length === 0) return null;

  return (
    <>
      <section
        aria-label={title}
        className={compact ? '' : 'max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 pt-5 sm:pt-7'}
      >
        <div className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] px-4 sm:px-6 py-4 shadow-[var(--shadow-soft)]">
          <div className="flex items-center justify-between gap-4 mb-3.5">
            <div className="flex items-center gap-2 text-xs font-medium text-[var(--text-secondary)]">
              <span className="font-bold text-[var(--text-primary)]">{title}</span>
              <span aria-hidden="true">·</span>
              <span className="tabular-nums">{toPersianDigits(stories.length)} روایت کوتاه</span>
            </div>
            <button
              type="button"
              onClick={() => openStory(0)}
              className="inline-flex items-center gap-1.5 text-xs font-medium text-[var(--accent-primary)] hover:underline cursor-pointer whitespace-nowrap shrink-0"
            >
              <Play className="w-3.5 h-3.5" />
              <span>پخش از ابتدا</span>
            </button>
          </div>

          <div className="flex items-start gap-4 sm:gap-6 overflow-x-auto pb-1 no-scrollbar">
            {stories.map((story, idx) => {
              const seen = Boolean(viewedIds[story.id]);
              return (
                <button
                  key={story.id}
                  type="button"
                  onClick={() => openStory(idx)}
                  className="group flex flex-col items-center gap-2 shrink-0 w-[82px] sm:w-[92px] cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--accent-primary)] rounded-xl"
                >
                  <div
                    className={`w-[74px] h-[74px] sm:w-[80px] sm:h-[80px] aspect-square shrink-0 rounded-full p-[3px] transition-transform duration-200 group-hover:scale-[1.04] ${
                      seen
                        ? 'bg-[var(--border-hairline)]'
                        : isPharmacy
                          ? 'bg-gradient-to-tr from-[#0f766e] via-[#10b981] to-[#9a6b2f]'
                          : 'bg-gradient-to-tr from-[#0a66ff] via-[#0284c7] to-[#38bdf8]'
                    }`}
                  >
                    <div className="relative w-full h-full aspect-square rounded-full overflow-hidden bg-[var(--bg-subtle)]">
                      <MediaFrame
                        media={story.media}
                        className="absolute inset-0 w-full h-full rounded-full"
                        imgClassName="w-full h-full min-w-full min-h-full max-w-none object-cover object-center group-hover:scale-105"
                      />
                    </div>
                  </div>
                  <span className="text-[11px] sm:text-xs font-medium text-[var(--text-primary)] group-hover:text-[var(--accent-primary)] transition-colors line-clamp-1 text-center w-full">
                    {story.shortLabel}
                  </span>
                </button>
              );
            })}
          </div>
        </div>
      </section>

      {/* Interactive Story Viewer Modal */}
      <AnimatePresence>
        {activeStory && activeIndex !== null && (
          <div
            role="dialog"
            aria-modal="true"
            aria-label={activeStory.title}
            className="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-black/80 backdrop-blur-md"
            onClick={(e) => {
              if (e.target === e.currentTarget) closeModal();
            }}
          >
            <motion.div
              key={activeStory.id}
              initial={{ opacity: 0, scale: 0.96, y: 12 }}
              animate={{ opacity: 1, scale: 1, y: 0 }}
              exit={{ opacity: 0, scale: 0.96, y: 12 }}
              transition={{ duration: 0.2, ease: [0.16, 1, 0.3, 1] }}
              className="relative w-full max-w-[430px] aspect-[9/15] max-h-[88vh] rounded-3xl overflow-hidden border border-white/20 bg-slate-950 shadow-2xl flex flex-col justify-between"
            >
              {/* Background Story Image */}
              <div className="absolute inset-0">
                <MediaFrame
                  media={activeStory.media}
                  priority
                  className="w-full h-full"
                  imgClassName="w-full h-full min-w-full min-h-full max-w-none object-cover object-center"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-black/65" />
              </div>

              {/* Top Segmented Progress Bars + Header Controls */}
              <div className="relative z-20 p-4 space-y-3">
                <div className="flex items-center gap-1.5" dir="rtl">
                  {stories.map((st, idx) => {
                    const widthPct =
                      idx < activeIndex ? 100 : idx === activeIndex ? progress : 0;
                    return (
                      <div
                        key={st.id}
                        className="flex-1 h-1 rounded-full bg-white/25 overflow-hidden"
                      >
                        <div
                          className="h-full bg-white rounded-full transition-[width] duration-75 ease-linear"
                          style={{ width: `${widthPct}%` }}
                        />
                      </div>
                    );
                  })}
                </div>

                <div className="flex items-center justify-between gap-3">
                  <div className="text-right text-white min-w-0">
                    <p className="text-xs font-semibold truncate">{activeStory.shortLabel}</p>
                    <p className="text-[11px] text-white/75 flex items-center gap-1.5">
                      <span>{activeStory.category}</span>
                      <span aria-hidden="true">·</span>
                      <span className="tabular-nums">{activeStory.durationLabel}</span>
                    </p>
                  </div>

                  <div className="flex items-center gap-1.5 shrink-0">
                    <button
                      type="button"
                      onClick={() => setIsPaused((p) => !p)}
                      aria-label={isPaused ? 'ادامه پخش' : 'توقف موقت'}
                      className="w-9 h-9 rounded-full bg-black/40 hover:bg-black/60 text-white border border-white/15 inline-flex items-center justify-center transition-colors cursor-pointer"
                    >
                      {isPaused ? <Play className="w-4 h-4" /> : <Pause className="w-4 h-4" />}
                    </button>
                    <button
                      type="button"
                      onClick={closeModal}
                      aria-label="بستن استوری"
                      className="w-9 h-9 rounded-full bg-black/40 hover:bg-black/60 text-white border border-white/15 inline-flex items-center justify-center transition-colors cursor-pointer"
                    >
                      <X className="w-4 h-4" />
                    </button>
                  </div>
                </div>
              </div>

              {/* Middle Interactive Navigation Zones */}
              <div className="relative z-10 flex-1 flex items-center justify-between px-3">
                <button
                  type="button"
                  onClick={goPrev}
                  disabled={activeIndex <= 0}
                  aria-label="استوری قبلی"
                  className="w-10 h-10 rounded-full bg-black/35 hover:bg-black/60 disabled:opacity-30 text-white border border-white/15 inline-flex items-center justify-center transition-colors cursor-pointer"
                >
                  <ChevronRight className="w-5 h-5" />
                </button>
                <button
                  type="button"
                  onClick={goNext}
                  aria-label="استوری بعدی"
                  className="w-10 h-10 rounded-full bg-black/35 hover:bg-black/60 text-white border border-white/15 inline-flex items-center justify-center transition-colors cursor-pointer"
                >
                  <ChevronLeft className="w-5 h-5" />
                </button>
              </div>

              {/* Bottom Content Overlay + Direct Navigation CTA */}
              <div className="relative z-20 p-5 sm:p-6 space-y-3 text-right">
                <p
                  className={`text-xs font-medium ${
                    isPharmacy ? 'text-emerald-300' : 'text-sky-300'
                  }`}
                >
                  {activeStory.highlightMetric}
                </p>
                <h3 className="text-lg sm:text-xl font-bold text-white leading-snug">
                  {activeStory.title}
                </h3>
                <p className="text-xs sm:text-sm text-white/85 leading-relaxed">
                  {activeStory.caption}
                </p>

                <button
                  type="button"
                  onClick={() => {
                    const target = activeStory.targetPath;
                    closeModal();
                    onNavigate(target);
                  }}
                  className={`mt-2 w-full py-3 px-4 rounded-xl text-white text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors cursor-pointer ${
                    isPharmacy
                      ? 'bg-[#0f766e] hover:bg-[#0d5e58]'
                      : 'bg-[#0a66ff] hover:bg-[#0051d5]'
                  }`}
                >
                  <span>{activeStory.ctaLabel}</span>
                  <ArrowLeft className="w-4 h-4" />
                </button>
              </div>
            </motion.div>
          </div>
        )}
      </AnimatePresence>
    </>
  );
}
