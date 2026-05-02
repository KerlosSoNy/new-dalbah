import { useEffect, useState } from "react"
import { contactUsValidation } from "../validation/contactUsSchema"
import { parsePhoneNumberFromString } from 'libphonenumber-js';
import { useDispatch } from "react-redux";
import { AppDispatch } from "@/lib/redux/store";
import { useForm } from "@inertiajs/react";
import { showToast } from "@/lib/redux/slices/toast";
import { useTranslation } from "react-i18next";

export function useContactUs() {
    const {t}=useTranslation()
      const [errors, setErrors] = useState<any>({});
    const [data, setData] = useState<any>({
        name: '',
        email: '',
        subject: '',
        message: '',
    })
    const form = useForm({
        name: '',
        email: '',
        subject: '',
        message: '',
    });
    const dispatch = useDispatch<AppDispatch>();
    const handleOnChange = (event: React.ChangeEvent<HTMLInputElement>) => {
        setData({
            ...data,
            [event.target.name]: event.target.value,
        });
    }

        const [loading, setLoading] = useState(false)
        useEffect(()=>{
            if(localStorage.getItem('user')){
                const data = JSON.parse(localStorage.getItem('user') || '')
                setData({
                    name:data?.full_name || '',
                    subject:data?.subject || '',
                    message:data?.message || '',
                    mobile:data?.mobile || '',
                    email:data?.email || ''
                })
            }
        },[])


        useEffect(()=>{
            form.setData(data)
        },[data])
 const handleSubmit = async () => {
        setLoading(true);
        setErrors({});
        try {
            await contactUsValidation.validate(form.data, { abortEarly: false });
            form.post(route('contactus.store'), {
                onSuccess: () => {
                    setData({
                        name: '',
                        email: '',
                        subject: '',
                        message: '',
                        phone: '',
                    })
                    form.reset();

                    dispatch(showToast(t('successMessage'), 'success'));
                },
                onError: (errors: any) => {
                    setErrors(errors)
                },
            });
        } catch (err: any) {
            if (err.inner) {
                const validationErrors: any = {};
                err.inner.forEach((error: any) => {
                    validationErrors[error.path] = error.message;
                });
                setErrors(validationErrors);
            }
            return null;
        } finally {
            setLoading(false);
        }
    }
        const handleChangeNumber = (e: any) => {
                const phoneNumberObj = parsePhoneNumberFromString(e);
                if(data?.phone?.length > 4){
                    setErrors((prevErrors:any) => ({
                        ...prevErrors,
                        phone: phoneNumberObj?.isValid() ? '' : 'Please enter a valid phone number',
                    }));
                    }
                    setData((prevData:any) => ({
                        ...prevData,
                        phone: phoneNumberObj?.number.slice(1) ?? '',
                    }));
            };

    return{
        errors,loading,handleSubmit,setData,data,handleChangeNumber,handleOnChange
    }
}
