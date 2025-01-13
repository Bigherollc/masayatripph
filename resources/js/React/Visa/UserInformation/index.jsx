import React from "react";
import { useForm } from "react-hook-form";
import PlaceOrigin from "../PlaceOrigin";
import VisaCountries from "../VisaCountries";

export default function UserInformation({}) {
    const hookForm = useForm({});

    return (
        <div className="lg:tw-w-7/12 md:tw-w-8/12 sm:tw-w-11/12 tw-mx-auto xs:tw-w-11/12">
            <div className="sib-form tw-grid tw-grid-cols-2 tw-items-center tw-gap-4">
                <PlaceOrigin hookForm={hookForm} />
                <VisaCountries hookForm={hookForm} />
            </div>
        </div>
    );
}
