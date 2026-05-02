import HomeLayout from '@/layouts/HomeLayout';
import { divideText } from '@/lib/functions/textDivider';
import { Link, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { useTranslation } from 'react-i18next';

export default function Categories() {
    const { t } = useTranslation('', { keyPrefix: 'categories' });
    const array = ['beech', 'pine', 'mdf'];
    const [searchParams, setSearchParams] = useState<any>();

    const page = usePage<any>();
    const categories: any = usePage()?.props?.categories;
    const [filtered, setFiltered] = useState(categories?.data);
    const bannerSection = page?.props?.contents?.data.find((content: any) => content.section_key === 'banner');
    const about_categories = page?.props?.contents?.data.find((content: any) => content.section_key === 'about_categories');


    useEffect(() => {
        if (searchParams === '') {
            setFiltered(categories?.data || []);
        } else {
            setFiltered(categories?.data.filter((category: any) => category.name.includes(searchParams)));
        }
    }, [searchParams]);

    useEffect(() => {
        setFiltered(categories?.data);
    }, [categories]);
    return (
        <HomeLayout>
            <div className="relative flex h-[547px] w-full flex-col justify-center px-[50px] pt-[150px] pb-[90px] xl:h-[647px] 2xl:px-[90px]">
                <img src="/images/backgrounds/category.png" alt="Bg" className="absolute top-0 left-0 h-full w-full object-cover" />
                <div className='w-full h-full absolute top-0 left-0 bg-black/40 z-2' />
                <span className="z-2 text-center text-[32px] text-white md:text-start md:text-[52px] xl:text-[76px]">
                    {divideText(bannerSection?.banner?.title, 2, { preserveWords: true, trim: true })[0]}
                    <br />
                    {divideText(bannerSection?.banner?.title, 2, { preserveWords: true, trim: true })[1]}
                </span>
                <span className="text-whtie z-2 mt-[20px] max-w-[1174px] text-center text-[13px] text-white md:mt-[15px] md:text-start md:text-[16px]">
                    {bannerSection?.banner?.description}
                </span>
            </div>
            <div className="flex w-full flex-col items-center bg-[#FDF8EB] px-[20px] pt-[50px] pb-[110px] md:pt-[85px] lg:px-[92.5px]">
                <span className="text-center text-[28px] text-[#484745] md:text-start md:text-[32px] lg:text-[44px]">
                    <mark className="bg-[#CCAA5A]/10 text-[#805433]">
                        {divideText(about_categories?.about_categories?.title, 3, { preserveWords: true, trim: true })[0]}
                    </mark>{' '}
                    {divideText(about_categories?.about_categories?.title, 3, { preserveWords: true, trim: true })[1]}{' '}
                    <mark className="bg-[#CCAA5A]/10 text-[#805433]">
                        {divideText(about_categories?.about_categories?.title, 3, { preserveWords: true, trim: true })[2]}
                    </mark>
                </span>
                {/* <span className="mt-2 max-w-[789px] text-center text-[14px] text-[#525252] md:mt-5 lg:text-[16px]">
                    {about_categories?.about_categories?.description}
                </span> */}
                <div className="relative z-3 mt-4 flex h-[22px] w-full max-w-[240px] flex-row items-center gap-2 rounded-[6px] bg-[#FDF8EB] px-1.5 outline-[4px] outline-[#805433]/20 sm:mt-[48px] sm:h-[38px] sm:max-w-[507px] sm:gap-3 sm:rounded-[12px] sm:px-3 2xl:h-[48px] 2xl:max-w-[629px] 2xl:px-4 2xl:outline-[5px]">
                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <mask id="mask0_457_1386" style={{ maskType: 'alpha' }} maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="25">
                            <rect y="0.5" width="24" height="24" fill="#64748B" />
                        </mask>
                        <g mask="url(#mask0_457_1386)">
                            <path
                                d="M9.65718 16.8144C7.79659 16.8144 6.22191 16.17 4.93314 14.8812C3.64438 13.5925 3 12.0178 3 10.1572C3 8.29659 3.64438 6.72191 4.93314 5.43314C6.22191 4.14438 7.79659 3.5 9.65718 3.5C11.5178 3.5 13.0925 4.14438 14.3812 5.43314C15.67 6.72191 16.3144 8.29659 16.3144 10.1572C16.3144 10.9083 16.1949 11.6166 15.9559 12.2824C15.7169 12.9481 15.3926 13.537 14.9829 14.0491L20.7184 19.7845C20.9061 19.9723 21 20.2112 21 20.5014C21 20.7916 20.9061 21.0306 20.7184 21.2184C20.5306 21.4061 20.2916 21.5 20.0014 21.5C19.7112 21.5 19.4723 21.4061 19.2845 21.2184L13.5491 15.4829C13.037 15.8926 12.4481 16.2169 11.7824 16.4559C11.1166 16.6949 10.4083 16.8144 9.65718 16.8144ZM9.65718 14.766C10.9374 14.766 12.0256 14.3179 12.9218 13.4218C13.8179 12.5256 14.266 11.4374 14.266 10.1572C14.266 8.87696 13.8179 7.78876 12.9218 6.8926C12.0256 5.99644 10.9374 5.54836 9.65718 5.54836C8.37696 5.54836 7.28876 5.99644 6.3926 6.8926C5.49644 7.78876 5.04836 8.87696 5.04836 10.1572C5.04836 11.4374 5.49644 12.5256 6.3926 13.4218C7.28876 14.3179 8.37696 14.766 9.65718 14.766Z"
                                fill="#64748B"
                            />
                        </g>
                    </svg>

                    <input
                        value={array.find((item: any) => item === searchParams) ? t(`searchOptions.${searchParams}`) : searchParams}
                        onChange={(e) => setSearchParams(e.target.value)}
                        placeholder={t(`searchPlaceholder`)}
                        className="h-full w-full text-[8px] leading-[60px] outline-none sm:text-[14px] 2xl:text-[18px]"
                    />
                </div>
                {/* <div className="relative z-3 mt-3 flex flex-row items-center sm:mt-4">
                    <span className="text-[7px] text-[#37291F] sm:text-[11px] 2xl:text-[14px]">{t(`popularSearches`)}</span>
                    <div className="ms-2 flex flex-row items-center gap-[5px] sm:ms-4 sm:gap-3">
                        {array?.map((item: any, index: any) => {
                            return (
                                <span
                                    key={index}
                                    onClick={() => setSearchParams(item)}
                                    className="flex h-[14px] items-center justify-center rounded-full bg-[#5B5B5B]/5 px-[6px] text-[7px] text-[#8A8A8A] backdrop-blur-[20px] sm:h-[24px] sm:px-[10px] sm:text-[11px] 2xl:h-[45px] 2xl:px-[12px] 2xl:text-[14px]"
                                >
                                    {t(`searchOptions.${item}`)}
                                </span>
                            );
                        })}
                    </div>
                </div> */}
                <div className="mt-[44px] grid w-full grid-cols-1 gap-x-[20px] gap-y-[20px] md:grid-cols-2 lg:gap-y-[50px] xl:grid-cols-3 4xl:grid-cols-4">
                    {filtered.map((category: any, index: any) => {
                        return (
                            <Link
                                href={`/categories/${category.slug}`}
                                key={index}
                                className="relative flex h-[360px] w-full flex-col justify-end rounded-[25px] px-[8px] pb-[8px] lg:h-[460px] lg:px-[13px] lg:pb-[16px]"
                            >
                                {/* <img
                                    src="https://images.unsplash.com/photo-1515446134809-993c501ca304?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                                    alt="Background"
                                    className="absolute top-0 left-0 h-full w-full rounded-[25px] object-cover"
                                /> */}
                                <img
                                    src={category.image}
                                    alt="Background"
                                    className="absolute top-0 left-0 h-full w-full rounded-[25px] object-cover"
                                />
                                <div className="z-2 flex h-fit w-full flex-col rounded-[22px] bg-[#543824]/60 px-[14px] py-[12px] backdrop-blur-[31.3px] md:px-[18px]">
                                    <span className="text-[18px] font-bold text-white lg:text-[24px]">{category.name}</span>
                                    <span className="mt-[8px] line-clamp-3 text-[12px] text-[#F6F6F6] lg:text-[17px]">{category.description}</span>
                                    <div className="mt-[8px] flex flex-row items-center">
                                        <span className="text-[22px] font-bold text-white lg:text-[34px]">{category.products_count}</span>
                                        <span className="ms-[6px] text-[12px] text-white md:ms-[14px] lg:text-[16px]">{t(`card.productsCount`)}</span>
                                    </div>
                                </div>
                                {/* <div className="absolute end-[13px] top-[15px] flex h-[30px] flex-row items-center gap-2 rounded-full bg-[#805433] px-[18px] lg:h-[48px]">
                                    <svg
                                        className="w-[14px] lg:w-[24px]"
                                        width="25"
                                        height="24"
                                        viewBox="0 0 25 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M22.044 11.045C22.348 11.4713 22.5 11.6845 22.5 12C22.5 12.3155 22.348 12.5287 22.044 12.955C20.6779 14.8706 17.1892 19 12.5 19C7.81078 19 4.3221 14.8706 2.95604 12.955C2.65201 12.5287 2.5 12.3155 2.5 12C2.5 11.6845 2.65201 11.4713 2.95604 11.045C4.3221 9.12944 7.81078 5 12.5 5C17.1892 5 20.6779 9.12944 22.044 11.045Z"
                                            stroke="white"
                                            strokeWidth="1.5"
                                        />
                                        <path
                                            d="M15.5 12C15.5 10.3431 14.1569 9 12.5 9C10.8431 9 9.5 10.3431 9.5 12C9.5 13.6569 10.8431 15 12.5 15C14.1569 15 15.5 13.6569 15.5 12Z"
                                            stroke="white"
                                            strokeWidth="1.5"
                                        />
                                    </svg>
                                    <span className="text-[12px] text-[#F6F6F6] lg:text-[20px]">122k</span>
                                </div> */}
                            </Link>
                        );
                    })}
                </div>
            </div>
        </HomeLayout>
    );
}
