import { useTranslation } from 'react-i18next'; // or your translation hook

export default function Wood() {
    const { t, i18n } = useTranslation();

    const products = [
        {
            key: 'product1',
            image: 'https://plus.unsplash.com/premium_photo-1674939763540-1b3807c424aa?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            height: 'h-[285px]',
        },
        {
            key: 'product2',
            image: 'https://images.unsplash.com/photo-1533035350251-aa8b8e208d95?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            height: 'h-[202px]',
        },
        {
            key: 'product3',
            image: 'https://plus.unsplash.com/premium_photo-1672896873553-7ec68031824f?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            height: 'h-[138px]',
        },
    ];

    return (
        <div className="z-4 flex h-fit w-full flex-row items-center justify-center bg-[#FDF9EB] py-[40px] md:h-[621px] md:py-0">
            <div className="flex flex-col-reverse items-center gap-[20px] md:flex-row md:gap-2.5 lg:gap-[50px] xl:items-end">
                {products.map((product) => (
                    <div key={product.key} className="flex max-w-[80%] flex-col md:max-w-[200px] lg:max-w-[242px] lg:min-w-[242px]">
                        <div
                            className={`w-full ${product.height} flex items-end justify-center overflow-hidden rounded-[24px] border border-[#E1C57C] bg-[#F5F1E6]`}
                        >
                            <img src={product.image} alt="Wood Icon" className="h-full w-full shrink-0 object-cover" />
                        </div>
                        <div className="mt-4 flex flex-col gap-[10px] pe-4">
                            <span className="text-[20px] text-[#805433] md:text-[26px]">
                                <mark className="bg-[#CCAA5A]/10 text-[#805433]">{t(`wood.${product.key}.title.highlight`)}</mark>
                                {t(`wood.${product.key}.title.text`)}
                            </span>
                            <span className="line-clamp-3 text-[12px] leading-[22px] text-[#736262] md:text-[17px]">
                                {t(`wood.${product.key}.description`)}
                            </span>
                        </div>
                    </div>
                ))}
                <button
                    type="button"
                    title="See More"
                    className="my-auto flex h-[48px] w-[48px] items-center justify-center rounded-full border border-[#805433]"
                >
                    <svg
                        className={`${i18n.language === 'en' ? 'rotate-y-180' : ''}`}
                        width="32"
                        height="32"
                        viewBox="0 0 32 32"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M19.9999 8.94078C19.4799 8.42078 18.6399 8.42078 18.1199 8.94078L11.9999 15.0608C11.4799 15.5808 11.4799 16.4208 11.9999 16.9408L18.1199 23.0608C18.6399 23.5808 19.4799 23.5808 19.9999 23.0608C20.5199 22.5408 20.5199 21.7008 19.9999 21.1808L14.8265 15.9941L19.9999 10.8208C20.5199 10.3008 20.5065 9.44745 19.9999 8.94078Z"
                            fill="#805433"
                        />
                    </svg>
                </button>
            </div>
        </div>
    );
}
