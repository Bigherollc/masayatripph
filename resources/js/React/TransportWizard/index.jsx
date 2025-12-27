import React from 'react';
import ReactDOM from 'react-dom/client';
import TransportWizardApp from './App';
// CSS is loaded via Blade layout

const container = document.getElementById('transport-wizard-root');

if (container) {
    // Read auth data from container data attributes
    const isAuthenticated = container.dataset.auth === 'true';
    const userData = container.dataset.user !== 'null' ? JSON.parse(container.dataset.user) : null;
    
    const root = ReactDOM.createRoot(container);
    root.render(
        <React.StrictMode>
            <TransportWizardApp 
                isAuthenticated={isAuthenticated} 
                user={userData} 
            />
        </React.StrictMode>
    );
}
