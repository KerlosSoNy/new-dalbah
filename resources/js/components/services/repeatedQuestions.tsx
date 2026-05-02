import { useTranslation } from 'react-i18next';
import Accordion from './accordion';
// import Pagination from "../common/pagination/pagination"

export default function RepeatedQuestionsServices({ data }: { data?: any }) {
    const { t } = useTranslation();
    return (
        <div
            key={Math.random()}
            className="relative z-2 flex h-fit min-h-[533px] w-full flex-col items-center justify-center py-3 2xl:min-h-[618px] 2xl:py-[64px]"
        >
            <div className="relative z-2 flex w-full flex-col items-start justify-center  px-[20px] xl:h-[792px] xl:px-[100px]">
                <span className="relative z-2  flex h-[40px] w-fit items-center gap-2 rounded-full bg-[#805433] px-4 text-[16px] text-white  md:h-[55px] md:px-6 md:text-[26px]">
                    <svg
                        className="h-[24px] w-[24px] 2xl:h-[24px] 2xl:w-[24px]"
                        width="21"
                        height="19"
                        viewBox="0 0 21 19"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            className="fill-white "
                            d="M5.5 16.3389C5.21667 16.3389 4.97917 16.241 4.7875 16.0453C4.59583 15.8496 4.5 15.607 4.5 15.3177V13.2753H17.5V4.08472H19.5C19.7833 4.08472 20.0208 4.18258 20.2125 4.37831C20.4042 4.57403 20.5 4.81656 20.5 5.1059V17.9472C20.5 18.4068 20.2958 18.7259 19.8875 18.9046C19.4792 19.0833 19.1167 19.011 18.8 18.6876L16.5 16.3389H5.5ZM4.5 11.233L2.2 13.5817C1.88333 13.9051 1.52083 13.9774 1.1125 13.7987C0.704167 13.62 0.5 13.3009 0.5 12.8413V1.02118C0.5 0.731845 0.595833 0.489315 0.7875 0.293589C0.979167 0.097863 1.21667 0 1.5 0H14.5C14.7833 0 15.0208 0.097863 15.2125 0.293589C15.4042 0.489315 15.5 0.731845 15.5 1.02118V10.2118C15.5 10.5011 15.4042 10.7437 15.2125 10.9394C15.0208 11.1351 14.7833 11.233 14.5 11.233H4.5Z"
                        />
                    </svg>
                    FAQ
                    <div className="absolute -start-[5px] top-[50%] h-[10px] w-[10px] -translate-y-1/2 rotate-[45deg] bg-[#A1CC39] md:-start-[7px] md:h-[14px] md:w-[14px]" />
                </span>
                <span className=" mt-5 text-[32px] text-[#15202E] md:text-[44px] ">{t(`faq`)}</span>
                <div className="mt-[30px] mb-[16px] flex w-full flex-col gap-3 2xl:mt-[20px] 2xl:mb-[24px] 2xl:gap-4">
                    {data?.map((item: any, index: any) => {
                        return <Accordion key={`${index}-Service Page`} title={item?.question} description={item?.answer} />;
                    })}
                </div>
                {/* <Pagination currentPage={page} totalPages={last_page} onPageChange={(page: number) => setPage(page)} /> */}
            </div>
        </div>
    );
}
