export default function Statics({ data }: { data?: any }) {
    return (
        <div className="flex min-h-[188px] w-full flex-row flex-wrap items-center justify-center gap-x-[15px] bg-gradient-to-r from-[#A1CC39]/20 to-[#51661D]/20 md:min-h-[220px] md:gap-[50px] lg:gap-[100px] xl:gap-[150px] 2xl:gap-[150px] 3xl:gap-[200px]">
            {data?.statistics?.map((item: any, index: number) => (
                <div key={index} className="flex flex-col items-center justify-center">
                    <span className="text-[24px] leading-[50px] font-bold text-[#585858] md:text-[44px]">{item?.value}</span>
                    <span className=" text-[10px] text-[#585858] md:mt-[28px] md:text-[16px]">{item?.title}</span>
                </div>
            ))}
        </div>
    );
}
