import { ArrowDown } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';

interface AccordionProps {
    title: string;
    description: string;
}

const Accordion: React.FC<AccordionProps> = ({ title, description }) => {
    const [isOpen, setIsOpen] = useState(false);
    const contentRef = useRef<HTMLDivElement>(null);
    const [height, setHeight] = useState<string>('0px');

    useEffect(() => {
        if (contentRef.current) {
            setHeight(isOpen ? `${contentRef.current.scrollHeight}px` : '0px');
        }
    }, [isOpen]);
    return (
        <div className="w-full bg-white  shadow-sm border border-gray-300  overflow-hidden rounded-[12px]">
            <button
                onClick={() => setIsOpen(!isOpen)}
                className="w-full flex justify-between outline-none items-center px-3 2xl:px-4 h-[47px] 2xl:h-[64px] border-b-[1px] border-black/10  bg-white "
            >
                <span className="text-[18px] 2xl:text-[18px] 3xl:text-[18px]  text-[#212736]">{title}</span>
                <div className={`${isOpen ? 'rotate-180 ' : ' rotate-0'} duration-300 transition-all w-[24px] 2xl:w-[32px] h-[24px] 2xl:h-[32px] rounded-full bg-[#805433] flex items-center justify-center`}>
                    <ArrowDown className='text-white' />

                </div>
            </button>
            <div
                ref={contentRef}
                style={{
                    maxHeight: height,
                }}
                className="overflow-hidden transition-all duration-300"
            >
                <div className="px-[18px] 2xl:px-[38px] py-[28px] 2xl:py-[44px] text-[18px] 2xl:text-[18px] text-[#212736] bg-[#805433]/10 leading-relaxed relative">
                    <span className='relative z-[4]'>{description}</span>
                </div>
            </div>
        </div>
    );
};

export default Accordion;
