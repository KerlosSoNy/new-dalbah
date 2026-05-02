import i18next from 'i18next';
import React, { useState, useEffect, useRef } from 'react';
import { isActiveRoute } from './common/navbar/navbar';
import { useForm, usePage } from '@inertiajs/react';
import { useScrollY } from '@/hooks/useScrollY';

const LanguageSwitcher: React.FC = () => {
    const [isDropdownVisible, setDropdownVisible] = useState(false);
    const [currentLanguage, setCurrentLanguage] = useState(localStorage.getItem('lang') || 'en');
    const menuRef = useRef<HTMLDivElement>(null);
    const scrollY = useScrollY();
    const toggleDropdownVisibility = () => {
        setDropdownVisible(!isDropdownVisible);
    };
    const { locale }: any = usePage().props;
    const form = useForm();
    const toggleLanguage = (lang: string) => {
        document.documentElement.lang = lang;
        localStorage.setItem('lang', lang);
        setCurrentLanguage(lang);
        setDropdownVisible(false);
        i18next.changeLanguage(lang);
        if (lang === 'ar') {
            document.documentElement.classList.remove('font-poppins');
            document.documentElement.classList.add('font-almarai');
            document.documentElement.dir = 'rtl';
            form.get(route('change.language', { locale: 'ar' }), {
                preserveScroll: true,
            });
        } else {
            document.documentElement.classList.add('font-poppins');
            document.documentElement.classList.remove('font-almarai');
            document.documentElement.dir = 'ltr';
            form.get(route('change.language', { locale: 'en' }), {
                preserveScroll: true,
            });
        }
    };

    const handleClickOutside = (event: MouseEvent) => {
        if (menuRef.current && !menuRef.current.contains(event.target as Node) && (event.target as HTMLElement).id !== 'langButton') {
            setDropdownVisible(false);
        }
    };

    useEffect(() => {
        if (locale) {
            document.documentElement.lang = locale;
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
            localStorage.setItem('lang', 'ar');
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
            <div
                title='Change Language'
                id="langButton"
                onClick={toggleDropdownVisibility}
                className={`relative flex flex-col justify-center items-center text-[14px] ${isActiveRoute(window.location.pathname) ? scrollY > 500 ? "text-[#805433]" : 'text-[#fff]' : "text-[#805433]"}  05433] px-3 py-2 min-w-[87px] min-h-[40px]  border-[1px] glass ${isDropdownVisible ? '!rounded-[20px]' : '!rounded-full'}`}
            >
                <div className='flex flex-row w-full items-center justify-center gap-[8px]'>
                    {currentLanguage === 'ar' ? "العربية" : 'English'}
                    <svg className={`duration-300 transition-all ${isDropdownVisible ? 'rotate-180' : ''}`} width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13 7L7 1L1 7" stroke={isActiveRoute(window.location.pathname) ? scrollY > 500 ? "#805433" : '#fff' : "#805433"} strokeWidth="1.66667" strokeLinecap="round" strokeLinejoin="round" />
                    </svg>
                </div>
                <div
                    ref={menuRef}
                    className={` ${isDropdownVisible ? 'h-fit w-full ' : 'w-0 h-0  '} duration-300 transition-all flex flex-col items-start overflow-hidden`}
                >
                    {currentLanguage !== 'ar' ? <button
                        type="button"
                        title="Arabic"
                        className="flex gap-2 w-full items-center pt-2"
                        onClick={() => toggleLanguage('ar')}
                    >
                        <span className="font-[400] text-[14px]">العربية</span>
                    </button> :
                        <button
                            type="button"
                            title="English"
                            className="flex gap-2 w-full items-center pt-2"
                            onClick={() => toggleLanguage('en')}
                        >
                            <span className=" font-[400] text-[14px]">English</span>
                        </button>
                    }
                </div>
            </div>

        </div>
    );
};

export default LanguageSwitcher;
