import React, { useEffect, useState } from "react";
import lookup from "country-code-lookup";

import { Controller } from "react-hook-form";
import getVisaCountries from "../../service/get-visa-countries";

export default function VisaCountries({ hookForm }) {
    const { control } = hookForm;
    const [countries, setCountries] = useState();
    useEffect(() => {
        getVisaCountries()
            .then((res) => {
                setCountries(res?.countries);
            })
            .catch((e) => console.error(e));
    }, []);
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
                            <option value={""}>Please select</option>
                            {countries?.map((v) => (
                                <option value={v?.country} key={v?.country}>
                                    {lookup.byIso(v?.country)?.country ??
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
