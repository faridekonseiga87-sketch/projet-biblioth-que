import React from 'react';
import TestCategories from './components/TestCategories';
import TestOuvrages from './components/TestOuvrages';
import TestEmprunts from './components/TestEmprunts';
import TestLecteurs from './components/TestLecteurs'; 
import GestionSanctions from './components/GestionSanctions';

function App() {
  return (
    <div style={{ padding: '20px', backgroundColor: '#f9f9f9', minHeight: '100vh' }}>
      <h1 style={{ textAlign: 'center', color: '#333' }}>Application Bibliothèque - Gestion</h1>
      
      {/* 2. Affichez les composants l'un sous l'autre */}
      <TestCategories />
      
      <hr style={{ margin: '40px 0' }} />
      
      <TestOuvrages />

      <hr style={{ margin: '40px 0' }} />

      <TestEmprunts />
      <TestLecteurs />
      <GestionSanctions />
    </div>
  );
}

export default App;