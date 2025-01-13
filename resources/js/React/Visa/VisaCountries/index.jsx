import React from "react";
import lookup from "country-code-lookup";
import countries from "./countries";
import { Controller } from "react-hook-form";

export default function VisaCountries({ hookForm }) {
    const { control } = hookForm;
    return (
        <div>
            <div className="tw-w-full">
                <label htmlFor="countryVisa">
                    What country are you applying for visa?
                </label>
                <Controller
                    control={control}
                    name="visa_country"
                    render={({ field, fieldState: { error } }) => (
                        <select
                            id="countryVisa"
                            class="form-control tw-w-full"
                            required
                            {...field}
                        >
                            {countries.map((v) => (
                                <option value={v?.iso2}>
                                    {lookup.byIso(v?.iso2)?.country ??
                                        "unknown"}
                                </option>
                            ))}
                        </select>
                    )}
                />
            </div>
        </div>
    );
}
