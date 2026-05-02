import { formatDate } from '@/pages/articles/articles'
import { Link } from '@inertiajs/react'
import React from 'react'

export default function RelatedArticlesComponent({ articles, t, i18n }: { articles: any, t: any, i18n: any }) {
    return (
        <div className="flex flex-col w-full z-3">
            <div className="flex flex-row items-center gap-[15px]">
                <div className=' bg-[#6E8535] w-[12px] h-[12px]  rotate-45' />
                <span className='text-[18px] md:text-[25px] font-bold text-[#6E8535]'>{t(`relatedArticles`)}</span>
            </div>
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-4 mt-[32px] 2xl:mt-[46px] w-full">
                {articles?.length > 0 &&
                    articles?.map((item: any, index: number) => (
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
                    ))
                }
            </div>
        </div>
    )
}
