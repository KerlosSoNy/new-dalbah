import PopupSlider from '@/components/productPopup';
import HomeLayout from '@/layouts/HomeLayout';
import { usePage } from '@inertiajs/react';
import { useState } from 'react';
import { useTranslation } from 'react-i18next';

export default function Products() {
    const { t } = useTranslation('', { keyPrefix: 'categories' });
    const [page, setPage] = useState(1);
    const [open, setOpen] = useState(false);

    const category: any = usePage()?.props?.category;
    const products: any = usePage()?.props?.products;
    const [clickedProduct, setClickedProduct] = useState<any>();
    return (
        <HomeLayout>
            <div className="relative flex h-[642px] w-full flex-col justify-center bg-[#FDF8EB] px-[20px] pt-[140px] pb-[50px] md:h-[682px] md:px-[40px] md:pt-[110px] 2xl:px-[100px]">
                <img src="/images/backgrounds/products.png" alt="Background" className="absolute top-0 left-0 h-full w-full object-cover" />
                <div className="absolute top-0 left-0 h-full w-full bg-gradient-to-tr from-[#000]/50 via-[#000]/50 to-[#000]/50" />
                <div className="z-2 flex flex-row flex-wrap items-center gap-5">
                    <span className="text-[32px] font-bold text-white md:text-[55px]">
                        {' '}
                        {t('page.title')} <mark className="bg-white/5 text-white backdrop-blur-2xl">{category.data.name}</mark>{' '}
                    </span>
                    <span className="flex h-[50px] items-center rounded-[22px] bg-[#BAE74D]/10 px-[24px] text-[18px] text-[#A1CC39] md:text-[24px]">
                        {t('page.productsCount', { count: products.data.length })}
                    </span>
                </div>
                <span className="z-2 mt-5 max-w-[1230px] text-[14px] text-[#E6E1E1] md:text-[20px]">{category.data.description}</span>
                {/* <div className="z-2 mt-5 flex flex-row items-center gap-5">
                    <div className="flex h-[30px] flex-row items-center gap-2 rounded-full border-[1px] border-[#FFE7A6] bg-[#805433]/20 px-3 backdrop-blur-[30px] lg:h-[45px]">
                        <svg
                            className="w-[14px] md:w-[24px]"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M3 12C7.5 12 12 7.5 12 3C12 7.5 16.5 12 21 12C16.5 12 12 16.5 12 21C12 16.5 7.5 12 3 12Z"
                                stroke="#FFE7A6"
                                strokeWidth="1.5"
                                strokeLinejoin="round"
                            />
                            <path
                                d="M2 19.5C2.83333 19.5 4.5 17.8333 4.5 17C4.5 17.8333 6.16667 19.5 7 19.5C6.16667 19.5 4.5 21.1667 4.5 22C4.5 21.1667 2.83333 19.5 2 19.5Z"
                                stroke="#FFE7A6"
                                strokeWidth="1.5"
                                strokeLinejoin="round"
                            />
                            <path
                                d="M16 5C17 5 19 3 19 2C19 3 21 5 22 5C21 5 19 7 19 8C19 7 17 5 16 5Z"
                                stroke="#FFE7A6"
                                strokeWidth="1.5"
                                strokeLinejoin="round"
                            />
                        </svg>
                        <span className="text-[12px] text-[#FFE7A6] md:text-[17px]">{t('labels.featured')}</span>
                    </div>
                    <div className="flex h-[30px] flex-row items-center gap-2 rounded-full border-[1px] border-[#A1CC39] bg-[#805433]/20 px-3 backdrop-blur-[30px] lg:h-[45px]">
                        <svg
                            className="w-[14px] md:w-[24px]"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M4 11V15C4 18.2998 4 19.9497 5.02513 20.9749C6.05025 22 7.70017 22 11 22H13C16.2998 22 17.9497 22 18.9749 20.9749C20 19.9497 20 18.2998 20 15V11"
                                stroke="#A1CC39"
                                strokeWidth="1.5"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                            />
                            <path
                                d="M3 9C3 8.25231 3 7.87846 3.20096 7.6C3.33261 7.41758 3.52197 7.26609 3.75 7.16077C4.09808 7 4.56538 7 5.5 7H18.5C19.4346 7 19.9019 7 20.25 7.16077C20.478 7.26609 20.6674 7.41758 20.799 7.6C21 7.87846 21 8.25231 21 9C21 9.74769 21 10.1215 20.799 10.4C20.6674 10.5824 20.478 10.7339 20.25 10.8392C19.9019 11 19.4346 11 18.5 11H5.5C4.56538 11 4.09808 11 3.75 10.8392C3.52197 10.7339 3.33261 10.5824 3.20096 10.4C3 10.1215 3 9.74769 3 9Z"
                                stroke="#A1CC39"
                                strokeWidth="1.5"
                                strokeLinejoin="round"
                            />
                            <path
                                d="M6 3.78571C6 2.79949 6.79949 2 7.78571 2H8.14286C10.2731 2 12 3.7269 12 5.85714V7H9.21429C7.43908 7 6 5.56091 6 3.78571Z"
                                stroke="#A1CC39"
                                strokeWidth="1.5"
                                strokeLinejoin="round"
                            />
                            <path
                                d="M18 3.78571C18 2.79949 17.2005 2 16.2143 2H15.8571C13.7269 2 12 3.7269 12 5.85714V7H14.7857C16.5609 7 18 5.56091 18 3.78571Z"
                                stroke="#A1CC39"
                                strokeWidth="1.5"
                                strokeLinejoin="round"
                            />
                            <path d="M12 11V22" stroke="#A1CC39" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
                        </svg>
                        <span className="text-[12px] text-[#A1CC39] md:text-[17px]">{t('labels.new')}</span>
                    </div>
                </div> */}
            </div>
            <div className="flex flex-col bg-[#FDF8EB] px-4 pt-[40px] pb-[50px] lg:px-[30px] 2xl:px-[92px] 2xl:pt-[85px]">
                <div className="mb-[36px] grid w-full grid-cols-1 gap-x-[20px] gap-y-[20px] md:grid-cols-2 lg:gap-y-[50px] xl:grid-cols-3 2xl:mt-[44px] 4xl:grid-cols-4">
                    {products.data.map((product: any, index: any) => {
                        return (
                            <div
                                onClick={() => {
                                    setClickedProduct(product);
                                    setOpen(true);
                                }}
                                key={index}
                                className="relative flex h-[360px] w-full flex-col justify-end rounded-[25px] px-[8px] pb-[8px] lg:h-[460px] lg:px-[13px] lg:pb-[16px]"
                            >
                                {/* <img
                                    src="https://images.unsplash.com/photo-1515446134809-993c501ca304?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                                    alt="Background"
                                    className="absolute top-0 left-0 h-full w-full rounded-[25px] object-cover"
                                /> */}
                                <img
                                    src={product.cover_image}
                                    alt="Background"
                                    className="absolute top-0 left-0 h-full w-full rounded-[25px] object-cover"
                                />
                                <div className="z-2 flex h-fit w-full flex-col rounded-[22px] bg-[#543824]/60 px-[18px] py-[12px] backdrop-blur-[31.3px]">
                                    <span className="text-[20px] font-bold text-white lg:text-[24px]">{product.title}</span>
                                    <span className="mt-[8px] line-clamp-3 text-[14px] text-[#F6F6F6] lg:text-[17px]">{product.description}</span>
                                </div>
                                {/* <div className="absolute end-[13px] top-[15px] flex h-[30px] flex-row items-center gap-2 rounded-full bg-[#805433] px-1.5 lg:h-[48px] lg:px-[18px]">
                                    <svg
                                        className="w-[14px] lg:w-[24px]"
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
                                    <span className="text-[12px] text-[#F6F6F6] lg:text-[20px]">{product.views_count}</span>
                                </div> */}
                                <div className="absolute start-[13px] top-[15px] z-2 flex flex-row items-center gap-2">
                                    <div className="flex h-[30px] flex-row items-center gap-2 rounded-full border-[1px] border-[#FFE7A6] bg-[#FFE7A6] px-1.5 backdrop-blur-[30px] lg:h-[45px] lg:px-3">
                                        <svg
                                            className="w-[14px] lg:w-[24px]"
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
                                        <span className="text-[12px] text-[#37291F] lg:text-[17px]">
                                            {product.is_featured ? t('labels.featured') : t('labels.new')}
                                        </span>
                                    </div>
                                    {/* <div className="flex h-[30px] flex-row items-center gap-2 rounded-full border-[1px] border-[#6E8535] bg-[#6E8535] px-1.5 backdrop-blur-[30px] lg:h-[45px] lg:px-3">
                                        <svg
                                            className="w-[14px] lg:w-[24px]"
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
                                        <span className="text-[12px] text-[#FFFFFF] lg:text-[17px]">{product.is_featured ? t('labels.featured') : t('labels.new')}</span>
                                    </div> */}
                                </div>
                            </div>
                        );
                    })}
                </div>
                {/* <Pagination currentPage={page} totalPages={4} onPageChange={(page: number) => setPage(page)} /> */}
            </div>
            <PopupSlider
                isOpen={open}
                onClose={() => setOpen(false)}
                images={clickedProduct?.items}
                title={clickedProduct?.title}
                description={clickedProduct?.description}
            />
        </HomeLayout>
    );
}
