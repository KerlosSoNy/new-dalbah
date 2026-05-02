import React, { useEffect, useState, useRef, forwardRef, useImperativeHandle } from "react";
import { motion, PanInfo } from "framer-motion";

interface SliderProps {
    children: React.ReactNode[];
    direction?: "ltr" | "rtl";
    loop?: boolean;
    onSlideChange?: (index: number) => void;
    showButtons?: boolean;
    showDots?: boolean;
}

export interface SliderRef {
    next: () => void;
    prev: () => void;
    goTo: (index: number) => void;
    getCurrentIndex: () => number;
}

const SwiperCoverflowReplica = forwardRef<SliderRef, SliderProps>(({
    children,
    direction = "ltr",
    loop = true,
    onSlideChange,
    showButtons = true,
    showDots = false,
}, ref) => {
    const [currentIndex, setCurrentIndex] = useState(0);
    const [, setIsAnimating] = useState(false);
    const containerRef = useRef<HTMLDivElement>(null);

    const totalSlides = children.length;
    const isRTL = direction === "rtl";

    // Navigation functions
    const nextSlide = () => {
        if (!loop && currentIndex >= totalSlides - 1) return;
        setIsAnimating(true);
        const nextIndex = currentIndex + 1;
        setCurrentIndex(nextIndex >= totalSlides ? 0 : nextIndex);
    };

    const prevSlide = () => {
        if (!loop && currentIndex <= 0) return;
        setIsAnimating(true);
        const prevIndex = currentIndex - 1;
        setCurrentIndex(prevIndex < 0 ? totalSlides - 1 : prevIndex);
    };

    const handleNext = () => {
        if (isRTL) {
            prevSlide();
        } else {
            nextSlide();
        }
    };

    const handlePrev = () => {
        if (isRTL) {
            nextSlide();
        } else {
            prevSlide();
        }
    };

    const goToSlide = (index: number) => {
        setIsAnimating(true);
        setCurrentIndex(Math.max(0, Math.min(index, totalSlides - 1)));
    };

    useImperativeHandle(ref, () => ({
        next: handleNext,
        prev: handlePrev,
        goTo: goToSlide,
        getCurrentIndex: () => currentIndex,
    }));

    useEffect(() => {
        onSlideChange?.(currentIndex);
    }, [currentIndex, onSlideChange]);

    // Get position and styling for each slide
    const getSlidePosition = (index: number) => {
        const isActive = index === currentIndex;
        const isPrev = index === (currentIndex - 1 + totalSlides) % totalSlides;
        const isNext = index === (currentIndex + 1) % totalSlides;

        if (isActive) {
            // Center - Active card
            return {
                left: '50%',
                top: '50%',
                transform: 'translate(-50%, -50%) rotateY(0deg) rotateZ(0deg)',
                zIndex: 20,
                opacity: 1,
            };
        } else if (isPrev) {
            // Left side card
            return {
                left: isRTL ? '75%' : '10%',
                top: '50%',
                transform: isRTL
                    ? 'translate(-50%, -50%) rotateY(10deg) rotateZ(-10deg)'
                    : 'translate(-50%, -50%) rotateY(-10deg) rotateZ(10deg)',
                zIndex: 10,
                opacity: 0.7,
            };
        } else if (isNext) {
            // Right side card
            return {
                left: isRTL ? '25%' : '90%',
                top: '50%',
                transform: isRTL
                    ? 'translate(-50%, -50%) rotateY(-10deg) rotateZ(10deg)'
                    : 'translate(-50%, -50%) rotateY(10deg) rotateZ(-10deg)',
                zIndex: 10,
                opacity: 0.7,
            };
        } else {
            // Hidden slides
            return {
                left: '50%',
                top: '50%',
                transform: 'translate(-50%, -50%) scale(0.8)',
                zIndex: 0,
                opacity: 0,
            };
        }
    };

    // Get slide className
    const getSlideClassName = (index: number): string => {
        const isActive = index === currentIndex;
        const isPrev = index === (currentIndex - 1 + totalSlides) % totalSlides;
        const isNext = index === (currentIndex + 1) % totalSlides;

        if (isActive) {
            return '!w-[95%] md:!w-[95%] lg:!w-[90%] xl:!w-[95%] 2xl:!w-[89%] !h-[325px] md:h-[425px] lg:!h-[486px] xl:!h-[450px] 2xl:!h-[500px] 3xl:!h-[575px]';
        } else if (isPrev || isNext) {
            return 'w-[40%] md:w-[40%] lg:w-[35%] !h-[305px] md:h-[415px] lg:!h-[486px] xl:!h-[450px] 2xl:!h-[506px] 3xl:!h-[585px] -mt-[35px] md:-mt-[50px] 3xl:-mt-[70px] 4xl:-mt-[90px]';
        } else {
            return 'w-[400px] !h-[325px] md:!h-[526px] 3xl:!h-[525px]';
        }
    };

    // Drag handling
    const handleDragEnd = (event: any, info: PanInfo) => {
        const { velocity, offset } = info;
        const dragThreshold = 50;
        const velocityThreshold = 100;

        if (Math.abs(velocity.x) > velocityThreshold || Math.abs(offset.x) > dragThreshold) {
            setIsAnimating(true);
            if (offset.x < 0 || velocity.x < 0) {
                handleNext();
            } else {
                handlePrev();
            }
        }
    };

    if (totalSlides === 0) {
        return <div>No slides to display</div>;
    }

    return (
        <div className="relative z-2  flex w-full flex-col -mt-20 md:-mt-10 lg:-mt-8 2xl:-mt-24 4xl:-mt-5">
            {/* Main Slider Container */}
            <div
                ref={containerRef}
                className={`mt-[50px] h-[350px] md:mt-[20px] md:h-[400px] lg:h-[560px] xl:mt-[35px] xl:h-[460px] 2xl:mt-[35px] 2xl:h-[580px] 3xl:mt-[75px] 3xl:h-[650px] relative`}
                style={{
                    perspective: '1200px',
                    overflow: 'visible'
                }}
            >
                <motion.div
                    drag="x"
                    dragConstraints={{ left: 0, right: 0 }}
                    dragElastic={0.2}
                    onDragEnd={handleDragEnd}
                    whileDrag={{ cursor: "grabbing" }}
                    style={{
                        cursor: "grab",
                        userSelect: "none",
                        height: "100%",
                        width: "100%",
                        position: "relative",
                    }}
                >
                    {children.map((slide, index) => {
                        const position = getSlidePosition(index);
                        const slideClassName = getSlideClassName(index);

                        return (
                            <motion.div
                                key={index}
                                style={{
                                    backgroundImage: `url(${(slide as any).props?.image || ''})`,
                                    backgroundSize: 'cover',
                                    backgroundPosition: 'center',
                                    borderRadius: '20px',
                                    position: 'absolute',
                                    ...position,
                                }}
                                className={`${slideClassName} !border-[5px] overflow-hidden !border-[#805433] transition-all duration-500`}
                                animate={{
                                    left: position.left,
                                    top: position.top,
                                    opacity: position.opacity,
                                }}
                                transition={{
                                    duration: 0.2,
                                    ease: "easeInOut"
                                }}
                            >
                                {slide}
                            </motion.div>
                        );
                    })}
                </motion.div>
            </div>

            {/* Navigation Buttons */}
            {showButtons && (
                <div className="relative z-2 mx-auto flex flex-row items-center justify-center gap-[38px] md:-mt-15 xl:-mt-15 2xl:-mt-20">
                    <button
                        title="Next"
                        onClick={handleNext}
                        className={`flex h-[27px] w-[27px] items-center justify-center rounded-full border-[2px] border-[#805433] bg-[#805433] shadow-md transition-colors focus:outline-none md:h-[40px] md:w-[40px] 2xl:h-[48px] 2xl:w-[48px] ${!isRTL && 'rotate-y-180'}`}
                        aria-label="Next plan"
                    >
                        <svg
                            className="h-[20px] w-[20px] 2xl:h-[25px] 2xl:w-[24px]"
                            width="24"
                            height="25"
                            viewBox="0 0 24 25"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M3.5 12.1494H20M20 12.1494L13 5.14941M20 12.1494L13 19.1494"
                                stroke="#FCF8ED"
                                strokeWidth="1.5"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                            />
                        </svg>
                    </button>
                    <button
                        title="Prev"
                        onClick={handlePrev}
                        className={`flex h-[27px] w-[27px] items-center justify-center rounded-full border-[2px] border-[#805433] bg-[#805433] shadow-md transition-colors focus:outline-none md:h-[40px] md:w-[40px] 2xl:h-[48px] 2xl:w-[48px] ${!isRTL && 'rotate-y-180'}`}
                        aria-label="Previous plan"
                    >
                        <svg
                            className="h-[20px] w-[20px] 2xl:h-[25px] 2xl:w-[24px]"
                            width="24"
                            height="25"
                            viewBox="0 0 24 25"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M20.5 12.1494H4M4 12.1494L11 5.14941M4 12.1494L11 19.1494"
                                stroke="#FCF8ED"
                                strokeWidth="1.5"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                            />
                        </svg>
                    </button>
                </div>
            )}

            {/* Dots Indicator */}
            {showDots && (
                <div className="mt-4 flex justify-center gap-2">
                    {Array.from({ length: totalSlides }).map((_, idx) => (
                        <button
                            key={idx}
                            onClick={() => goToSlide(idx)}
                            className={`h-3 w-3 rounded-full transition-all ${currentIndex === idx ? 'bg-[#805433] scale-125' : 'bg-gray-300'
                                }`}
                            aria-label={`Go to slide ${idx + 1}`}
                        />
                    ))}
                </div>
            )}
        </div>
    );
});

SwiperCoverflowReplica.displayName = "SwiperCoverflowReplica";

export default SwiperCoverflowReplica;
