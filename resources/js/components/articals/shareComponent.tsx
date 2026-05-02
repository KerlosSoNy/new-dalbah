import React from 'react'
import { useTranslation } from 'react-i18next'

export default function ShareComponent({ social, shareArticle }: { social: any, shareArticle: any }) {
    const { t } = useTranslation()
    return (
        <div className="flex flex-col items-center justify-center bg-gradient-to-b from-[#FBFFF1] to-[#FFFFFF] rounded-[28px]  min-h-[209px] mt-[25px] lg:mt-[44px]">
            <span className="text-[20px] text-[#6B7280]">{t(`articles.share.title`)}</span>
            <div className="flex flex-row gap-[8px] items-center mt-6">
                {
                    social?.map((item: any, index: number) => (
                        <div
                            onClick={() => shareArticle(item.platform)}
                            key={index} className="flex flex-col items-center min-w-[80px] hover:cursor-pointer">
                            <div className="w-10 h-10 flex items-center justify-center rounded-full bg-[#EDF2E8]">
                                {item.icon}
                            </div>
                            <span className="text-[16px] text-[#6B7280] mt-2">{item.name}</span>
                        </div>
                    ))
                }
            </div>
        </div>
    )
}
