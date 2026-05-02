// import { usePage } from '@inertiajs/react';
import { useForm, usePage } from '@inertiajs/react';
import i18next from 'i18next';
import React, { useEffect, useRef, useState } from 'react';

const LanguageSwitcher: React.FC = () => {
    const [isDropdownVisible, setDropdownVisible] = useState(false);
    const [currentLanguage, setCurrentLanguage] = useState(localStorage.getItem('lang') || 'en');
    const menuRef = useRef<HTMLDivElement>(null);

    const toggleDropdownVisibility = () => {
        setDropdownVisible(!isDropdownVisible);
    };
    const { locale }: any = usePage().props;
    const form = useForm();
    const toggleLanguage = (lang: string) => {
        if (lang === 'ar' && currentLanguage === 'en') {
            document.documentElement.classList.remove('font-poppins');
            document.documentElement.classList.add('font-almarai');
            document.documentElement.dir = 'rtl';
            form.get(route('change.language', { locale: 'ar' }), {
                preserveScroll: true,
            });
            applyLanguage('ar');
        } else if (lang === 'en' && currentLanguage === 'ar') {
            document.documentElement.classList.add('font-poppins');
            document.documentElement.classList.remove('font-almarai');
            document.documentElement.dir = 'ltr';
            form.get(route('change.language', { locale: 'en' }), {
                preserveScroll: true,
            });
            applyLanguage('en');
        } else {
            setDropdownVisible(false);
        }
    };

    const applyLanguage = (lang: string) => {
        localStorage.setItem('lang', lang);
        document.documentElement.lang = lang;
        setCurrentLanguage(lang);
        setDropdownVisible(false);
        i18next.changeLanguage(lang);
    };

    const handleClickOutside = (event: MouseEvent) => {
        if (menuRef.current && !menuRef.current.contains(event.target as Node) && (event.target as HTMLElement).id !== 'langButton') {
            setDropdownVisible(false);
        }
    };

    useEffect(() => {
        if (locale) {
            // document.documentElement.lang = locale;
            i18next.changeLanguage(locale);
            setCurrentLanguage(locale);
            if (locale === 'ar') {
                document.documentElement.classList.remove('font-poppins');
                document.documentElement.classList.add('arabic-text');
                document.documentElement.dir = 'rtl';
            } else {
                document.documentElement.classList.add('font-poppins');
                document.documentElement.classList.remove('arabic-text');
                document.documentElement.dir = 'ltr';
            }
        } else {
            i18next.changeLanguage('ar');
            document.documentElement.lang = 'ar';
            setCurrentLanguage('ar');
        }

        document.addEventListener('mousedown', handleClickOutside);
        return () => {
            document.removeEventListener('mousedown', handleClickOutside);
        };
    }, []);

    return (
        <div className="relative flex flex-col items-center">
            <button
                title="Change Language"
                type="button"
                id="langButton"
                onClick={toggleDropdownVisibility}
                className="relative flex h-[44px] min-w-[104px] flex-row items-center justify-center gap-0.5 rounded-full border-[1px] border-[#805433] bg-white/10 px-2 text-[16px] font-bold text-white"
            >
                <svg className='me-1' width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.2841 16.3363L15.4116 12.6001L13.5391 16.3363" stroke="white" strokeWidth="1.30189" strokeLinecap="round" strokeLinejoin="round" />
                    <path d="M13.8789 15.6711H16.9589" stroke="white" strokeWidth="1.30189" strokeLinecap="round" strokeLinejoin="round" />
                    <path d="M15.4098 19.2501C12.9598 19.2501 10.9648 17.2638 10.9648 14.8051C10.9648 12.3551 12.9511 10.3601 15.4098 10.3601C17.8598 10.3601 19.8548 12.3463 19.8548 14.8051C19.8548 17.2638 17.8686 19.2501 15.4098 19.2501Z" stroke="white" strokeWidth="1.30189" strokeLinecap="round" strokeLinejoin="round" />
                    <path d="M4.99797 1.75H8.42797C10.2392 1.75 11.1142 2.62502 11.0705 4.39252V7.8225C11.1142 9.63375 10.2392 10.5088 8.42797 10.465H4.99797C3.23047 10.5 2.35547 9.62499 2.35547 7.81374V4.38376C2.35547 2.62501 3.23047 1.75 4.99797 1.75Z" stroke="white" strokeWidth="1.30189" strokeLinecap="round" strokeLinejoin="round" />
                    <path d="M8.49 5.11865H4.9375" stroke="white" strokeWidth="1.30189" strokeLinecap="round" strokeLinejoin="round" />
                    <path d="M6.70703 4.52368V5.11868" stroke="white" strokeWidth="1.30189" strokeLinecap="round" strokeLinejoin="round" />
                    <path d="M7.59844 5.10986C7.59844 6.64111 6.39969 7.8836 4.92969 7.8836" stroke="white" strokeWidth="1.30189" strokeLinecap="round" strokeLinejoin="round" />
                    <path d="M8.48984 7.88376C7.85109 7.88376 7.27359 7.5425 6.87109 7" stroke="white" strokeWidth="1.30189" strokeLinecap="round" strokeLinejoin="round" />
                    <path d="M2.35547 13.125C2.35547 16.5113 5.09422 19.25 8.48047 19.25L7.56172 17.7188" stroke="white" strokeWidth="1.30189" strokeLinecap="round" strokeLinejoin="round" />
                    <path d="M19.8555 7.875C19.8555 4.48875 17.1167 1.75 13.7305 1.75L14.6492 3.28125" stroke="white" strokeWidth="1.30189" strokeLinecap="round" strokeLinejoin="round" />
                </svg>
                {currentLanguage === 'ar' ? 'العربية' : 'English'}
                <svg
                    className={`transition-all duration-300 ${isDropdownVisible ? 'rotate-180' : ''}`}
                    width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clipPath="url(#clip0_168_2083)">
                        <path fillRule="evenodd" clipRule="evenodd" d="M7.98622 11.3091C7.85946 11.4313 7.68755 11.5 7.50831 11.5C7.32906 11.5 7.15715 11.4313 7.03039 11.3091L3.20637 7.62092C3.14181 7.56078 3.09031 7.48884 3.05488 7.4093C3.01945 7.32975 3.00081 7.2442 3.00003 7.15763C2.99925 7.07107 3.01635 6.98522 3.05034 6.90509C3.08433 6.82497 3.13452 6.75217 3.19799 6.69096C3.26146 6.62974 3.33693 6.58133 3.42001 6.54855C3.50309 6.51577 3.5921 6.49927 3.68185 6.50002C3.77161 6.50078 3.86031 6.51876 3.94278 6.55293C4.02526 6.5871 4.09985 6.63677 4.1622 6.69904L7.50831 9.92629L10.8544 6.69904C10.9819 6.58028 11.1527 6.51456 11.3299 6.51605C11.5071 6.51753 11.6767 6.5861 11.802 6.70698C11.9273 6.82786 11.9984 6.99138 12 7.16233C12.0015 7.33327 11.9334 7.49796 11.8102 7.62092L7.98622 11.3091Z" fill="white" />
                    </g>
                    <defs>
                        <clipPath id="clip0_168_2083">
                            <rect width="16" height="16" fill="white" transform="translate(0 0.5)" />
                        </clipPath>
                    </defs>
                </svg>

            </button>
            <div
                ref={menuRef}
                className={`absolute ${isDropdownVisible ? '-bottom-22 h-fit w-full border-[1px] md:w-[95px] 2xl:-bottom-[calc(20*4px)] min-w-[104px]' : '-bottom-0 h-0 w-0 border-[0px]'} !z-[9] mb-2 flex flex-col  items-start overflow-hidden rounded-xl border-black/10 bg-[white] shadow-2xl backdrop-blur-2xl transition-all duration-300 xl:mb-0`}
            >
                <button
                    type="button"
                    title="Arabic"
                    className="flex w-full items-center gap-2 p-2 hover:bg-gray-100"
                    onClick={() => toggleLanguage('ar')}
                >
                    {/* <img src="/images/logos/saudi-arabia.svg" alt="" /> */}
                    <span className="text-[14px] font-[400] text-[#1F1F1F] ">العربية</span>
                </button>
                <button
                    type="button"
                    title="English"
                    className="flex w-full items-center gap-2 p-2 hover:bg-gray-100"
                    onClick={() => toggleLanguage('en')}
                >
                    {/* <img
                        src="https://plus.unsplash.com/premium_photo-1674591172569-834e3c928c3d?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                        alt="English Flag"
                        className="w-[20px] rounded-[2px]"
                    /> */}
                    <span className="text-[14px] font-[400] text-[#1F1F1F] ">English</span>
                </button>
            </div>
        </div>
    );
};

export default LanguageSwitcher;
