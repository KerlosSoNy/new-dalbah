import { useRef } from 'react';
import { useTranslation } from 'react-i18next';
import { SliderRef } from '@/pages/aboutFactory/slider/slider';
import SwiperCoverflowReplica from '@/pages/aboutFactory/slider/coverFlowSlider';

export default function SwiperCoverflow({ data }: { data: any[] }) {
    const sliderRef = useRef<SliderRef>(null);
    const { i18n } = useTranslation();

    return (
        <div className="relative z-2 mt-5 flex w-full flex-col">
            <div
                className={` h-[350px] md:h-[400px] lg:h-[560px] xl:h-[460px] 2xl:h-[580px] mt-[50px] md:mt-[20px]  xl:mt-[25px]  2xl:mt-[45px] 4xl:mt-0`}
            >
                <SwiperCoverflowReplica
                    ref={sliderRef}
                    direction="ltr"
                    loop={true}
                    showButtons={false}
                    showDots={false}
                >
                    {data.map((slide, index) => (
                        <div key={index} className='w-full h-full' >
                            <img src={slide.image} alt="" className='w-full h-full object-cover' />
                            <div className='absolute top-0 left-0 w-full h-full z-2' />
                        </div>
                    ))}
                </SwiperCoverflowReplica>
            </div>
            <div className="relative z-2 mx-auto flex flex-row items-center justify-center gap-[38px] md:-mt-10 xl:mt-2 2xl:-mt-18 3xl:mt-6 4xl:mt-34">
                <button
                    title="Next"
                    onClick={() => sliderRef.current?.next()}
                    className={`flex h-[27px] w-[27px] items-center justify-center rounded-full border-[2px] border-[#805433] bg-[#805433] shadow-md transition-colors focus:outline-none md:h-[40px] md:w-[40px] 2xl:h-[48px] 2xl:w-[48px] ${i18n.language === 'en' && 'rotate-y-180'}`}
                    aria-label="Next plan"
                >
                    <svg
                        className="h-[20px] w-[20px] 2xl:h-[25px] 2xl:w-[24px]"
                        width="24"
                        height="25"
                        viewBox="0 0 24 25"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M3.5 12.1494H20M20 12.1494L13 5.14941M20 12.1494L13 19.1494"
                            stroke="#FCF8ED"
                            strokeWidth="1.5"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                        />
                    </svg>
                </button>
                <button
                    title="Prev"
                    onClick={() => sliderRef.current?.prev()}
                    className={`flex h-[27px] w-[27px] items-center justify-center rounded-full border-[2px] border-[#805433] bg-[#805433] shadow-md transition-colors focus:outline-none md:h-[40px] md:w-[40px] 2xl:h-[48px] 2xl:w-[48px] ${i18n.language === 'en' && 'rotate-y-180'}`}
                    aria-label="Previous plan"
                >
                    <svg
                        className="h-[20px] w-[20px] 2xl:h-[25px] 2xl:w-[24px]"
                        width="24"
                        height="25"
                        viewBox="0 0 24 25"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M20.5 12.1494H4M4 12.1494L11 5.14941M4 12.1494L11 19.1494"
                            stroke="#FCF8ED"
                            strokeWidth="1.5"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                        />
                    </svg>
                </button>
            </div>
        </div>
    );
}
