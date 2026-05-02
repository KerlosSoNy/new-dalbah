import React, { useState } from 'react';
import { useTranslation } from 'react-i18next';
import { FaEyeSlash } from 'react-icons/fa';
import { IoEyeSharp } from 'react-icons/io5';

type InputAndLabelProps = {
    label?: string;
    isWhite?: boolean;
    error?: string | any;
    width?: string;
    placeholder?: string;
    icon?: React.ReactNode;
    see?: boolean;
    normalChange?: boolean;
    isLogin?: boolean;
    // eslint-disable-next-line @typescript-eslint/no-explicit-any
    setData?: React.Dispatch<React.SetStateAction<any>>;
    type?: React.ComponentProps<'input'>['type'];
} & React.ComponentProps<'input'>;

export default function InputAndLabel({
    label,
    error,
    width = 'w-full',
    placeholder,
    icon,
    isWhite,
    isLogin,
    setData,
    see = false,
    type,
    normalChange = false,
    ...props
}: InputAndLabelProps) {
    const [visible, setVisible] = useState(true);
    const [typeInput, setTypeInput] = useState(type);
    const { t } = useTranslation();
    const handleVisible = () => {
        setTypeInput(typeInput === 'password' ? 'text' : 'password');
        setVisible(!visible);
    };

    const handleOnChange = (e: React.ChangeEvent<HTMLInputElement>) => {
        if (setData) {
            setData((prevData: any) => ({
                ...prevData,
                [e.target.name]: e.target.value,
            }));
        }
    }
    const [isFocused, setIsFocused] = useState(false);
    return (
        <div
            className={`flex flex-col relative font-semibold  ${width}`}
        >
            <div className='flex flex-row'>
                <label
                    id={label}
                    htmlFor={label}
                    className={`text-[18px] font-[400] mb-2.5 text-[#000000]`}
                >
                    {label}
                    {props.required && <span className='text-red-500 ms-1 font-bold'>*</span>}
                </label>
            </div>
            <div className={`relative w-[100%] overflow-hidden rounded-[8px] h-[52px] border-[2px] ${isWhite ? 'bg-white/70' : 'bg-[#D2D2D2]/[10%] '} ${error ? 'border-red-500' : isLogin ? 'border-[#1f1f1f]' : isFocused || (props.value !== '' && props.value) ? 'border-[#A7CF3D]' : isWhite ? 'border-[#818181]/20' : ' border-[#818181]/10'} `}>
                <input
                    title={label}
                    placeholder={placeholder}
                    id={label}
                    {...props}
                    onFocus={() => setIsFocused(true)}
                    onBlur={() => setIsFocused(false)}
                    onChange={!normalChange ? handleOnChange : props.onChange}
                    type={typeInput || type}
                    autoComplete='off'
                    className={`${icon ? 'px-[50px]' : 'px-2'
                        }
                        font-normal
                        text-[17px]
                        ${isWhite ? 'bg-white/70 ' : 'bg-[#D2D2D2]/[10%] '}

                        text-[#969696] outline-none  w-full h-[52px] `}
                />
                {icon && (
                    <div
                        className={`absolute  start-2
                            } top-1/2 text-[#D6D6D6] transform mx-3 -translate-y-1/2 text-2xl`}
                    >
                        {icon}
                    </div>
                )}
                {see && (
                    <button
                        title='See Password'
                        type='button'
                        aria-label={`see ${label}`}
                        onClick={handleVisible}
                        className={`absolute z-50 end-4 ${error ? 'top-[30px]' : 'top-1/2'
                            } -translate-y-1/2 text-2xl`}
                    >
                        {visible ? (
                            <FaEyeSlash className='text-[#84818A]' />
                        ) : (
                            <IoEyeSharp className='text-[#84818A]' />
                        )}
                    </button>
                )}
            </div>
            {<span className='text-red-500 text-sm min-h-[15px] 2xl:min-h-[24px]'>{error ? t(`${error}`) : ''}</span>}
        </div>
    );
}
