import { divideText } from '@/lib/functions/textDivider';
import { motion } from 'framer-motion';
import { useTranslation } from 'react-i18next'; // or your translation hook

export default function Achivements({ data }: { data: any }) {
    const { t } = useTranslation();

    return (
        <div className="relative -mt-5 flex min-h-fit w-full flex-col items-center justify-center bg-[#FEF9EC] md:-mt-10 xl:-mt-7 xl:min-h-[652px] 2xl:min-h-[752px] 3xl:-mt-6">
            <img
                src="/images/backgrounds/new/achivements.png"
                alt="background"
                className="absolute top-0 left-0 h-full max-h-[852px] !w-full object-cover"
            />
            <div className="z-2 flex h-full w-full flex-col items-center justify-center px-[20px] xl:flex-row xl:items-start 3xl:px-[36px]">
                <motion.div
                    initial={{ opacity: 0, translateX: 400 }}
                    whileInView={{ opacity: 1, translateX: 0 }}
                    transition={{ duration: 1 }}
                    className="relative -ms-4 me-[20px] hidden shrink-0 ps-[62px] pb-[89px] xl:block 3xl:me-[55px]"
                >
                    <motion.img
                        src={data?.achievements?.right_image ?? '/images/backgrounds/new/rightElement.png'}
                        alt="Right Elements"
                        className="h-[400px] w-[300px] 3xl:h-[450px] 3xl:w-[362px]"
                    />
                    <div className="absolute start-3 bottom-5 h-[100px] w-[100px] rotate-12 overflow-hidden rounded-[22px] bg-gradient-to-br from-[#805433] to-[#A1CC39] xl:w-[125px] 3xl:h-[145px] 3xl:w-[145px]">
                        <div className="relative z-2 h-full w-full p-[15px]">
                            <img
                                src="https://images.unsplash.com/photo-1633622800679-bf4dfaa260c1?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                                alt=""
                                className="absolute top-0 left-0 h-full w-full object-cover"
                            />
                            <div className="absolute top-0 left-0 h-full w-full bg-[#805433]/70" />
                            <div className="relative z-2 h-full w-full rounded-[12px] bg-[#FEF9EC]" />
                        </div>
                    </div>
                </motion.div>
                <motion.div
                    initial={{ opacity: 0, translateY: 400 }}
                    whileInView={{ opacity: 1, translateY: 0 }}
                    transition={{ duration: 1 }}
                    className="mt-[30px] flex shrink-0 flex-col md:mt-[20px]"
                >
                    <div className="relative z-2 ms-[10px] flex h-[40px] w-fit items-center rounded-full bg-[#805433] px-4 text-[16px] text-white md:ms-[25px] md:h-[55px] md:px-6 md:text-[26px]">
                        {t('achievements.sectionTitle')}
                        <div className="absolute -start-[5px] top-[50%] h-[10px] w-[10px] -translate-y-1/2 rotate-[45deg] bg-[#A1CC39] md:-start-[7px] md:h-[14px] md:w-[14px]" />
                    </div>
                    <span className="mt-[30px] max-w-[766px] text-[18px] leading-[40px] font-bold text-[#000000] md:mt-10 md:text-[38px] md:leading-[78px] lg:text-[44px] xl:max-w-[566px] xl:text-[28px] xl:leading-[50px] 2xl:max-w-[766px] 2xl:text-[36px] 2xl:leading-[78px] 3xl:text-[44px]">
                        {divideText(data?.achievements?.title, 4, { preserveWords: true, trim: true })[0] + ' '}
                        <mark className="bg-[#5ACC61]/10 text-[#A1CC39]">
                            {divideText(data?.achievements?.title, 4, { preserveWords: true, trim: true })[1] + ' '}
                        </mark>
                        {divideText(data?.achievements?.title, 4, { preserveWords: true, trim: true })[2]}
                        <mark className="mark-main">{divideText(data?.achievements?.title, 4, { preserveWords: true, trim: true })[3]}</mark>
                    </span>
                    <div className="mt-[30px] flex max-w-[606px] flex-col gap-2.5 xl:max-w-[405px] 2xl:mt-[30px] 2xl:max-w-[505px] 3xl:max-w-[606px]">
                        <div className="flex flex-row items-start gap-2">
                            <div className="mt-[20px] h-[14px] w-[14px] shrink-0 rotate-[45deg] bg-[#A1CC39] xl:mt-[15px] 2xl:mt-[20px]" />
                            <span className="text-[14px] leading-[30px] text-[#313030] md:text-[22px] md:leading-[50px] xl:text-[14px] xl:leading-[40px] 2xl:text-[18px] 2xl:leading-[50px] 3xl:text-[22px]">
                                {data?.achievements?.first_point}
                            </span>
                        </div>
                        <div className="flex flex-row items-start gap-3">
                            <div className="mt-[20px] h-[14px] w-[14px] shrink-0 rotate-[45deg] border border-[#A1CC39] xl:mt-[15px] 2xl:mt-[20px]" />
                            <span className="text-[14px] leading-[30px] text-[#676767] md:text-[22px] md:leading-[50px] xl:text-[14px] xl:leading-[40px] 2xl:text-[18px] 2xl:leading-[50px] 3xl:text-[22px]">
                                {data?.achievements?.second_point}
                            </span>
                        </div>
                    </div>
                </motion.div>
                <div className="relative mt-[65px] flex flex-row xl:mt-0">
                    <motion.div
                        key={'mobile Right Element'}
                        initial={{ opacity: 0, translateX: 30 }}
                        whileInView={{ opacity: 1, translateX: 0 }}
                        transition={{ duration: 1 }}
                        className="relative block h-fit w-fit shrink-0 ps-[45px] pb-[55px] md:me-[20px] md:ps-[72px] md:pb-[79px] xl:hidden 3xl:me-[55px]"
                    >
                        <motion.img
                            src="/images/backgrounds/new/rightElement.png"
                            alt="Right Elements"
                            className="h-[123px] w-[100px] md:h-[250px] md:w-[202px]"
                        />
                        <div className="absolute start-3 bottom-5 h-[52px] w-[52px] rotate-12 overflow-hidden rounded-[12px] bg-gradient-to-br from-[#805433] to-[#A1CC39] md:h-[100px] md:w-[100px] md:rounded-[22px] 3xl:h-[145px] 3xl:w-[145px]">
                            <div className="relative z-2 h-full w-full p-[5px] md:p-[15px]">
                                <img
                                    src="https://images.unsplash.com/photo-1633622800679-bf4dfaa260c1?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                                    alt=""
                                    className="absolute top-0 left-0 h-full w-full object-cover"
                                />
                                <div className="absolute top-0 left-0 h-full w-full bg-[#805433]/70" />
                                <div className="relative z-2 h-full w-full rounded-[6px] bg-[#FEF9EC] md:rounded-[12px]" />
                            </div>
                        </div>
                    </motion.div>
                    <motion.div
                        initial={{ opacity: 0, translateX: -30 }}
                        whileInView={{ opacity: 1, translateX: 0 }}
                        transition={{ duration: 1 }}
                        key={'mobile Left Element'}
                        className="relative ms-10 h-fit w-fit pe-[30px] pb-[70px] md:pe-[62px] md:pb-[95px] xl:mt-[25px] xl:pe-[45px] xl:pb-[80px] 2xl:ms-7 2xl:mt-[85px] 3xl:ms-6 3xl:pe-[62px] 3xl:pb-[89px]"
                    >
                        <motion.img
                            src={data.achievements?.left_image ?? '/images/backgrounds/new/leftElement.png'}
                            alt="Left Elements"
                            className="h-[123px] w-[100px] justify-end md:h-[250px] md:w-[202px] xl:h-[400px] xl:w-[300px] 3xl:h-[450px] 3xl:w-[362px]"
                        />
                        <div className="absolute end-0 bottom-10 h-[52px] w-[52px] -rotate-12 rounded-[12px] border-[6px] border-[#FEF9EC] bg-gradient-to-br from-[#805433] to-[#A1CC39] md:h-[100px] md:w-[100px] md:rounded-[22px] xl:h-[125px] xl:w-[125px] 3xl:h-[145px] 3xl:w-[145px]" />
                    </motion.div>
                </div>
            </div>
        </div>
    );
}
