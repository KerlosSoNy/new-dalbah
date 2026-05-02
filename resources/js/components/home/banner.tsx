import { divideText } from '@/lib/functions/textDivider';
import { motion } from 'framer-motion';
import { useEffect, useState } from 'react';
import { useTranslation } from 'react-i18next';

export default function Banner({ data }: { data: any }) {
    const { i18n } = useTranslation();
    const [hasHover, setHasHover] = useState(false);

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

    return (
        <div className="relative flex w-full flex-col md:h-[calc(100vh-70px)] lg:h-[calc(100vh-85px)] xl:h-[calc(100vh-85px)] 2xl:h-[calc(100vh-95px)] 3xl:h-[calc(100vh-95px)]">
            <img src="/images/backgrounds/new/bannarBg.png" alt="background" className="absolute top-0 left-0 h-full w-full object-cover" />
            <div
                className={`z-2 flex h-full w-full flex-col text-center items-center justify-center pt-[150px] lg:pt-[120px] ${height > 810 ? 'xl:pt-[120px]' : 'xl:pt-[120px]'} ${height > 900 ? '2xl:pt-[170px]' : '2xl:pt-[120px]'} pb-[50px] 3xl:pt-[150px]`}
            >
                <div className="relative z-2 ">
                    <div
                        className={`leading-[150%] w-fit font-bold text-[#805433] 3xl:leading-[130px] ${i18n.language === 'en' ? 'text-[36px] md:text-[5vh] xl:text-[5vh] 3xl:text-[66px]' : 'text-[24px] md:text-[5vh] xl:text-[5vh] 3xl:text-[76px]'}`}
                    >
                        {divideText(data?.banner?.title, 4, { preserveWords: true, trim: true })[0]}{' '}
                        <mark className="mark-main">{divideText(data?.banner?.title, 4, { preserveWords: true, trim: true })[1]}</mark> <br />
                        <div
                            className={`text-gradient font-normal ${i18n.language === 'en' ? 'text-[24px] md:text-[5vh] xl:text-[5vh] 3xl:text-[66px]' : 'text-[24px] md:text-[5vh] xl:text-[5vh] 3xl:text-[76px]'}`}
                        >
                            {divideText(data?.banner?.title, 4, { preserveWords: true, trim: true })[2]}{' '}
                            <mark className="bg-[#7AD57D]/10 font-bold">
                                {divideText(data?.banner?.title, 4, { preserveWords: true, trim: true })[3]}
                            </mark>
                        </div>
                    </div>
                    <div className="absolute end-0 -top-7 hidden md:-end-5 md:-top-20 lg:-end-32 lg:top-1/2 lg:-translate-y-1/2 xl:block">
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
                </div>
                <motion.div
                    onHoverStart={() => {
                        setHasHover(true);
                    }}
                    onHoverEnd={() => {
                        setHasHover(false);
                    }}
                    className="mt-[40px] hidden flex-row items-center gap-3 md:flex 3xl:mt-[50px]"
                >
                    <motion.div
                        initial={{ rotate: 10.66, translateX: i18n.language === 'en' ? 150 : -150, translateY: 10 }}
                        exit={{ rotate: 0, translateX: 0, translateY: 0 }}
                        animate={
                            hasHover
                                ? { rotate: 0, translateX: 0, translateY: 0 }
                                : { rotate: 10.66, translateX: i18n.language === 'en' ? 150 : -150, translateY: 10 }
                        }
                        transition={{ duration: 1 }}
                        className="relative h-[120px] w-[100px] overflow-hidden rounded-[24px] border-[4px] border-[#D9D9D9] md:h-[288px] md:w-[266px] 3xl:h-[328px]"
                    >
                        <img
                            // src="https://images.unsplash.com/photo-1515446134809-993c501ca304?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            src={
                                data?.banner?.first_image ??
                                'https://images.unsplash.com/photo-1515446134809-993c501ca304?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'
                            }
                            alt="image-1"
                            className="h-full w-full object-cover"
                        />
                    </motion.div>
                    <div className="relative h-[120px] w-[100px] overflow-hidden rounded-[24px] border-[4px] border-[#D9D9D9] md:h-[288px] md:w-[266px] 3xl:h-[328px]">
                        <img
                            // src="https://plus.unsplash.com/premium_photo-1675876652681-fce52c7dd4ef?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            src={
                                data?.banner?.second_image ??
                                'https://plus.unsplash.com/premium_photo-1675876652681-fce52c7dd4ef?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'
                            }
                            alt="image-1"
                            className="h-full w-full object-cover"
                        />
                    </div>
                    <motion.div
                        initial={{ rotate: -10.66, translateX: i18n.language === 'en' ? -150 : 150, translateY: -10 }}
                        exit={{ rotate: 0, translateX: 0, translateY: 0 }}
                        animate={
                            hasHover
                                ? { rotate: 0, translateX: 0, translateY: 0 }
                                : { rotate: -10.66, translateX: i18n.language === 'en' ? -150 : 150, translateY: -10 }
                        }
                        transition={{ duration: 1 }}
                        className="relative h-[120px] w-[100px] overflow-hidden rounded-[24px] border-[4px] border-[#D9D9D9] md:h-[288px] md:w-[266px] 3xl:h-[328px]"
                    >
                        <img
                            // src="https://plus.unsplash.com/premium_photo-1700670283574-c4a81774f109?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            src={
                                data?.banner?.third_image ??
                                'https://plus.unsplash.com/premium_photo-1700670283574-c4a81774f109?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'
                            }
                            alt="image-1"
                            className="h-full w-full object-cover"
                        />
                    </motion.div>
                </motion.div>
                <motion.div
                    onHoverStart={() => {
                        setHasHover(true);
                    }}
                    onHoverEnd={() => {
                        setHasHover(false);
                    }}
                    className="mt-[40px] flex flex-row items-center gap-3 md:hidden"
                >
                    <motion.div
                        initial={{ rotate: 10.66, translateX: i18n.language === 'en' ? 20 : -20, translateY: 5 }}
                        exit={{ rotate: 0, translateX: 0, translateY: 0 }}
                        animate={
                            hasHover
                                ? { rotate: 0, translateX: 0, translateY: 0 }
                                : { rotate: 10.66, translateX: i18n.language === 'en' ? 20 : -20, translateY: 5 }
                        }
                        transition={{ duration: 1 }}
                        className="relative h-[120px] w-[100px] overflow-hidden rounded-[24px] border-[4px] border-[#D9D9D9] md:h-[288px] md:w-[266px] 3xl:h-[328px]"
                    >
                        <img
                            src="https://images.unsplash.com/photo-1515446134809-993c501ca304?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            alt="image-1"
                            className="h-full w-full object-cover"
                        />
                    </motion.div>
                    <div className="relative h-[120px] w-[100px] overflow-hidden rounded-[24px] border-[4px] border-[#D9D9D9] md:h-[288px] md:w-[266px] 3xl:h-[328px]">
                        <img
                            src="https://plus.unsplash.com/premium_photo-1675876652681-fce52c7dd4ef?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            alt="image-1"
                            className="h-full w-full object-cover"
                        />
                    </div>
                    <motion.div
                        initial={{ rotate: -10.66, translateX: i18n.language === 'en' ? -20 : 20, translateY: 5 }}
                        exit={{ rotate: 0, translateX: 0, translateY: 0 }}
                        animate={
                            hasHover
                                ? { rotate: 0, translateX: 0, translateY: 0 }
                                : { rotate: -10.66, translateX: i18n.language === 'en' ? -20 : 20, translateY: 5 }
                        }
                        transition={{ duration: 1 }}
                        className="relative h-[120px] w-[100px] overflow-hidden rounded-[24px] border-[4px] border-[#D9D9D9] md:h-[288px] md:w-[266px] 3xl:h-[328px]"
                    >
                        <img
                            src="https://plus.unsplash.com/premium_photo-1700670283574-c4a81774f109?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            alt="image-1"
                            className="h-full w-full object-cover"
                        />
                    </motion.div>
                </motion.div>

                <div className="2x:mt-[50px] mt-[50px] -mb-[20px] max-w-[calc(100%-30px)] text-center text-[16px] leading-[29px] text-[#37291F] md:max-w-[611px] lg:max-w-[825px] xl:mt-[40px] xl:max-w-[1114px] 3xl:mt-[80px] 3xl:mb-1">
                    {data?.banner?.description}
                </div>
            </div>
        </div>
    );
}
