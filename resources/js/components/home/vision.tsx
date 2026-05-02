import { divideText } from '@/lib/functions/textDivider';
import { motion } from 'framer-motion';
import { useTranslation } from 'react-i18next';

export default function Vision({ data }: { data: any }) {
    const { t, i18n } = useTranslation();
    const [title] = data?.filter((content: any) => content?.vision_title !== null && content?.vision_title !== undefined) ?? [];

    const [cards] = data?.filter((content: any) => content?.vision_cards !== null && content?.vision_cards !== undefined) ?? [];

    const cardsMain: any = [
        { key: 'card1', bg: 'bg-amber-100', textColor: 'text-[#805433]', descColor: 'text-[#805433]' },
        { key: 'card2', bg: 'bg-[#805433]', textColor: 'text-white', descColor: 'text-[#D2D2D2]' },
        { key: 'card3', bg: 'bg-amber-100', textColor: 'text-[#805433]', descColor: 'text-[#805433]' },
        { key: 'card4', bg: 'bg-[#805433]', textColor: 'text-white', descColor: 'text-[#D2D2D2]' },
    ];

    const renderCard = (card: any, index: number) => (
        <div
            key={card?.key || index}
            className={`h-[285px] w-[full] ps-6 pe-6 md:h-[272px] lg:w-[366px] ${cardsMain[index].bg} inline-flex flex-col items-start justify-center gap-3 overflow-hidden rounded-lg shadow-[13px_9px_38px_-9px_rgba(0,0,0,0.10)]`}
        >
            <div className={`justify-start ${cardsMain[index].textColor} text-[38px] leading-[48px] font-medium`}>
                {index + 1 < 10 ? `0${index + 1}` : index + 1}
            </div>
            <div className="flex flex-col items-center justify-center gap-2">
                <span className={`self-stretch ${cardsMain[index].textColor} text-[21px]`}>{card?.title}</span>
                <span className={`justify-start lg:w-80 ${cardsMain[index].descColor} line-clamp-6 text-base leading-normal font-normal`}>
                    {card?.description}
                </span>
            </div>
        </div>
    );

    return (
        <div className="relative flex h-fit w-full flex-col justify-center px-[20px] py-[71px] md:px-[110px] 2xl:px-[195px]">
            <img src="/images/backgrounds/new/vision.png" alt="background" className="absolute top-0 left-0 h-full w-full object-cover" />
            <div className="z-2 flex flex-row items-center gap-[45px] 4xl:justify-center">
                <div className="hidden xl:block">
                    <motion.div
                        initial={{ opacity: 0, translateX: 400 }}
                        whileInView={{ opacity: 1, translateX: 0 }}
                        transition={{ duration: 1 }}
                        id="pc vision"
                        key={'pc vision'}
                        className="hidden flex-col xl:flex"
                    >
                        {renderCard(cards?.vision_cards[0], 0)}
                        <div className="ms-[100px] mt-[28px]">{renderCard(cards?.vision_cards[1], 1)}</div>
                    </motion.div>
                </div>
                <div className="flex flex-col">
                    <div className="relative z-2 ms-[10px] flex h-[40px] w-fit items-center rounded-full bg-[#805433] px-4 text-[16px] text-white md:ms-[25px] md:h-[55px] md:px-6 md:text-[26px]">
                        {t('vision.sectionTitle')}
                        <div className="absolute -start-[5px] top-[50%] h-[10px] w-[10px] -translate-y-1/2 rotate-[45deg] bg-[#A1CC39] md:-start-[7px] md:h-[14px] md:w-[14px]" />
                    </div>
                    <span
                        className={`font-bold ${i18n.language === 'ar' ? 'max-w-[742px]' : 'max-w-[742px]'} mt-[31px] text-[18px] leading-[180%] text-[#15202E] md:text-[44px] md:leading-[88px]`}
                    >
                        {divideText(title?.vision_title?.title, 2, { preserveWords: true, trim: true })[0] + ' '}
                        <mark className="bg-[#CCAA5A]/10 pe-4 text-[#805433]">
                            {divideText(title?.vision_title?.title, 2, { preserveWords: true, trim: true })[1]}
                        </mark>
                    </span>
                    <span className="mt-6 max-w-[542px] text-[18px] leading-[150%] text-black md:text-[24px] md:leading-[51px]">
                        {title?.vision_title?.description}
                    </span>
                </div>
            </div>
            <div className="relative hidden md:block">
                <motion.div
                    initial={{ opacity: 0, translateX: 400 }}
                    whileInView={{ opacity: 1, translateX: 0 }}
                    transition={{ duration: 1 }}
                    id="mobile vision"
                    key={'mobile vision'}
                    className="relative mt-10 flex flex-col justify-between gap-[40px] lg:flex-row lg:gap-0 xl:hidden"
                >
                    {renderCard(cards?.vision_cards[0], 0)}
                    <div className="lg:mt-[90px] xl:ms-[100px] xl:mt-[28px]">{renderCard(cards?.vision_cards[1], 1)}</div>
                </motion.div>
                <motion.div
                    initial={{ opacity: 0, translateX: -400 }}
                    whileInView={{ opacity: 1, translateX: 0 }}
                    transition={{ duration: 1 }}
                    className="re z-2 mt-10 flex flex-col items-center justify-between gap-[40px] lg:flex-row lg:gap-0 xl:justify-center xl:gap-[80px] 2xl:gap-[120px]"
                >
                    <div className="lg:mt-[-90px] xl:ms-32 xl:mt-0 2xl:ms-20 4xl:ms-[450px]">{renderCard(cards?.vision_cards[2], 2)}</div>
                    <div className="lg:mt-[90px] xl:mt-0">{renderCard(cards?.vision_cards[3], 3)}</div>
                </motion.div>
            </div>
            <div className="relative block md:hidden">
                <motion.div
                    initial={{ opacity: 0, translateX: 50 }}
                    whileInView={{ opacity: 1, translateX: 0 }}
                    transition={{ duration: 1 }}
                    id="mobile vision 3"
                    className="relative mt-10 flex flex-col justify-between gap-[40px] lg:flex-row lg:gap-0 xl:hidden"
                >
                    {renderCard(cards?.vision_cards[0], 0)}
                    <div className="lg:mt-[90px] xl:ms-[100px] xl:mt-[28px]">{renderCard(cards?.vision_cards[1], 1)}</div>
                </motion.div>
                <motion.div
                    initial={{ opacity: 0, translateX: -50 }}
                    whileInView={{ opacity: 1, translateX: 0 }}
                    transition={{ duration: 1 }}
                    id="mobile vision 5"
                    className="re z-2 mt-10 flex flex-col items-center justify-between gap-[40px] lg:flex-row lg:gap-0 xl:justify-center xl:gap-[120px]"
                >
                    <div className="lg:mt-[-90px] xl:ms-48 xl:mt-0 4xl:ms-[580px]">{renderCard(cards?.vision_cards[2], 2)}</div>
                    <div className="lg:mt-[90px] xl:mt-0">{renderCard(cards?.vision_cards[3], 3)}</div>
                </motion.div>
            </div>
        </div>
    );
}
