/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{ts,tsx}'],
  theme: {
    extend: {
      colors: {
        ivory: '#faf9f6',
        ink: '#222222',
        navy: '#1a1a2e',
        navy2: '#16213e',
        coral: '#e94560',
        gold: '#c9a227',
        taupe: '#a18c71',
        sand: '#e8e0d4',
        line: '#e3dfd7',
        mist: '#f2efe9',
        espresso: '#171310',
        cocoa: '#241c17',
        cream: '#f4ece0',
        brass: '#c1a173',
      },
      fontFamily: {
        display: ['"Vazirmatn Variable"', 'Vazirmatn', 'system-ui', 'sans-serif'],
        sans: ['"Vazirmatn Variable"', 'Vazirmatn', 'system-ui', 'sans-serif'],
        serif: ['"Vazirmatn Variable"', 'Vazirmatn', 'Georgia', 'serif'],
      },
      letterSpacing: {
        luxe: '0.06em',
        wide2: '0.03em',
        wide3: '0.01em',
      },
      maxWidth: {
        shell: '1560px',
      },
      transitionTimingFunction: {
        luxe: 'cubic-bezier(0.22, 1, 0.36, 1)',
      },
      keyframes: {
        fadeUp: {
          '0%': { opacity: '0', transform: 'translateY(28px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slowZoom: {
          '0%': { transform: 'scale(1.08)' },
          '100%': { transform: 'scale(1)' },
        },
        marquee: {
          '0%': { transform: 'translateX(0)' },
          '100%': { transform: 'translateX(50%)' },
        },
      },
      animation: {
        fadeUp: 'fadeUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) both',
        fadeIn: 'fadeIn 1.2s ease both',
        slowZoom: 'slowZoom 2.4s cubic-bezier(0.22, 1, 0.36, 1) both',
      },
    },
  },
  plugins: [],
};
