import React, { useState } from 'react';
import { useTranslation } from 'react-i18next';
import ReactPlayer from 'react-player';

interface VideoPlayerProps {
    thumbnail: string;
    videoSrc: string;
}

const VideoPlayer: React.FC<VideoPlayerProps> = ({ thumbnail, videoSrc }) => {
    const [isPlaying, setIsPlaying] = useState(false);
    const { t } = useTranslation();
    const handlePlay = () => {
        setIsPlaying(true);
    };

    return (
        <div className="relative w-full max-w-[calc(100%-20px)] md:max-w-[calc(100%-32px)] lg:max-w-[988px] 2xl:max-w-[1006px] 3xl:max-w-[1360px] bg-black h-[269px] md:h-[350px] lg:h-full mx-auto overflow-hidden rounded-[10px] md:rounded-[20px] 2xl:rounded-[14px] shadow-lg aspect-video">
            {!isPlaying && (
                <>
                    <img
                        src={thumbnail}
                        alt="Video Thumbnail"
                        className="w-full h-full object-cover"
                    />
                    <button
                        type="button"
                        title="Play"
                        aria-label="Play Video"
                        onClick={handlePlay}
                        className="absolute inset-0 flex items-center justify-center"
                    >
                        <div className="w-[60px]  h-[60px]  border-2 border-white  duration-300 transition-all rounded-full flex items-center justify-center">
                            <div className="w-[52px] md:w-[64px] h-[52px] md:h-[64px]  duration-300 transition-all rounded-full flex items-center justify-center">
                                <svg className='w-[19px] h-[21px] md:w-[19px] md:h-[25px]' width="19" height="25" viewBox="0 0 19 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M19 12.5L0.25 24.1913V0.808657L19 12.5Z" className='fill-white  ' />
                                </svg>
                            </div>
                        </div>
                    </button>
                </>
            )}
            {isPlaying ? (
                <ReactPlayer
                    src={videoSrc}
                    playing
                    controls
                    className={`absolute top-0 left-0 !w-full !h-full`}
                    onEnded={() => setIsPlaying(false)}
                />
            ) : null}
            {!isPlaying && (<span className='text-[28px] text-white z-10 absolute bottom-[46px] left-1/2 -translate-x-1/2 w-[513px]'>{t(`rootsSection.woodOrigin`)}</span>)}
        </div>
    );
};

export default VideoPlayer;
