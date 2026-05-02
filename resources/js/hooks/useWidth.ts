import { useEffect, useState } from 'react';

export default function useScreenWidth() {
    const [screenWidth, setScreenWidth] = useState<number>(typeof window !== 'undefined' ? window.innerWidth : 0);

    useEffect(() => {
        const handleResize = () => setScreenWidth(window.innerWidth);

        window.addEventListener('resize', handleResize);
        handleResize(); // Initial set

        return () => window.removeEventListener('resize', handleResize);
    }, []);

    return screenWidth;
}
