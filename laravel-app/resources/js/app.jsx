import React from 'react';
import ReactDOM from 'react-dom/client';
import './bootstrap';

function App() {
    return (
        <div style={{ padding: '2rem', fontFamily: 'sans-serif' }}>
            <h1>OtoGap React is running</h1>
            <p>Laravel + Vite + React are now connected.</p>
        </div>
    );
}

if (document.getElementById('app')) {
    ReactDOM.createRoot(document.getElementById('app')).render(
        <React.StrictMode>
            <App />
        </React.StrictMode>
    );
}
