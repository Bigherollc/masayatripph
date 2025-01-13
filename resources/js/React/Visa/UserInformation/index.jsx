import React from "react";
import { useForm } from "react-hook-form";
import PlaceOrigin from "../PlaceOrigin";
import VisaCountries from "../VisaCountries";
import VisaType from "../VisaType";
import Appearance from "../Appearance";

export default function UserInformation({}) {
    const hookForm = useForm({});

    return (
        <div className="lg:tw-w-7/12 md:tw-w-8/12 sm:tw-w-11/12 tw-mx-auto xs:tw-w-11/12 p-4 tw-border tw-border-gray-200 tw-rounded-lg tw-shadow-lg">
            <div className="sib-form tw-grid tw-grid-cols-2 tw-items-center tw-gap-4">
                <PlaceOrigin hookForm={hookForm} />
                <VisaCountries hookForm={hookForm} />
                <VisaType hookForm={hookForm} />
                <Appearance hookForm={hookForm} />
            </div>
            <button
                className="btn btn-primary tw-mt-8 tw-ml-auto "
                style={{ display: "flex" }}
            >
                Submit
            </button>
        </div>
    );
}
