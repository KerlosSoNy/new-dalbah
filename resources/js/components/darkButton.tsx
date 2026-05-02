// import { useAppearance } from '@/hooks/use-appearance';
import React, { useState } from 'react';
import { isActiveRoute } from './common/navbar/navbar';

const DarkModeToggle: React.FC = () => {
    // const { appearance, updateAppearance } = useAppearance();
    const [isReady,] = useState(false);
    const [darkMode,] = useState(false);

    // useEffect(() => {
    //     const calculateDarkMode = () => {
    //         if (appearance === 'system') {
    //             return window.matchMedia('(prefers-color-scheme: dark)').matches;
    //         }
    //         return appearance === 'dark';
    //     };

    //     setDarkMode(calculateDarkMode());

    //     // Only enable transitions after initial render
    //     const timer = setTimeout(() => setIsReady(true), 50);

    //     return () => clearTimeout(timer);
    // }, [appearance]);

    const toggleDarkMode = () => {
        // updateAppearance(darkMode ? 'light' : 'dark');
    };

    return (
        <button
            onClick={toggleDarkMode}
            className={`relative  glass  w-[40px] h-[40px] !rounded-full ${isReady ? 'transition-colors duration-300' : 'transition-none'
                }`}
            aria-label={darkMode ? 'Switch to light mode' : 'Switch to dark mode'}
        >
            <span
                className={`  rounded-full flex items-center justify-center ${isReady ? 'transition-all duration-300' : 'transition-none'
                    }`}
            >
                {
                    !darkMode ? <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 12C17 14.7614 14.7614 17 12 17C9.23858 17 7 14.7614 7 12C7 9.23858 9.23858 7 12 7C14.7614 7 17 9.23858 17 12Z" stroke={`${isActiveRoute(window.location.pathname) ? "#805433" : "#805433"}`} strokeWidth="1.5" />
                        <path d="M12 2C11.6227 2.33333 11.0945 3.2 12 4M12 20C12.3773 20.3333 12.9055 21.2 12 22M19.5 4.50271C18.9685 4.46982 17.9253 4.72293 18.0042 5.99847M5.49576 17.5C5.52865 18.0315 5.27555 19.0747 4 18.9958M5.00271 4.5C4.96979 5.03202 5.22315 6.0763 6.5 5.99729M18 17.5026C18.5315 17.4715 19.5747 17.7108 19.4958 18.9168M22 12C21.6667 11.6227 20.8 11.0945 20 12M4 11.5C3.66667 11.8773 2.8 12.4055 2 11.5" stroke={`${isActiveRoute(window.location.pathname) ? "#805433" : "#805433"}`} strokeWidth="1.5" strokeLinecap="round" />
                    </svg>
                        : <img
                            src="/images/icons/moon.png"
                            alt="Switch to dark mode"
                            className="w-[24px] h-[24px]"
                        />
                }
            </span>
        </button>
    );
};

export default DarkModeToggle;
