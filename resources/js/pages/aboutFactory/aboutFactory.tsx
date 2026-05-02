import SwiperCoverflow from '@/components/swiperWorkFlow/swiperWorkFlow';
import HomeLayout from '@/layouts/HomeLayout';
import { divideText } from '@/lib/functions/textDivider';
import { Link, usePage } from '@inertiajs/react';
import { motion } from 'framer-motion';
import { useEffect, useState } from 'react';
import { useTranslation } from 'react-i18next';

export default function AboutFactory() {
    const [height, setHeight] = useState<number>(window.innerHeight);

    useEffect(() => {
        const handleResize = () => {
            setHeight(window.innerHeight);
        };

        // Listen to changes
        window.addEventListener('resize', handleResize);
        window.addEventListener('orientationchange', handleResize);

        // Cleanup when component unmounts
        return () => {
            window.removeEventListener('resize', handleResize);
            window.removeEventListener('orientationchange', handleResize);
        };
    }, []);
    const { t } = useTranslation();
    const page = usePage<any>();
    const header = page?.props?.contents?.data.find((content: any) => content.section_key === 'page_header');
    const bannerSection = page?.props?.contents?.data.find((content: any) => content.section_key === 'banner');
    const aboutSections = page?.props?.contents?.data.find((content: any) => content.section_key === 'about_factory');
    const manufacturingStages = page?.props?.manufacturing_stages?.data;

    return (
        <HomeLayout>
            <div
                className={`mt-[120px] w-full 2xs:mt-[180px] md:mt-[180px] lg:mt-[110px] ${height >= 810 ? 'xl:!mt-[180px]' : 'xl:!mt-[110px]'} fit:h-[760px] relative mb-6 h-[620px] md:mb-0 lg:h-[700px] 2xl:mt-[50px] 2xl:h-[854px] 2xxl:mt-[80px] 3xl:mt-[160px]`}
            >
                <img src="/images/backgrounds/factoryBg.png" alt="Bg" className="absolute top-0 left-0 h-full max-h-[1050px] w-full" />
                <div className="absolute end-[65px] top-[05px] hidden xl:block">
                    <motion.div
                        animate={{ rotate: 360 }}
                        transition={{ duration: 3, repeat: Infinity, repeatType: 'reverse' }}
                        style={{
                            transformOrigin: '50% 50%',
                        }}
                        className="h-[40px] w-[40px] md:h-[80px] md:w-[80px]"
                    >
                        <svg
                            className="h-[40px] w-[40px] md:h-[80px] md:w-[80px]"
                            width="80"
                            height="80"
                            viewBox="0 0 80 80"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <g opacity="0.88">
                                <path
                                    d="M43.0938 34.04L70.7656 9.62402L46.9688 37.5791L80 39.6436L45.3906 42.4238L69.3379 70.5566L42.9854 47.3047L40.3584 80L38.1338 44.4189L10.1309 69.1279L32.9736 42.292L0 39.6436L34.6602 37.4766L11.5605 10.3389L38.2402 33.8799L40.3584 0L43.0938 34.04Z"
                                    fill="url(#paint0_linear_832_1038)"
                                />
                            </g>
                            <defs>
                                <linearGradient id="paint0_linear_832_1038" x1="40" y1="0" x2="40" y2="80" gradientUnits="userSpaceOnUse">
                                    <stop stopColor="#805433" />
                                    <stop offset="1" stopColor="#1A110A" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </motion.div>

                    <motion.div
                        className="ms-4 -mt-3 h-[40px] w-[40px] md:ms-10 md:-mt-10 md:h-[80px] md:w-[80px]"
                        animate={{ rotate: -360 }}
                        transition={{ duration: 3, repeat: Infinity, repeatType: 'reverse' }}
                        style={{
                            transformOrigin: '50% 50%',
                        }}
                    >
                        <svg
                            className="h-[40px] w-[40px] md:h-[80px] md:w-[80px]"
                            width="80"
                            height="80"
                            viewBox="0 0 80 80"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <g opacity="0.88">
                                <path
                                    d="M43.0938 34.04L70.7656 9.62402L46.9688 37.5791L80 39.6436L45.3906 42.4238L69.3379 70.5566L42.9854 47.3047L40.3584 80L38.1338 44.4189L10.1309 69.1279L32.9736 42.292L0 39.6436L34.6602 37.4766L11.5605 10.3389L38.2402 33.8799L40.3584 0L43.0938 34.04Z"
                                    fill="url(#paint0_linear_832_1048)"
                                />
                            </g>
                            <defs>
                                <linearGradient id="paint0_linear_832_1048" x1="40" y1="0" x2="40" y2="80" gradientUnits="userSpaceOnUse">
                                    <stop stopColor="#A1CC39" />
                                    <stop offset="1" stopColor="#51661D" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </motion.div>
                </div>
                <div className="relative z-2 flex flex-col items-center pb-4 xl:px-5 md:px-0 xl:ms-[50px] xl:items-start ms-[30px] 2xl:ms-[100px] 3xl:ms-[122px] 2xl:-mt-14 3xl:mt-0">
                    <span className="max-w-[700px] text-center text-[32px] leading-[150%] font-bold text-[#805433] md:text-[52px] xl:max-w-full 2xl:text-[76px]">
                        {' '}
                        {divideText(header.page_header?.title, 2, { preserveWords: true, trim: true })[0]}{' '}
                        <span className="bg-gradient-to-r from-[#805433] to-[#A1CC39] bg-clip-text text-transparent">
                            {divideText(header.page_header?.title, 2, { preserveWords: true, trim: true })[1]}{' '}
                        </span>
                    </span>
                    <span className="mt-2.5 max-w-[600px] text-center text-[20px] text-[#37291F] lg:max-w-[750px] xl:text-start 2xl:max-w-[714px]">
                        {' '}
                        {header.page_header?.description}
                    </span>
                </div>
                {bannerSection?.banner?.length > 0 && (
                    <SwiperCoverflow data={bannerSection?.banner ? [...bannerSection.banner, ...bannerSection.banner, ...bannerSection.banner] : []} />
                )}
            </div>
            {/* ABOUT SECTION */}
            {aboutSections?.about_factory && (
                <div className="relative mt-12 lg:mt-10 3xl:mt-24 flex min-h-fit flex-col-reverse items-center justify-center gap-[50px] py-[50px] xl:mt-0 xl:min-h-[663px] xl:flex-row-reverse xl:py-[100px] 2xl:gap-[50px] 3xl:gap-[148px] 3xl:ps-[312px] 3xl:pe-[145px]">
                    <img
                        src="/images/backgrounds/secondFactoryBg.png"
                        alt="background"
                        className="absolute top-0 left-0 hidden h-full w-full object-cover opacity-70 xl:block"
                    />
                    <div className="absolute top-0 left-0 h-full w-full bg-gradient-to-t from-[#FFFBEE] to-white/0 to-[24%] object-cover" />
                    <div className="z-2 flex max-w-[600px] flex-col px-[20px] 2xl:max-w-none">
                        <span className="relative z-2 ms-[10px] flex h-[40px] w-fit items-center rounded-full bg-[#805433] px-4 text-[16px] text-white md:ms-[25px] md:h-[55px] md:px-6 md:text-[26px]">
                            {t('aboutFactory.about')}
                            <div className="absolute -start-[5px] top-[50%] h-[10px] w-[10px] -translate-y-1/2 rotate-[45deg] bg-[#A1CC39] md:-start-[7px] md:h-[14px] md:w-[14px]" />
                        </span>
                        <motion.span
                            initial={{ opacity: 0, translateX: -100 }}
                            whileInView={{ opacity: 1, translateX: 0 }}
                            transition={{ duration: 1 }}
                            className="mt-[30px] max-w-[600px] text-[16px] leading-[180%] text-[#000000] md:text-[36px] 3xl:text-[44px]"
                        >
                            {divideText(aboutSections?.about_factory?.title, 4, { preserveWords: true, trim: true })[0]}{' '}
                            <mark className="bg-[#8EB531]/10 text-[#8EB531]">
                                {divideText(aboutSections?.about_factory?.title, 4, { preserveWords: true, trim: true })[1]}{' '}
                            </mark>
                            {divideText(aboutSections?.about_factory?.title, 4, { preserveWords: true, trim: true })[2]}{' '}
                            <mark className="mark-main">
                                {divideText(aboutSections?.about_factory?.title, 4, { preserveWords: true, trim: true })[3]}{' '}
                            </mark>
                        </motion.span>
                        <motion.div
                            initial={{ opacity: 0, translateY: 100 }}
                            whileInView={{ opacity: 1, translateY: 0 }}
                            transition={{ duration: 1 }}
                            className="mt-[30px] flex max-w-[559px] flex-col leading-[140%] md:mt-[50px] md:leading-[40px] 3xl:mt-[30px] 3xl:max-w-[775px] 3xl:leading-[35px]"
                        >
                            <span className="text-[14px] text-[#525252] md:text-[18px] 3xl:text-[16px]">{aboutSections?.about_factory?.description}</span>
                        </motion.div>
                    </div>
                    <motion.div
                        initial={{ opacity: 0, translateX: -100 }}
                        whileInView={{ opacity: 1, translateX: 0 }}
                        transition={{ duration: 1 }}
                        className="relative pe-[102px] pb-[86px]"
                    >
                        <img
                            src={
                                aboutSections?.about_factory?.image ??
                                'https://images.unsplash.com/photo-1597113366853-fea190b6cd82?q=80&w=2670&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'
                            }
                            alt="Wood"
                            className="relative z-2 h-[240px] w-[240px] rounded-[28px] md:h-[494px] md:w-[506px] lg:h-[394px] lg:w-[407px] 3xl:h-[417px] 3xl:w-[428px]"
                        />
                        <div className="absolute end-0 bottom-0 z-1 h-[240px] w-[240px] rounded-[28px] bg-gradient-to-bl from-[#D3AE92] to-[#C2D19C] p-6 md:h-[494px] md:w-[506px] lg:h-[394px] lg:w-[407px] 3xl:h-[417px] 3xl:w-[428px]">
                            <div className="h-full w-full rounded-[5px] bg-white" />
                        </div>
                    </motion.div>
                </div>
            )}
            {/* STAGES SECTION */}
            {manufacturingStages?.length > 0 && (
                <div className="relative h-fit w-full bg-gradient-to-t from-[#FFFCF4] to-[#FDF8EB] 2xl:h-[1024px]">
                    <img src="/images/backgrounds/lastSectionFactory.png" alt="background" className="absolute top-0 left-0 h-full w-full" />
                    <div className="relative z-2 flex h-full w-full flex-col px-[20px] py-[68px] md:px-[50px] 3xl:px-[220px]">
                        <span className="relative z-2 ms-[10px] flex h-[40px] w-fit items-center rounded-full bg-[#805433] px-4 text-[16px] text-white md:ms-[25px] md:h-[55px] md:px-6 md:text-[26px]">
                            {t('aboutFactory.stagesTitle')}
                            <div className="absolute -start-[5px] top-[50%] h-[10px] w-[10px] -translate-y-1/2 rotate-[45deg] bg-[#A1CC39] md:-start-[7px] md:h-[14px] md:w-[14px]" />
                        </span>
                        <motion.span
                            initial={{ opacity: 0, translateX: -50 }}
                            whileInView={{ opacity: 1, translateX: 0 }}
                            transition={{ duration: 1 }}
                            className="mt-[30px] text-[22px] leading-[180%] text-[#000000] md:text-[36px] lg:leading-[88px] 3xl:text-[44px]"
                        >
                            <span>
                                {t('aboutFactory.stagesSubtitle.part1')}
                                <mark className="bg-[#83A630]/10 text-[#83A630]">{t('aboutFactory.stagesSubtitle.mark1')}</mark>
                                {t('aboutFactory.stagesSubtitle.part2')}
                                <mark className="mark-main">{t('aboutFactory.stagesSubtitle.mark2')}</mark>
                                {t('aboutFactory.stagesSubtitle.part3')}
                            </span>
                        </motion.span>
                        <div className="mt-[30px] grid grid-cols-1 gap-x-[50px] gap-y-[30px] lg:grid-cols-2 lg:gap-y-[60px] xl:grid-cols-3 2xl:grid-cols-4">
                            {manufacturingStages?.map((stage: any, index: number) => (
                                <Link
                                    href={`/about-factory/${stage.slug}`}
                                    className="flex h-fit w-full flex-col justify-between rounded-[16px] border border-[#EAEAEA] bg-white p-6 shadow-xl md:h-[250px] lg:h-[290px] lg:w-[370px] 2xl:w-[300px] 3xl:w-[330px]"
                                    key={index}
                                >
                                    <div className="flex flex-col">
                                        <div className="flex h-[54px] w-[54px] items-center justify-center rounded-full bg-[#FDFAF1]">🛠</div>
                                        <span className="mt-3 line-clamp-2 text-[21px] text-[#15202E]">{stage.title}</span>
                                        <span className="mt-4 line-clamp-2 text-[16px] text-[#525252]">{stage.description}</span>
                                    </div>
                                    <span className="mt-6 text-[16px] font-bold text-[#525252]">
                                        {t(`stages.${index + 1}.albums`, { count: stage.galleries_count })}
                                    </span>
                                </Link>
                            ))}
                        </div>
                    </div>
                </div>
            )}
        </HomeLayout>
    );
}
