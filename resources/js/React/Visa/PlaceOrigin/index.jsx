import React, { useState } from "react";
import nationalities from "./nationalities";
import { Controller } from "react-hook-form";

export default function PlaceOrigin({ hookForm }) {
    const { control } = hookForm;

    return (
        <div
            className="tw-flex tw-flex-row  tw-gap-4 tw-mx-auto tw-p-2 tw-w-full"
            style={{ alignItems: "end" }}
        >
            <div className="tw-w-full">
                <label htmlFor="placeOrigin">What is your nationality?</label>
                <Controller
                    control={control}
                    name="place_origin"
                    render={({ field, fieldState: { error } }) => (
                        <select
                            name="visa_place_origin"
                            id="placeOrigin"
                            class="form-control tw-w-full"
                            required
                            placeholder="Select the place of origin"
                            {...field}
                        >
                            {nationalities.map((v) => (
                                <option value={v?.code}>
                                    {v?.country_name}
                                </option>
                            ))}
                        </select>
                    )}
                />
            </div>
        </div>
    );
}
