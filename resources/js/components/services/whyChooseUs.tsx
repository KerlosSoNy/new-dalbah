import { useTranslation } from 'react-i18next'

export default function WhyChooseUs({ steps }: { steps: any }) {
    const { t } = useTranslation()
    return (
        <div className='flex w-full overflow-hidden flex-col py-10 items-center justify-center h-fit  relative bg-gradient-to-b from-[#FFFFFF] to-[#FEFBF1]'>
            <img src="/images/backgrounds/new/whiteLines.png" alt="Lines" className='absolute bottom-0 start-0' />
            <span className='z-2 relative text-[32px] md:text-[44px] text-[#15202E] '>{t('whyChooseUs')}
            </span>
            <span className='z-2 relative text-[17px] md:text-[24px] text-[#000000] mt-4 md:mt-10'>{t("deliveryStepsSubtitle")}</span>
            <div className='w-[740px] xl:w-[1000px] 3xl:w-[1160px] h-[18px] rounded-full bg-[#805433] mt-10 xl:mt-[80px] 3xl:mt-[145px] relative z-2 lg:block hidden' />

            <div className='flex md:hidden lg:flex flex-col lg:flex-row items-start justify-center gap-10 md:gap-5 xl:gap-20 3xl:gap-[32px] mt-[52px] z-2 relative'>
                {
                    steps.map((step: any, index: number) => (
                        <div key={index} className='flex flex-col gap-5 items-center min-w-[200px] 3xl:min-w-[360px] max-w-[220px] xl:max-w-[250px] justify-center'>
                            <div className='w-16 xl:w-20 h-16 xl:h-20 rounded-full bg-[#805433] flex items-center justify-center text-white text-[24px] font-bold'>
                                {index + 1}
                            </div>
                            <span className='font-bold text-[20px] xl:text-[24px] text-[#805433] line-clamp-1'>{step?.title}</span>
                            <span className='text-[14px] xl:text-[16px] text-center text-[#525252]'>{step?.description}</span>
                        </div>
                    ))
                }
            </div>
            <div className='hidden md:flex lg:hidden gap-8 mt-10 flex-row h-fit py-10'>
                <div className='flex flex-col gap-[255px] mt-4'>
                    {
                        steps.map((step: any, index: number) => {
                            if (index % 2 === 0) {
                                return (
                                    (
                                        <div key={index} className='flex flex-col gap-5 items-center min-w-[200px] 3xl:min-w-[360px] max-w-[220px] xl:max-w-[250px] justify-center'>
                                            <span className='font-bold text-[20px] xl:text-[24px] text-[#805433] line-clamp-1'>{step?.title}</span>
                                            <span className='text-[14px] xl:text-[16px] text-center text-[#525252]'>{step?.description}</span>
                                        </div>
                                    )
                                )
                            }
                        })
                    }
                </div>
                <div className='flex flex-col relative'>
                    <div className={` ${steps?.length === 3 ? "h-[490px] " : "h-[690px] "} left-1/2 -translate-x-1/2 3xl:h-[1160px] w-[18px] rounded-full bg-[#805433]   z-2 absolute`} />
                    <div className='flex flex-col gap-[110px] z-2'>
                        {steps.map((_: any, index: number) => {
                            return (
                                (
                                    <div key={index} className='flex flex-col gap-5 items-center  justify-center'>
                                        <div className='w-16 xl:w-20 h-16 xl:h-20 rounded-full bg-[#805433] flex items-center justify-center text-white text-[24px] font-bold'>
                                            {index + 1}
                                        </div>
                                    </div>
                                )
                            )
                        }
                        )}
                    </div>
                </div>
                <div className='flex flex-col gap-[255px] mt-[195px]'>
                    {
                        steps.map((step: any, index: number) => {
                            if (index % 2 === 1) {
                                return (
                                    (
                                        <div key={index} className='flex flex-col gap-5 items-center min-w-[200px] 3xl:min-w-[360px] max-w-[220px] xl:max-w-[250px] justify-center'>
                                            <span className='font-bold text-[20px] xl:text-[24px] text-[#805433] line-clamp-1'>{step?.title}</span>
                                            <span className='text-[14px] xl:text-[16px] text-center text-[#525252]'>{step?.description}</span>
                                        </div>
                                    )
                                )
                            }
                        })
                    }
                </div>
            </div>
        </div>
    )
}
