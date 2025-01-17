import React from "react";
import PlaceOrigin from "../PlaceOrigin";
import VisaCountries from "../VisaCountries";
import VisaType from "../VisaType";
import Appearance from "../Appearance";
import { useForm } from "react-hook-form";
import getVisaRequirements from "../../service/get-visa-requirements";

export default function BasicStep({ setStep, setStatus }) {
    const hookForm = useForm();

    const { handleSubmit } = hookForm;

    const onSubmit = async (data) => {
        console.log(data, "data");
        if (data?.place_origin && data?.visa_country) {
            await getVisaRequirements(
                data?.place_origin,
                data?.visa_country
            ).then((res) => {
                setStatus(res);
            });
        }
        setStep(1);
    };
    return (
        <>
            <div className="sib-form tw-grid tw-grid-cols-2 tw-items-center tw-gap-4">
                <PlaceOrigin hookForm={hookForm} />
                <VisaCountries hookForm={hookForm} />
                <VisaType hookForm={hookForm} />
                <Appearance hookForm={hookForm} />
            </div>
            <button
                className="btn btn-primary tw-mt-8 tw-ml-auto "
                style={{ display: "flex" }}
                onClick={handleSubmit(onSubmit)}
            >
                Submit
            </button>
        </>
    );
}
