import { motion, useAnimationControls } from 'motion/react';
import React, { useEffect, useMemo, useRef, useState } from 'react';
import { useTranslation } from 'react-i18next';
import './index.css';

interface InfiniteTextLoopProps {
    texts: string[];
    speed?: number; // pixels per second
    direction?: 'left' | 'right';
    pauseOnHover?: boolean;
    className?: string;
    fadePercentage?: number; // percentage of fade on each side
    gap?: string; // tailwind spacing class
    textClassName?: string; // additional classes for text elements
}

const InfiniteTextLoop: React.FC<InfiniteTextLoopProps> = ({
    texts,
    speed = 150,
    direction = 'left',
    fadePercentage = 10,
    gap = 'px-8',
    textClassName = 'text-2xl font-bold',
}) => {
    const containerRef = useRef<HTMLDivElement>(null);
    const contentRef = useRef<HTMLDivElement>(null);
    const controls = useAnimationControls();
    const [contentWidth, setContentWidth] = useState(0);

    // Calculate gradient style for fade effect
    const gradientStyle = useMemo(
        () => ({
            maskImage: `linear-gradient(to right, transparent, black ${fadePercentage}%, black ${100 - fadePercentage}%, transparent)`,
            WebkitMaskImage: `linear-gradient(to right, transparent, black ${fadePercentage}%, black ${100 - fadePercentage}%, transparent)`,
        }),
        [fadePercentage],
    );

    // Memoize duplicated content to prevent unnecessary re-renders
    const duplicatedContent = useMemo(
        () =>
            [...Array(2)].map((_, copyIndex) => (
                <div key={copyIndex} className="flex">
                    {texts.map((text, i) => (
                        <span key={`${copyIndex}-${i}`} className={`inline-blockt text-[16px] lg:text-[24px] ${gap} text-[#805433] ${textClassName}`}>
                            {text}
                        </span>
                    ))}
                </div>
            )),
        [texts, gap, textClassName],
    );

    // Calculate content width and handle resize
    useEffect(() => {
        const updateContentWidth = () => {
            if (contentRef.current) {
                const width = contentRef.current.scrollWidth / 2;
                setContentWidth(width);
            }
        };

        // Initial calculation
        updateContentWidth();

        // Setup resize observer
        const resizeObserver = new ResizeObserver(updateContentWidth);
        if (containerRef.current) {
            resizeObserver.observe(containerRef.current);
        }

        // Also update on window resize
        window.addEventListener('resize', updateContentWidth);

        return () => {
            resizeObserver.disconnect();
            window.removeEventListener('resize', updateContentWidth);
        };
    }, [texts]);

    // Setup and update animation
    useEffect(() => {
        if (contentWidth > 0) {
            const duration = contentWidth / speed;

            const startAnimation = async () => {
                // Set initial position
                await controls.set({ x: 0 });

                // Start the infinite animation
                await controls.start({
                    x: direction === 'left' ? -contentWidth : contentWidth,
                    transition: {
                        duration,
                        ease: 'linear',
                        repeat: Infinity,
                        repeatType: 'loop',
                        repeatDelay: 0,
                    },
                });
            };

            startAnimation();
        }
    }, [contentWidth, speed, direction, controls]);

    const { i18n } = useTranslation();

    return (
        <div
            key={`${i18n.language}-${direction}`}
            id={`${i18n.language}-${direction}`}
            ref={containerRef}
            className={`relative flex flex-row overflow-hidden whitespace-nowrap`}
            style={gradientStyle}
            role="marquee"
            aria-label={`Scrolling text: ${texts.join(', ')}`}
        >
            <motion.div
                ref={contentRef}
                className="inline-flex"
                animate={controls}
                style={{
                    x: 0,
                }}
            >
                {duplicatedContent}
            </motion.div>
        </div>
    );
};

export default InfiniteTextLoop;
