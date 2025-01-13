import React from 'react';
import ReactDOM from 'react-dom/client';

const App = () => {
    return (
        <div>
            <h1></h1>
        </div>
    );
};

const root = document.getElementById('app');
console.log(root, 'root')
if (root) {
    ReactDOM.createRoot(root).render(<App />);
}
