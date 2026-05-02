import AboutBanner from '@/components/about/aboutBanner';
import AboutCompany from '@/components/about/aboutCompany';
import AboutStatics from '@/components/about/aboutStatics';
import AboutTestimonials from '@/components/about/aboutTestimonials';
import AboutWorld from '@/components/about/aboutWorld';
import TeamAbout from '@/components/about/teamAbout';
import Vision from '@/components/home/vision';
import HomeLayout from '@/layouts/HomeLayout';
import { divideText } from '@/lib/functions/textDivider';
import { Link, usePage } from '@inertiajs/react';
import { useTranslation } from 'react-i18next';

interface CardProps {
    title: string;
    description: string;
    icon: string; // You could use a URL, emoji, or SVG path
}

const Card: React.FC<CardProps> = ({ title, description, icon }) => {
    return (
        <div className="flex w-full flex-col rounded-lg bg-white px-6 py-[34px] shadow-lg">
            <div className="flex h-[50px] w-[50px] flex-shrink-0 items-center justify-center rounded-full bg-[#FDFAF1]">{icon}</div>
            <div className="ms-4 flex flex-col">
                <h3 className="mt-4 text-[21px] text-[#15202E]">{title}</h3>
                <p className="mt-6 text-[16px] text-[#525252]">{description}</p>
            </div>
        </div>
    );
};

export default function Aboutus() {
    const page: any = usePage();
    const bannerSection = page?.props?.contents?.data.find((content: any) => content.section_key === 'banner');
    const [world] = page?.props?.contents?.data.filter((content: any) => content.section_key === 'world') || [];
    const [team] = page?.props?.contents?.data.filter((content: any) => content.section_key === 'team') || [];
    const vision = page?.props?.contents?.data.filter((content: any) => content.section_key === 'vision');
    const [statistics] = page?.props?.contents?.data.filter((content: any) => content.section_key === 'statistics') || [];
    const [sustainability] = page?.props?.contents?.data.filter((content: any) => content.section_key === 'sustainability') || [];
    const [about_company] = page?.props?.contents?.data.filter((content: any) => content.section_key === 'about_company') || [];
    const [contactUs] = page?.props?.contents?.data.filter((content: any) => content.section_key === 'contact_us') || [];
    const [testimonials] = page?.props?.contents?.data.filter((content: any) => content.section_key === 'testimonials') || [];

    const { t } = useTranslation();
    const cardsData = [
        {
            icon: '♻️',
        },
        {
            icon: '☀️',
        },
        {
            icon: '🚰',
        },
        {
            icon: '🍃',
        },
    ];
    return (
        <HomeLayout>
            {bannerSection?.banner && <AboutBanner data={bannerSection?.banner} />}
            {statistics && <AboutStatics data={statistics} />}
            {about_company?.about_company && <AboutCompany data={about_company?.about_company} />}
            {world?.world && <AboutWorld data={world?.world} />}
            {vision?.length > 0 && <Vision data={vision} />}
            {team?.team && <TeamAbout data={team?.team} />}

            <div className="relative mt-4 flex h-fit w-full flex-col items-center justify-center bg-[#FFFCF4] px-[20px] py-18 2xl:px-[100px] 3xl:h-[792px] 3xl:px-[120px] 3xl:py-0 4xl:mt-20">
                <img src="/images/backgrounds/new/delieverLines.png" alt="Lines" className="absolute start-0 bottom-0" />
                <div className="relative z-2 flex w-full flex-col">
                    <div className="relative z-2 flex h-[40px] w-fit items-center rounded-full bg-[#805433] px-4 text-[16px] text-white md:h-[55px] md:px-6 md:text-[26px]">
                        {t('about.sustainability.sectionTitle')}
                        <div className="absolute -start-[5px] top-[50%] h-[10px] w-[10px] -translate-y-1/2 rotate-[45deg] bg-[#A1CC39] md:-start-[7px] md:h-[14px] md:w-[14px]" />
                    </div>
                    <span className="mt-5 text-[32px] text-[#15202E] md:text-[44px]">
                        {' '}
                        {divideText(sustainability?.sustainability_title?.title, 2, { preserveWords: true, trim: true })[0] || ' '}{' '}
                        <mark className="mark-main">
                            {divideText(sustainability?.sustainability_title?.title, 2, { preserveWords: true, trim: true })[1] || ' '}
                        </mark>
                        .
                    </span>
                    <div className="mt-[30px] grid grid-cols-1 gap-[25px] md:gap-[50px] lg:grid-cols-2">
                        {sustainability?.sustainability_cards?.map((card: any, index: number) => (
                            <Card key={index} title={card.title} description={card.description} icon={cardsData[index].icon} />
                        ))}
                    </div>
                </div>
            </div>

            {testimonials && <AboutTestimonials />}

            {contactUs?.contact_us?.title && (
                <div className="relative flex h-fit w-full flex-col items-center justify-center gap-[63px] bg-[#F9F1DC] py-[40px] lg:h-[521px] lg:flex-row 3xl:h-[621px] 4xl:gap-[100px]">
                    <div className="relative z-2 mx-5 flex items-center gap-[15px] pe-[67px] pb-[57px]">
                        <img
                            src="https://images.unsplash.com/photo-1583418007992-a8e33a92e7ad?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            alt=""
                            className="z-2 h-[275px] w-[333px] rounded-[28px] object-cover md:h-[325px] 3xl:h-[425px] 3xl:w-[444px]"
                        />
                        <div className="absolute end-0 bottom-0 z-1 h-[275px] w-[333px] rounded-[28px] bg-gradient-to-br from-[#D3AE92] to-[#C2D19C] to-[30%] p-6 md:h-[325px] 3xl:h-[425px] 3xl:w-[444px]">
                            <div className="h-full w-full rounded-[5px] bg-[#F9F1DC]" />
                        </div>
                    </div>
                    <div className="flex max-w-[90%] flex-col lg:max-w-[474px] xl:max-w-[707px] 2xl:max-w-[807px]">
                        <span className="text-[32px] tracking-tight text-[#383737] md:text-[44px]">
                            <span className="tracking-tigh text-[#805433]">
                                {divideText(contactUs?.contact_us?.title, 3, { preserveWords: true, trim: true })[0] || ' '}
                            </span>{' '}
                            {divideText(contactUs?.contact_us?.title, 3, { preserveWords: true, trim: true })[1] || ' '}
                            <mark className="bg-[#CCAA5A]/10 text-[#805433]">
                                {' '}
                                {divideText(contactUs?.contact_us?.title, 3, { preserveWords: true, trim: true })[2] || ' '}
                            </mark>
                        </span>
                        <span className="mt-5 text-[20px] text-[#6A6A6A]">{contactUs?.contact_us?.description}</span>
                        <div className="z-2 mt-5 flex flex-row items-center justify-start gap-5">
                            <Link
                                href="/contact-us"
                                className="flex h-[62px] min-w-full items-center justify-center rounded-[16px] bg-[#805433] px-[44px] text-[20px] font-bold text-white md:min-w-[344px]"
                            >
                                {t(`ctaSection.contactButton`)}
                            </Link>
                        </div>
                    </div>
                </div>
            )}
        </HomeLayout>
    );
}
