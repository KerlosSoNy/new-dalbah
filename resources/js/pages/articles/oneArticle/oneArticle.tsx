import RelatedArticlesComponent from "@/components/articals/relatedArticlesComponent";
import ShareComponent from "@/components/articals/shareComponent";
import HomeLayout from "@/layouts/HomeLayout";
import { Head, usePage } from "@inertiajs/react";
import { useState } from "react";
import { useTranslation } from "react-i18next";


type Article = {
    author: string;
    category: {
        name: string;
        slug: string;
    };
    content: {
        content_details: any[],
        language: string
    };
    id: number;
    is_featured: boolean;
    is_popular: boolean;
    main_image: string;
    short_description: string;
    slug: string;
    title: string;
    published_at: string;
    reading_time: number;
    views: number;
};

export default function OneArticle() {
    const { t, i18n } = useTranslation('', { keyPrefix: 'articles' })

    const page: any = usePage()
    const [article] = useState<Article>(page?.props?.article?.data)
    const [articles] = useState<Article[]>(page?.props?.related_articles?.data)

    const shareArticle = (platform: string) => {
        const articleUrl = `${window.location.origin}/articles/${article.slug}/show`;
        const shareText = `${article.title} - ${article.short_description}`;

        switch (platform) {
            case 'facebook':
                window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(articleUrl)}`, '_blank');
                break;
            case 'x':
                window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(shareText)}&url=${encodeURIComponent(articleUrl)}`, '_blank');
                break;
            case 'linkedin':
                window.open(
                    `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(articleUrl)}`,
                    '_blank'
                );
                break;
            case 'whatsapp':
                window.open(`https://wa.me/?text=${encodeURIComponent(shareText + ' ' + articleUrl)}`, '_blank');
                break;
            default:
                break;
        }
    };

    const social = [
        {
            platform: 'x',
            name: t(`share.twitter`),
            icon: <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clipPath="url(#clip0_626_9875)">
                    <path fillRule="evenodd" clipRule="evenodd" d="M19.3273 5.38594C19.2307 5.15237 19.0028 5.00005 18.75 5H16.3727C15.6966 3.84977 14.467 3.13816 13.1328 3.125C12.1456 3.11205 11.195 3.49795 10.4961 4.19531C9.77683 4.90115 9.37264 5.86726 9.375 6.875V7.35078C6.22969 6.52109 3.65703 3.9625 3.62969 3.93516C3.45849 3.76244 3.20265 3.70471 2.97387 3.78717C2.7451 3.86963 2.58492 4.07731 2.56328 4.31953C2.22656 8.05313 3.31094 10.5516 4.28203 11.9898C4.75553 12.7009 5.33155 13.338 5.99141 13.8805C4.80156 15.25 2.92813 15.9695 2.90781 15.9773C2.72915 16.0443 2.59083 16.1891 2.53224 16.3707C2.47364 16.5523 2.50119 16.7506 2.60703 16.9094C2.66563 16.9969 2.9 17.3039 3.47266 17.5906C4.18047 17.9453 5.11562 18.125 6.25 18.125C11.7711 18.125 16.3844 13.8734 16.8555 8.40312L19.1922 6.06719C19.3709 5.88834 19.4242 5.61946 19.3273 5.38594ZM15.8117 7.68359C15.7046 7.79101 15.6401 7.93374 15.6305 8.08516C15.3125 13.0141 11.1938 16.875 6.25 16.875C5.425 16.875 4.84375 16.7656 4.43594 16.6344C5.33516 16.1461 6.58906 15.3063 7.39531 14.0969C7.49096 13.9531 7.52289 13.7762 7.48352 13.6081C7.44416 13.44 7.33702 13.2957 7.1875 13.2094C7.15078 13.1883 3.75703 11.1516 3.75 5.70937C5 6.725 7.28516 8.30078 9.89609 8.73984C10.0772 8.77038 10.2626 8.7197 10.403 8.60128C10.5434 8.48285 10.6246 8.30867 10.625 8.125V6.875C10.6236 6.20146 10.894 5.55585 11.375 5.08437C11.8361 4.62238 12.4645 4.36653 13.1172 4.375C14.1062 4.3875 15.0305 4.99062 15.4172 5.87578C15.5168 6.10319 15.7416 6.25007 15.9898 6.25H17.2398L15.8117 7.68359Z" fill="#6B7280" />
                </g>
                <defs>
                    <clipPath id="clip0_626_9875">
                        <rect width="20" height="20" fill="white" />
                    </clipPath>
                </defs>
            </svg>
        },
        {
            platform: 'facebook',
            name: t(`share.facebook`),
            icon: <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clipPath="url(#clip0_626_9867)">
                    <path fillRule="evenodd" clipRule="evenodd" d="M10 1.875C5.51269 1.875 1.875 5.51269 1.875 10C1.875 14.4873 5.51269 18.125 10 18.125C14.4873 18.125 18.125 14.4873 18.125 10C18.1203 5.51465 14.4853 1.87974 10 1.875ZM10.625 16.8461V11.875H12.5C12.8452 11.875 13.125 11.5952 13.125 11.25C13.125 10.9048 12.8452 10.625 12.5 10.625H10.625V8.75C10.625 8.05964 11.1846 7.5 11.875 7.5H13.125C13.4702 7.5 13.75 7.22018 13.75 6.875C13.75 6.52982 13.4702 6.25 13.125 6.25H11.875C10.4943 6.25 9.375 7.36929 9.375 8.75V10.625H7.5C7.15482 10.625 6.875 10.9048 6.875 11.25C6.875 11.5952 7.15482 11.875 7.5 11.875H9.375V16.8461C5.7149 16.512 2.96489 13.3582 3.13212 9.68674C3.29935 6.01523 6.32468 3.12456 10 3.12456C13.6753 3.12456 16.7006 6.01523 16.8679 9.68674C17.0351 13.3582 14.2851 16.512 10.625 16.8461Z" fill="#6B7280" />
                </g>
                <defs>
                    <clipPath id="clip0_626_9867">
                        <rect width="20" height="20" fill="white" />
                    </clipPath>
                </defs>
            </svg>
        },
        {
            platform: 'linkedin',
            name: t(`share.linkedin`),
            icon: <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clipPath="url(#clip0_626_9859)">
                    <path fillRule="evenodd" clipRule="evenodd" d="M16.875 1.875H3.125C2.43464 1.875 1.875 2.43464 1.875 3.125V16.875C1.875 17.5654 2.43464 18.125 3.125 18.125H16.875C17.5654 18.125 18.125 17.5654 18.125 16.875V3.125C18.125 2.43464 17.5654 1.875 16.875 1.875ZM16.875 16.875H3.125V3.125H16.875V16.875ZM7.5 8.75V13.75C7.5 14.0952 7.22018 14.375 6.875 14.375C6.52982 14.375 6.25 14.0952 6.25 13.75V8.75C6.25 8.40482 6.52982 8.125 6.875 8.125C7.22018 8.125 7.5 8.40482 7.5 8.75ZM14.375 10.9375V13.75C14.375 14.0952 14.0952 14.375 13.75 14.375C13.4048 14.375 13.125 14.0952 13.125 13.75V10.9375C13.125 10.0746 12.4254 9.375 11.5625 9.375C10.6996 9.375 10 10.0746 10 10.9375V13.75C10 14.0952 9.72018 14.375 9.375 14.375C9.02982 14.375 8.75 14.0952 8.75 13.75V8.75C8.75161 8.43313 8.9901 8.1676 9.30498 8.1321C9.61986 8.0966 9.91148 8.30237 9.98359 8.61094C10.8452 8.02645 11.9592 7.96576 12.8792 8.45317C13.7992 8.94059 14.3747 9.89636 14.375 10.9375ZM7.8125 6.5625C7.8125 7.08027 7.39277 7.5 6.875 7.5C6.35723 7.5 5.9375 7.08027 5.9375 6.5625C5.9375 6.04473 6.35723 5.625 6.875 5.625C7.39277 5.625 7.8125 6.04473 7.8125 6.5625Z" fill="#6B7280" />
                </g>
                <defs>
                    <clipPath id="clip0_626_9859">
                        <rect width="20" height="20" fill="white" />
                    </clipPath>
                </defs>
            </svg>
        },
        {
            platform: 'whatsapp',
            name: t(`share.whatsapp`),
            icon: <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clipPath="url(#clip0_626_9851)">
                    <path fillRule="evenodd" clipRule="evenodd" d="M14.6547 11.3156L12.1547 10.0656C11.9544 9.96581 11.716 9.98071 11.5297 10.1047L10.382 10.8703C9.8552 10.5807 9.42165 10.1471 9.13203 9.62031L9.89766 8.47266C10.0216 8.28634 10.0365 8.04796 9.93672 7.84766L8.68672 5.34766C8.58102 5.1342 8.36319 4.99938 8.125 5C6.39911 5 5 6.39911 5 8.125C5.00431 11.9202 8.07983 14.9957 11.875 15C13.6009 15 15 13.6009 15 11.875C15.0002 11.6382 14.8665 11.4216 14.6547 11.3156ZM11.875 13.75C8.76983 13.7466 6.25344 11.2302 6.25 8.125C6.24975 7.23112 6.88054 6.46136 7.75703 6.28594L8.65391 8.08281L7.89062 9.21875C7.77479 9.39251 7.75339 9.61265 7.83359 9.80547C8.28077 10.8683 9.12626 11.7138 10.1891 12.1609C10.3825 12.2447 10.6052 12.2253 10.7812 12.1094L11.9227 11.3484L13.7195 12.2453C13.5427 13.1229 12.7702 13.7531 11.875 13.75ZM10 1.875C7.14664 1.87438 4.50207 3.37055 3.03295 5.81664C1.56382 8.26273 1.48548 11.3002 2.82656 13.8188L1.93984 16.4789C1.79004 16.9281 1.90692 17.4234 2.24176 17.7582C2.57659 18.0931 3.07189 18.21 3.52109 18.0602L6.18125 17.1734C9.16615 18.761 12.8222 18.3344 15.3614 16.1021C17.9005 13.8698 18.7919 10.2985 17.5997 7.13486C16.4075 3.97119 13.3808 1.87639 10 1.875ZM10 16.875C8.79139 16.8758 7.60398 16.5575 6.55781 15.9523C6.40287 15.8625 6.21682 15.8434 6.04688 15.9L3.125 16.875L4.09922 13.9531C4.15603 13.7833 4.13725 13.5972 4.04766 13.4422C2.4895 10.7483 2.93527 7.34366 5.13444 5.14171C7.33361 2.93976 10.7377 2.48969 13.4335 4.04444C16.1294 5.59919 17.4447 8.77098 16.6402 11.7773C15.8357 14.7835 13.1121 16.8745 10 16.875Z" fill="#6B7280" />
                </g>
                <defs>
                    <clipPath id="clip0_626_9851">
                        <rect width="20" height="20" fill="white" />
                    </clipPath>
                </defs>
            </svg>
        }
    ]
    return (
        <HomeLayout>
            <Head>
                <title>{article.title}</title>
                <meta property="og:title" content={`${article.title} | Your Site Name`} />
                <meta property="og:description" content={article.short_description} />
                <meta property="og:url" content={`${window.location.origin}/articles/${article.slug}/show`} />
                <meta property="og:type" content="article" />
                <meta property="og:image" content={article.main_image || "/images/logos/favicon.ico"} />
                <meta property="og:image:width" content="1200" />
                <meta property="og:image:height" content="630" />
                <meta property="article:author" content={article.author} />
                <meta property="article:published_time" content={article.published_at} />
                <meta property="article:section" content={article.category.name} />
            </Head>
            <div className='flex flex-col bg-[#FEFFFE]'>
                <div className='w-full h-[450px] md:h-[564px] xl:h-[774px] pt-[30px] xl:pt-[100px] relative flex flex-col ju items-start  justify-center ps-[32px] md:ps-[52px] xl:ps-[100px] pe-[32px]'>
                    <img src="/images/backgrounds/oneArticleBannar.png" alt="Background" className='w-full h-full absolute top-0 left-0 object-cover' />
                    <div className="absolute top-0 left-0 w-full h-full bg-gradient-to-tr from-[#000]/70 via-[#000]/60 to-[#000]/50" />
                    <div className="flex flex-row items-center md:-mt-2 xl:-mt-20">
                        <div className=' bg-[#A1CC39] w-2 md:w-[12px] h-2 md:h-[12px]  rotate-45' />
                        <span className="relative text-white font-bold text-[14px] md:text-[20px] ms-2 md:ms-[15px]">{article.category.name}</span>
                    </div>
                    <span className='line-clamp-2 text-[26px] md:text-[42px] lg:text-[52px] xl:text-[62px] 2xl:text-[76px] text-white z-2 leading-[40px] md:leading-[82px] lg:leading-[100px] 2xl:leading-[122px] mt-[10px] 2xl:mt-[15px]'>{article.title}</span>
                    <span className='text-[13px] leading-[200%] md:text-[16px] text-white max-w-[1174px] mt-[10px] 2xl:mt-[12px] line-clamp-3 z-2'>{article.short_description}</span>
                    <div className='flex flex-row items-center gap-[20px] mt-[30px] z-3'>
                        {article?.is_popular && <div className='relative text-white text-[14px] xl:text-[16px] rounded-full px-3 flex items-center h-[28px] xl:h-[35px] bg-[#805433]'>
                            <div className='absolute bg-[#A1CC39] w-2 xl:w-[12px] h-[8px] xl:h-[12px] start-[-7px] top-1/2 -translate-y-1/2 rotate-45' />
                            {t(`articleCard.badges.mostRead`)}
                        </div>}
                        {article?.is_featured && <div className='relative text-white text-[14px] xl:text-[16px] rounded-full px-3 flex items-center h-[28px] xl:h-[35px] bg-[#4B91EC]'>
                            {article?.is_popular &&
                                <>
                                    <div className='absolute bg-[#A1CC39] w-2 xl:w-[12px] h-[8px] xl:h-[12px] start-[-7px] top-1/2 -translate-y-1/2 rotate-45' />
                                    <div className='w-[20px] h-[2px] absolute bg-[#A1CC39] top-1/2 -translate-y-1/2 -start-5' />
                                </>
                            }
                            {t(`articleCard.badges.featured`)}
                        </div>}
                    </div>
                </div>
            </div>
            <div className='w-full min-h-fit overflow-hidden relative z-2 flex flex-col rounded-t-[30px] md:rounded-t-[55px] bg-[#FEFFFE] -mt-[80px] pt-[30px] md:pt-[50px] pb-[60px] xl:pb-[116px] px-[20px] md:px-[40px] xl:px-[70px] 2xl:px-[100px]'>
                <img src="/images/backgrounds/oneArticles.png" alt="" className='max-h-[2096px] w-full absolute top-0 left-0 object-cover' />
                <div className="flex flex-col z-2">
                    <div className="flex flex-row items-center justify-between mb-[40px] lg:mb-[53px]">
                        <div className='flex flex-row items-center gap-[18px] bg-[#D9EBB0] px-[20px] rounded-[18px] h-[40px] md:h-[50px]'>
                            <div className='flex flex-row items-center gap-2'>
                                <span className='text-[13px] md:text-[17px] text-[#6B7280]'>{article.views}</span>
                                <svg className="w-4 md:w-6 h-4 md:h-6" width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21.544 11.545C21.848 11.9713 22 12.1845 22 12.5C22 12.8155 21.848 13.0287 21.544 13.455C20.1779 15.3706 16.6892 19.5 12 19.5C7.31078 19.5 3.8221 15.3706 2.45604 13.455C2.15201 13.0287 2 12.8155 2 12.5C2 12.1845 2.15201 11.9713 2.45604 11.545C3.8221 9.62944 7.31078 5.5 12 5.5C16.6892 5.5 20.1779 9.62944 21.544 11.545Z" stroke="#6B7280" strokeWidth="1.5" />
                                    <path d="M15 12.5C15 10.8431 13.6569 9.5 12 9.5C10.3431 9.5 9 10.8431 9 12.5C9 14.1569 10.3431 15.5 12 15.5C13.6569 15.5 15 14.1569 15 12.5Z" fill="#FDF8EB" stroke="#6B7280" strokeWidth="1.5" />
                                </svg>
                            </div>
                            <div className='flex flex-row items-center gap-2'>
                                <span className='text-[13px] md:text-[17px] text-[#6B7280]'>{article.reading_time} {t(`articleCard.minutes`)}</span>
                                <svg className="w-4 md:w-6 h-4 md:h-6" width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 22.5C17.5228 22.5 22 18.0228 22 12.5C22 6.97715 17.5228 2.5 12 2.5C6.47715 2.5 2 6.97715 2 12.5C2 18.0228 6.47715 22.5 12 22.5Z" stroke="#6B7280" strokeWidth="1.5" />
                                    <path d="M12 8.5V12.5L14 14.5" stroke="#6B7280" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
                                </svg>
                            </div>
                        </div>
                        <div className='flex flex-row items-center gap-[12px] px-[15px] md:px-[24px] rounded-[25px] h-[40px] md:h-[50px] border border-[#A1CC39]'>
                            <span className='text-[#805433] font-bold text-[13px] md:text-[16px]'>{article.author}</span>
                        </div>
                    </div>
                    {
                        article?.content && article?.content?.content_details?.length > 0 && (
                            article?.content?.content_details?.map((content, index) => {
                                if (content?.type == "title") {
                                    return (
                                        <div key={index} className='flex flex-row items-center gap-[15px] mt-[20px] '>
                                            <div className=' bg-[#6E8535] w-[12px] h-[12px] rotate-45' />
                                            <span className='text-[18px] md:text-[25px] font-bold text-[#6E8535]'>{content?.value}</span>
                                        </div>
                                    )
                                } else if (content?.type == 'list') {
                                    return (
                                        <ol key={index} className=' mt-[25px] lg:mt-[60px]  gap-1 md:gap-[10px] flex flex-col bg-[#FAF6F6] rounded-[22px] p-4 lg:p-5'>
                                            {
                                                content?.value?.map((item: string, index: number) => {
                                                    return (
                                                        <li key={index + 10} className='flex flex-row items-start gap-[15px]'>
                                                            <div className='w-1 h-1 bg-[#805433] dark:bg-[#805433] rounded-full shrink-0 mt-2 md:mt-4 lg:mt-6' />
                                                            <span className='text-[12px] md:text-[24px] text-[#805433] leading-[22px] md:leading-[40px] lg:leading-[50px]'>{item}</span>
                                                        </li>
                                                    )
                                                })
                                            }
                                        </ol>)
                                } else if (content?.type == 'image') {
                                    return (
                                        <div key={index} className='w-full h-fit relative mt-[30px]'>
                                            <div className='bg-black/20 w-full h-full absolute top-0 rounded-[16px]' />
                                            <img src="https://images.unsplash.com/photo-1485965089147-0f655dcf01b0?q=80&w=2166&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Image-01" className=' w-full h-[400px] rounded-[16px] object-cover ' />
                                        </div>
                                    )
                                } else if (content?.type == 'text') {
                                    return (
                                        <span key={index} className=" text-[13px] md:text-[22px] 2xl:text-[24px] text-[#805433] line-clamp-[7] leading-[30px] md:leading-[44px]">{content?.value}</span>

                                    )
                                } else if (content?.type == 'quote') {
                                    return (
                                        <div key={index} className='min-h-[100px] md:min-h-[152px] border-[1px] border-[#A1CC39] py-3 md:py-5 mt-[20px] md:mt-[30px] ps-[55px] md:ps-[84px] pe-[60px] md:pe-[105px] xl:ps-[74px] xl:pe-[73px] text-[12px] md:text-[18px] text-[#374151]  leading-[25px] md:leading-[33px] rounded-[28px] overflow-hidden flex items-center justify-center relative'>
                                            <img src="/images/backgrounds/qouteImage.png" alt="Background" className="absolute top-0 left-0 w-full h-full object-contain 2xl:object-cover" />
                                            <span className='text-[10px] md:text-[20px] max-w-[718px] text-center text-[#6B7280]  leading-[25px] md:leading-[33px] line-clamp-2 z-2'>{content?.value}</span>
                                        </div>
                                    )
                                }
                            })
                        )
                    }
                    {/* Main Title */}
                    {/* <span className="text-[#805433] text-[24px] md:text-[32px] font-bold">النجارة الرقمية (العنوان الرئيسي )</span> */}
                    {/* Div with Image */}
                    {/* <div className="flex flex-col lg:flex-row items-center gap-10 mt-10">
                        <img src="https://images.unsplash.com/photo-1485965089147-0f655dcf01b0?q=80&w=2166&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Imaeg" className="h-[307px] w-full lg:w-[350px] object-cover xl:w-[507px] rounded-[28px]" />
                        <span className=" text-[13px] md:text-[22px] 2xl:text-[24px] text-[#805433] line-clamp-[7] leading-[30px] md:leading-[44px]">يشهد قطاع النجارة العالمية تحولًا واسعًا مع اعتماد تقنيات حديثة وأساليب إنتاج مبتكرة تجمع بين الخبرة التقليدية والتكنولوجيا الرقمية. فقد أصبح التركيز على الاستدامة والجودة مطلبًا أساسيًا، مما دفع الشركات العالمية إلى الاستثمار في الآلات المتطورة، والتصميم ثلاثي الأبعاد، وسلاسل التوريد الذكية. هذا التوجه لا يقتصر فقط على زيادة الإنتاجية وخفض التكاليف، بل يساهم أيضًا في خلق منتجات خشبية أكثر دقة وجاذبية.</span>
                    </div> */}
                    {/* <ol className=' mt-[25px] lg:mt-[60px]  gap-1 md:gap-[10px] flex flex-col bg-[#FAF6F6] rounded-[22px] p-4 lg:p-5'>
                        {
                            [1, 2, 3, 4].map((_, index: number) => {
                                return (
                                    <li key={index} className='flex flex-row items-start gap-[15px]'>
                                        <span className='text-[12px] md:text-[24px] text-[#805433] dark:text-[#D0D0D0] leading-[22px] md:leading-[40px] lg:leading-[50px]'>{index + 1}.</span>
                                        <span className='text-[12px] md:text-[24px] text-[#805433] dark:text-[#D0D0D0] leading-[22px] md:leading-[40px] lg:leading-[50px]'>لات CNC الذكية: دقة أعلى، سرعة إنتاج، وتقليل نسبة الأخطاء.</span>
                                    </li>
                                )
                            })
                        }
                    </ol> */}




                    {/* Share */}
                    <ShareComponent social={social} shareArticle={shareArticle} />

                    {/* Articles */}
                    {articles?.length > 0 &&
                        <RelatedArticlesComponent articles={articles} t={t} i18n={i18n} />
                    }
                </div>
            </div>
        </HomeLayout >
    )
}

export function formatDate(dateString: string, lng: string): string {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat(lng, {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    })?.format(date);
}
