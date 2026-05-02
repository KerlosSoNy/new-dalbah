import Achivements from '@/components/home/achivements';
import Banner from '@/components/home/banner';
import Products from '@/components/home/products';
import Statics from '@/components/home/statics';
import Vision from '@/components/home/vision';
import WeAre from '@/components/home/weAre';
import Wood from '@/components/home/wood';
import InfiniteTextLoop from '@/components/infinityScroll/infinityScroll';
import HomeLayout from '@/layouts/HomeLayout';
import { usePage } from '@inertiajs/react';
import { useTranslation } from 'react-i18next';

export default function Home() {
    const { i18n } = useTranslation();
    const page: any = usePage();

    const newsSliderContents = page?.props?.news_slider_contents;
    const bannerSection = page?.props?.contents?.data.find((content: any) => content.section_key === 'banner');
    const about_us = page?.props?.contents?.data.filter((content: any) => content.section_key === 'about_us');
    const [achivements] = page?.props?.contents?.data.filter((content: any) => content.section_key === 'our_achievements') || [];
    const [statistics] = page?.props?.contents?.data.filter((content: any) => content.section_key === 'our_statistics') || [];
    const [our_products] = page?.props?.contents?.data.filter((content: any) => content.section_key === 'our_products') || [];
    const our_vision = page?.props?.contents?.data.filter((content: any) => content.section_key === 'our_vision');

    return (
        <HomeLayout>
            <div className="md:h-screen">
                <Banner data={bannerSection} />
                <div className="relative z-2 -mt-4 w-full shrink-0 border-t-[1px] border-b-[1px] border-[#A1CC39] bg-gradient-to-l from-[#ECF3D7] to-[#E6DDD6] py-[35px] md:py-[35px] xl:py-[35px] 2xl:py-[45px]">
                    <InfiniteTextLoop
                        texts={
                            newsSliderContents?.data?.length > 0
                                ? newsSliderContents?.data?.map((content: any) => content?.title ?? '')
                                : [
                                    'ضع النص من لوحة التحكم',
                                    'ضع النص من لوحة التحكم',
                                    'ضع النص من لوحة التحكم',
                                    'ضع النص من لوحة التحكم',
                                    'ضع النص من لوحة التحكم',
                                    'ضع النص من لوحة التحكم',
                                    'ضع النص من لوحة التحكم',
                                ]
                        }
                        direction={i18n?.language === 'ar' ? 'right' : 'left'}
                    />
                </div>
            </div>

            <WeAre data={about_us} />
            <Achivements data={achivements} />
            <Statics data={statistics} />
            <Products data={our_products} />
            <Wood />
            {our_vision?.length > 0 && <Vision data={our_vision} />}
        </HomeLayout>
    );
}
