import TopNavbar from './topNavbar'
import BottomNavbar from './bottomNavbar'
import { useEffect, useState } from 'react';
import useScreenWidth from '@/hooks/useWidth';

export default function MainNavbar() {
    const [, setHasScrolled] = useState(false);
    const screenWidth = useScreenWidth();

    useEffect(() => {
        const handleScroll = () => {
            const scrollPosition = window.scrollY || document.documentElement.scrollTop;
            if (screenWidth >= 1440) {
                setHasScrolled(scrollPosition > 200);
            } else if (screenWidth > 1024 && screenWidth < 1440) {
                setHasScrolled(scrollPosition > 160);
            } else if (screenWidth > 455 && screenWidth <= 1024) {
                setHasScrolled(scrollPosition > 120);
            } else if (screenWidth < 455) {
                setHasScrolled(scrollPosition > 20);
            } else {
                setHasScrolled(false);
            }
        };

        window.addEventListener('scroll', handleScroll);
        handleScroll();
        return () => window.removeEventListener('scroll', handleScroll);
    }, [screenWidth]);
    // ${hasScrolled ? 'fixed top-0' : ''}
    return (
        <div className={`w-full flex flex-col fixed top-0 z-[10000] `}>
            <TopNavbar />
            <BottomNavbar />
        </div>
    )
}
