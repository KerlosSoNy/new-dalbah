import { divideText } from '@/lib/functions/textDivider';

export default function AboutWorld({ data }: { data?: any }) {
    return (
        <div className="flex h-fit w-full flex-col-reverse items-center justify-center gap-[24px] bg-[#F9F1DC] py-10 md:flex-col lg:h-[512px] lg:flex-row xl:gap-[34px]">
            <img src="/images/backgrounds/aboutMap.png" alt="Map" className="h-[300px] w-[342px] md:h-[331px] md:w-[463px]" />
            <div className="ms-4 flex flex-col md:ms-0">
                <span className="max-w-[474px] text-[44px] text-black xl:max-w-[646px]">
                    {divideText(data?.title, 4, { preserveWords: true, trim: true })[0]}{' '}
                    <mark className="bg-[#EEF5DD] text-[#6E8535]"> {divideText(data?.title, 4, { preserveWords: true, trim: true })[1]}</mark>{' '}
                    {divideText(data?.title, 4, { preserveWords: true, trim: true })[2]}
                    <mark className="bg-[#CCAA5A]/10 text-[#805433]"> {divideText(data?.title, 4, { preserveWords: true, trim: true })[3]}</mark>{' '}
                </span>
                <span className="mt-10 max-w-[474px] text-[16px] text-[#525252] xl:max-w-[693px]">{data?.description}</span>
            </div>
        </div>
    );
}
