import RepeatedQuestionsServices from '@/components/services/repeatedQuestions';
import ServicecsFeatures from '@/components/services/serviceFeatures';
import ServicesStages from '@/components/services/servicesStages';
import ServicesSteps from '@/components/services/servicesSteps';
import WhyChooseUs from '@/components/services/whyChooseUs';
import HomeLayout from '@/layouts/HomeLayout';
import { Head, usePage } from '@inertiajs/react';
import { motion } from 'framer-motion';
import { useTranslation } from 'react-i18next';

export default function Service() {
    const { i18n } = useTranslation();
    const page: any = usePage<any>()?.props?.service?.data;
    return (
        <HomeLayout>
            <Head>
                <title>{page?.title}</title>
                <meta property="og:title" content={`Services`} />
                <meta property="og:description" content={page?.description} />
                <meta property="og:url" content={`${window.location.origin}/services/${page?.slug}`} />
                <meta property="og:type" content="website" />
                <meta property="og:logica" content={`${window.location.origin}/services/${page?.slug}`} />
                <meta property="og:image" content="/images/logos/favicon.ico" />
            </Head>
            {/* Banner */}
            <div className="relative mt-[110px] flex h-[686px] w-full flex-col-reverse items-center justify-center gap-[30px] ps-4 pe-4 md:mt-[141px] md:ps-[30px] md:pe-[30px] lg:flex-row xl:gap-[60px] xl:ps-[60px] xl:pe-[50px] 3xl:ps-[122px] 3xl:pe-[111px]">
                <img src="/images/backgrounds/new/Line.png" alt="Lines" className="absolute start-0 bottom-0" />
                <div className="relative z-2 mt-5 flex flex-col">
                    <span
                        className={`max-w-full font-bold text-[#805433] md:max-w-[607px] 3xl:max-w-full ${i18n?.language === 'ar' ? 'text-[32px] md:text-[48px] xl:text-[76px]' : 'text-[26px] md:text-[35x] xl:text-[62px]'}`}
                    >
                        {page?.title}
                    </span>
                    <span className="mt-[25px] max-w-[607px] text-[16px] leading-[29px] text-[#37291F] lg:mt-[25px] 3xl:max-w-[706px]">
                        {page?.description}
                    </span>
                    {/* <img
                        src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                        alt="Worker"
                        className="mt-[30px] hidden h-[230px] w-[607px] rounded-[20px] object-cover lg:block 3xl:w-[744px]"
                    /> */}
                    <img
                        src={page?.first_image}
                        alt="Worker"
                        className="mt-[30px] hidden h-[230px] w-[607px] rounded-[20px] object-cover lg:block 3xl:w-[744px]"
                    />
                </div>
                <div className="relative z-2 flex h-[380px] w-[350px] md:h-[472px] md:w-[525px] xl:h-[472px] xl:w-[625px] 3xl:w-[885px]">
                    <div className="absolute -end-8 -top-14 z-[10] hidden xl:block">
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
                    <div className="absolute top-1/2 left-1/2 z-1 mt-4 h-[230px] w-[270px] -translate-x-1/2 -translate-y-1/2 rounded-[28px] bg-gradient-to-bl from-[#D3AE92] to-[#C2D19C] p-1 md:h-[266px] md:w-[350px] xl:w-[408px] 2xl:w-[508px] 3xl:w-[608px]">
                        <div className="h-full w-full rounded-[28px] bg-white" />
                    </div>
                    {/* <img src="https://images.unsplash.com/photo-1583418007992-a8e33a92e7ad?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Header" className='w-full h-full services-clip-image object-cover  z-2' /> */}
                    <img src="/images/backgrounds/new/Union.png" alt="Header" className="z-2 h-full w-full" />
                    {/* <img src={page?.second_image} alt="Header" className="z-2 h-full w-full" /> */}
                </div>
            </div>
            {page?.steps && page?.steps.length > 0 && <ServicesStages stages={page?.stages} />}
            {page?.steps && page?.steps.length > 0 && <ServicesSteps packagingSteps={page?.steps} />}
            {page?.features && page?.features.length >= 2 && <ServicecsFeatures features={page?.features} />}
            {page?.why_choose_us && page?.why_choose_us.length > 0 && <WhyChooseUs steps={page?.why_choose_us} />}
            {/* {page?.testimonials && page?.testimonials.length > 0 && <ServicesTestimonials testimonials={page?.testimonials} />} */}
            {page?.faqs && page?.faqs.length > 0 && <RepeatedQuestionsServices data={page?.faqs} />}
        </HomeLayout>
    );
}
