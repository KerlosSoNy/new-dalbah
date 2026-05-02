import { useState, useEffect } from 'react';

export function useIsMobile(breakpoint: number = 1024) {
  const [isMobile, setIsMobile] = useState(false);

  useEffect(() => {
    const checkWidth = () => setIsMobile(window.innerWidth < breakpoint);

    // Initial check
    checkWidth();

    // Listen for resize events
    window.addEventListener('resize', checkWidth);

    return () => window.removeEventListener('resize', checkWidth);
  }, [breakpoint]);

  return isMobile;
}
