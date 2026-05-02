import HomeLayout from '@/layouts/HomeLayout'
import VideoPlayer from '../components/videoPlayer';
import { useTranslation } from 'react-i18next';

export default function Aboutus() {
    const { t, i18n } = useTranslation();
    return (
        <HomeLayout>
            <div className='flex flex-col bg-[#FDF8EB] mt-[141px]'>
                <div className='w-full h-[774px] relative flex flex-col items-start justify-center  px-[100px]'>
                    <img src="/images/backgrounds/aboutUs.png" alt="Background" className='w-full h-full absolute top-0 left-0 object-cover' />
                    <div className="absolute top-0 left-0 w-full h-full bg-gradient-to-tr from-[#000]/20 via-[#000]/20 to-[#000]/20" />
                    <span className={` text-white z-2  ${i18n.language === 'ar' ? 'text-[76px] leading-[122px]' : 'text-[56px]'}`}>
                        {t('heroSection.titlePart1')} <br /> {t('heroSection.titlePart2')} <mark className='bg-white/5 !backdrop-blur-[120px] text-white'>{t('heroSection.titleHighlight')}</mark>
                    </span>
                    <span className='text-[16px] text-white max-w-[1174px] mx-auto mt-[55px] z-2 text-center'>
                        {t('heroSection.description')}
                    </span>
                    <div className='flex flex-row items-center justify-center mt-10 mx-auto gap-5 z-2'>
                        <div className='text-[20px] font-bold text-white px-[24px] h-[62px] rounded-[16px] flex items-center justify-center bg-[#805433]'>
                            {t('heroSection.contactButton')}
                        </div>
                        <span className='text-[#F9F1DC] text-[20px] font-bold px-[11.5px] bg-[#2B1B1B]/10 border backdrop-blur-[20px] border-[#F9F1DC] h-[62px] rounded-[16px] flex items-center justify-center'>
                            {t('heroSection.servicesButton')}
                        </span>
                    </div>
                </div>
            </div>
            <div className="w-full h-[336px] bg-[#F9F1DC] flex flex-row items-center justify-center gap-[200px]">
                <div className="flex flex-col items-center justify-center">
                    <span className="text-[50px] font-bold text-[#585858] leading-[50px]">99%</span>
                    <span className="text-[16px] text-[#585858] mt-[28px]">{t('statsSection.deliveryRate')}</span>
                </div>
                <div className="flex flex-col items-center justify-center">
                    <span className="text-[50px] font-bold text-[#585858] leading-[50px]" dir="ltr">1M+</span>
                    <span className="text-[16px] text-[#585858] mt-[28px]">{t('statsSection.satisfiedClients')}</span>
                </div>
                <div className="flex flex-col items-center justify-center">
                    <span className="text-[50px] font-bold text-[#585858] leading-[50px]" dir="ltr">9+</span>
                    <span className="text-[16px] text-[#585858] mt-[28px]">{t('statsSection.countriesServed')}</span>
                </div>
                <div className="flex flex-col items-center justify-center">
                    <span className="text-[50px] font-bold text-[#585858] leading-[50px]" dir="ltr">25+</span>
                    <span className="text-[16px] text-[#585858] mt-[28px]">{t('statsSection.yearsExperience')}</span>
                </div>
            </div>
            <div className='w-full h-[989px] px-[121px] pb-[130px] pt-[100px] flex flex-col'>
                <span className='text-[44px] text-black'><mark className='text-[#805433] bg-[#CCAA5A]/10'>{t(`rootsSection.titlePart1`)}</mark>{t(`rootsSection.titlePart2`)}<mark className='text-[#805433] bg-[#CCAA5A]/10'> {t(`rootsSection.titlePart3`)}</mark></span>
                <span className='max-w-[789px] text-[#525252] text-[16px]'>{t(`rootsSection.description`)}</span>
                <div className='grid grid-cols-2 items-center justify-center gap-[50px] h-[563px] mt-[84px]'>
                    <div className='flex flex-col justify-end relative rounded-[14px] overflow-hidden h-[563px] px-[30px] pb-[46px]'>
                        <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?q=80&w=1742&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Bg" className='rounded-[14px] absolute left-0 top-0 object-cover w-full h-full' />
                        <span className='text-[28px] text-white z-2'>{t(`rootsSection.woodOrigin`)}</span>
                    </div>
                    <div className='h-full relative'>
                        <VideoPlayer thumbnail="https://images.unsplash.com/photo-1678286157330-5d3c4f976627?q=80&w=1245&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" videoSrc="https://www.youtube.com/watch?v=JibOAweh3zU" />
                    </div>
                </div>
            </div>
            <div className='w-full flex items-center flex-row justify-center h-[512px] bg-[#F9F1DC] gap-[34px]'>
                <img src="/images/backgrounds/aboutMap.png" alt="Map" className='w-[463px] h-[331px]' />
                <div className='flex flex-col'>
                    <span className='max-w-[646px] text-[44px] text-black'>{t(`distributionSection.titlePart1`)} <mark className='text-[#805433] bg-[#CCAA5A]/10'> {t(`distributionSection.titleHighlight1`)}</mark> {t(`distributionSection.titlePart2`)}<mark className='text-[#805433] bg-[#CCAA5A]/10'> {t(`distributionSection.titleHighlight2`)}</mark> </span>
                    <span className='max-w-[693px] text-[16px] text-[#525252] mt-10'>{t(`distributionSection.description`)}</span>
                </div>
            </div>
            <div className='w-full relative flex flex-col min-h-[892px] px-[105px] pt-[100px] pb-[78px]'>
                <span className='text-[44px] text-[#15202E]'>{t(`testimonialsSection.titlePart1`)} <mark className='text-[#805433] bg-[#CCAA5A]/10'>{t(`testimonialsSection.titlePart1`)}</mark> <mark className='text-[#805433] bg-[#CCAA5A]/10'> {t(`testimonialsSection.titlePart2`)}</mark> <mark className='text-[#805433] bg-[#CCAA5A]/10'> {t(`testimonialsSection.titleHighlight`)}</mark> {t(`testimonialsSection.titlePart2`)}</span>
                <span className='max-w-[613px] text-[16px] text-[#525252] mt-6'>{t(`testimonialsSection.description`)}</span>
                <div className='w-full flex flex-row justify-between mt-[70px]'>
                    <div className='flex flex-col p-6 rounded-[16px] shadow-[13px_9px_38px_-9px_rgba(144,182,50,0.25)] max-w-[364px]'>
                        <div className='flex flex-row items-center'>
                            <img src="https://plus.unsplash.com/premium_photo-1673792686302-7555a74de717?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="" className='w-[48px] h-[48px] rounded-full object-cover' />
                            <div className='flex flex-col ms-4'>
                                <span className='text-[21px] text-[#15202E]'>روبي جورج</span>
                                <span className='text-[#3DC228] text-[12px] mt-2'>{t(`testimonialsSection.volunteerText`)}</span>
                            </div>
                        </div>
                        <span className='text-[16px] text-[#525252] mt-6'>{t(`testimonialsSection.testimonial`)}</span>
                        <div className='flex flex-row gap-1 mt-4'>
                            {
                                [1, 2, 3, 4, 5].map((_, index) => (
                                    <svg key={index} width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clipPath="url(#clip0_426_4495)">
                                            <path d="M8.5 11.2122L5.83258 12.9003C5.34409 13.2096 4.74633 12.7523 4.87488 12.1739L5.58191 8.9995L3.22301 6.86081C2.79237 6.47073 3.02376 5.73094 3.58938 5.68386L6.69387 5.40812L7.90867 2.40857C8.1272 1.86381 8.8728 1.86381 9.09133 2.40857L10.3061 5.40139L13.4106 5.67713C13.9762 5.72421 14.2076 6.46401 13.777 6.85408L11.4181 8.99277L12.1251 12.1672C12.2537 12.7456 11.6559 13.2029 11.1674 12.8935L8.5 11.2122Z" fill="#FFB525" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_426_4495">
                                                <rect width="16" height="16" fill="white" transform="matrix(-1 0 0 1 16 0)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                ))
                            }
                        </div>
                    </div>
                    <div className='flex flex-col p-6 rounded-[16px] shadow-[13px_9px_38px_-9px_rgba(144,182,50,0.25)] max-w-[364px]'>
                        <div className='flex flex-row items-center'>
                            <img src="https://plus.unsplash.com/premium_photo-1673792686302-7555a74de717?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="" className='w-[48px] h-[48px] rounded-full object-cover' />
                            <div className='flex flex-col ms-4'>
                                <span className='text-[21px] text-[#15202E]'>روبي جورج</span>
                                <span className='text-[#3DC228] text-[12px] mt-2'>{t(`testimonialsSection.volunteerText`)}</span>
                            </div>
                        </div>
                        <span className='text-[16px] text-[#525252] mt-6'>{t(`testimonialsSection.testimonial`)}</span>
                        <div className='flex flex-row gap-1 mt-4'>
                            {
                                [1, 2, 3, 4, 5].map((_, index) => (
                                    <svg key={index} width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clipPath="url(#clip0_426_4495)">
                                            <path d="M8.5 11.2122L5.83258 12.9003C5.34409 13.2096 4.74633 12.7523 4.87488 12.1739L5.58191 8.9995L3.22301 6.86081C2.79237 6.47073 3.02376 5.73094 3.58938 5.68386L6.69387 5.40812L7.90867 2.40857C8.1272 1.86381 8.8728 1.86381 9.09133 2.40857L10.3061 5.40139L13.4106 5.67713C13.9762 5.72421 14.2076 6.46401 13.777 6.85408L11.4181 8.99277L12.1251 12.1672C12.2537 12.7456 11.6559 13.2029 11.1674 12.8935L8.5 11.2122Z" fill="#FFB525" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_426_4495">
                                                <rect width="16" height="16" fill="white" transform="matrix(-1 0 0 1 16 0)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                ))
                            }
                        </div>
                    </div>
                </div>
                <div className='w-full flex flex-row justify-between mt-[70px]'>
                    <div className='flex flex-col p-6 rounded-[16px] shadow-[13px_9px_38px_-9px_rgba(144,182,50,0.25)] max-w-[364px]'>
                        <div className='flex flex-row items-center'>
                            <img src="https://plus.unsplash.com/premium_photo-1673792686302-7555a74de717?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="" className='w-[48px] h-[48px] rounded-full object-cover' />
                            <div className='flex flex-col ms-4'>
                                <span className='text-[21px] text-[#15202E]'>روبي جورج</span>
                                <span className='text-[#3DC228] text-[12px] mt-2'>{t(`testimonialsSection.volunteerText`)}</span>
                            </div>
                        </div>
                        <span className='text-[16px] text-[#525252] mt-6'>{t(`testimonialsSection.testimonial`)}</span>
                        <div className='flex flex-row gap-1 mt-4'>
                            {
                                [1, 2, 3, 4, 5].map((_, index) => (
                                    <svg key={index} width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clipPath="url(#clip0_426_4495)">
                                            <path d="M8.5 11.2122L5.83258 12.9003C5.34409 13.2096 4.74633 12.7523 4.87488 12.1739L5.58191 8.9995L3.22301 6.86081C2.79237 6.47073 3.02376 5.73094 3.58938 5.68386L6.69387 5.40812L7.90867 2.40857C8.1272 1.86381 8.8728 1.86381 9.09133 2.40857L10.3061 5.40139L13.4106 5.67713C13.9762 5.72421 14.2076 6.46401 13.777 6.85408L11.4181 8.99277L12.1251 12.1672C12.2537 12.7456 11.6559 13.2029 11.1674 12.8935L8.5 11.2122Z" fill="#FFB525" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_426_4495">
                                                <rect width="16" height="16" fill="white" transform="matrix(-1 0 0 1 16 0)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                ))
                            }
                        </div>
                    </div>
                    <div className='flex flex-col p-6 rounded-[16px] shadow-[13px_9px_38px_-9px_rgba(144,182,50,0.25)] max-w-[364px]'>
                        <div className='flex flex-row items-center'>
                            <img src="https://plus.unsplash.com/premium_photo-1673792686302-7555a74de717?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="" className='w-[48px] h-[48px] rounded-full object-cover' />
                            <div className='flex flex-col ms-4'>
                                <span className='text-[21px] text-[#15202E]'>روبي جورج</span>
                                <span className='text-[#3DC228] text-[12px] mt-2'>{t(`testimonialsSection.volunteerText`)}</span>
                            </div>
                        </div>
                        <span className='text-[16px] text-[#525252] mt-6'>{t(`testimonialsSection.testimonial`)}</span>
                        <div className='flex flex-row gap-1 mt-4'>
                            {
                                [1, 2, 3, 4, 5].map((_, index) => (
                                    <svg key={index} width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clipPath="url(#clip0_426_4495)">
                                            <path d="M8.5 11.2122L5.83258 12.9003C5.34409 13.2096 4.74633 12.7523 4.87488 12.1739L5.58191 8.9995L3.22301 6.86081C2.79237 6.47073 3.02376 5.73094 3.58938 5.68386L6.69387 5.40812L7.90867 2.40857C8.1272 1.86381 8.8728 1.86381 9.09133 2.40857L10.3061 5.40139L13.4106 5.67713C13.9762 5.72421 14.2076 6.46401 13.777 6.85408L11.4181 8.99277L12.1251 12.1672C12.2537 12.7456 11.6559 13.2029 11.1674 12.8935L8.5 11.2122Z" fill="#FFB525" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_426_4495">
                                                <rect width="16" height="16" fill="white" transform="matrix(-1 0 0 1 16 0)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                ))
                            }
                        </div>
                    </div>
                </div>

                <img src="/images/backgrounds/man.png" alt="Man" className='absolute bottom-0 left-1/2 -translate-x-1/2' />
            </div>
            <div className='flex flex-col justify-center pe-[80px] items-end h-[521px] bg-[#F9F1DC] w-full relative'>
                <img src="/images/icons/sliceOfWood.png" alt="Wood" className='absolute bottom-0 start-0' />
                <div className='flex flex-col max-w-[807px]'>
                    <span className='text-[44px] text-[#383737]'><span className='text-[#805433]'>{t(`ctaSection.titlePart1`)}</span> {t(`ctaSection.titlePart2`)}<mark className='text-[#805433] bg-[#CCAA5A]/10'> {t(`ctaSection.titleHighlight`)}</mark></span>
                    <span className='text-[22px] text-[#6A6A6A] mt-5'>{t(`ctaSection.description`)}</span>
                    <div className='flex flex-row items-center justify-start mt-5  gap-5 z-2'>
                        <div className='text-[20px] font-bold text-white px-[24px] h-[62px] rounded-[16px] flex items-center justify-center bg-[#805433]'>
                            {t(`ctaSection.contactButton`)}
                        </div>
                        <span className='text-[#805433] text-[20px] font-bold px-[11.5px] b border backdrop-blur-[20px] border-[#805433] h-[62px] rounded-[16px] flex items-center justify-center'>
                            {t(`ctaSection.servicesButton`)}
                        </span>
                    </div>
                </div>
            </div>
        </HomeLayout>
    )
}
