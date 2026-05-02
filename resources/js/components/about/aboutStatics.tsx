
export default function AboutStatics({ data }: { data?: any }) {

    return (
        <div className="w-full min-h-[160px] py-5 md:min-h-[227px] 3xl:min-h-[227px] bg-gradient-to-r from-[#A1CC39]/20 to-[#51661D]/20 flex flex-row items-center flex-wrap justify-center gap-[25px] md:gap-[60px] lg:gap-[100px] 3xl:gap-[200px]">
            {data?.statistics?.map((item: any, index: number) => (
                <div key={index} className="flex flex-col items-center justify-center">
                    <span
                        className="text-[24px] md:text-[44px] font-bold text-[#585858] leading-[50px]"
                    >
                        {item?.value}
                    </span>
                    <span className="text-[12px] md:text-[16px] text-[#585858] mt-[10px] md:mt-[28px]">
                        {item?.title}
                    </span>
                </div>
            ))}
        </div>
    )
}
