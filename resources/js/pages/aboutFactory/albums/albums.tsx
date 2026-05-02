import AlbumsPopUp from '@/components/albums/albumsPopup';
import HomeLayout from '@/layouts/HomeLayout';
import { usePage } from '@inertiajs/react';
import { useState } from 'react';
import { useTranslation } from 'react-i18next';

export default function Albums() {
    const [isOpen, setIsOpen] = useState(false);
    const [selectedItem, setSelectedItem] = useState<any>(null);
    const { t } = useTranslation();
    const manufacturingStage = usePage<any>().props?.manufacturing_stage.data;

    return (
        <HomeLayout>
            <div className="mt-[141px] flex min-h-[1248px] w-full flex-col bg-gradient-to-b from-[#FFFFFF] to-[#FDF8EB] px-[20px] pt-[30px] pb-[50px] md:px-[50px] xl:pt-[73px] 2xl:px-[110px]">
                <div className="flex flex-row items-center gap-[24px]">
                    <div className="flex flex-row">
                        <div className="h-[14px] w-[14px] rotate-[45deg] bg-[#6E8535] md:h-[24px] md:w-[24px]" />
                        <div className="h-[14px] w-[14px] rotate-[45deg] border border-[#6E8535] md:h-[24px] md:w-[24px]" />
                    </div>
                    <span className="text-[22px] font-bold text-black md:text-[44px]">
                        <mark className="bg-[#6E8535]/10 text-[#6E8535]">
                            {' '}
                            {t('albums.header.part1')} {manufacturingStage?.title}
                        </mark>
                    </span>
                </div>
                <div className="mt-[50px] grid grid-cols-1 gap-x-[28px] gap-y-[50px] lg:grid-cols-2 xl:grid-cols-3 2xl:mt-[80px] 3xl:grid-cols-4 4xl:grid-cols-5">
                    {manufacturingStage?.galleries?.map((item: any, index: number) => (
                        <div
                            onClick={() => {
                                setIsOpen(true);
                                setSelectedItem(item);
                            }}
                            className="relative flex h-[470px] w-full flex-col items-end justify-end overflow-hidden rounded-[25px] bg-white p-4 xl:w-[370px] 2xl:w-[404px]"
                            key={index}
                        >
                            <img src={item.cover_image} alt="Backgroudn" className="absolute top-0 left-0 h-full w-full object-cover" />
                            <div className="absolute start-[27px] top-[27px] z-3 flex flex-row items-center gap-[20px]">
                                {item.is_new && (
                                    <div className="relative flex h-[35px] items-center gap-2 rounded-full bg-[#6E8535] px-3 text-[16px] text-white">
                                        <div className="absolute start-[-7px] top-1/2 h-[12px] w-[12px] -translate-y-1/2 rotate-45 bg-[#A1CC39]" />
                                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M4 11.5V15.5C4 18.7998 4 20.4497 5.02513 21.4749C6.05025 22.5 7.70017 22.5 11 22.5H13C16.2998 22.5 17.9497 22.5 18.9749 21.4749C20 20.4497 20 18.7998 20 15.5V11.5"
                                                stroke="white"
                                                strokeWidth="1.5"
                                                strokeLinecap="round"
                                                strokeLinejoin="round"
                                            />
                                            <path
                                                d="M3 9.5C3 8.75231 3 8.37846 3.20096 8.1C3.33261 7.91758 3.52197 7.76609 3.75 7.66077C4.09808 7.5 4.56538 7.5 5.5 7.5H18.5C19.4346 7.5 19.9019 7.5 20.25 7.66077C20.478 7.76609 20.6674 7.91758 20.799 8.1C21 8.37846 21 8.75231 21 9.5C21 10.2477 21 10.6215 20.799 10.9C20.6674 11.0824 20.478 11.2339 20.25 11.3392C19.9019 11.5 19.4346 11.5 18.5 11.5H5.5C4.56538 11.5 4.09808 11.5 3.75 11.3392C3.52197 11.2339 3.33261 11.0824 3.20096 10.9C3 10.6215 3 10.2477 3 9.5Z"
                                                stroke="white"
                                                strokeWidth="1.5"
                                                strokeLinejoin="round"
                                            />
                                            <path
                                                d="M6 4.28571C6 3.29949 6.79949 2.5 7.78571 2.5H8.14286C10.2731 2.5 12 4.2269 12 6.35714V7.5H9.21429C7.43908 7.5 6 6.06091 6 4.28571Z"
                                                stroke="white"
                                                strokeWidth="1.5"
                                                strokeLinejoin="round"
                                            />
                                            <path
                                                d="M18 4.28571C18 3.29949 17.2005 2.5 16.2143 2.5H15.8571C13.7269 2.5 12 4.2269 12 6.35714V7.5H14.7857C16.5609 7.5 18 6.06091 18 4.28571Z"
                                                stroke="white"
                                                strokeWidth="1.5"
                                                strokeLinejoin="round"
                                            />
                                            <path d="M12 11.5V22.5" stroke="white" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
                                        </svg>
                                        {t('albums.badge.new')}
                                    </div>
                                )}
                                {item.is_featured && (
                                    <div className="relative flex h-[35px] items-center gap-2 rounded-full bg-[#805433] px-3 text-[16px] text-white">
                                        <div className="absolute start-[-7px] top-1/2 h-[12px] w-[12px] -translate-y-1/2 rotate-45 bg-[#A1CC39]" />
                                        <div className="absolute -start-5 top-1/2 h-[2px] w-[20px] -translate-y-1/2 bg-[#A1CC39]" />
                                        <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M3.5 12C8 12 12.5 7.5 12.5 3C12.5 7.5 17 12 21.5 12C17 12 12.5 16.5 12.5 21C12.5 16.5 8 12 3.5 12Z"
                                                stroke="white"
                                                strokeWidth="1.5"
                                                strokeLinejoin="round"
                                            />
                                            <path
                                                d="M2.5 19.5C3.33333 19.5 5 17.8333 5 17C5 17.8333 6.66667 19.5 7.5 19.5C6.66667 19.5 5 21.1667 5 22C5 21.1667 3.33333 19.5 2.5 19.5Z"
                                                stroke="white"
                                                strokeWidth="1.5"
                                                strokeLinejoin="round"
                                            />
                                            <path
                                                d="M16.5 5C17.5 5 19.5 3 19.5 2C19.5 3 21.5 5 22.5 5C21.5 5 19.5 7 19.5 8C19.5 7 17.5 5 16.5 5Z"
                                                stroke="white"
                                                strokeWidth="1.5"
                                                strokeLinejoin="round"
                                            />
                                        </svg>

                                        {t('albums.badge.featured')}
                                    </div>
                                )}
                            </div>

                            {/* Main Data */}
                            <div className="z-3 flex w-full flex-col rounded-[22px] bg-gradient-to-b from-[#fff] to-[#FDF9EE] px-[18px] py-[14px]">
                                <span className="text-[24px] font-bold text-[#805433]">{item.title}</span>
                                <span className="my-2 line-clamp-2 text-[17px] text-[#805433]">{item.description}</span>
                                <div className="flex w-full flex-row items-center justify-between">
                                    <div className="flex flex-row items-center">
                                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M6 18.4745C6.1287 19.7829 6.41956 20.6636 7.07691 21.3209C8.25596 22.5 10.1536 22.5 13.9489 22.5C17.7442 22.5 19.6419 22.5 20.8209 21.3209C22 20.1419 22 18.2442 22 14.4489C22 10.6536 22 8.75596 20.8209 7.57691C20.1636 6.91956 19.2829 6.6287 17.9745 6.5"
                                                stroke="#805433"
                                                strokeWidth="1.5"
                                            />
                                            <path
                                                d="M2 10.5C2 6.72876 2 4.84315 3.17157 3.67157C4.34315 2.5 6.22876 2.5 10 2.5C13.7712 2.5 15.6569 2.5 16.8284 3.67157C18 4.84315 18 6.72876 18 10.5C18 14.2712 18 16.1569 16.8284 17.3284C15.6569 18.5 13.7712 18.5 10 18.5C6.22876 18.5 4.34315 18.5 3.17157 17.3284C2 16.1569 2 14.2712 2 10.5Z"
                                                stroke="#805433"
                                                strokeWidth="1.5"
                                            />
                                            <path
                                                d="M2 11.6185C2.61902 11.5398 3.24484 11.501 3.87171 11.5023C6.52365 11.4533 9.11064 12.1763 11.1711 13.5424C13.082 14.8094 14.4247 16.553 15 18.5"
                                                stroke="#805433"
                                                strokeWidth="1.5"
                                                strokeLinejoin="round"
                                            />
                                            <path d="M13 7.5H13.009" stroke="#805433" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
                                        </svg>

                                        <span className="ms-3 me-2 text-[20px] font-bold text-[#805433]">{item.gallery_items_count}</span>
                                        <span className="text-[16px] text-[#805433]">{t('albums.card.imagesCount')}</span>
                                    </div>
                                    {/* <div className="flex flex-row items-center">
                                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M21.544 11.545C21.848 11.9713 22 12.1845 22 12.5C22 12.8155 21.848 13.0287 21.544 13.455C20.1779 15.3706 16.6892 19.5 12 19.5C7.31078 19.5 3.8221 15.3706 2.45604 13.455C2.15201 13.0287 2 12.8155 2 12.5C2 12.1845 2.15201 11.9713 2.45604 11.545C3.8221 9.62944 7.31078 5.5 12 5.5C16.6892 5.5 20.1779 9.62944 21.544 11.545Z" stroke="#805433" strokeWidth="1.5" />
                                                <path d="M15 12.5C15 10.8431 13.6569 9.5 12 9.5C10.3431 9.5 9 10.8431 9 12.5C9 14.1569 10.3431 15.5 12 15.5C13.6569 15.5 15 14.1569 15 12.5Z" stroke="#805433" strokeWidth="1.5" />
                                            </svg>
                                            <span className="text-[20px] font-bold text-[#805433] ms-3 me-2">{item.views_count}</span>
                                            <span className="text-[16px] text-[#805433]">{t("albums.card.viewsCount")}</span>
                                        </div> */}
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
            {selectedItem && (
                <AlbumsPopUp
                    isOpen={isOpen}
                    onClose={() => {
                        setIsOpen(false);
                        setSelectedItem(null);
                    }}
                    galleryItems={selectedItem.gallery_items}
                    title={selectedItem.title}
                    description={selectedItem.description}
                />
            )}
        </HomeLayout>
    );
}
