import React from "react";
import { Controller } from "react-hook-form";
import visaTypes from "./visaTypes";

export default function VisaType({ hookForm }) {
    const { control } = hookForm;

    return (
        <div className="tw-w-full">
            <label htmlFor="visaType">
                What type of visa are you applying for?
            </label>
            <Controller
                control={control}
                name="visaType"
                render={({ field, fieldState: { error } }) => (
                    <select
                        name="visa_type"
                        id="placeOrigin"
                        class="form-control tw-w-full"
                        required
                        placeholder="Select the visa type"
                        {...field}
                    >
                        <option value={""}>Please select</option>
                        {visaTypes.map((v) => (
                            <option value={v}>{v}</option>
                        ))}
                    </select>
                )}
            />
        </div>
    );
}
