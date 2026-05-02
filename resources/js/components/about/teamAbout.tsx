import { divideText } from '@/lib/functions/textDivider';
import { useIsMobile } from '@/lib/hooks/useWidth';
import Slider, { SliderRef } from '@/pages/aboutFactory/slider/slider';
import { usePage } from '@inertiajs/react';
import { useRef, useState } from 'react';
import { useTranslation } from 'react-i18next';

export default function TeamAbout({ data }: { data?: any }) {
    const { i18n, t } = useTranslation();
    const sliderRef = useRef<SliderRef>(null);
    const [activeSlide, setActiveSlide] = useState(null);
    const team: any = usePage<any>()?.props?.team_members?.data;

    const isMobile = useIsMobile();
    return (
        <div className="relative flex h-fit w-full flex-col bg-gradient-to-b from-[#F9F1DC] to-[#FFFFFF] px-[0px] pt-[60px] pb-[33px] md:h-[1096px] 2xl:px-[105px]">
            <img src="/images/backgrounds/new/about/aboutLines.png" alt="testimonials" className="absolute -top-20 left-0 object-cover opacity-20" />
            <div className="relative z-2 ms-[20px] flex h-[40px] w-fit items-center rounded-full bg-[#805433] px-4 text-[16px] text-white md:ms-[25px] md:h-[55px] md:px-6 md:text-[26px]">
                {t('about.team.sectionTitle')}
                <div className="absolute -start-[5px] top-[50%] h-[10px] w-[10px] -translate-y-1/2 rotate-[45deg] bg-[#A1CC39] md:-start-[7px] md:h-[14px] md:w-[14px]" />
            </div>
            <span
                className={`font-bold ${i18n.language === 'ar' ? 'max-w-[762px]' : 'max-w-[742px]'} mt-[21px] px-4 text-[32px] leading-[180%] text-[#15202E] md:px-0 md:ms-5 md:text-[44px] md:leading-[88px]`}
            >
                <mark className="bg-[#CCAA5A]/10 pe-2 text-[#805433]">{divideText(data?.title, 3, { preserveWords: true, trim: true })[0]}</mark>
                {divideText(data?.title, 3, { preserveWords: true, trim: true })[1] + ' '}
                <mark className="bg-[#CCAA5A]/10 ps-2 text-[#805433]">{divideText(data?.title, 3, { preserveWords: true, trim: true })[2]}</mark>
            </span>
            <span className="mt-[20px] px-4 text-[26px] text-[#525252] md:px-0 md:ms-5 ">{data?.description}</span>
            <div className="relative w-full flex flex-col">
                <div className="mx-auto my-[50px] flex flex-row items-center justify-center gap-[40px]">
                    <button
                        title="Next"
                        onClick={() => sliderRef.current?.next()}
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
                        onClick={() => sliderRef.current?.prev()}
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
                <Slider
                    ref={sliderRef}
                    key={'Team-about-Slider'}
                    gap={20}
                    loop
                    autoScroll={true}
                    autoScrollInterval={4000}
                    showDebug={false}
                    showButtons={false}
                    showDots={false}
                    slidesToShow={3}
                    breakpoints={{
                        320: {
                            slidesPerView: 1,
                            spaceBetween: 24
                        },
                        768: {
                            slidesPerView: 1,
                            spaceBetween: 24
                        },
                        820: {
                            slidesPerView: 1,
                            spaceBetween: 24
                        },
                        1024: {
                            slidesPerView: 2,
                            spaceBetween: 24
                        },
                        1280: {
                            slidesPerView: 3,
                            spaceBetween: 24
                        },
                        1440: {
                            slidesPerView: 3,
                            spaceBetween: 80
                        },
                        1920: {
                            slidesPerView: 3,
                            spaceBetween: 24
                        }
                    }}

                    onSlideChange={(index: any) => {
                        setActiveSlide(index)
                    }}
                >
                    {team?.map((member: any, index: number) => {
                        const teamLength = team?.length || 0;
                        let isActive = false;
                        let isPrev = false;
                        let isPrev2 = false;
                        let isNext = false;

                        if (teamLength === 5) {
                            isActive = activeSlide === ((index - 2) % teamLength);;
                            isPrev2 = activeSlide === index;
                            isNext = activeSlide === ((index + 2) % teamLength);
                            isPrev = activeSlide === ((index - 1) % teamLength);
                        } else if (teamLength === 4) {
                            isNext = activeSlide === index;
                            isPrev2 = activeSlide === ((index + 1) % teamLength);
                            isPrev = activeSlide === ((index + 2 + teamLength) % teamLength);
                            isActive = activeSlide === ((index + 1) % teamLength);
                        }
                        else if (teamLength === 3) {
                            isActive = activeSlide === index;
                            isPrev = activeSlide === ((index + 1) % teamLength);
                            isNext = activeSlide === ((index - 1 + teamLength) % teamLength);
                        } else if (teamLength === 2) {
                            isActive = activeSlide === index;
                            isNext = activeSlide !== index;
                            isPrev = false;
                        } else {
                            isActive = activeSlide === ((index - 2) % teamLength);;
                            isPrev2 = activeSlide === index;
                            isNext = activeSlide === ((index + 2) % teamLength);
                            isPrev = activeSlide === ((index - 1) % teamLength);
                        }
                        return (
                            <div className='mx-auto transition-all ease-in-out duration-500' key={index}>
                                <div
                                    className={`relative  flex h-fit flex-col shrink-0 transition-all ease-in-out duration-500 items-center justify-center ${isMobile ? 'w-[385px] scale-100 ' :
                                        isPrev || isNext
                                            ? ' w-[335px]  scale-100 '
                                            : isActive || isPrev2
                                                ? 'w-[385px] 4xl:w-[445px] '
                                                : 'w-[335px] 4xl:w-[445px] '
                                        }`}
                                >
                                    <div
                                        className={`z-1 w-full rounded-[28px] shrink-0 bg-gradient-to-br p-6 backdrop-blur-2xl ${isMobile ? 'h-[367px] from-[#462812]/20 to-[#A1CC39]/20 4xl:h-[441px] 4xl:w-[445px]' :
                                            isPrev || isNext
                                                ? 'mt-[20px] h-[331px] from-[#462812]/5 to-[#A1CC39]/5 4xl:h-[441px]'
                                                : isActive || isPrev2
                                                    ? 'h-[367px] from-[#462812]/20 to-[#A1CC39]/20 4xl:h-[441px] 4xl:w-[445px]'
                                                    : 'mt-[20px] h-[331px] from-[#462812]/5 to-[#A1CC39]/5 4xl:h-[441px]'
                                            }`}
                                    >
                                        <div className={`relative h-full w-full rounded-[5px] bg-[#fcf8ed] ${isNext || isMobile ? '' : 'opacity-80'}`}>
                                            <img
                                                src={member.image}
                                                alt="team member"
                                                className={`absolute rounded-[40px] object-cover ${isMobile ? 'top-1/2 left-1/2 h-[256px] w-[290px] -translate-1/2 4xl:h-[356px] 4xl:w-[350px]' :
                                                    isPrev
                                                        ? '-right-6 -top-6 h-[285px] w-[290px] border-[6px] border-[#BDBDBD] 4xl:h-[385px] 4xl:w-[350px] '
                                                        : isActive || isPrev2
                                                            ? 'top-1/2 left-1/2 h-[256px] w-[290px] -translate-1/2 4xl:h-[356px] 4xl:w-[350px]' :
                                                            isNext
                                                            && '-left-6 -top-6 h-[285px] w-[290px] border-[6px] border-[#BDBDBD] 4xl:h-[385px] 4xl:w-[350px]'
                                                    }`}
                                            />
                                            <div className='w-full h-full absolute z-2 left-0 top-0' />
                                        </div>
                                    </div>
                                    <div className="mt-[24px] flex w-full flex-col gap-2">
                                        <div className="flex flex-row items-center ps-[34.5px]">
                                            <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M7.5 8.5C7.5 5.73858 9.7386 3.5 12.5 3.5C15.2614 3.5 17.5 5.73858 17.5 8.5C17.5 11.2614 15.2614 13.5 12.5 13.5C9.7386 13.5 7.5 11.2614 7.5 8.5Z"
                                                    stroke="#969696"
                                                    strokeWidth="1.5"
                                                    strokeLinecap="round"
                                                    strokeLinejoin="round"
                                                />
                                                <path
                                                    d="M5.5 20.5C5.5 16.634 8.634 13.5 12.5 13.5C16.366 13.5 19.5 16.634 19.5 20.5"
                                                    stroke="#969696"
                                                    strokeWidth="1.5"
                                                    strokeLinecap="round"
                                                    strokeLinejoin="round"
                                                />
                                            </svg>
                                            <h3 className="w-full bg-gradient-to-r from-[#A1CC39] to-[#72523B] bg-clip-text text-nowrap text-center text-[22px] font-bold text-transparent">
                                                {t(`${member.name}`)}
                                            </h3>
                                        </div>
                                        <div className="flex flex-row items-center ps-[34.5px]">
                                            <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M2.5 14C2.5 11.1911 2.5 9.78661 3.17412 8.77772C3.46596 8.34096 3.84096 7.96596 4.27772 7.67412C5.28661 7 6.69108 7 9.5 7H15.5C18.3089 7 19.7134 7 20.7223 7.67412C21.159 7.96596 21.534 8.34096 21.8259 8.77772C22.5 9.78661 22.5 11.1911 22.5 14C22.5 16.8089 22.5 18.2134 21.8259 19.2223C21.534 19.659 21.159 20.034 20.7223 20.3259C19.7134 21 18.3089 21 15.5 21H9.5C6.69108 21 5.28661 21 4.27772 20.3259C3.84096 20.034 3.46596 19.659 3.17412 19.2223C2.5 18.2134 2.5 16.8089 2.5 14Z"
                                                    stroke="#969696"
                                                    strokeWidth="1.5"
                                                    strokeLinecap="round"
                                                    strokeLinejoin="round"
                                                />
                                                <path
                                                    d="M16.5 7C16.5 5.11438 16.5 4.17157 15.9142 3.58579C15.3284 3 14.3856 3 12.5 3C10.6144 3 9.67157 3 9.08579 3.58579C8.5 4.17157 8.5 5.11438 8.5 7"
                                                    stroke="#969696"
                                                    strokeWidth="1.5"
                                                    strokeLinecap="round"
                                                    strokeLinejoin="round"
                                                />
                                                <path
                                                    d="M6.5 11L7.15197 11.202C10.5851 12.266 14.4149 12.266 17.848 11.202L18.5 11M12.5 12V14"
                                                    stroke="#969696"
                                                    strokeWidth="1.5"
                                                    strokeLinecap="round"
                                                    strokeLinejoin="round"
                                                />
                                            </svg>
                                            <h3 className="text-center text-[16px] text-[#969696] w-[280px] mx-auto">{t(`${member.position}`)}</h3>
                                        </div>
                                        <div className="flex flex-row items-center gap-2 ps-[34.5px]">
                                            <svg className='shrink-0' width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M7.5 7.5L10.442 9.23943C12.1572 10.2535 12.8428 10.2535 14.558 9.23943L17.5 7.5"
                                                    stroke="#969696"
                                                    strokeWidth="1.5"
                                                    strokeLinecap="round"
                                                    strokeLinejoin="round"
                                                />
                                                <path
                                                    d="M11 19.5C10.5337 19.4939 10.0668 19.485 9.59883 19.4732C6.45033 19.3941 4.87608 19.3545 3.74496 18.2184C2.61383 17.0823 2.58114 15.5487 2.51577 12.4814C2.49475 11.4951 2.49474 10.5147 2.51576 9.52843C2.58114 6.46113 2.61382 4.92748 3.74495 3.79139C4.87608 2.6553 6.45033 2.61573 9.59882 2.53658C11.5393 2.4878 13.4607 2.48781 15.4012 2.53659C18.5497 2.61574 20.1239 2.65532 21.255 3.79141C22.3862 4.92749 22.4189 6.46114 22.4842 9.52844C22.4939 9.98251 22.4991 10.1965 22.4999 10.5"
                                                    stroke="#969696"
                                                    strokeWidth="1.5"
                                                    strokeLinecap="round"
                                                    strokeLinejoin="round"
                                                />
                                                <path
                                                    d="M19.5 17C19.5 17.8284 18.8284 18.5 18 18.5C17.1716 18.5 16.5 17.8284 16.5 17C16.5 16.1716 17.1716 15.5 18 15.5C18.8284 15.5 19.5 16.1716 19.5 17ZM19.5 17V17.5C19.5 18.3284 20.1716 19 21 19C21.8284 19 22.5 18.3284 22.5 17.5V17C22.5 14.5147 20.4853 12.5 18 12.5C15.5147 12.5 13.5 14.5147 13.5 17C13.5 19.4853 15.5147 21.5 18 21.5"
                                                    stroke="#969696"
                                                    strokeWidth="1.5"
                                                    strokeLinecap="round"
                                                    strokeLinejoin="round"
                                                />
                                            </svg>
                                            <h3 className="w-full text-center text-[18px] text-[#969696]">{member.email}</h3>
                                        </div>
                                        {member.phone && (
                                            <div className="flex flex-row items-center ps-[34.5px]">
                                                <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M9.65826 5.71223L9.2556 4.80625C8.99232 4.21388 8.86068 3.91768 8.66381 3.69101C8.41708 3.40694 8.09547 3.19794 7.73568 3.08785C7.44859 3 7.12446 3 6.47621 3C5.52791 3 5.05376 3 4.65573 3.18229C4.18687 3.39702 3.76344 3.86328 3.59473 4.3506C3.45151 4.76429 3.49254 5.18943 3.57458 6.0397C4.44791 15.0902 9.40982 20.0521 18.4603 20.9254C19.3106 21.0075 19.7358 21.0485 20.1494 20.9053C20.6368 20.7366 21.103 20.3131 21.3178 19.8443C21.5 19.4462 21.5 18.9721 21.5 18.0238C21.5 17.3755 21.5 17.0514 21.4122 16.7643C21.3021 16.4045 21.0931 16.0829 20.809 15.8362C20.5824 15.6393 20.2862 15.5077 19.6938 15.2444L18.7878 14.8417C18.1463 14.5566 17.8255 14.4141 17.4996 14.3831C17.1876 14.3534 16.8731 14.3972 16.5811 14.5109C16.276 14.6297 16.0064 14.8544 15.467 15.3038C14.9302 15.7512 14.6618 15.9749 14.3338 16.0947C14.043 16.2009 13.6586 16.2403 13.3524 16.1951C13.0069 16.1442 12.7424 16.0029 12.2133 15.7201C10.5673 14.8405 9.65953 13.9328 8.77987 12.2867C8.49714 11.7577 8.35578 11.4931 8.30487 11.1477C8.25974 10.8414 8.29908 10.457 8.4053 10.1663C8.52512 9.83828 8.74881 9.56986 9.19619 9.033C9.64562 8.49368 9.87034 8.22402 9.98915 7.91891C10.1028 7.62694 10.1466 7.3124 10.1169 7.00048C10.0859 6.67452 9.94338 6.35376 9.65826 5.71223Z"
                                                        stroke="#969696"
                                                        strokeWidth="1.5"
                                                        strokeLinecap="round"
                                                    />
                                                </svg>
                                                <h3 className="w-full text-center text-[20px] text-[#969696]" dir="ltr">{member.phone}</h3>
                                            </div>
                                        )}
                                    </div>
                                </div>
                            </div>
                        )
                    })}
                </Slider>
            </div>
        </div>
    );
}
