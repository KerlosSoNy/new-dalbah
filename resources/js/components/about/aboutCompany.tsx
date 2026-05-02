import { divideText } from '@/lib/functions/textDivider';
import { useTranslation } from 'react-i18next';

export default function AboutCompany({ data }: { data: any }) {
    const { t } = useTranslation();
    return (
        <div className="relative flex h-fit w-full flex-col bg-gradient-to-t from-[#F9F1DC] to-[#Ffffff] to-[35%] px-[20px] pt-[60px] pb-[80px] md:h-[890px] lg:h-[916px] xl:px-[105px] 3xl:h-[1096px]">
            <img src="/images/backgrounds/new/about/lines.png" alt="Lines" className="absolute top-18 left-0 opacity-10" />
            <div className="relative z-2 ms-[10px] flex h-[40px] w-fit items-center rounded-full bg-[#805433] px-4 text-[16px] text-white md:ms-[25px] md:h-[55px] md:px-6 md:text-[26px]">
                {t('about.vision.sectionTitle')}
                <div className="absolute -start-[5px] top-[50%] h-[10px] w-[10px] -translate-y-1/2 rotate-[45deg] bg-[#A1CC39] md:-start-[7px] md:h-[14px] md:w-[14px]" />
            </div>
            <span className="z-2 mt-[40px] text-[24px] text-[#000000] md:text-[44px] 3xl:text-[52px]">
                <mark className="mark-main">{divideText(data?.title, 3, { preserveWords: true, trim: true })[0]}</mark>
                {divideText(data?.title, 3, { preserveWords: true, trim: true })[1]}
                <mark className="mark-main ms-2">{divideText(data?.title, 3, { preserveWords: true, trim: true })[2]}</mark>
            </span>
            <span className="z-2 mt-[10px] w-full text-[12px] text-[#525252] md:mt-[20px] md:max-w-[621px] md:text-[16px] lg:max-w-[789px] 3xl:max-w-[889px] 3xl:text-[18px]">
                {data?.description}
            </span>
            <div className="z-2 mt-[40px] flex flex-col items-center justify-center gap-[22px] md:mt-[88px] md:flex-row lg:gap-[100px] xl:gap-[200px]">
                <div className="flex h-fit max-w-[404px] flex-col 3xl:max-w-[505px]">
                    <div className="relative z-2 flex items-center gap-[15px] pe-[67px] pb-[57px]">
                        <img
                            // src="https://images.unsplash.com/photo-1583418007992-a8e33a92e7ad?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            src={
                                data?.right_image ??
                                'https://images.unsplash.com/photo-1583418007992-a8e33a92e7ad?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'
                            }
                            alt=""
                            className="z-2 h-[248px] w-[254px] rounded-[28px] object-cover outline-[4px] outline-[#BDBDBD] lg:h-[325px] lg:w-[333px] 3xl:h-[425px] 3xl:w-[444px]"
                        />
                        <div className="absolute end-0 bottom-0 z-1 h-[248px] w-[254px] rounded-[28px] bg-gradient-to-br from-[#D3AE92] to-[#C2D19C] to-[30%] p-6 lg:h-[325px] lg:w-[333px] 3xl:h-[425px] 3xl:w-[444px]">
                            <div className="h-full w-full rounded-[5px] bg-gradient-to-t from-[#F9F1DC] to-[#Ffffff] to-[35%]" />
                        </div>
                    </div>
                    <span className="mt-[24px] text-[14px] leading-[30px] text-[#736262] md:ms-[80px] lg:ms-[76px] lg:text-[16px] 3xl:text-[18px]">
                        {data?.right_image_text}
                    </span>
                </div>
                <div className="flex max-w-[404px] flex-col 3xl:max-w-[505px]">
                    <div className="relative z-2 flex items-center gap-[15px] pe-[67px] pb-[57px]">
                        <img
                            // src="https://images.unsplash.com/photo-1660796334912-8ce8e9c2cff0?q=80&w=1760&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            src={
                                data?.left_image ??
                                'https://images.unsplash.com/photo-1660796334912-8ce8e9c2cff0?q=80&w=1760&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'
                            }
                            alt=""
                            className="z-2 h-[248px] w-[254px] rounded-[28px] object-cover outline-[4px] outline-[#C4E475] lg:h-[325px] lg:w-[333px] 3xl:h-[425px] 3xl:w-[444px]"
                        />
                        <div className="absolute end-0 bottom-0 z-1 h-[248px] w-[254px] rounded-[28px] bg-gradient-to-br from-[#D3AE92] to-[#C2D19C] to-[30%] p-6 lg:h-[325px] lg:w-[333px] 3xl:h-[425px] 3xl:w-[444px]"></div>
                    </div>
                    <span className="mt-[24px] text-[14px] leading-[30px] text-[#736262] md:ms-[80px] lg:ms-[76px] lg:text-[16px] 3xl:text-[18px]">
                        {data?.left_image_text}
                    </span>
                </div>
            </div>
        </div>
    );
}
