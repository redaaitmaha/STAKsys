import { useEffect, useRef } from 'react';

const ORBS = [
  { size: 520, top: '-12%', left: '-8%', delay: '0s', duration: '18s', opacity: 0.55 },
  { size: 420, top: '8%', left: '62%', delay: '-4s', duration: '22s', opacity: 0.45 },
  { size: 380, top: '58%', left: '18%', delay: '-8s', duration: '20s', opacity: 0.4 },
  { size: 460, top: '62%', left: '70%', delay: '-12s', duration: '26s', opacity: 0.35 },
];

export default function AccentBackground({
  children,
  className = '',
  gridSize = 48,
  showGrid = true,
  as: Tag = 'div',
}) {
  const ref = useRef(null);

  useEffect(() => {
    const el = ref.current;
    if (!el) return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (reduce.matches) {
      el.dataset.motion = 'reduced';
      return;
    }

    let frame = 0;
    let x = 0;
    let y = 0;

    const onMove = (event) => {
      const rect = el.getBoundingClientRect();
      x = (event.clientX - rect.left) / rect.width - 0.5;
      y = (event.clientY - rect.top) / rect.height - 0.5;

      if (frame) return;
      frame = requestAnimationFrame(() => {
        frame = 0;
        el.style.setProperty('--ab-px', x.toFixed(3));
        el.style.setProperty('--ab-py', y.toFixed(3));
      });
    };

    el.addEventListener('pointermove', onMove);
    return () => {
      el.removeEventListener('pointermove', onMove);
      if (frame) cancelAnimationFrame(frame);
    };
  }, []);

  return (
    <Tag
      ref={ref}
      className={`ab-root relative isolate overflow-hidden ${className}`}
    >
      <style>{`
        .ab-root {
          --accent: #e85416;
          --ab-px: 0;
          --ab-py: 0;
        }

        /* ---- base surface: light ---- */
        .ab-root::before {
          content: '';
          position: absolute;
          inset: -30%;
          z-index: -2;
          background:
            radial-gradient(38% 46% at 18% 30%, rgb(232 84 22 / 0.22), transparent 62%),
            radial-gradient(34% 42% at 82% 26%, rgb(232 84 22 / 0.16), transparent 60%),
            radial-gradient(42% 50% at 50% 88%, rgb(232 84 22 / 0.13), transparent 62%),
            linear-gradient(180deg, #fff7f3 0%, #fffdfc 55%, #fff4ee 100%);
          transform: translate3d(calc(var(--ab-px) * -8px), calc(var(--ab-py) * -8px), 0);
          transition: transform .6s cubic-bezier(.2,.8,.2,1);
          animation: ab-drift 16s ease-in-out infinite alternate;
        }

        /* ---- base surface: dark (matches dark:bg-background-7) ---- */
        .dark .ab-root::before,
        [data-bs-theme="dark"] .ab-root::before {
          background:
            radial-gradient(38% 46% at 18% 30%, rgb(232 84 22 / 0.30), transparent 62%),
            radial-gradient(34% 42% at 82% 26%, rgb(232 84 22 / 0.22), transparent 60%),
            radial-gradient(42% 50% at 50% 88%, rgb(232 84 22 / 0.18), transparent 62%),
            linear-gradient(180deg, #1b1310 0%, #14100e 55%, #1a120d 100%);
        }

        /* ---- accent mesh grid ---- */
        .ab-grid {
          position: absolute;
          inset: 0;
          z-index: -1;
          pointer-events: none;
          background-image:
            linear-gradient(to right, rgb(232 84 22 / 0.055) 1px, transparent 1px),
            linear-gradient(to bottom, rgb(232 84 22 / 0.055) 1px, transparent 1px);
          background-size: var(--ab-grid, 48px) var(--ab-grid, 48px);
          -webkit-mask-image: radial-gradient(ellipse 70% 80% at 50% 50%, #000 35%, transparent 78%);
          mask-image: radial-gradient(ellipse 70% 80% at 50% 50%, #000 35%, transparent 78%);
        }

        /* ---- floating orbs ---- */
        .ab-orb {
          position: absolute;
          z-index: -1;
          border-radius: 9999px;
          pointer-events: none;
          filter: blur(60px);
          background: radial-gradient(circle at 30% 30%, rgb(232 84 22 / 0.55), rgb(232 84 22 / 0) 70%);
          animation: ab-float var(--ab-duration, 20s) ease-in-out infinite;
          animation-delay: var(--ab-delay, 0s);
          will-change: transform;
        }

        @keyframes ab-drift {
          0%   { transform: translate3d(-3%, -2%, 0) scale(1.04); }
          50%  { transform: translate3d(3%, 2%, 0) scale(1.10); }
          100% { transform: translate3d(-2%, 3%, 0) scale(1.06); }
        }

        @keyframes ab-float {
          0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
          33%      { transform: translate3d(24px, -32px, 0) scale(1.08); }
          66%      { transform: translate3d(-28px, 18px, 0) scale(0.94); }
        }

        @media (prefers-reduced-motion: reduce) {
          .ab-root::before,
          .ab-orb { animation: none !important; }
          .ab-root::before { transform: none !important; }
        }
      `}</style>

      {showGrid && (
        <span
          className="ab-grid"
          aria-hidden="true"
          style={{ '--ab-grid': `${gridSize}px` }}
        />
      )}

      {ORBS.map((orb, i) => (
        <span
          key={i}
          className="ab-orb"
          aria-hidden="true"
          style={{
            width: orb.size,
            height: orb.size,
            top: orb.top,
            left: orb.left,
            opacity: orb.opacity,
            '--ab-delay': orb.delay,
            '--ab-duration': orb.duration,
          }}
        />
      ))}

      <div className="relative z-10">{children}</div>
    </Tag>
  );
}