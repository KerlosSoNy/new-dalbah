import { useEffect, useRef } from 'react';
import { useTranslation } from 'react-i18next';
import { Autoplay, Navigation } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/react';
import 'swiper/swiper-bundle.css';

export default function ServicesTestimonials({ testimonials }: { testimonials: any }) {
    const { t, i18n } = useTranslation();
    const specialProductSwiperRef = useRef<any>(null);

    useEffect(() => {
        return () => {
            if (specialProductSwiperRef.current) {
                specialProductSwiperRef.current.destroy();
            }
        };
    }, []);
    return (
        <div className="relative flex h-[692px] w-full flex-col items-center justify-center bg-white px-[0px] xl:h-[792px] xl:px-[100px]">
            <img src="/images/backgrounds/new/about/testimonials.png" alt="testimonials" className="absolute h-full w-full object-cover" />
            <div className="relative z-2 flex w-full flex-col">
                <span className="relative z-2 ms-[10px] flex h-[40px] w-fit items-center rounded-full bg-[#805433] px-4 text-[16px] text-white md:ms-[25px] md:h-[55px] md:px-6 md:text-[26px]">
                    {t('about.testimonials.sectionTitle')}
                    <div className="absolute -start-[5px] top-[50%] h-[10px] w-[10px] -translate-y-1/2 rotate-[45deg] bg-[#A1CC39] md:-start-[7px] md:h-[14px] md:w-[14px]" />
                </span>
                <span className="ms-5 mt-5 text-[32px] text-[#15202E] md:text-[44px] xl:ms-0">
                    {t('about.testimonials.title.part1')} <mark className="mark-main">{t('about.testimonials.title.part2')}</mark>
                    {t('about.testimonials.title.part3')}
                </span>
                <span className="ms-5 me-5 mt-[20px] max-w-[613px] text-[16px] text-[#525252] md:me-0 xl:ms-0 3xl:max-w-[713px] 3xl:text-[18px]">
                    {t('about.testimonials.description')}
                </span>
                <div className="relative mx-2 mt-[50px] w-full max-w-full md:mx-0">
                    <Swiper
                        modules={[Autoplay, Navigation]}
                        breakpoints={{
                            0: {
                                slidesPerView: 1,
                            },
                            768: {
                                slidesPerView: 2,
                            },
                            1024: {
                                slidesPerView: 2.5,
                            },
                            1440: {
                                slidesPerView: 3,
                            },
                            1920: {
                                slidesPerView: 4,
                            },
                            2440: {
                                slidesPerView: 5,
                            },
                        }}
                        id={`${i18n.language}-Testimonials`}
                        key={`${i18n.language}-Testimonials`}
                        autoplay={{ delay: 4000 }}
                        loop
                        onInit={(swiper) => {
                            if (i18n.language === 'ar') {
                                swiper.changeLanguageDirection('rtl');
                            }
                        }}
                        className="relative z-[2] w-full rounded-lg"
                        onSwiper={(swiper) => {
                            specialProductSwiperRef.current = swiper;
                        }}
                    >
                        {testimonials?.length > 0 &&
                            testimonials?.map((testimonial: any, index: number) => (
                                <SwiperSlide key={index}>
                                    <div className="flex max-w-[364px] flex-col rounded-[16px] bg-white p-6 shadow-[13px_9px_38px_-9px_rgba(144,182,50,0.25)]">
                                        <div className="flex flex-row items-center">
                                            <img
                                                src="https://plus.unsplash.com/premium_photo-1673792686302-7555a74de717?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                                                alt=""
                                                className="h-[48px] w-[48px] rounded-full object-cover"
                                            />
                                            <div className="ms-4 flex flex-col">
                                                <span className="text-[21px] text-[#15202E]">{testimonial?.name}</span>
                                                <span className="mt-2 text-[12px] text-[#3DC228]">{t(`testimonialsSection.volunteerText`)}</span>
                                            </div>
                                        </div>
                                        <span className="mt-6 line-clamp-4 text-[16px] text-[#525252]">{testimonial?.content}</span>
                                        <div className="mt-4 flex flex-row gap-1">
                                            {Array(testimonial?.rating)
                                                .fill(0)
                                                .map((_, index: number) => (
                                                    <svg
                                                        key={index}
                                                        width="16"
                                                        height="16"
                                                        viewBox="0 0 16 16"
                                                        fill="none"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <g clipPath="url(#clip0_426_4495)">
                                                            <path
                                                                d="M8.5 11.2122L5.83258 12.9003C5.34409 13.2096 4.74633 12.7523 4.87488 12.1739L5.58191 8.9995L3.22301 6.86081C2.79237 6.47073 3.02376 5.73094 3.58938 5.68386L6.69387 5.40812L7.90867 2.40857C8.1272 1.86381 8.8728 1.86381 9.09133 2.40857L10.3061 5.40139L13.4106 5.67713C13.9762 5.72421 14.2076 6.46401 13.777 6.85408L11.4181 8.99277L12.1251 12.1672C12.2537 12.7456 11.6559 13.2029 11.1674 12.8935L8.5 11.2122Z"
                                                                fill="#FFB525"
                                                            />
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_426_4495">
                                                                <rect width="16" height="16" fill="white" transform="matrix(-1 0 0 1 16 0)" />
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                ))}
                                        </div>
                                    </div>
                                </SwiperSlide>
                            ))}
                    </Swiper>
                </div>
                <div className="mx-auto mt-[50px] flex flex-row items-center justify-center gap-[10px] md:gap-[40px]">
                    <button
                        title="Next"
                        onClick={() => specialProductSwiperRef.current?.slideNext()}
                        className={`flex h-[27px] w-[27px] items-center justify-center rounded-full border-[2px] border-[#805433] shadow-md transition-colors focus:outline-none md:h-[48px] md:w-[48px] ${i18n.language === 'en' && 'rotate-y-180'}`}
                        aria-label="Next plan"
                    >
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12.0006 8.94005C12.5206 8.42005 13.3606 8.42005 13.8806 8.94005L20.0006 15.06C20.5206 15.58 20.5206 16.42 20.0006 16.94L13.8806 23.06C13.3606 23.58 12.5206 23.58 12.0006 23.06C11.4806 22.54 11.4806 21.7 12.0006 21.18L17.174 15.9934L12.0006 10.82C11.4806 10.3 11.494 9.44672 12.0006 8.94005Z"
                                fill="#805433"
                            />
                        </svg>
                    </button>
                    <button
                        title="Prev"
                        onClick={() => specialProductSwiperRef.current?.slidePrev()}
                        className={`flex h-[27px] w-[27px] items-center justify-center rounded-full border-[2px] border-[#805433] shadow-md transition-colors focus:outline-none md:h-[48px] md:w-[48px] ${i18n.language === 'en' && 'rotate-y-180'}`}
                        aria-label="Previous plan"
                    >
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19.9994 8.94005C19.4794 8.42005 18.6394 8.42005 18.1194 8.94005L11.9994 15.06C11.4794 15.58 11.4794 16.42 11.9994 16.94L18.1194 23.06C18.6394 23.58 19.4794 23.58 19.9994 23.06C20.5194 22.54 20.5194 21.7 19.9994 21.18L14.826 15.9934L19.9994 10.82C20.5194 10.3 20.506 9.44672 19.9994 8.94005Z"
                                fill="#805433"
                            />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    );
}
