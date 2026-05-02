import HomeLayout from '@/layouts/HomeLayout';
import { divideText } from '@/lib/functions/textDivider';
import { Link, router, usePage } from '@inertiajs/react';
import React from 'react';
import { useTranslation } from 'react-i18next';

export default function Articles() {
    const { t, i18n } = useTranslation('', { keyPrefix: 'articles' });

    const categories: any = usePage()?.props?.categories;
    const articles: any = usePage()?.props?.articles;
    const slug: any = usePage<any>()?.props?.selected_category?.data?.slug || null;
    const [choosen, setChoosen] = React.useState<string | null>(slug || null);


    function handleChangeCategory(cate: string) {
        if (cate === 'all') {
            router.get(`/articles`),
            {
                preserveScroll: true,
            };
        } else {
            router.get(`/articles/category/${cate}`),
            {
                preserveScroll: true,
            };
        }
    }

    const page = usePage<any>();
    const bannerSection = page?.props?.contents?.data?.find((content: any) => content.section_key === 'banner') || null;

    return (
        <HomeLayout>
            <div className="flex flex-col bg-[#FDF8EB]">
                <div className="relative flex h-[774px] w-full flex-col items-start justify-center ps-[35px] pe-[32px] 2xl:ps-[100px]">
                    <img src="/images/backgrounds/articlesBannar.png" alt="Background" className="absolute top-0 left-0 h-full w-full object-cover" />
                    <span className="z-2 mx-auto -mt-14 text-center text-[36px] leading-[150%] text-white md:text-[52px] md:leading-[122px] lg:mx-0 lg:text-start 2xl:text-[76px]">
                        <mark className="bg-[#CCAA5A]/10 text-white">{divideText(bannerSection?.banner?.title, 3, { preserveWords: true, trim: true })[0]}</mark> -{' '}
                        <mark className="bg-[#CCAA5A]/10 text-white">{divideText(bannerSection?.banner?.title, 3, { preserveWords: true, trim: true })[1]}</mark> {divideText(bannerSection?.banner?.title, 3, { preserveWords: true, trim: true })[2]}
                    </span>
                    <span className="z-2 mt-[32px] max-w-[1174px] text-center text-[16px] text-white lg:text-start">{bannerSection?.banner?.description}</span>
                </div>
                <div className="relative z-2 -mt-[80px] flex min-h-fit w-full flex-col overflow-hidden rounded-t-[55px] bg-[#FDF8EB] px-[10px] pt-[30px] pb-[60px] md:px-[35px] md:pt-[70px] 2xl:px-[100px]">
                    <img src="/images/backgrounds/articles.png" alt="" className="absolute top-0 left-0 max-h-[2096px] object-cover" />
                    <div className="z-2 flex flex-col items-center justify-between xl:flex-row">
                        <div
                            className={`flex flex-col text-center xl:text-start ${i18n.language === 'ar' ? 'max-w-full xl:max-w-[550px]' : 'max-w-[900px]'}`}
                        >
                            <span className="text-[52px] font-bold text-black xl:text-[76px]">
                                <span className="text-[#484745]">{t(`section.title`)}</span> {t(`section.about`)}{' '}
                                <span className="text-[#805433]">{t(`section.woodWorld`)}</span>
                            </span>
                            <span className="mt-7 text-[20px] text-[#525252]">{t(`section.subtitle`)}</span>
                        </div>
                        <img
                            src="https://images.unsplash.com/photo-1634672652995-ee7525bce595?q=80&w=1742&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            alt=""
                            className="mt-8 h-[255px] w-full rounded-[12px] object-cover lg:w-[451px]"
                        />
                    </div>
                    <div className="z-2 mx-auto mt-[55px] flex max-w-full flex-row items-center gap-3 overflow-x-auto">
                        <button
                            type="button"
                            onClick={() => {
                                handleChangeCategory('all');
                                setChoosen(null);
                            }}
                            className={`flex h-[38px] items-center justify-center rounded-full border-[1px] px-[30px] text-[11px] text-nowrap 2xl:h-[45px] 2xl:px-[26px] 2xl:text-[13px] 3xl:h-[53px] 3xl:text-[16px] ${choosen === null ? '  border-[#805433] bg-[#805433] text-[#F8F0DC]' : 'border-[#805433] bg-transparent text-[#805433]'}`}
                        >
                            {t(`categories.all`)}
                        </button>
                        {categories.data?.map((item: any) => (
                            <button
                                key={item.slug}
                                title={item.name}
                                type="button"
                                onClick={() => {
                                    handleChangeCategory(item.slug);
                                    setChoosen(item.slug);
                                }}
                                className={`flex h-[38px] items-center justify-center rounded-full border-[1px] px-[30px] text-[11px] text-nowrap 2xl:h-[45px] 2xl:px-[26px] 2xl:text-[13px] 3xl:h-[53px] 3xl:text-[16px] ${choosen === item.slug ? ' border-[#805433] bg-[#805433] text-[#F8F0DC]' : 'border-[#805433] bg-transparent text-[#805433]'}`}
                            >
                                {item?.name}
                            </button>
                        ))}
                    </div>
                    <div className="z-2 mt-[55px] grid grid-cols-1 gap-x-[13px] gap-y-6 lg:grid-cols-2 2xl:grid-cols-3">
                        {articles.data?.map((item: any, index: number) =>
                            // If Index == 0  show article card with big image
                            index === 0 ? (
                                <Link key={index} href={`/articles/${item.slug}`} className="flex flex-col rounded-[24px] relative bg-white p-2.5 lg:col-span-2 w-full">
                                    <img
                                        src="https://images.unsplash.com/photo-1561458338-60c444223320?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                                        alt="Product Image"
                                        className="h-[194px] w-full rounded-t-[24px] object-cover"
                                    />
                                    <div className="flex h-full flex-col justify-between px-[18px] py-[14px] w-full">
                                        <div className="flex flex-col">
                                            <span className="text-[24px] font-bold text-[#805433]">{item?.title}</span>
                                            <span className="mt-[16px] text-[20px] text-[#805433]">{item?.short_description}</span>
                                        </div>
                                        <div className="mt-[22px] flex flex-row items-center justify-between py-2 w-full">
                                            <div className="flex flex-row items-center gap-[18px]">
                                                <div className="flex flex-row items-center gap-2">
                                                    <span className="text-[17px] text-[#6B7280]">{item.views}</span>
                                                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M21.544 11.545C21.848 11.9713 22 12.1845 22 12.5C22 12.8155 21.848 13.0287 21.544 13.455C20.1779 15.3706 16.6892 19.5 12 19.5C7.31078 19.5 3.8221 15.3706 2.45604 13.455C2.15201 13.0287 2 12.8155 2 12.5C2 12.1845 2.15201 11.9713 2.45604 11.545C3.8221 9.62944 7.31078 5.5 12 5.5C16.6892 5.5 20.1779 9.62944 21.544 11.545Z"
                                                            stroke="#6B7280"
                                                            strokeWidth="1.5"
                                                        />
                                                        <path
                                                            d="M15 12.5C15 10.8431 13.6569 9.5 12 9.5C10.3431 9.5 9 10.8431 9 12.5C9 14.1569 10.3431 15.5 12 15.5C13.6569 15.5 15 14.1569 15 12.5Z"
                                                            fill="#FDF8EB"
                                                            stroke="#6B7280"
                                                            strokeWidth="1.5"
                                                        />
                                                    </svg>
                                                </div>
                                                <div className="flex flex-row items-center gap-2">
                                                    <span className="text-[17px] text-[#6B7280]">{item.reading_time} {t(`articleCard.minutes`)}</span>
                                                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M12 22.5C17.5228 22.5 22 18.0228 22 12.5C22 6.97715 17.5228 2.5 12 2.5C6.47715 2.5 2 6.97715 2 12.5C2 18.0228 6.47715 22.5 12 22.5Z"
                                                            stroke="#6B7280"
                                                            strokeWidth="1.5"
                                                        />
                                                        <path
                                                            d="M12 8.5V12.5L14 14.5"
                                                            stroke="#6B7280"
                                                            strokeWidth="1.5"
                                                            strokeLinecap="round"
                                                            strokeLinejoin="round"
                                                        />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div className="flex flex-row items-center gap-[12px]">
                                                <span className="text-[16px] font-bold text-[#805433]">{item.author}</span>
                                            </div>
                                        </div>
                                        <div className="flex h-[41px] items-center bg-[#F9F9F9] px-[16px] text-[16px] text-[#919192] w-full">
                                            {formatDate(item?.published_at, i18n.language)}
                                        </div>
                                        <div className="absolute start-[27px] top-[27px] z-3 flex flex-row items-center gap-[20px]">
                                            {item?.is_popular && <div className="relative flex h-[35px] items-center rounded-full bg-[#805433] px-3 text-[16px] text-white">
                                                <div className="absolute start-[-7px] top-1/2 h-[12px] w-[12px] -translate-y-1/2 rotate-45 bg-[#A1CC39]" />
                                                {t(`articleCard.badges.mostRead`)}
                                            </div>}
                                            {item?.is_featured && <div className="relative flex h-[35px] items-center rounded-full bg-[#4B91EC] px-3 text-[16px] text-white">
                                                {item?.is_popular &&
                                                    <>
                                                        <div className="absolute start-[-7px] top-1/2 h-[12px] w-[12px] -translate-y-1/2 rotate-45 bg-[#A1CC39]" />
                                                        <div className="absolute -start-5 top-1/2 h-[2px] w-[20px] -translate-y-1/2 bg-[#A1CC39]" />
                                                    </>
                                                }
                                                {t(`articleCard.badges.featured`)}
                                            </div>}
                                        </div>
                                    </div>
                                </Link>
                            ) : (
                                <Link
                                    href={`/articles/${item.slug}`}
                                    key={index}
                                    className="relative flex flex-col rounded-[24px] bg-white p-2.5 shadow-[13px_9px_38px_-9px_rgba(208,216,188,0.25)]"
                                >
                                    <img
                                        src="https://images.unsplash.com/photo-1561458338-60c444223320?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                                        alt="Product Image"
                                        className="h-[194px] w-full rounded-t-[24px] object-cover"
                                    />
                                    <div className="flex h-full flex-col justify-between px-[8px] py-[14px] md:px-[18px]">
                                        <div className="flex flex-col">
                                            <span className="text-[20px] font-bold text-[#805433]">{item.title}</span>
                                            <span className="mt-[16px] text-[16px] text-[#805433]">{item?.short_description}</span>
                                        </div>
                                        <div className="mt-[22px] flex flex-row items-center justify-between py-2">
                                            <div className="flex flex-row items-center gap-[18px]">
                                                <div className="flex flex-row items-center gap-2">
                                                    <span className="text-[17px] text-[#6B7280]">{item.views}</span>
                                                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M21.544 11.545C21.848 11.9713 22 12.1845 22 12.5C22 12.8155 21.848 13.0287 21.544 13.455C20.1779 15.3706 16.6892 19.5 12 19.5C7.31078 19.5 3.8221 15.3706 2.45604 13.455C2.15201 13.0287 2 12.8155 2 12.5C2 12.1845 2.15201 11.9713 2.45604 11.545C3.8221 9.62944 7.31078 5.5 12 5.5C16.6892 5.5 20.1779 9.62944 21.544 11.545Z"
                                                            stroke="#6B7280"
                                                            strokeWidth="1.5"
                                                        />
                                                        <path
                                                            d="M15 12.5C15 10.8431 13.6569 9.5 12 9.5C10.3431 9.5 9 10.8431 9 12.5C9 14.1569 10.3431 15.5 12 15.5C13.6569 15.5 15 14.1569 15 12.5Z"
                                                            fill="#FDF8EB"
                                                            stroke="#6B7280"
                                                            strokeWidth="1.5"
                                                        />
                                                    </svg>
                                                </div>
                                                <div className="flex flex-row items-center gap-2">
                                                    <span className="text-[17px] text-[#6B7280]">
                                                        {item.reading_time} {t(`articleCard.minutes`)}
                                                    </span>
                                                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M12 22.5C17.5228 22.5 22 18.0228 22 12.5C22 6.97715 17.5228 2.5 12 2.5C6.47715 2.5 2 6.97715 2 12.5C2 18.0228 6.47715 22.5 12 22.5Z"
                                                            stroke="#6B7280"
                                                            strokeWidth="1.5"
                                                        />
                                                        <path
                                                            d="M12 8.5V12.5L14 14.5"
                                                            stroke="#6B7280"
                                                            strokeWidth="1.5"
                                                            strokeLinecap="round"
                                                            strokeLinejoin="round"
                                                        />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div className="flex flex-row items-center gap-[12px]">
                                                <span className="text-[16px] font-bold text-[#805433]">{item.author}</span>
                                            </div>
                                        </div>
                                        <div className="flex h-[41px] items-center bg-[#F9F9F9] px-[16px] text-[16px] text-[#919192]">
                                            {formatDate(item?.published_at, i18n.language)}
                                        </div>
                                    </div>
                                    <div className="absolute start-[27px] top-[27px] z-3 flex flex-row items-center gap-[20px]">
                                        {item?.is_popular && <div className="relative flex h-[35px] items-center rounded-full bg-[#805433] px-3 text-[16px] text-white">
                                            <div className="absolute start-[-7px] top-1/2 h-[12px] w-[12px] -translate-y-1/2 rotate-45 bg-[#A1CC39]" />
                                            {t(`articleCard.badges.mostRead`)}
                                        </div>}
                                        {item?.is_featured && <div className="relative flex h-[35px] items-center rounded-full bg-[#4B91EC] px-3 text-[16px] text-white">
                                            {item?.is_popular &&
                                                <>
                                                    <div className="absolute start-[-7px] top-1/2 h-[12px] w-[12px] -translate-y-1/2 rotate-45 bg-[#A1CC39]" />
                                                    <div className="absolute -start-5 top-1/2 h-[2px] w-[20px] -translate-y-1/2 bg-[#A1CC39]" />
                                                </>
                                            }
                                            {t(`articleCard.badges.featured`)}
                                        </div>}
                                    </div>
                                </Link>
                            ),
                        )}
                    </div>
                </div>
            </div>
        </HomeLayout>
    );
}


export function formatDate(dateString: string, lng: string): string {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat(lng, {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    })?.format(date);
}
