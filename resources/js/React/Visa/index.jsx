import React from "react";
import ReactDOM from "react-dom/client";
import UserInformation from "./UserInformation";

const App = () => {
    return (
        <div className="tw-p-4">
            <h2 className="tw-text-center">Visa Appointment Form</h2>
            <UserInformation />
        </div>
    );
};

const root = document.getElementById("app");

if (root) {
    ReactDOM.createRoot(root).render(<App />);
}
