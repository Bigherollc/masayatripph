import React, { useEffect, useState } from "react";

import CredentialForm from "../Credential";
import BasicStep from "./BasicStep";
import getVisaStatus from "../../service/get-visa-status";

export default function UserInformation({}) {
    const [step, setStep] = useState(0);
    const [visaStatuses, setVisaStatuses] = useState();
    const [status, setStatus] = useState();
    useEffect(() => {
        getVisaStatus()
            .then((res) => {
                setVisaStatuses(res?.statuses);
            })
            .catch((e) => console.error(e));
    }, []);
    return (
        <div>
            <h3 className="tw-text-center">
                {step == 0
                    ? "Visa Appointment Form"
                    : `${status?.status} ${
                          !!status?.days ? `:${status?.days}` : ""
                      }`}
            </h3>
            <div className="lg:tw-w-8/12 md:tw-w-9/12 sm:tw-w-11/12 tw-mx-auto xs:tw-w-11/12 p-4 tw-border tw-border-gray-200 tw-rounded-lg tw-shadow-lg">
                {step === 0 ? (
                    <BasicStep setStep={setStep} setStatus={setStatus} />
                ) : (
                    <CredentialForm
                        setStep={setStep}
                        status={status}
                        allStatuses={visaStatuses}
                    />
                )}
            </div>
        </div>
    );
}
