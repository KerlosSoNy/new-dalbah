// import { useAppearance } from '@/hooks/use-appearance';
import React, { useState } from 'react';
import { useTranslation } from 'react-i18next';

const DarkModeToggle: React.FC = () => {
    // const { appearance, updateAppearance } = useAppearance();
    const [isReady,] = useState(false);
    const [isDarkMode,] = useState(false);
    const { i18n } = useTranslation()
    // useEffect(() => {
    //     const calculateDarkMode = () => {
    //         if (appearance === 'system') {
    //             return window.matchMedia('(prefers-color-scheme: dark)').matches;
    //         }
    //         return appearance === 'dark';
    //     };

    //     setIsDarkMode(calculateDarkMode());

    //     // Only enable transitions after initial render
    //     const timer = setTimeout(() => setIsReady(true), 50);

    //     // Listen for system color scheme changes
    //     const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
    //     const listener = () => {
    //         if (appearance === 'system') {
    //             setIsDarkMode(mediaQuery.matches);
    //         }
    //     };
    //     mediaQuery.addListener(listener);

    //     return () => {
    //         clearTimeout(timer);
    //         mediaQuery.removeListener(listener);
    //     };
    // }, [appearance]);

    const toggleDarkMode = () => {
        // const newMode = isDarkMode ? 'light' : 'dark';
        // updateAppearance(newMode);
        // setIsDarkMode(!isDarkMode);
    };

    return (
        <button
            onClick={toggleDarkMode}
            className={`relative w-[74px] h-[44px] rounded-full ${isReady ? 'transition-colors duration-300' : 'transition-none'
                } ${isDarkMode ? 'bg-gradient-to-l from-[#CEC4B2] to-[#C8BBA5]' : 'bg-gradient-to-l from-[#CEC4B2] to-[#C8BBA5]'
                }`}

            aria-label={isDarkMode ? 'Switch to light mode' : 'Switch to dark mode'}
        >
            <span
                className={`shadow-[0px_2.5238096714019775px_6.3095245361328125px_0px_rgba(0,0,0,0.20)] absolute top-[7px]  h-[30px]  w-[30px] start-1 rounded-full flex items-center justify-center ${isReady ? 'transition-all duration-300' : 'transition-none'
                    } ${isDarkMode ? i18n.language === 'ar' ? '-translate-x-[35px] bg-[#FFEBC9]' : 'translate-x-[35px]  bg-[#FFEBC9]' : 'translate-x-[0px]  bg-[#FFEBC9]'
                    }`}
            >
                <svg className='w-[20px]  h-[19px] ' width="12" height="11" viewBox="0 0 12 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 3.375C7.01562 3.375 7.875 4.23438 7.875 5.25C7.875 6.28516 7.01562 7.125 6 7.125C4.96484 7.125 4.125 6.28516 4.125 5.25C4.125 4.23438 4.96484 3.375 6 3.375ZM10.8047 4.95703C11.0586 5.07422 11.0586 5.44531 10.8047 5.5625L8.94922 6.48047L9.61328 8.45312C9.69141 8.70703 9.4375 8.96094 9.18359 8.88281L7.21094 8.21875L6.29297 10.0742C6.17578 10.3281 5.80469 10.3281 5.6875 10.0742L4.76953 8.21875L2.79688 8.88281C2.54297 8.96094 2.28906 8.70703 2.36719 8.45312L3.03125 6.48047L1.17578 5.5625C0.921875 5.44531 0.921875 5.07422 1.17578 4.95703L3.03125 4.03906L2.36719 2.06641C2.28906 1.8125 2.54297 1.55859 2.79688 1.63672L4.76953 2.30078L5.6875 0.445312C5.80469 0.191406 6.17578 0.191406 6.29297 0.445312L7.21094 2.30078L9.18359 1.63672C9.4375 1.55859 9.69141 1.8125 9.61328 2.06641L8.94922 4.03906L10.8047 4.95703ZM7.75781 7.02734C8.73438 6.05078 8.73438 4.46875 7.75781 3.49219C6.78125 2.51562 5.19922 2.51562 4.22266 3.49219C3.24609 4.46875 3.24609 6.05078 4.22266 7.02734C5.19922 8.00391 6.78125 8.00391 7.75781 7.02734Z" fill="#FFC107" />
                </svg>
            </span>
        </button>
    );
};

export default DarkModeToggle;
