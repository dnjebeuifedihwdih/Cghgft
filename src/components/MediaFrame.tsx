import React, { useState } from 'react';
import { Sparkles } from 'lucide-react';
import { useSalon } from '../context/SalonContext';
import { EditorialArtVariant, MediaAsset } from '../types';

interface MediaFrameProps {
  media: MediaAsset;
  className?: string;
  imgClassName?: string;
  priority?: boolean;
}

export function EditorialIllustration({
  variant,
  alt,
}: {
  variant: EditorialArtVariant;
  alt: string;
}) {
  const { demoMode } = useSalon();
  const labelMap: Record<EditorialArtVariant, { kicker: string; motif: string }> = {
    chignon: { kicker: 'آتلیه شینیون و فرم‌دهی', motif: 'معماری خطوط رها و ابریشم' },
    keratin: { kicker: 'آزمایشگاه احیای سرد', motif: 'بازسازی پیوندهای کراتین و پروتئین' },
    nails: { kicker: 'استودیو ناخن و مژه', motif: 'ظرافت مینیمال و استریلیزاسیون کامل' },
    hairMask: { kicker: 'فرمولاسیون تغذیه ساقه', motif: 'پروتئین ابریشم و شی‌باتر ارگانیک' },
    roseMist: { kicker: 'تقطیر دوگانه رز دمشقی', motif: 'آبرسانی آنی با هیالورونیک مولکولی' },
    eyeElixir: { kicker: 'کمپلکس پپتیدی دور چشم', motif: 'سرامیک خنک‌کننده و کافئین خالص' },
    silkSet: { kicker: 'نساجی ابریشم ۲۲ موم', motif: 'محافظت شبانه از پوست و کوتیکول مو' },
    shampoo: { kicker: 'پاکسازی ملایم فاقد سولفات', motif: 'تثبیت پیگمنت بالیاژ و پی‌اچ متعادل' },
    journalSkincare: { kicker: 'پرونده تخصصی پوست', motif: 'تقویم علمی مراقبت پیش از مراسم' },
    journalHair: { kicker: 'تحلیل ساختاری تار مو', motif: 'مقایسه بالینی کراتین و پروتئین' },
    journalBridal: { kicker: 'فلسفه میکاپ معاصر', motif: 'هماهنگی نور، پوست و اصالت چهره' },
    workstation: { kicker: 'معماری سخت‌افزار آرکا', motif: 'ورک‌استیشن و ناوگان سازمانی' },
    calibration: { kicker: 'لابراتوار تست و کولینگ', motif: 'کالیبراسیون رنگ و پایداری حرارتی' },
    warranty: { kicker: 'پوشش طلایی آرکا کر', motif: 'رجیستری قانونی و تضمین اصالت' },
    audioRig: { kicker: 'آکوستیک استودیو آرکا', motif: 'مانیتورینگ صدای مرجع بدون نویز' },
    rxCompound: { kicker: 'آزمایشگاه ترکیبی و زنجیره سرد', motif: 'کنترل دمای ۲ تا ۸ درجه و اصالت TTAC' },
    vitaminComplex: { kicker: 'داروخانه آنلاین و مکمل بالینی', motif: 'فرآورده‌های تغذیه‌ای زیست‌دسترس' },
    sunCare: { kicker: 'درموکازمتیک تخصصی پوست', motif: 'ترمیم سد دفاعی سرامید و محافظت UV' },
    medicalDevice: { kicker: 'تجهیزات پزشکی خانگی کالیبره', motif: 'فشارسنج بازویی و سنجش دقیق سلامت' },
    journalPharmacy: { kicker: 'کلینیک تله‌فارماسی آرکا', motif: 'پایش تداخلات دارویی با دکتر داروساز' },
    journalVitamins: { kicker: 'دانشنامه مکمل‌درمانی', motif: 'زمان‌بندی بهینه جذب ریزمغذی‌ها' },
  };

  const info = labelMap[variant] ?? { kicker: 'آرکا', motif: alt };
  const isDigital =
    demoMode === 'digital' ||
    variant === 'workstation' ||
    variant === 'calibration' ||
    variant === 'warranty' ||
    variant === 'audioRig';

  return (
    <div
      role="img"
      aria-label={alt}
      className="relative w-full h-full overflow-hidden bg-[var(--bg-subtle)] flex flex-col justify-between p-6 select-none"
    >
      <svg
        viewBox="0 0 400 300"
        className="absolute inset-0 w-full h-full pointer-events-none opacity-80"
        preserveAspectRatio="xMidYMid slice"
        aria-hidden="true"
      >
        <defs>
          <radialGradient id={`glow-${variant}`} cx="75%" cy="25%" r="70%">
            <stop offset="0%" stopColor="var(--accent-gold)" stopOpacity="0.18" />
            <stop offset="100%" stopColor="var(--bg-subtle)" stopOpacity="0" />
          </radialGradient>
        </defs>
        <rect width="400" height="300" fill={`url(#glow-${variant})`} />

        {isDigital ? (
          <g stroke="var(--accent-primary)" strokeWidth="1.25" fill="none">
            <rect x="120" y="75" width="160" height="110" rx="14" strokeOpacity="0.45" />
            <rect x="135" y="90" width="130" height="80" rx="8" stroke="var(--accent-gold)" strokeOpacity="0.65" />
            <line x1="170" y1="185" x2="230" y2="185" strokeWidth="2" />
            <circle cx="200" cy="130" r="22" strokeOpacity="0.55" />
            <path d="M 188 130 L 198 140 L 214 122" stroke="var(--accent-gold)" />
          </g>
        ) : (
          <>
            <path
              d="M 135 280 L 135 125 A 65 65 0 0 1 265 125 L 265 280"
              fill="none"
              stroke="var(--accent-gold)"
              strokeWidth="1.25"
              strokeOpacity="0.45"
            />
            <path
              d="M 148 280 L 148 130 A 52 52 0 0 1 252 130 L 252 280"
              fill="none"
              stroke="var(--border-hairline)"
              strokeWidth="1"
            />

            {(variant === 'hairMask' || variant === 'roseMist' || variant === 'eyeElixir' || variant === 'shampoo' || variant === 'vitaminComplex' || variant === 'sunCare') && (
              <g stroke="var(--accent-primary)" strokeWidth="1.35" fill="none" strokeLinecap="round">
                <rect x="176" y="128" width="48" height="92" rx="10" />
                <rect x="188" y="102" width="24" height="26" rx="4" />
                <line x1="176" y1="162" x2="224" y2="162" strokeOpacity="0.45" />
                <circle cx="200" cy="186" r="10" stroke="var(--accent-gold)" />
              </g>
            )}

            {(variant === 'chignon' || variant === 'keratin' || variant === 'journalHair' || variant === 'rxCompound') && (
              <g stroke="var(--accent-primary)" strokeWidth="1.35" fill="none" strokeLinecap="round">
                <path d="M 170 235 C 165 175, 225 160, 195 100" />
                <path d="M 195 235 C 190 175, 245 155, 215 95" stroke="var(--accent-gold)" />
                <path d="M 220 235 C 215 180, 260 165, 235 108" strokeOpacity="0.6" />
              </g>
            )}

            {(variant === 'nails' || variant === 'silkSet' || variant === 'journalSkincare' || variant === 'journalBridal' || variant === 'medicalDevice' || variant === 'journalPharmacy' || variant === 'journalVitamins') && (
              <g stroke="var(--accent-primary)" strokeWidth="1.35" fill="none" strokeLinecap="round">
                <circle cx="200" cy="155" r="38" stroke="var(--accent-gold)" strokeOpacity="0.7" />
                <path d="M 200 112 C 216 135, 216 175, 200 198 C 184 175, 184 135, 200 112 Z" />
                <path d="M 162 155 C 185 142, 215 142, 238 155" strokeOpacity="0.5" />
              </g>
            )}
          </>
        )}
      </svg>

      <div className="relative z-10 flex items-center justify-between text-xs text-[var(--text-muted)]">
        <span>
          {demoMode === 'pharmacy'
            ? 'داروخانه کلینیکی آرکا'
            : isDigital
              ? 'آرکا دیجیتال'
              : 'آتلیه زیبایی آرکا'}
        </span>
        <span className="font-display text-sm text-[var(--accent-gold)]">
          {demoMode === 'pharmacy' ? 'ARKA RX' : isDigital ? 'ARKA TECH' : 'ARKA'}
        </span>
      </div>

      <div className="relative z-10 mt-auto pt-8">
        <p className="text-xs text-[var(--accent-primary)] font-medium mb-1">{info.kicker}</p>
        <p className="text-sm font-medium text-[var(--text-primary)]">{info.motif}</p>
      </div>
    </div>
  );
}

