import { Link, usePage } from '@inertiajs/react';
import { useState } from 'react';
import { useTranslation } from 'react-i18next';

export default function Footer() {
    const year = new Date().getFullYear();
    const { t, i18n } = useTranslation();
    // Settings Props
    const settings: any = usePage().props.settings;
    const settingsObj = settings.reduce((obj: any, item: any) => {
        obj[item.key_name] = item.value;
        return obj;
    }, {});

    const {
        business_address_en,
        business_address_ar,
        business_contact_number,
        business_contact_email,
        facebook_url,
        twitter_url,
        instagram_url,
        tiktok_url,
        linkedin_url,
    } = settingsObj;
    const [navLinks] = useState<{ id: number; name: string; href: string; children?: { id: number; name: string; href: string }[] }[]>([
        { id: 1, name: 'homepage', href: '/' },
        { id: 2, name: 'about', href: '/about-us' },
        { id: 3, name: 'about_factory', href: '/about-factory' },
        // { id: 4, name: 'articles', href: '/articles' },
        { id: 5, name: 'categories', href: '/categories' },
        { id: 6, name: 'contact', href: '/contact-us' },
    ]);
    return (
        <div className="relative flex h-fit w-full flex-col items-center justify-center overflow-hidden border-t-[1px] border-[#EDE7D9] px-[70px] py-10 md:px-[97px] md:py-[50px] xl:h-[456px] xl:flex-row xl:py-0">
            <img
                src="/images/backgrounds/new/footerBg.png"
                alt="Background"
                className="absolute top-0 left-0 hidden h-full w-full object-cover md:block"
            />
            <img src="/images/backgrounds/new/footerSmall.png" alt="Background" className="absolute top-0 left-0 block md:hidden" />
            <div className="z-2 flex w-full flex-col items-center justify-between xl:flex-row xl:items-start">
                <div className="flex flex-col items-center xl:items-start">
                    <Link href="/" className="flex flex-row items-center gap-2">
                        <img src="/images/logos/footerLogo.png" alt="Logo" className="h-[130px] w-[153px]" />
                    </Link>
                    <div className="mt-[30px] flex flex-row items-center gap-[10px]">
                        {/* X */}
                        {twitter_url && (
                            <a
                                href={twitter_url}
                                target="_blank"
                                className="glass-panel flex h-[36px] w-[36px] items-center justify-center !rounded-full"
                            >
                                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M2.25 12.9609L6.65323 8.5577M6.65323 8.5577L2.25 2.46094H5.16667L8.34677 6.86417M6.65323 8.5577L9.83333 12.9609H12.75L8.34677 6.86417M12.75 2.46094L8.34677 6.86417"
                                        stroke="#6E8535"
                                        strokeWidth="0.875"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                </svg>
                            </a>
                        )}
                        {/* Tiktok */}
                        {tiktok_url && (
                            <a
                                href={tiktok_url}
                                target="_blank"
                                className="glass-panel flex h-[36px] w-[36px] items-center justify-center !rounded-full"
                            >
                                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12.8971 6.63206C11.8363 6.63453 10.8015 6.3129 9.93893 5.71261V9.89919C9.93863 10.6746 9.69485 11.4314 9.24017 12.0685C8.7855 12.7056 8.1416 13.1925 7.39458 13.4642C6.64756 13.7359 5.83303 13.7794 5.05989 13.5889C4.28675 13.3984 3.59187 12.9829 3.06815 12.3981C2.54443 11.8133 2.21685 11.087 2.1292 10.3163C2.04154 9.54556 2.198 8.76721 2.57765 8.08529C2.9573 7.40336 3.54205 6.85037 4.2537 6.50026C4.96535 6.15015 5.76998 6.0196 6.56001 6.12607V8.23178C6.19849 8.12122 5.81029 8.12455 5.45083 8.24129C5.09138 8.35803 4.77905 8.5822 4.55847 8.8818C4.33788 9.18139 4.2203 9.54109 4.22254 9.90953C4.22477 10.278 4.34669 10.6363 4.57089 10.9333C4.7951 11.2304 5.11011 11.451 5.47096 11.5636C5.8318 11.6762 6.22002 11.6751 6.58018 11.5604C6.94033 11.4457 7.254 11.2233 7.4764 10.925C7.69879 10.6267 7.81853 10.2676 7.81852 9.89919V1.71484H9.93893C9.93745 1.88893 9.95246 2.06277 9.98374 2.23418C10.0574 2.61683 10.2106 2.98085 10.434 3.30396C10.6573 3.62707 10.9461 3.90249 11.2827 4.11337C11.7616 4.4212 12.323 4.58527 12.8971 4.58515V6.63206Z"
                                        fill="#6E8535"
                                    />
                                </svg>
                            </a>
                        )}
                        {/* Instagram */}
                        {instagram_url && (
                            <a
                                href={instagram_url}
                                target="_blank"
                                className="glass-panel flex h-[36px] w-[36px] items-center justify-center !rounded-full"
                            >
                                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M5.51758 2.89844C3.96411 2.89844 2.6875 4.17334 2.6875 5.72852V9.69336C2.6875 11.2468 3.9624 12.5234 5.51758 12.5234H9.48242C11.0359 12.5234 12.3125 11.2485 12.3125 9.69336V5.72852C12.3125 4.17505 11.0376 2.89844 9.48242 2.89844H5.51758ZM5.51758 3.77344H9.48242C10.5642 3.77344 11.4375 4.64673 11.4375 5.72852V9.69336C11.4375 10.7751 10.5642 11.6484 9.48242 11.6484H5.51758C4.43579 11.6484 3.5625 10.7751 3.5625 9.69336V5.72852C3.5625 4.64673 4.43579 3.77344 5.51758 3.77344ZM10.084 4.73047C9.86353 4.73047 9.6875 4.90649 9.6875 5.12695C9.6875 5.34741 9.86353 5.52344 10.084 5.52344C10.3044 5.52344 10.4805 5.34741 10.4805 5.12695C10.4805 4.90649 10.3044 4.73047 10.084 4.73047ZM7.5 5.08594C6.05591 5.08594 4.875 6.26685 4.875 7.71094C4.875 9.15503 6.05591 10.3359 7.5 10.3359C8.94409 10.3359 10.125 9.15503 10.125 7.71094C10.125 6.26685 8.94409 5.08594 7.5 5.08594ZM7.5 5.96094C8.47241 5.96094 9.25 6.73853 9.25 7.71094C9.25 8.68335 8.47241 9.46094 7.5 9.46094C6.52759 9.46094 5.75 8.68335 5.75 7.71094C5.75 6.73853 6.52759 5.96094 7.5 5.96094Z"
                                        fill="#6E8535"
                                    />
                                </svg>
                            </a>
                        )}
                        {/* Facebook */}
                        {facebook_url && (
                            <a
                                href={facebook_url}
                                target="_blank"
                                className="glass-panel flex h-[36px] w-[36px] items-center justify-center !rounded-full"
                            >
                                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M8.92358 1.58594C7.19896 1.58594 6.1875 2.49689 6.1875 4.57239V6.39844H4V8.58594H6.1875V13.8359H8.375V8.58594H10.125L10.5625 6.39844H8.375V4.94238C8.375 4.16057 8.62996 3.77344 9.36365 3.77344H10.5625V1.67566C10.3551 1.64766 9.7509 1.58594 8.92358 1.58594Z"
                                        fill="#6E8535"
                                    />
                                </svg>
                            </a>
                        )}
                        {linkedin_url && (
                            <a
                                href={linkedin_url}
                                target="_blank"
                                className="glass-panel flex h-[36px] w-[36px] items-center justify-center !rounded-full"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#6E8535" viewBox="0 0 15 15">
                                    <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z" />
                                </svg>
                            </a>
                        )}
                    </div>
                    <span className="mt-6 text-[14px] text-nowrap text-[#494141] 4xl:text-[17px]">{t(`footer.copyright`, { year: year })}</span>
                </div>
                <div className="mt-[50px] flex w-full flex-col-reverse items-start justify-center gap-[30px] md:flex-row md:justify-between md:gap-[10px] xl:mt-0 xl:justify-end xl:gap-[72px] 4xl:gap-[140px]">
                    <div className="flex flex-col gap-3">
                        <span className="text-[15.5px] font-bold text-[#6E8535] 4xl:text-[17px]">{t(`footer.siteMap.title`)}</span>
                        <div className='flex flex-col max-h-[120px] md:max-h-none w-full gap-x-[60px] flex-wrap gap-3'>
                            {navLinks.map((link) => (
                                <Link key={link.id} href={link.href} className="text-[15.5px] font-normal text-[#000] 4xl:text-[17px]">
                                    {t(`navbar.${link.name}`)}
                                </Link>
                            ))}
                        </div>
                    </div>
                    {/* <div className="flex flex-col gap-3">
                        <span className="text-[15.5px] font-bold text-[#6E8535] 4xl:text-[17px]">{t(`footer.quickLinks.title`)}</span>
                        <span className="text-[15.5px] font-normal text-[#000] 4xl:text-[17px]">{t(`footer.quickLinks.aboutUs`)}</span>
                        <span className="text-[15.5px] font-normal text-[#000] 4xl:text-[17px]">{t(`footer.quickLinks.ourGoals`)}</span>
                        <span className="text-[15.5px] font-normal text-[#000] 4xl:text-[17px]">{t(`footer.quickLinks.companyProfile`)}</span>
                        <span className="text-[15.5px] font-normal text-[#000] 4xl:text-[17px]">{t(`footer.quickLinks.ourValues`)}</span>
                        <span className="text-[15.5px] font-normal text-[#000] 4xl:text-[17px]">{t(`footer.quickLinks.ourHistory`)}</span>
                    </div> */}
                    <div className="flex flex-col">
                        <span className="text-[15.5px] font-bold text-[#6E8535] 4xl:text-[17px]">{t(`footer.contact.title`)}</span>
                        <div className="mt-3 flex flex-row items-center gap-2 py-1">
                            <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M22.375 6.4401C22.375 15.3572 15.1463 22.5859 6.22917 22.5859C5.82686 22.5859 5.42798 22.5712 5.03305 22.5423C4.57981 22.5091 4.3532 22.4925 4.14691 22.3737C3.97606 22.2754 3.81402 22.101 3.72839 21.9235C3.625 21.709 3.625 21.459 3.625 20.9588V18.0241C3.625 17.6036 3.625 17.3933 3.69422 17.213C3.75537 17.0538 3.85468 16.912 3.98344 16.8001C4.1292 16.6734 4.32684 16.6016 4.7221 16.4578L8.06255 15.2431C8.52242 15.0759 8.75236 14.9923 8.97052 15.0065C9.16289 15.019 9.34801 15.0846 9.50527 15.1961C9.68363 15.3225 9.80951 15.5323 10.0613 15.9519L10.9167 17.3776C13.6769 16.1275 15.9147 13.8868 17.1667 11.1276L15.741 10.2722C15.3214 10.0204 15.1116 9.89457 14.9852 9.71621C14.8737 9.55894 14.8081 9.37382 14.7955 9.18146C14.7813 8.9633 14.865 8.73336 15.0322 8.27348L16.2469 4.93303C16.3906 4.53777 16.4625 4.34014 16.5891 4.19437C16.701 4.06561 16.8428 3.9663 17.0021 3.90516C17.1823 3.83594 17.3926 3.83594 17.8132 3.83594H20.7479C21.248 3.83594 21.4981 3.83594 21.7125 3.93933C21.8901 4.02496 22.0644 4.18699 22.1628 4.35785C22.2816 4.56413 22.2982 4.79075 22.3314 5.24398C22.3603 5.63892 22.375 6.03779 22.375 6.4401Z"
                                    stroke="#6E8535"
                                    strokeWidth="2.05714"
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                />
                            </svg>
                            <span className="text-[15.5px] font-normal text-[#000] 4xl:text-[17px]" dir="ltr">
                                {business_contact_number}
                            </span>
                        </div>
                        <div className="mt-1 flex flex-row items-center gap-2 py-1">
                            <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M7.37409 20.7109C8.94111 21.8883 10.8891 22.5859 13 22.5859C18.1777 22.5859 22.375 18.3886 22.375 13.2109C22.375 8.03327 18.1777 3.83594 13 3.83594C7.82233 3.83594 3.625 8.03327 3.625 13.2109V14.7734C3.625 16.2117 4.79093 17.3776 6.22917 17.3776C7.66741 17.3776 8.83334 16.2117 8.83334 14.7734V9.04427M8.83334 13.2109C8.83334 15.5121 10.6988 17.3776 13 17.3776C15.3012 17.3776 17.1667 15.5121 17.1667 13.2109C17.1667 10.9097 15.3012 9.04427 13 9.04427C10.6988 9.04427 8.83334 10.9097 8.83334 13.2109Z"
                                    stroke="#6E8535"
                                    strokeWidth="2.05714"
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                />
                            </svg>
                            <span className="text-[15.5px] font-normal text-[#000] 4xl:text-[17px]" dir="ltr">
                                {business_contact_email}
                            </span>
                        </div>
                        <div className="mt-1 flex flex-row items-center gap-2 py-1">
                            <svg className="shrink-0" width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12.5 3.19257C10.6435 3.19257 8.86301 3.92293 7.55025 5.22298C6.2375 6.52303 5.5 8.28628 5.5 10.1248C5.5 12.9591 7.282 15.6934 9.238 17.8117C10.2381 18.8908 11.3294 19.8834 12.5 20.7787C12.6747 20.646 12.8797 20.4843 13.115 20.2934C14.0548 19.5292 14.9393 18.7006 15.762 17.8137C17.718 15.6934 19.5 12.9601 19.5 10.1248C19.5 8.28628 18.7625 6.52303 17.4497 5.22298C16.137 3.92293 14.3565 3.19257 12.5 3.19257ZM12.5 23.2109L11.933 22.8247L11.93 22.8227L11.924 22.8178L11.904 22.8039L11.829 22.7514L11.559 22.5563C10.1909 21.5381 8.91988 20.3977 7.762 19.1496C5.718 16.9333 3.5 13.7256 3.5 10.1238C3.5 7.75999 4.44821 5.49296 6.13604 3.82146C7.82387 2.14997 10.1131 1.21094 12.5 1.21094C14.8869 1.21094 17.1761 2.14997 18.864 3.82146C20.5518 5.49296 21.5 7.75999 21.5 10.1238C21.5 13.7256 19.282 16.9343 17.238 19.1476C16.0804 20.3957 14.8098 21.536 13.442 22.5544C13.3281 22.6386 13.213 22.7215 13.097 22.8029L13.076 22.8168L13.07 22.8217L13.068 22.8227L12.5 23.2109ZM12.5 8.14418C11.9696 8.14418 11.4609 8.35286 11.0858 8.7243C10.7107 9.09574 10.5 9.59952 10.5 10.1248C10.5 10.6501 10.7107 11.1539 11.0858 11.5254C11.4609 11.8968 11.9696 12.1055 12.5 12.1055C13.0304 12.1055 13.5391 11.8968 13.9142 11.5254C14.2893 11.1539 14.5 10.6501 14.5 10.1248C14.5 9.59952 14.2893 9.09574 13.9142 8.7243C13.5391 8.35286 13.0304 8.14418 12.5 8.14418ZM8.5 10.1248C8.5 9.07423 8.92143 8.06666 9.67157 7.32377C10.4217 6.58089 11.4391 6.16354 12.5 6.16354C13.5609 6.16354 14.5783 6.58089 15.3284 7.32377C16.0786 8.06666 16.5 9.07423 16.5 10.1248C16.5 11.1754 16.0786 12.183 15.3284 12.9259C14.5783 13.6688 13.5609 14.0861 12.5 14.0861C11.4391 14.0861 10.4217 13.6688 9.67157 12.9259C8.92143 12.183 8.5 11.1754 8.5 10.1248Z"
                                    fill="#6E8535"
                                />
                            </svg>

                            <span className="max-w-[400px] text-start text-[15.5px] font-normal text-[#000] 4xl:text-[17px]">
                                {i18n.language === 'en' ? business_address_en : business_address_ar}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
