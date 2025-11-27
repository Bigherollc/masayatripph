import React, { useState } from "react";
import appearanceTypes from "./appearanceTypes";
import { Controller } from "react-hook-form";

export default function Appearance({ hookForm }) {
    const { control } = hookForm;

    return (
        <div className="tw-w-full">
            <label htmlFor="visaAppear">
                What is your visa appearance status?
            </label>
            <Controller
                control={control}
                name="visa_appearance"
                render={({ field, fieldState: { error } }) => (
                    <select
                        id="visaAppear"
                        class="form-control tw-w-full"
                        required
                        placeholder="Select the visa appearance"
                        {...field}
                    >
                        <option value={""}>Please select</option>
                        {appearanceTypes.map((v) => (
                            <option value={v?.value}>{v?.label}</option>
                        ))}
                    </select>
                )}
            />
        </div>
    );
}
