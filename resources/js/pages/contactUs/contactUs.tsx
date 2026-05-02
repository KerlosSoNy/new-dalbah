import InputAndLabel from '@/components/common/inputAndLabel/inputAndLabel';
import InputPhone from '@/components/common/inputPhone/inputPhone';
import Map from '@/components/common/map/Map';
import HomeLayout from '@/layouts/HomeLayout';
import { divideText } from '@/lib/functions/textDivider';
import { usePage } from '@inertiajs/react';
import { useState } from 'react';
import { useTranslation } from 'react-i18next';
import { useContactUs } from './hooks/useContactUs';

export default function ContactUs() {
    const { t, i18n } = useTranslation('', { keyPrefix: 'contactUs' });
    const { errors, handleChangeNumber, loading, handleSubmit, data, setData } = useContactUs();
    const page = usePage<any>();
    const settings: any = usePage().props.settings;
    const settingsObj = settings.reduce((obj: any, item: any) => {
        obj[item.key_name] = item.value;
        return obj;
    }, {});

    const {
        business_contact_number,
        business_contact_email,
        business_name_en,
        business_name_ar,
        business_address_en,
        work_field_ar,
        work_field_en,
        trade_licence_number,
        business_address_ar,
        latitude,
        longitude,
    } = settingsObj;
    const bannerSection = page?.props?.contents?.data.find((content: any) => content.section_key === 'banner');
    const [isFocused, setIsFocused] = useState(false);
    return (
        <HomeLayout>
            {/* Banner */}
            <div className="relative mt-[120px] flex h-fit w-full flex-row items-center justify-center md:h-[412px] lg:justify-end lg:pe-[40px] xl:pe-[100px] 2xl:pe-[172px] 4xl:h-[512px] 4xl:pe-[300px]">
                <img
                    src="/images/backgrounds/contactUsbannar.png"
                    alt=""
                    className={`absolute top-0 left-0 h-full w-full object-cover ${i18n.language === 'en' && 'rotate-y-180'}`}
                />
                <div className="z-2 flex max-w-[95%] flex-col items-center text-center md:max-w-[752px]">
                    <span
                        className={`font-extrabold text-black ${i18n.language === 'ar' ? 'text-[34px] md:text-[48px]' : 'text-[28px] md:text-[38px]'}`}
                    >
                        {divideText(bannerSection?.banner?.title, 3, { preserveWords: true, trim: true })[0]}
                        <span className="ms-1 text-[#D1C7B0]">
                            {divideText(bannerSection?.banner?.title, 3, { preserveWords: true, trim: true })[1]}
                        </span>{' '}
                        {divideText(bannerSection?.banner?.title, 3, { preserveWords: true, trim: true })[2]}
                    </span>
                    <span className="mt-4 max-w-[656px] text-[20px] text-black">{bannerSection?.banner?.description}</span>
                    <div className="mt-[20px] mb-10 flex h-fit w-full flex-col items-start gap-[20px] rounded-[15px] bg-[#EDE7D9]/40 p-3 md:mt-[22px] md:mb-0 md:h-[86px] md:w-fit md:flex-row md:items-center">
                        {/* Call */}
                        <div className="flex flex-row items-center">
                            <div className="flex h-[45px] w-[45px] items-center justify-center rounded-[8px] bg-[#EDE7D9]/40">
                                <svg width="45" height="46" viewBox="0 0 45 46" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="45" height="45" rx="8" transform="matrix(-1 0 0 1 45 0.5)" fill="#EDE7D9" fillOpacity="0.4" />
                                    <path
                                        d="M33.6669 14.3768L30.0556 11.0607C29.928 10.9429 29.7784 10.8515 29.6152 10.7919C29.452 10.7323 29.2786 10.7056 29.105 10.7135C28.9314 10.7213 28.7611 10.7634 28.604 10.8375C28.4469 10.9115 28.3061 11.016 28.1897 11.1448L25.6979 13.8962C25.8183 14.0524 26.1914 14.4128 26.6729 15.0136L28.1536 16.948C28.1926 16.9955 28.2249 17.048 28.2499 17.1042C28.6609 17.8275 28.9171 18.6282 29.002 19.4554C29.087 20.2827 28.9989 21.1186 28.7434 21.9101C28.1576 23.5086 27.2292 24.9602 26.0229 26.1634C24.9124 27.4634 23.5043 28.4773 21.918 29.1191C21.1706 29.4142 20.3632 29.5267 19.5633 29.4473C18.7635 29.3679 17.9942 29.0988 17.3196 28.6625L15.2732 27.3288C14.6352 26.9083 14.2379 26.5599 14.0694 26.4517L11.5776 29.1551C11.4573 29.2808 11.3635 29.4294 11.3019 29.5919C11.2402 29.7545 11.2119 29.9278 11.2187 30.1015C11.2254 30.2752 11.267 30.4458 11.3411 30.6031C11.4152 30.7605 11.5202 30.9013 11.6498 31.0174L15.2611 34.3455C16.2844 35.2707 18.391 35.3668 20.7143 34.6699C22.9084 34.0189 24.9144 32.853 26.5646 31.2697L31.5482 25.9231C32.9902 24.1478 33.9887 22.0557 34.4614 19.8195C34.9549 17.4526 34.6901 15.362 33.6669 14.3768ZM35.2077 12.7668C37.1819 14.569 37.2662 17.5727 36.6884 20.2881C36.161 22.9447 34.9683 25.4247 33.2215 27.497L28.274 32.8797C26.3636 34.7863 23.998 36.1757 21.4004 36.9167C18.7039 37.7337 15.7427 37.8899 13.7685 36.0757L10.1571 32.7596C9.45857 32.1137 9.04387 31.2185 9.00328 30.2689C8.9627 29.3194 9.29953 28.3922 9.94046 27.6893L12.3841 24.9859C12.6965 24.6095 13.1164 24.337 13.5879 24.205C14.054 24.1146 14.537 24.1823 14.9602 24.3972C15.5004 24.7125 16.0119 25.0744 16.489 25.4785L18.5234 26.8242C18.8963 27.0773 19.3288 27.2291 19.7783 27.265C20.2279 27.3008 20.679 27.2193 21.0874 27.0285C22.3328 26.4844 23.4365 25.6623 24.3135 24.6255C25.2835 23.6511 26.038 22.4846 26.5285 21.2012C26.7102 20.7071 26.7785 20.1786 26.7285 19.6546C26.6785 19.1306 26.5115 18.6245 26.2396 18.1735L24.8071 16.3833C24.3667 15.9367 23.964 15.4544 23.6033 14.9415C23.3552 14.5391 23.2492 14.0653 23.3024 13.5958C23.3866 13.1039 23.6222 12.6504 23.9765 12.2982L26.5165 9.65494C27.1636 8.9577 28.0604 8.54378 29.0118 8.50328C29.9632 8.46277 30.8921 8.79896 31.5964 9.43867L35.2077 12.7668Z"
                                        fill="#805433"
                                    />
                                    <path
                                        d="M33.8135 11.8219C33.9989 12.0519 34.1016 12.3508 34.1016 12.6606C34.1016 12.9705 33.9989 13.2693 33.8135 13.4993L29.1845 19.145C28.986 19.3614 28.7229 19.4876 28.4461 19.4991C28.1693 19.5107 27.8985 19.4068 27.6862 19.2076C27.584 19.1033 27.5011 18.9775 27.4424 18.8373C27.3837 18.6972 27.3502 18.5454 27.344 18.3907C27.3378 18.2361 27.3589 18.0815 27.4061 17.936C27.4533 17.7905 27.5257 17.6568 27.6191 17.5427L32.304 11.897C32.3974 11.7788 32.5111 11.6828 32.6384 11.6148C32.7656 11.5468 32.9037 11.5082 33.0445 11.5012C33.1854 11.4942 33.326 11.5189 33.4581 11.574C33.5902 11.6291 33.7111 11.7134 33.8135 11.8219Z"
                                        fill="#805433"
                                    />
                                    <path
                                        d="M19.3332 27.8208C19.5185 28.0501 19.6211 28.3479 19.6211 28.6568C19.6211 28.9656 19.5185 29.2634 19.3332 29.4927L14.6951 35.1197C14.5054 35.3497 14.2416 35.4861 13.9618 35.499C13.682 35.5119 13.4091 35.4001 13.2031 35.1883C12.9971 34.9766 12.8749 34.6821 12.8634 34.3697C12.8518 34.0574 12.9519 33.7527 13.1416 33.5227L17.8244 27.8957C17.9178 27.7779 18.0314 27.6822 18.1586 27.6144C18.2857 27.5467 18.4238 27.5081 18.5646 27.5012C18.7053 27.4942 18.8459 27.5189 18.978 27.5738C19.11 27.6287 19.2308 27.7127 19.3332 27.8208Z"
                                        fill="#805433"
                                    />
                                    <path
                                        d="M19.2671 13.8653C19.4286 14.0106 19.5417 14.1996 19.5919 14.408C19.6422 14.6164 19.6272 14.8347 19.5491 15.0348C19.4709 15.2348 19.333 15.4076 19.1532 15.5308C18.9734 15.654 18.7598 15.722 18.54 15.7262C17.8472 15.7588 17.1958 16.0567 16.7278 16.555C16.2598 17.0533 16.0133 17.7116 16.042 18.3862C16.0474 18.5271 16.0242 18.6677 15.9738 18.7999C15.9233 18.9321 15.8467 19.0533 15.7481 19.1567C15.6495 19.26 15.531 19.3435 15.3993 19.4023C15.2677 19.4611 15.1254 19.494 14.9806 19.4993C14.8358 19.5045 14.6914 19.4819 14.5556 19.4329C14.4198 19.3838 14.2952 19.3091 14.1891 19.2132C14.0829 19.1173 13.9971 19.0019 13.9368 18.8737C13.8764 18.7455 13.8425 18.607 13.8371 18.4661C13.7971 17.8361 13.8887 17.2048 14.1064 16.6102C14.3241 16.0157 14.6634 15.4703 15.1037 15.0069C15.9741 14.094 17.1795 13.5525 18.4579 13.5C18.7665 13.5133 19.0573 13.6445 19.2671 13.8653Z"
                                        fill="#805433"
                                    />
                                </svg>
                            </div>
                            <div className="ms-3 flex flex-col items-start gap-[1px]">
                                <span className="text-[17px] text-[#805433]">{t(`call`)}</span>
                                <span dir="ltr" className="text-[12px] text-[#7A7A7A]">
                                    {business_contact_number}
                                </span>
                            </div>
                        </div>
                        {/* Email */}
                        <div className="flex flex-row items-center">
                            <div className="flex h-[45px] w-[45px] items-center justify-center rounded-[8px] bg-[#EDE7D9]/40">
                                <svg width="45" height="46" viewBox="0 0 45 46" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="45" height="45" rx="8" transform="matrix(-1 0 0 1 45 0.5)" fill="#EDE7D9" fillOpacity="0.4" />
                                    <path
                                        fillRule="evenodd"
                                        clipRule="evenodd"
                                        d="M35.0632 21.7265L27.0779 27.257L30.4646 30.6541C30.557 30.7426 30.6309 30.8486 30.6819 30.9659C30.7329 31.0833 30.76 31.2096 30.7616 31.3375C30.7632 31.4654 30.7393 31.5924 30.6913 31.711C30.6434 31.8296 30.5722 31.9374 30.4821 32.0282C30.392 32.119 30.2847 32.191 30.1665 32.2399C30.0482 32.2887 29.9215 32.3136 29.7935 32.3129C29.6656 32.3123 29.5391 32.2861 29.4213 32.2361C29.3036 32.186 29.197 32.1129 29.1079 32.0212L25.4621 28.3756L23.0489 30.0534C22.8877 30.1652 22.6962 30.2251 22.5 30.2251C22.3038 30.2251 22.1123 30.1652 21.9511 30.0534L19.5379 28.3756L15.9025 32.0212C15.8127 32.111 15.7062 32.1822 15.5889 32.2308C15.4716 32.2793 15.3459 32.3043 15.2189 32.3043C15.092 32.3043 14.9663 32.2793 14.849 32.2308C14.7317 32.1822 14.6251 32.111 14.5354 32.0212C14.4456 31.9314 14.3744 31.8249 14.3258 31.7076C14.2772 31.5903 14.2522 31.4646 14.2522 31.3376C14.2522 31.2107 14.2772 31.085 14.3258 30.9677C14.3744 30.8504 14.4456 30.7439 14.5354 30.6541L17.9221 27.257L9.93679 21.7265V32.3733C9.93405 32.7935 10.0146 33.21 10.1738 33.5989C10.333 33.9877 10.5677 34.3411 10.8644 34.6387C11.161 34.9363 11.5137 35.1721 11.902 35.3326C12.2903 35.4931 12.7066 35.575 13.1268 35.5736H31.8214C32.2416 35.575 32.6579 35.4931 33.0462 35.3326C33.4345 35.1721 33.7872 34.9363 34.0838 34.6387C34.3805 34.3411 34.6152 33.9877 34.7744 33.5989C34.9336 33.21 35.0142 32.7935 35.0114 32.3733L35.0632 21.7265ZM27.6786 18.9197C27.9181 18.9445 28.14 19.0573 28.3013 19.2361C28.4626 19.415 28.5519 19.6473 28.5519 19.8881C28.5519 20.1289 28.4626 20.3612 28.3013 20.5401C28.14 20.7189 27.9181 20.8317 27.6786 20.8565H17.3214C17.1858 20.8705 17.0488 20.8559 16.9192 20.8137C16.7896 20.7714 16.6704 20.7024 16.5691 20.6111C16.4679 20.5198 16.387 20.4083 16.3316 20.2837C16.2762 20.1592 16.2476 20.0244 16.2476 19.8881C16.2476 19.7518 16.2762 19.617 16.3316 19.4925C16.387 19.3679 16.4679 19.2564 16.5691 19.1651C16.6704 19.0738 16.7896 19.0048 16.9192 18.9626C17.0488 18.9203 17.1858 18.9057 17.3214 18.9197H27.6786ZM13.1786 18.4744L10.7343 19.9451L13.1786 21.6436V18.4744ZM31.8214 18.4744V21.5815L34.245 19.9451L31.8214 18.4744ZM27.8029 13.6791C28.0638 13.6956 28.3075 13.8151 28.4804 14.0113C28.6533 14.2074 28.7411 14.4642 28.7246 14.7252C28.7082 14.9861 28.5887 15.2299 28.3925 15.4027C28.1963 15.5756 27.9395 15.6634 27.6786 15.647H22.5C22.239 15.647 21.9888 15.5433 21.8043 15.3588C21.6197 15.1743 21.5161 14.924 21.5161 14.6631C21.5161 14.4021 21.6197 14.1518 21.8043 13.9673C21.9888 13.7828 22.239 13.6791 22.5 13.6791H27.8029ZM18.4193 12.1153L16.2339 14.7148H18.4193V12.1153ZM28.7143 10.4374H20.3146V15.7505C20.3146 16.0087 20.2121 16.2564 20.0295 16.4389C19.8469 16.6215 19.5993 16.7241 19.3411 16.7241H15.105V23.0004L22.5 28.0752L29.8639 23.0004V11.6078C29.8647 11.461 29.8357 11.3156 29.7787 11.1803C29.7218 11.045 29.638 10.9227 29.5325 10.8206C29.4339 10.6991 29.3091 10.6015 29.1674 10.5351C29.0257 10.4688 28.8708 10.4354 28.7143 10.4374ZM19.3929 8.5007H28.7143C29.5384 8.5007 30.3287 8.82805 30.9114 9.41074C31.4941 9.99343 31.8214 10.7837 31.8214 11.6078V16.2684L36.4718 19.0647C36.6254 19.1436 36.7553 19.2619 36.8481 19.4075C36.9409 19.5531 36.9933 19.7207 37 19.8933V32.3733C36.9864 33.7378 36.4347 35.0416 35.465 36.0016C34.4953 36.9616 33.1859 37.5001 31.8214 37.5H13.075C11.7285 37.4731 10.4454 36.9228 9.49798 35.9657C8.55052 35.0086 8.0132 33.72 8 32.3733V19.8933C8.00105 19.7075 8.05524 19.5259 8.15618 19.3699C8.25711 19.2139 8.40058 19.09 8.56964 19.0129L13.1786 16.2166V15.9991C13.1387 15.8427 13.1396 15.6786 13.1813 15.5226C13.223 15.3667 13.3041 15.224 13.4168 15.1084L18.5954 8.89426C18.685 8.76742 18.8049 8.66498 18.9441 8.59625C19.0834 8.52752 19.2377 8.49467 19.3929 8.5007Z"
                                        fill="#805433"
                                    />
                                </svg>
                            </div>
                            <div className="ms-3 flex flex-col items-start gap-[1px]">
                                <span className="text-[17px] text-[#805433]">{t(`email`)}</span>
                                <span dir="ltr" className="text-[12px] text-[#7A7A7A]">
                                    {business_contact_email}
                                </span>
                            </div>
                        </div>
                        {/* Address */}
                        <div className="flex flex-row items-center">
                            <div className="flex h-[45px] w-[45px] items-center justify-center rounded-[8px] bg-[#EDE7D9]/40">
                                <svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        fillRule="evenodd"
                                        clipRule="evenodd"
                                        d="M10.3771 12.2697C10.1538 12.2526 9.9306 12.3051 9.73656 12.4204C9.54251 12.5356 9.38654 12.7084 9.28888 12.9162C9.19122 13.124 9.15637 13.3573 9.18885 13.5857C9.22133 13.8142 9.31965 14.0274 9.47104 14.1975C9.62244 14.3677 9.81993 14.487 10.0379 14.54C10.2559 14.593 10.4843 14.5773 10.6934 14.4948C10.9026 14.4123 11.0829 14.267 11.211 14.0775C11.3391 13.8881 11.409 13.6634 11.4117 13.4325C11.4202 13.1378 11.3169 12.8514 11.1236 12.6342C10.9304 12.417 10.6625 12.2862 10.3771 12.2697ZM10.3771 10.2321C10.9762 10.2426 11.5591 10.4348 12.053 10.7846C12.5469 11.1344 12.93 11.6264 13.1546 12.1992C13.3791 12.7721 13.4352 13.4004 13.3158 14.0058C13.1964 14.6113 12.9068 15.1671 12.4831 15.604C12.0594 16.0409 11.5203 16.3395 10.9331 16.4626C10.346 16.5857 9.73661 16.5279 9.18108 16.2964C8.62555 16.0648 8.14841 15.6698 7.80915 15.1605C7.46989 14.6512 7.28352 14.0502 7.27328 13.4325C7.27328 12.5837 7.60029 11.7696 8.18237 11.1694C8.76444 10.5693 9.55391 10.2321 10.3771 10.2321ZM10.3771 9.01591C9.81403 9.01016 9.25553 9.12063 8.73449 9.34081C8.21346 9.56099 7.74041 9.88644 7.3432 10.298C6.946 10.7095 6.63266 11.1989 6.42165 11.7372C6.21064 12.2755 6.10621 12.8519 6.11452 13.4325C6.23351 15.1573 6.71354 16.8351 7.52159 18.3504C7.89555 19.0925 8.38484 19.7663 8.97003 20.3453C9.3354 20.7388 9.82947 20.9783 10.3564 21.0174C10.8812 20.9819 11.3733 20.7415 11.7324 20.3453C12.3176 19.7663 12.8069 19.0925 13.1809 18.3504C13.9935 16.8371 14.4739 15.1583 14.5879 13.4325C14.592 12.8596 14.4861 12.2916 14.2764 11.7611C14.0666 11.2306 13.7571 10.7482 13.3656 10.3416C12.9742 9.93501 12.5086 9.61233 11.9957 9.39213C11.4828 9.17193 10.9327 9.05857 10.3771 9.05859V9.01591ZM17.6193 2.30574L12.9946 3.90594C12.439 4.08839 11.8672 4.21346 11.2875 4.27932V7.14901C12.726 7.39967 14.0328 8.16468 14.9788 9.30979C15.9248 10.4549 16.4494 11.907 16.4606 13.4111C16.3722 15.4773 15.8083 17.4921 14.8156 19.2892C14.3423 20.2314 13.716 21.083 12.9636 21.8068C12.4716 22.2669 11.8894 22.6125 11.2565 22.8203V24.4418C11.2565 24.5721 11.2316 24.7011 11.1833 24.8215C11.1349 24.9419 11.064 25.0513 10.9747 25.1434C10.8853 25.2355 10.7793 25.3086 10.6625 25.3584C10.5458 25.4083 10.4207 25.434 10.2943 25.434C10.168 25.434 10.0429 25.4083 9.92612 25.3584C9.80938 25.3086 9.70331 25.2355 9.61396 25.1434C9.52461 25.0513 9.45374 24.9419 9.40539 24.8215C9.35703 24.7011 9.33214 24.5721 9.33214 24.4418V22.8203C8.69737 22.6169 8.11432 22.2708 7.62505 21.8068C6.86946 21.0834 6.2396 20.2319 5.76276 19.2892C4.79516 17.4921 4.24948 15.4863 4.16946 13.4325C4.17339 11.9228 4.6947 10.4631 5.6413 9.31137C6.58789 8.15963 7.89883 7.38996 9.34249 7.13835V4.28999C8.76254 4.22052 8.1907 4.09187 7.63539 3.90594L2.95897 2.29508C2.84003 2.25164 2.7126 2.23878 2.58774 2.25759C2.46288 2.27641 2.34436 2.32634 2.24244 2.40305C2.14053 2.47977 2.05829 2.58095 2.00286 2.69784C1.94744 2.81473 1.9205 2.94379 1.92437 3.07384V22.6923C1.92447 23.219 2.08544 23.7323 2.38444 24.1593C2.68344 24.5863 3.10527 24.9054 3.59008 25.0713L8.30788 26.6715C9.6511 27.1327 11.1031 27.1327 12.4463 26.6715L17.071 25.0713C17.6244 24.8822 18.1973 24.7604 18.7781 24.7085V5.50614C18.7804 5.25385 18.8758 5.01193 19.0449 4.8296C19.2141 4.64727 19.4442 4.53824 19.6885 4.52469C19.8153 4.52466 19.9408 4.55073 20.0576 4.60138C20.1745 4.65203 20.2804 4.72624 20.369 4.81965C20.4577 4.91306 20.5274 5.02379 20.574 5.14534C20.6206 5.26689 20.6431 5.39681 20.6404 5.52748V24.7299C21.2339 24.8076 21.817 24.9543 22.3785 25.1673L26.0824 26.6074C26.1951 26.6704 26.3224 26.7004 26.4505 26.6942C26.5785 26.688 26.7025 26.6458 26.809 26.5722C26.9156 26.4986 27.0005 26.3964 27.0548 26.2767C27.1091 26.1569 27.1306 26.0241 27.117 25.8927V6.29558C27.1068 5.75223 26.9359 5.22505 26.6271 4.78464C26.3183 4.34423 25.8864 4.01159 25.3892 3.83127L21.706 2.38042C21.061 2.12842 20.3782 1.99483 19.6885 1.9857C18.9862 1.97089 18.2865 2.07911 17.6193 2.30574ZM19.6885 0.00145577C20.6081 0.0104078 21.5189 0.18739 22.3785 0.524188L26.0824 1.94303C26.94 2.2769 27.6787 2.87228 28.1999 3.64987C28.7211 4.42745 29.0002 5.35033 29 6.29558V25.8927C28.9939 26.3357 28.8853 26.7709 28.6834 27.1619C28.4814 27.553 28.1918 27.8887 27.8387 28.1412C27.4855 28.3937 27.0791 28.5556 26.6531 28.6136C26.227 28.6715 25.7938 28.6238 25.3892 28.4743L21.706 27.0448C20.3935 26.5347 18.9509 26.5046 17.6193 26.9595L12.9946 28.5597C11.2607 29.1468 9.39006 29.1468 7.65608 28.5597L2.97967 26.9595C2.11283 26.6585 1.35924 26.085 0.824789 25.3196C0.290342 24.5542 0.00190163 23.6354 0 22.6923V3.07384C0.00543594 2.6302 0.111683 2.19406 0.310207 1.80043C0.508732 1.40681 0.794004 1.06666 1.14312 0.807312C1.49223 0.547963 1.89546 0.376635 2.32042 0.307085C2.74538 0.237535 3.18025 0.271701 3.59008 0.40684L8.30788 2.01771C9.6511 2.47894 11.1031 2.47894 12.4463 2.01771L17.04 0.417508C17.8935 0.124637 18.7892 -0.0160624 19.6885 0.00145577Z"
                                        fill="#805433"
                                    />
                                </svg>
                            </div>
                            <div className="ms-3 flex flex-col items-start gap-[1px]">
                                <span className="text-[17px] text-[#805433]">{t(`location`)}</span>
                                <span className="line-clamp-2 max-w-[230px] text-start text-[12px] text-[#7A7A7A]">
                                    {i18n.language === 'en' ? business_address_en : business_address_ar}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div className="relative h-fit w-full px-[20px] py-[43px] md:h-[298px] md:px-[40px] xl:h-[338px] 2xl:px-[100px]">
                <img src="/images/backgrounds/contactUsLines.png" alt="Bg" className="absolute start-0 bottom-0" />
                <div className="relative z-2 mx-auto flex h-full w-full max-w-[1238px] flex-col rounded-[16px] border border-[#DCDCDC] bg-gradient-to-r from-[#FFFCF4] to-white px-[40px] py-[20px] xl:px-[110px] xl:py-[22px]">
                    <span className="text-center text-[30px] font-bold text-[#805433] md:text-start">{t(`companyInfo.title`)}</span>
                    <div className="mt-4 hidden flex-row items-center justify-between md:flex lg:gap-[80px] xl:mt-6">
                        <div className="flex flex-col gap-[4px]">
                            <div className="flex h-[50px] w-[50px] items-center justify-center rounded-full border border-[#F0EDED] bg-[#FFFCF4]">
                                <img src="/images/icons/name.svg" alt="Icon" />
                            </div>
                            <span className="font-bold text-[#171A1F] lg:text-[18px] xl:text-[20px]">{t(`companyInfo.nameLabel`)}</span>
                            <span className="text-[#565D6D] lg:text-[18px] xl:text-[20px]">
                                {i18n.language === 'en' ? business_name_en : business_name_ar}
                            </span>
                        </div>
                        <div className="flex flex-col gap-[4px]">
                            <div className="flex h-[50px] w-[50px] items-center justify-center rounded-full border border-[#F0EDED] bg-[#FFFCF4]">
                                <img src="/images/icons/calender.svg" alt="Icon" />
                            </div>
                            <span className="font-bold text-[#171A1F] lg:text-[18px] xl:text-[20px]">{t(`companyInfo.foundedLabel`)}</span>
                            <span className="text-[#565D6D] lg:text-[18px] xl:text-[20px]">1960</span>
                        </div>
                        <div className="flex flex-col gap-[4px]">
                            <div className="flex h-[50px] w-[50px] items-center justify-center rounded-full border border-[#F0EDED] bg-[#FFFCF4]">
                                <img src="/images/icons/work.svg" alt="Icon" />
                            </div>
                            <span className="font-bold text-[#171A1F] lg:text-[18px] xl:text-[20px]">{t(`companyInfo.industryLabel`)}</span>
                            <span className="text-[#565D6D] lg:text-[18px] xl:text-[20px]">
                                {i18n.language === 'en' ? work_field_en : work_field_ar}
                            </span>
                        </div>
                        <div className="flex flex-col gap-[4px]">
                            <div className="flex h-[50px] w-[50px] items-center justify-center rounded-full border border-[#F0EDED] bg-[#FFFCF4]">
                                <img src="/images/icons/note.svg" alt="Icon" />
                            </div>
                            <span className="font-bold text-[#171A1F] lg:text-[18px] xl:text-[20px]">{t(`companyInfo.crnLabel`)}</span>
                            <span className="text-[#565D6D] lg:text-[18px] xl:text-[20px]">{trade_licence_number}</span>
                        </div>
                    </div>
                    <div className="mt-4 grid grid-cols-2 items-center justify-between gap-[20px] md:hidden lg:gap-[80px] xl:mt-11">
                        <div className="flex flex-col items-center gap-[4px]">
                            <div className="flex h-[50px] w-[50px] items-center justify-center rounded-full border border-[#F0EDED] bg-[#FFFCF4]">
                                <img src="/images/icons/name.svg" alt="Icon" />
                            </div>
                            <span className="text-center text-[14px] font-bold text-[#171A1F] xl:text-[20px]">{t(`companyInfo.nameLabel`)}</span>
                            <span className="text-center text-[14px] text-[#565D6D] xl:text-[20px]">{t(`companyInfo.nameValue`)}</span>
                        </div>
                        <div className="flex flex-col items-center gap-[4px]">
                            <div className="flex h-[50px] w-[50px] items-center justify-center rounded-full border border-[#F0EDED] bg-[#FFFCF4]">
                                <img src="/images/icons/calender.svg" alt="Icon" />
                            </div>
                            <span className="text-center text-[14px] font-bold text-[#171A1F] xl:text-[20px]">{t(`companyInfo.foundedLabel`)}</span>
                            <span className="text-center text-[14px] text-[#565D6D] xl:text-[20px]">1960</span>
                        </div>
                        <div className="flex flex-col items-center gap-[4px]">
                            <div className="flex h-[50px] w-[50px] items-center justify-center rounded-full border border-[#F0EDED] bg-[#FFFCF4]">
                                <img src="/images/icons/work.svg" alt="Icon" />
                            </div>
                            <span className="text-center text-[14px] font-bold text-[#171A1F] xl:text-[20px]">{t(`companyInfo.industryLabel`)}</span>
                            <span className="text-center text-[14px] text-[#565D6D] xl:text-[20px]">{t(`companyInfo.industryValue`)}</span>
                        </div>
                        <div className="flex flex-col items-center gap-[4px]">
                            <div className="flex h-[50px] w-[50px] items-center justify-center rounded-full border border-[#F0EDED] bg-[#FFFCF4]">
                                <img src="/images/icons/note.svg" alt="Icon" />
                            </div>
                            <span className="text-center text-[14px] font-bold text-[#171A1F] xl:text-[20px]">{t(`companyInfo.crnLabel`)}</span>
                            <span className="text-center text-[14px] text-[#565D6D] xl:text-[20px]">CRN: 562195909 -ABC</span>
                        </div>
                    </div>
                </div>
            </div>
            {/* Form */}
            <div className="flex h-fit flex-col items-center justify-center gap-6 bg-gradient-to-t from-[#FFFBEE] to-white px-[20px] py-[10px] md:px-[40px] xl:flex-row 2xl:px-[100px] 2xl:py-[40px]">
                <div className="flex w-full flex-col rounded-[20px] border border-[#A6A6A6]/40 bg-white px-[16px] py-[24px] md:px-[28px] md:py-[44px] xl:w-[643px]">
                    <span className="text-[24px] font-bold text-[#805433]">{t('formTitle')}</span>
                    <span className="mt-1 text-[16px] text-[#8D8D8D]">{t(`formSubtitle`)}</span>
                    <div className="mt-8 flex flex-col gap-4">
                        <InputAndLabel
                            setData={setData}
                            error={errors.name}
                            value={data.name}
                            name="name"
                            isWhite
                            label={t(`nameLabel`)}
                            required
                            placeholder={t(`namePlaceholder`)}
                            icon={
                                <svg className="ms-1.5" width="19" height="23" viewBox="0 0 19 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M15.02 3.01001C14.18 2.37001 13.14 2 12 2C9.24 2 7 4.24 7 7C7 9.76 9.24 12 12 12C14.76 12 17 9.76 17 7"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                    <path
                                        d="M20.5901 22C20.5901 18.13 16.7402 15 12.0002 15C7.26015 15 3.41016 18.13 3.41016 22"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                </svg>
                            }
                        />
                        <InputAndLabel
                            setData={setData}
                            error={errors.email}
                            value={data.email}
                            name="email"
                            isWhite
                            label={t(`emailLabel`)}
                            required
                            placeholder={t(`emailPlaceholder`)}
                            icon={
                                <svg width="24" height="23" viewBox="0 0 24 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M22 11.98V14.5C22 18 20 19.5 17 19.5H7C4 19.5 2 18 2 14.5V7.5C2 4 4 2.5 7 2.5H17C20 2.5 22 4 22 7.5"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeMiterlimit="10"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                    <path
                                        d="M17 8L13.87 10.5C12.84 11.32 11.15 11.32 10.12 10.5L7 8"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeMiterlimit="10"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                </svg>
                            }
                        />
                        <InputPhone
                            isContact
                            placeholder={t(`phonePlaceholder`)}
                            value={typeof data?.phone === 'string' ? data?.phone : data?.phone?.data}
                            error={errors?.phone}
                            onChange={handleChangeNumber}
                            label={t(`phoneLabel`)}
                        />

                        <InputAndLabel
                            setData={setData}
                            value={data?.subject}
                            error={errors.subject}
                            name="subject"
                            isWhite
                            label={t(`subjectLabel`)}
                            required
                            placeholder={t(`subjectPlaceholder`)}
                            icon={
                                <svg width="24" height="23" viewBox="0 0 24 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M2 8.5C2 5.35 3.8 4 6.5 4H9.2C9.07 4.38 9 4.8 9 5.25V9.15002C9 10.12 9.32 10.94 9.89 11.51C10.46 12.08 11.28 12.4 12.25 12.4V13.79C12.25 14.3 12.83 14.61 13.26 14.33L16.15 12.4H18.75C19.2 12.4 19.62 12.33 20 12.2V13.9C20 17.05 18.2 18.4 15.5 18.4H6.5C3.8 18.4 2 17.05 2 13.9V12.4"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeMiterlimit="10"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                    <path
                                        d="M22 9.15002C22 10.64 21.24 11.76 20 12.2C19.62 12.33 19.2 12.4 18.75 12.4H16.15L13.26 14.33C12.83 14.61 12.25 14.3 12.25 13.79V12.4C11.28 12.4 10.46 12.08 9.89 11.51C9.32 10.94 9 10.12 9 9.15002V5.25C9 4.8 9.07 4.38 9.2 4C9.64 2.76 10.76 2 12.25 2H18.75C20.7 2 22 3.3 22 5.25"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeMiterlimit="10"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                    <path
                                        d="M7.39844 22H14.5984"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeMiterlimit="10"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                    <path
                                        d="M11 18.3999V21.9999"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeMiterlimit="10"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                    <path d="M18.4955 7.25H18.5045" stroke="#969696" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
                                    <path d="M15.6947 7.25H15.7037" stroke="#969696" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
                                    <path d="M12.8939 7.25H12.9029" stroke="#969696" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
                                </svg>
                            }
                        />
                        <div className="flex flex-col">
                            <label htmlFor={t(`messageLabel`)} className={`mb-2.5 text-[18px] font-[400] text-[#000000]`}>
                                {t(`messageLabel`)}
                                <span className="ms-1 font-bold text-red-500">*</span>
                            </label>
                            <div
                                className={`relative rounded-[10px] border-2 ${isFocused ? 'border-[#A7CF3D]' : errors?.message ? 'border-red-500' : 'border-[#818181]/20'}`}
                            >
                                <textarea
                                    onFocus={() => setIsFocused(true)}
                                    onBlur={() => setIsFocused(false)}
                                    onChange={(e) => setData({ ...data, message: e.target.value })}
                                    id={t(`messageLabel`)}
                                    value={data?.message || ''}
                                    placeholder={t(`messagePlaceholder`)}
                                    className={`relative h-[98px] w-full resize-none rounded-[10px] bg-white/80 px-[50px] py-2.5 text-[#969696] outline-0`}
                                ></textarea>
                                <svg
                                    className="absolute start-[19px] top-2.5"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M9 17.5C9 17.82 8.96 18.13 8.88 18.43C8.79 18.83 8.63001 19.22 8.42001 19.56C7.73001 20.72 6.46 21.5 5 21.5C3.97 21.5 3.04 21.11 2.34 20.47C2.04 20.21 1.77999 19.9 1.57999 19.56C1.20999 18.96 1 18.25 1 17.5C1 16.42 1.43 15.43 2.13 14.71C2.86 13.96 3.88 13.5 5 13.5C6.18 13.5 7.25 14.01 7.97 14.83C8.61 15.54 9 16.48 9 17.5Z"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeMiterlimit="10"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                    <path
                                        d="M6.4917 17.48H3.51172"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeMiterlimit="10"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                    <path
                                        d="M5 16.02V19.01"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeMiterlimit="10"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                    <path
                                        d="M8.5 10.5H15.5"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeMiterlimit="10"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                    <path
                                        d="M22 11.5399V13.4299C22 14.9299 21.5 16.1799 20.62 17.0599C19.75 17.9299 18.5 18.4299 17 18.4299V20.5599C17 21.3599 16.11 21.84 15.45 21.4L11 18.4299H8.88C8.96 18.1299 9 17.8199 9 17.4999C9 16.4799 8.61 15.54 7.97 14.83C7.25 14.01 6.18 13.4999 5 13.4999C3.88 13.4999 2.86 13.96 2.13 14.71C2.04 14.31 2 13.8799 2 13.4299V7.42993C2 4.42993 4 2.42993 7 2.42993H17C20 2.42993 22 4.42993 22 7.42993"
                                        stroke="#969696"
                                        strokeWidth="1.5"
                                        strokeMiterlimit="10"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    />
                                </svg>
                            </div>
                            {
                                <span className="min-h-[15px] text-sm font-bold text-red-500 2xl:min-h-[24px]">
                                    {errors?.message ? t(`${errors?.message}`) : ''}
                                </span>
                            }
                        </div>
                    </div>
                    <button
                        title="Login"
                        type="button"
                        disabled={loading}
                        onClick={handleSubmit}
                        className="mt-[8px] flex h-[58px] items-center justify-center rounded-[15px] bg-[#805433] text-[22px] font-bold text-white"
                    >
                        {loading && <div className="mr-2 h-5 w-5 animate-spin rounded-full border-4 border-white border-t-transparent"></div>}
                        {!loading && t(`submitButton`)}
                    </button>
                </div>
                <div className="flex w-full flex-col gap-[5px] xl:w-[575px]">
                    <div className="flex h-[130px] w-full flex-row items-center bg-[#FDFFF7] pe-5 md:h-[170px]">
                        <div className="flex h-[50px] w-[50px] shrink-0 items-center justify-center rounded-full border border-[#F0EDED] bg-[#FFFCF4]">
                            <img src="/images/icons/location.svg" alt="Icon" />
                        </div>
                        <div className="ms-[14px] flex flex-col">
                            <span className="text-[20px] font-bold text-[#171A1F]">{t(`location`)}</span>
                            <span className="-mt-1 text-[14px] text-[#565D6D] md:text-[20px]">
                                {i18n.language === 'en' ? business_address_en : business_address_ar}
                            </span>
                        </div>
                    </div>
                    <div
                        className={`w-full rounded-[20px] border-[8px] border-[#EDE7D9] xl:w-[575px] 3xl:w-full ${i18n.language === 'ar' ? 'h-[400px] xl:h-[calc(895px-175px)] 2xl:h-[calc(934px-175px)]' : 'h-[400px] xl:h-[calc(914px-175px)] 2xl:h-[calc(954px-175px)]'} relative overflow-hidden`}
                    >
                        <Map
                            latitude={latitude}
                            longitude={longitude}
                            zoom={16}
                            draggable={false}
                            scrollWheelZoom={false}
                            doubleClickZoom={false}
                            address={i18n.language === 'en' ? business_address_en : business_address_ar}
                            className="absolute top-0 left-0 h-full w-full"
                        />
                    </div>
                </div>
            </div>
        </HomeLayout>
    );
}
