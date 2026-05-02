import React from 'react';
import { useTranslation } from 'react-i18next';

interface PaginationProps {
    currentPage: number;
    totalPages: number;
    isDark?: boolean
    withoutMargin?: boolean
    onPageChange: (page: number) => void;
}

export default function Pagination({ isDark, currentPage, totalPages, onPageChange }: PaginationProps) {
    const { i18n } = useTranslation()
    const getPageNumbers = () => {
        const pages: any = [];
        const showEllipsis = totalPages > 7;

        if (!showEllipsis) {
            // Show all pages if total pages are 7 or less
            for (let i = 1; i <= totalPages; i++) {
                pages.push(i);
            }
        } else {
            // Complex pagination with ellipsis
            if (currentPage <= 3) {
                for (let i = 1; i <= 3; i++) pages.push(i);
                pages.push('...');
                pages.push(totalPages);
            } else if (currentPage >= totalPages - 2) {
                pages.push(1);
                pages.push('...');
                for (let i = totalPages - 3; i <= totalPages; i++) pages.push(i);
            } else {
                pages.push(1);
                pages.push('...');
                pages.push(currentPage - 1);
                pages.push(currentPage);
                pages.push(currentPage + 1);
                pages.push('...');
                pages.push(totalPages);
            }
        }

        return pages;
    };
    return (
        <div className={`flex items-center relative z-[10] justify-center space-x-3`}>
            <button
                onClick={() => currentPage > 1 && onPageChange(currentPage - 1)}
                disabled={currentPage === 1}
                className={`${i18n.language === 'en' && "rotate-y-180"} rotate-180 rounded-full disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center bg-[#F9F1DC]  border-[1px]   border-[#F9F1DC] h-[32px] w-[46px] 2xl:h-[46px]`}
                aria-label="Previous page"
            >
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 5L4 12L11 19M4 12H20" stroke="#805433" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
                </svg>
            </button>

            {getPageNumbers().map((page: any, index: number) => (
                <React.Fragment key={index}>
                    {page === '...' ? (
                        <span className={`px-2 2xl:px-4 py-2  ${isDark ? "text-main  text-[16px] 2xl:text-[20px] font-bold -mb-3" : "text-[16px] 2xl:text-[20px] font-bold -mb-3 text-main "}`}>. . .</span>
                    ) : (
                        <button
                            onClick={() => typeof page === 'number' && onPageChange(page)}
                            className={`hover:cursor-pointer px-3 font-bold text-[12px] 2xl:text-[16px] 2xl:px-4 py-1.5 2xl:py-2 rounded-full ${currentPage === page
                                ? 'bg-[#A1CC39] text-[#37291F]'
                                : 'text-[#805433]  bg-[#F9F1DC] border-[1px] border-[#F9F1DC] '
                                }`}
                        >
                            {page}
                        </button>
                    )}
                </React.Fragment>
            ))}

            <button
                onClick={() => currentPage < totalPages && onPageChange(currentPage + 1)}
                disabled={currentPage === totalPages}
                className={`${i18n.language === 'en' && "rotate-y-180"} rotate-180 rounded-full disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center bg-[#F9F1DC]  border-[1px] border-[#F9F1DC] h-[32px] w-[46px] 2xl:h-[46px]`}
                aria-label="Next page"
            >
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.5 12H20M20 12L13 5M20 12L13 19" stroke="#805433" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
                </svg>
            </button>
        </div>
    );
};

