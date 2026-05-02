import { Box, ClipboardCheck, Package, Truck } from 'lucide-react';
import { useTranslation } from 'react-i18next';

export default function ServiceFeatures({ features }: { features: any }) {
    const { t } = useTranslation();
    const packagingSteps = [
        { id: 1, icon: <ClipboardCheck className="h-8 w-8 text-[#805433]" /> },
        { id: 2, icon: <Package className="h-8 w-8 text-[#805433]" /> },
        { id: 3, icon: <Box className="h-8 w-8 text-[#805433]" /> },
        { id: 4, icon: <Truck className="h-8 w-8 text-[#805433]" /> },
    ];
    return (
        <div className="relative flex h-fit w-full flex-col bg-gradient-to-b from-[#FFFCF4] to-[#FDF8EB] px-[30px] py-[60px] lg:h-[472px] xl:h-[622px] xl:px-[120px] xl:py-[80px]">
            <img src="/images/backgrounds/new/lastSection.png" alt="Lines" className="absolute start-0 bottom-0 z-1" />
            <span className="relative z-2 text-[44px] text-[#15202E]" dangerouslySetInnerHTML={{ __html: t(`featuresTitle3`) }}></span>
            {/* <span className="relative z-2 mt-4 text-[24px] text-black">{t(`featuresSubtitle2`)}</span> */}
            <div
                className={`grid grid-cols-1 ${features?.length === 2 ? 'lg:grid-cols-2' : features?.length === 4 ? 'lg:grid-cols-4' : 'lg:grid-cols-3'} relative z-4 mt-5 gap-6 xl:mt-10`}
            >
                {features?.length > 0 &&
                    features?.map((item: any, index: number) => (
                        <div
                            key={index}
                            className="flex h-[220px] flex-col items-center rounded-[16px] border border-[#EAEAEA] bg-white px-4 py-4 shadow-[13px_9px_38px_-9px_rgba(144,182,50,0.25)] xl:px-[24px] xl:py-[24px]"
                        >
                            <div className="flex h-[54px] w-[54px] shrink-0 items-center justify-center rounded-full bg-[#FDFAF1]">
                                {packagingSteps[index]?.icon}
                            </div>
                            <h3 className="mt-4 text-[24px] font-bold text-[#805433]" title={item?.title}>
                                {item?.title}
                            </h3>
                            <p className="mt-4 line-clamp-2 text-center text-[16px] text-[#525252]" title={item?.description}>
                                {item?.description}
                            </p>
                        </div>
                    ))}
            </div>
        </div>
    );
}
