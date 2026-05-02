import React, { useEffect, useState, useRef, forwardRef, useImperativeHandle } from "react";
import { motion, PanInfo } from "framer-motion";

interface BreakpointConfig {
    slidesPerView: number;
    spaceBetween: number;
}

interface Breakpoints {
    [key: number]: BreakpointConfig;
}

interface SliderProps {
    slidesToShow: number;
    children: React.ReactNode[];
    direction?: "ltr" | "rtl";
    loop?: boolean;
    language?: string;
    onSlideChange?: (index: number) => void;
    onSlideNext?: (currentIndex: number, nextIndex: number) => void;
    onSlidePrev?: (currentIndex: number, prevIndex: number) => void;
    isCenter?: boolean;
    isHidden?: boolean;
    gap?: number;
    isRolled?: boolean;
    breakpoints?: Breakpoints;
    slideClassName?: string;
    slideStyle?: React.CSSProperties;
    getSlideClassName?: (index: number, isActive: boolean) => string;
    getSlideStyle?: (index: number, isActive: boolean) => React.CSSProperties;
    renderSlide?: (
        slide: React.ReactNode,
        index: number,
        isActive: boolean,
        realIndex: number
    ) => React.ReactNode;
    coverflow?: boolean;
    coverflowOptions?: {
        rotate?: number;
        stretch?: number;
        depth?: number;
        modifier?: number;
        slideShadows?: boolean;
        centerSlideWidth?: number;
    };
    showDebug?: boolean;
    showButtons?: boolean;
    showDots?: boolean;
    // Autoscroll props
    autoScroll?: boolean;
    autoScrollInterval?: number;
    autoScrollDirection?: "next" | "prev";
    pauseOnHover?: boolean;
    pauseOnFocus?: boolean;
}

export interface SliderRef {
    next: () => void;
    prev: () => void;
    goTo: (index: number) => void;
    getCurrentIndex: () => number;
    getRealIndex: () => number;
    startAutoScroll: () => void;
    stopAutoScroll: () => void;
    toggleAutoScroll: () => void;
}

