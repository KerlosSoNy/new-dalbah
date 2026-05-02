import { divideText } from '@/lib/functions/textDivider';
import { motion } from 'framer-motion';
import { useTranslation } from 'react-i18next'; // or your translation hook

export default function WeAre({ data }: { data: any }) {
    const { t, i18n } = useTranslation();
    const [title] = data?.filter((content: any) => content?.about_us_title !== null && content?.about_us_title !== undefined) ?? [];

    const [cards] = data?.filter((content: any) => content?.about_us_cards !== null && content?.about_us_cards !== undefined) ?? [];

    const icons = [
        <>
            <img
                src="/images/icons/mosm.png"
                alt="Icon"
                className={`absolute start-0 top-[0px] z-2 ${i18n.language === 'en' ? 'rotate-y-180' : ''}`}
            />
            <div className="absolute -start-[92px] top-[36px] h-[142px] w-[161px] bg-[#FFAB6D] blur-[80px]" />
            <div className="absolute -end-[55px] bottom-[-105px] h-[142px] w-[161px] bg-[#FFAB6D] blur-[80px]" />
        </>,
        <>
            <img
                src="/images/icons/hummer.png"
                alt="Icon"
                className={`absolute start-0 top-[0px] z-2 ${i18n.language === 'en' ? 'rotate-y-180' : ''}`}
            />
            <div className="absolute -start-[92px] top-[36px] h-[142px] w-[161px] bg-[#BAFF13] blur-[80px]" />
            <div className="absolute -end-[55px] bottom-[-105px] h-[142px] w-[161px] bg-[#BAFF13] blur-[80px]" />
        </>,
        <>
            <img
                src="/images/icons/world.png"
                alt="Icon"
                className={`absolute start-0 top-[0px] z-2 ${i18n.language === 'en' ? 'rotate-y-180' : ''}`}
            />
            <div className="absolute -start-[92px] top-[36px] h-[142px] w-[161px] bg-[#FBBB19] blur-[80px]" />
            <div className="absolute -end-[55px] bottom-[-105px] h-[142px] w-[161px] bg-[#FBBB19] blur-[80px]" />
        </>,
    ];
    return (
        <div className="relative flex min-h-fit w-full flex-col items-center justify-center bg-[#FEF9ED] px-[20px] py-[50px] md:px-[60px] md:py-[80px] lg:min-h-[1420px] lg:px-[83px] lg:py-0 xl:min-h-[984px] xl:px-0">
            <img
                src="/images/backgrounds/new/weAre.png"
                alt="background"
                className="absolute top-0 left-0 h-full max-h-[984px] w-full object-cover"
            />
            <div className="relative z-2 flex flex-col items-start">
                <div className="relative z-2 ms-[10px] flex h-[40px] w-fit items-center rounded-full bg-[#805433] px-4 text-[16px] text-white md:ms-[25px] md:h-[55px] md:px-6 md:text-[26px]">
                    {t('weAre.sectionTitle')}
                    <div className="absolute -start-[5px] top-[50%] h-[10px] w-[10px] -translate-y-1/2 rotate-[45deg] bg-[#A1CC39] md:-start-[7px] md:h-[14px] md:w-[14px]" />
                </div>
                <motion.div
                    initial={{ opacity: 0 }}
                    whileInView={{ opacity: 1 }}
                    transition={{ duration: 1 }}
                    className={`z-2 mt-[30px] font-bold text-[#805433] md:mt-[40px] xl:mt-[50px] ${i18n.language === 'en' ? 'text-[16px] md:text-[26px] lg:text-[34px]' : 'text-[18px] md:text-[36px] lg:text-[44px]'}`}
                >
                    <span className="!inline !scale-90">{divideText(title?.about_us_title?.title, 3, { preserveWords: true, trim: true })[0]}</span>
                    <br />
                    <span className="mark-main !inline !scale-90 leading-[150%]">
                        {divideText(title?.about_us_title?.title, 3, { preserveWords: true, trim: true })[1]}{' '}
                    </span>
                    <span className="!inline !scale-90">{divideText(title?.about_us_title?.title, 3, { preserveWords: true, trim: true })[2]}</span>
                </motion.div>
                <motion.div
                    initial={{ opacity: 0, translateY: 150 }}
                    whileInView={{ opacity: 1, translateY: 0 }}
                    transition={{ duration: 1, delay: 0.5 }}
                    className="mx-auto mt-[40px] hidden grid-cols-1 items-center justify-center gap-5 md:mt-[74px] md:gap-[50px] lg:grid-cols-2 xl:grid xl:grid-cols-3 xl:gap-[30px] 2xl:gap-[43px]"
                >
                    {cards?.about_us_cards?.map((card: any, index: number) => (
                        <div
                            key={index}
                            className="relative flex h-[380px] max-w-full flex-col items-center overflow-hidden rounded-[12px] bg-[#805433] px-[18px] pt-[120px] pb-[45px] text-center backdrop-blur-[15.4px] md:h-[420px] md:max-w-[400px] xl:max-w-[391px]"
                        >
                            {icons[index]}
                            <span
                                className={`whitespace-pre-line text-white ${i18n.language === 'en' ? 'text-[20px] md:text-[28px]' : 'text-[24px] md:text-[38px]'}`}
                            >
                                {card?.title}
                            </span>
                            <span className="mt-3 line-clamp-6 text-[15px] leading-relaxed text-white md:text-[17px]">{card?.description}</span>
                        </div>
                    ))}
                </motion.div>
                <div className="flex w-full justify-center">
                    <div className="mx-auto grid w-fit grid-cols-1 items-center justify-center gap-5 md:gap-[50px] lg:grid-cols-2 lg:gap-[40px] xl:hidden">
                        <motion.div
                            initial={{ opacity: 0, translateY: 150 }}
                            whileInView={{ opacity: 1, translateY: 0 }}
                            transition={{ duration: 1, delay: 0.5 }}
                            className="mx-auto mt-[40px] grid grid-cols-1 items-center justify-center gap-5 md:mt-[74px] md:gap-[50px] lg:grid-rows-2 xl:hidden xl:grid-cols-3 xl:gap-[30px] 2xl:gap-[43px]"
                        >
                            {cards?.about_us_cards?.slice(0, 2)?.map((card: any, index: number) => (
                                <div
                                    key={index}
                                    className="relative flex h-[380px] max-w-full flex-col items-center overflow-hidden rounded-[12px] bg-[#805433] px-[18px] pt-[120px] pb-[45px] text-center backdrop-blur-[15.4px] md:h-[420px] md:max-w-[400px] xl:max-w-[391px]"
                                >
                                    {icons[index]}
                                    <span
                                        className={`whitespace-pre-line text-white ${i18n.language === 'en' ? 'text-[20px] md:text-[28px]' : 'text-[24px] md:text-[38px]'}`}
                                    >
                                        {card?.title}
                                    </span>
                                    <span className="mt-3 line-clamp-4 text-[16px] leading-[200%] text-white md:text-[19px]">
                                        {card?.description}
                                    </span>
                                </div>
                            ))}
                        </motion.div>
                        <motion.div
                            initial={{ opacity: 0, translateY: 150 }}
                            whileInView={{ opacity: 1, translateY: 0 }}
                            transition={{ duration: 1, delay: 0.5 }}
                            className="mx-auto grid grid-cols-1 items-center justify-center gap-5 md:mt-[74px] md:gap-[50px] lg:grid-rows-1 xl:hidden xl:grid-cols-3 xl:gap-[30px] 2xl:gap-[43px]"
                        >
                            {cards?.about_us_cards?.slice(2)?.map((card: any, index: number) => (
                                <div
                                    key={index}
                                    className="relative flex h-[380px] max-w-full flex-col items-center overflow-hidden rounded-[12px] bg-[#805433] px-[18px] pt-[120px] pb-[45px] text-center backdrop-blur-[15.4px] md:h-[420px] md:max-w-[400px] xl:max-w-[391px]"
                                >
                                    {icons[2]}
                                    <span
                                        className={`whitespace-pre-line text-white ${i18n.language === 'en' ? 'text-[20px] md:text-[28px]' : 'text-[24px] md:text-[38px]'}`}
                                    >
                                        {card?.title}
                                    </span>
                                    <span className="mt-3 line-clamp-4 text-[16px] leading-[200%] text-white md:text-[19px]">
                                        {card?.description}
                                    </span>
                                </div>
                            ))}
                        </motion.div>
                    </div>
                </div>
            </div>
        </div>
    );
}
