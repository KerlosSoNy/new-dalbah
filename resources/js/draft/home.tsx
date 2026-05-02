import InfiniteTextLoop from "@/components/infinityScroll/infinityScroll";
import HomeLayout from "@/layouts/HomeLayout";
import { useTranslation } from "react-i18next";

export default function Home() {
    const { i18n } = useTranslation()
    return (
        <HomeLayout>
            <div className="min-h-[2297px] relative pt-[222px] flex flex-col">
                <img src="/images/backgrounds/bigBg.png" alt="Main Background" className="absolute top-0 left-0 w-full h-full object-cover" />
                <div className="flex flex-col items-center z-2 pt-[55px] relative">
                    <div className="text-white font-bold text-[76px] max-w-[1147px] text-center flex flex-col items-center">
                        <div className="flex  flex-col items-center w-[34px] h-fit py-[43px] absolute top-[65%] -translate-y-1/2 start-[95px] rounded-full glass3">
                            <div className="w-[4px] h-[50px] rounded-full bg-white" />
                            <div className="w-[20px] h-[20px] border-[2px] border-white rotate-[47deg] mt-[15px]" />
                            <div className="w-[20px] h-[20px] border-[2px] bg-white border-white rotate-[47deg] mt-[15px]" />
                            <div className="w-[20px] h-[20px] border-[2px] bg-white border-white rotate-[47deg] mt-[15px]" />
                            <div className="w-[4px] h-[50px] rounded-full bg-white mt-[15px]" />
                        </div>
                        <div className="flex flex-row items-center gap-3">
                            <span className="block">شركة</span>
                            <div className="backdrop-blur-2xl bg-[#CCAA5A]/10 px-3 w-fit leading-[71px] h-fit">بسّام دلّبه</div>
                        </div>
                        <div className="flex flex-row text-nowrap items-center gap-3 mt-4">
                            <span>لتجارة الأخشاب </span>
                            <div className="backdrop-blur-2xl bg-[#7AD57D]/10 px-3  w-fit leading-[71px] h-fit text-nowrap">خبرة عريقة منذ 1960</div>
                        </div>
                    </div>
                    <img src="/images/icons/tree.png" alt="Tree" className="my-16" />
                    <span className="text-center max-w-[1147px] text-white font-bold text-[16px] mt-4">نقدم مجموعة متنوعة من الأخشاب الطبيعية والصناعية بأعلى جودة، ونعتمد على نهج استدامة لتقليل الهدر وتلبية احتياجات السوق المحلي والعالمي من خلال شبكة علاقات دولية في أوروبا وآسيا، نوفّر منتجات خشبية مبتكرة تدعم تطوير قطاع النجارة والبناء في فلسطين</span>
                </div>
                <div className="w-full py-[37px] mt-20 border-t-[1px] border-b-[1px] border-[#805433] z-2">
                    <InfiniteTextLoop
                        speed={100}
                        texts={["دلّبه | أخشاب عالية الجودة منذ 1960", "دلّبه | أخشاب عالية الجودة منذ 1960", "دلّبه | أخشاب عالية الجودة منذ 1960", "دلّبه | أخشاب عالية الجودة منذ 1960", "دلّبه | أخشاب عالية الجودة منذ 1960", "دلّبه | أخشاب عالية الجودة منذ 1960", "دلّبه | أخشاب عالية الجودة منذ 1960"]}
                        direction={i18n?.language === "ar" ? "right" : "left"}
                    />
                </div>
                <div className="flex flex-col mt-[132px] z-2 px-[75px]">
                    <span className="ms-[25px] rounded-full flex items-center bg-[#805433] px-6 h-[55px] text-white text-[26px] w-fit">من نحن</span>
                    <div className="flex flex-col text-[44px] text-white mt-10">
                        <span>من النجار الأول إلى الريادة في تجارة الأخشاب... </span>
                        <div className="flex flex-row items-center gap-2 mt-1">
                            <div className="leading-[150%] bg-[#805433] px-1">
                                قصة نجاح فلسطينية
                            </div>
                            <span>بدأت منذ عام 1960</span>
                        </div>
                    </div>
                    <div className="mt-[107px] grid grid-cols-3 gap-[43px]">
                        <div className="relative h-[420px] max-w-[391px] pt-[95px] pb-[45px] px-[18px] flex flex-col items-center text-center bg-[#3E2907]/50 border-t-[1px] border-[#A1CC39] rounded-[12px] backdrop-blur-[15.4px]">
                            <img src="/images/icons/mosm.png" alt="Icon" className="absolute top-[0px] start-0" />
                            <span className="text-[38px] text-white">من أول مسمار<br />
                                كانت البداية</span>
                            <p
                                className="text-[19px] text-white mt-3 leading-[200%]">من نجّار بسيط يحمل الحلم في قلبه والمطرقة في يده، بدأت الحكاية في عام 1960. بدايتنا كانت متواضعة لكن مليانة شغف وحب للمهنة.</p>
                        </div>
                        <div className="relative h-[420px] max-w-[391px] pt-[95px] pb-[45px] px-[18px] flex flex-col items-center text-center bg-[#3E2907]/50 border-t-[1px] border-[#A1CC39] rounded-[12px] backdrop-blur-[15.4px]">
                            <img src="/images/icons/hummer.png" alt="Icon" className="absolute top-[0px] start-0" />
                            <span className="text-[38px] text-white">حرفة اتعلمناها<br />
                                وجودة حافظنا عليها</span>
                            <p
                                className="text-[19px] text-white mt-3 leading-[200%]">بسنين من الجهد والاتقان، تحولت النجارة الصغيرة لشركة عائلية قوية، تميزت بحرفية عالية ومنتجات بأعلى جودة تلبي احتياجات السوق المحلي.</p>
                        </div>
                        <div className="relative h-[420px] max-w-[391px] pt-[95px] pb-[45px] px-[18px] flex flex-col items-center text-center bg-[#3E2907]/50 border-t-[1px] border-[#A1CC39] rounded-[12px] backdrop-blur-[15.4px]">
                            <img src="/images/icons/world.png" alt="Icon" className="absolute top-[0px] start-0" />
                            <span className="text-[38px] text-white">ريادة محلية...<br />
                                وشراكات عالمية</span>
                            <p
                                className="text-[19px] text-white mt-3 leading-[200%]">اليوم، تُعد شركة بسّام دلّبه وأولاده من أبرز شركات تجارة الأخشاب في فلسطين، بعلاقات دولية ممتدة ومنتجات تُستخدم في جميع مجالات التصميم والبناء..</p>
                        </div>
                    </div>
                </div>
            </div>
            <div className="w-full h-[872px] relative flex flex-row px-[85px] justify-end items-center bg-[#FDF8EB]">
                <img src="/images/icons/treeSection2.png" alt="Tree" className="absolute top-[0px] start-0" />
                <div className="flex flex-col max-w-[626px]">
                    <span className="ms-[25px] rounded-full flex items-center bg-[#805433] px-6 h-[55px] text-white text-[26px] w-fit">انجازاتنا</span>
                    <span className="font-bold text-[44px] text-black leading-[78px]">أرقامنا تتحدث عن إنجازاتنا... <br /><mark className="text-[#805433] bg-[#CCAA5A]/10">ستة عقود</mark> من العمل والخبرة<br /> في <mark className="text-[#805433] bg-[#CCAA5A]/10">صناعة الأخشاب</mark></span>
                    <span className="text-[#313030] text-[22px] leading-[53px] mt-10">منذ عام 1960 وحتى اليوم، نسعى إلى التوسع والتطوير المستمر من خلال خطوط إنتاج متقدمة، وشبكة توزيع قوية، </span>
                    <span className="text-[#313030] text-[22px] leading-[53px] mt-1.5">و التزامنا بالجودة والاستدامة يجعلنا من الأسماء الرائدة في سوق الأخشاب الفلسطيني</span>
                </div>
            </div>
            <div className="w-full h-[336px] flex flex-row items-center justify-center gap-[200px]">
                <div className="flex flex-col items-center justify-center">
                    <span className="text-[50px] font-bold text-[#585858] leading-[50px]">99%</span>
                    <span className="text-[16px] text-[#585858] mt-[28px]">معدل التسليم بأمان</span>
                </div>
                <div className="flex flex-col items-center justify-center">
                    <span className="text-[50px] font-bold text-[#585858] leading-[50px]" dir="ltr">1M+</span>
                    <span className="text-[16px] text-[#585858] mt-[28px]">عميل راضي</span>
                </div>
                <div className="flex flex-col items-center justify-center">
                    <span className="text-[50px] font-bold text-[#585858] leading-[50px]" dir="ltr">9+</span>
                    <span className="text-[16px] text-[#585858] mt-[28px]">دولة نخدمها</span>
                </div>
                <div className="flex flex-col items-center justify-center">
                    <span className="text-[50px] font-bold text-[#585858] leading-[50px]" dir="ltr">25+</span>
                    <span className="text-[16px] text-[#585858] mt-[28px]">سنوات الخبرة</span>
                </div>
            </div>
            <div className="bg-[#FDF8EB] w-full h-[1079px] ps-[98px] pt-[40px] pb-[90px] relative">
                <img src="/images/icons/treeSection3.png" alt="Trees" className="absolute top-[0px] end-0" />
                <div className="flex flex-col items-start justify-center z-2">
                    <span className="ms-[25px] rounded-full flex items-center bg-[#805433] px-6 h-[55px] text-white text-[26px] w-fit">منجاتنا</span>
                    <span className="max-w-[704px] mt-10 text-[44px] text-[#000000] leading-[68px]">
                        <mark className="text-[#805433] bg-[#CCAA5A]/10">أهم المنتجات:</mark> نصنع <mark className="text-[#805433] bg-[#CCAA5A]/10">مجموعة واسعة</mark>
                        <br />من <mark className="text-[#805433] bg-[#CCAA5A]/10">الأخشاب</mark> والحلول الخشبية المبتكرة
                    </span>
                    <span className="max-w-[704px] text-[22px] text-[#2E2D2D] leading-[220%] mt-10">نلبي جميع احتياجاتك بأعلى جودة، مع تصميمات مبتكرة وخامات مختارة بعناية لضمان أفضل أداء ومظهر يدوم لسنوات.</span>
                    <div className="flex flex-row items-center gap-3 py-5 max-w-[822px] ">
                        <img src="/images/icons/smallWood.png" alt="Icon" className="w-[44px] h-[44px] shrink-0" />
                        <span className="text-[22px] text-[#908E8E]">نقدّم باقة متنوعة من الأخشاب الطبيعية والصناعية مثل الخشب الصلب، الخشب اللين، MDF، وHPL وغيرها، بجودة عالية وبتوافق تام مع معايير الاستدامة</span>
                    </div>
                    <div className="flex flex-row items-center gap-[50px] mt-10">
                        <div className="flex flex-col min-w-[292px] max-w-[292px]  max-h-[400px]">
                            <div className="w-full h-[181px] rounded-[24px] border border-[#E1C57C] bg-[#F5F1E6] flex items-end justify-center">
                                <img src="/images/icons/snoper.png" alt="Wood Icon" className="shrink-0" />
                            </div>
                            <div className="flex flex-col pe-4 mt-4 gap-[22px]">
                                <span className="text-[26px] text-[#805433]"><mark className="text-[#805433] bg-[#CCAA5A]/10">خشب الصنوبر</mark> الأبيض الطبيعي</span>
                                <span className="line-clamp-3 text-[#736262] text-[17px]">خشب طبيعي خفيف الوزن وسهل المعالجة والتشكيل،مثالي للأعمال الداخلية والديكورات الحديثة. يتميز برائحته</span>
                            </div>
                        </div>
                        <div className="flex flex-col min-w-[292px] max-w-[292px]  max-h-[400px]">
                            <div className="w-full h-[181px] rounded-[24px] border border-[#E1C57C] bg-[#F5F1E6] flex items-end justify-center">
                                <img src="/images/icons/snoper.png" alt="Wood Icon" className="shrink-0" />
                            </div>
                            <div className="flex flex-col pe-4 mt-4 gap-[22px]">
                                <span className="text-[26px] text-[#805433]"><mark className="text-[#805433] bg-[#CCAA5A]/10">خشب الصنوبر</mark> الأبيض الطبيعي</span>
                                <span className="line-clamp-3 text-[#736262] text-[17px]">خشب طبيعي خفيف الوزن وسهل المعالجة والتشكيل،مثالي للأعمال الداخلية والديكورات الحديثة. يتميز برائحته</span>
                            </div>
                        </div>
                        <div className="flex flex-col min-w-[292px] max-w-[292px]  max-h-[400px]">
                            <div className="w-full h-[181px] rounded-[24px] border border-[#E1C57C] bg-[#F5F1E6] flex items-end justify-center">
                                <img src="/images/icons/snoper.png" alt="Wood Icon" className="shrink-0" />
                            </div>
                            <div className="flex flex-col pe-4 mt-4 gap-[22px]">
                                <span className="text-[26px] text-[#805433]"><mark className="text-[#805433] bg-[#CCAA5A]/10">خشب الصنوبر</mark> الأبيض الطبيعي</span>
                                <span className="line-clamp-3 text-[#736262] text-[17px]">خشب طبيعي خفيف الوزن وسهل المعالجة والتشكيل،مثالي للأعمال الداخلية والديكورات الحديثة. يتميز برائحته</span>
                            </div>
                        </div>
                        <button type="button" title="See More" className="w-[48px] h-[48px] flex items-center justify-center rounded-full border border-[#805433]">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19.9999 8.94078C19.4799 8.42078 18.6399 8.42078 18.1199 8.94078L11.9999 15.0608C11.4799 15.5808 11.4799 16.4208 11.9999 16.9408L18.1199 23.0608C18.6399 23.5808 19.4799 23.5808 19.9999 23.0608C20.5199 22.5408 20.5199 21.7008 19.9999 21.1808L14.8265 15.9941L19.9999 10.8208C20.5199 10.3008 20.5065 9.44745 19.9999 8.94078Z" fill="#805433" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div className="w-full h-[962px] relative px-[140px] pt-[71px] flex flex-col">
                <img src="/images/icons/treeSection4.png" alt="Trees" className="absolute bottom-[0px] start-0" />
                <div className="flex flex-row items-center gap-25 z-2">
                    <div className="flex flex-col ">
                        <div className="w-96 p-6  bg-amber-100 rounded-lg shadow-[13px_9px_38px_-9px_rgba(0,0,0,0.10)] inline-flex flex-col justify-center items-start gap-6 overflow-hidden">
                            <div className=" justify-start text-[#805433] text-[38px] font-medium  leading-[48px]">01</div>
                            <div className="flex flex-col justify-center items-center gap-2">
                                <div className="self-stretch  text-right justify-start text-[#805433] text-[21px] ">تقليل الهدر بنسبة %80</div>
                                <div className="w-80  text-right justify-start text-[#805433] text-base font-normal font-['Almarai'] leading-normal">نُعيد استخدام المواد المتبقية ونوظّف الموارد بكفاءة لتقليل الفاقد في جميع مراحل التصنيع.</div>
                            </div>
                        </div>
                        <div className="w-96 p-6 ms-[100px] mt-10 bg-[#805433] rounded-lg shadow-[13px_9px_38px_-9px_rgba(0,0,0,0.10)] inline-flex flex-col justify-center items-start gap-6 overflow-hidden">
                            <div className=" justify-start text-white text-[38px] font-medium  leading-[48px]">02</div>
                            <div className="flex flex-col justify-center items-center gap-2">
                                <div className="self-stretch  text-right justify-start text-white text-[21px] ">مواد خام مستدامة</div>
                                <div className="w-80  text-right justify-start text-[#D2D2D2] text-base font-normal font-['Almarai'] leading-normal">نُعيد استخدام المواد المتبقية ونوظّف الموارد بكفاءة لتقليل الفاقد في جميع مراحل التصنيع.</div>
                            </div>
                        </div>
                    </div>
                    <div className="flex flex-col">
                        <span className="ms-[25px] rounded-full flex items-center bg-[#805433] px-6 h-[55px] text-white text-[26px] w-fit">رؤيتنا</span>
                        <span className="font-bold text-[#15202E] text-[44px] leading-[88px] mt-[31px]">نحن نؤمن بأن الاستدامة هي <mark className="text-[#805433] bg-[#CCAA5A]/10">مستقبل الصناعة الخشبية</mark></span>
                        <span className="text-[24px] text-black mt-6 leading-[51px]">نلتزم باستخدام نهج صديق للبيئة في كل مراحل الإنتاج لنقلل الهدر ونحمي مواردنا الطبيعية</span>
                    </div>
                </div>
                <div className="flex flex-row mt-10 items-center justify-end gap-[120px] z-2">
                    <div className="w-96 p-6  bg-amber-100 rounded-lg shadow-[13px_9px_38px_-9px_rgba(0,0,0,0.10)] inline-flex flex-col justify-center items-start gap-6 overflow-hidden">
                        <div className=" justify-start text-[#805433] text-[38px] font-medium  leading-[48px]">03</div>
                        <div className="flex flex-col justify-center items-center gap-2">
                            <div className="self-stretch  text-right justify-start text-[#805433] text-[21px] ">كفاءة في استهلاك الطاقة</div>
                            <div className="w-80  text-right justify-start text-[#805433] text-base font-normal font-['Almarai'] leading-normal">نستخدم تقنيات إنتاج موفّرة للطاقة تضمن تقليل الانبعاثات وتقليل التأثير البيئي.</div>
                        </div>
                    </div>
                    <div className="w-96 p-6  bg-[#805433] rounded-lg shadow-[13px_9px_38px_-9px_rgba(0,0,0,0.10)] inline-flex flex-col justify-center items-start gap-6 overflow-hidden">
                        <div className=" justify-start text-white text-[38px] font-medium  leading-[48px]">04</div>
                        <div className="flex flex-col justify-center items-center gap-2">
                            <div className="self-stretch  text-right justify-start text-white text-[21px] ">موازنة بين الاستهلاك والزراعة</div>
                            <div className="w-80  text-right justify-start text-[#D2D2D2] text-base font-normal font-['Almarai'] leading-normal">نلتزم بزراعة أشجار جديدة لتعويض ما نستخدمه من الموارد الخشبية الطبيعية.</div>
                        </div>
                    </div>
                </div>
            </div>
        </HomeLayout >
    );
}
