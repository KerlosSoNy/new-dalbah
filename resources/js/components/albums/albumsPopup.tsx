import { useEffect, useRef, useState } from 'react';
import { useTranslation } from 'react-i18next';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import { Swiper, SwiperSlide } from 'swiper/react';

interface PopupSliderProps {
    isOpen: boolean;
    onClose: () => void;
    galleryItems: any[] | null;
    title: string;
    description: string;
}

export default function AlbumsPopUp({ isOpen, onClose, galleryItems, title, description }: PopupSliderProps) {
    const { i18n, t } = useTranslation();
    const [showAllImages, setShowAllImages] = useState(false);
    const [selectedItem, setSelectedItem] = useState<any>(null);
    const storeSwiperRef = useRef<any>(null);

    useEffect(() => {
        return () => {
            if (storeSwiperRef.current) {
                storeSwiperRef.current.destroy();
            }
        };
    }, []);

    useEffect(() => {
        if (!isOpen) {
            setShowAllImages(false);
        }
    }, [isOpen]);

    useEffect(() => {
        if (isOpen) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'unset';
        }
    }, [isOpen]);

    if (!isOpen) return null;

    const displayedImages = showAllImages ? galleryItems : galleryItems?.slice(0, 2);
    const hasMoreImages = galleryItems?.length && galleryItems?.length > 3;
    if (!isOpen) return null;

    return (
        <div className="fixed inset-0 z-100 flex items-center justify-center bg-white/50">
            <div className="relative max-h-[90vh] w-[95%] overflow-y-auto rounded-2xl bg-white px-[30px] pt-[68px] pb-[24px] shadow-lg xl:w-[1030px]">
                {/* Close button */}
                <button title="Close" type="button" onClick={onClose} className="absolute top-[30px] right-[30px] text-gray-500 hover:text-gray-800">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M13 1L1.00081 12.9992M12.9992 13L1 1.00085"
                            stroke="#9B9999"
                            strokeWidth="2"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                        />
                    </svg>
                </button>

                {/* Slider */}
                <div className="relative h-fit w-full">
                    <div className="relative flex w-full flex-col gap-5 md:flex-row">
                        <div className="hide-scrollbar flex max-h-[518px] w-full shrink-0 flex-row gap-[25px] overflow-x-auto md:w-[222px] md:flex-col md:overflow-y-auto">
                            {displayedImages?.map((src, index) => (
                                <img
                                    src={src.image}
                                    key={index}
                                    alt={`Slide ${index + 1}`}
                                    className="h-[156px] w-[156px] shrink-0 cursor-pointer rounded-[28px] object-cover transition-opacity hover:opacity-80 md:w-full"
                                    onClick={() => {
                                        storeSwiperRef.current?.slideTo(index);
                                        setSelectedItem(src);
                                    }}
                                />
                            ))}
                            {hasMoreImages && !showAllImages && (
                                <button
                                    onClick={() => setShowAllImages(true)}
                                    className="relative flex h-[156px] w-full shrink-0 flex-row items-center justify-center gap-2 overflow-hidden rounded-[28px] transition-colors hover:bg-[#6a4529]"
                                >
                                    <img
                                        src={galleryItems?.length > 3 ? galleryItems[2].image : galleryItems[0].image}
                                        alt=""
                                        className="absolute h-full w-full object-cover"
                                    />
                                    <div className="absolute h-full w-full bg-[#000] opacity-20" />
                                    <span className="relative text-[20px] font-medium text-white">
                                        {i18n.language === 'ar' ? 'عرض المزيد' : 'See More'}
                                    </span>
                                    <span className="relative text-[20px] font-bold text-white opacity-80">({galleryItems?.length - 3})</span>
                                </button>
                            )}
                            {showAllImages && hasMoreImages && (
                                <button
                                    onClick={() => setShowAllImages(false)}
                                    className="w-full py-3 text-[16px] font-medium text-[#805433] hover:underline"
                                >
                                    {i18n.language === 'ar' ? 'عرض أقل' : 'Show Less'}
                                </button>
                            )}
                        </div>
                        <div className="relative w-full md:w-[calc(100%-247px)]">
                            <Swiper
                                id={`${i18n.language}-Store-Categories`}
                                key={`${i18n.language}-Store-Categories`}
                                autoplay={{ delay: 5500 }}
                                spaceBetween={20}
                                loop
                                onInit={(swiper) => {
                                    if (i18n.language === 'ar') {
                                        swiper.changeLanguageDirection('rtl');
                                    }
                                }}
                                onSwiper={(swiper) => {
                                    storeSwiperRef.current = swiper;
                                }}
                                pagination={{ clickable: true }}
                                className="rounded-xl"
                            >
                                {galleryItems?.map((item, index) => (
                                    <SwiperSlide key={index}>
                                        <img
                                            src={item.image}
                                            alt={`Slide ${index + 1}`}
                                            className="h-[315px] w-full rounded-[28px] object-cover md:h-[518px]"
                                        />
                                    </SwiperSlide>
                                ))}
                            </Swiper>
                            <div className="absolute end-[15px] top-[15px] z-2 flex w-[calc(100%-30px)] flex-row items-center justify-between gap-2">
                                <div className="flex flex-row items-center gap-2">
                                    {selectedItem?.is_featured && (
                                        <div className="flex h-[30px] flex-row items-center gap-2 rounded-full border-[1px] border-[#FFE7A6] bg-[#FFE7A6] px-1.5 backdrop-blur-[30px] md:h-[45px] md:px-3">
                                            <svg
                                                className="h-[14px] w-[14px] md:h-[24px] md:w-[24px]"
                                                width="24"
                                                height="24"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg"
                                            >
                                                <path
                                                    d="M3 12C7.5 12 12 7.5 12 3C12 7.5 16.5 12 21 12C16.5 12 12 16.5 12 21C12 16.5 7.5 12 3 12Z"
                                                    stroke="#37291F"
                                                    strokeWidth="1.5"
                                                    strokeLinejoin="round"
                                                />
                                                <path
                                                    d="M2 19.5C2.83333 19.5 4.5 17.8333 4.5 17C4.5 17.8333 6.16667 19.5 7 19.5C6.16667 19.5 4.5 21.1667 4.5 22C4.5 21.1667 2.83333 19.5 2 19.5Z"
                                                    stroke="#37291F"
                                                    strokeWidth="1.5"
                                                    strokeLinejoin="round"
                                                />
                                                <path
                                                    d="M16 5C17 5 19 3 19 2C19 3 21 5 22 5C21 5 19 7 19 8C19 7 17 5 16 5Z"
                                                    stroke="#37291F"
                                                    strokeWidth="1.5"
                                                    strokeLinejoin="round"
                                                />
                                            </svg>
                                            <span className="text-[15px] text-[#37291F] md:text-[17px]"> {t('albums.badge.featured')}</span>
                                        </div>
                                    )}
                                    {selectedItem?.is_new && (
                                        <div className="flex h-[30px] flex-row items-center gap-2 rounded-full border-[1px] border-[#6E8535] bg-[#6E8535] px-1.5 backdrop-blur-[30px] md:h-[45px] md:px-3">
                                            <svg
                                                className="h-[14px] w-[14px] md:h-[24px] md:w-[24px]"
                                                width="24"
                                                height="24"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg"
                                            >
                                                <path
                                                    d="M4 11V15C4 18.2998 4 19.9497 5.02513 20.9749C6.05025 22 7.70017 22 11 22H13C16.2998 22 17.9497 22 18.9749 20.9749C20 19.9497 20 18.2998 20 15V11"
                                                    stroke="#FFFFFF"
                                                    strokeWidth="1.5"
                                                    strokeLinecap="round"
                                                    strokeLinejoin="round"
                                                />
                                                <path
                                                    d="M3 9C3 8.25231 3 7.87846 3.20096 7.6C3.33261 7.41758 3.52197 7.26609 3.75 7.16077C4.09808 7 4.56538 7 5.5 7H18.5C19.4346 7 19.9019 7 20.25 7.16077C20.478 7.26609 20.6674 7.41758 20.799 7.6C21 7.87846 21 8.25231 21 9C21 9.74769 21 10.1215 20.799 10.4C20.6674 10.5824 20.478 10.7339 20.25 10.8392C19.9019 11 19.4346 11 18.5 11H5.5C4.56538 11 4.09808 11 3.75 10.8392C3.52197 10.7339 3.33261 10.5824 3.20096 10.4C3 10.1215 3 9.74769 3 9Z"
                                                    stroke="#FFFFFF"
                                                    strokeWidth="1.5"
                                                    strokeLinejoin="round"
                                                />
                                                <path
                                                    d="M6 3.78571C6 2.79949 6.79949 2 7.78571 2H8.14286C10.2731 2 12 3.7269 12 5.85714V7H9.21429C7.43908 7 6 5.56091 6 3.78571Z"
                                                    stroke="#FFFFFF"
                                                    strokeWidth="1.5"
                                                    strokeLinejoin="round"
                                                />
                                                <path
                                                    d="M18 3.78571C18 2.79949 17.2005 2 16.2143 2H15.8571C13.7269 2 12 3.7269 12 5.85714V7H14.7857C16.5609 7 18 5.56091 18 3.78571Z"
                                                    stroke="#FFFFFF"
                                                    strokeWidth="1.5"
                                                    strokeLinejoin="round"
                                                />
                                                <path d="M12 11V22" stroke="#FFFFFF" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
                                            </svg>
                                            <span className="text-[15px] text-[#FFFFFF] md:text-[17px]"> {t('albums.badge.new')}</span>
                                        </div>
                                    )}
                                </div>
                                {/* <div className="flex h-[30px] flex-row items-center gap-2 rounded-full bg-[#805433] px-1.5 md:h-[45px] md:px-[18px]">
                                    <svg
                                        className="h-[14px] w-[14px] md:h-[24px] md:w-[24px]"
                                        width="25"
                                        height="24"
                                        viewBox="0 0 25 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M22.044 11.045C22.348 11.4713 22.5 11.6845 22.5 12C22.5 12.3155 22.348 12.5287 22.044 12.955C20.6779 14.8706 17.1892 19 12.5 19C7.81078 19 4.3221 14.8706 2.95604 12.955C2.65201 12.5287 2.5 12.3155 2.5 12C2.5 11.6845 2.65201 11.4713 2.95604 11.045C4.3221 9.12944 7.81078 5 12.5 5C17.1892 5 20.6779 9.12944 22.044 11.045Z"
                                            stroke="white"
                                            strokeWidth="1.5"
                                        />
                                        <path
                                            d="M15.5 12C15.5 10.3431 14.1569 9 12.5 9C10.8431 9 9.5 10.3431 9.5 12C9.5 13.6569 10.8431 15 12.5 15C14.1569 15 15.5 13.6569 15.5 12Z"
                                            stroke="white"
                                            strokeWidth="1.5"
                                        />
                                    </svg>
                                    <span className="text-[15px] text-[#F6F6F6] md:text-[20px]">122k</span>
                                </div> */}
                            </div>
                        </div>
                    </div>
                </div>

                {/* Title + Description */}
                <div className="mt-5 text-start">
                    {/* <h2 className="text-[24px] font-bold text-[#767575]">{selectedItem?.title || title}</h2>
                    <p className="mt-2 text-[17px] text-[#5F5E5E]">{selectedItem?.description || description}</p> */}
                    <h2 className="text-[24px] font-bold text-[#767575]">{title}</h2>
                    <p className="mt-2 text-[17px] text-[#5F5E5E]">{description}</p>
                </div>
                <div className="mx-auto mt-5 flex flex-row items-center justify-center gap-[8px]">
                    <button
                        title="Next"
                        onClick={() => {
                            storeSwiperRef.current?.slideNext();
                            setSelectedItem(galleryItems?.[storeSwiperRef.current?.activeIndex]);
                        }}
                        className={`flex h-[27px] w-[27px] items-center justify-center rounded-full bg-[#805433] shadow-md transition-colors focus:outline-none md:h-[47px] md:w-[47px] ${i18n.language === 'en' && 'rotate-y-180'}`}
                        aria-label="Next plan"
                    >
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M3.5 12H20M20 12L13 5M20 12L13 19"
                                stroke="#FCF8ED"
                                strokeWidth="1.5"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                            />
                        </svg>
                    </button>
                    <button
                        title="Prev"
                        onClick={() => {
                            storeSwiperRef.current?.slidePrev();
                            setSelectedItem(galleryItems?.[storeSwiperRef.current?.activeIndex]);
                        }}
                        className={`flex h-[27px] w-[27px] items-center justify-center rounded-full bg-[#F9F1DC] opacity-50 shadow-md transition-colors focus:outline-none md:h-[47px] md:w-[47px] ${i18n.language === 'en' && 'rotate-y-180'}`}
                        aria-label="Previous plan"
                    >
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11 5L4 12L11 19M4 12H20" stroke="#805433" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    );
}
