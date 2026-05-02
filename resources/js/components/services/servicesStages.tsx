import { useTranslation } from 'react-i18next';
import { motion } from 'framer-motion'

export default function ServicesStages({ stages }: { stages: any }) {
    const { t } = useTranslation();
    return (
        <div className='flex flex-col xl:flex-row min-h-fit 3xl:min-h-[689px] relative items-center justify-center 3xl:ps-[145px] 3xl:pe-[145px] py-[80px] lg:py-[30px] xl:py-[100px] gap-0 md:gap-[50px] 2xl:gap-[80px] 3xl:gap-[200px]'>
            <img src="/images/backgrounds/new/bg.png" alt="Lines" className='absolute bottom-0 start-0 rotate-y-180' />
            <motion.div
                initial={{ opacity: 0, translateX: -100 }}
                whileInView={{ opacity: 1, translateX: 0 }}
                transition={{ duration: 1 }}
                id="wood_box"
                className='ps-[102px] pb-[86px] relative'>
                <img src="https://images.unsplash.com/photo-1597113366853-fea190b6cd82?q=80&w=2670&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Wood" className=' w-[270px] md:w-[507px] h-[280px] md:h-[379px] rounded-[22px] z-4 relative' />
                <div className='absolute bottom-0 start-0 bg-gradient-to-br from-[#462812]/20 to-[#A1CC39]/20 w-[270px] md:w-[507px] h-[280px] md:h-[379px] rounded-[22px] z-0 p-6'>
                    <div className='w-full h-full bg-white rounded-[5px]' />
                </div>
            </motion.div>
            <div className='flex flex-col max-w-[604px] 3xl:max-w-[704px] relative z-2 px-[20px]'>
                <motion.span
                    initial={{ opacity: 0, translateX: -100 }}
                    whileInView={{ opacity: 1, translateX: 0 }}
                    transition={{ duration: 1 }}
                    dangerouslySetInnerHTML={{ __html: t("packagingStepsTitle1") }}
                    className='text-[#000000] mt-[50px] text-[32px] md:text-[36px] 3xl:text-[44px] leading-[180%]'>
                </motion.span>
                <motion.span
                    initial={{ opacity: 0, translateX: -100 }}
                    whileInView={{ opacity: 1, translateX: 0 }}
                    transition={{ duration: 1 }}
                    className='text-[22px] text-[#525252] max-w-[758px] mt-[20px] lg:mt-[41px]'>{t(`packagingStepsSubtitle`)}</motion.span>
                <motion.div
                    initial={{ opacity: 0, translateX: -100 }}
                    whileInView={{ opacity: 1, translateX: 0 }}
                    transition={{ duration: 1 }}
                    className='flex flex-col gap-[20px] mt-[30px] lg:mt-[50px] 3xl:mt-[40px] max-w-[559px] 3xl:max-w-[669px] leading-[120%] md:leading-[30px] 3xl:leading-[40px]'>
                    {stages?.length > 0 && stages.map((stage: any, index: number) => (
                        <div key={index} className='flex flex-row items-center gap-5'>
                            <div className='flex flex-row items-center'>
                                < div className='w-[14px] h-[14px] rotate-[45deg] border border-[#805433]' />
                                < div className='w-[14px] h-[14px] rotate-[45deg] -ms-2 bg-[#805433]' />
                            </div>
                            <span className='text-[16px] text-[#525252]'>{stage?.title}</span>
                        </div>
                    ))}
                </motion.div>
            </div>

        </div>
    )
}