const Slider = forwardRef<SliderRef, SliderProps>(({
    slidesToShow,
    children,
    isHidden = false,
    direction = "ltr",
    loop = false,
    language = "en",
    onSlideChange,
    onSlideNext,
    onSlidePrev,
    isCenter = false,
    gap = 20,
    breakpoints = {},
    slideClassName = "",
    slideStyle = {},
    getSlideClassName,
    getSlideStyle,
    renderSlide,
    coverflow = false,
    coverflowOptions = {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: true,
        centerSlideWidth: 95,
    },
    showDebug = false,
    showButtons = true,
    showDots = true,
    // Autoscroll defaults
    autoScroll = false,
    autoScrollInterval = 3000,
    autoScrollDirection = "next",
    pauseOnHover = true,
    pauseOnFocus = true,
}, ref) => {
    const [currentIndex, setCurrentIndex] = useState(0);
    const [isAnimating, setIsAnimating] = useState(false);
    const [isDragging, setIsDragging] = useState(false);
    const [currentSlidesToShow, setCurrentSlidesToShow] = useState(slidesToShow);
    const [currentGap, setCurrentGap] = useState(gap);
    const [containerWidth, setContainerWidth] = useState(0);
    const [isAutoScrolling, setIsAutoScrolling] = useState(autoScroll);
    const [isHovered, setIsHovered] = useState(false);
    const [isFocused, setIsFocused] = useState(false);

    const containerRef = useRef<HTMLDivElement>(null);
    const animationTimeoutRef = useRef<NodeJS.Timeout | null>(null);
    const autoScrollTimeoutRef = useRef<NodeJS.Timeout | null>(null);
    const totalSlides = children.length;

    // Get container width
    useEffect(() => {
        const updateContainerWidth = () => {
            if (containerRef.current) {
                setContainerWidth(containerRef.current.offsetWidth);
            }
        };

        updateContainerWidth();
        window.addEventListener('resize', updateContainerWidth);
        return () => window.removeEventListener('resize', updateContainerWidth);
    }, []);

    // Get current breakpoint configuration
    const getCurrentBreakpointConfig = () => {
        if (typeof window === 'undefined') return { slidesPerView: slidesToShow, spaceBetween: gap };

        const windowWidth = window.innerWidth;
        const breakpointKeys = Object.keys(breakpoints)
            .map(Number)
            .sort((a, b) => a - b);

        let activeConfig = { slidesPerView: slidesToShow, spaceBetween: gap };

        for (const breakpoint of breakpointKeys) {
            if (windowWidth >= breakpoint) {
                activeConfig = breakpoints[breakpoint];
            } else {
                break;
            }
        }

        return activeConfig;
    };

    // Handle window resize
    useEffect(() => {
        const handleResize = () => {
            const config = getCurrentBreakpointConfig();
            setCurrentSlidesToShow(config.slidesPerView);
            setCurrentGap(config.spaceBetween);

            if (containerRef.current) {
                setContainerWidth(containerRef.current.offsetWidth);
            }
        };

        handleResize();

        window.addEventListener('resize', handleResize);
        return () => window.removeEventListener('resize', handleResize);
    }, [breakpoints, slidesToShow, gap]);

    const responsiveSlidesToShow = Object.keys(breakpoints).length > 0 ? currentSlidesToShow : slidesToShow;
    const responsiveGap = Object.keys(breakpoints).length > 0 ? currentGap : gap;

    // Override slidesToShow for coverflow mode
    const effectiveSlidesToShow = coverflow ? 3 : responsiveSlidesToShow;

    // Get adjusted slides to show
    const getAdjustedSlidesToShow = () => {
        if (totalSlides === 0) return effectiveSlidesToShow;

        if (effectiveSlidesToShow > totalSlides) {
            if (loop) {
                return Math.min(effectiveSlidesToShow, Math.ceil(effectiveSlidesToShow / totalSlides) * totalSlides);
            } else {
                return Math.min(effectiveSlidesToShow, totalSlides);
            }
        }

        return effectiveSlidesToShow;
    };

    const adjustedSlidesToShow = getAdjustedSlidesToShow();

    // Calculate maxIndex properly with validation
    const getMaxIndex = () => {
        if (totalSlides === 0) return 0;

        if (loop) return totalSlides;
        if (isCenter || coverflow) return Math.max(0, totalSlides - 1);
        return Math.max(0, totalSlides - adjustedSlidesToShow);
    };

    const maxIndex = getMaxIndex();

    // Get slides with cloning for loop mode
    const getSlides = () => {
        if (!loop || totalSlides === 0) return children;

        const slides = [];
        const clonesCount = Math.max(adjustedSlidesToShow * 2, totalSlides);

        for (let i = 0; i < clonesCount; i++) {
            const child = children[(totalSlides - (clonesCount - i)) % totalSlides];
            if (child && React.isValidElement(child)) {
                slides.push(
                    React.cloneElement(child, {
                        key: `clone-start-${i}`,
                    })
                );
            }
        }

        children.forEach((child, index) => {
            if (child && React.isValidElement(child)) {
                slides.push(
                    React.cloneElement(child, {
                        key: `original-${index}`,
                    })
                );
            }
        });

        for (let i = 0; i < clonesCount; i++) {
            const child = children[i % totalSlides];
            if (child && React.isValidElement(child)) {
                slides.push(
                    React.cloneElement(child, {
                        key: `clone-end-${i}`,
                    })
                );
            }
        }

        return slides;
    };

    const displaySlides = loop ? getSlides() : children;
    const totalDisplaySlides = displaySlides.length;
    const cloneCount = loop ? Math.max(adjustedSlidesToShow * 2, totalSlides) : 0;

    // MOVED: Calculate real index BEFORE using it
    const getRealIndexForIndex = (index: number) => {
        if (!loop) return Math.max(0, Math.min(index, maxIndex));

        let realIdx = index % totalSlides;
        if (realIdx < 0) realIdx += totalSlides;
        return realIdx;
    };

    const getRealIndex = () => getRealIndexForIndex(currentIndex);
    const realIndex = getRealIndex();

    // Calculate slide width for coverflow mode
    const getCoverflowSlideWidth = (index: number) => {
        if (!containerWidth) return 0;

        const realSlideIndex = loop
            ? (index - cloneCount + totalSlides) % totalSlides
            : index;
        const isActive = realIndex === realSlideIndex;

        const centerWidth = coverflowOptions.centerSlideWidth || 95;
        const sideWidth = (100 - centerWidth) / 2;

        if (isActive) {
            return (containerWidth * centerWidth) / 100;
        } else {
            return (containerWidth * sideWidth) / 100;
        }
    };

    // Calculate slide width properly
    const getSlideWidth = () => {
        if (coverflow) {
            return containerWidth ? (containerWidth * 0.95) : '95%';
        }

        if (!containerWidth || totalSlides === 0) {
            const gapTotal = Math.max(0, (adjustedSlidesToShow - 1) * responsiveGap);
            return `calc((100% - ${gapTotal}px) / ${Math.max(1, adjustedSlidesToShow)})`;
        }

        const totalGapWidth = (adjustedSlidesToShow - 1) * responsiveGap;
        const availableWidth = containerWidth - totalGapWidth;
        const slideWidth = Math.max(0, availableWidth / adjustedSlidesToShow);

        return slideWidth;
    };

    const slideWidth = getSlideWidth();

    // Transform calculation for coverflow mode
    const getTransformX = () => {
        if (coverflow) {
            if (!containerWidth) return 0;

            const centerWidth = coverflowOptions.centerSlideWidth || 95;
            const sideWidth = (100 - centerWidth) / 2;

            const centerSlideWidth = (containerWidth * centerWidth) / 100;
            const sideSlideWidth = (containerWidth * sideWidth) / 100;

            let offset = 0;
            const startIndex = loop ? cloneCount : 0;
            const activeIndex = loop ? currentIndex + cloneCount : currentIndex;

            for (let i = startIndex; i < activeIndex; i++) {
                const realIdx = loop ? (i - cloneCount + totalSlides) % totalSlides : i;
                const isActiveSlide = realIdx === realIndex;

                if (isActiveSlide) {
                    offset += centerSlideWidth;
                } else {
                    offset += sideSlideWidth;
                }
                offset += responsiveGap;
            }

            const centerOffset = (containerWidth / 2) - (centerSlideWidth / 2);

            return centerOffset - offset;
        }

        if (typeof slideWidth === 'number') {
            let totalMoveDistance;

            if (loop) {
                totalMoveDistance = (currentIndex + cloneCount) * slideWidth + (currentIndex + cloneCount) * responsiveGap;
            } else {
                const boundedIndex = Math.min(currentIndex, maxIndex);
                totalMoveDistance = boundedIndex * slideWidth + boundedIndex * responsiveGap;
            }

            if (isCenter && !loop) {
                const centerOffset = (containerWidth - adjustedSlidesToShow * slideWidth - (adjustedSlidesToShow - 1) * responsiveGap) / 2;
                totalMoveDistance -= centerOffset;
            }

            return -totalMoveDistance;
        } else {
            const slideWidthPercentage = 100 / Math.max(1, adjustedSlidesToShow);
            let transform = 0;

            if (loop) {
                transform = -(currentIndex + cloneCount) * slideWidthPercentage;
            } else {
                transform = -Math.min(currentIndex, maxIndex) * slideWidthPercentage;
            }

            if (isCenter && !loop) {
                const centerOffset = (100 - adjustedSlidesToShow * slideWidthPercentage) / 2;
                transform += centerOffset;
            }

            return transform;
        }
    };

    const transformX = getTransformX();

    // Get container padding for center mode
    const getContainerPadding = () => {
        if (coverflow) return '0';

        if (isCenter && !loop) {
            if (typeof slideWidth === 'number') {
                const totalWidth = adjustedSlidesToShow * slideWidth + (adjustedSlidesToShow - 1) * responsiveGap;
                const padding = (containerWidth - totalWidth) / 2;
                return `0 ${Math.max(0, padding)}px`;
            } else {
                const totalWidth = adjustedSlidesToShow * (100 / adjustedSlidesToShow) + (adjustedSlidesToShow - 1) * responsiveGap;
                const padding = (100 - totalWidth) / 2;
                return `0 ${Math.max(0, padding)}%`;
            }
        }
        return '0';
    };

    // Coverflow effect calculations
    const getCoverflowStyle = (index: number, isActive: boolean): React.CSSProperties => {
        if (!coverflow) return {};

        const { rotate, stretch, depth, modifier, slideShadows } = coverflowOptions;

        const realSlideIndex = loop ? (index - cloneCount + totalSlides) % totalSlides : index;
        const offset = realSlideIndex - realIndex;
        const absOffset = Math.abs(offset);

        if (absOffset > 1) {
            return {
                opacity: 0,
                visibility: 'hidden' as const,
                pointerEvents: 'none' as const,
            };
        }

        const rotateY = offset * (rotate || 50);
        const translateZ = -absOffset * (depth || 100) * (modifier || 1);
        const translateX = offset * (stretch || 0);
        const scale = isActive ? 1 : 0.85;
        const opacity = isActive ? 1 : 0.6;
        const zIndex = isActive ? 10 : 5 - absOffset;

        return {
            transform: `perspective(1200px) rotateY(${rotateY}deg) translateZ(${translateZ}px) translateX(${translateX}px) scale(${scale})`,
            opacity,
            zIndex,
            boxShadow: slideShadows && !isActive
                ? '0 10px 20px rgba(0,0,0,0.19), 0 6px 6px rgba(0,0,0,0.23)'
                : isActive && slideShadows
                    ? '0 20px 40px rgba(0,0,0,0.25), 0 10px 10px rgba(0,0,0,0.22)'
                    : 'none',
            transformStyle: 'preserve-3d',
            transition: 'all 0.3s ease',
        };
    };

    const getCoverflowClassName = (index: number, isActive: boolean): string => {
        if (!coverflow) return '';
        return `coverflow-slide ${isActive ? 'coverflow-active' : 'coverflow-inactive'}`;
    };
    const [skipAnimation, setSkipAnimation] = useState(false);

    useEffect(() => {
        if (!loop) return;

        if (currentIndex >= totalSlides) {
            const timer = setTimeout(() => {
                setSkipAnimation(true);
                setIsAnimating(false);
                setCurrentIndex(0);
                // Re-enable animation after the DOM updates
                requestAnimationFrame(() => {
                    setSkipAnimation(false);
                });
            }, 300);

            return () => clearTimeout(timer);
        } else if (currentIndex < 0) {
            const timer = setTimeout(() => {
                setSkipAnimation(true);
                setIsAnimating(false);
                setCurrentIndex(totalSlides - 1);
                requestAnimationFrame(() => {
                    setSkipAnimation(false);
                });
            }, 300);

            return () => clearTimeout(timer);
        }
    }, [currentIndex, loop, totalSlides]);

    // Navigation functions
    const nextSlide = () => {
        if (!loop && currentIndex >= maxIndex) return;

        const currentRealIndex = getRealIndex();
        let nextIndex = currentIndex + 1;

        if (!loop) {
            nextIndex = Math.min(nextIndex, maxIndex);
        }

        setIsAnimating(true);
        setCurrentIndex(nextIndex);

        if (onSlideNext) {
            const targetRealIndex = getRealIndexForIndex(nextIndex);
            onSlideNext(currentRealIndex, targetRealIndex);
        }
    };

    const prevSlide = () => {
        if (!loop && currentIndex <= 0) return;

        const currentRealIndex = getRealIndex();
        let prevIndex = currentIndex - 1;

        if (!loop) {
            prevIndex = Math.max(prevIndex, 0);
        }

        setIsAnimating(true);
        setCurrentIndex(prevIndex);

        if (onSlidePrev) {
            const targetRealIndex = getRealIndexForIndex(prevIndex);
            onSlidePrev(currentRealIndex, targetRealIndex);
        }
    };

    const handleNext = () => {
        if (direction === "rtl") {
            prevSlide();
        } else {
            nextSlide();
        }
    };

    const handlePrev = () => {
        if (direction === "rtl") {
            nextSlide();
        } else {
            prevSlide();
        }
    };

    // Autoscroll functions
    const startAutoScroll = () => {
        setIsAutoScrolling(true);
    };

    const stopAutoScroll = () => {
        setIsAutoScrolling(false);
    };

    const toggleAutoScroll = () => {
        setIsAutoScrolling(prev => !prev);
    };

    // Autoscroll logic
    useEffect(() => {
        if (!isAutoScrolling) {
            if (autoScrollTimeoutRef.current) {
                clearTimeout(autoScrollTimeoutRef.current);
                autoScrollTimeoutRef.current = null;
            }
            return;
        }

        // Don't autoscroll if paused by hover/focus
        const shouldPause = (pauseOnHover && isHovered) || (pauseOnFocus && isFocused);
        if (shouldPause) return;

        const scroll = () => {
            if (autoScrollDirection === "next") {
                handleNext();
            } else {
                handlePrev();
            }
        };

        autoScrollTimeoutRef.current = setTimeout(scroll, autoScrollInterval);

        return () => {
            if (autoScrollTimeoutRef.current) {
                clearTimeout(autoScrollTimeoutRef.current);
            }
        };
    }, [
        isAutoScrolling,
        autoScrollDirection,
        autoScrollInterval,
        pauseOnHover,
        pauseOnFocus,
        isHovered,
        isFocused,
        currentIndex,
        maxIndex,
        loop
    ]);

    // Initialize autoscroll
    useEffect(() => {
        setIsAutoScrolling(autoScroll);
    }, [autoScroll]);

    // Cleanup timeouts on unmount
    useEffect(() => {
        return () => {
            if (autoScrollTimeoutRef.current) {
                clearTimeout(autoScrollTimeoutRef.current);
            }
            if (animationTimeoutRef.current) {
                clearTimeout(animationTimeoutRef.current);
            }
        };
    }, []);

    // Drag handling
    const handleDragStart = () => {
        setIsDragging(true);
        setIsAnimating(false);
        stopAutoScroll();
    };

    const handleDragEnd = (event: any, info: PanInfo) => {
        setIsDragging(false);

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
        } else {
            setIsAnimating(true);
            setTimeout(() => setIsAnimating(false), 150);
        }

        // Restart autoscroll after drag
        if (autoScroll) {
            setTimeout(() => startAutoScroll(), autoScrollInterval);
        }
    };

    const goToSlide = (index: number) => {
        const currentRealIndex = getRealIndex();
        setIsAnimating(true);
        const newIndex = loop ? index : Math.max(0, Math.min(index, maxIndex));
        setCurrentIndex(newIndex);

        if (onSlideChange && newIndex !== currentRealIndex) {
            onSlideChange(newIndex);
        }
    };

    const getPrevButtonDisabled = () => {
        if (loop) return false;
        return direction === "rtl" ? currentIndex >= maxIndex : currentIndex <= 0;
    };

    const getNextButtonDisabled = () => {
        if (loop) return false;
        return direction === "rtl" ? currentIndex <= 0 : currentIndex >= maxIndex;
    };

    // Mouse and focus events for pause functionality
    const handleMouseEnter = () => {
        setIsHovered(true);
    };

    const handleMouseLeave = () => {
        setIsHovered(false);
    };

    const handleFocus = () => {
        setIsFocused(true);
    };

    const handleBlur = () => {
        setIsFocused(false);
    };

    useImperativeHandle(ref, () => ({
        next: handleNext,
        prev: handlePrev,
        goTo: goToSlide,
        getCurrentIndex: () => currentIndex,
        getRealIndex: () => realIndex,
        startAutoScroll,
        stopAutoScroll,
        toggleAutoScroll,
    }));

    useEffect(() => {
        setCurrentIndex(0);
    }, [direction, responsiveSlidesToShow]);

    useEffect(() => {
        onSlideChange?.(realIndex);
    }, [realIndex, onSlideChange]);

    if (totalSlides === 0) {
        return <div>No slides to display</div>;
    }

    return (
        <motion.div
            ref={containerRef}
            key={`${language}-${direction}-${responsiveSlidesToShow}`}
            dir={direction}
            style={{
                width: "100%",
                overflow: isHidden ? "hidden" : "unset",
                position: "relative",
                touchAction: "pan-y pinch-zoom"
            }}
            onMouseEnter={handleMouseEnter}
            onMouseLeave={handleMouseLeave}
            onFocus={handleFocus}
            onBlur={handleBlur}
        >
            {/* Slider Track */}
            <motion.div
                drag="x"
                dragConstraints={{ left: 0, right: 0 }}
                dragElastic={loop ? 0.2 : 0.1}
                dragTransition={{ power: 0.2, timeConstant: 200 }}
                onDragStart={handleDragStart}
                onDragEnd={handleDragEnd}
                whileDrag={{ cursor: "grabbing" }}
                style={{
                    display: "flex",
                    width: "100%",
                    cursor: isDragging ? "grabbing" : "grab",
                    userSelect: "none",
                    padding: getContainerPadding(),
                    gap: coverflow ? 0 : `${responsiveGap}px`,
                }}
            >
                <motion.div
                    animate={{ x: typeof transformX === 'number' ? transformX : `${transformX}%` }}
                    transition={{
                        type: "spring",
                        stiffness: 300,
                        damping: 30,
                        duration: skipAnimation ? 0 : (isAnimating ? 0.3 : 0),
                    }}
                    style={{
                        display: "flex",
                        flexDirection: direction === "rtl" ? "row-reverse" : "row",
                        width: 'fit-content',
                        touchAction: "none",
                        alignItems: "center",
                        gap: coverflow ? 0 : `${responsiveGap}px`,
                        ...(coverflow ? { perspective: '1200px', transformStyle: 'preserve-3d' } : {}),
                    }}
                >
                    {displaySlides.map((slide, index) => {
                        // Calculate real slide index and active state
                        const realSlideIndex = loop
                            ? (index - cloneCount + totalSlides) % totalSlides
                            : index;
                        const isActive = realIndex === realSlideIndex;

                        // Get dynamic class name and style
                        const dynamicClassName = getSlideClassName?.(realSlideIndex, isActive) || '';
                        const coverflowClassName = coverflow ? getCoverflowClassName(realSlideIndex, isActive) : '';
                        const dynamicStyle = getSlideStyle?.(realSlideIndex, isActive) || {};
                        const coverflowStyle = coverflow ? getCoverflowStyle(index, isActive) : {};

                        // Calculate slide width for coverflow
                        let finalSlideWidth;
                        if (coverflow) {
                            finalSlideWidth = getCoverflowSlideWidth(index);
                        } else {
                            finalSlideWidth = typeof slideWidth === 'number' ? `${slideWidth}px` : slideWidth;
                        }

                        // Use custom render function or default motion.div
                        const slideContent = renderSlide
                            ? renderSlide(slide, index, isActive, realSlideIndex)
                            : (
                                <motion.div
                                    transition={{ type: "spring", stiffness: 400 }}
                                    style={{
                                        height: '100%',
                                        borderRadius: '8px',
                                        display: 'flex',
                                        alignItems: 'center',
                                        justifyContent: 'center',
                                        fontSize: '18px',
                                        fontWeight: 'bold',
                                        userSelect: "none",
                                        ...(coverflow ? { transformStyle: 'preserve-3d' } : {}),
                                    }}
                                >
                                    {slide}
                                </motion.div>
                            );

                        return (
                            <div
                                key={index}
                                style={{
                                    flex: coverflow
                                        ? `0 0 ${typeof finalSlideWidth === 'number' ? `${finalSlideWidth}px` : finalSlideWidth}`
                                        : `0 0 ${finalSlideWidth}`,
                                    boxSizing: "border-box",
                                    minWidth: 0,
                                    ...slideStyle,
                                    ...dynamicStyle,
                                    ...coverflowStyle,
                                }}
                                className={`${slideClassName} ${dynamicClassName} ${coverflowClassName}`.trim()}
                            >
                                {slideContent}
                            </div>
                        );
                    })}
                </motion.div>
            </motion.div>

            {/* Controls */}
            {
                (showButtons || showDots) && (
                    <div
                        style={{
                            display: "flex",
                            justifyContent: "center",
                            alignItems: "center",
                            gap: responsiveGap,
                            marginTop: 18,
                            direction: "ltr",
                        }}
                    >
                        {showButtons && (
                            <motion.button
                                onClick={handlePrev}
                                disabled={getPrevButtonDisabled()}
                                whileHover={{ scale: getPrevButtonDisabled() ? 1 : 1.06 }}
                                whileTap={{ scale: getPrevButtonDisabled() ? 1 : 0.96 }}
                                style={{
                                    padding: "8px 16px",
                                    border: "none",
                                    borderRadius: 6,
                                    backgroundColor: getPrevButtonDisabled() ? "#ddd" : "#007bff",
                                    color: "white",
                                    cursor: getPrevButtonDisabled() ? "not-allowed" : "pointer",
                                }}
                            >
                                {direction === "rtl" ? "Next →" : "← Previous"}
                            </motion.button>
                        )}

                        {showDots && (
                            <div style={{ display: "flex", gap: 8 }}>
                                {Array.from({ length: totalSlides }).map((_, idx) => (
                                    <motion.button
                                        key={idx}
                                        onClick={() => goToSlide(idx)}
                                        whileHover={{ scale: 1.12 }}
                                        whileTap={{ scale: 0.95 }}
                                        style={{
                                            width: 12,
                                            height: 12,
                                            borderRadius: "50%",
                                            border: "none",
                                            backgroundColor: realIndex === idx ? "#007bff" : "#ccc",
                                            cursor: "pointer",
                                        }}
                                    />
                                ))}
                            </div>
                        )}

                        {showButtons && (
                            <motion.button
                                onClick={handleNext}
                                disabled={getNextButtonDisabled()}
                                whileHover={{ scale: getNextButtonDisabled() ? 1 : 1.06 }}
                                whileTap={{ scale: getNextButtonDisabled() ? 1 : 0.96 }}
                                style={{
                                    padding: "8px 16px",
                                    border: "none",
                                    borderRadius: 6,
                                    backgroundColor: getNextButtonDisabled() ? "#ddd" : "#007bff",
                                    color: "white",
                                    cursor: getNextButtonDisabled() ? "not-allowed" : "pointer",
                                }}
                            >
                                {direction === "rtl" ? "Previous ←" : "Next →"}
                            </motion.button>
                        )}
                    </div>
                )
            }

            {/* Autoscroll Control (Optional) */}
            {/* {autoScroll && (
                <div style={{
                    display: "flex",
                    justifyContent: "center",
                    marginTop: 10,
                    gap: 10
                }}>
                    <motion.button
                        onClick={toggleAutoScroll}
                        whileHover={{ scale: 1.05 }}
                        whileTap={{ scale: 0.95 }}
                        style={{
                            padding: "4px 12px",
                            border: "none",
                            borderRadius: 4,
                            backgroundColor: isAutoScrolling ? "#dc3545" : "#28a745",
                            color: "white",
                            cursor: "pointer",
                            fontSize: "12px",
                        }}
                    >
                        {isAutoScrolling ? "❚❚ Pause" : "▶ Play"}
                    </motion.button>
                </div>
            )} */}

            {
                showDebug && (
                    <div style={{
                        textAlign: 'center',
                        marginTop: '10px',
                        fontSize: '12px',
                        color: '#666',
                        fontFamily: 'monospace',
                        whiteSpace: 'pre-wrap',
                        wordBreak: 'break-all'
                    }}>
                        Current: {currentIndex} | Real: {realIndex} | Total: {totalSlides} | Display: {totalDisplaySlides} | SlidesToShow: {responsiveSlidesToShow} | Adjusted: {adjustedSlidesToShow} | CloneCount: {cloneCount} | Container: {containerWidth}px | Gap: {responsiveGap}px | Slide: {typeof slideWidth === 'number' ? `${slideWidth.toFixed(1)}px` : slideWidth} | Transform: {typeof transformX === 'number' ? `${transformX.toFixed(1)}px` : `${transformX}%`} | Center: {isCenter ? 'Yes' : 'No'} | Loop: {loop ? 'Yes' : 'No'} | Coverflow: {coverflow ? 'Yes' : 'No'} | Autoscroll: {isAutoScrolling ? 'Yes' : 'No'}
                    </div>
                )
            }
        </motion.div >
    );
});

Slider.displayName = "Slider";

export default Slider;
