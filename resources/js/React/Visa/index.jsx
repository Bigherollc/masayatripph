import React from "react";
import ReactDOM from "react-dom/client";
import UserInformation from "./UserInformation";

const App = () => {
    return (
        <div>
            <h2 className="tw-text-center">Visa Appointment form</h2>
            <UserInformation />
        </div>
    );
};

const root = document.getElementById("app");

if (root) {
    ReactDOM.createRoot(root).render(<App />);
}
