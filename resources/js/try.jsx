import { useState } from 'react';
import { createRoot } from 'react-dom/client';

function Counter() {
    const [count, setCount] = useState(0);
    return <button onClick={() => setCount(count + 1)}>React works: {count}</button>;
}

createRoot(document.getElementById('app')).render(<Counter />);
