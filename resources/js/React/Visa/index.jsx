import React from "react";
import ReactDOM from "react-dom/client";
import UserInformation from "./UserInformation";

const App = () => {
    return (
        <div className="tw-p-4">
            <UserInformation />
        </div>
    );
};

const root = document.getElementById("app");

if (root) {
    ReactDOM.createRoot(root).render(<App />);
}
