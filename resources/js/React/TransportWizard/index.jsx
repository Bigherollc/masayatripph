import React from 'react';
import ReactDOM from 'react-dom/client';
import TransportWizardApp from './App';
// CSS is loaded via Blade layout

const container = document.getElementById('transport-wizard-root');

if (container) {
    const root = ReactDOM.createRoot(container);
    root.render(
        <React.StrictMode>
            <TransportWizardApp />
        </React.StrictMode>
    );
}
