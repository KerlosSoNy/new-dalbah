import { Box, ClipboardCheck, Package, Truck } from "lucide-react";
import { useTranslation } from "react-i18next";

export default function ServicesSteps({ packagingSteps }: { packagingSteps: any }) {
    const { t } = useTranslation();
    const icons = [
        { id: 1, icon: <ClipboardCheck className="w-8 h-8 text-[#fff]" /> },
        { id: 2, icon: <Package className="w-8 h-8 text-[#fff]" /> },
        { id: 3, icon: <Box className="w-8 h-8 text-[#fff]" /> },
        { id: 4, icon: <Truck className="w-8 h-8 text-[#fff]" /> }
    ];
    return (
        <div className='flex w-full flex-col items-center justify-center h-fit md:h-[550px] xl:h-[692px] 3xl:h-[702px] relative bg-[#FFFFFF] px-4 md:px-[30px] xl:px-[120px]'>
            <img src="/images/backgrounds/new/delieverLines.png" alt="Lines" className='absolute bottom-0 start-0' />
            <div className='flex flex-col w-full relative z-2'>
                <span className='text-[44px] text-[#15202E]' dangerouslySetInnerHTML={{ __html: t(`packagingStepsTitle`) }}>
                    {/* مراحل <mark className='mark-main'>خدمة التجهيز و التغليف</mark> */}
                </span>
                <span className='text-[24px] text-[#000000] mt-5'>{t(`packagingStepsSubtitle`)}</span>
                <div className='w-full grid grid-cols-1 md:grid-cols-2 gap-x-[40px] gap-y-[30px] mt-10 md:mt-20 '>
                    {packagingSteps.map((item: any, index: number) => (
                        <div key={index} className="flex shadow-[13px_9px_38px_-9px_rgba(144,182,50,0.25)] items-center border-[#A1CC39] border-s-[4px]  gap-3 p-4 bg-white rounded-[16px]">
                            <div className='w-[54px] shrink-0 h-[54px] rounded-full flex items-center justify-center bg-gradient-to-r from-[#72523B] to-[#A1CC39]'>
                                {icons[index]?.icon}
                            </div>
                            <div>
                                <h3 className="font-bold text-[21px] text-[#805433]">{item.title}</h3>
                                <p className="text-[16px] text-[#525252]">{item.description}</p>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    )
}
