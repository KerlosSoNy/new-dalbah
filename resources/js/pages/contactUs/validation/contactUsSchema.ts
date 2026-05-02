import * as yup from 'yup';

export const contactUsValidation = yup.object().shape({
    name:yup.string().required(`validation.full_name`),
    message:yup.string().required(`validation.message`),
    email:yup.string().email(`validation.invild_email`).required(`validation.email`),
    phone:yup.string().min(6,`validation.min_phone_length`).required(`validation.phone`),
    subject:yup.string().required(`validation.subject`),
})
