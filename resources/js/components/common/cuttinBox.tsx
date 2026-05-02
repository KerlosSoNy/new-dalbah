import React from 'react';

interface CuttingBoxProps {
    children?: React.ReactNode;
    className?: string;
}

const CuttingBox: React.FC<CuttingBoxProps> = ({ children, className = '' }) => {
    return (
        <div className={`
      hidden md:flex justify-center
      w-[100px] md:w-[130px] lg:w-[200px] xl:w-[363px] 3xl:w-[363px]
      bg-[#fff]
      h-[40px] sm:h-[20px] lg:h-[30px] xl:h-[40px] 2xl:h-[30px]
      absolute bottom-[-1px]
      start-[40px] lg:start-[30px] xl:start-[40px] 2xl:start-[40px]
      z-[10]
      rounded-t-[20px] lg:rounded-t-[18px]
      items-center
      ${className}
    `}>
            <div className="flex w-full relative h-full items-center justify-center">
                <div className="w-[10px] lg:w-[20px] h-[10px] lg:h-[20px] absolute bottom-0 -right-2 lg:-right-4 xl:-right-4 curve bg-[#fff]"></div>
                <div className="w-[10px] lg:w-[20px] h-[10px] lg:h-[20px] absolute -bottom-[1px] lg:bottom-0 -left-2 lg:-left-4 xl:-left-4 rotate-y-180 curve bg-[#fff]"></div>
                {children}
            </div>
        </div>
    );
};

export default CuttingBox;
