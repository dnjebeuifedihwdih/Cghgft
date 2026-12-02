import React from 'react';
import { Award, HeartHandshake, ShieldCheck, Sparkles } from 'lucide-react';
import { AnimatedCounter } from '../components/AnimatedCounter';
import { MediaFrame } from '../components/MediaFrame';
import { useSalon } from '../context/SalonContext';
import { toPersianDigits } from '../utils/format';

const PILLAR_ICONS = [ShieldCheck, Award, Sparkles, HeartHandshake];

export function AboutPage() {
  const { openBooking, navigate, activeDataset, demoMode } = useSalon();

  return (
    <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-20">
      {/* Intro Split */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
        <div className="lg:col-span-6 space-y-6">
          <p className="text-xs font-medium text-[var(--accent-gold)]">
            {activeDataset.aboutPage.kicker}
          </p>
          <h1 className="text-3xl sm:text-4xl font-bold text-[var(--text-primary)] leading-snug text-balance">
            {activeDataset.aboutPage.title}
          </h1>
          <p className="text-base leading-[1.9] text-[var(--text-secondary)]">
            {activeDataset.aboutPage.p1}
          </p>
          <p className="text-base leading-[1.9] text-[var(--text-secondary)]">
            {activeDataset.aboutPage.p2}
          </p>
          <div className="flex flex-wrap gap-3 pt-2">
            <button
              type="button"
              onClick={() => openBooking()}
              className="px-6 py-3 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-sm font-medium transition-colors cursor-pointer"
            >
              {activeDataset.aboutPage.ctaPrimary}
            </button>
            <button
              type="button"
              onClick={() => navigate(demoMode === 'digital' ? '/products' : '/services')}
              className="px-6 py-3 rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-surface)] hover:bg-[var(--bg-subtle)] text-sm font-medium transition-colors cursor-pointer"
            >
              {activeDataset.aboutPage.ctaSecondary}
            </button>
          </div>
        </div>

        <div className="lg:col-span-6">
          <div className="aspect-[16/10] rounded-2xl overflow-hidden border border-[var(--border-hairline)]">
            <MediaFrame
              priority
              media={activeDataset.hero.media}
              className="w-full h-full"
            />
          </div>
        </div>
      </div>

      {/* Metrics Strip */}
      <div className="grid grid-cols-2 lg:grid-cols-4 border border-[var(--border-hairline)] rounded-2xl bg-[var(--bg-surface)] divide-y sm:divide-y-0 sm:divide-x sm:divide-x-reverse divide-[var(--border-hairline)]">
        {activeDataset.metrics.map((m) => (
          <div key={m.label} className="p-6">
            <p className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)]">
              <AnimatedCounter target={m.value} suffix={m.suffix} />
            </p>
            <p className="text-xs sm:text-sm text-[var(--text-secondary)] mt-1.5">{m.label}</p>
          </div>
        ))}
      </div>

      {/* Pillars */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        {activeDataset.aboutPage.pillars.map((item, idx) => {
          const Icon = PILLAR_ICONS[idx % PILLAR_ICONS.length];
          return (
            <div
              key={item.title}
              className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] space-y-3"
            >
              <Icon className="w-5 h-5 text-[var(--accent-gold)]" />
              <h2 className="text-base font-bold text-[var(--text-primary)]">{item.title}</h2>
              <p className="text-xs sm:text-sm leading-relaxed text-[var(--text-secondary)]">
                {item.text}
              </p>
            </div>
          );
        })}
      </div>

      {/* Team Section */}
      <section className="space-y-8">
        <div className="max-w-2xl space-y-2">
          <p className="text-xs font-medium text-[var(--accent-gold)]">
            {activeDataset.aboutPage.teamKicker}
          </p>
          <h2 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)]">
            {activeDataset.aboutPage.teamTitle}
          </h2>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          {activeDataset.team.map((member) => (
            <div
              key={member.id}
              className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] flex flex-col sm:flex-row gap-5 items-start"
            >
              {member.image ? (
                <MediaFrame
                  media={{ src: member.image, alt: member.name }}
                  className="w-24 h-28 rounded-xl shrink-0 border border-[var(--border-hairline)]"
                />
              ) : (
                <div className="w-24 h-28 rounded-xl shrink-0 border border-[var(--border-hairline)] bg-[var(--bg-subtle)] flex items-center justify-center font-display text-2xl text-[var(--accent-gold)]">
                  {member.name.slice(0, 1)}
                </div>
              )}

              <div className="space-y-2">
                <div className="flex flex-wrap items-center gap-2">
                  <h3 className="text-lg font-bold text-[var(--text-primary)]">
                    {member.name}
                  </h3>
                  <span className="text-xs text-[var(--accent-gold)] tabular-nums">
                    · {toPersianDigits(member.experienceYears)} سال سابقه
                  </span>
                </div>
                <p className="text-xs font-medium text-[var(--accent-primary)]">{member.role}</p>
                <p className="text-xs text-[var(--text-muted)]">تخصص: {member.specialty}</p>
                <p className="text-xs sm:text-sm leading-relaxed text-[var(--text-secondary)]">
                  {member.bio}
                </p>
              </div>
            </div>
          ))}
        </div>
      </section>
    </div>
  );
}
