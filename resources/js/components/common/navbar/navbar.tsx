import LanguageSwitcher from '@/components/languageDropdown';
import { useScrollY } from '@/hooks/useScrollY';
import { Link, usePage } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import { useTranslation } from 'react-i18next';

export default function Navbar({ className }: { className?: string }) {
    const { t, i18n } = useTranslation('', { keyPrefix: 'navbar' });
    const page: any = usePage();
    const [navLinks, setNavLinks] = useState<{ id: number; name: string; href: string; children?: { id: number; name: string; href: string }[] }[]>([
        { id: 1, name: 'homepage', href: '/' },
        { id: 2, name: 'about', href: '/about-us' },
        {
            id: 4,
            name: 'services',
            href: '/service',
            children: [],
        },
        { id: 2, name: 'about_factory', href: '/about-factory' },
        // { id: 3, name: 'articles', href: '/articles' },
        { id: 5, name: 'categories', href: '/categories' },
        { id: 6, name: 'contact', href: '/contact-us' },
    ]);
    useEffect(() => {
        if (page?.props?.our_services) {
            if (page?.props?.our_services?.data?.length > 0) {
                const newNavLinks = [...navLinks];
                navLinks.map((link: any) => {
                    if (link.name === 'services') {
                        link.children = page?.props?.our_services?.data;
                    }
                });
                setNavLinks(newNavLinks);
            }
        }
    }, [page?.props]);

    const [isMenuOpen, setIsMenuOpen] = useState(false);
    const [isMobile, setIsMobile] = useState(false);
    const [expandedMobileItems, setExpandedMobileItems] = useState<number[]>([]);

    const isBrowser = typeof window !== 'undefined';

    const isLinkActive = (linkHref: string) => {
        if (!isBrowser) return false;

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

    // Check screen size and handle resize events
    useEffect(() => {
        if (!isBrowser) return;

        const checkIsMobile = () => {
            setIsMobile(window.innerWidth < 1280); // xl breakpoint
        };

        checkIsMobile();
        window.addEventListener('resize', checkIsMobile);

        return () => {
            window.removeEventListener('resize', checkIsMobile);
        };
    }, [isBrowser]);

    useEffect(() => {
        if (!isBrowser || !isMenuOpen) return;

        const handleClickOutside = (event: MouseEvent) => {
            const menu = document.getElementById('mobile-menu');
            const button = document.getElementById('menu-button');

            if (menu && button && !menu.contains(event.target as Node) && !button.contains(event.target as Node)) {
                setIsMenuOpen(false);
                setExpandedMobileItems([]); // Clear expanded items when closing menu
            }
        };

        document.addEventListener('mousedown', handleClickOutside);
        return () => {
            document.removeEventListener('mousedown', handleClickOutside);
        };
    }, [isMenuOpen, isBrowser]);

    const [hoveredItem, setHoveredItem] = useState<number | null>(null);
    const dropdownRef = useRef<HTMLDivElement>(null);

    const handleItemClick = (id: number) => {
        setHoveredItem(hoveredItem === id ? null : id);
    };

    const toggleMobileSubmenu = (id: number) => {
        setExpandedMobileItems((prev) => (prev.includes(id) ? prev.filter((item) => item !== id) : [...prev, id]));
    };

    useEffect(() => {
        if (isMenuOpen) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'unset';
        }
    }, [isMenuOpen]);

    const scrollY = useScrollY();
    return (
        <div className="fixed z-[10000] flex h-[110px] w-full flex-row items-center justify-between bg-white/10 px-[20px] backdrop-blur-[80px] md:px-[40px] xl:h-[120px]">
            <div className="flex flex-row items-center gap-5">
                <Link href="/" className="glass flex h-[60px] w-[70px] items-center justify-center md:h-[82px] md:w-[94px]">
                    <img src="/images/logos/logo.png" alt="" className="w-10 md:w-auto" />
                </Link>
                {/* Mobile Menu Button */}
                <button
                    id="menu-button"
                    className="glass bg-opacity-10 flex h-10 w-10 flex-col items-center justify-center !rounded-full hover:cursor-pointer lg:!rounded-[10px] xl:hidden"
                    onClick={() => setIsMenuOpen(!isMenuOpen)}
                    aria-label="Toggle menu"
                >
                    <span
                        className={`${isActiveRoute(window.location.pathname) ? 'bg-[#805433]' : 'bg-[#805433]'} h-0.5 w-5 rounded-sm transition-all duration-300 lg:w-6 ${isMenuOpen ? 'translate-y-1.5 rotate-45' : ''}`}
                    />
                    <span
                        className={`${isActiveRoute(window.location.pathname) ? 'bg-[#805433]' : 'bg-[#805433]'} my-1.5 h-0.5 w-5 rounded-sm lg:w-6 ${isMenuOpen ? 'opacity-0' : 'opacity-100'}`}
                    />
                    <span
                        className={`${isActiveRoute(window.location.pathname) ? 'bg-[#805433]' : 'bg-[#805433]'} h-0.5 w-5 rounded-sm transition-all duration-300 lg:w-6 ${isMenuOpen ? '-translate-y-1.5 -rotate-45' : ''}`}
                    />
                </button>
            </div>
            {/* Desktop Navigation */}
            <div className="ms-10 hidden !h-[40px] flex-row items-center gap-2 !rounded-full px-[44px] xl:flex">
                {navLinks.map((link, index) => (
                    <div
                        className="group relative"
                        onMouseEnter={() => setHoveredItem(link.id)}
                        onMouseLeave={() => setHoveredItem(null)}
                        key={index}
                    >
                        <div onClick={() => link.children && handleItemClick(link.id)}>
                            {link.children ? (
                                <span
                                    ref={dropdownRef}
                                    key={index}
                                    className={` ${isActiveRoute(window.location.pathname) ? (scrollY > 500 ? 'text-[#805433]' : 'text-[#fff]') : 'text-[#805433]'} ${i18n.language === 'ar' ? 'text-[18px] 2xl:text-[20px]' : 'text-[16px] 2xl:text-[16px]'} rounded-full px-[20px] 2xl:px-[30px] ${className} ${hoveredItem === link.id ? '!border-b-[2px] border-[#6E8535]' : ''} py-2`}
                                >
                                    {t(`${link.name}`)}
                                </span>
                            ) : (
                                <Link
                                    href={link.href}
                                    key={index}
                                    className={` ${isActiveRoute(window.location.pathname) ? (scrollY > 500 ? 'text-[#805433]' : 'text-[#fff]') : 'text-[#805433]'} ${i18n.language === 'ar' ? 'px-[20px] text-[18px] 2xl:px-[30px] 2xl:text-[20px]' : 'px-[20px] text-[14px] 2xl:px-[30px]'} ${isLinkActive(link.href) ? '!border-b-[2px] border-[#6E8535]' : ''} rounded-full px-[15px] py-2 2xl:px-[23px] ${className}`}
                                >
                                    {t(`${link.name}`)}
                                </Link>
                            )}
                        </div>
                        {/* {
                                isLinkActive(link.href) && <div className='absolute bottom-[-26px] w-full start-0'>
                                    <div className='flex flex-row items-center w-full h-fit'>
                                        <div className='h-[1px] w-full bg-[#6E8535]' />
                                        <div className='w-[14px] shrink-0 rotate-[45deg] h-[14px] bg-[#6E8535]' />
                                        <div className='h-[1px] w-full bg-[#6E8535]' />
                                    </div>
                                </div>
                            } */}
                        {link.children && hoveredItem === link.id && (
                            <div className="absolute top-full left-1/2 z-50 mt-0 min-w-[135px] -translate-x-1/2 overflow-hidden pt-3 shadow-lg transition-all duration-200">
                                <div className="h-full w-full overflow-hidden rounded-[14px] bg-[#F9FFEC]">
                                    {link.children.map((child: any, index: any) => (
                                        <Link
                                            key={index}
                                            href={`/services/${child.slug}`}
                                            aria-disabled={isLinkActive(`/services/${child.slug}`)}
                                            onClick={(e) => {
                                                if (isLinkActive(`/services/${child.slug}`)) {
                                                    e.preventDefault();
                                                }
                                                setHoveredItem(null);
                                            }}
                                            className={`dropdown-menu-item 0 block px-2 text-nowrap hover:!bg-white ${index !== 0 && 'border-t border-white/40'} ${isLinkActive(`/services/${child.slug}`) && 'bg-white/10'} text-dark-main py-2.5 text-[12px] hover:cursor-pointer`}
                                        >
                                            {child.title}
                                        </Link>
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>
                ))}
            </div>

            <div className="flex flex-row items-center gap-[10px] md:gap-[20px]">
                <LanguageSwitcher />
                {/* <DarkModeToggle /> */}
            </div>

            {/* Mobile Menu */}
            {isMobile && (
                <div
                    id="mobile-menu"
                    className={`absolute top-7 left-0 -mt-8 h-fit w-full rounded-b-xl bg-white shadow-lg transition-all duration-300 ease-in-out xl:hidden ${isMenuOpen ? 'translate-y-0 opacity-100' : 'pointer-events-none -translate-y-4 opacity-0'}`}
                >
                    <div className="flex flex-col px-6 py-4">
                        {navLinks.map((link, index) => (
                            <div key={index}>
                                {link.children ? (
                                    <>
                                        <button
                                            className={`flex w-full items-center justify-between border-b border-gray-100 px-4 py-3 text-left text-lg text-[#805433] ${isLinkActive(link.href) ? 'font-bold' : ''}`}
                                            onClick={() => toggleMobileSubmenu(link.id)}
                                        >
                                            <span>{t(`${link.name}`)}</span>
                                            <svg
                                                className={`h-4 w-4 transition-transform duration-200 ${expandedMobileItems.includes(link.id) ? 'rotate-180' : ''}`}
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                        <div
                                            className={`overflow-hidden transition-all duration-300 ${expandedMobileItems.includes(link.id) ? 'max-h-96' : 'max-h-0'}`}
                                        >
                                            <div className="bg-gray-50">
                                                {link.children.map((child: any, childIndex: any) => (
                                                    <Link
                                                        key={child.id}
                                                        href={`/services/${child.slug}`}
                                                        className={`block px-8 py-2.5 text-base text-[#805433] ${childIndex !== link.children!.length - 1 ? 'border-b border-gray-100' : ''} ${isLinkActive(`/services${child.href}`) ? 'bg-gray-100 font-semibold' : ''}`}
                                                        onClick={() => {
                                                            setIsMenuOpen(false);
                                                            setExpandedMobileItems([]);
                                                        }}
                                                    >
                                                        {child.title}
                                                    </Link>
                                                ))}
                                            </div>
                                        </div>
                                    </>
                                ) : (
                                    <Link
                                        href={link.href}
                                        className={`block border-b border-gray-100 px-4 py-3 text-lg text-[#805433] ${isLinkActive(link.href) ? 'font-bold' : ''}`}
                                        onClick={() => {
                                            setIsMenuOpen(false);
                                            setExpandedMobileItems([]);
                                        }}
                                    >
                                        {t(`${link.name}`)}
                                    </Link>
                                )}
                            </div>
                        ))}
                    </div>
                </div>
            )}
        </div>
    );
}

export function isActiveRoute(pathname: string): boolean {
    const includesRoutes = ['/articles', '/categories'];

    // Match "includes" routes
    return includesRoutes.some((route) => pathname.includes(route));
}