export function MediaFrame({
  media,
  className = '',
  imgClassName = '',
  priority = false,
}: MediaFrameProps) {
  const [hasError, setHasError] = useState(false);

  if (!media.src || hasError) {
    if (media.artVariant) {
      return (
        <div className={`overflow-hidden ${className}`}>
          <EditorialIllustration variant={media.artVariant} alt={media.alt} />
        </div>
      );
    }

    return (
      <div
        className={`relative overflow-hidden bg-[var(--bg-subtle)] flex flex-col items-center justify-center p-6 text-center ${className}`}
      >
        <Sparkles className="w-7 h-7 text-[var(--accent-gold)] mb-3" strokeWidth={1.5} />
        <p className="text-xs text-[var(--text-secondary)] max-w-[22ch] leading-relaxed">
          {media.alt}
        </p>
      </div>
    );
  }

  return (
    <div className={`relative w-full h-full overflow-hidden bg-[var(--bg-subtle)] ${className}`}>
      <img
        src={media.src}
        alt={media.alt}
        referrerPolicy="no-referrer"
        loading={priority ? 'eager' : 'lazy'}
        decoding={priority ? 'sync' : 'async'}
        onError={() => setHasError(true)}
        className={`block w-full h-full min-w-full min-h-full max-w-none object-cover object-center transition-transform duration-500 ${imgClassName}`}
      />
    </div>
  );
}
