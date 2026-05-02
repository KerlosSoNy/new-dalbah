import { motion } from 'framer-motion'
import { useTranslation } from 'react-i18next';
import { divideText } from '@/lib/functions/textDivider';

export default function AboutBanner({ data }: { data: any }) {
    const { i18n } = useTranslation();
    return (
        <div className="w-full h-fit min-h-[677px] flex flex-col justify-center items-center relative mt-[113px] py-[50px] px-[20px] xl:px-[50px]">
            <img src="/images/backgrounds/new/about/bannerAbout.png" alt="background" className='absolute top-0 left-0 w-full h-full object-cover' />
            <div className='flex flex-col z-2 pb-[50px] md:pb-0 pt-[200px] md:pt-0'>
                <div className={`lg:hidden flex flex-row relative  mx-auto -mt-[200px] md:mt-[0px] ${i18n?.language === 'en' && 'rotate-y-180'}`}>
                    <img src="/images/backgrounds/new/about/aMan.png" alt="" className="relative z-2 w-[100%] md:w-[500px] xl:w-[460px] h-[420px] 2xl:h-[500px]" />
                    <div className='absolute bottom-14 lg:bottom-10 xl:bottom-14 2xl:bottom-8 start-10 lg:start-8 xl:start-6 bg-gradient-to-br from-[#D3AE92] to-[#C2D19C] w-[280px] 2xl:w-[333px] h-[280px]  2xl:h-[325px] rounded-[28px] z-1 p-1'>
                        <div className='w-full h-full bg-white rounded-[28px]' />
                    </div>
                </div>
                <span className={`z-2 max-w-[474px] lg:max-w-full  my-6  text-[#805433] font-bold ${i18n.language === 'ar' ? 'text-[26px] md:text-[44px] xl:text-[52px] 2xl:text-[62px] 3xl:text-[76px]' : 'text-[20px] md:text-[36px] xl:text-[44px] 2xl:text-[56px] 3xl:text-[62px] !max-w-[1200px]'} `}>
                    {divideText(data?.title, 3, { preserveWords: true, trim: true })[0] || " "} <br />
                    <span className="text-gradient"><span className="font-normal !inline"> {divideText(data?.title, 3, { preserveWords: true, trim: true })[1] || " "} </span>
                        {divideText(data?.title, 3, { preserveWords: true, trim: true })[2]}</span>
                </span>
                <div className="flex flex-row gap-3 lg:mt-[17px]">
                    <div className="mt-[0px] xl:-mt-2 2xl:mt-3 max-w-full lg:max-w-[633px] xl:max-w-[791px] 2xl:max-w-[891px] 3xl:max-w-[1196px] w-full h-fit md:h-[276px] lg:h-[318px] xl:h-[276px] 2xl:h-[336px] rounded-[24px] relative px-[16px] md:px-[30px] lg:px-[40px] flex items-center justify-center 2xl:px-[51px] py-[50px] 2xl:py-[64px]">
                        <img src="https://images.unsplash.com/photo-1549624523-8b6241ac724b?q=80&w=1548&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="background-1" className="w-full h-full absolute top-0 left-0 object-cover rounded-[24px]" />
                        <div className="w-full h-full absolute top-0 left-0 bg-gradient-to-r from-[#A1CC39]/80 to-[#6D4835]/80 rounded-[24px] z-2" />
                        <span className="z-3 relative leading-[29px] xl:leading-[40px] font-bold text-white text-[16px] xl:text-[18px] 2xl:text-[22px]">{data?.description}</span>
                    </div>
                    <div className={`hidden lg:flex flex-row relative -mt-[200px] lg:-mt-[148px]  ${i18n?.language === 'en' && 'rotate-y-180'}`}>
                        <img src="/images/backgrounds/new/about/aMan.png" alt="" className="relative z-2 w-[224px] lg:w-[323px] lg:block hidden  xl:w-[460px] h-[529px] lg:h-[465px] xl:h-[420px] 2xl:h-[500px]" />
                        <img src="/images/backgrounds/new/about/UnionMd.png" alt="" className="relative z-2 w-[224px] lg:w-[323px] block lg:hidden  xl:w-[460px] h-[529px] lg:h-[465px] xl:h-[420px] 2xl:h-[500px]" />
                        <div className='absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 mt-5 bg-gradient-to-br from-[#D3AE92] to-[#C2D19C] w-[190px] lg:w-[250px] xl:w-[280px] 2xl:w-[333px] h-[382px] lg:h-[350px] xl:h-[280px]  2xl:h-[325px] rounded-[28px] z-1 p-1'>
                            <div className='w-full h-full bg-white rounded-[28px]' />
                        </div>
                        <div className={`xl:block hidden absolute top-[-90px] z-10  ${i18n?.language === 'en' ? ' -start-[24px]' : ' -end-[24px]'}`}>
                            <motion.div
                                animate={{ rotate: -360 }}
                                transition={{ duration: 3, repeat: Infinity, repeatType: 'reverse' }}
                                style={{
                                    width: 80,
                                    height: 80,
                                    transformOrigin: '50% 50%'
                                }}
                            >
                                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g opacity="0.88">
                                        <path d="M43.0938 34.04L70.7656 9.62402L46.9688 37.5791L80 39.6436L45.3906 42.4238L69.3379 70.5566L42.9854 47.3047L40.3584 80L38.1338 44.4189L10.1309 69.1279L32.9736 42.292L0 39.6436L34.6602 37.4766L11.5605 10.3389L38.2402 33.8799L40.3584 0L43.0938 34.04Z" fill="url(#paint0_linear_832_1048)" />
                                    </g>
                                    <defs>
                                        <linearGradient id="paint0_linear_832_1048" x1="40" y1="0" x2="40" y2="80" gradientUnits="userSpaceOnUse">
                                            <stop stopColor="#A1CC39" />
                                            <stop offset="1" stopColor="#51661D" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </motion.div>
                            <motion.div
                                className='-mt-10 ms-10'
                                animate={{ rotate: 360 }}
                                transition={{ duration: 3, repeat: Infinity, repeatType: 'reverse' }}
                                style={{
                                    width: 80,
                                    height: 80,
                                    transformOrigin: '50% 50%'
                                }}
                            >
                                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g opacity="0.88">
                                        <path d="M43.0938 34.04L70.7656 9.62402L46.9688 37.5791L80 39.6436L45.3906 42.4238L69.3379 70.5566L42.9854 47.3047L40.3584 80L38.1338 44.4189L10.1309 69.1279L32.9736 42.292L0 39.6436L34.6602 37.4766L11.5605 10.3389L38.2402 33.8799L40.3584 0L43.0938 34.04Z" fill="url(#paint0_linear_832_1038)" />
                                    </g>
                                    <defs>
                                        <linearGradient id="paint0_linear_832_1038" x1="40" y1="0" x2="40" y2="80" gradientUnits="userSpaceOnUse">
                                            <stop stopColor="#805433" />
                                            <stop offset="1" stopColor="#1A110A" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </motion.div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    )
}
