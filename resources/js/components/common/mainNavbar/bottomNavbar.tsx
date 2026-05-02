import { Link } from "@inertiajs/react";
import { useState } from "react";
import { useTranslation } from "react-i18next";

export default function BottomNavbar() {
    const { t, i18n } = useTranslation("", { keyPrefix: "navbar" })
    const [navLinks] = useState<{ id: number, name: string, href: string }[]>([
        { id: 1, name: 'homepage', href: '/' },
        { id: 2, name: 'about', href: '/about-us' },
        { id: 3, name: 'articles', href: '/articles' },
        { id: 4, name: 'services', href: '/services' },
        { id: 5, name: 'categories', href: '/categories' },
        { id: 6, name: 'contact', href: '/contact-us' },
    ]);

    const isLinkActive = (linkHref: string) => {
        if (linkHref === '/' && window.location.pathname === '/') {
            return true;
        } else {
            if (window.location.pathname.includes(linkHref.slice(1)) && linkHref !== '/') {
                return true;
            } else {
                return false;
            }
        }
    };
    return (
        <div className='flex flex-row items-center justify-center gap-[66px] ps-[138px] pe-[117px] h-[84px] bg-white'>
            <img src="/images/logos/logo.png" alt="Logo" className='w-[78px] h-[66px]' />
            <div className='flex flex-row items-center gap-[48px]'>
                {
                    navLinks.map((link) => (
                        <Link href={link.href} key={link.id} className={`text-[#805433] ${isLinkActive(link.href) ? 'font-bold' : ''} ${i18n.language === 'ar' ? 'text-[14px]' : 'text-[12px]'}`}>{t(`${link.name}`)}</Link>
                    ))
                }
            </div>
        </div>
    )
}
