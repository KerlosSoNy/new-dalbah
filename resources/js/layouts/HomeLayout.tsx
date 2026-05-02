import Footer from '@/components/common/footer/footer'
import Navbar from '@/components/common/navbar/navbar';
import ScrollToTopButton from '@/components/goTop';
import useScreenWidth from '@/hooks/useWidth';
import React, { useEffect, useState } from 'react'

export default function HomeLayout({ children }: { children: React.ReactNode }) {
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

    return (
        <div className='w-full max-w-screen relative flex flex-col overflow-x-hidden min-h-screen h-full bg-white '>
            {/* <AnimatePresence mode="wait">
                {!hasScrolled ? (
                    <motion.div
                        key="navbar"
                        initial={{ y: -80, opacity: 0 }}
                        animate={{ y: 0, opacity: 1 }}
                        exit={{ y: -80, opacity: 0 }}
                        transition={{ duration: 1 }}
                    >
                        <Navbar />
                    </motion.div>
                ) : (
                    <motion.div
                        key="main-navbar"
                        initial={{ y: -80, opacity: 0 }}
                        animate={{ y: 0, opacity: 1 }}
                        exit={{ y: -80, opacity: 0 }}
                        transition={{ duration: 1 }}
                    >
                    </motion.div>
                    )}
                    </AnimatePresence> */}
            {/* <MainNavbar /> */}
            <Navbar />
            {children}
            <Footer />
            <ScrollToTopButton />
        </div>
    )
}
