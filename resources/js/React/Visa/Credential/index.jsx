import React from "react";
import { useForm } from "react-hook-form";
import { Controller } from "react-hook-form";

export default function CredentialForm({ status, allStatuses }) {
    const hookForm = useForm({});
    const { control } = hookForm;

    return (
        <div className="sib-form tw-grid tw-grid-cols-1 tw-items-center tw-gap-4">
            <div>
                <label htmlFor="fullName">Full Name</label>
                <Controller
                    control={control}
                    name={"full_name"}
                    id="fullName"
                    render={({ field }) => (
                        <input type="text" className="sib-input" {...field} />
                    )}
                />
            </div>
            <div>
                <label htmlFor="address">Address</label>
                <Controller
                    control={control}
                    name={"address"}
                    id="address"
                    render={({ field }) => (
                        <input type="text" className="sib-input" {...field} />
                    )}
                />
            </div>
            <div className="tw-flex tw-flex-col tw-gap-2">
                <label>Upload Documents</label>
                <input type="file" className="w-full tw-p-2 border rounded" />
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
