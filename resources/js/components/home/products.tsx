import { divideText } from '@/lib/functions/textDivider';
import { motion } from 'framer-motion';
import { useTranslation } from 'react-i18next';

export default function Products({ data }: { data: any }) {
    const { t } = useTranslation();
    return (
        <div className="relative flex min-h-fit flex-col-reverse items-center justify-center gap-[50px] py-[100px] xl:min-h-[789px] xl:flex-row 2xl:gap-[100px] 3xl:gap-[148px] 3xl:ps-[312px] 3xl:pe-[145px]">
            <img
                src="/images/backgrounds/new/productsBg.png"
                alt="background"
                className="absolute top-0 left-0 hidden h-full w-full object-cover xl:block"
            />
            <img
                src="/images/backgrounds/new/tabletProducts.png"
                alt="background"
                className="absolute top-0 left-0 hidden h-full w-full object-cover md:block xl:hidden"
            />
            <img
                src="/images/backgrounds/new/smallbg.png"
                alt="background"
                className="absolute top-0 left-0 block h-full w-full object-cover md:hidden"
            />
            <div className="z-2 flex max-w-[604px] flex-col justify-center px-[20px] 3xl:max-w-[704px]">
                <div className="relative z-2 ms-[10px] flex h-[40px] w-fit items-center rounded-full bg-[#805433] px-4 text-[16px] text-white md:ms-[25px] md:h-[55px] md:px-6 md:text-[26px]">
                    {t('products.sectionTitle')}
                    <div className="absolute -start-[5px] top-[50%] h-[10px] w-[10px] -translate-y-1/2 rotate-[45deg] bg-[#A1CC39] md:-start-[7px] md:h-[14px] md:w-[14px]" />
                </div>
                <motion.span
                    initial={{ opacity: 0, translateX: -100 }}
                    whileInView={{ opacity: 1, translateX: 0 }}
                    transition={{ duration: 1 }}
                    className="mt-[50px] text-[16px] leading-[180%] text-[#000000] md:text-[36px] 3xl:text-[44px]"
                >
                    <mark className="mark-main">{divideText(data?.products?.title, 6, { preserveWords: true, trim: true })[0] + ' '}</mark>
                    {divideText(data?.products?.title, 6, { preserveWords: true, trim: true })[1] + ' '}
                    <mark className="mark-main">{divideText(data?.products?.title, 6, { preserveWords: true, trim: true })[2] + ' '}</mark>
                    {divideText(data?.products?.title, 6, { preserveWords: true, trim: true })[3] + ' '}
                    <mark className="mark-main">{divideText(data?.products?.title, 6, { preserveWords: true, trim: true })[4] + ' '}</mark>
                    {divideText(data?.products?.title, 6, { preserveWords: true, trim: true })[5] + ' '}
                </motion.span>
                <motion.div
                    initial={{ opacity: 0, translateY: 100 }}
                    whileInView={{ opacity: 1, translateY: 0 }}
                    transition={{ duration: 1 }}
                    className="mt-[30px] flex max-w-[559px] flex-col leading-[140%] md:mt-[30px] md:leading-[40px] 3xl:mt-[30px] 3xl:max-w-[669px] 3xl:leading-[50px]"
                >
                    <span className="text-[14px] text-[#2E2D2D] md:text-[18px] 3xl:text-[22px]">{data?.products?.description}</span>
                </motion.div>
            </div>
            <motion.div
                initial={{ opacity: 0, translateX: -100 }}
                whileInView={{ opacity: 1, translateX: 0 }}
                transition={{ duration: 1 }}
                className="relative hidden ps-[102px] pb-[86px] md:flex"
            >
                <img
                    src={
                        data?.products?.image ??
                        'https://images.unsplash.com/photo-1597113366853-fea190b6cd82?q=80&w=2670&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'
                    }
                    alt="Wood"
                    className="z-2 h-[240px] w-[240px] rounded-[28px] outline-[16px] outline-white md:h-[494px] md:w-[506px] lg:h-[394px] lg:w-[407px] 3xl:h-[494px] 3xl:w-[507px]"
                />
                <div className="absolute start-0 bottom-0 z-1 h-[240px] w-[240px] rounded-[28px] bg-gradient-to-br from-[#462812]/20 to-[#A1CC39]/20 p-6 md:h-[494px] md:w-[506px] lg:h-[394px] lg:w-[407px] 3xl:h-[494px] 3xl:w-[507px]">
                    <div className="h-full w-full rounded-[5px] bg-white" />
                </div>
            </motion.div>
            <motion.div
                initial={{ opacity: 0, translateX: -50 }}
                whileInView={{ opacity: 1, translateX: 0 }}
                transition={{ duration: 1 }}
                className="relative flex ps-[102px] pb-[86px] md:hidden"
            >
                <img
                    src="https://images.unsplash.com/photo-1597113366853-fea190b6cd82?q=80&w=2670&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                    alt="Wood"
                    className="z-2 h-[240px] w-[240px] rounded-[28px] outline-[16px] outline-white md:h-[494px] md:w-[506px] lg:h-[394px] lg:w-[407px] 3xl:h-[494px] 3xl:w-[507px]"
                />
                <div className="absolute start-0 bottom-0 z-1 h-[240px] w-[240px] rounded-[28px] bg-gradient-to-br from-[#462812]/20 to-[#A1CC39]/20 p-6 md:h-[494px] md:w-[506px] lg:h-[394px] lg:w-[407px] 3xl:h-[494px] 3xl:w-[507px]">
                    <div className="h-full w-full rounded-[5px] bg-white" />
                </div>
            </motion.div>
        </div>
    );
}
