import React from 'react';
import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import Navbar from './components/Navbar';
import Hero from './components/Hero';
import About from './components/About';
import Services from './components/Services';
import Doctors from './components/Doctors';
import Contact from './components/Contact';
import Footer from './components/Footer';
import ReservasiForm from './components/ReservasiForm';
import './App.css';

function App() {
  return (
    <Router>
      <div className="App">
        <Navbar />
        <Routes>
          <Route path="/" element={
            <>
              <Hero />
              <About />
              <Services />
              <Doctors />
              <Contact />
            </>
          } />
          <Route path="/reservasi" element={<ReservasiForm />} />
        </Routes>
        <Footer />
      </div>
    </Router>
  );
}




































export default App;